<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Tutup Kasir Harian (Issue #34).
 *
 * Satu baris = satu closing oleh satu kasir untuk satu tanggal.
 * Angka sistem dihitung dari transactions; angka fisik dari input kasir.
 *
 * @property int $id
 * @property int|null $user_id kasir yang menutup
 * @property int|null $branch_id cabang
 * @property string $tanggal tanggal tutup kasir
 * @property int $modal_awal kas awal / modal kasir (rupiah)
 * @property int $total_tunai pendapatan tunai hari itu (dari sistem)
 * @property int $total_transfer pendapatan transfer/QRIS hari itu (dari sistem)
 * @property int $total_seharusnya modal_awal + total_tunai
 * @property int $uang_fisik uang tunai fisik di laci (input kasir)
 * @property int $selisih uang_fisik - total_seharusnya (signed)
 * @property string|null $keterangan alasan selisih
 */
#[Fillable(['user_id', 'branch_id', 'tanggal', 'modal_awal', 'total_tunai', 'total_transfer', 'total_seharusnya', 'uang_fisik', 'selisih', 'keterangan'])]
class CashClosing extends Model
{
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'branch_id' => 'integer',
            'tanggal' => 'date',
            'modal_awal' => 'integer',
            'total_tunai' => 'integer',
            'total_transfer' => 'integer',
            'total_seharusnya' => 'integer',
            'uang_fisik' => 'integer',
            'selisih' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /** Label selisih untuk tampilan FE. */
    public function selisihLabel(): string
    {
        if ($this->selisih > 0) {
            return 'Surplus';
        }
        if ($this->selisih < 0) {
            return 'Kurang';
        }
        return 'Pas';
    }
}
