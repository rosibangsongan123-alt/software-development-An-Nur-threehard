<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sales\TransactionDraftRequest;
use App\Models\ProductVariant;
use App\Models\TransactionDraft;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Draf Transaksi API (Issue #43) — menyimpan transaksi tertunda.
 *
 * GET    /api/transaction-drafts        daftar draf (+ paging & search)
 * POST   /api/transaction-drafts        simpan keranjang sebagai draf   -> 201
 * DELETE /api/transaction-drafts/{id}   hapus satu draf
 *
 * Aturan main:
 * - Semua endpoint butuh Bearer token (auth:sanctum), dipasang di routes/api.php.
 * - Kasir hanya melihat dan mengelola draf MILIKNYA sendiri. Owner melihat semua
 *   draf (punya hak lintas kasir untuk membereskan draf nyangkut).
 * - Draf TIDAK memotong stok. Stok baru berkurang saat draf dimuat ke keranjang
 *   lalu dibayar lewat POST /api/checkout (Issue #42).
 * - Harga dibaca dari product_variants.price (basis data), bukan dari body
 *   request, supaya total draf tidak bisa dimanipulasi dari browser. Nama/SKU/
 *   ukuran ikut difoto ke kolom `items` supaya daftar draf tetap terbaca walau
 *   katalog berubah kemudian.
 * - Envelope JSON seragam: { success, message, data } / { success, message, errors }.
 */
class TransactionDraftController extends Controller
{
    /**
     * GET /api/transaction-drafts
     *
     * Query: per_page (1-100, default 15), page, search (nama draf/catatan),
     * user_id (khusus Owner, saring per kasir), branch_id.
     */
    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();
        $perPage = min(max((int) $request->query('per_page', 15), 1), 100);

        $query = TransactionDraft::query()
            ->with(['user:id,name', 'branch:id,name'])
            ->orderByDesc('created_at');

        // Kasir terikat ke drafnya sendiri; Owner bebas.
        if (! $this->isOwner($actor)) {
            $query->where('user_id', $actor?->id);
        } elseif ($request->filled('user_id')) {
            $query->where('user_id', (int) $request->query('user_id'));
        }

        if ($request->filled('branch_id')) {
            $query->where('branch_id', (int) $request->query('branch_id'));
        }

        if ($request->filled('search')) {
            $keyword = '%'.str_replace(['%', '_'], ['\%', '\_'], (string) $request->query('search')).'%';
            $query->where(fn ($q) => $q->where('name', 'like', $keyword)
                ->orWhere('catatan', 'like', $keyword));
        }

        $paginator = $query->paginate($perPage);

        return $this->success(
            message: 'Daftar draf transaksi berhasil diambil.',
            data: [
                'drafts' => array_map(fn (TransactionDraft $d): array => $this->toArray($d), $paginator->getCollection()->all()),
                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                ],
                'ringkasan' => [
                    'total_draf' => $paginator->total(),
                    'total_nilai' => (int) $paginator->getCollection()->sum('total'),
                ],
            ],
        );
    }

    /**
     * POST /api/transaction-drafts
     *
     * Simpan isi keranjang sebagai transaksi tertunda.
     */
    public function store(TransactionDraftRequest $request): JsonResponse
    {
        $data = $request->validated();
        $actor = $request->user();

        $draft = DB::transaction(function () use ($request, $data, $actor): TransactionDraft {
            $varian = ProductVariant::query()
                ->whereIn('id', array_column($data['items'], 'varian_id'))
                ->with('product:id,name')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $items = [];
            $total = 0;
            $unit = 0;

            foreach ($data['items'] as $item) {
                /** @var ProductVariant $v */
                $v = $varian->get((int) $item['varian_id']);
                $jumlah = (int) $item['jumlah'];
                $subtotal = (int) $v->price * $jumlah;

                $items[] = [
                    'varian_id' => $v->id,
                    'sku' => $v->sku,
                    'nama' => $v->product?->name ?? 'Produk',
                    'ukuran' => $v->size,
                    'warna' => $v->color,
                    'harga' => (int) $v->price,
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal,
                    'stok_saat_disimpan' => (int) $v->stock,
                ];

                $total += $subtotal;
                $unit += $jumlah;
            }

            return TransactionDraft::create([
                'name' => $data['name'],
                'user_id' => $actor?->id,
                // Cabang diambil dari cabang kasir; owner tanpa cabang ikut saja null.
                'branch_id' => $actor?->branch_id,
                'items' => $items,
                'jumlah_unit' => $unit,
                'total' => $total,
                'metode_bayar' => $data['metode_bayar'] ?? 'tunai',
                'catatan' => $request->input('catatan'),
            ]);
        });

        return $this->success(
            message: 'Draf transaksi tersimpan — stok belum dipotong.',
            data: ['draft' => $this->toArray($draft->load(['user:id,name', 'branch:id,name']))],
            status: 201,
        );
    }

    /**
     * DELETE /api/transaction-drafts/{id}
     *
     * Kasir hanya boleh menghapus draf miliknya; Owner boleh menghapus draf siapa pun.
     */
    public function destroy(Request $request, int $draft): JsonResponse
    {
        $actor = $request->user();

        $found = TransactionDraft::query()->find($draft);

        if ($found === null) {
            return $this->error(message: 'Draf transaksi tidak ditemukan.', status: 404);
        }

        if (! $this->isOwner($actor) && (int) $found->user_id !== (int) $actor?->id) {
            return $this->error(
                message: 'Draf ini milik kasir lain — hanya Owner yang bisa menghapusnya.',
                errors: ['role' => ['Akses ditolak.']],
                status: 403,
            );
        }

        $found->delete();

        return $this->success(message: 'Draf transaksi berhasil dihapus.');
    }

    /**
     * Bentuk satu draf untuk JSON. Dinamis (method, bukan Resource) karena
     * kolom `items` perlu di-strip ke field yang dibutuhkan UI saja.
     */
    private function toArray(TransactionDraft $draft): array
    {
        return [
            'id' => $draft->id,
            'name' => $draft->name,
            'user_id' => $draft->user_id,
            'kasir' => $draft->user?->name,
            'branch_id' => $draft->branch_id,
            'cabang' => $draft->branch?->name,
            'metode_bayar' => $draft->metode_bayar,
            'metode_label' => $draft->metodeLabel(),
            'catatan' => $draft->catatan,
            'jumlah_item' => is_array($draft->items) ? count($draft->items) : 0,
            'jumlah_unit' => $draft->jumlah_unit,
            'total' => $draft->total,
            'items' => array_map(fn (array $i): array => [
                'varian_id' => $i['varian_id'] ?? null,
                'sku' => $i['sku'] ?? null,
                'nama' => $i['nama'] ?? 'Produk',
                'ukuran' => $i['ukuran'] ?? null,
                'warna' => $i['warna'] ?? null,
                'harga' => $i['harga'] ?? 0,
                'jumlah' => $i['jumlah'] ?? 1,
                'subtotal' => $i['subtotal'] ?? 0,
            ], is_array($draft->items) ? $draft->items : []),
            'dibuat_pada' => $draft->created_at?->toDateTimeString(),
            'diperbarui_pada' => $draft->updated_at?->toDateTimeString(),
        ];
    }

    private function isOwner(?User $user): bool
    {
        return $user instanceof User && $user->isOwner();
    }

    /**
     * @param  array<string, mixed>  $errors
     */
    private function success(string $message, array $data = [], int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    /**
     * @param  array<string, mixed>  $errors
     */
    private function error(string $message, array $errors = [], int $status = 400): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $status);
    }
}
