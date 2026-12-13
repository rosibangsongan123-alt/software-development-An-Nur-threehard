# Back-End Documentation
- **Nama:** [Risky Adi Setyawan]
- **Peran:** Back-End
- **Kontribusi:** Merancang arsitektur database, membuat endpoint API, dan mengelola logika server serta integrasi data.

---

## Progress Backend

### Issue #6 — Auth API (`/api/login`, `/api/logout`) — SELESAI

**Skema & migrasi**
- `2026_11_22_050002_create_personal_access_tokens_table.php` (bawaan Sanctum)
- `2026_11_22_060000_add_role_and_status_to_users_table.php` → kolom `role`
  (`owner` / `kasir`, default `kasir`) dan `is_active` pada tabel `users`.
- Dependency baru: `laravel/sanctum ^4.5` → setiap anggota menjalankan
  `composer install` sebelum mencoba.

**Endpoint**

| Method | Path | Auth | Body | Hasil |
| --- | --- | --- | --- | --- |
| POST | `/api/login` | bebas | `email`, `password`, `remember?` | `200` + Bearer token |
| POST | `/api/logout` | Bearer | – | `200`, token dihapus |
| GET | `/api/me` | Bearer | – | `200` + data user sesi |

Envelope JSON seragam untuk semua kasus (sukses maupun gagal):

```json
{ "success": true, "message": "Login berhasil.", "data": {} }
{ "success": false, "message": "Email atau password salah.", "errors": {} }
```

`data` pada `/api/login`:

```json
{
  "user": { "id": 1, "name": "Owner An-Nur", "email": "owner@annur.test",
            "role": "owner", "is_active": true, "redirect_to": "/owner/dashboard" },
  "token": "1|xxxx...",
  "token_type": "Bearer",
  "expires_at": "2026-11-23T05:18:31+00:00"
}
```

Kode status: `200` sukses · `401` kredensial salah / token mati · `403` akun
nonaktif · `422` validasi · `429` terlalu sering login (5x per menit per IP+email).

**Aturan yang perlu diketahui FE**
- Header request ber-autentikasi: `Authorization: Bearer <token>`.
- Simpan token setelah login (lihat `resources/views/auth/login.blade.php`),
  lalu pakai di semua panggilan `/api/*` berikutnya.
- `redirect_to` sudah menentukan halaman tujuan sesuai role, FE tidak perlu
  mengecek `role` sendiri.
- Pesan error berbahasa Indonesia dan siap tampil: pakai field `message`,
  atau `errors.<field>[0]` untuk menandai input tertentu.
- Email dinormalisasi (trim + huruf kecil) di server, FE tidak perlu memotongnya.
- Umur token 1 hari; `remember: true` memperpanjang jadi 30 hari.

**Akun seed untuk uji coba** (`php artisan db:seed`)
- `owner@annur.test` / `password` (role owner)
- `kasir@annur.test` / `password` (role kasir)

**Verifikasi**
- Unit/feature: `tests/Feature/Api/AuthApiTest.php` → 15 test, semua hijau.
  Jalankan: `php artisan test --filter=AuthApiTest`
  (bila PHP CLI tidak punya ekstensi `mbstring`: `php -d extension=mbstring vendor/phpunit/phpunit/phpunit`).
- Uji HTTP nyata lewat `php -S` untuk skenario: login benar, `/api/me`, logout,
  `/api/me` setelah logout, password salah, akun nonaktif, body kosong,
  tanpa token, email ber-spasi/huruf besar. Semua sesuai tabel di atas.

### Perbaikan bug yang ditemukan sekalian
- `resources/views/owner/detail_cabang.balde.php` → salah ekstensi sehingga tidak
  pernah terbaca Blade; diganti jadi `detail_cabang.blade.php`.
- `resources/views/auth/login.blade.php` masih POST ke `dashboardK.php` (file
  mockup yang tidak ada). Form sekarang memanggil `POST /api/login` lewat `fetch`,
  menampilkan pesan error API, dan mengarahkan ke `redirect_to`.
- `routes/web.php` belum punya route untuk halaman FE. Ditambah `/login` dan
  `/owner/dashboard`.

### Hutang FE (belum disentuh, ranahnya Issue #4/#14)
Link navigasi di `resources/views/owner/*` masih menunjuk file statis mockup
(`dasboard.php`, `kelola_produk.php`, `total_omset.php`, `kelola_barcode.php`,
`notifikasi.php`, `tambah_produk.php`, `tambah_akun.php`, `edit_produk.php`,
`dashboardK.php`). Route Laravel-nya belum ada, jadi semua
link itu mati. Perlu diganti saat integrasi.
Sudah beres di Issue #7/#8/#9: `kelola_akun.php` → `route('owner.akun')`,
`kelola_cabang.php` → `route('owner.cabang')`, `kelola_produk.php` → `route('owner.produk')`.
Catatan penamaan: `dasboard.blade.php` dan `dashboardK.php` seharusnya `dashboard`.

### Issue #7 — CRUD Cabang (`/api/branches`) — SELESAI

**Skema & migrasi**
- `2026_11_22_070000_create_branches_table.php` → tabel `branches`
  (`name` unik, `address`, `phone` nullable, `is_active` default true).
- `2026_11_22_071000_add_branch_id_to_users_table.php` → `users.branch_id`
  nullable + foreign key ke `branches` (`nullOnDelete`). Owner tanpa cabang,
  Kasir terikat satu cabang.

**Endpoint** (semua butuh `Authorization: Bearer`)

| Method | Path | Akses | Keterangan |
| --- | --- | --- | --- |
| GET | `/api/branches` | Owner & Kasir | daftar + paging |
| POST | `/api/branches` | Owner | tambah, `201` |
| GET | `/api/branches/{id}` | Owner & Kasir | detail |
| PUT | `/api/branches/{id}` | Owner | ganti penuh (`name` + `address` wajib) |
| PATCH | `/api/branches/{id}` | Owner | ubah sebagian |
| DELETE | `/api/branches/{id}` | Owner | hapus, `?force=1` bila masih ada user |

Query daftar: `page`, `per_page` (1–100, default 15), `search` (nama/alamat),
`is_active` (0/1), `with_inactive=1`. Default hanya cabang aktif.

`data` pada daftar:

```json
{ "branches": [ { "id": 1, "name": "An-Nur Pusat", "address": "...", "phone": "...",
                  "is_active": true, "users_count": 1, "created_at": "...", "updated_at": "..." } ],
  "meta": { "current_page": 1, "last_page": 1, "per_page": 15, "total": 2 } }
```

Kode status: `200` sukses · `201` dibuat · `401` tanpa/ token mati ·
`403` Kasir coba menulis · `404` id tidak ada · `409` cabang masih dipakai user ·
`422` validasi (pesan Indonesia).

**Aturan yang perlu diketahui FE**
- Kasir hanya boleh `GET`. Tombol tambah/ubah/hapus disembunyikan untuk role kasir.
- `is_active: false` menyembunyikan cabang dari daftar default (soft-hide, data tetap ada).
- Hapus cabang yang masih punya user ditolak `409`; FE bisa menawarkan
  `DELETE /api/branches/{id}?force=1` (user-nya dilepas, `branch_id` jadi `null`).
- `branch_id` dan `branch` (objek) ikut di `UserResource` saat relasinya di-load.

**Verifikasi**
- `tests/Feature/Api/BranchApiTest.php` → 15 test hijau.
  Jalankan: `php artisan test --filter=BranchApiTest`
- Uji HTTP nyata (`php artisan serve` + curl): login owner, list, search, create,
  duplikat nama, validasi kosong, show, PUT, PATCH, 404, delete, hapus dengan
  `force`, serta kasir ditolak `403`. Semua sesuai tabel di atas.
- Seeder menambah 2 cabang contoh; `kasir@annur.test` terikat ke An-Nur Pusat.

### Issue #8 — CRUD Produk & Varian (`/api/products`, `/api/product-variants`) — SELESAI

**Skema & migrasi**
- `2026_11_23_080000_create_products_table.php` → tabel `products` (master/induk):
  `name` unik, `description`, `category`, `photo_path` nullable, `is_active` default true.
  Harga & stok TIDAK di sini.
- `2026_11_23_081000_create_product_variants_table.php` → tabel `product_variants`:
  `product_id` (FK ke `products`, `cascadeOnDelete`), `sku` unik, `size`, `color`,
  `price`, `stock` default 0, `branch_id` nullable (FK ke `branches`, `nullOnDelete`),
  `is_active`. Satu produk punya banyak varian; SKU/harga/stok hidup di varian.

**Endpoint** (semua butuh `Authorization: Bearer ***

| Method | Path | Akses | Keterangan |
| --- | --- | --- | --- |
| GET | `/api/products` | Owner & Kasir | daftar + paging + `variants_count` |
| POST | `/api/products` | Owner | tambah, `201` |
| GET | `/api/products/{id}` | Owner & Kasir | detail, `?with_variants=1` ikut bawa varian |
| PUT / PATCH | `/api/products/{id}` | Owner | ganti penuh / ubah sebagian |
| DELETE | `/api/products/{id}` | Owner | hapus, `?force=1` bila masih ada varian |
| GET | `/api/product-variants` | Owner & Kasir | daftar + paging |
| POST | `/api/product-variants` | Owner | tambah, `201` |
| GET | `/api/product-variants/{id}` | Owner & Kasir | detail |
| PUT / PATCH | `/api/product-variants/{id}` | Owner | ganti penuh / ubah sebagian (mis. stok saja) |
| DELETE | `/api/product-variants/{id}` | Owner | hapus |

Query: `page`, `per_page` (1–100, default 15), `search`, `is_active`, `with_inactive=1`;
produk tambah `category` + `with_variants=1`; varian tambah `product_id`, `branch_id`,
`low_stock=1` (stok ≤ 5). Default hanya yang aktif.

Envelope sama seperti #6/#7. Kode status: `200` · `201` · `401` tanpa token ·
`403` Kasir menulis · `404` · `409` produk masih punya varian · `422` validasi.

**Aturan untuk FE**
- Kasir hanya `GET`; sembunyikan tombol tambah/ubah/hapus untuk role kasir.
- Harga & stok dibaca dari varian, bukan produk.
- `price`/`stock`/`product_id`/`branch_id` boleh string dari form, jadi integer di server;
  harga & stok tidak boleh minus.
- Varian membawa `product` dan `branch` (ada `branch.name`) saat relasinya di-load.
- Hapus produk ber-varian ditolak `409`; tawarkan `?force=1` (varian ikut terhapus).

**Verifikasi**
- `tests/Feature/Api/ProductApiTest.php` → 4 test, 98 assertion, hijau.
  `php artisan test --filter=ProductApiTest`
- Sekalian: `ProductVariantController` diubah ke `load(['product','branch'])`
  (nama cabang tadinya tidak terkirim) + `vendor/bin/pint` di file-file #8.

### Issue #9 — CRUD User / Kelola Akun Kasir (`/api/users`) — SELESAI

**Skema & migrasi**
- `2026_11_29_130000_add_password_plain_to_users_table.php` → `users.password_plain`
  (nullable). Kolom `password` tetap hash bcrypt; `password_plain` salinan terbaca
  supaya halaman Owner bisa menyingkap password saat kursor diarahkan ke selnya.

**Endpoint** (semua butuh `Authorization: *** Hanya Owner; Kasir dibalas `403`.

| Method | Path | Keterangan |
| --- | --- | --- |
| GET | `/api/users` | daftar + paging |
| POST | `/api/users` | tambah akun, `201` |
| GET | `/api/users/{id}` | detail |
| PUT | `/api/users/{id}` | ganti penuh (`name`, `email`, `password` wajib) |
| PATCH | `/api/users/{id}` | ubah sebagian (mis. `is_active` saja, tanpa password) |
| DELETE | `/api/users/{id}` | hapus, token Sanctum-nya ikut hilang |

Query daftar: `page`, `per_page` (1–100, default 15), `search` (nama/email),
`role`, `branch_id`, `is_active`, `with_inactive=1`. Default hanya user aktif.

**Aturan bisnis**
- Owner tidak boleh menurunkan role, menonaktifkan, atau menghapus akun sendiri
  (`422` / `409`) — mencegah situasi tidak ada owner yang bisa login.
- Kasir wajib punya `branch_id`; Owner boleh `null` (kantor pusat).
- Password min 8 karakter. Field `password` tidak dikirim di PUT/PATCH = password
  lama tetap dipakai. `password_plain` diisi otomatis oleh controller.
- Email dinormalisasi (trim + lowercase), unik antar akun.
- `UserResource` mengirim `password_plain` (null pada akun lama sebelum migrasi,
  FE menampilkan `(hash saja)`).

**FE — `resources/views/owner/kelola_akun.blade.php`**
- Route `/owner/akun` (`Route::view`), link di dashboard/cabang/produk sudah
  diganti dari `kelola_akun.php` ke `route('owner.akun')`.
- Tabel kolom: Nama, Email, Role, Cabang, Status, Password, Aksi.
- Sel password: topeng `********`, hover → menyingkap isinya, lepas hover → topeng lagi.
  Tidak ada tombol "reset" — ganti password lewat modal Edit Akun.
- Aksi per baris: edit (modal), nonaktifkan/aktifkan, hapus (confirm).
- Pencarian debounce 350 ms, filter cabang, switch "Tampilkan nonaktif".

**Verifikasi**
- API nyata (`php artisan serve` + HTTP client): GET 200, POST 201 (`password_plain`
  tersimpan), PATCH tanpa password → plain tetap, PUT ganti password → login
  password baru 200 / password lama 401, SHOW 200, DELETE 200, total berkurang.
- Guard: kasir `GET /api/users` → `403`; owner hapus diri sendiri → `409`;
  password 3 karakter → `422` "Password minimal 8 karakter."; `branch_id` salah → `422`.
- Browser nyata (Chrome via CDP): login owner → `/owner/akun`, snapshot sel password
  sebelum hover `********`, sesudah hover `password`, lepas hover `********` lagi.
  Nol elemen `data-aksi="reset"` tersisa.
- Backfill akun lama: 3 user existing hash-nya cocok `password` → `password_plain`
  diisi. `uji@test.com` (hash sisa tes, tak dikenal) di-set ulang ke `password`.

### Issue #43 — Draf Transaksi API (`/api/transaction-drafts`) — SELESAI

**Tujuan**: menyimpan transaksi tertunda — keranjang kasir disimpan dulu, stok
BELUM dipotong, dan bisa dimuat kembali untuk dibayar atau dihapus.

**Skema & migrasi**
- `2026_12_08_100000_create_transaction_drafts_table.php` → tabel
  `transaction_drafts`: `name`, `user_id` (FK `users`, nullOnDelete),
  `branch_id` (FK `branches`, nullOnDelete), `items` (JSON snapshot keranjang),
  `jumlah_unit`, `total`, `metode_bayar` (default `tunai`), `catatan`, timestamps.
  Index `[user_id, created_at]` untuk daftar cepat per kasir.
- Model baru `app/Models/TransactionDraft.php` (relasi `user`, `branch`,
  cast `items` → array, konstanta `METHODS = tunai|transfer|qris`).

**Endpoint** (semua butuh `Authorization: Bearer *** di grup `auth:sanctum`)

| Method | Path | Akses | Keterangan |
| --- | --- | --- | --- |
| GET | `/api/transaction-drafts` | Owner & Kasir | daftar draf + paging; Kasir hanya miliknya, Owner semua |
| POST | `/api/transaction-drafts` | Owner & Kasir | simpan keranjang jadi draf, `201` |
| DELETE | `/api/transaction-drafts/{id}` | Owner & Kasir | hapus draf; Kasir hanya draf miliknya (`403` bila milik orang lain) |

Query daftar: `page`, `per_page` (1–100, default 15), `search` (nama/catatan),
`user_id` (khusus Owner), `branch_id`. Response ikut membawa `meta` +
`ringkasan { total_draf, total_nilai }`.

Body POST (sama bentuknya dengan `/api/checkout` #42):

```json
{ "name": "Pelanggan Anonim",
  "items": [ { "varian_id": 2, "jumlah": 2 } ],
  "metode_bayar": "qris", "catatan": "opsional" }
```

`varian_id` boleh alias (`variant_id` / `product_variant_id`), `jumlah` boleh
`qty` / `quantity`; duplikat varian digabung jumlahnya. `name` kosong →
server memberi nama default `Draf dd/MM/yyyy HH:mm`.

Kode status: `200` sukses · `201` tersimpan · `401` tanpa token ·
`403` Kasir menghapus draf kasir lain · `404` id tidak ada · `422` validasi.

**Aturan bisnis**
- Menyimpan draf **tidak** menyentuh `product_variants.stock` dan **tidak**
  menulis `stock_mutations` — hanya baris di `transaction_drafts`.
- `total` / `subtotal` dihitung dari `product_variants.price` di server, bukan
  dari body request (harga selundupan dari browser diabaikan).
- Nama/SKU/ukuran/warna/harga difoto ke kolom `items` saat draf dibuat, jadi
  daftar draf tetap terbaca walau katalog berubah kemudian.
- Pemotongan stok tetap urusan `POST /api/checkout` (#42) saat draf dibayar.

**UI — `resources/views/kasir/kasir.blade.php` (halaman Pembayaran)**
- Tombol **SIMPAN DRAFT** (sebelumnya statis) + input "Nama draf (opsional)" →
  `POST /api/transaction-drafts` dari isi keranjang localStorage
  (`annur_keranjang`) + metode bayar terpilih.
- Panel baru **Draf Transaksi Tertunda** di bawah keranjang: daftar kartu per
  draf (nama, id, unit, metode, tanggal, kasir, total, rincian item) + tombol
  refresh, pakai `GET /api/transaction-drafts?per_page=20`.
- Tombol **MUAT KE KERANJANG** menimpa `annur_keranjang` dengan isi draf lalu
  reload (confirm bila keranjang belum kosong); **HAPUS** memanggil
  `DELETE /api/transaction-drafts/{id}` (confirm).
- Draf yang dimuat lalu dibayar ikut dihapus otomatis oleh blok sukses
  `bayar()` (via `annur_draft_dipakai`), supaya tidak tertinggal sebagai
  "tertunda".
- Tombol `-` di keranjang: qty >1 → turunkan; qty 1 → item dihapus dari
  keranjang (semua baris mentah varian yang sama ikut dibuang), lalu reload.

**Verifikasi**
- `tests/Feature/Api/TransactionDraftApiTest.php` → 12 test, 69 assertion, hijau.
  `php artisan test --filter=TransactionDraftApiTest`
- HTTP nyata (`php artisan serve` + curl, akun seed): POST `201` (total
  `500000` = 2 × harga DB 250000), stok varian tetap `24` dan
  `stock_mutations` tidak bertambah, GET `200` (Owner lihat 2 draf, Kasir
  hanya 1 miliknya), DELETE draf kasir lain oleh kasir `403`, DELETE draf
  sendiri `200`, DELETE ulang `404`, tanpa token `401`, `items: []` `422`.
- UI: `GET /kasir/pembayaran` `200`, tanpa exception Blade; markup memuat
  `SIMPAN DRAFT`, `Draf Transaksi Tertunda`, `MUAT KE KERANJANG`, dan
  `api/transaction-drafts`; skrip inline lolos `node --check`.

**Catatan suite**
`php artisan test` penuh: 81/83 hijau. Dua kegagalan sudah ada SEBELUM issue ini
(dicek di worktree bersih `HEAD`): `AuthApiTest::test_login_...` (asertif
"password tidak terbawa response" kalah oleh kolom `password_plain` dari Issue #9)
dan `ExampleTest` (route `/` kini redirect `302` ke `/login`). Keduanya ranah
issue #6/#9, bukan #43.
