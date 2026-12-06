<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Catatan pergerakan stok (Issue #26 — stok keluar, Issue #27 — stok masuk).
 *
 * quantity selalu positif; arah (keluar/masuk) dibaca dari kolom $type.
 * Stok tersisa tidak disimpan di sini, hanya di product_variants.stock.
 *
 * @property int $id
 * @property string $type            out | in
 * @property int $product_variant_id
 * @property int|null $branch_id
 * @property int $quantity
 * @property string $reason          rusak | hilang | retur | sample | masuk
 * @property string|null $supplier   nama supplier / nomor PO (stok masuk, Issue #27)
 * @property string $keterangan      alasan detail (wajib untuk stok keluar)
 * @property string $occurred_at     tanggal kejadian (Y-m-d)
 * @property int|null $user_id       user yang mencatat
 */
#[Fillable(['type', 'product_variant_id', 'branch_id', 'quantity', 'reason', 'supplier', 'keterangan', 'occurred_at', 'user_id'])]
class StockMutation extends Model
{
    public const TYPE_OUT = 'out';
    public const TYPE_IN = 'in';

    /** Alasan yang dikenali untuk stok keluar (dropdown FE stok_keluar). */
    public const OUT_REASONS = ['rusak', 'hilang', 'retur', 'sample'];

    /**
     * Alasan baku untuk stok masuk (Issue #27). FE stok_masuk tidak punya dropdown
     * alasan — sumber barang dicatat di kolom $supplier, jadi semua mutasi masuk
     * memakai satu alasan baku ini.
     */
    public const IN_REASON = 'masuk';

    /** Label badge FE per alasan (view owner/stok_keluar & owner/stok_masuk). */
    public const REASON_LABELS = [
        'rusak' => 'Barang Rusak / Cacat',
        'hilang' => 'Barang Hilang / Selisih',
        'retur' => 'Retur ke Supplier',
        'sample' => 'Display / Sample Toko',
        'masuk' => 'Stok Masuk',
    ];

    protected function casts(): array
    {
        return [
            'product_variant_id' => 'integer',
            'branch_id' => 'integer',
            'quantity' => 'integer',
            'user_id' => 'integer',
            'occurred_at' => 'date:Y-m-d',
        ];
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
