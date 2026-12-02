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
 * Issue #26 — Stok Keluar API: POST /api/stock-mutations/out.
 *
 * Yang diuji:
 * - keterangan alasan WAJIB (aturan utama tiket);
 * - stok varian berkurang dan catatan stock_mutations tertulis bersamaan;
 * - jumlah melebihi stok -> 422, stok tidak berubah;
 * - hanya Owner yang boleh mencatat (kasir 403), tanpa token 401.
 */
class StockOutApiTest extends TestCase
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
        $product = Product::factory()->create(['name' => 'Sepatu Pantofel']);

        return ProductVariant::factory()->create([
            'product_id' => $product->id,
            'sku' => 'SKU-OUT-'.$stock,
            'branch_id' => $branch->id,
            'stock' => $stock,
            'min_stock' => 5,
        ]);
    }

    public function test_butuh_token(): void
    {
        $this->loginAs(null);

        $this->postJson('/api/stock-mutations/out', [])->assertUnauthorized();
    }

    public function test_keterangan_alasan_wajib(): void
    {
        $this->loginAs(User::factory()->owner()->create());
        $variant = $this->variantWithStock(10);

        $response = $this->postJson('/api/stock-mutations/out', [
            'varian_id' => $variant->id,
            'alasan' => 'rusak',
            'jumlah' => 2,
            'keterangan' => '',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['keterangan']);

        $this->assertSame(10, $variant->fresh()->stock);
        $this->assertSame(0, StockMutation::count());
    }

    public function test_kurang_stok_tercatat_dan_stok_berkurang(): void
    {
        $owner = User::factory()->owner()->create();
        $this->loginAs($owner);
        $variant = $this->variantWithStock(10);

        $response = $this->postJson('/api/stock-mutations/out', [
            'varian_id' => $variant->id,
            'alasan' => 'retur',
            'jumlah' => 3,
            'keterangan' => 'Retur 3 pasang cacat jahitan ke supplier.',
            'tanggal' => '2026-11-30',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.mutation.alasan', 'retur')
            ->assertJsonPath('data.mutation.quantity', 3)
            ->assertJsonPath('data.stock_sekarang', 7);

        $this->assertSame(7, $variant->fresh()->stock);

        $mutation = StockMutation::first();
        $this->assertNotNull($mutation);
        $this->assertSame('out', $mutation->type);
        $this->assertSame($variant->id, $mutation->product_variant_id);
        $this->assertSame('Retur 3 pasang cacat jahitan ke supplier.', $mutation->keterangan);
        $this->assertSame($owner->id, $mutation->user_id);
    }

    public function test_jumlah_melebihi_stok_ditolak(): void
    {
        $this->loginAs(User::factory()->owner()->create());
        $variant = $this->variantWithStock(2);

        $response = $this->postJson('/api/stock-mutations/out', [
            'varian_id' => $variant->id,
            'alasan' => 'hilang',
            'jumlah' => 5,
            'keterangan' => 'Barang hilang di gudang.',
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['jumlah']);

        $this->assertSame(2, $variant->fresh()->stock);
        $this->assertSame(0, StockMutation::count());
    }

    public function test_alasan_di_luar_daftar_ditolak(): void
    {
        $this->loginAs(User::factory()->owner()->create());
        $variant = $this->variantWithStock(5);

        $this->postJson('/api/stock-mutations/out', [
            'varian_id' => $variant->id,
            'alasan' => 'dibawa_pulang',
            'jumlah' => 1,
            'keterangan' => 'Tes alasan tidak dikenal.',
        ])->assertStatus(422)->assertJsonValidationErrors(['alasan']);
    }

    public function test_kasir_ditolak(): void
    {
        $this->loginAs(User::factory()->kasir()->create());
        $variant = $this->variantWithStock(5);

        $this->postJson('/api/stock-mutations/out', [
            'varian_id' => $variant->id,
            'alasan' => 'sample',
            'jumlah' => 1,
            'keterangan' => 'Dipakai display toko.',
        ])->assertStatus(403);

        $this->assertSame(5, $variant->fresh()->stock);
    }

    public function test_nama_field_versi_api_diterima(): void
    {
        $this->loginAs(User::factory()->owner()->create());
        $variant = $this->variantWithStock(9);

        $this->postJson('/api/stock-mutations/out', [
            'product_variant_id' => $variant->id,
            'reason' => 'rusak',
            'quantity' => '4',
            'description' => 'Sol lepas 4 pasang.',
        ])->assertStatus(201)->assertJsonPath('data.stock_sekarang', 5);
    }
}
