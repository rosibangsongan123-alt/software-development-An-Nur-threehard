<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\CashClosing;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * Daily Cash Closing API (Issue #34).
 *
 * Tutup kasir harian: bandingkan kas dari sistem (transaksi) dengan perhitungan
 * fisik uang di laci, catat selisihnya.
 *
 * GET    /api/cash-closing?date=YYYY-MM-DD   -> rekap kas (sistem vs fisik)
 * POST   /api/cash-closing                   -> simpan / update tutup kasir
 *
 * Body POST:
 *   tanggal?     YYYY-MM-DD (default hari ini)
 *   modal_awal?  int, kas awal kasir (default 500000)
 *   uang_fisik   int wajib, uang tunai fisik di laci (rupiah)
 *   keterangan?  alasan selisih (wajib bila uang_fisik != total_seharusnya)
 *
 * Butuh Bearer token (auth:sanctum). Kasir hanya buka closing sendiri;
 * Owner boleh semua.
 */
class CashClosingController extends Controller
{
    /** GET /api/cash-closing — rekap tutup kasir harian. */
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();
        $tanggal = Carbon::parse($request->query('date', now()->toDateString()))->toDateString();

        $closing = CashClosing::query()
            ->where('tanggal', $tanggal)
            ->when(!$user?->isOwner(), fn ($q) => $q->where('user_id', $user?->id))
            ->when($user?->isOwner() && $request->filled('branch_id'),
                fn ($q) => $q->where('branch_id', (int) $request->query('branch_id')))
            ->with(['user:id,name', 'branch:id,name'])
            ->orderByDesc('created_at')
            ->first();

        return response()->json([
            'success' => true,
            'message' => 'Rekap tutup kasir berhasil diambil.',
            'data' => [
                'tanggal' => $tanggal,
                'closing' => $closing ? $this->payload($closing) : null,
                'sistem' => $this->angkaSistem($tanggal, $user),
            ],
        ], 200);
    }

    /** POST /api/cash-closing — simpan tutup kasir harian. */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'tanggal' => 'nullable|date',
            'modal_awal' => 'nullable|integer|min:0',
            'uang_fisik' => 'required|integer|min:0',
            'keterangan' => 'nullable|string|max:500',
        ], [
            'uang_fisik.required' => 'Total uang fisik di laci wajib diisi.',
            'uang_fisik.integer' => 'Total uang fisik harus berupa angka.',
            'uang_fisik.min' => 'Total uang fisik tidak boleh negatif.',
            'keterangan.max' => 'Keterangan maksimal 500 karakter.',
        ]);

        $user = $request->user();
        $tanggal = $data['tanggal'] ?? now()->toDateString();
        $modalAwal = (int) ($data['modal_awal'] ?? 500000);
        $uangFisik = (int) $data['uang_fisik'];

        // Angka sistem dari transaksi hari itu (dihitung server, jangan dipercaya dari body).
        $sistem = $this->angkaSistem($tanggal, $user);
        $totalSeharusnya = $modalAwal + $sistem['total_tunai'];
        $selisih = $uangFisik - $totalSeharusnya;

        // Keterangan wajib bila ada selisih.
        if ($selisih !== 0 && empty($data['keterangan'])) {
            return response()->json([
                'success' => false,
                'message' => 'Keterangan wajib diisi karena terdapat selisih kas.',
                'errors' => ['keterangan' => ['Tuliskan alasan selisih uang kas.']],
            ], 422);
        }

        // Branch: punya kabab, kasir ambil dari dirinya sendiri.
        $branchId = $user?->branch_id;
        if ($user?->isOwner() && $request->filled('branch_id')) {
            $branchId = (int) $request->input('branch_id');
        }

        $closing = CashClosing::updateOrCreate(
            ['tanggal' => $tanggal, 'user_id' => $user?->id],
            [
                'branch_id' => $branchId,
                'modal_awal' => $modalAwal,
                'total_tunai' => $sistem['total_tunai'],
                'total_transfer' => $sistem['total_transfer'],
                'total_seharusnya' => $totalSeharusnya,
                'uang_fisik' => $uangFisik,
                'selisih' => $selisih,
                'keterangan' => $data['keterangan'] ?? null,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Tutup kasir '.($closing->wasRecentlyCreated ? 'disimpan' : 'diperbarui').'.',
            'data' => [
                'closing' => $this->payload($closing->load(['user:id,name', 'branch:id,name'])),
                'selisih_label' => $closing->selisihLabel(),
            ],
        ], 201);
    }

    /** Hitung angka kas dari transaksi hari ini untuk tanggal + user (atau semua kasir kalau Owner). */
    private function angkaSistem(string $tanggal, ?object $user): array
    {
        // whereDate() wajib: kolom tanggal di SQLite bisa tersimpan
        // "2026-12-09 00:00:00", where() persis akan selalu 0.
        $base = fn () => Transaction::query()
            ->whereDate('tanggal', $tanggal)
            ->when($user !== null && !$user->isOwner(), fn ($q) => $q->where('user_id', $user->id));

        $totalTunai = (int) $base()->where('metode_bayar', 'tunai')->sum('total');
        $totalTransfer = (int) $base()->where('metode_bayar', 'transfer')->sum('total');

        return [
            'total_tunai' => $totalTunai,
            'total_transfer' => $totalTransfer,
            'total_unit' => (int) $base()->sum('jumlah_unit'),
            'jumlah_transaksi' => (int) $base()->count(),
        ];
    }

    /** Bentuk JSON satu closing. */
    private function payload(CashClosing $closing): array
    {
        return [
            'id' => $closing->id,
            'tanggal' => $closing->tanggal?->toDateString(),
            'user_id' => $closing->user_id,
            'kasir' => $closing->user?->name ?? '',
            'branch_id' => $closing->branch_id,
            'cabang' => $closing->branch?->name ?? '',
            'modal_awal' => $closing->modal_awal,
            'total_tunai' => $closing->total_tunai,
            'total_transfer' => $closing->total_transfer,
            'total_seharusnya' => $closing->total_seharusnya,
            'uang_fisik' => $closing->uang_fisik,
            'selisih' => $closing->selisih,
            'selisih_label' => $closing->selisihLabel(),
            'keterangan' => $closing->keterangan,
            'disimpan_pada' => $closing->created_at?->toDateTimeString(),
            'diperbarui_pada' => $closing->updated_at?->toDateTimeString(),
        ];
    }
}
