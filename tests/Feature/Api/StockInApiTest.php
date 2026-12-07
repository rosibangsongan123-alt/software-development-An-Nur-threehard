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
 * Issue #27 — Stok Masuk API: POST /api/stock-mutations/in.
 *
 * Yang diuji:
 * - mencatat barang masuk menambah product_variants.stock OTOMATIS dan menulis
 *   baris stock_mutations (type=in) bersamaan;
 * - supplier & catatan opsional (tidak ada field wajib selain varian + jumlah);
 * - jumlah harus 1..999999, varian wajib ada (422, stok tak tersentuh);
 * - hanya Owner yang boleh mencatat (kasir 403), tanpa token 401;
 * - GET riwayat hanya menampilkan mutasi masuk, terbaru dulu.
 */
class StockInApiTest extends TestCase
{
    use RefreshDatabase;

    private function loginAs(?User $user): void
    {
        if ($user !== null) {
            Sanctum::actingAs($user, ['*']);
        }
    }

    private function variantWithStock(int $stock): ProductVariant
    {
        $branch = Branch::factory()->create();
        $product = Product::factory()->create(['name' => 'Sepatu Sneakers']);

        return ProductVariant::factory()->create([
            'product_id' => $product->id,
            'sku' => 'SKU-IN-'.$stock,
            'branch_id' => $branch->id,
            'stock' => $stock,
            'min_stock' => 5,
        ]);
    }

    public function test_butuh_token(): void
    {
        $this->loginAs(null);

        $this->postJson('/api/stock-mutations/in', [])->assertUnauthorized();
        $this->getJson('/api/stock-mutations/in')->assertUnauthorized();
    }

    public function test_stok_masuk_bertambah_otomatis_dan_tercatat(): void
    {
        $owner = User::factory()->owner()->create();
        $this->loginAs($owner);
        $variant = $this->variantWithStock(4);

        $response = $this->postJson('/api/stock-mutations/in', [
            'tanggal' => '2026-12-06',
            'varian_id' => $variant->id,
            'jumlah' => 15,
            'supplier' => 'CV Mitra Sepatu',
            'catatan' => 'Barang datang sesuai PO 0091, kondisi bagus.',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.mutation.type', 'in')
            ->assertJsonPath('data.mutation.supplier', 'CV Mitra Sepatu')
            ->assertJsonPath('data.mutation.quantity', 15)
            ->assertJsonPath('data.stock_sekarang', 19);

        // Stok sumber kebenaran bertambah, bukan sekadar catatan.
        $this->assertSame(19, $variant->fresh()->stock);

        $mutation = StockMutation::first();
        $this->assertNotNull($mutation);
        $this->assertSame('in', $mutation->type);
        $this->assertSame('masuk', $mutation->reason);
        $this->assertSame($variant->id, $mutation->product_variant_id);
        $this->assertSame($variant->branch_id, $mutation->branch_id);
        $this->assertSame('Barang datang sesuai PO 0091, kondisi bagus.', $mutation->keterangan);
        $this->assertSame($owner->id, $mutation->user_id);
    }

    public function test_supplier_dan_catatan_boleh_kosong(): void
    {
        $this->loginAs(User::factory()->owner()->create());
        $variant = $this->variantWithStock(10);

        $response = $this->postJson('/api/stock-mutations/in', [
            'varian_id' => $variant->id,
            'jumlah' => 5,
            'supplier' => '',
            'catatan' => '   ',
        ]);

        $response->assertStatus(201)->assertJsonPath('data.stock_sekarang', 15);

        $mutation = StockMutation::first();
        $this->assertNull($mutation->supplier);
        // Kolom keterangan NOT NULL -> diisi teks otomatis kalau FE kosong.
        $this->assertSame('Stok masuk 5 unit', $mutation->keterangan);
        // Tanggal tidak dikirim = hari ini.
        $this->assertSame(now()->toDateString(), $mutation->occurred_at->toDateString());
    }

    public function test_jumlah_tidak_valid_ditolak(): void
    {
        $this->loginAs(User::factory()->owner()->create());
        $variant = $this->variantWithStock(10);

        $this->postJson('/api/stock-mutations/in', ['varian_id' => $variant->id, 'jumlah' => 0])
            ->assertStatus(422)->assertJsonValidationErrors(['jumlah']);

        $this->postJson('/api/stock-mutations/in', ['varian_id' => $variant->id, 'jumlah' => -3])
            ->assertStatus(422)->assertJsonValidationErrors(['jumlah']);

        $this->assertSame(10, $variant->fresh()->stock);
        $this->assertSame(0, StockMutation::count());
    }

    public function test_varian_wajib_ada(): void
    {
        $this->loginAs(User::factory()->owner()->create());

        $this->postJson('/api/stock-mutations/in', ['varian_id' => 99999, 'jumlah' => 1])
            ->assertStatus(422)->assertJsonValidationErrors(['varian_id']);
    }

    public function test_kasir_ditolak(): void
    {
        $this->loginAs(User::factory()->kasir()->create());
        $variant = $this->variantWithStock(5);

        $this->postJson('/api/stock-mutations/in', ['varian_id' => $variant->id, 'jumlah' => 5])
            ->assertStatus(403);

        $this->assertSame(5, $variant->fresh()->stock);
        $this->assertSame(0, StockMutation::count());
    }

    public function test_nama_field_versi_api_diterima(): void
    {
        $this->loginAs(User::factory()->owner()->create());
        $variant = $this->variantWithStock(9);

        $this->postJson('/api/stock-mutations/in', [
            'product_variant_id' => $variant->id,
            'quantity' => '4',
            'supplier_name' => 'PT Karya Kulit',
            'description' => 'Restock size 42.',
            'occurred_at' => '2026-12-01',
        ])->assertStatus(201)
            ->assertJsonPath('data.stock_sekarang', 13)
            ->assertJsonPath('data.mutation.supplier', 'PT Karya Kulit');
    }

    public function test_riwayat_hanya_mutasi_masuk_terbaru_dulu(): void
    {
        $this->loginAs(User::factory()->owner()->create());
        $variant = $this->variantWithStock(20);

        // Satu catatan keluar + dua catatan masuk, tanggal berbeda.
        $this->postJson('/api/stock-mutations/out', [
            'varian_id' => $variant->id,
            'alasan' => 'rusak',
            'jumlah' => 2,
            'keterangan' => 'Sol lepas 2 pasang.',
            'tanggal' => '2026-12-05',
        ])->assertStatus(201);

        $this->postJson('/api/stock-mutations/in', [
            'varian_id' => $variant->id,
            'jumlah' => 3,
            'supplier' => 'CV Lama',
            'tanggal' => '2026-12-03',
        ])->assertStatus(201);

        $this->postJson('/api/stock-mutations/in', [
            'varian_id' => $variant->id,
            'jumlah' => 7,
            'supplier' => 'CV Baru',
            'tanggal' => '2026-12-06',
        ])->assertStatus(201);

        $response = $this->getJson('/api/stock-mutations/in?per_page=10');

        $response->assertStatus(200)
            ->assertJsonPath('data.meta.total', 2)
            ->assertJsonPath('data.mutations.0.supplier', 'CV Baru')
            ->assertJsonPath('data.mutations.0.quantity', 7)
            ->assertJsonPath('data.mutations.1.supplier', 'CV Lama')
            ->assertJsonPath('data.mutations.0.alasan_label', 'Stok Masuk');

        $this->assertSame(28, $variant->fresh()->stock);
    }
}
