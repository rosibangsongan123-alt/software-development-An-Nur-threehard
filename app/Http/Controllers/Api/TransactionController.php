<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Branch;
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
            'branch_id' => 'nullable|integer|exists:branches,id',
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

        // Owner tidak punya branch_id. Kalau dibiarkan NULL, transaksi tidak masuk
        // hitungan cabang mana pun (kartu per cabang jadi Rp0). Pakai cabang dari
        // request, atau cabang pertama, atau cabang kasir kalau ada.
        $branchId = $request->input('branch_id')
            ?? $user?->branch_id
            ?? Branch::query()->orderBy('id')->value('id');

        $trx = Transaction::create([
            'user_id' => $user?->id,
            'branch_id' => $branchId,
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

    /**
     * GET /api/transactions/{id}/receipt
     *
     * Issue #33 — Cetak Struk API: data detail struk & generate PDF.
     *
     * Default (?format tidak ada): JSON detail struk (envelope sama seperti
     * endpoint lain). Tambah ?format=pdf untuk file PDF struk (inline).
     * Akses: Kasir & Owner dengan Bearer token (auth:sanctum). Kasir hanya
     * boleh membuka struk miliknya sendiri; Owner semua cabang.
     */
    public function receipt(Request $request, $id): JsonResponse|\Illuminate\Http\Response
    {
        $transaction = Transaction::with(['user', 'branch'])->findOrFail($id);

        // Kasir hanya boleh membuka struknya sendiri (Owner bebas). Cegah
        // kasir menebak id transaksi kasir lain.
        $me = $request->user();
        if ($me && $me->role === 'kasir' && $transaction->user_id !== $me->id) {
            return response()->json([
                'success' => false,
                'message' => 'Struk ini milik kasir lain.',
                'errors' => [],
            ], 403);
        }

        $items = (array) ($transaction->items ?? []);

        $transaksi = [
            'id' => $transaction->id,
            'tanggal' => $transaction->tanggal?->toDateString(),
            'kasir' => $transaction->user?->name ?? '',
            'metode_bayar' => $transaction->metode_bayar,
            'channel' => $transaction->channel,
            // Channel HANYA untuk transfer (tunai selalu null) — jangan paksa
            // tampil "Tunai" di baris Channel; label_bayar sudah cukup.
            'channel_label' => ($transaction->metode_bayar === 'transfer' && $transaction->channel)
                ? (Transaction::CHANNELS[$transaction->channel] ?? ucfirst($transaction->channel))
                : null,
            'label_bayar' => $transaction->metodeLabel(),
            'jumlah_item' => count($items),
            'total_unit' => $transaction->jumlah_unit,
            'total_harga' => $transaction->total,
            'item' => $items,
            'cabang' => $transaction->branch?->name ?? '',
            'alamat_toko' => $transaction->branch?->address
                ?: 'Toko Sepatu An-Nur, 7394+CFV, Jalan Desa RT.02/RW.02, Bangsongan, Kec. Kayen Kidul, Kab. Kediri, Jawa Timur 64183',
        ];

        if ($request->query('format') === 'pdf') {
            $dompdf = new \Dompdf\Dompdf();
            $dompdf->loadHtml(view('receipt.pdf', ['transaksi' => $transaksi])->render());
            $dompdf->setPaper('a5', 'portrait');
            $dompdf->render();

            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="struk-'.$transaction->id.'.pdf"',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data detail struk berhasil diambil.',
            'data' => ['transaksi' => $transaksi],
        ], 200);
    }

    /**
     * POST /api/transactions/{id}/void  void a transaction, return stock, log action.
     *
     * Reference number #35 (pencil icon).
     */
    public function voidTransaction(Request $request, $id): JsonResponse
    {
        $transaction = \App\Models\Transaction::with(['items'])->findOrFail($id);

        if ($transaction->voided_at) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi sudah dibatalkan.',
            ], 422);
        }

        // Kembalikan stok ke setiap varian dan catat mutasi masuk (alasan void).
        foreach ($transaction->items as $item) {
            $variant = \App\Models\ProductVariant::find($item['varian_id']);
            if ($variant) {
                $variant->stock = (($variant->stock ?? 0) + (int) $item['jumlah']);
                $variant->save();

                $variant->stockMutations()->create([
                    'type'      => 'in',
                    'reason'    => 'void',
                    'quantity'  => (int) $item['jumlah'],
                    'note'      => "Void transaksi #{$transaction->id}",
                    'tanggal'   => now()->toDateString(),
                ]);
            }
        }

        // Tandai transaksi sebagai voided.
        $transaction->voided_at = now();
        $transaction->save();

        return response()->json([
            'success' => true,
            'message' => 'Transaksi dibatalkan, stok dikembalikan.',
            'data'    => [
                'id'        => $transaction->id,
                'voided_at' => (string) $transaction->voided_at,
            ],
        ]);
    }
}
