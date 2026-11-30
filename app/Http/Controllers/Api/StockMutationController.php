<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Stock\StockOutRequest;
use App\Models\ProductVariant;
use App\Models\StockMutation;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Stok Keluar API (Issue #26) — POST /api/stock-mutations/out.
 *
 * Mencatat pengurangan stok (barang rusak, hilang, retur supplier, sample) ke
 * tabel stock_mutations sekaligus mengurangi product_variants.stock. Dua-duanya
 * ada dalam satu DB::transaction supaya tidak pernah muncul catatan keluar
 * tanpa pengurangan stok, atau sebaliknya.
 *
 * Aturan:
 * - Butuh Bearer token (auth:sanctum) dan hanya Owner yang boleh mencatat
 *   (konsisten dengan endpoint tulis lain di Issue #8/#9).
 * - keterangan (alasan detail) WAJIB diisi — inti permintaan Issue #26.
 * - jumlah harus 1..stok tersedia; stok tidak boleh jadi minus, jadi bila
 *   jumlah > stock sisa, dibalas 422 dengan pesan yang jelas.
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
        $forbidden = $this->denyNonOwner();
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
     * Bentuk JSON satu catatan mutasi (sama rata dengan response StockResource).
     *
     * @return array<string, mixed>
     */
    private function payload(StockMutation $mutation): array
    {
        return [
            'id' => $mutation->id,
            'type' => $mutation->type,
            'product_variant_id' => $mutation->product_variant_id,
            'sku' => $mutation->variant?->sku,
            'product_name' => $mutation->variant?->product?->name,
            'variant_label' => trim((string) $mutation->variant?->color.' '.($mutation->variant?->size ? 'Size '.$mutation->variant->size : '')),
            'branch_id' => $mutation->branch_id,
            'branch_name' => $mutation->branch?->name,
            'quantity' => $mutation->quantity,
            'alasan' => $mutation->reason,
            'alasan_label' => StockMutation::REASON_LABELS[$mutation->reason] ?? $mutation->reason,
            'keterangan' => $mutation->keterangan,
            'tanggal' => $mutation->occurred_at?->format('Y-m-d'),
            'user_id' => $mutation->user_id,
            'mencatat_oleh' => $mutation->user?->name,
            'created_at' => $mutation->created_at?->toIso8601String(),
        ];
    }

    private function denyNonOwner(): ?JsonResponse
    {
        $user = request()->user();

        if ($user instanceof User && $user->isOwner()) {
            return null;
        }

        return $this->error(
            message: 'Hanya Owner yang boleh mencatat stok keluar.',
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
