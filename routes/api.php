<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BranchController;
use App\Http\Controllers\Api\CashClosingController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\ExpenseController;
use App\Http\Controllers\Api\OmsetController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProductVariantController;
use App\Http\Controllers\Api\StockController;
use App\Http\Controllers\Api\StockMutationController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\TransactionDraftController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes  (Tahap 1 — Issue #5)
|--------------------------------------------------------------------------
| Semua route di sini otomatis berada di grup middleware "api" dan
| di-prefix /api. Response error untuk route api/* dirender JSON
| oleh bootstrap/app.php.
|
| Endpoint sesuai Issue #6:
|   POST /api/login   : email + password -> Bearer token
|   POST /api/logout  : hapus token yang dipakai (butuh header Authorization)
|   GET  /api/me      : data user milik token aktif (cek sesi FE)
*/

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:login')
    ->name('api.login');

/*
| Issue #57 — Lupa & Reset Kata Sandi (publik, belum login).
|   POST /api/forgot-password  email -> buat token + email tautan reset (#59)
|   POST /api/reset-password   email + token + password baru -> ganti password (#60)
| Dibatasi throttle:forgot-password (1/menit per IP+email, lihat AppServiceProvider).
| Balasan forgot-password selalu sama supaya tidak membocorkan email yang terdaftar.
*/
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])
    ->middleware('throttle:forgot-password')
    ->name('api.forgot-password');

Route::post('/reset-password', [AuthController::class, 'resetPassword'])
    ->middleware('throttle:forgot-password')
    ->name('api.reset-password');

Route::middleware('auth:sanctum')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
    Route::get('/me', [AuthController::class, 'me'])->name('api.me');

    /*
    | Issue #7 — CRUD Cabang.
    |   GET    /api/branches          daftar (pagination: ?page, ?per_page, ?search, ?is_active)
    |   POST   /api/branches          tambah            (Owner)
    |   GET    /api/branches/{id}     detail
    |   PUT    /api/branches/{id}     ganti penuh       (Owner)
    |   PATCH  /api/branches/{id}     ubah sebagian     (Owner)
    |   DELETE /api/branches/{id}     hapus             (Owner; ?force=1 bila masih ada user)
    */
    Route::apiResource('branches', BranchController::class);

    /*
    /* Issue #41 — Scan Barcode: GET /api/products/barcode/{code} pencarian instan produk/varian. */
    Route::get('/products/barcode/{code}', [ProductController::class, 'barcode'])->name('api.products.barcode');

    /* Issue #8 — CRUD Produk & Varian.
    |   GET    /api/products                 daftar (?page, ?per_page, ?search, ?category,
    |                                            ?is_active, ?with_inactive=1, ?with_variants=1)
    |   POST   /api/products                 tambah          (Owner)
    |   GET    /api/products/{id}            detail (+ ?with_variants=1 ikut bawa variannya)
    |   PUT    /api/products/{id}            ganti penuh     (Owner)
    |   PATCH  /api/products/{id}            ubah sebagian    (Owner)
    |   DELETE /api/products/{id}            hapus            (Owner; ?force=1 bila masih ada varian)
    |
    |   GET    /api/product-variants         daftar varian (?product_id, ?branch_id, ?search,
    |                                            ?low_stock=1, ?is_active, ?with_inactive=1)
    |   POST   /api/product-variants         tambah          (Owner)
    |   GET    /api/product-variants/{id}    detail
    |   PUT    /api/product-variants/{id}    ganti penuh     (Owner)
    |   PATCH  /api/product-variants/{id}    ubah sebagian    (Owner; mis. stok saja)
    |   DELETE /api/product-variants/{id}    hapus            (Owner)
    |
    | Kasir hanya boleh GET; tulis/hapus dibalas 403 oleh controller.
    */
    Route::apiResource('products', ProductController::class);
    Route::apiResource('product-variants', ProductVariantController::class);

    /*
    | Issue #25 — Stok & Low Stock API.
    |   GET /api/stocks                 daftar stok per varian (?low_stock=1, ?branch_id,
    |                                            ?product_id, ?search, ?per_page,
    |                                            ?is_active, ?with_inactive=1)
    |   GET /api/stocks/low             shortcut: hanya stok menipis (sama dengan ?low_stock=1)
    |
    | Aturan peringatan stok menipis: stock <= min_stock (ambang disimpan per varian, default 5).
    | Response ikut membawa ringkasan: total_item, total_stock, low_stock_count.
    | Hanya membaca data, jadi Kasir maupun Owner boleh memanggil.
    */
    Route::get('/stocks', [StockController::class, 'index'])->name('api.stocks.index');
    Route::get('/stocks/low', [StockController::class, 'low'])->name('api.stocks.low');

    /*
    | Issue #26 — Stok Keluar API.
    |   POST /api/stock-mutations/out   catat pengurangan stok (rusak/hilang/retur/sample)
    |
    | Body: varian_id (atau product_variant_id), alasan (atau reason),
    |       jumlah (atau quantity), keterangan (WAJIB), tanggal (opsional, default hari ini).
    | Efek: menulis stock_mutations + mengurangi product_variants.stock dalam satu
    | transaksi. Jumlah tidak boleh melebihi stok tersedia (dibalas 422).
    | Hanya Owner; kasir dibalas 403.
    */
    Route::post('/stock-mutations/out', [StockMutationController::class, 'out'])->name('api.stock-mutations.out');
    Route::get('/stock-mutations/out', [StockMutationController::class, 'indexOut'])->name('api.stock-mutations.out.index');

    /*
    | Issue #27 — Stok Masuk API.
    |   POST /api/stock-mutations/in   catat penambahan stok otomatis (barang
    |                                    datang dari supplier / produksi / retur pelanggan)
    |   GET  /api/stock-mutations/in   riwayat stok masuk terbaru (?per_page, ?branch_id,
    |                                    ?product_variant_id, ?supplier)
    |
    | Body POST: varian_id (atau product_variant_id), jumlah (atau quantity),
    |            supplier (opsional), catatan (opsional), tanggal (opsional, default hari ini).
    | Efek: menulis stock_mutations (type=in) + MENAMBAH product_variants.stock dalam
    | satu transaksi. Tidak ada batas atas jumlah (stok memang boleh naik).
    | Hanya Owner; kasir dibalas 403.
    */
    Route::post('/stock-mutations/in', [StockMutationController::class, 'in'])->name('api.stock-mutations.in');
    Route::get('/stock-mutations/in', [StockMutationController::class, 'indexIn'])->name('api.stock-mutations.in.index');

    /*
    | Issue #28 — Stok Opname & Riwayat Mutasi API.
    |   POST /api/stock-opname   catat selisih stok fisik vs sistem per varian
    |   GET  /api/stock-mutations riwayat seluruh mutasi (masuk, keluar, opname)
    |
    | Body POST /api/stock-opname: { tanggal?, items: [{ varian_id, stok_fisik,
    | catatan? }] }. Stok varian disesuaikan dengan stok fisik dalam satu
    | transaksi per varian. Hanya Owner.
    */
    Route::post('/stock-opname', [StockMutationController::class, 'opname'])->name('api.stock-opname');
    Route::get('/stock-mutations', [StockMutationController::class, 'index'])->name('api.stock-mutations');

    /*
    | Issue #34 — Daily Cash Closing API.
    |   GET  /api/cash-closing?date=YYYY-MM-DD   rekap kas (sistem vs fisik)
    |   POST /api/cash-closing                   simpan tutup kasir harian
    */
    Route::get('/cash-closing', [CashClosingController::class, 'show'])->name('api.cash-closing.show');
    Route::post('/cash-closing', [CashClosingController::class, 'store'])->name('api.cash-closing.store');

    /*
    | Omset harian — total nilai penjualan dari tabel transactions.
    | GET /api/omset?date=YYYY-MM-DD
    | GET /api/omset/branch/{id}?date=YYYY-MM-DD  detail transaksi per cabang
    | GET /api/omset/chart?date=YYYY-MM-DD&filter=minggu  grafik penjualan per periode
    */
    Route::get('/omset', [OmsetController::class, 'index'])->name('api.omset.index');
    Route::get('/omset/chart', [OmsetController::class, 'chart'])->name('api.omset.chart');
    Route::get('/omset/branch/{id}', [OmsetController::class, 'transactions'])->whereNumber('id')->name('api.omset.transactions');
    Route::get('/omset/sempurna', [OmsetController::class, 'sempurna'])->name('api.omset.sempurna');
    Route::get('/omset/branch/{id}/all', [OmsetController::class, 'allTransactions'])->whereNumber('id')->name('api.omset.allTransactions');

    /*
    | Issue #42 — Validasi & Pemotongan Stok saat checkout.
    |   POST /api/checkout           cek stok -> tolak bila kurang -> potong stok
    |                                otomatis + catat stock_mutations (reason=terjual)
    |   POST /api/checkout/validasi  hanya cek ketersediaan stok, tidak mengubah apa pun
    |
    | Body: { items: [{ varian_id, jumlah }, ...], metode_bayar?, tanggal? }
    |       varian_id boleh alias (variant_id / product_variant_id), jumlah boleh
    |       qty / quantity. Satu item tanpa pembungkus `items` juga diterima.
    |       Duplikat varian dalam satu keranjang digabung jumlahnya sebelum dicek.
    | Efek sukses (201): product_variants.stock berkurang sejumlah yang dibeli;
    | semua item + potongan + catatan mutasi berada dalam SATU transaksi DB,
    | jadi kalau satu item saja kekurangan stok tidak ada stok yang berkurang.
    | Gagal karena stok kurang -> `422` dengan pesan per SKU (butuh vs tersisa).
    | Kasir maupun Owner boleh memanggil (checkout memang tugas Kasir).
    */
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('api.checkout');
    Route::post('/checkout/validasi', [CheckoutController::class, 'validasi'])->name('api.checkout.validasi');

    /*
    | Issue #43 — Draf Transaksi API (menyimpan transaksi tertunda).
    |   GET    /api/transaction-drafts          daftar draf (?page, ?per_page,
    |                                                  ?search, ?user_id, ?branch_id)
    |   POST   /api/transaction-drafts          simpan keranjang jadi draf, `201`
    |   DELETE /api/transaction-drafts/{id}     hapus satu draf
    |
    | Body POST: { name?, items: [{ varian_id, jumlah }, ...], metode_bayar?, catatan? }
    |            varian_id boleh alias (variant_id / product_variant_id), jumlah
    |            boleh qty / quantity; duplikat varian digabung jumlahnya.
    | Efek: menulis transaction_drafts saja. Stok TIDAK dipotong — pemotongan baru
    | terjadi saat draf dimuat ke keranjang lalu dibayar via POST /api/checkout (#42).
    | Total dihitung dari product_variants.price, bukan dari body request.
    | Kasir hanya melihat/menghapus draf miliknya; Owner melihat semua draf.
    */
    Route::get('/transaction-drafts', [TransactionDraftController::class, 'index'])->name('api.transaction-drafts.index');
    Route::post('/transaction-drafts', [TransactionDraftController::class, 'store'])->name('api.transaction-drafts.store');
    Route::delete('/transaction-drafts/{id}', [TransactionDraftController::class, 'destroy'])
        ->whereNumber('id')
        ->name('api.transaction-drafts.destroy');

    /*
    | Issue #44 — Transactions & Payments API.
    |   POST /api/transactions   simpan record transaksi yang sudah dibayar
    |
    | Body: { items: [{ varian_id, jumlah }, ...], metode_bayar? (tunai|transfer),
    |         channel? (qris|dana|ovo|gopay|shopeepay|bri|bca|mandiri|bni — wajib bila
    |         metode_bayar=transfer, diabaikan untuk tunai), tanggal? }
    |         varian_id boleh alias (variant_id / product_variant_id), jumlah boleh
    |         qty / quantity. Kiriman lama metode_bayar=qris dianggap transfer+qris.
    | Total dihitung ulang dari product_variants.price, bukan dari body request.
    | UI kasir memanggilnya SETELAH POST /api/checkout (#42), sebagai jejak
    | transaksi; kasir maupun Owner boleh memanggil.
    |
    | Issue #33 — Cetak Struk API.
    |   GET /api/transactions/{id}/receipt           JSON detail struk
    |   GET /api/transactions/{id}/receipt?format=pdf  file PDF struk (inline)
    | Kasir hanya boleh membuka struk miliknya sendiri; Owner semua.
    */
    Route::post('/transactions', [TransactionController::class, 'store'])->name('api.transactions.store');
    Route::get('/transactions/{id}/receipt', [TransactionController::class, 'receipt'])
        ->whereNumber('id')
        ->name('api.transactions.receipt');
    Route::post('/transactions/{id}/void', [TransactionController::class, 'voidTransaction'])
        ->whereNumber('id')
        ->name('api.transactions.void');

    /*
    | Issue #9 — CRUD User (Kelola Akun Kasir).
    |   GET    /api/users          daftar (?page, ?per_page, ?search, ?role,
    |                                     ?branch_id, ?is_active, ?with_inactive=1)
    |   POST   /api/users          tambah akun kasir/owner
    |   GET    /api/users/{id}     detail
    |   PUT    /api/users/{id}     ganti penuh   (password wajib)
    |   PATCH  /api/users/{id}     ubah sebagian (mis. nonaktifkan, ganti cabang)
    |   DELETE /api/users/{id}     hapus
    |
    | Semua aksi hanya untuk Owner; kasir dibalas 403 oleh controller.
    | Owner tidak bisa mengubah role/nonaktifkan/menghapus akun dirinya sendiri.
    */
    Route::apiResource('users', UserController::class);

    /*
    | Omset & Grafik Penjualan.
    |   GET /api/omset                      total omset satu tanggal (?date=YYYY-MM-DD)
    |                                       + per_cabang untuk owner
    |   GET /api/omset/chart?filter=...     series grafik (hari|minggu|bulan|tahun)
    |   GET /api/omset/branch/{id}          semua transaksi satu cabang pada tanggal itu
    *
    * Kasir hanya menerima agregat miliknya sendiri; owner semua.
    */
    Route::get('/omset', [OmsetController::class, 'index'])->name('api.omset.index');
    Route::get('/omset/chart', [OmsetController::class, 'chart'])->name('api.omset.chart');
    Route::get('/omset/branch/{id}', [OmsetController::class, 'transactions'])->whereNumber('id')->name('api.omset.transactions');
    Route::get('/omset/sempurna', [OmsetController::class, 'sempurna'])->name('api.omset.sempurna');
    Route::get('/omset/branch/{id}/all', [OmsetController::class, 'allTransactions'])->whereNumber('id')->name('api.omset.allTransactions');

    /*
    | Issue #36 — CRUD Pengeluaran Operasional.
    |   GET    /api/expenses           daftar (paginasi + filter category, expense_date, branch_id)
    |   POST   /api/expenses           tambah (Owner)
    |   GET    /api/expenses/{id}     detail
    |   PUT    /api/expenses/{id}     ganti penuh (Owner)
    |   DELETE /api/expenses/{id}     hapus (Owner)
    */
    Route::apiResource('expenses', ExpenseController::class);
});

