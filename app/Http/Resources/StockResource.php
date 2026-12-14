<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Bentuk JSON satu baris stok untuk endpoint /api/stocks (Issue #25).
 *
 * Kolom disesuaikan dengan tabel di view FE owner/daftar_stok.blade.php:
 *   SKU / BARCODE  -> sku
 *   NAMA PRODUK    -> product_name
 *   VARIAN/UKURAN  -> variant_label  ("Hitam Size 42", kosongkan bagian yang null)
 *   STOK TERSEDIA  -> stock
 *   STATUS         -> status ("aman" | "menipis" | "habis") + is_low_stock
 *
 * Aturan status:
 *   habis   : stock == 0
 *   menipis : stock <= min_stock (ambang per varian, default 5)
 *   aman    : sisanya
 * Stok 0 ikut dihitung menipis (0 <= min_stock) sehingga is_low_stock tetap true
 * sesuai aturan Issue #25; FE memakai `status` untuk badge tiga warna.
 *
 * @mixin \App\Models\ProductVariant
 */
class StockResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $isLow = $this->stock <= $this->min_stock;

        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'product_name' => $this->product?->name,
            'photo_path' => $this->product?->photo_path ? '/storage/' . ltrim($this->product->photo_path, '/') : null,
            'sku' => $this->sku,
            'size' => $this->size,
            'color' => $this->color,
            'variant_label' => trim((string) $this->color.' '.($this->size ? 'Size '.$this->size : '')),
            'price' => $this->price,
            'branch_id' => $this->branch_id,
            'branch_name' => $this->branch?->name,
            'stock' => $this->stock,
            'min_stock' => $this->min_stock,
            'is_low_stock' => $isLow,
            'status' => $this->stock === 0 ? 'habis' : ($isLow ? 'menipis' : 'aman'),
            'is_active' => $this->is_active,
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
