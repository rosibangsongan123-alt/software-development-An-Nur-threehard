<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Masuk - Manajemen Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body data-bg="{{ asset('aset/bg.jpg') }}" data-login-url="{{ route('login') }}">

<div class="app-container">
    <!-- Header -->
    <header class="app-header px-4 py-3 d-flex justify-content-between align-items-center sticky-top">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('owner.stok') }}" class="btn wf-btn-light px-3 py-2">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h5 class="mb-0 fw-bold">Pencatatan Stok Masuk</h5>
                <small style="color: var(--text-muted);">Tambah stok barang masuk dari supplier atau produksi</small>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('owner.stok') }}" class="btn wf-btn-light px-3 py-2">
                <i class="bi bi-boxes me-1"></i> Daftar Stok
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="p-4 flex-grow-1">
        <div class="row g-4">
            <!-- Form Stok Masuk: submit -> POST /api/stock-mutations/in (Issue #27) -->
            <div class="col-lg-5">
                <div class="wf-box-solid p-4">
                    <h6 class="fw-bold mb-3" style="color: var(--gold-primary);">
                        <i class="bi bi-box-arrow-in-down me-2"></i>Form Barang Masuk
                    </h6>

                    <div id="alertArea" class="d-none mb-3"></div>

                    <form id="formStokMasuk">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Tanggal Masuk</label>
                            <div class="wf-box-solid px-3 py-1">
                                <input type="date" name="tanggal" id="inputTanggal" class="form-control wf-input-custom" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Pilih Produk & Varian</label>
                            <div class="wf-box-solid px-3 py-1">
                                <select name="varian_id" id="selectVarian" class="form-select wf-input-custom" required>
                                    <option value="">-- Memuat data varian... --</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Jumlah Masuk</label>
                            <div class="wf-box-solid px-3 py-1">
                                <input type="number" name="jumlah" id="inputJumlah" min="1" max="999999" class="form-control wf-input-custom" placeholder="Contoh: 20" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Supplier / Sumber</label>
                            <div class="wf-box-solid px-3 py-1">
                                <input type="text" name="supplier" id="inputSupplier" maxlength="120" class="form-control wf-input-custom" placeholder="Nama supplier atau nomor PO">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold small">Catatan Tambahan</label>
                            <div class="wf-box-solid px-3 py-2">
                                <textarea name="catatan" id="inputCatatan" rows="2" maxlength="500" class="form-control wf-input-custom" placeholder="Keterangan kondisi barang masuk..."></textarea>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" id="btnSimpan" class="btn wf-btn-dark w-100 py-2">
                                <i class="bi bi-check2-circle me-1"></i> Simpan Stok Masuk
                            </button>
                            <button type="reset" class="btn wf-btn-light px-3 py-2">Reset</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Riwayat Stok Masuk: diisi dari GET /api/stock-mutations/in -->
            <div class="col-lg-7">
                <div class="wf-box-solid p-4 h-100">
                    <h6 class="fw-bold mb-3">Riwayat Stok Masuk Terbaru</h6>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr style="border-bottom: 2px solid var(--gold-border); color: var(--text-muted); font-size: 13px;">
                                    <th>TANGGAL</th>
                                    <th>PRODUK & VARIAN</th>
                                    <th>SUPPLIER</th>
                                    <th class="text-end">JUMLAH</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyRiwayat" style="font-size: 14px;">
                                <tr><td colspan="4" class="text-center py-4" style="color: var(--text-muted);">Memuat riwayat...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Issue #27 — Stok Masuk API.
    // - Dropdown varian   : GET /api/stocks (stok saat ini per varian)
    // - Simpan barang masuk: POST /api/stock-mutations/in -> stok varian bertambah otomatis
    // - Riwayat           : GET /api/stock-mutations/in
    // Bearer token diambil dari localStorage (diset halaman login), sama polanya
    // dengan stok_keluar.blade.php.
    const LOGIN_URL = document.body.dataset.loginUrl;

    const selectVarian = document.getElementById('selectVarian');
    const inputTanggal = document.getElementById('inputTanggal');
    const inputJumlah = document.getElementById('inputJumlah');
    const inputSupplier = document.getElementById('inputSupplier');
    const inputCatatan = document.getElementById('inputCatatan');
    const btnSimpan = document.getElementById('btnSimpan');
    const alertArea = document.getElementById('alertArea');
    const tbodyRiwayat = document.getElementById('tbodyRiwayat');

    let token = null;

    // Latar belakang diset via JS dari data-bg di body (pola daftar_stok).
    document.body.style.background =
        'linear-gradient(rgba(255, 255, 255, 0.65), rgba(255, 255, 255, 0.65)), '
        + 'url("' + document.body.dataset.bg + '") no-repeat center center fixed';
    document.body.style.backgroundSize = 'cover';

    // Tanggal default = hari ini (seperti perilaku halaman lama).
    inputTanggal.value = new Date().toISOString().slice(0, 10);

    function esc(teks) {
        return String(teks ?? '').replace(/[&<>"']/g, c => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        })[c]);
    }

    function tampilkanAlert(tipe, pesan) {
        alertArea.className = 'alert alert-' + tipe;
        alertArea.innerHTML = pesan;
    }

    function sembunyikanAlert() {
        alertArea.classList.add('d-none');
    }

    async function apiJson(url, options = {}) {
        const res = await fetch(url, {
            ...options,
            headers: {
                'Authorization': 'Bearer ' + token,
                'Accept': 'application/json',
                ...(options.headers || {})
            }
        });

        if (res.status === 401) {
            localStorage.removeItem('annur_token');
            localStorage.removeItem('annur_user');
            window.location.href = LOGIN_URL;
            return null;
        }

        return { status: res.status, body: await res.json() };
    }

    // Dropdown varian dari GET /api/stocks. Deep-link ?varian_id=... dari tombol
    // Restock di halaman Daftar Stok ikut ter-pilih.
    async function muatVarian() {
        const hasil = await apiJson('/api/stocks?per_page=100');
        if (!hasil) return;

        const daftar = hasil.body?.data?.stocks ?? [];
        const pilih = new URLSearchParams(window.location.search).get('varian_id');

        selectVarian.innerHTML = '<option value="">-- Pilih Varian Produk --</option>'
            + daftar.map(v => '<option value="' + esc(v.id) + '" data-stok="' + esc(v.stock) + '">'
                + esc(v.sku) + ' | ' + esc(v.product_name)
                + (v.variant_label ? ' (' + esc(v.variant_label) + ')' : '')
                + ' — Stok: ' + esc(v.stock) + '</option>').join('');

        if (pilih) {
            selectVarian.value = pilih;
            if (selectVarian.value === pilih) {
                inputJumlah.focus();
            }
        }
    }

    // Riwayat dari GET /api/stock-mutations/in (Issue #27).
    async function muatRiwayat() {
        const hasil = await apiJson('/api/stock-mutations/in?per_page=10');
        if (!hasil) return;

        const daftar = hasil.body?.data?.mutations ?? [];

        if (daftar.length === 0) {
            tbodyRiwayat.innerHTML = '<tr><td colspan="4" class="text-center py-4" style="color: var(--text-muted);">'
                + 'Belum ada riwayat stok masuk.</td></tr>';
            return;
        }

        tbodyRiwayat.innerHTML = daftar.map(m => {
            const tglStr = String(m.tanggal ?? '').slice(0, 10);
            const tanggal = tglStr ? new Date(tglStr + 'T00:00:00').toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) : '-';
            return '<tr>'
                + '<td>' + esc(tanggal) + '</td>'
                + '<td><div class="fw-semibold">' + esc(m.product_name) + '</div>'
                + '<small style="color: var(--text-muted);">' + esc(m.sku) + (m.variant_label ? ' / ' + esc(m.variant_label) : '') + '</small></td>'
                + '<td>' + (m.supplier ? esc(m.supplier) : '<span style="color: var(--text-muted);">-</span>') + '</td>'
                + '<td class="text-end fw-bold text-success">+' + esc(m.quantity) + '</td>'
                + '</tr>';
        }).join('');
    }

    document.getElementById('formStokMasuk').addEventListener('submit', async (e) => {
        e.preventDefault();
        sembunyikanAlert();
        btnSimpan.disabled = true;

        try {
            const hasil = await apiJson('/api/stock-mutations/in', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    tanggal: inputTanggal.value,
                    varian_id: parseInt(selectVarian.value, 10),
                    jumlah: parseInt(inputJumlah.value, 10),
                    supplier: inputSupplier.value.trim(),
                    catatan: inputCatatan.value.trim()
                })
            });
            if (!hasil) return;

            if (hasil.status === 201) {
                const d = hasil.body.data;
                tampilkanAlert('success',
                    '<i class="bi bi-check-circle me-1"></i>' + esc(hasil.body.message)
                    + ' Stok sekarang: <b>' + esc(d.stock_sekarang) + '</b>.');
                inputJumlah.value = '';
                inputSupplier.value = '';
                inputCatatan.value = '';
                await Promise.all([muatVarian(), muatRiwayat()]);
            } else if (hasil.status === 422 && hasil.body.errors) {
                const pesan = Object.values(hasil.body.errors).flat().map(m => esc(m)).join('<br>');
                tampilkanAlert('danger', pesan || 'Data belum valid.');
            } else {
                tampilkanAlert('danger', esc(hasil.body?.message || 'Gagal mencatat stok masuk.'));
            }
        } catch (err) {
            tampilkanAlert('danger', 'Gagal terhubung ke server. Coba lagi.');
        } finally {
            btnSimpan.disabled = false;
        }
    });

    // Tombol Reset: tanggal kembali ke hari ini, bukan kosong.
    document.getElementById('formStokMasuk').addEventListener('reset', () => {
        sembunyikanAlert();
        setTimeout(() => { inputTanggal.value = new Date().toISOString().slice(0, 10); }, 0);
    });

    // Guard: halaman Owner, token harus ada (sama seperti halaman stok lain).
    token = localStorage.getItem('annur_token');
    if (!token) {
        window.location.href = LOGIN_URL;
    } else {
        muatVarian();
        muatRiwayat();
    }
</script>
</body>
</html>
