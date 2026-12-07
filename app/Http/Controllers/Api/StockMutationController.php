<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Stock\StockInRequest;
use App\Http\Requests\Stock\StockOpnameRequest;
use App\Http\Requests\Stock\StockOutRequest;
use App\Models\ProductVariant;
use App\Models\StockMutation;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Mutasi stok: Stok Keluar API (Issue #26) dan Stok Masuk API (Issue #27).
 *
 * POST /api/stock-mutations/out  -> mencatat pengurangan stok (rusak, hilang,
 * retur supplier, sample) ke tabel stock_mutations sekaligus mengurangi
 * product_variants.stock.
 * POST /api/stock-mutations/in   -> mencatat penambahan stok (barang datang dari
 * supplier / hasil produksi / retur pelanggan) ke tabel yang sama sekaligus
 * MENAMBAH product_variants.stock secara otomatis.
 *
 * Dua-duanya ada dalam satu DB::transaction supaya tidak pernah muncul catatan
 * tanpa perubahan stok, atau sebaliknya.
 *
 * Aturan:
 * - Butuh Bearer token (auth:sanctum) dan hanya Owner yang boleh mencatat
 *   (konsisten dengan endpoint tulis lain di Issue #8/#9).
 * - Keluar: keterangan (alasan detail) WAJIB diisi — inti permintaan Issue #26.
 *   Masuk: supplier & catatan opsional — inti permintaan Issue #27 hanya
 *   "penambahan stok otomatis".
 * - jumlah harus 1..999999; untuk keluar jumlah tidak boleh melebihi stok sisa
 *   (stok tidak boleh minus), dibalas 422 dengan stok tak tersentuh.
 */
class StockMutationController extends Controller
{
    /**
     * GET /api/stock-mutations/out
     *
     * Riwayat stok keluar terbaru untuk panel "Riwayat Stok Keluar" di view
     * owner/stok_keluar. Query: ?per_page (1-100, default 10), ?branch_id,
     * ?product_variant_id, ?alasan.
     */
    public function indexOut(Request $request): JsonResponse
    {
        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);

        $paginator = StockMutation::query()
            ->where('type', StockMutation::TYPE_OUT)
            ->with(['variant.product', 'branch', 'user'])
            ->when($request->filled('branch_id'), fn ($q) => $q->where('branch_id', (int) $request->query('branch_id')))
            ->when($request->filled('product_variant_id'), fn ($q) => $q->where('product_variant_id', (int) $request->query('product_variant_id')))
            ->when($request->filled('alasan'), fn ($q) => $q->where('reason', strtolower((string) $request->query('alasan'))))
            ->orderByDesc('occurred_at')
            ->orderByDesc('id')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Riwayat stok keluar berhasil diambil.',
            'data' => [
                'mutations' => $paginator->getCollection()->map(fn (StockMutation $m) => $this->payload($m))->all(),
                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                ],
            ],
        ], 200);
    }

    /**
     * POST /api/stock-mutations/out
     */
    public function out(StockOutRequest $request): JsonResponse
    {
        $forbidden = $this->denyNonOwner('mencatat stok keluar');
        if ($forbidden !== null) {
            return $forbidden;
        }

        $data = $request->validated();
        $jumlah = (int) $data['jumlah'];

        $mutation = DB::transaction(function () use ($request, $data, $jumlah): StockMutation {
            /** @var ProductVariant $variant */
            $variant = ProductVariant::query()->lockForUpdate()->findOrFail((int) $data['varian_id']);

            if ($jumlah > $variant->stock) {
                throw ValidationException::withMessages([
                    'jumlah' => sprintf(
                        'Jumlah keluar (%d) melebihi stok tersedia (%d) untuk SKU %s.',
                        $jumlah,
                        $variant->stock,
                        $variant->sku,
                    ),
                ]);
            }

            // Kurangi stok sumber kebenaran (product_variants.stock).
            $variant->decrement('stock', $jumlah);

            return StockMutation::create([
                'type' => StockMutation::TYPE_OUT,
                'product_variant_id' => $variant->id,
                'branch_id' => $variant->branch_id,
                'quantity' => $jumlah,
                'reason' => $data['alasan'],
                'keterangan' => $data['keterangan'],
                'occurred_at' => $data['tanggal'],
                'user_id' => $request->user()?->id,
            ]);
        });

        $mutation->load(['variant.product', 'branch', 'user']);

        return $this->success(
            message: 'Stok keluar berhasil dicatat.',
            data: ['mutation' => $this->payload($mutation), 'stock_sekarang' => $mutation->variant?->stock],
            status: 201,
        );
    }

    /**
     * GET /api/stock-mutations/in
     *
     * Riwayat stok masuk terbaru untuk panel "Riwayat Stok Masuk Terbaru" di view
     * owner/stok_masuk. Query: ?per_page (1-100, default 10), ?branch_id,
     * ?product_variant_id, ?supplier (cocok sebagian nama).
     */
    public function indexIn(Request $request): JsonResponse
    {
        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);

        $paginator = StockMutation::query()
            ->where('type', StockMutation::TYPE_IN)
            ->with(['variant.product', 'branch', 'user'])
            ->when($request->filled('branch_id'), fn ($q) => $q->where('branch_id', (int) $request->query('branch_id')))
            ->when($request->filled('product_variant_id'), fn ($q) => $q->where('product_variant_id', (int) $request->query('product_variant_id')))
            ->when($request->filled('supplier'), fn ($q) => $q->where('supplier', 'like', '%'.((string) $request->query('supplier')).'%'))
            ->orderByDesc('occurred_at')
            ->orderByDesc('id')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Riwayat stok masuk berhasil diambil.',
            'data' => [
                'mutations' => $paginator->getCollection()->map(fn (StockMutation $m) => $this->payload($m))->all(),
                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                ],
            ],
        ], 200);
    }

    /**
     * POST /api/stock-mutations/in
     *
     * Mencatat barang datang dan MENAMBAH stok varian secara otomatis (Issue #27).
     */
    public function in(StockInRequest $request): JsonResponse
    {
        $forbidden = $this->denyNonOwner('mencatat stok masuk');
        if ($forbidden !== null) {
            return $forbidden;
        }

        $data = $request->validated();
        $jumlah = (int) $data['jumlah'];

        $mutation = DB::transaction(function () use ($request, $data, $jumlah): StockMutation {
            /** @var ProductVariant $variant */
            $variant = ProductVariant::query()->lockForUpdate()->findOrFail((int) $data['varian_id']);

            // Tambah stok sumber kebenaran (product_variants.stock).
            $variant->increment('stock', $jumlah);

            return StockMutation::create([
                'type' => StockMutation::TYPE_IN,
                'product_variant_id' => $variant->id,
                'branch_id' => $variant->branch_id,
                'quantity' => $jumlah,
                'reason' => StockMutation::IN_REASON,
                'supplier' => $data['supplier'] ?? null,
                // Kolom keterangan NOT NULL: catatan masuk bersifat opsional, jadi
                // diisi teks netral bila FE tidak mengirim apa-apa.
                'keterangan' => $data['catatan'] ?? ('Stok masuk '.$jumlah.' unit'.
                    (isset($data['supplier']) ? ' dari '.$data['supplier'] : '')),
                'occurred_at' => $data['tanggal'],
                'user_id' => $request->user()?->id,
            ]);
        });

        $mutation->load(['variant.product', 'branch', 'user']);

        return $this->success(
            message: 'Stok masuk berhasil dicatat.',
            data: ['mutation' => $this->payload($mutation), 'stock_sekarang' => $mutation->variant?->stock],
            status: 201,
        );
    }

    /**
     * POST /api/stock-opname
     *
     * Stok Opname Fisik (Issue #28). Bandingkan stok fisik dengan stok sistem
     * per varian, catat selisih ke stock_mutations (type = opname) dan sesuaikan
     * stok varian agar sama dengan stok fisik, semuanya dalam satu transaksi
     * per varian. Hanya Owner.
     */
    public function opname(StockOpnameRequest $request): JsonResponse
    {
        $forbidden = $this->denyNonOwner('mencatat stok opname');
        if ($forbidden !== null) {
            return $forbidden;
        }

        $data = $request->validated();
        $tanggal = $data['tanggal'] ?? now()->toDateString();
        $items = $data['items'] ?? [];

        $proses = [];
        $totalSelisih = 0;

        foreach ($items as $item) {
            $result = DB::transaction(function () use ($item, $tanggal, $request) {
                /** @var ProductVariant $variant */
                $variant = ProductVariant::query()->lockForUpdate()->findOrFail((int) $item['varian_id']);
                $stokSistem = (int) $variant->stock;
                $fisik = (int) $item['stok_fisik'];
                $selisih = $fisik - $stokSistem;

                if ($selisih !== 0) {
                    // Sesuaikan stok sistem dengan stok fisik (stock + selisih = fisik).
                    $variant->update(['stock' => $fisik]);

                    StockMutation::create([
                        'type' => StockMutation::TYPE_OPNAME,
                        'product_variant_id' => $variant->id,
                        'branch_id' => $variant->branch_id,
                        'quantity' => $selisih,   // signed: positif = tambah, negatif = kurangi
                        'reason' => StockMutation::OPNAME_REASON,
                        'supplier' => null,
                        'keterangan' => $item['catatan'] ?? 'Selisih perhitungan fisik.',
                        'occurred_at' => $tanggal,
                        'user_id' => $request->user()?->id,
                    ]);
                }

                $variant->load(['product', 'branch']);
                return [
                    'variant' => $variant,
                    'stok_sistem' => $stokSistem,
                    'stok_fisik' => $fisik,
                    'selisih' => $selisih,
                ];
            });

            $totalSelisih += abs((int) ($result['selisih'] ?? 0));
            $proses[] = $this->opnamePayload(
                $result['variant'],
                (int) $result['stok_sistem'],
                (int) $result['stok_fisik'],
                (int) $result['selisih']
            );
        }

        return $this->success(
            message: count($proses).' varian diproses, '.$totalSelisih.' unit selisih dicatat.',
            data: [
                'opname' => $proses,
                'total_varian' => count($proses),
                'total_selisih' => $totalSelisih,
                'tanggal' => $tanggal,
            ],
            status: 201,
        );
    }

    /**
     * Bentuk JSON satu hasil pemrosesan opname untuk response POST /api/stock-opname.
     *
     * @return array<string, mixed>
     */
    private function opnamePayload(ProductVariant $variant, int $stokSistem, int $stokFisik, int $selisih): array
    {
        return [
            'product_variant_id' => $variant->id,
            'sku' => $variant->sku,
            'product_name' => $variant->product?->name,
            'variant_label' => trim((string) $variant->color.' '.($variant->size ? 'Size '.$variant->size : '')),
            'stok_sistem' => $stokSistem,
            'stok_fisik' => $stokFisik,
            'selisih' => $selisih,
            'stock_sekarang' => $variant->stock,
            'branch_id' => $variant->branch_id,
            'branch_name' => $variant->branch?->name,
        ];
    }

    /**
     * GET /api/stock-mutations
     *
     * Riwayat seluruh mutasi stok (masuk, keluar, opname) untuk panel
     * "Riwayat Mutasi Stok Keseluruhan" di view owner/stok_opname.
     * Query: ?type (in|out|opname), ?branch_id, ?product_variant_id,
     * ?search (nama produk / SKU), ?per_page (1-100, default 10).
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);

        $paginator = StockMutation::query()
            ->with(['variant.product', 'branch', 'user'])
            ->when($request->filled('type'), fn ($q) => $q->where('type', strtolower((string) $request->query('type'))))
            ->when($request->filled('branch_id'), fn ($q) => $q->where('branch_id', (int) $request->query('branch_id')))
            ->when($request->filled('product_variant_id'), fn ($q) => $q->where('product_variant_id', (int) $request->query('product_variant_id')))
            ->when($request->filled('search'), function ($q) use ($request): void {
                $keyword = '%'.str_replace(['%', '_'], ['\\%', '\\_'], (string) $request->query('search')).'%';
                $q->where(fn ($s) => $s->whereHas('variant.product', fn ($p) => $p->where('name', 'like', $keyword))
                    ->orWhereHas('variant', fn ($v) => $v->where('sku', 'like', $keyword)));
            })
            ->orderByDesc('occurred_at')
            ->orderByDesc('id')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Riwayat mutasi stok berhasil diambil.',
            'data' => [
                'mutations' => $paginator->getCollection()->map(fn (StockMutation $m) => $this->payload($m))->all(),
                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                ],
            ],
        ], 200);
    }

    /**
     * Bentuk JSON satu catatan mutasi (sama rata dengan response StockResource).
     *
     * @return array<string, mixed>
     */
    private function payload(StockMutation $mutation): array
    {
        $quantity = (int) $mutation->quantity;
        return [
            'id' => $mutation->id,
            'type' => $mutation->type,
            'jenis' => $mutation->type,
            'jenis_label' => StockMutation::TYPE_LABELS[$mutation->type] ?? $mutation->type,
            'product_variant_id' => $mutation->product_variant_id,
            'sku' => $mutation->variant?->sku,
            'product_name' => $mutation->variant?->product?->name,
            'variant_label' => trim((string) $mutation->variant?->color.' '.($mutation->variant?->size ? 'Size '.$mutation->variant->size : '')),
            'branch_id' => $mutation->branch_id,
            'branch_name' => $mutation->branch?->name,
            'quantity' => abs($quantity),
            'perubahan' => match ($mutation->type) {
                StockMutation::TYPE_IN => '+'.$quantity,
                StockMutation::TYPE_OUT => '-'.$quantity,
                default => ($quantity >= 0 ? '+'.$quantity : (string) $quantity), // opname: signed selisih
            },
            'alasan' => $mutation->reason,
            'alasan_label' => StockMutation::REASON_LABELS[$mutation->reason] ?? $mutation->reason,
            'supplier' => $mutation->supplier,
            'keterangan' => $mutation->keterangan,
            'tanggal' => $mutation->occurred_at?->format('Y-m-d'),
            'user_id' => $mutation->user_id,
            'mencatat_oleh' => $mutation->user?->name,
            'stok_akhir' => $mutation->variant?->stock,
            'created_at' => $mutation->created_at?->toIso8601String(),
        ];
    }

    private function denyNonOwner(string $aksi = 'mencatat stok keluar'): ?JsonResponse
    {
        $user = request()->user();

        if ($user instanceof User && $user->isOwner()) {
            return null;
        }

        return $this->error(
            message: 'Hanya Owner yang boleh '.$aksi.'.',
            errors: ['role' => ['Akses ditolak.']],
            status: 403,
        );
    }

    private function success(string $message, array $data = [], int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    private function error(string $message, array $errors = [], int $status = 400): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $status);
    }
}
