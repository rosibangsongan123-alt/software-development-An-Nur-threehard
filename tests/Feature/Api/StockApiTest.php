<?php

namespace Tests\Feature\Api;

use App\Models\Branch;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Issue #25 — Stok & Low Stock API: GET /api/stocks, GET /api/stocks/low.
 *
 * Aturan low stock: stock <= min_stock (ambang per varian, default 5).
 */
class StockApiTest extends TestCase
{
    use RefreshDatabase;

    private function owner(): User
    {
        $user = User::factory()->owner()->create();
        Sanctum::actingAs($user, ['*']);

        return $user;
    }

    private function kasir(): User
    {
        $user = User::factory()->kasir()->create();
        Sanctum::actingAs($user, ['*']);

        return $user;
    }

    public function test_butuh_token(): void
    {
        $this->getJson('/api/stocks')->assertUnauthorized();
        $this->getJson('/api/stocks/low')->assertUnauthorized();
    }

    public function test_daftar_stok_dengan_field_low_stock(): void
    {
        $this->owner();
        $branch = Branch::factory()->create();
        $product = Product::factory()->create(['name' => 'Sepatu Kulit']);

        $aman = ProductVariant::factory()->create([
            'product_id' => $product->id,
            'sku' => 'SKU-A',
            'branch_id' => $branch->id,
            'stock' => 20,
            'min_stock' => 5,
        ]);

        $menipis = ProductVariant::factory()->create([
            'product_id' => $product->id,
            'sku' => 'SKU-B',
            'size' => '42',
            'color' => 'Hitam',
            'branch_id' => $branch->id,
            'stock' => 5,
            'min_stock' => 5,
        ]);

        $res = $this->getJson('/api/stocks')
            ->assertOk()
            ->assertJsonStructure([
                'success', 'message',
                'data' => [
                    'stocks' => [['id', 'product_id', 'product_name', 'sku', 'size', 'color', 'variant_label', 'price',
                        'branch_id', 'branch_name', 'stock', 'min_stock', 'is_low_stock', 'status', 'is_active', 'updated_at']],
                    'meta' => ['current_page', 'last_page', 'per_page', 'total'],
                    'summary' => ['total_item', 'total_stock', 'low_stock_count', 'out_of_stock_count'],
                ],
            ]);

        $this->assertSame(2, $res->json('data.meta.total'));
        $this->assertSame(25, $res->json('data.summary.total_stock'));
        $this->assertSame(1, $res->json('data.summary.low_stock_count'));

        // batas equality: stock == min_stock dianggap menipis
        $byId = collect($res->json('data.stocks'))->keyBy('id');
        $this->assertFalse($byId[$aman->id]['is_low_stock']);
        $this->assertTrue($byId[$menipis->id]['is_low_stock']);
        $this->assertSame('Sepatu Kulit', $byId[$menipis->id]['product_name']);
        $this->assertSame($branch->name, $byId[$menipis->id]['branch_name']);
        // label status + varian siap pakai untuk kolom tabel daftar_stok.blade.php
        $this->assertSame('aman', $byId[$aman->id]['status']);
        $this->assertSame('menipis', $byId[$menipis->id]['status']);
        $this->assertSame('Hitam Size 42', $byId[$menipis->id]['variant_label']);
    }

    /**
     * Kartu "Stok Habis" + dropdown status di daftar_stok.blade.php.
     */
    public function test_status_habis_dan_filter_status(): void
    {
        $this->owner();
        $product = Product::factory()->create();

        ProductVariant::factory()->create(['product_id' => $product->id, 'sku' => 'SKU-AMAN', 'stock' => 30, 'min_stock' => 5]);
        ProductVariant::factory()->create(['product_id' => $product->id, 'sku' => 'SKU-MENIPIS', 'stock' => 2, 'min_stock' => 5]);
        ProductVariant::factory()->create(['product_id' => $product->id, 'sku' => 'SKU-HABIS', 'stock' => 0, 'min_stock' => 5]);

        // status tiap baris
        $res = $this->getJson('/api/stocks')->assertOk();
        $status = collect($res->json('data.stocks'))->pluck('status', 'sku');
        $this->assertSame(['SKU-AMAN' => 'aman', 'SKU-MENIPIS' => 'menipis', 'SKU-HABIS' => 'habis'], $status->all());

        // stok 0 tetap "menipis" menurut aturan Issue #25 (0 <= min_stock)
        $this->assertSame(2, $res->json('data.summary.low_stock_count'));
        $this->assertSame(1, $res->json('data.summary.out_of_stock_count'));

        // dropdown filterStatus
        $this->getJson('/api/stocks?status=habis')->assertOk()
            ->assertJsonPath('data.meta.total', 1)->assertJsonPath('data.stocks.0.sku', 'SKU-HABIS');
        $this->getJson('/api/stocks?status=menipis')->assertOk()
            ->assertJsonPath('data.meta.total', 1)->assertJsonPath('data.stocks.0.sku', 'SKU-MENIPIS');
        $this->getJson('/api/stocks?status=aman')->assertOk()
            ->assertJsonPath('data.meta.total', 1)->assertJsonPath('data.stocks.0.sku', 'SKU-AMAN');

        // ?low_stock=1 tetap memakai aturan spek: ikut menyeret stok 0
        $this->getJson('/api/stocks?low_stock=1')->assertOk()
            ->assertJsonPath('data.meta.total', 2);
    }

    public function test_filter_low_stock_memakai_min_stock_per_varian(): void
    {
        $this->owner();
        $product = Product::factory()->create();

        // stok 8 tapi ambang 10 -> menipis; stok 4 tapi ambang 3 -> aman
        ProductVariant::factory()->create(['product_id' => $product->id, 'sku' => 'SKU-X', 'stock' => 8, 'min_stock' => 10]);
        ProductVariant::factory()->create(['product_id' => $product->id, 'sku' => 'SKU-Y', 'stock' => 4, 'min_stock' => 3]);

        $this->getJson('/api/stocks?low_stock=1')
            ->assertOk()
            ->assertJsonPath('data.meta.total', 1)
            ->assertJsonPath('data.stocks.0.sku', 'SKU-X');

        // shortcut /api/stocks/low memberi hasil yang sama
        $this->getJson('/api/stocks/low')
            ->assertOk()
            ->assertJsonPath('data.meta.total', 1)
            ->assertJsonPath('data.stocks.0.sku', 'SKU-X');

        // summary tetap menghitung semua, meski daftar difilter
        $this->getJson('/api/stocks?low_stock=1')
            ->assertOk()
            ->assertJsonPath('data.summary.total_item', 2)
            ->assertJsonPath('data.summary.low_stock_count', 1);
    }

    public function test_filter_cabang_produk_dan_search(): void
    {
        $this->owner();
        $cabang1 = Branch::factory()->create();
        $cabang2 = Branch::factory()->create();
        $productA = Product::factory()->create(['name' => 'Sepatu Formal']);
        $productB = Product::factory()->create(['name' => 'Sandal Jepit']);

        ProductVariant::factory()->create(['product_id' => $productA->id, 'branch_id' => $cabang1->id, 'sku' => 'SF-01', 'color' => 'Hitam']);
        ProductVariant::factory()->create(['product_id' => $productB->id, 'branch_id' => $cabang2->id, 'sku' => 'SJ-02', 'color' => 'Cokelat']);

        $this->getJson('/api/stocks?branch_id='.$cabang1->id)->assertOk()->assertJsonPath('data.meta.total', 1);
        $this->getJson('/api/stocks?product_id='.$productB->id)->assertOk()->assertJsonPath('data.meta.total', 1);
        $this->getJson('/api/stocks?search=SJ-02')->assertOk()->assertJsonPath('data.meta.total', 1);
        // search ikut mencocokkan nama produk induk
        $this->getJson('/api/stocks?search=Formal')->assertOk()->assertJsonPath('data.meta.total', 1);
        $this->getJson('/api/stocks?search=tidakada')->assertOk()->assertJsonPath('data.meta.total', 0);
    }

    public function test_varian_nonaktif_tidak_muncul_kecuali_diminta(): void
    {
        $this->owner();
        $product = Product::factory()->create();
        ProductVariant::factory()->create(['product_id' => $product->id, 'is_active' => true]);
        ProductVariant::factory()->create(['product_id' => $product->id, 'is_active' => false]);

        $this->getJson('/api/stocks')->assertOk()->assertJsonPath('data.meta.total', 1);
        $this->getJson('/api/stocks?with_inactive=1')->assertOk()->assertJsonPath('data.meta.total', 2);
    }

    public function test_owner_boleh_ubah_batas_min_stock(): void
    {
        $this->owner();
        $variant = ProductVariant::factory()->create(['stock' => 8, 'min_stock' => 5]);

        $this->patchJson('/api/product-variants/'.$variant->id, ['min_stock' => 10])
            ->assertOk()
            ->assertJsonPath('data.variant.min_stock', 10)
            ->assertJsonPath('data.variant.is_low_stock', true);

        $this->assertDatabaseHas('product_variants', ['id' => $variant->id, 'min_stock' => 10]);

        // validasi: batas minus / bukan angka
        $this->patchJson('/api/product-variants/'.$variant->id, ['min_stock' => -1])
            ->assertStatus(422)->assertJsonValidationErrors('min_stock');
        $this->patchJson('/api/product-variants/'.$variant->id, ['min_stock' => 'banyak'])
            ->assertStatus(422)->assertJsonValidationErrors('min_stock');

        // kiriman kosong diabaikan, nilai lama (10) tetap terpakai
        $this->patchJson('/api/product-variants/'.$variant->id, ['min_stock' => ''])
            ->assertOk()
            ->assertJsonPath('data.variant.min_stock', 10);
    }

    public function test_kasir_boleh_baca_stok_tapi_tidak_boleh_ubah_varian(): void
    {
        $this->kasir();
        $variant = ProductVariant::factory()->create();

        $this->getJson('/api/stocks')->assertOk();
        $this->getJson('/api/stocks/low')->assertOk();

        $this->patchJson('/api/product-variants/'.$variant->id, ['min_stock' => 9])->assertStatus(403);
    }
}
