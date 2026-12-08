<?php

namespace Tests\Feature\Api;

use App\Models\Branch;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockMutation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Issue #42 — Validasi & Pemotongan Stok saat checkout.
 *
 * Aturan yang dijaga:
 *  1. Stok cukup  -> stok varian berkurang persis sejumlah yang dibeli.
 *  2. Stok kurang -> checkout DITOLAK (422) dan TIDAK ADA stok yang berubah:
 *     item yang mencukupi pun tidak ikut terpotong (all-or-nothing).
 *  3. Tiap potongan tercatat di stock_mutations (type=out, reason=terjual).
 *  4. Duplikat varian dalam satu request digabung dulu sebelum dibandingkan
 *     stok (dua baris @3 unit dengan stok 5 tetap ditolak).
 *  5. /api/checkout/validasi hanya mengecek, tidak memotong apa pun.
 *  6. Harga dibaca dari product_variants.price, bukan dari body request.
 *  7. Tanpa token -> 401.
 */
class CheckoutStockApiTest extends TestCase
{
    use RefreshDatabase;

    private int $seq = 0;

    private function kasir(): User
    {
        $user = User::factory()->kasir()->create();
        Sanctum::actingAs($user, ['*']);

        return $user;
    }

    private function varian(int $stock, int $price = 100000): ProductVariant
    {
        $this->seq++;

        return ProductVariant::factory()->create([
            'product_id' => Product::factory()->create(['name' => 'Sepatu Uji '.$this->seq])->id,
            'branch_id' => Branch::factory()->create()->id,
            'sku' => 'SKU-CHK-'.$this->seq,
            'price' => $price,
            'stock' => $stock,
            'min_stock' => 5,
        ]);
    }

    public function test_checkout_mebutuhkan_login(): void
    {
        $this->postJson('/api/checkout', [
            'items' => [['varian_id' => 1, 'jumlah' => 1]],
        ])->assertUnauthorized();

        $this->postJson('/api/checkout/validasi', [
            'items' => [['varian_id' => 1, 'jumlah' => 1]],
        ])->assertUnauthorized();
    }

    public function test_checkout_memotong_stok_saat_cukup(): void
    {
        $this->kasir();
        $a = $this->varian(10);
        $b = $this->varian(7);

        $response = $this->postJson('/api/checkout', [
            'items' => [
                ['varian_id' => $a->id, 'jumlah' => 3],
                ['varian_id' => $b->id, 'jumlah' => 2],
            ],
            'metode_bayar' => 'tunai',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.transaksi.total_unit', 5)
            ->assertJsonPath('data.transaksi.total_harga', 500000)
            ->assertJsonPath('data.item.0.sku', $a->sku)
            ->assertJsonPath('data.item.0.stok_sebelum', 10)
            ->assertJsonPath('data.item.0.stok_sesudah', 7)
            ->assertJsonPath('data.item.1.stok_sebelum', 7)
            ->assertJsonPath('data.item.1.stok_sesudah', 5);

        $this->assertSame(7, (int) ProductVariant::find($a->id)->stock);
        $this->assertSame(5, (int) ProductVariant::find($b->id)->stock);
    }

    public function test_setiap_potongan_dicatat_sebagai_mutasi_terjual(): void
    {
        $kasir = $this->kasir();
        $varian = $this->varian(9);

        $this->postJson('/api/checkout', [
            'items' => [['varian_id' => $varian->id, 'jumlah' => 4]],
        ])->assertStatus(201);

        $mutasi = StockMutation::where('product_variant_id', $varian->id)->firstOrFail();

        $this->assertSame(StockMutation::TYPE_OUT, $mutasi->type);
        $this->assertSame(StockMutation::SOLD_REASON, $mutasi->reason);
        $this->assertSame(4, (int) $mutasi->quantity);
        $this->assertSame($kasir->id, (int) $mutasi->user_id);
        $this->assertSame($varian->branch_id, (int) $mutasi->branch_id);
        $this->assertSame(now()->toDateString(), $mutasi->occurred_at->toDateString());
    }

    public function test_satu_item_kurang_menolak_semua_dan_tidak_ada_stok_berubah(): void
    {
        $this->kasir();
        $cukup = $this->varian(10);
        $minus = $this->varian(2);

        $response = $this->postJson('/api/checkout', [
            'items' => [
                ['varian_id' => $cukup->id, 'jumlah' => 1],
                ['varian_id' => $minus->id, 'jumlah' => 5],
            ],
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors(['stok']);

        $pesan = implode(' ', (array) $response->json('errors.stok'));
        $this->assertStringContainsString($minus->sku, $pesan);
        $this->assertStringContainsString('butuh 5', $pesan);
        $this->assertStringContainsString('stok tersisa 2', $pesan);

        // Inti Issue #42: yang cukup pun tidak boleh kepotong.
        $this->assertSame(10, (int) ProductVariant::find($cukup->id)->stock);
        $this->assertSame(2, (int) ProductVariant::find($minus->id)->stock);
        $this->assertSame(0, StockMutation::count());
    }

    public function test_duplikat_varian_digabung_sebelum_dicek_stok(): void
    {
        $this->kasir();
        $varian = $this->varian(5);

        // 3 + 3 = 6 > 5 -> ditolak walau tiap baris sendiri-sendiri muat.
        $this->postJson('/api/checkout', [
            'items' => [
                ['varian_id' => $varian->id, 'jumlah' => 3],
                ['varian_id' => $varian->id, 'jumlah' => 3],
            ],
        ])->assertStatus(422);

        $this->assertSame(5, (int) ProductVariant::find($varian->id)->stock);
        $this->assertSame(0, StockMutation::count());

        // 2 + 2 = 4 <= 5 -> diterima, dipotong sekali sebanyak 4.
        $this->postJson('/api/checkout', [
            'items' => [
                ['varian_id' => $varian->id, 'jumlah' => 2],
                ['varian_id' => $varian->id, 'jumlah' => 2],
            ],
        ])->assertStatus(201)->assertJsonPath('data.transaksi.total_unit', 4);

        $this->assertSame(1, (int) ProductVariant::find($varian->id)->stock);
        $this->assertSame(1, StockMutation::where('product_variant_id', $varian->id)->count());
    }

    public function test_validasi_tidak_memotong_stok(): void
    {
        $this->kasir();
        $varian = $this->varian(4);

        $this->postJson('/api/checkout/validasi', [
            'items' => [['varian_id' => $varian->id, 'jumlah' => 4]],
        ])
            ->assertOk()
            ->assertJsonPath('data.stok_cukup', true)
            ->assertJsonPath('data.item.0.cukup', true)
            ->assertJsonPath('data.item.0.stok_tersedia', 4);

        $this->assertSame(4, (int) ProductVariant::find($varian->id)->stock);
        $this->assertSame(0, StockMutation::count());

        // Kurang -> ditandai di respons, tetap tidak ada perubahan apa pun.
        $this->postJson('/api/checkout/validasi', [
            'items' => [['varian_id' => $varian->id, 'jumlah' => 5]],
        ])
            ->assertOk()
            ->assertJsonPath('data.stok_cukup', false)
            ->assertJsonPath('data.item.0.cukup', false)
            ->assertJsonPath('data.item.0.stok_kurang', 1);

        $this->assertSame(4, (int) ProductVariant::find($varian->id)->stock);
        $this->assertSame(0, StockMutation::count());
    }

    public function test_body_dari_fe_dengan_alias_field_diterima(): void
    {
        $this->kasir();
        $varian = $this->varian(8);

        // FE mengirim `variant_id` + `qty`, bukan `varian_id` + `jumlah`.
        $this->postJson('/api/checkout', [
            'items' => [['variant_id' => $varian->id, 'qty' => 3]],
        ])->assertStatus(201)->assertJsonPath('data.transaksi.total_unit', 3);

        $this->assertSame(5, (int) ProductVariant::find($varian->id)->stock);

        // Satu item tanpa pembungkus `items`: varian_id + jumlah langsung di root.
        $this->postJson('/api/checkout', [
            'varian_id' => $varian->id,
            'jumlah' => 2,
        ])->assertStatus(201)->assertJsonPath('data.transaksi.total_unit', 2);

        $this->assertSame(3, (int) ProductVariant::find($varian->id)->stock);
    }

    public function test_harga_dibaca_dari_database_bukan_body(): void
    {
        $this->kasir();
        $varian = $this->varian(10, 150000);

        // Body mencoba menentukan harga sendiri -> harus diabaikan.
        $this->postJson('/api/checkout', [
            'items' => [['varian_id' => $varian->id, 'jumlah' => 2, 'harga' => 1]],
        ])
            ->assertStatus(201)
            ->assertJsonPath('data.transaksi.total_harga', 300000);

        $this->assertSame(8, (int) ProductVariant::find($varian->id)->stock);
    }

    public function test_checkout_menolak_item_kosong_dan_jumlah_nol(): void
    {
        $this->kasir();
        $varian = $this->varian(5);

        $this->postJson('/api/checkout', ['items' => []])->assertStatus(422);

        $this->postJson('/api/checkout', [
            'items' => [['varian_id' => $varian->id, 'jumlah' => 0]],
        ])->assertStatus(422);

        $this->assertSame(5, (int) ProductVariant::find($varian->id)->stock);
        $this->assertSame(0, StockMutation::count());
    }
}
