<?php

namespace App\Http\Requests\Sales;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi POST /api/checkout (Issue #42 — Validasi & Pemotongan Stok).
 *
 * Body dari FE kasir (view kasir/kasir) bentuknya daftar isi keranjang:
 *   items[].varian_id -> product_variants.id
 *   items[].jumlah    -> berapa unit yang dibeli
 *
 * Nama lain yang dikirim FE juga diterima (variant_id / product_variant_id,
 * qty / quantity), dan satu item tanpa pembungkus `items` (varian_id + jumlah
 * langsung di root) tetap bisa diproses.
 *
 * Duplikat varian dalam satu keranjang digabung jumlahnya di
 * prepareForValidation, supaya cek ketersediaan stok memakai TOTAL permintaan,
 * bukan per baris (dua baris @3 unit dengan stok 5 tetap harus ditolak).
 */
class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.varian_id' => ['required', 'integer', Rule::exists('product_variants', 'id')],
            'items.*.jumlah' => ['required', 'integer', 'min:1', 'max:999999'],
            'metode_bayar' => ['nullable', 'string', 'in:tunai,transfer,qris'],
            'tanggal' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'items.required' => 'Keranjang masih kosong — tidak ada item yang bisa di-checkout.',
            'items.array' => 'Daftar item keranjang tidak valid.',
            'items.min' => 'Keranjang masih kosong — tidak ada item yang bisa di-checkout.',
            'items.max' => 'Terlalu banyak item dalam satu transaksi (maksimal 100).',
            'items.*.varian_id.required' => 'Setiap item keranjang wajib punya varian_id.',
            'items.*.varian_id.exists' => 'Ada item keranjang yang variannya tidak ditemukan.',
            'items.*.jumlah.required' => 'Jumlah unit tiap item keranjang wajib diisi.',
            'items.*.jumlah.integer' => 'Jumlah unit harus angka utuh.',
            'items.*.jumlah.min' => 'Jumlah unit minimal 1.',
            'items.*.jumlah.max' => 'Jumlah unit maksimal 999.999 per varian.',
            'metode_bayar.in' => 'Metode bayar harus salah satu: tunai, transfer, qris.',
            'tanggal.date' => 'Tanggal transaksi tidak valid.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $items = $this->normalizeItems();

        if ($items !== []) {
            $this->offsetSet('items', $items);
        }

        if (! $this->filled('tanggal')) {
            $this->offsetSet('tanggal', now()->toDateString());
        }
    }

    /**
     * Ubah bentuk body apa pun (items[] / root tunggal, nama field API atau FE)
     * menjadi daftar ['varian_id' => int, 'jumlah' => int] yang sudah digabung.
     *
     * @return array<int, array<string, int>>
     */
    private function normalizeItems(): array
    {
        $raw = is_array($this->input('items')) ? $this->input('items') : [];

        // FE mengirim satu item tanpa pembungkus `items`: varian_id + jumlah di root.
        if ($raw === [] && ($this->filled('varian_id') || $this->filled('variant_id') || $this->filled('product_variant_id'))) {
            $raw = [[
                'varian_id' => $this->input('varian_id', $this->input('variant_id', $this->input('product_variant_id'))),
                'jumlah' => $this->input('jumlah', $this->input('qty', $this->input('quantity'))),
            ]];
        }

        $digabung = [];

        foreach ($raw as $item) {
            if (! is_array($item)) {
                continue;
            }

            $varianId = $item['varian_id'] ?? $item['variant_id'] ?? $item['product_variant_id'] ?? null;
            $jumlah = $item['jumlah'] ?? $item['qty'] ?? $item['quantity'] ?? null;

            if ($varianId === null || ! is_numeric($varianId)) {
                continue;
            }

            $id = (int) $varianId;

            // Jumlah dibiarkan apa adanya kalau numerik (0 atau minus ikut lolos ke
            // rules) supaya `min:1` yang menolaknya, bukan diam-diam dinaikkan ke 1.
            $unit = is_numeric($jumlah) ? (int) $jumlah : 1;

            $digabung[$id] = ($digabung[$id] ?? 0) + $unit;
        }

        $hasil = [];
        foreach ($digabung as $id => $unit) {
            $hasil[] = ['varian_id' => $id, 'jumlah' => $unit];
        }

        return $hasil;
    }
}
