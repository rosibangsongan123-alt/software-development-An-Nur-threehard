<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Catatan pergerakan stok (Issue #26 — stok keluar, Issue #27 — stok masuk,
 * Issue #28 — stok opname).
 *
 * quantity selalu positif untuk tipe in/out; untuk tipe opname berisi
 * selisih stok fisik vs sistem (bisa negatif) sehingga arah perubahannya
 * diketahui dari tanda nilainya. Stok tersisa tidak disimpan di sini, hanya
 * di product_variants.stock.
 *
 * @property int $id
 * @property string $type            out | in | opname
 * @property int $product_variant_id
 * @property int|null $branch_id
 * @property int $quantity           positif untuk in/out, signed selisih untuk opname
 * @property string $reason          rusak | hilang | retur | sample | masuk | opname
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
    public const TYPE_OPNAME = 'opname';

    /** Alasan yang dikenali untuk stok keluar (dropdown FE stok_keluar). */
    public const OUT_REASONS = ['rusak', 'hilang', 'retur', 'sample'];

    /**
     * Alasan baku untuk stok masuk (Issue #27). FE stok_masuk tidak punya dropdown
     * alasan — sumber barang dicatat di kolom $supplier, jadi semua mutasi masuk
     * memakai satu alasan baku ini.
     */
    public const IN_REASON = 'masuk';

    /** Alasan baku untuk stok opname (Issue #28). */
    public const OPNAME_REASON = 'opname';

    /**
     * Alasan baku potongan stok karena barang terbayar di kasir (Issue #42).
     * Sengaja TIDAK dimasukkan ke OUT_REASONS: daftar itu dipakai dropdown
     * halaman Stok Keluar Owner (rusak/hilang/retur/sample). Stok yang berkurang
     * karena penjualan dicatat otomatis oleh endpoint checkout, bukan dicatat
     * manual, jadi tidak boleh muncul sebagai pilihan alasan manual.
     */
    public const SOLD_REASON = 'terjual';

    /** Label jenis mutasi untuk badge riwayat FE (view owner/stok_opname). */
    public const TYPE_LABELS = [
        self::TYPE_IN => 'Stok Masuk',
        self::TYPE_OUT => 'Stok Keluar',
        self::TYPE_OPNAME => 'Stok Opname',
    ];

    /** Label badge FE per alasan (view owner/stok_keluar & owner/stok_masuk). */
    public const REASON_LABELS = [
        'rusak' => 'Barang Rusak / Cacat',
        'hilang' => 'Barang Hilang / Selisih',
        'retur' => 'Retur ke Supplier',
        'sample' => 'Display / Sample Toko',
        'masuk' => 'Stok Masuk',
        'opname' => 'Stok Opname',
        'terjual' => 'Terjual / Checkout Kasir',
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
