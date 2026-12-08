<?php

namespace Tests\Feature\Api;

use App\Models\Branch;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\TransactionDraft;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Issue #43 — Draf Transaksi API (menyimpan transaksi tertunda).
 *
 * Aturan yang dijaga:
 *  1. GET / POST / DELETE /api/transaction-drafts butuh Bearer token -> tanpa token 401.
 *  2. POST menyimpan keranjang sebagai draf (201) dan TIDAK menyentuh stok varian.
 *  3. Total & subtotal dihitung dari product_variants.price, bukan dari body request.
 *  4. Duplikat varian dalam satu request digabung jumlahnya.
 *  5. Keranjang kosong / varian tidak ada / jumlah 0 -> 422 dengan pesan Indonesia.
 *  6. GET: kasir hanya melihat draf miliknya, Owner melihat semua draf.
 *  7. DELETE: kasir hanya boleh menghapus draf miliknya (punya kasir lain -> 403),
 *     Owner boleh menghapus draf siapa pun; id tidak ada -> 404.
 */
class TransactionDraftApiTest extends TestCase
{
    use RefreshDatabase;

    private int $seq = 0;

    private function asKasir(): User
    {
        $user = User::factory()->kasir()->create(['branch_id' => Branch::factory()->create()->id]);
        Sanctum::actingAs($user, ['*']);

        return $user;
    }

    private function asOwner(): User
    {
        $user = User::factory()->owner()->create();
        Sanctum::actingAs($user, ['*']);

        return $user;
    }

    private function varian(int $stock = 10, int $price = 100000): ProductVariant
    {
        $this->seq++;

        return ProductVariant::factory()->create([
            'product_id' => Product::factory()->create(['name' => 'Sepatu Draf '.$this->seq])->id,
            'branch_id' => Branch::factory()->create()->id,
            'sku' => 'SKU-DRF-'.$this->seq,
            'size' => '42',
            'color' => 'Hitam',
            'price' => $price,
            'stock' => $stock,
        ]);
    }

    public function test_draft_membutuhkan_login(): void
    {
        $this->getJson('/api/transaction-drafts')->assertUnauthorized();

        $this->postJson('/api/transaction-drafts', [
            'items' => [['varian_id' => 1, 'jumlah' => 1]],
        ])->assertUnauthorized();

        $this->deleteJson('/api/transaction-drafts/1')->assertUnauthorized();
    }

    public function test_post_menyimpan_draf_tanpa_memotong_stok(): void
    {
        $kasir = $this->asKasir();
        $a = $this->varian(10, 150000);
        $b = $this->varian(4, 200000);

        $response = $this->postJson('/api/transaction-drafts', [
            'name' => 'Pelanggan Anonim',
            'items' => [
                ['varian_id' => $a->id, 'jumlah' => 2],
                ['varian_id' => $b->id, 'jumlah' => 1],
            ],
            'metode_bayar' => 'transfer',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.draft.name', 'Pelanggan Anonim')
            ->assertJsonPath('data.draft.user_id', $kasir->id)
            ->assertJsonPath('data.draft.jumlah_unit', 3)
            ->assertJsonPath('data.draft.total', 500000)
            ->assertJsonPath('data.draft.metode_bayar', 'transfer')
            ->assertJsonPath('data.draft.items.0.sku', $a->sku)
            ->assertJsonPath('data.draft.items.0.subtotal', 300000)
            ->assertJsonPath('data.draft.items.1.subtotal', 200000);

        // Inti tiket: draf = transaksi TERTUNDA, stok belum boleh berkurang.
        $this->assertSame(10, (int) $a->fresh()->stock);
        $this->assertSame(4, (int) $b->fresh()->stock);
        $this->assertDatabaseCount('stock_mutations', 0);
    }

    public function test_total_dihitung_dari_harga_database_bukan_body(): void
    {
        $this->asKasir();
        $v = $this->varian(10, 125000);

        $this->postJson('/api/transaction-drafts', [
            'items' => [[
                'varian_id' => $v->id,
                'jumlah' => 2,
                'harga' => 1,        // dicoba diselundupkan dari browser
                'total' => 1,
            ]],
        ])->assertStatus(201)
            ->assertJsonPath('data.draft.total', 250000)
            ->assertJsonPath('data.draft.items.0.harga', 125000);
    }

    public function test_duplikat_varian_digabung_dan_alias_field_diterima(): void
    {
        $this->asKasir();
        $v = $this->varian(10, 100000);

        $this->postJson('/api/transaction-drafts', [
            'items' => [
                ['variant_id' => $v->id, 'qty' => 3],
                ['varian_id' => $v->id, 'jumlah' => 2],
            ],
        ])->assertStatus(201)
            ->assertJsonPath('data.draft.jumlah_item', 1)
            ->assertJsonPath('data.draft.jumlah_unit', 5)
            ->assertJsonPath('data.draft.items.0.jumlah', 5)
            ->assertJsonPath('data.draft.total', 500000);
    }

    public function test_nama_draf_kosong_oleh_server_diberi_nama_default(): void
    {
        $this->asKasir();
        $v = $this->varian();

        $response = $this->postJson('/api/transaction-drafts', [
            'name' => '   ',
            'items' => [['varian_id' => $v->id, 'jumlah' => 1]],
        ]);

        $response->assertStatus(201);
        $this->assertStringStartsWith('Draf ', $response->json('data.draft.name'));
    }

    public function test_validasi_penolisan_body_tidak_valid(): void
    {
        $this->asKasir();
        $v = $this->varian();

        // Keranjang kosong.
        $this->postJson('/api/transaction-drafts', ['items' => []])
            ->assertStatus(422)
            ->assertJsonValidationErrors('items');

        // Varian tidak ada di katalog.
        $this->postJson('/api/transaction-drafts', [
            'items' => [['varian_id' => 999999, 'jumlah' => 1]],
        ])->assertStatus(422)->assertJsonValidationErrors('items.0.varian_id');

        // Jumlah nol / minus.
        $this->postJson('/api/transaction-drafts', [
            'items' => [['varian_id' => $v->id, 'jumlah' => 0]],
        ])->assertStatus(422)->assertJsonValidationErrors('items.0.jumlah');

        // Metode bayar di luar pilihan UI kasir.
        $this->postJson('/api/transaction-drafts', [
            'items' => [['varian_id' => $v->id, 'jumlah' => 1]],
            'metode_bayar' => 'crypto',
        ])->assertStatus(422)->assertJsonValidationErrors('metode_bayar');

        $this->assertDatabaseCount('transaction_drafts', 0);
    }

    public function test_kasir_hanya_melihat_draf_milik_sendiri(): void
    {
        $satu = $this->asKasir();
        $v = $this->varian();

        $this->postJson('/api/transaction-drafts', [
            'name' => 'Draf Milik Kasir Satu',
            'items' => [['varian_id' => $v->id, 'jumlah' => 1]],
        ])->assertStatus(201);

        $dua = User::factory()->kasir()->create();
        Sanctum::actingAs($dua, ['*']);

        $daftar = $this->getJson('/api/transaction-drafts')->assertStatus(200);
        $daftar->assertJsonPath('data.meta.total', 0);
        $this->assertSame([], $daftar->json('data.drafts'));

        Sanctum::actingAs($satu, ['*']);
        $milikSatu = $this->getJson('/api/transaction-drafts')->assertStatus(200);
        $milikSatu->assertJsonPath('data.meta.total', 1)
            ->assertJsonPath('data.drafts.0.name', 'Draf Milik Kasir Satu')
            ->assertJsonPath('data.drafts.0.kasir', $satu->name)
            ->assertJsonPath('data.ringkasan.total_nilai', 100000);
    }

    public function test_owner_melihat_semua_draf_dan_boleh_menghapus_draf_kasir(): void
    {
        $kasir = $this->asKasir();
        $v = $this->varian();

        $draf = $this->postJson('/api/transaction-drafts', [
            'name' => 'Draf Milik Kasir',
            'items' => [['varian_id' => $v->id, 'jumlah' => 1]],
        ])->json('data.draft.id');

        $this->asOwner();

        $this->getJson('/api/transaction-drafts')
            ->assertStatus(200)
            ->assertJsonPath('data.meta.total', 1)
            ->assertJsonPath('data.drafts.0.kasir', $kasir->name);

        $this->deleteJson('/api/transaction-drafts/'.$draf)
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertDatabaseCount('transaction_drafts', 0);
    }

    public function test_kasir_tidak_boleh_menghapus_draf_kasir_lain(): void
    {
        $satu = $this->asKasir();
        $v = $this->varian();

        $id = $this->postJson('/api/transaction-drafts', [
            'items' => [['varian_id' => $v->id, 'jumlah' => 1]],
        ])->json('data.draft.id');

        Sanctum::actingAs(User::factory()->kasir()->create(), ['*']);

        $this->deleteJson('/api/transaction-drafts/'.$id)
            ->assertStatus(403)
            ->assertJsonPath('success', false);

        $this->assertDatabaseCount('transaction_drafts', 1);
        $this->assertSame($satu->id, (int) TransactionDraft::first()->user_id);
    }

    public function test_kasir_boleh_menghapus_draf_milik_sendiri(): void
    {
        $this->asKasir();
        $v = $this->varian();

        $id = $this->postJson('/api/transaction-drafts', [
            'items' => [['varian_id' => $v->id, 'jumlah' => 1]],
        ])->json('data.draft.id');

        $this->deleteJson('/api/transaction-drafts/'.$id)->assertStatus(200);
        $this->assertDatabaseCount('transaction_drafts', 0);

        // Hapus sekali lagi -> 404, bukan error 500.
        $this->deleteJson('/api/transaction-drafts/'.$id)
            ->assertStatus(404)
            ->assertJsonPath('success', false);
    }

    public function test_search_menyaring_daftar_draf(): void
    {
        $this->asOwner();
        $v = $this->varian();

        foreach (['Nota Sepatu Kantor', 'Nota Sandal Keluarga'] as $nama) {
            $this->postJson('/api/transaction-drafts', ['name' => $nama, 'items' => [['varian_id' => $v->id, 'jumlah' => 1]]]);
        }

        $hasil = $this->getJson('/api/transaction-drafts?search=Kantor')->assertStatus(200);
        $hasil->assertJsonPath('data.meta.total', 1)
            ->assertJsonPath('data.drafts.0.name', 'Nota Sepatu Kantor');
    }

    public function test_draf_bisa_dibayar_lewat_checkout_setelah_dimuat(): void
    {
        // Alur utuh #43 + #42: simpan draf -> stok utuh -> bayar -> stok potong.
        $this->asKasir();
        $v = $this->varian(6, 90000);

        $draf = $this->postJson('/api/transaction-drafts', [
            'items' => [['varian_id' => $v->id, 'jumlah' => 4]],
        ])->json('data.draft');

        $this->assertSame(6, (int) $v->fresh()->stock);

        $this->postJson('/api/checkout', [
            'items' => [['varian_id' => $draf['items'][0]['varian_id'], 'jumlah' => $draf['items'][0]['jumlah']]],
        ])->assertStatus(201)->assertJsonPath('data.transaksi.total_harga', 360000);

        $this->assertSame(2, (int) $v->fresh()->stock);
    }
}
