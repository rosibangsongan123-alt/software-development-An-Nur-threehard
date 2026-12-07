<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Opname & Riwayat Mutasi - Manajemen Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        body {
            background: linear-gradient(rgba(255, 255, 255, 0.65), rgba(255, 255, 255, 0.65)),
                        url('{{ asset('aset/bg.jpg') }}') no-repeat center center fixed !important;
            background-size: cover !important;
        }
    </style>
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
                <h5 class="mb-0 fw-bold">Stok Opname & Riwayat Mutasi</h5>
                <small style="color: var(--text-muted);">Penyesuaian stok fisik & log pergerakan barang</small>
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
        <div id="alertArea" class="d-none mb-3"></div>

        <!-- Form Stok Opname -->
        <div class="wf-box-solid p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0" style="color: var(--gold-primary);">
                    <i class="bi bi-clipboard-check me-2"></i>Input Stok Opname Fisik
                </h6>
                <span class="badge rounded-pill px-3 py-2" style="background-color: var(--gold-soft-bg); color: var(--gold-hover); border: 1px solid var(--gold-border);">
                    Selisih dihitung otomatis
                </span>
            </div>

            <form id="formStokOpname">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Tanggal Opname</label>
                    <div class="wf-box-solid px-3 py-1">
                        <input type="date" name="tanggal" id="inputTanggal" class="form-control wf-input-custom" required>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr style="border-bottom: 2px solid var(--gold-border); color: var(--text-muted); font-size: 13px;">
                                <th>SKU</th>
                                <th>PRODUK & VARIAN</th>
                                <th class="text-center">STOK SISTEM</th>
                                <th class="text-center" style="width: 170px;">STOK FISIK</th>
                                <th class="text-center">SELISIH</th>
                                <th>CATATAN OPNAME</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyOpname" style="font-size: 14px;">
                            <tr><td colspan="6" class="text-center py-4" style="color: var(--text-muted);">Memuat daftar varian...</td></tr>
                        </tbody>
                    </table>
                </div>

                <div class="text-end mt-3">
                    <button type="submit" id="btnSimpan" class="btn wf-btn-dark px-4 py-2">
                        <i class="bi bi-save me-1"></i> Simpan Hasil Opname
                    </button>
                </div>
            </form>
        </div>

        <!-- Riwayat Mutasi Stok -->
        <div class="wf-box-solid p-4">
            <h6 class="fw-bold mb-3">Riwayat Mutasi Stok Keseluruhan</h6>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--gold-border); color: var(--text-muted); font-size: 13px;">
                            <th>WAKTU</th>
                            <th>PRODUK & VARIAN</th>
                            <th>JENIS MUTASI</th>
                            <th class="text-center">PERUBAHAN</th>
                            <th class="text-center">STOK AKHIR</th>
                            <th>KETERANGAN</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyRiwayat" style="font-size: 14px;">
                        <tr><td colspan="6" class="text-center py-4" style="color: var(--text-muted);">Memuat riwayat...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Issue #28 — Stok Opname & Riwayat Mutasi API.
    // - Daftar varian     : GET /api/stocks (stok sistem per varian)
    // - Simpan opname     : POST /api/stock-opname -> stok disesuaikan + catatan mutasi
    // - Riwayat semua     : GET /api/stock-mutations (masuk, keluar, opname)
    // Bearer token diambil dari localStorage (diset halaman login).
    const LOGIN_URL = document.body.dataset.loginUrl;

    const inputTanggal = document.getElementById('inputTanggal');
    const tbodyOpname = document.getElementById('tbodyOpname');
    const tbodyRiwayat = document.getElementById('tbodyRiwayat');
    const btnSimpan = document.getElementById('btnSimpan');
    const alertArea = document.getElementById('alertArea');
    const formStokOpname = document.getElementById('formStokOpname');

    let token = null;

    document.body.style.background =
        'linear-gradient(rgba(255, 255, 255, 0.65), rgba(255, 255, 255, 0.65)), '
        + 'url("' + document.body.dataset.bg + '") no-repeat center center fixed';
    document.body.style.backgroundSize = 'cover';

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

    // Daftar varian dari GET /api/stocks -> dibangun jadi tabel input opname.
    async function muatVarian() {
        const hasil = await apiJson('/api/stocks?per_page=100');
        if (!hasil) return;

        const daftar = hasil.body?.data?.stocks ?? [];
        const rows = daftar.map(v => {
            const stok = parseInt(v.stock, 10) || 0;
            const label = v.variant_label ? ' (' + esc(v.variant_label) + ')' : '';
            return '<tr>'
                + '<td class="fw-semibold">' + esc(v.sku) + '</td>'
                + '<td><div class="fw-semibold">' + esc(v.product_name) + '</div>'
                + '<small style="color: var(--text-muted);">' + esc(v.sku) + label + '</small></td>'
                + '<td class="text-center"><span class="stok-sistem" data-sistem="' + stok + '">' + stok + '</span></td>'
                + '<td><input type="number" name="fisik" min="0" value="' + stok + '"'
                + ' class="form-control wf-input-custom text-center fw-bold input-fisik" data-id="' + esc(v.id) + '"></td>'
                + '<td class="text-center fw-bold hasil-selisih text-muted">0</td>'
                + '<td><input type="text" name="catatan" class="form-control wf-input-custom" placeholder="Opsional..."></td>'
                + '</tr>';
        }).join('');

        tbodyOpname.innerHTML = rows || '<tr><td colspan="6" class="text-center py-4" style="color: var(--text-muted);">Tidak ada varian produk.</td></tr>';
        pasangHitungSelisih();
    }

    // Hitung selisih otomatis (Stok Fisik - Stok Sistem) per baris.
    function pasangHitungSelisih() {
        document.querySelectorAll('.input-fisik').forEach(input => {
            input.addEventListener('input', function () {
                const row = this.closest('tr');
                const stokSistem = parseInt(row.querySelector('.stok-sistem').dataset.sistem, 10) || 0;
                const stokFisik = parseInt(this.value, 10);
                const cellSelisih = row.querySelector('.hasil-selisih');

                if (isNaN(stokFisik)) {
                    cellSelisih.textContent = '-';
                    cellSelisih.className = 'text-center fw-bold hasil-selisih text-muted';
                    return;
                }

                const selisih = stokFisik - stokSistem;
                if (selisih > 0) {
                    cellSelisih.textContent = '+' + selisih;
                    cellSelisih.className = 'text-center fw-bold hasil-selisih text-success';
                } else if (selisih < 0) {
                    cellSelisih.textContent = selisih;
                    cellSelisih.className = 'text-center fw-bold hasil-selisih text-danger';
                } else {
                    cellSelisih.textContent = '0';
                    cellSelisih.className = 'text-center fw-bold hasil-selisih text-muted';
                }
            });
        });
    }

    // Riwayat dari GET /api/stock-mutations (Issue #28).
    async function muatRiwayat() {
        const hasil = await apiJson('/api/stock-mutations?per_page=10');
        if (!hasil) return;

        const daftar = hasil.body?.data?.mutations ?? [];

        if (daftar.length === 0) {
            tbodyRiwayat.innerHTML = '<tr><td colspan="6" class="text-center py-4" style="color: var(--text-muted);">'
                + 'Belum ada riwayat mutasi stok.</td></tr>';
            return;
        }

        const badgeClass = {
            in: 'bg-success-subtle text-success',
            out: 'bg-danger-subtle text-danger',
            opname: 'bg-warning-subtle text-dark'
        };

        tbodyRiwayat.innerHTML = daftar.map(m => {
            let waktu = '-';
            if (m.created_at) {
                waktu = new Date(m.created_at).toLocaleString('id-ID', {
                    day: 'numeric', month: 'short', year: 'numeric',
                    hour: '2-digit', minute: '2-digit'
                });
            } else if (m.tanggal) {
                waktu = m.tanggal;
            }

            const jenis = m.jenis || 'opname';
            return '<tr>'
                + '<td>' + esc(waktu) + '</td>'
                + '<td><div class="fw-semibold">' + esc(m.product_name) + '</div>'
                + '<small style="color: var(--text-muted);">' + esc(m.sku)
                + (m.variant_label ? ' / ' + esc(m.variant_label) : '') + '</small></td>'
                + '<td><span class="badge ' + esc(badgeClass[jenis] ?? badgeClass.opname) + '">'
                + esc(m.jenis_label) + '</span></td>'
                + '<td class="text-center fw-bold">' + esc(m.perubahan) + '</td>'
                + '<td class="text-center fw-bold">' + esc(m.stok_akhir ?? '-') + '</td>'
                + '<td>' + esc(m.keterangan) + '</td>'
                + '</tr>';
        }).join('');
    }

    formStokOpname.addEventListener('submit', async (e) => {
        e.preventDefault();
        sembunyikanAlert();
        btnSimpan.disabled = true;

        try {
            const items = [];
            document.querySelectorAll('#tbodyOpname tr').forEach(tr => {
                const inp = tr.querySelector('.input-fisik');
                if (!inp) return;
                items.push({
                    varian_id: parseInt(inp.dataset.id, 10),
                    stok_fisik: parseInt(inp.value, 10),
                    catatan: tr.querySelector('input[name="catatan"]').value.trim()
                });
            });

            const hasil = await apiJson('/api/stock-opname', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    tanggal: inputTanggal.value,
                    items: items
                })
            });
            if (!hasil) return;

            if (hasil.status === 201) {
                const d = hasil.body.data;
                tampilkanAlert('success',
                    '<i class="bi bi-check-circle me-1"></i>' + esc(hasil.body.message)
                    + ' (total selisih: ' + esc(d.total_selisih) + ' unit).');
                await Promise.all([muatVarian(), muatRiwayat()]);
            } else if (hasil.status === 422 && hasil.body.errors) {
                const pesan = Object.values(hasil.body.errors).flat().map(m => esc(m)).join('<br>');
                tampilkanAlert('danger', pesan || 'Data belum valid.');
            } else {
                tampilkanAlert('danger', esc(hasil.body?.message || 'Gagal menyimpan hasil opname.'));
            }
        } catch (err) {
            tampilkanAlert('danger', 'Gagal terhubung ke server. Coba lagi.');
        } finally {
            btnSimpan.disabled = false;
        }
    });

    // Guard: halaman Owner, token harus ada.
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
