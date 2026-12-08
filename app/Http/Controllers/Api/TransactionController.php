<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Transactions & Payments API (Issue #44).
 *
 * POST /api/transactions -> simpan record transaksi yang SUDAH dibayar.
 * Metode bayar: Tunai atau Transfer. Di bawah Transfer ada pilihan channel:
 * QRIS, DANA, OVO, GoPay, ShopeePay, BRI, BCA, Mandiri, BNI (kolom `channel`).
 *
 * Alur di UI kasir: bayar dulu lewat POST /api/checkout (Issue #42, stok
 * dipotong + divalidasi server), lalu hasil checkout dikirim ke endpoint ini
 * sebagai jejak transaksi. Total TIDAK dipercaya dari body request —
 * dihitung ulang dari product_variants.price berdasarkan varian_id + jumlah,
 * jadi angka di record selalu sama dengan harga di database.
 *
 * Dipanggil Kasir maupun Owner dengan Bearer token (auth:sanctum).
 */
class TransactionController extends Controller
{
    /**
     * POST /api/transactions
     *
     * Body: {
     *   items: [{ varian_id, jumlah }, ...]   (wajib, minimal 1)
     *   metode_bayar?: tunai|transfer         (default tunai)
     *   channel?: qris|dana|ovo|gopay|shopeepay|bri|bca|mandiri|bni
     *             (wajib bila metode_bayar = transfer; diabaikan untuk tunai)
     *   tanggal?: YYYY-MM-DD                  (default hari ini)
     * }
     */
    public function store(Request $request): JsonResponse
    {
        // Normalisasi dulu: metode/channel bebas kapital ("Transfer"/"QRIS"),
        // dan varian_id/jumlah boleh pakai alias FE (variant_id / product_variant_id, qty / quantity).
        if ($request->filled('metode_bayar')) {
            $request->merge(['metode_bayar' => strtolower($request->input('metode_bayar'))]);
        }
        if ($request->filled('channel')) {
            $request->merge(['channel' => strtolower($request->input('channel'))]);
        }
        // Kompatibel dengan permintaan lama yang masih mengirim metode_bayar=qris:
        // QRIS sekarang channel di bawah metode transfer.
        if ($request->input('metode_bayar') === 'qris') {
            $request->merge(['metode_bayar' => 'transfer', 'channel' => 'qris']);
        }
        if (is_array($request->input('items'))) {
            $norm = array_map(static function (array $item): array {
                return [
                    'varian_id' => $item['varian_id'] ?? $item['variant_id'] ?? $item['product_variant_id'] ?? null,
                    'jumlah' => $item['jumlah'] ?? $item['qty'] ?? $item['quantity'] ?? null,
                ];
            }, $request->input('items'));
            $request->merge(['items' => $norm]);
        }

        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.varian_id' => 'required|integer|exists:product_variants,id',
            'items.*.jumlah' => 'required|integer|min:1',
            'metode_bayar' => ['nullable', Rule::in(Transaction::METHODS)],
            'channel' => [
                'nullable',
                Rule::requiredIf(fn (): bool => $request->input('metode_bayar') === 'transfer'),
                Rule::in(array_keys(Transaction::CHANNELS)),
            ],
            'tanggal' => 'nullable|date',
        ], [
            'items.required' => 'Kirim isi keranjang (minimal 1 item).',
            'items.*.varian_id.exists' => 'Ada varian yang tidak dikenal di database.',
            'metode_bayar.in' => 'Metode bayar harus Tunai atau Transfer.',
            'channel.in' => 'Pilihan transfer tidak dikenal: pilih QRIS/DANA/OVO/GoPay/ShopeePay/BRI/BCA/Mandiri/BNI.',
            'channel.required' => 'Metode Transfer wajib memilih channel (QRIS, DANA, OVO, GoPay, ShopeePay, BRI, BCA, Mandiri, atau BNI).',
        ]);

        $metode = $data['metode_bayar'] ?? 'tunai';
        // Hanya transfer yang punya channel; tunai selalu NULL.
        $channel = $metode === 'transfer' ? ($data['channel'] ?? null) : null;
        $tanggal = isset($data['tanggal'])
            ? date('Y-m-d', strtotime($data['tanggal']))
            : now()->toDateString();

        // Harga dibaca dari database, bukan dari body request.
        $varian = ProductVariant::query()
            ->whereIn('id', array_column($data['items'], 'varian_id'))
            ->with('product')
            ->get()
            ->keyBy('id');

        $items = [];
        $total = 0;
        $jumlahUnit = 0;

        foreach ($data['items'] as $item) {
            /** @var ProductVariant $v */
            $v = $varian->get((int) $item['varian_id']);
            $qty = (int) $item['jumlah'];
            $subtotal = (int) $v->price * $qty;

            $total += $subtotal;
            $jumlahUnit += $qty;

            $items[] = [
                'varian_id' => $v->id,
                'sku' => $v->sku,
                'nama' => $v->product?->name,
                'ukuran' => $v->size,
                'warna' => $v->color,
                'harga' => (int) $v->price,
                'jumlah' => $qty,
                'subtotal' => $subtotal,
            ];
        }

        $user = $request->user();

        $trx = Transaction::create([
            'user_id' => $user?->id,
            'branch_id' => $user?->branch_id,
            'metode_bayar' => $metode,
            'channel' => $channel,
            'total' => $total,
            'jumlah_unit' => $jumlahUnit,
            'items' => $items,
            'tanggal' => $tanggal,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Transaksi tersimpan ('.$trx->metodeLabel().').',
            'data' => [
                'transaksi' => [
                    'id' => $trx->id,
                    'tanggal' => $tanggal,
                    'kasir' => $user?->name,
                    'metode_bayar' => $metode,
                    'channel' => $channel,
                    'label_bayar' => $trx->metodeLabel(),
                    'jumlah_item' => count($items),
                    'total_unit' => $jumlahUnit,
                    'total_harga' => $total,
                    'item' => $items,
                ],
            ],
        ], 201);
    }
}
