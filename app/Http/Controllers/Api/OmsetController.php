<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * Omset & Grafik Penjualan.
 *
 * GET /api/omset              total omset satu tanggal (?date=YYYY-MM-DD)
 * GET /api/omset/chart?filter=... series grafik (hari|minggu|bulan|tahun)
 * GET /api/omset/branch/{id}  semua transaksi satu cabang pada tanggal itu
 */
class OmsetController extends Controller
{
    /** GET /api/omset — total omset hari ini (dari tabel transactions). */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $tanggal = Carbon::parse($request->query('date', now()->toDateString()))->toDateString();
        $branchId = $request->query('branch_id');

        // Owner bisa filter by branch_id; kasir hanya lihat transaksinya sendiri.
        $scope = function () use ($user, $tanggal, $branchId) {
            return Transaction::query()
                ->whereDate('tanggal', $tanggal)
                ->when($user !== null && !$user->isOwner(), fn ($q) => $q->where('user_id', $user->id))
                ->when($branchId !== null, fn ($q) => $q->where('branch_id', (int) $branchId));
        };

        $totalOmset = (int) $scope()->sum('total');
        $jumlahTransaksi = (int) $scope()->count();

        // Kalau owner dan tidak filter branch: hitung per cabang untuk dropdown/kartu
        $perCabang = [];
        if ($user !== null && $user->isOwner() && $branchId === null) {
            // Transaksi lama / transaksi Owner bisa tersimpan branch_id NULL.
            // Supaya angka per cabang tidak Rp0 semua, baris NULL dihitung ke cabang pertama.
            $defaultBranchId = (int) Branch::query()->orderBy('id')->value('id');

            $perCabang = Branch::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get()
                ->map(function ($cabang) use ($tanggal, $defaultBranchId) {
                    $scope = fn ($q) => $q->whereDate('tanggal', $tanggal)->where(function ($qq) use ($cabang, $defaultBranchId) {
                        $qq->where('branch_id', $cabang->id);
                        if ((int) $cabang->id === $defaultBranchId) {
                            $qq->orWhereNull('branch_id');
                        }
                    });
                    $total = Transaction::query()->where($scope)->sum('total');
                    $count = Transaction::query()->where($scope)->count();
                    return [
                        'id' => $cabang->id,
                        'nama' => $cabang->name,
                        'total_omset' => (int) $total,
                        'jumlah_transaksi' => (int) $count,
                    ];
                })
                ->toArray();
        }

        return response()->json([
            'success' => true,
            'message' => 'Total omset berhasil diambil.',
            'data' => [
                'tanggal' => $tanggal,
                'total_omset' => $totalOmset,
                'jumlah_transaksi' => $jumlahTransaksi,
                'per_cabang' => $perCabang,
            ],
        ], 200);
    }

    /** GET /api/omset/branch/{id} — detail semua transaksi satu cabang. */
    public function transactions(Request $request, int $branchId): JsonResponse
    {
        $user = $request->user();
        $tanggal = Carbon::parse($request->query('date', now()->toDateString()))->toDateString();

        // Kasir hanya boleh lihat cabangnya sendiri.
        if ($user !== null && !$user->isOwner() && $user->branch_id !== $branchId) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak.',
                'errors' => [],
            ], 403);
        }

        $transaksi = Transaction::query()
            ->whereDate('tanggal', $tanggal)
            ->where(function ($q) use ($branchId) {
                $q->where('branch_id', $branchId);
                // Transaksi lama tanpa cabang (branch_id NULL) dianggap milik cabang pertama,
                // sama seperti perhitungan kartu per cabang.
                $firstId = (int) Branch::query()->orderBy('id')->value('id');
                if ($firstId === $branchId) {
                    $q->orWhereNull('branch_id');
                }
            })
            ->with(['user:id,name'])
            ->orderByDesc('id')
            ->get()
            ->map(function ($trx) {
                return [
                    'id' => $trx->id,
                    'tanggal' => $trx->tanggal?->toDateString(),
                    'kasir' => $trx->user?->name ?? '',
                    'metode_bayar' => $trx->metode_bayar,
                    'channel' => $trx->channel,
                    'label_bayar' => $trx->metodeLabel(),
                    'total' => (int) $trx->total,
                    'jumlah_unit' => (int) $trx->jumlah_unit,
                    'items' => $trx->items,
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Transaksi cabang berhasil diambil.',
            'data' => [
                'tanggal' => $tanggal,
                'branch_id' => $branchId,
                'transaksi' => $transaksi,
            ],
        ], 200);
    }

    /** GET /api/omset/chart — data grafik penjualan per bucket filter (hari/minggu/bulan/tahun). */
    public function chart(Request $request): JsonResponse
    {
        $user = $request->user();
        $filter = (string) $request->query('filter', 'minggu');
        $ref = Carbon::parse($request->query('date', now()->toDateString()));

        if (!in_array($filter, ['hari', 'minggu', 'bulan', 'tahun'], true)) {
            $filter = 'minggu';
        }

        $buckets = [];
        if ($filter === 'hari') {
            // 24 jam hari ini (00..23) — label jam tanpa zona shift agar stable
            $dateStr = $ref->toDateString();
            for ($h = 0; $h < 24; $h++) {
                $startH = Carbon::parse($dateStr . ' ' . str_pad($h, 2, '0', STR_PAD_LEFT) . ':00:00');
                $endH = $startH->copy()->addHour();
                $buckets[] = ['label' => str_pad($h, 2, '0', STR_PAD_LEFT) . ':00', 'start' => $startH, 'end' => $endH];
            }
        } elseif ($filter === 'minggu') {
            // Senin–Minggu minggu ini (Asia/Jakarta via app timezone)
            $start = $ref->copy()->startOfWeek(Carbon::MONDAY);
            $labels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
            for ($i = 0; $i < 7; $i++) {
                $buckets[] = ['label' => $labels[$i], 'start' => $start->copy()->addDays($i), 'end' => $start->copy()->addDays($i)];
            }
        } elseif ($filter === 'bulan') {
            $start = $ref->copy()->startOfMonth();
            for ($w = 0; $w < 4; $w++) {
                $s = $start->copy()->addWeeks($w);
                $e = $s->copy()->addDays(6)->min($ref->copy()->endOfMonth());
                $buckets[] = ['label' => 'Minggu '.($w + 1), 'start' => $s, 'end' => $e];
            }
        } else { // tahun
            $buckets = [];
            foreach ([1,2,3,4,5,6,7,8,9,10,11,12] as $m) {
                $labelsMap = [1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',7=>'Jul',8=>'Agu',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des'];
                $monthYear = $ref->copy()->month($m);
                $buckets[] = ['label' => $labelsMap[$m], 'start' => $monthYear->copy()->startOfMonth(), 'end' => $monthYear->copy()->endOfMonth()];
            }
        }

        $series = array_map(function (array $b) use ($user) {
            // whereDate wajib: kolom tanggal bisa tersimpan "2026-12-07 00:00:00",
            // whereBetween string polos bikin bucket 1 hari selalu nol.
            $range = fn ($q) => $q
                ->whereDate('tanggal', '>=', $b['start']->toDateString())
                ->whereDate('tanggal', '<=', $b['end']->toDateString())
                ->when($user !== null && !$user->isOwner(), fn ($qq) => $qq->where('user_id', $user->id));
            $total = (int) Transaction::query()->where($range)->sum('total');
            $count = (int) Transaction::query()->where($range)->count();
            return ['label' => $b['label'], 'total' => $total, 'jumlah_transaksi' => $count];
        }, $buckets);

        return response()->json([
            'success' => true,
            'message' => 'Data grafik berhasil diambil.',
            'data' => [
                'filter' => $filter,
                'referensi' => $ref->toDateString(),
                'series' => $series,
            ],
        ], 200);
    }

    /**
     * GET /api/omset/sempurna — total omset seluruh masa (tanpa filter tanggal)
     *           + breakdown per cabang.
     */
    public function sempurna(Request $request): JsonResponse
    {
        $user = $request->user();

        // Semua transaksi yang belum di-void.
        $q = Transaction::query()
            ->whereNotNull('total')
            ->when($user !== null && !$user->isOwner(), fn ($qq) => $qq->where('user_id', $user->id))
            ->when($user !== null && !$user->isOwner(), fn ($qq) => $qq->where('branch_id', $user->branch_id ?? 0));

        $totalOmset = (int) $q->sum('total');
        $jumlahTransaksi = (int) $q->count();

        // Per-cabang all-time (hanya owner).
        $perCabangAll = [];
        if ($user && $user->isOwner()) {
            foreach (Branch::query()->orderBy('id')->get() as $b) {
                $perCabangAll[(int) $b->id] = [
                    'id' => (int) $b->id,
                    'nama' => $b->name,
                    'total_omset' => 0,
                    'jumlah_transaksi' => 0,
                ];
            }

            $rows = Transaction::query()
                ->whereNotNull('total')
                ->get();

            foreach ($rows as $t) {
                $bid = $t->branch_id;
                // branch_id NULL → hitung ke cabang pertama
                if ($bid === null || $bid === 0) {
                    $bid = (int) Branch::query()->min('id');
                }
                if (!isset($perCabangAll[$bid])) {
                    $perCabangAll[$bid] = [
                        'id' => $bid,
                        'nama' => 'Unknown',
                        'total_omset' => 0,
                        'jumlah_transaksi' => 0,
                    ];
                }
                $perCabangAll[$bid]['total_omset'] += (int) $t->total;
                $perCabangAll[$bid]['jumlah_transaksi']++;
            }
        }

        return response()->json([
            'success' => true,
            'data' => [
                'total_omset' => $totalOmset,
                'jumlah_transaksi' => $jumlahTransaksi,
                'per_cabang_all' => array_values($perCabangAll),
            ],
        ], 200);
    }

    /**
     * GET /api/omset/branch/{id}/all — semua transaksi satu cabang tanpa filter tanggal.
     */
    public function allTransactions(Request $request, int $branchId): JsonResponse
    {
        $user = $request->user();
        if ($user && !$user->isOwner() && $user->branch_id !== $branchId) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $firstId = (int) Branch::query()->min('id');

        $transaksi = Transaction::query()
            ->where(function ($q) use ($branchId, $firstId) {
                $q->where('branch_id', $branchId);
                if ($firstId == $branchId) {
                    $q->orWhereNull('branch_id');
                }
            })
            ->whereNotNull('total')
            ->with(['user:id,name'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get()
            ->map(function ($trx) {
                $itemsRaw = is_array($trx->items) ? $trx->items : json_decode($trx->items ?? '[]', true);
                $sku = [];
                foreach ((array) $itemsRaw as $it) {
                    $sku[] = ($it['nama'] ?? $it['sku'] ?? 'Produk') . ' x' . ($it['jumlah'] ?? 0);
                }

                $d = Carbon::parse($trx->tanggal);

                return [
                    'id' => $trx->id,
                    'tanggal' => $d->format('d M Y'),
                    'jam' => $d->format('H:i'),
                    'kasir' => $trx->user?->name ?? '-',
                    'label_bayar' => $trx->metodeLabel(),
                    'item' => implode(', ', $sku) ?: '-',
                    'total' => (int) $trx->total,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'cabang_id' => $branchId,
                'transaksi' => $transaksi,
            ],
        ], 200);
    }
}
