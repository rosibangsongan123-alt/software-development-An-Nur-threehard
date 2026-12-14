<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Halaman Blade (hasil slicing FE). Data halaman ini diambil lewat endpoint
| API di routes/api.php memakai Bearer token dari POST /api/login.
|
*/

// Root: langsung ke halaman login, bukan halaman bawaan Laravel.
Route::get('/', fn () => redirect()->route('login'));

// Halaman login — form-nya POST ke /api/login (Issue #6).
Route::view('/login', 'auth.login')->name('login');

// Halaman Lupa & Reset Kata Sandi (Issue #57). Form-nya POST ke
// /api/forgot-password dan /api/reset-password (publik). Folder view
// "lupa sandi" pakai spasi mengikuti file aslinya dari FE.
Route::view('/lupa-sandi', 'lupa sandi.lupa_sandi')->name('lupa-sandi');
Route::view('/reset-sandi', 'lupa sandi.reset_sandi')->name('reset-sandi');
Route::redirect('/lupa_sandi.php', '/lupa-sandi');
Route::redirect('/reset_sandi.php', '/reset-sandi');

// Dashboard Owner. Nama view masih 'dasboard' mengikuti nama file dari FE,
// dirapikan setelah FE memperbaiki penamaan file.
Route::view('/owner/dashboard', 'owner.dasboard')->name('owner.dashboard');
Route::view('/owner/profile', 'owner.profile_owner')->name('owner.profile');

// Total Omset (Issue: halaman detail omset dari kartu dashboard).
Route::view('/owner/total-omset', 'owner.total_omset')->name('owner.total_omset');
Route::redirect('/owner/total_omset.php', '/owner/total-omset');

// Kelola Cabang (Issue #7). Data tabel diambil lewat API /api/branches
// memakai Bearer token dari localStorage setelah login.
Route::view('/owner/cabang', 'owner.kelola_cabang')->name('owner.cabang');

// Total Omset (halaman detail omset dari kartu dashboard).
Route::view('/owner/total-omset', 'owner.total_omset')->name('owner.total_omset');
Route::redirect('/owner/total_omset.php', '/owner/total-omset');
Route::redirect('/total_omset.php', '/owner/total-omset');

// Kelola Produk (Issue #8). Data produk + varian diambil lewat API
// /api/products dan /api/product-variants memakai Bearer token
// dari localStorage setelah login.
Route::view('/owner/produk', 'owner.kelola_produk')->name('owner.produk');

// Kelola Akun Kasir (Issue #9). Data akun diambil lewat API /api/users
// memakai Bearer token dari localStorage setelah login.
Route::view('/owner/akun', 'owner.kelola_akun')->name('owner.akun');

// Daftar & Cek Stok (Issue #25). Data tabel + kartu ringkasan diambil lewat API
// /api/stocks dan /api/stocks/low memakai Bearer token dari localStorage.
Route::view('/owner/stok', 'owner.daftar_stok')->name('owner.stok');

// Stok Keluar (Issue #26). Form POST ke /api/stock-mutations/out dan riwayat
// diambil dari GET /api/stock-mutations/out, keduanya memakai Bearer token
// dari localStorage.
Route::view('/owner/stok-keluar', 'owner.stok_keluar')->name('owner.stok-keluar');

// Alias URL lama (mock FE dulu pakai stok_keluar.php) supaya bookmark/link
// lama tidak blank -> diarahkan ke halaman Blade di atas.
Route::redirect('/owner/stok_keluar.php', '/owner/stok-keluar');

// Stok Masuk (Issue #27). Form POST ke /api/stock-mutations/in (stok varian
// bertambah otomatis) dan riwayat diambil dari GET /api/stock-mutations/in,
// keduanya memakai Bearer token dari localStorage.
Route::view('/owner/stok-masuk', 'owner.stok_masuk')->name('owner.stok-masuk');

// Alias URL lama (mock FE dulu pakai stok_masuk.php) supaya link di
// daftar_stok.blade.php dan bookmark lama tidak blank.
Route::redirect('/owner/stok_masuk.php', '/owner/stok-masuk');

// Stok Opname & Riwayat Mutasi (Issue #28). Form opname + riwayat diambil
// lewat API /api/stock-opname dan /api/stock-mutations memakai Bearer token
// dari localStorage setelah login.
Route::view('/owner/stok-opname', 'owner.stok_opname')->name('owner.stok-opname');

// Alias URL lama (mock FE pakai stok_opname.php) supaya link di
// daftar_stok.blade.php tidak blank.
Route::redirect('/owner/stok_opname.php', '/owner/stok-opname');

// Halaman Tambah Produk & Edit Produk (mock FE UI).
Route::view('/tambah_produk', 'owner.tambah_produk')->name('owner.tambah_produk');
Route::get('/edit_produk/{id}', function ($id) {
    return view('owner.edit_produk', ['id' => $id]);
})->name('owner.edit_produk');

// Alias URL lama mock .php supaya link sidebar tidak blank.
Route::redirect('/tambah_produk.php', '/tambah_produk');
Route::redirect('/edit_produk.php', '/edit_produk');
Route::redirect('/kelola_produk.php', '/owner/produk');

// === Halaman Kasir (UI kasir) ===
// View Blade sederhana; data transaksi diambil lewat /api/* dengan token
// kasir dari localStorage (diakses setelah login via /api/login).
// Nama view 'dasboardK' mengikuti nama file dari FE (typo sengaja dipertahankan
// supaya tidak mengubah file lain); dulu 'kasir.dashboard' -> ViewNotFound.
Route::view('/kasir/dashboard', 'kasir.dasboardK')->name('kasir.dashboard');
Route::view('/kasir/profile', 'kasir.profilkasir')->name('kasir.profile');
Route::view('/kasir/pembayaran', 'kasir.kasir')->name('kasir.pembayaran');
Route::view('/kasir/transaksi', 'kasir.transaksi')->name('kasir.transaksi');
Route::view('/owner/barcode', 'owner.kelola_barcode')->name('owner.barcode');
Route::view('/kasir/barcode', 'kasir.pindai_code')->name('kasir.barcode');
Route::view('/kasir/produk', 'kasir.halproduk')->name('kasir.produk');
Route::view('/kasir/tutup-kasir', 'kasir.tutup_kasir')->name('kasir.tutup_kasir');

// Alias URL lama kasir (mock .php) supaya link sidebar tidak blank.
Route::redirect('/kasir/kasir.php', '/kasir/pembayaran');
Route::redirect('/kasir/transaksi.php', '/kasir/transaksi');
Route::redirect('/kasir/pindai_code.php', '/kasir/barcode');
Route::redirect('/kasir/halproduk.php', '/kasir/produk');
Route::redirect('/kasir/tutup_kasir.php', '/kasir/tutup-kasir');
Route::redirect('/kasir/dashboardK.php', '/kasir/dashboard');
Route::redirect('/kasir/input_manual.php', '/kasir/pembayaran');
Route::redirect('/kasir/profil_kasir.php', '/kasir/profile');
Route::redirect('/kasir/profilkasir.php', '/kasir/profile');

Route::redirect('/owner/kelola_barcode.php', '/owner/barcode');
