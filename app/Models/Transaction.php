<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Transaksi selesai (Issue #44).
 *
 * Berbeda dengan TransactionDraft (#43) yang belum dibayar: baris di tabel
 * `transactions` adalah penjualan yang sudah lunas — stoknya sudah dipotong
 * oleh endpoint checkout (#42), tinggal record-nya disimpan di sini.
 *
 * @property int $id
 * @property int|null $user_id kasir yang melayani
 * @property int|null $branch_id cabang tempat transaksi
 * @property string $metode_bayar tunai | transfer | qris
 * @property int $total nilai transaksi (rupiah)
 * @property int $jumlah_unit total unit semua item
 * @property array|null $items snapshot isi keranjang (JSON)
 * @property string $tanggal tanggal transaksi
 */
#[Fillable(['user_id', 'branch_id', 'metode_bayar', 'channel', 'total', 'jumlah_unit', 'items', 'tanggal'])]
class Transaction extends Model
{
    /** Metode bayar yang dikenali UI kasir. */
    public const METHODS = ['tunai', 'transfer'];

    /**
     * Pilihan di bawah metode Transfer. QRIS bukan metode bayar tersendiri
     * lagi — ia salah satu channel transfer (Issue #44 revisi).
     * key => label untuk tampilan.
     *
     * @var array<string, string>
     */
    public const CHANNELS = [
        'qris' => 'QRIS',
        'dana' => 'DANA',
        'ovo' => 'OVO',
        'gopay' => 'GoPay',
        'shopeepay' => 'ShopeePay',
        'bri' => 'BRI',
        'bca' => 'BCA',
        'mandiri' => 'Mandiri',
        'bni' => 'BNI',
    ];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'user_id' => 'integer',
            'branch_id' => 'integer',
            'total' => 'integer',
            'jumlah_unit' => 'integer',
            'tanggal' => 'date',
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

    /** Label metode bayar + channel untuk tampilan FE, mis. "Transfer (QRIS)". */
    public function metodeLabel(): string
    {
        $metode = ucfirst($this->metode_bayar ?: 'tunai');

        if ($this->metode_bayar !== 'transfer' || !$this->channel) {
            return $metode;
        }

        return $metode.' ('.(self::CHANNELS[$this->channel] ?? ucfirst($this->channel)).')';
    }
}
