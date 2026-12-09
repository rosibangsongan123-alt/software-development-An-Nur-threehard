<?php

namespace Tests\Feature\Api;

use App\Models\Branch;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Issue #33 — Cetak Struk API: GET /api/transactions/{id}/receipt.
 *
 * 1. Tanpa token -> 401 (route harus di dalam auth:sanctum).
 * 2. JSON: detail struk lengkap untuk struk sendiri.
 * 3. Kasir membuka struk kasir lain -> 403; Owner bebas.
 * 4. Id tidak ada -> 404.
 * 5. ?format=pdf -> PDF valid (%PDF-).
 */
class TransactionReceiptApiTest extends TestCase
{
    use RefreshDatabase;

    private function buatTransaksi(User $kasir, ?User $ownerKasir = null): Transaction
    {
        $branch = Branch::factory()->create(['name' => 'An-Nur Pusat']);

        return Transaction::create([
            'user_id' => $kasir->id,
            'branch_id' => $branch->id,
            'metode_bayar' => 'transfer',
            'channel' => 'qris',
            'total' => 300000,
            'jumlah_unit' => 3,
            'items' => [
                ['varian_id' => 9, 'sku' => 'SKU-9', 'nama' => 'Sneakers Run', 'ukuran' => '42', 'warna' => 'Hitam', 'harga' => 150000, 'jumlah' => 2, 'subtotal' => 300000],
            ],
            'tanggal' => '2026-12-09',
        ]);
    }

    private function asKasir(): User
    {
        $user = User::factory()->kasir()->create(['branch_id' => Branch::factory()->create()->id]);
        Sanctum::actingAs($user, ['*']);

        return $user;
    }

    private function asOwner(): User
    {
        $user = User::factory()->owner()->create();
        Sanctum::actingAs($user, ['*']);

        return $user;
    }

    public function test_receipt_membutuhkan_login(): void
    {
        $kasir = User::factory()->kasir()->create();
        $trx = $this->buatTransaksi($kasir);

        $this->getJson('/api/transactions/'.$trx->id.'/receipt')->assertUnauthorized();
        $this->get('/api/transactions/'.$trx->id.'/receipt?format=pdf')->assertUnauthorized();
    }

    public function test_receipt_json_untuk_struk_sendiri(): void
    {
        $kasir = $this->asKasir();
        $trx = $this->buatTransaksi($kasir);

        $this->getJson('/api/transactions/'.$trx->id.'/receipt')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.transaksi.id', $trx->id)
            ->assertJsonPath('data.transaksi.tanggal', '2026-12-09')
            ->assertJsonPath('data.transaksi.kasir', $kasir->name)
            ->assertJsonPath('data.transaksi.metode_bayar', 'transfer')
            ->assertJsonPath('data.transaksi.channel', 'qris')
            ->assertJsonPath('data.transaksi.label_bayar', 'Transfer (QRIS)')
            ->assertJsonPath('data.transaksi.jumlah_item', 1)
            ->assertJsonPath('data.transaksi.total_harga', 300000)
            ->assertJsonPath('data.transaksi.item.0.nama', 'Sneakers Run')
            ->assertJsonPath('data.transaksi.item.0.subtotal', 300000)
            ->assertJsonPath('data.transaksi.cabang', 'An-Nur Pusat');
    }

    public function test_kasir_lain_ditolak_403_owner_dibolehkan(): void
    {
        $pemilik = User::factory()->kasir()->create();
        $trx = $this->buatTransaksi($pemilik);

        $this->asKasir();
        $this->getJson('/api/transactions/'.$trx->id.'/receipt')->assertForbidden();

        $this->asOwner();
        $this->getJson('/api/transactions/'.$trx->id.'/receipt')->assertOk();
    }

    public function test_receipt_tidak_ada_404(): void
    {
        $this->asKasir();

        $this->getJson('/api/transactions/99999/receipt')->assertNotFound();
    }

    public function test_receipt_format_pdf_menghasilkan_pdf_valid(): void
    {
        $kasir = $this->asKasir();
        $trx = $this->buatTransaksi($kasir);

        $response = $this->withHeaders(['Accept' => 'application/pdf'])
            ->get('/api/transactions/'.$trx->id.'/receipt?format=pdf');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }
}
