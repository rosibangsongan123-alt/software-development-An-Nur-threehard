<?php

namespace App\Http\Requests\Sales;

use App\Models\TransactionDraft;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi POST /api/transaction-drafts (Issue #43 — Draf Transaksi).
 *
 * Body dari UI kasir sama bentuknya dengan body checkout (#42):
 *   items[].varian_id -> product_variants.id
 *   items[].jumlah    -> berapa unit
 *
 * Alias nama field yang dipakai FE (variant_id / product_variant_id, qty /
 * quantity) ikut diterima, dan satu item tanpa pembungkus `items` tetap bisa
 * diproses. Duplikat varian digabung jumlahnya di prepareForValidation.
 *
 * Bedanya dengan CheckoutRequest: draf TIDAK memotong stok, jadi tidak ada
 * pengecekan ketersediaan stok di sini — itu urusan /api/checkout saat draf
 * dibayar. Yang divalidasi hanya bentuk item dan identitas draf.
 */
class TransactionDraftRequest extends FormRequest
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
            'name' => ['nullable', 'string', 'max:100'],
            'nama' => ['nullable', 'string', 'max:100'],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.varian_id' => ['required', 'integer', Rule::exists('product_variants', 'id')],
            'items.*.jumlah' => ['required', 'integer', 'min:1', 'max:999999'],
            'metode_bayar' => ['nullable', 'string', Rule::in(TransactionDraft::METHODS)],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'items.required' => 'Keranjang masih kosong — simpan draf butuh minimal satu item.',
            'items.array' => 'Daftar item keranjang tidak valid.',
            'items.min' => 'Keranjang masih kosong — simpan draf butuh minimal satu item.',
            'items.max' => 'Terlalu banyak item dalam satu draf (maksimal 100).',
            'items.*.varian_id.required' => 'Setiap item draf wajib punya varian_id.',
            'items.*.varian_id.exists' => 'Ada item draf yang variannya tidak ditemukan di katalog.',
            'items.*.jumlah.required' => 'Jumlah unit tiap item draf wajib diisi.',
            'items.*.jumlah.integer' => 'Jumlah unit harus angka utuh.',
            'items.*.jumlah.min' => 'Jumlah unit minimal 1.',
            'items.*.jumlah.max' => 'Jumlah unit maksimal 999.999 per varian.',
            'name.max' => 'Nama draf maksimal 100 karakter.',
            'metode_bayar.in' => 'Metode bayar harus salah satu: tunai, transfer, qris.',
            'catatan.max' => 'Catatan draf maksimal 500 karakter.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $items = $this->normalizeItems();

        if ($items !== []) {
            $this->offsetSet('items', $items);
        }

        // FE boleh mengirim "name" atau "nama"; dua-duanya kosong -> nama default.
        $nama = trim((string) ($this->input('name') ?: $this->input('nama')));
        $this->offsetSet('name', $nama !== '' ? $nama : 'Draf '.now()->format('d/m/Y H:i'));

        if (! $this->filled('metode_bayar')) {
            $this->offsetSet('metode_bayar', 'tunai');
        }
    }

    /**
     * @return array<int, array<string, int>>
     */
    private function normalizeItems(): array
    {
        $raw = is_array($this->input('items')) ? $this->input('items') : [];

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
