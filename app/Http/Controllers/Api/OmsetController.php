<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Omset & Grafik Penjualan.
 *
 * GET /api/omset              total omset satu tanggal (?date=YYYY-MM-DD)
 * GET /api/omset/chart?filter=... series grafik (hari|minggu|bulan|tahun)
 * GET /api/omset/branch/{id}  semua transaksi satu cabang pada tanggal itu
 *
 * Sumber angka = tabel `transactions` (kolom `total`), BUKAN hitung ulang
 * stock_mutations. Kartu "Total Omset Hari Ini" dan bar grafik jadi selalu
 * sinkron karena membaca baris yang sama. Transaksi void diabaikan.
 * Kasir hanya menerima transaksi cabangnya; owner semua.
 */
class OmsetController extends Controller
{
    /**
     * Query dasar transaksi sah (belum di-void) + batas akses user.
     */
    private function baseQuery(Request $request)
    {
        $user = $request->user();
        $q = DB::table('transactions')->whereNull('voided_at');

        if ($user && $user->role !== 'owner' && $user->branch_id) {
            $q->where('branch_id', $user->branch_id);
        }

        return $q;
    }

    private function namaUser($id): string
    {
        return $id ? (string) (DB::table('users')->where('id', (int) $id)->value('name') ?: '-') : '-';
    }

    private function namaCabang($id): string
    {
        return $id ? (string) (DB::table('branches')->where('id', (int) $id)->value('name') ?: '-') : '-';
    }

    /**
     * ID cabang pertama (terkecil) — dipakai untuk menampung baris lama
     * yang branch_id-nya NULL (transaksi owner sebelum perbaikan).
     */
    private function cabangPertama(): int
    {
        return (int) DB::table('branches')->min('id');
    }

    private function tanggalIndo($value): string
    {
        static $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $d = Carbon::parse($value);

        return $d->day . ' ' . $bulan[(int) $d->month] . ' ' . $d->year;
    }

    /**
     * GET /api/omset
     *
     * Total omset satu tanggal (+ per_cabang bila ?per_cabang).
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $date = (string) $request->query('date', now()->toDateString());
        $isOwner = $user && $user->role === 'owner';

        $rows = $this->baseQuery($request)
            ->whereDate('tanggal', $date)
            ->orderByDesc('id')
            ->get();

        $cabangPertama = $this->cabangPertama();

        // branch_id NULL = transaksi owner lama sebelum perbaikan. Hitung ke
        // cabang pertama supaya kartu cabang tidak kosong dan namanya ada.
        $effBranch = function ($bid) use ($cabangPertama) {
            $bid = (int) $bid;

            return $bid > 0 ? $bid : $cabangPertama;
        };

        $rincian = [];
        foreach ($rows as $t) {
            $items = json_decode((string) $t->items, true) ?: [];
            $detail = [];
            foreach ($items as $it) {
                $detail[] = ($it['nama'] ?? ($it['sku'] ?? 'Produk')) . ' x' . ($it['jumlah'] ?? 0);
            }

            $rincian[] = [
                'id' => $t->id,
                'tanggal' => $this->tanggalIndo($t->tanggal),
                'sku' => implode(', ', $detail) ?: '-',
                'kasir' => $this->namaUser($t->user_id),
                'cabang' => $this->namaCabang($effBranch($t->branch_id)),
                'jumlah' => (int) $t->jumlah_unit,
                'harga_satuan' => (int) $t->total,
                'subtotal' => (int) $t->total,
                'label_bayar' => $t->metode_bayar === 'transfer'
                    ? ('Transfer' . ($t->channel ? ' ' . strtoupper((string) $t->channel) : ''))
                    : 'Tunai',
            ];
        }

        $data = [
            'tanggal' => $date,
            'total_omset' => (int) $rows->sum('total'),
            'jumlah_transaksi' => count($rincian),
            'rincian' => $rincian,
        ];

        if ($isOwner) {
            // Halaman Total Omset selalu butuh rincian per cabang untuk kartu.
            // Semua cabang dikirim (walau omset 0) supaya nama cabang selalu ada.
            $perCabang = [];
            foreach (DB::table('branches')->orderBy('id')->get() as $b) {
                $perCabang[(int) $b->id] = [
                    'id' => (int) $b->id,
                    'nama' => (string) $b->name,
                    'cabang_id' => (int) $b->id,
                    'cabang' => (string) $b->name,
                    'total_omset' => 0,
                    'jumlah_transaksi' => 0,
                ];
            }

            foreach ($rows as $t) {
                $bid = $effBranch($t->branch_id);
                if (! isset($perCabang[$bid])) {
                    $perCabang[$bid] = [
                        'id' => $bid,
                        'nama' => $this->namaCabang($bid),
                        'cabang_id' => $bid,
                        'cabang' => $this->namaCabang($bid),
                        'total_omset' => 0,
                        'jumlah_transaksi' => 0,
                    ];
                }
                $perCabang[$bid]['total_omset'] += (int) $t->total;
                $perCabang[$bid]['jumlah_transaksi']++;
            }
            $data['per_cabang'] = array_values($perCabang);
        }

        return response()->json([
            'success' => true,
            'message' => 'Total omset berhasil diambil.',
            'data' => $data,
        ], 200);
    }

    /**
<<<<<<< HEAD
     * GET /api/omset/sempurna — total omset seluruh masa (tanpa filter tanggal).
     */
    public function sempurna(Request $request): JsonResponse
    {
        $user = $request->user();
        $q = DB::table('transactions')->whereNull('voided_at');

        if ($user && $user->role !== 'owner' && $user->branch_id) {
            $q->where('branch_id', $user->branch_id);
        }

        $total = (int) $q->sum('total');
        $jumlah = (int) $q->count();

        // Per cabang all-time (hanya owner).
        $perCabangAll = [];
        if ($user && $user->role === 'owner') {
            $cabangPertama = $this->cabangPertama();
            foreach (DB::table('branches')->orderBy('id')->get() as $b) {
                $perCabangAll[(int) $b->id] = [
                    'id' => (int) $b->id,
                    'nama' => (string) $b->name,
                    'total_omset' => 0,
                    'jumlah_transaksi' => 0,
                ];
            }

            $rowsAll = DB::table('transactions')
                ->whereNull('voided_at')
                ->get();

            $effBranch = function ($bid) use ($cabangPertama) {
                $bid = (int) $bid;
                return $bid > 0 ? $bid : $cabangPertama;
            };

            foreach ($rowsAll as $t) {
                $bid = $effBranch($t->branch_id);
                if (! isset($perCabangAll[$bid])) {
                    $perCabangAll[$bid] = [
                        'id' => $bid,
                        'nama' => $this->namaCabang($bid),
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
            'message' => 'Total omset semua masa berhasil diambil.',
            'data' => [
                'total_omset' => $total,
                'jumlah_transaksi' => $jumlah,
                'per_cabang_all' => array_values($perCabangAll),
            ],
        ], 200);
    }

    /**
=======
>>>>>>> cadaba1010525817e7deb653b328df011ebd81aa
     * GET /api/omset/chart?filter=hari|minggu|bulan|tahun
     *
     * Series grafik. Semua bucket SELALU dikirim lengkap (termasuk nol)
     * supaya jumlah bar dan sumbu X stabil:
     *   hari   = 24 jam hari ini            (00 .. 23)
     *   minggu = Senin .. Minggu minggu ini
     *   bulan  = Minggu 1 .. Minggu 5 bulan ini
     *   tahun  = Jan .. Des tahun ini
     */
    public function chart(Request $request): JsonResponse
    {
        $filter = strtolower((string) $request->query('filter', 'minggu'));
        if (! in_array($filter, ['hari', 'minggu', 'bulan', 'tahun'], true)) {
            $filter = 'minggu';
        }

        $now = now();
        $buckets = $this->buckets($filter, $now);

        $from = $now->copy()->startOfDay();
        $to = $now->copy()->endOfDay();

        if ($filter === 'minggu') {
            $from = $now->copy()->startOfWeek(Carbon::MONDAY)->startOfDay();
            $to = $now->copy()->endOfWeek(Carbon::SUNDAY)->endOfDay();
        } elseif ($filter === 'bulan') {
            $from = $now->copy()->startOfMonth();
            $to = $now->copy()->endOfMonth()->endOfDay();
        } elseif ($filter === 'tahun') {
            $from = $now->copy()->startOfYear();
            $to = $now->copy()->endOfYear()->endOfDay();
        }

        $rows = $this->baseQuery($request)
            ->whereDate('tanggal', '>=', $from->toDateString())
            ->whereDate('tanggal', '<=', $to->toDateString())
            ->select('id', 'total', 'tanggal', 'created_at')
            ->get();

        foreach ($rows as $t) {
            // Kolom tanggal tanpa jam; filter hari memakai created_at.
            $acuan = $filter === 'hari'
                ? Carbon::parse($t->created_at ?: $t->tanggal)
                : Carbon::parse($t->tanggal);

            $idx = $this->bucketIndex($filter, $acuan);
            if ($idx !== null && isset($buckets[$idx])) {
                $buckets[$idx]['total'] += (int) $t->total;
                $buckets[$idx]['jumlah_transaksi']++;
            }
        }

        $series = array_values(array_map(function (array $b) {
            return [
                'label' => $b['label'],
                'total' => $b['total'],
                'jumlah_transaksi' => $b['jumlah_transaksi'],
            ];
        }, $buckets));

        return response()->json([
            'success' => true,
            'message' => 'Data grafik penjualan berhasil diambil.',
            'data' => [
                'filter' => $filter,
                'total_periode' => array_sum(array_column($series, 'total')),
                'jumlah_transaksi' => array_sum(array_column($series, 'jumlah_transaksi')),
                'series' => $series,
            ],
        ], 200);
    }

    /**
     * Kerangka bucket kosong berurutan sesuai filter.
     *
     * @return array<int, array{label:string,total:int,jumlah_transaksi:int}>
     */
    private function buckets(string $filter, Carbon $now): array
    {
        $out = [];

        if ($filter === 'hari') {
            for ($h = 0; $h < 24; $h++) {
                $out[$h] = ['label' => str_pad((string) $h, 2, '0', STR_PAD_LEFT), 'total' => 0, 'jumlah_transaksi' => 0];
            }

            return $out;
        }

        if ($filter === 'minggu') {
            foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $i => $label) {
                $out[$i] = ['label' => $label, 'total' => 0, 'jumlah_transaksi' => 0];
            }

            return $out;
        }

        if ($filter === 'bulan') {
            // Minggu 1..5 dalam bulan berjalan (tanggal 1-7, 8-14, dst).
            $jumlahPekan = (int) ceil($now->daysInMonth / 7);
            for ($w = 1; $w <= $jumlahPekan; $w++) {
                $out[$w] = ['label' => 'Minggu ' . $w, 'total' => 0, 'jumlah_transaksi' => 0];
            }

            return $out;
        }

        foreach (['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'] as $i => $label) {
            $out[$i + 1] = ['label' => $label, 'total' => 0, 'jumlah_transaksi' => 0];
        }

        return $out;
    }

    /**
     * Index bucket untuk satu waktu transaksi.
     */
    private function bucketIndex(string $filter, Carbon $waktu): ?int
    {
        return match ($filter) {
            'hari' => (int) $waktu->hour,
            'minggu' => ((int) $waktu->isoWeekday()) - 1,
            'bulan' => (int) ceil($waktu->day / 7),
            'tahun' => (int) $waktu->month,
            default => null,
        };
    }

    /**
     * GET /api/omset/branch/{branchId}
     * Semua transaksi satu cabang pada tanggal tertentu.
     */
    public function transactions(Request $request, int $branchId): JsonResponse
    {
        $user = $request->user();
        if ($user && $user->role !== 'owner' && (int) $user->branch_id !== $branchId) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak.',
            ], 403);
        }

        $date = (string) $request->query('date', now()->toDateString());
        $cabangPertama = $this->cabangPertama();

        $rows = DB::table('transactions')
            ->whereNull('voided_at')
            ->where(function ($q) use ($branchId, $cabangPertama) {
                $q->where('branch_id', $branchId);

                // Baris lama branch_id NULL dihitung ke cabang pertama
                // (filter harus sama dengan index() supaya kartu & tabel cocok).
                if ($branchId === $cabangPertama) {
                    $q->orWhereNull('branch_id');
                }
            })
            ->whereDate('tanggal', $date)
            ->orderByDesc('id')
            ->limit(100)
            ->get();

        $list = [];
        foreach ($rows as $t) {
            $items = json_decode((string) $t->items, true) ?: [];
            $sku = [];
            $itemList = [];
            foreach ($items as $it) {
                $nama = (string) ($it['nama'] ?? ($it['sku'] ?? 'Produk'));
                $sku[] = $nama . ' x' . ($it['jumlah'] ?? 0)
                    . ' @ Rp ' . number_format((int) ($it['harga'] ?? 0), 0, ',', '.');
                $itemList[] = [
                    'nama' => $nama,
                    'jumlah' => (int) ($it['jumlah'] ?? 0),
                    'harga' => (int) ($it['harga'] ?? 0),
                ];
            }

            $list[] = [
                'id' => $t->id,
                'tanggal' => $this->tanggalIndo($t->tanggal),
                'kasir' => $this->namaUser($t->user_id),
                'sku' => implode('<br>', $sku) ?: '-',
                'items' => $itemList,
                'total' => (int) $t->total,
                'label_bayar' => $t->metode_bayar === 'transfer'
                    ? ('Transfer' . ($t->channel ? ' ' . strtoupper((string) $t->channel) : ''))
                    : 'Tunai',
                'jumlah' => (int) $t->jumlah_unit,
                'subtotal' => (int) $t->total,
            ];
        }

        return response()->json([
            'success' => true,
            'message' => 'Transaksi cabang berhasil diambil.',
            'data' => [
                'tanggal' => $date,
                'cabang_id' => $branchId,
                'total_omset' => (int) $rows->sum('total'),
                'transaksi' => $list,
            ],
        ], 200);
    }
<<<<<<< HEAD

    /**
     * GET /api/omset/branch/{id}/all — semua transaksi cabang tanpa filter tanggal.
     */
    public function allTransactions(Request $request, int $branchId): JsonResponse
    {
        $user = $request->user();
        if ($user && $user->role !== 'owner' && (int) $user->branch_id !== $branchId) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak.',
            ], 403);
        }

        $cabangPertama = $this->cabangPertama();

        $rows = DB::table('transactions')
            ->whereNull('voided_at')
            ->where(function ($q) use ($branchId, $cabangPertama) {
                $q->where('branch_id', $branchId);
                if ($branchId === $cabangPertama) {
                    $q->orWhereNull('branch_id');
                }
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        // Hitung omset hari ini untuk cabang ini
        $today = now()->toDateString();
        $todayTotal = DB::table('transactions')
            ->whereNull('voided_at')
            ->where(function ($q) use ($branchId, $cabangPertama) {
                $q->where('branch_id', $branchId);
                if ($branchId === $cabangPertama) {
                    $q->orWhereNull('branch_id');
                }
            })
            ->whereDate('tanggal', $today)
            ->sum('total');

        $list = [];
        foreach ($rows as $t) {
            $items = json_decode((string) $t->items, true) ?: [];
            $sku = [];
            foreach ($items as $it) {
                $nama = (string) ($it['nama'] ?? ($it['sku'] ?? 'Produk'));
                $sku[] = $nama . ' x' . ($it['jumlah'] ?? 0);
            }

            // Format: DD MMM YYYY, HH:MM
            $d = Carbon::parse($t->tanggal);
            $jam = $d->format('H:i');

            $list[] = [
                'id' => $t->id,
                'tanggal' => $this->tanggalIndo($t->tanggal),
                'jam' => $jam,
                'kasir' => $this->namaUser($t->user_id),
                'item' => implode(', ', $sku) ?: '-',
                'total' => (int) $t->total,
                'label_bayar' => $t->metode_bayar === 'transfer'
                    ? ('Transfer' . ($t->channel ? ' ' . strtoupper((string) $t->channel) : ''))
                    : 'Tunai',
            ];
        }

        return response()->json([
            'success' => true,
            'message' => 'Semua transaksi cabang berhasil diambil.',
            'data' => [
                'cabang_id' => $branchId,
                'total_omset_semu_masa' => (int) $rows->sum('total'),
                'omset_hari_ini' => (int) $todayTotal,
                'transaksi' => $list,
            ],
        ], 200);
    }
=======
>>>>>>> cadaba1010525817e7deb653b328df011ebd81aa
}
