<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar & Cek Stok - Manajemen Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        /* Latar belakang diset via JS dari data-bg di body — sengaja tidak pakai
           echo Blade di dalam style block supaya linter CSS editor tidak error. */
        .badge-stok-aman { background-color: #E8F5E9; color: #2E7D32; border: 1px solid #A5D6A7; }
        .badge-stok-menipis { background-color: #FFF8E1; color: #B8860B; border: 1px solid var(--gold-border); }
        .badge-stok-habis { background-color: #FFEBEE; color: #C62828; border: 1px solid #EF9A9A; }
    </style>
</head>
<body data-bg="{{ asset('aset/bg.jpg') }}" data-login-url="{{ route('login') }}" data-stok-url="{{ route('owner.stok') }}" data-stok-masuk-url="{{ route('owner.stok-masuk') }}">

<div class="app-container">
    <!-- Header -->
    <header class="app-header px-4 py-3 d-flex justify-content-between align-items-center sticky-top">
        <div class="d-flex align-items-center gap-3">
            <button class="btn wf-btn-light px-3 py-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
                <i class="bi bi-list fs-5"></i>
            </button>
            <div>
                <h5 class="mb-0 fw-bold" style="color: var(--text-dark);">Manajemen Stok & Inventaris</h5>
                <small style="color: var(--text-muted);">Daftar & Cek Stok Varian Produk</small>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('owner.stok-masuk') }}" class="btn wf-btn-dark px-3 py-2">
                <i class="bi bi-plus-circle me-1"></i> Stok Masuk
            </a>
            <a href="{{ route('owner.stok-keluar') }}" class="btn wf-btn-light px-3 py-2">
                <i class="bi bi-dash-circle me-1"></i> Stok Keluar
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="p-4 flex-grow-1">
        <!-- Ringkasan Stok (diisi dari GET /api/stocks -> data.summary) -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="wf-box-solid p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <small style="color: var(--text-muted);">Total Varian Aktif</small>
                        <h4 class="mb-0 fw-bold mt-1" id="cardTotalVarian">-</h4>
                    </div>
                    <div class="p-3 rounded-3" style="background-color: var(--gold-soft-bg); color: var(--gold-primary);">
                        <i class="bi bi-box-seam fs-4"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="wf-box-solid p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <small style="color: var(--text-muted);">Stok Menipis (&le; batas minimum)</small>
                        <h4 class="mb-0 fw-bold mt-1" style="color: var(--gold-hover);" id="cardMenipis">-</h4>
                    </div>
                    <div class="p-3 rounded-3" style="background-color: #FFF8E1; color: var(--gold-hover);">
                        <i class="bi bi-exclamation-triangle fs-4"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="wf-box-solid p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <small style="color: var(--text-muted);">Stok Habis (0)</small>
                        <h4 class="mb-0 fw-bold mt-1 text-danger" id="cardHabis">-</h4>
                    </div>
                    <div class="p-3 rounded-3 bg-danger-subtle text-danger">
                        <i class="bi bi-x-octagon fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Barang Keluar / Masuk (dari stock_mutations, Issue #26) -->
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="wf-box-solid p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <small style="color: var(--text-muted);">Total Barang Keluar</small>
                        <h4 class="mb-0 fw-bold mt-1 text-danger" id="cardTotalKeluar">-</h4>
                    </div>
                    <div class="p-3 rounded-3 bg-danger-subtle text-danger">
                        <i class="bi bi-box-arrow-up fs-4"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="wf-box-solid p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <small style="color: var(--text-muted);">Total Barang Masuk</small>
                        <h4 class="mb-0 fw-bold mt-1" style="color: #2E7D32;" id="cardTotalMasuk">-</h4>
                    </div>
                    <div class="p-3 rounded-3" style="background-color: #E8F5E9; color: #2E7D32;">
                        <i class="bi bi-box-arrow-in-down fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Pencarian -->
        <div class="wf-box-solid p-3 mb-4">
            <div class="row g-2 align-items-center">
                <div class="col-md-6">
                    <div class="input-group wf-box-solid px-3 py-1">
                        <span class="input-group-text bg-transparent border-0" style="color: var(--gold-primary);">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="searchStok" class="form-control wf-input-custom" placeholder="Cari nama produk, SKU, atau ukuran...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select id="filterStatus" class="form-select wf-box-solid py-2" style="font-size: 14px;">
                        <option value="all">Semua Status Stok</option>
                        <option value="aman">Stok Aman</option>
                        <option value="menipis">Stok Menipis</option>
                        <option value="habis">Stok Habis</option>
                    </select>
                </div>
                <div class="col-md-3 text-md-end">
                    <a href="stok_opname.php" class="btn wf-btn-light w-100 py-2">
                        <i class="bi bi-clipboard-check me-1"></i> Opname & Mutasi
                    </a>
                </div>
            </div>
        </div>

        <!-- Tabel Stok -->
        <div class="wf-box-solid p-4">
            <div class="table-responsive">
                <table class="table align-middle mb-0" id="tabelStok">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--gold-border); color: var(--text-muted); font-size: 13px;">
                            <th>SKU / BARCODE</th>
                            <th>NAMA PRODUK</th>
                            <th>VARIAN / UKURAN</th>
                            <th>STOK TERSEDIA</th>
                            <th>STATUS</th>
                            <th class="text-end">AKSI CEPAT</th>
                        </tr>
                    </thead>
                    <tbody style="font-size: 14px;" id="tbodyStok">
                        <tr id="rowLoading">
                            <td colspan="6" class="text-center py-4" style="color: var(--text-muted);">
                                <span class="spinner-border spinner-border-sm me-2"></span> Memuat data stok...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- Sidebar Navigation -->
<div class="offcanvas offcanvas-start offcanvas-sidebar" tabindex="-1" id="sidebarMenu">
    <div class="offcanvas-header border-bottom" style="border-color: var(--gold-border) !important;">
        <h6 class="offcanvas-title fw-bold" style="color: var(--gold-primary);">MENU INVENTARIS</h6>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <a href="{{ route('owner.dashboard') }}" class="nav-link-wf"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="{{ route('owner.produk') }}" class="nav-link-wf"><i class="bi bi-bag"></i> Kelola Produk</a>
        <hr style="border-color: var(--gold-border);">
        <a href="{{ route('owner.stok') }}" class="nav-link-wf active"><i class="bi bi-boxes"></i> Daftar & Cek Stok</a>
        <a href="{{ route('owner.stok-masuk') }}" class="nav-link-wf"><i class="bi bi-box-arrow-in-down"></i> Stok Masuk</a>
        <a href="{{ route('owner.stok-keluar') }}" class="nav-link-wf"><i class="bi bi-box-arrow-up"></i> Stok Keluar</a>
        <a href="stok_opname.php" class="nav-link-wf"><i class="bi bi-clipboard-check"></i> Stok Opname & Mutasi</a>
    </div>
</div>

<!-- Modal Aksi Cepat - Kurang Stok.
     Aturan Issue #26: alasan & keterangan WAJIB. Jadi tidak dilewati, tapi
     sudah terisi default supaya owner cukup tekan "Kurangi". -->
<div class="modal fade" id="modalKurangCepat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h6 class="modal-title fw-bold">Kurang Stok Cepat</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-0">
                <p class="mb-3" style="color: var(--text-muted); font-size: 14px;" id="kurangSku"></p>
                <div class="row g-2">
                    <div class="col-5">
                        <label class="form-label small fw-semibold">JUMLAH</label>
                        <input type="number" id="kurangJumlah" class="form-control wf-input-custom" min="1" value="1">
                    </div>
                    <div class="col-7">
                        <label class="form-label small fw-semibold">ALASAN</label>
                        <select id="kurangAlasan" class="form-select wf-input-custom">
                            <option value="rusak" selected>Rusak</option>
                            <option value="hilang">Hilang</option>
                            <option value="retur">Retur Supplier</option>
                            <option value="sample">Sample / Display</option>
                        </select>
                    </div>
                </div>
                <div class="mt-2">
                    <label class="form-label small fw-semibold">KETERANGAN</label>
                    <input type="text" id="kurangKeterangan" class="form-control wf-input-custom" maxlength="500">
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn wf-btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn wf-btn-dark" id="btnKurangi">
                    <i class="bi bi-dash me-1"></i> Kurangi
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Toast hasil aksi cepat -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" id="toastCepat" style="z-index: 1090;"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Issue #25 — Daftar & Cek Stok.
    // Data diambil dari GET /api/stocks (Bearer token dari localStorage, diset
    // oleh halaman login). Kolom tabel dan kartu ringkasan diisi dari JSON itu,
    // bukan angka statis lagi.
    const searchInput = document.getElementById('searchStok');
    const filterSelect = document.getElementById('filterStatus');
    const tbody = document.getElementById('tbodyStok');

    const LABEL_STATUS = { aman: 'Stok Aman', menipis: 'Menipis', habis: 'Habis' };
    const KELAS_BADGE = { aman: 'badge-stok-aman', menipis: 'badge-stok-menipis', habis: 'badge-stok-habis' };
    const KELAS_STOK = { aman: 'fw-bold', menipis: 'fw-bold', habis: 'fw-bold text-danger' };

    let stokList = [];
    let itemById = new Map();

    // URL Blade dibaca dari data-* di body, bukan ditulis langsung di dalam
    // script/style block — editor VS Code tidak mengenal Blade, jadi echo
    // Blade di dalam JS/CSS dianggap syntax error padahal hasilnya benar.
    const LOGIN_URL = document.body.dataset.loginUrl;
    const STOK_MASUK_URL = document.body.dataset.stokMasukUrl;

    document.body.style.background =
        'linear-gradient(rgba(255, 255, 255, 0.65), rgba(255, 255, 255, 0.65)), '
        + 'url("' + document.body.dataset.bg + '") no-repeat center center fixed';
    document.body.style.backgroundSize = 'cover';

    function esc(teks) {
        return String(teks ?? '').replace(/[&<>"']/g, c => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        })[c]);
    }

    function renderRingkasan(summary) {
        document.getElementById('cardTotalVarian').textContent = summary.total_item + ' Varian';
        document.getElementById('cardMenipis').textContent = summary.low_stock_count + ' Varian';
        document.getElementById('cardHabis').textContent = summary.out_of_stock_count + ' Varian';
        document.getElementById('cardTotalKeluar').textContent = (summary.total_keluar ?? 0) + ' Unit';
        document.getElementById('cardTotalMasuk').textContent = (summary.total_masuk ?? 0) + ' Unit';
    }

    function renderTabel() {
        const keyword = searchInput.value.toLowerCase().trim();
        const status = filterSelect.value;

        const tampil = stokList.filter(item => {
            const teks = [item.sku, item.product_name, item.variant_label].join(' ').toLowerCase();
            const cocokText = keyword === '' || teks.includes(keyword);
            const cocokStatus = status === 'all' || item.status === status;
            return cocokText && cocokStatus;
        });

        if (tampil.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center py-4" style="color: var(--text-muted);">'
                + 'Tidak ada stok yang cocok.</td></tr>';
            return;
        }

        itemById = new Map(stokList.map(item => [item.id, item]));

        tbody.innerHTML = tampil.map(item => {
            // AKSI CEPAT = ubah stok tanpa pindah halaman.
            //   "+"  -> langsung POST /api/stock-mutations/in, 1 unit, tanpa form
            //           (supplier & catatan opsional per Issue #27).
            //   "-"  -> modal kecil sudah terisi default; alasan & keterangan wajib
            //           per Issue #26, tapi owner cukup tekan "Kurangi".
            //   ikon -> halaman Stok Masuk lengkap kalau perlu supplier/tanggal.
            const tambah = '<button type="button" class="btn btn-sm wf-btn-light me-1 btn-cepat-in"'
                + ' data-id="' + item.id + '" title="Tambah 1 stok sekarang"><i class="bi bi-plus"></i></button>';

            const kurang = item.stock > 0
                ? '<button type="button" class="btn btn-sm wf-btn-light btn-cepat-out" data-id="' + item.id
                  + '" title="Kurangi stok"><i class="bi bi-dash"></i></button>'
                : '<button type="button" class="btn btn-sm wf-btn-light" disabled title="Stok sudah 0"><i class="bi bi-dash"></i></button>';

            const lengkap = item.status === 'habis'
                ? '<a href="' + STOK_MASUK_URL + '?varian_id=' + item.id + '" class="btn btn-sm wf-btn-dark ms-1"'
                  + ' title="Catat restock dengan supplier"><i class="bi bi-box-arrow-in-down me-1"></i>Restock</a>'
                : '<a href="' + STOK_MASUK_URL + '?varian_id=' + item.id + '" class="btn btn-sm btn-link ms-1 p-1"'
                  + ' style="color: var(--text-muted);" title="Form lengkap (supplier, tanggal, catatan)">'
                  + '<i class="bi bi-pencil-square"></i></a>';

            const gayaWarna = item.status === 'menipis' ? ' style="color: var(--gold-hover);"' : '';

            return '<tr data-status="' + esc(item.status) + '">'
                + '<td class="fw-semibold">' + esc(item.sku) + '</td>'
                + '<td>' + esc(item.product_name) + '</td>'
                + '<td>' + esc(item.variant_label) + '</td>'
                + '<td class="' + KELAS_STOK[item.status] + '" data-sel-stok="' + item.id + '"' + gayaWarna + '>' + esc(item.stock) + '</td>'
                + '<td><span class="badge rounded-pill px-3 py-2 ' + KELAS_BADGE[item.status] + '">'
                  + LABEL_STATUS[item.status] + '</span></td>'
                + '<td class="text-end">' + tambah + kurang + lengkap + '</td>'
                + '</tr>';
        }).join('');
    }

    async function muatStok() {
        const token = localStorage.getItem('annur_token');

        if (!token) {
            window.location.href = LOGIN_URL;
            return;
        }

        try {
            const res = await fetch('/api/stocks?per_page=100', {
                headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
            });

            // Token kedaluwarsa / tidak valid -> balik ke login
            if (res.status === 401) {
                localStorage.removeItem('annur_token');
                localStorage.removeItem('annur_user');
                window.location.href = LOGIN_URL;
                return;
            }

            const hasil = await res.json();
            stokList = hasil.data.stocks;
            renderRingkasan(hasil.data.summary);
            renderTabel();
        } catch (e) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-danger">'
                + 'Gagal memuat data stok. Coba muat ulang halaman.</td></tr>';
        }
    }

    // ---- AKSI CEPAT --------------------------------------------------------
    const toastWrap = document.getElementById('toastCepat');
    const modalKurangEl = document.getElementById('modalKurangCepat');
    const modalKurang = new bootstrap.Modal(modalKurangEl);
    const kurangSku = document.getElementById('kurangSku');
    const kurangJumlah = document.getElementById('kurangJumlah');
    const kurangAlasan = document.getElementById('kurangAlasan');
    const kurangKeterangan = document.getElementById('kurangKeterangan');
    const btnKurangi = document.getElementById('btnKurangi');

    let sedangProses = false;
    let itemDikurangi = null;
    let keteranganAuto = true;

    function toast(pesan, sukses = true) {
        const el = document.createElement('div');
        el.className = 'toast align-items-center border-0 mb-2 '
            + (sukses ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger');
        el.setAttribute('role', 'alert');
        el.innerHTML = '<div class="d-flex"><div class="toast-body fw-semibold">' + esc(pesan)
            + '</div><button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"></button></div>';
        toastWrap.appendChild(el);
        const instance = new bootstrap.Toast(el, { delay: 3500 });
        el.addEventListener('hidden.bs.toast', () => { el.remove(); instance.dispose(); });
        instance.show();
    }

    function keteranganDefault(jumlah) {
        return 'Aksi cepat dari Daftar & Cek Stok: ' + jumlah + ' unit';
    }

    async function kirimMutation(path, body) {
        const token = localStorage.getItem('annur_token');
        if (!token) {
            window.location.href = LOGIN_URL;
            return null;
        }

        const res = await fetch('/api/stock-mutations/' + path, {
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + token,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(body)
        });

        if (res.status === 401) {
            localStorage.removeItem('annur_token');
            localStorage.removeItem('annur_user');
            window.location.href = LOGIN_URL;
            return null;
        }

        return { status: res.status, json: await res.json() };
    }

    // Tombol "+" langsung mencatat stok masuk 1 unit — tidak ada form sama sekali.
    async function tambahCepat(button) {
        const item = itemById.get(Number(button.dataset.id));
        if (!item || sedangProses) {
            return;
        }

        sedangProses = true;
        button.disabled = true;

        try {
            const jawaban = await kirimMutation('in', {
                varian_id: item.id,
                jumlah: 1,
                catatan: keteranganDefault(1)
            });
            if (!jawaban) {
                return;
            }

            if (jawaban.status === 201) {
                toast(item.sku + ' +1 -> stok ' + jawaban.json.data.stock_sekarang, true);
                await muatStok();
            } else {
                toast(jawaban.json.message || 'Gagal menambah stok.', false);
            }
        } catch (e) {
            toast('Gagal menghubungi server. Coba lagi.', false);
        } finally {
            sedangProses = false;
            button.disabled = false;
        }
    }

    tbody.addEventListener('click', event => {
        const buttonIn = event.target.closest('.btn-cepat-in');
        if (buttonIn) {
            tambahCepat(buttonIn);
            return;
        }

        const buttonOut = event.target.closest('.btn-cepat-out');
        if (buttonOut) {
            itemDikurangi = itemById.get(Number(buttonOut.dataset.id));
            if (!itemDikurangi) {
                return;
            }

            kurangSku.textContent = itemDikurangi.sku + ' — ' + itemDikurangi.product_name
                + ' (' + itemDikurangi.variant_label + ') · stok ' + itemDikurangi.stock;
            kurangJumlah.max = String(itemDikurangi.stock);
            kurangJumlah.value = '1';
            kurangAlasan.value = 'rusak';
            keteranganAuto = true;
            kurangKeterangan.value = keteranganDefault(1);
            modalKurang.show();
        }
    });

    // Kalau jumlah diubah dan keterangan masih bawaan, ikut perbarui teksnya.
    kurangJumlah.addEventListener('input', () => {
        if (keteranganAuto) {
            const jumlah = Math.max(1, Number(kurangJumlah.value) || 1);
            kurangKeterangan.value = keteranganDefault(jumlah);
        }
    });
    kurangKeterangan.addEventListener('input', () => { keteranganAuto = false; });

    btnKurangi.addEventListener('click', async () => {
        const item = itemDikurangi;
        if (!item || sedangProses) {
            return;
        }

        const jumlah = Math.min(Math.max(Number(kurangJumlah.value) || 1, 1), item.stock);
        const keterangan = kurangKeterangan.value.trim();

        if (keterangan === '') {
            toast('Keterangan wajib diisi.', false);
            return;
        }

        sedangProses = true;
        btnKurangi.disabled = true;

        try {
            const jawaban = await kirimMutation('out', {
                varian_id: item.id,
                jumlah: jumlah,
                alasan: kurangAlasan.value,
                keterangan: keterangan
            });
            if (!jawaban) {
                return;
            }

            if (jawaban.status === 201) {
                toast(item.sku + ' -' + jumlah + ' -> stok ' + jawaban.json.data.stock_sekarang, true);
                modalKurang.hide();
                await muatStok();
            } else {
                toast(jawaban.json.message || 'Gagal mengurangi stok.', false);
            }
        } catch (e) {
            toast('Gagal menghubungi server. Coba lagi.', false);
        } finally {
            sedangProses = false;
            btnKurangi.disabled = false;
        }
    });

    searchInput.addEventListener('input', renderTabel);
    filterSelect.addEventListener('change', renderTabel);

    // Pendalaman dari kartu dashboard: /owner/stok?status=menipis|habis|aman
    // langsung memilih dropdown filterStatus.
    const statusDariUrl = new URLSearchParams(window.location.search).get('status');
    if (statusDariUrl && ['aman', 'menipis', 'habis'].includes(statusDariUrl)) {
        filterSelect.value = statusDariUrl;
    }

    muatStok();
</script>
</body>
</html>