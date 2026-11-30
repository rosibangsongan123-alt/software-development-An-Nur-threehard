<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\StockResource;
use App\Models\ProductVariant;
use App\Models\StockMutation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Stok & Low Stock API (Issue #25) — GET /api/stocks.
 *
 * Sumber kebenaran stok adalah tabel product_variants: satu baris = satu varian
 * (SKU/ukuran/warna) di satu cabang. Endpoint ini hanya MEMBACA stok, jadi
 * Kasir maupun Owner boleh memanggilnya.
 *
 * Aturan low stock: stock <= min_stock (ambang per varian, default 5).
 *
 * Query yang dikenali:
 *   ?low_stock=1        hanya varian yang stoknya menipis (stock <= min_stock)
 *   ?status=menipis     alias dropdown FE: aman | menipis | habis
 *                       (habis = stock 0; menipis = 0 < stock <= min_stock;
 *                        aman = stock > min_stock)
 *   ?branch_id=2        filter per cabang
 *   ?product_id=3       filter per produk induk
 *   ?search=hitam       cari di sku / size / color / nama produk
 *   ?per_page=20        1-100, default 15
 *   ?is_active=1|0      default hanya varian aktif; ?with_inactive=1 semua
 *
 * Ringkasan (data.summary) sengaja memisahkan low_stock_count dan
 * out_of_stock_count supaya dua kartu "Stok Menipis" dan "Stok Habis" di view
 * daftar_stok tidak saling tumpang tindih.
 */
class StockController extends Controller
{
    /**
     * GET /api/stocks/low
     *
     * Shortcut untuk dashboard/badge peringatan: sama dengan /api/stocks?low_stock=1.
     */
    public function low(Request $request): JsonResponse
    {
        $request->merge(['low_stock' => 1]);

        return $this->index($request);
    }

    /**
     * GET /api/stocks
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = min(max((int) $request->query('per_page', 15), 1), 100);
        $status = strtolower((string) $request->query('status', ''));

        // Query dasar dipakai beberapa kali: untuk daftar (pagination) dan untuk
        // menghitung ringkasan tanpa ikut filter status/low_stock.
        $base = fn (): Builder => ProductVariant::query()
            ->with(['product', 'branch'])
            ->when($request->filled('product_id'), fn ($query) => $query->where('product_id', (int) $request->query('product_id')))
            ->when($request->filled('branch_id'), fn ($query) => $query->where('branch_id', (int) $request->query('branch_id')))
            ->when($request->filled('search'), function ($query) use ($request): void {
                $keyword = '%'.str_replace(['%', '_'], ['\\%', '\\_'], (string) $request->query('search')).'%';
                $query->where(fn ($q) => $q->where('sku', 'like', $keyword)
                    ->orWhere('size', 'like', $keyword)
                    ->orWhere('color', 'like', $keyword)
                    ->orWhereHas('product', fn ($p) => $p->where('name', 'like', $keyword)));
            })
            ->when($request->filled('is_active'), fn ($query) => $query->where('is_active', $request->boolean('is_active')))
            ->when(! $request->boolean('with_inactive') && ! $request->filled('is_active'), fn ($query) => $query->where('is_active', true));

        $paginator = $base()
            ->when($request->boolean('low_stock'), fn ($query) => $query->whereColumn('stock', '<=', 'min_stock'))
            ->when($status === 'habis', fn ($query) => $query->where('stock', 0))
            ->when($status === 'menipis', fn ($query) => $query->where('stock', '>', 0)->whereColumn('stock', '<=', 'min_stock'))
            ->when($status === 'aman', fn ($query) => $query->whereColumn('stock', '>', 'min_stock'))
            ->orderBy('id')
            ->paginate($perPage);

        $items = $paginator->getCollection()
            ->map(fn (ProductVariant $variant) => new StockResource($variant));

        return response()->json([
            'success' => true,
            'message' => 'Daftar stok berhasil diambil.',
            'data' => [
                'stocks' => $items->all(),
                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                ],
                'summary' => [
                    'total_item' => $base()->count(),
                    'total_stock' => (int) $base()->sum('stock'),
                    'low_stock_count' => $base()->whereColumn('stock', '<=', 'min_stock')->count(),
                    'out_of_stock_count' => $base()->where('stock', 0)->count(),
                    // Total unit yang pernah dicatat keluar/masuk (Issue #26;
                    // masuk selalu 0 sampai Issue #27 punya endpoint sendiri).
                    'total_keluar' => (int) StockMutation::where('type', StockMutation::TYPE_OUT)->sum('quantity'),
                    'total_masuk' => (int) StockMutation::where('type', StockMutation::TYPE_IN)->sum('quantity'),
                ],
            ],
        ], 200);
    }
}
