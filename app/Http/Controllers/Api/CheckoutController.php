<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sales\CheckoutRequest;
use App\Models\ProductVariant;
use App\Models\StockMutation;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Validasi & Pemotongan Stok saat checkout (Issue #42).
 *
 * POST /api/checkout          -> cek ketersediaan stok, tolak bila kurang,
 *                                dan potong stok otomatis kalau cukup.
 * POST /api/checkout/validasi -> hanya cek (tanpa memotong apa pun), dipakai
 *                                UI kasir untuk memberi peringatan lebih awal.
 *
 * Aturan inti tiket:
 * - Setiap item di keranjang dibandingkan dengan product_variants.stock.
 * - Bila ADA satu saja item yang jumlahnya melebihi stok -> `422` dengan
 *   pesan per item (SKU + stok tersisa) dan TIDAK SATU BARIS PUN berubah:
 *   semua pekerjaan berjalan di dalam satu DB::transaction, jadi kegagalan
 *   di tengah menggulung kembali potongan yang sudah terjadi.
 * - Bila cukup -> stok tiap varian dikurangi (potong otomatis) dan satu baris
 *   stock_mutations (type=out, reason=terjual) ditulis sebagai jejak audit,
 *   semuanya dalam transaksi yang sama.
 *
 * Harga dibaca dari database (product_variants.price), bukan dari body request,
 * supaya total transaksi tidak bisa diubah dari sisi browser.
 *
 * Endpoint ini boleh dipanggil Kasir maupun Owner: checkout memang tugas Kasir.
 * Yang dibutuhkan hanya Bearer token (auth:sanctum di routes/api.php).
 */
class CheckoutController extends Controller
{
    /**
     * POST /api/checkout/validasi
     *
     * Cek ketersediaan stok tanpa mengubah apa pun. Berguna sebelum kasir
     * menekan "BAYAR & CETAK": UI bisa menampilkan item mana yang stoknya
     * kurang tanpa risiko memotong stok dua kali.
     */
    public function validasi(CheckoutRequest $request): JsonResponse
    {
        $items = $request->validated()['items'];

        $varian = ProductVariant::query()
            ->whereIn('id', array_column($items, 'varian_id'))
            ->with('product')
            ->get()
            ->keyBy('id');

        $hasil = [];
        $kurang = [];
        $total = 0;

        foreach ($items as $item) {
            /** @var ProductVariant $v */
            $v = $varian->get((int) $item['varian_id']);
            $butuh = (int) $item['jumlah'];
            $tersedia = (int) $v->stock;
            $cukup = $butuh <= $tersedia;

            $total += $v->price * $butuh;

            if (! $cukup) {
                $kurang[] = $v->sku;
            }

            $hasil[] = [
                'varian_id' => $v->id,
                'sku' => $v->sku,
                'nama' => $v->product?->name,
                'ukuran' => $v->size,
                'warna' => $v->color,
                'harga' => $v->price,
                'jumlah' => $butuh,
                'stok_tersedia' => $tersedia,
                'stok_kurang' => $cukup ? 0 : $butuh - $tersedia,
                'cukup' => $cukup,
                'subtotal' => $v->price * $butuh,
            ];
        }

        $pesan = $kurang === []
            ? 'Semua item mencukupi — stok siap dipotong saat bayar.'
            : 'Stok kurang untuk '.count($kurang).' item: '.implode(', ', $kurang).'.';

        return $this->success(message: $pesan, data: [
            'stok_cukup' => $kurang === [],
            'item' => $hasil,
            'total_harga' => $total,
            'item_kurang' => $kurang,
        ]);
    }

    /**
     * POST /api/checkout
     *
     * Inti Issue #42: validasi ketersediaan stok lalu potong stok otomatis.
     */
    public function store(CheckoutRequest $request): JsonResponse
    {
        $data = $request->validated();
        $items = $data['items'];
        $tanggal = $data['tanggal'] ?? now()->toDateString();

        $ringkasan = DB::transaction(function () use ($request, $items, $tanggal): array {
            // Kunci baris varian yang dipakai transaksi ini supaya dua kasir yang
            // menjual SKU yang sama secara bersamaan tidak bisa sama-sama lolos
            // cek stok (stok tidak sampai minus).
            $varian = ProductVariant::query()
                ->whereIn('id', array_column($items, 'varian_id'))
                ->with('product')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // 1) VALIDASI: tolak bila ada satu saja item yang melebihi stok.
            $kurang = [];
            foreach ($items as $item) {
                $id = (int) $item['varian_id'];
                /** @var ProductVariant|null $v */
                $v = $varian->get($id);

                if ($v === null) {
                    throw ValidationException::withMessages([
                        'items' => 'Varian '.$id.' tidak ditemukan.',
                    ]);
                }

                if ((int) $item['jumlah'] > (int) $v->stock) {
                    $kurang[] = sprintf(
                        '%s (butuh %d, stok tersisa %d)',
                        $v->sku,
                        (int) $item['jumlah'],
                        (int) $v->stock,
                    );
                }
            }

            if ($kurang !== []) {
                // Rollback otomatis: belum ada stok yang tersentuh di jalur ini.
                throw ValidationException::withMessages([
                    'stok' => 'Stok tidak mencukupi: '.implode('; ', $kurang).'.',
                    'item_kurang' => $kurang,
                ]);
            }

            // 2) POTONG STOK OTOMATIS + catat jejak auditnya.
            $rincian = [];
            $total = 0;

            foreach ($items as $item) {
                /** @var ProductVariant $v */
                $v = $varian->get((int) $item['varian_id']);
                $butuh = (int) $item['jumlah'];
                $sebelum = (int) $v->stock;

                $v->decrement('stock', $butuh);

                StockMutation::create([
                    'type' => StockMutation::TYPE_OUT,
                    'product_variant_id' => $v->id,
                    'branch_id' => $v->branch_id,
                    'quantity' => $butuh,
                    'reason' => StockMutation::SOLD_REASON,
                    'keterangan' => 'Potongan stok otomatis saat checkout kasir.',
                    'occurred_at' => $tanggal,
                    'user_id' => $request->user()?->id,
                ]);

                $subtotal = (int) $v->price * $butuh;
                $total += $subtotal;

                $rincian[] = [
                    'varian_id' => $v->id,
                    'sku' => $v->sku,
                    'nama' => $v->product?->name,
                    'ukuran' => $v->size,
                    'warna' => $v->color,
                    'harga' => (int) $v->price,
                    'jumlah' => $butuh,
                    'subtotal' => $subtotal,
                    'stok_sebelum' => $sebelum,
                    'stok_sesudah' => $sebelum - $butuh,
                    'stok_menipis' => ($sebelum - $butuh) <= (int) $v->min_stock,
                ];
            }

            return ['item' => $rincian, 'total' => $total];
        });

        // 3) Catat baris transactions — ini yang dibaca kartu Total Omset dan
        //    grafik penjualan, jadi angka kartu == angka grafik == stok terpotong.
        $metodeBayar = (string) $request->input('metode_bayar', 'tunai');
        $channel = $request->input('channel');

        // Kiriman lama 'qris' dipetakan ke transfer + qris.
        if ($metodeBayar === 'qris') {
            $metodeBayar = 'transfer';
            $channel = $channel ?: 'qris';
        }
        if ($metodeBayar !== 'transfer') {
            $channel = null;
        }

        // branch_id TIDAK BOLEH NULL: owner tidak punya branch_id, dan transaksi
        // NULL membuat kartu per cabang kosong / nama cabang "-".
        $branchId = $request->input('branch_id')
            ?? $request->user()?->branch_id
            ?? DB::table('branches')->min('id');

        $transaksi = DB::table('transactions')->insertGetId([
            'user_id' => $request->user()?->id,
            'branch_id' => $branchId ? (int) $branchId : null,
            'metode_bayar' => $metodeBayar,
            'channel' => $channel ? (string) $channel : null,
            'total' => $ringkasan['total'],
            'jumlah_unit' => array_sum(array_column($ringkasan['item'], 'jumlah')),
            'items' => json_encode($ringkasan['item'], JSON_UNESCAPED_UNICODE),
            'tanggal' => $tanggal,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $this->success(
            message: 'Checkout berhasil — stok sudah dipotong otomatis.',
            data: [
                'transaksi' => [
                    'id' => $transaksi,
                    'tanggal' => $tanggal,
                    'kasir' => $request->user()?->name,
                    'jumlah_item' => count($ringkasan['item']),
                    'total_unit' => array_sum(array_column($ringkasan['item'], 'jumlah')),
                    'total_harga' => $ringkasan['total'],
                    'metode_bayar' => $metodeBayar,
                ],
                'item' => $ringkasan['item'],
                'stok_menipis' => array_values(array_filter(
                    $ringkasan['item'],
                    fn (array $i): bool => (bool) $i['stok_menipis']
                )),
            ],
            status: 201,
        );
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function success(string $message, array $data = [], int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

}
