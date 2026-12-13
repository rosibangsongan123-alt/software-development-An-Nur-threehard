<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Satu transaksi penjualan dari kasir.
 *
 * Ini satu-satunya sumber angka omset: GET /api/omset (kartu) dan
 * GET /api/omset/chart (grafik) membaca tabel ini, jadi tidak ada lagi
 * selisih angka 250rb di kartu vs 500rb di grafik.
 *
 * @property int $id
 * @property int|null $user_id
 * @property int|null $branch_id
 * @property string $metode_bayar  tunai | transfer | qris
 * @property string|null $channel
 * @property int $total            rupiah
 * @property int $jumlah_unit
 * @property string|null $items    JSON: [{varian_id, sku, nama, harga, jumlah, subtotal}]
 * @property string $tanggal       Y-m-d
 * @property \Illuminate\Support\Carbon|null $voided_at
 */
class Transaction extends Model
{
    protected $table = 'transactions';

    protected $fillable = [
        'user_id', 'branch_id', 'metode_bayar', 'channel',
        'total', 'jumlah_unit', 'items', 'tanggal', 'voided_at',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'integer',
            'jumlah_unit' => 'integer',
            'tanggal' => 'date',
            'voided_at' => 'datetime',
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
}
