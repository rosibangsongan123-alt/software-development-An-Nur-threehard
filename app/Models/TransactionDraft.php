<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Draf transaksi — keranjang yang disimpan tapi BELUM dibayar (Issue #43).
 *
 * Stok varian tidak tersentuh selama masih berstatus draf. Saat draf dimuat
 * kembali ke keranjang dan kasir menekan bayar, pemotongan stok dilakukan
 * oleh endpoint checkout (Issue #42), bukan di sini.
 *
 * @property int $id
 * @property string $name label draf
 * @property int|null $user_id kasir pembuat
 * @property int|null $branch_id cabang tempat draf dibuat
 * @property array $items snapshot isi keranjang (JSON)
 * @property int $jumlah_unit total unit
 * @property int $total nilai draf (rupiah)
 * @property string $metode_bayar tunai | transfer | qris
 * @property string|null $catatan
 */
#[Fillable(['name', 'user_id', 'branch_id', 'items', 'jumlah_unit', 'total', 'metode_bayar', 'catatan'])]
class TransactionDraft extends Model
{
    /** Metode bayar yang dikenali UI kasir. */
    public const METHODS = ['tunai', 'transfer', 'qris'];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'user_id' => 'integer',
            'branch_id' => 'integer',
            'jumlah_unit' => 'integer',
            'total' => 'integer',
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

    /** Label metode bayar untuk tampilan FE. */
    public function metodeLabel(): string
    {
        return ucfirst($this->metode_bayar ?: 'tunai');
    }
}
