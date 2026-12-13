<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Total Omset - Toko Sepatu AN-NUR</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=<?php echo time(); ?>">
</head>
<body class="min-vh-100 m-0" data-login-url="{{ route('login') }}">
    <header class="app-header d-flex justify-content-between align-items-center px-4 py-2 border-bottom sticky-top" style="background-color: rgba(255, 255, 255, 0.92); backdrop-filter: blur(10px);">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('owner.dashboard') }}" class="wf-btn-light p-0 d-flex align-items-center justify-content-center text-decoration-none shadow-sm" style="width: 42px; height: 42px;">
                <i class="bi bi-arrow-left fs-5"></i>
            </a>
            <div class="d-flex align-items-center gap-2">
                <div class="d-flex align-items-center justify-content-center overflow-hidden" style="width: 44px; height: 44px;">
                    <img src="{{ asset('aset/logo.png') }}" alt="Logo AN-NUR" class="w-100 h-100 object-fit-contain">
                </div>
                <div class="lh-xs">
                    <span class="text-uppercase fw-semibold text-muted d-block" style="font-size: 10px; letter-spacing: 1px;">Toko Sepatu</span>
                    <strong class="fw-bold text-dark" style="font-size: 20px; letter-spacing: -0.5px;">AN-NUR</strong>
                </div>
            </div>
        </div>
    </header>

    <main class="content-wrapper flex-grow-1 p-3 p-md-4 container-fluid" style="max-width: 1400px;">
        <div class="mb-4">
            <h3 class="fw-bold mb-1" style="font-size: 26px;">Total Omset</h3>
            <p class="text-muted mb-0 small"><i class="bi bi-calendar3 me-1"></i> Hari ini: <strong id="tglOmset">-</strong></p>
        </div>

        <!-- Kartu Total Omset -->
        <div class="row g-3 mb-4">
            <div class="col-12">
<<<<<<< HEAD
                <a href="{{ route('owner.total_omset') }}" class="wf-box-solid p-4 d-block text-decoration-none text-dark shadow-sm bg-white rounded-4">
=======
                <div class="wf-box-solid p-4 shadow-sm bg-white rounded-4">
>>>>>>> cadaba1010525817e7deb653b328df011ebd81aa
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted fw-bold d-block mb-1" style="font-size: 13px;">Total Omset Hari Ini</small>
                            <h2 class="fw-bold mb-0 text-dark" style="font-size: 34px;" id="totalOmset">Rp 0</h2>
                            <small class="text-muted d-block mt-2" style="font-size: 13px;">
                                <span id="jmlTransaksi">0</span> transaksi
                            </small>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background-color: var(--gold-soft-bg); border: 1px solid var(--gold-border);">
                            <i class="bi bi-cash-stack text-warning fs-4"></i>
                        </div>
                    </div>
<<<<<<< HEAD
                </a>
            </div>
        </div>

        <!-- Kartu Total Omset Semua Masa -->
        <div class="row g-3 mb-4">
            <div class="col-12">
                <a href="{{ route('owner.total_omset') }}" class="wf-box-solid p-4 d-block text-decoration-none text-dark shadow-sm bg-white rounded-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted fw-bold d-block mb-1" style="font-size: 13px;">Total Omset Semua Masa</small>
                            <h2 class="fw-bold mb-0 text-dark" style="font-size: 34px;" id="totalOmsetSemua">-</h2>
                            <small class="text-muted d-block mt-2" style="font-size: 13px;">
                                <span id="jmlTransaksiSemua">0</span> transaksi
                            </small>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background-color: var(--gold-soft-bg); border: 1px solid var(--gold-border);">
                            <i class="bi bi-arrow-right text-warning fs-4"></i>
                        </div>
                    </div>
                </a>
=======
                </div>
>>>>>>> cadaba1010525817e7deb653b328df011ebd81aa
            </div>
        </div>

        <!-- Per Cabang -->
        <div id="perCabangWrap" class="mb-4" style="display:none;">
<<<<<<< HEAD
            <h5 class="fw-bold mb-1" style="font-size: 16px;">Omset per Cabang</h5>
            <small class="text-muted" style="font-size: 12px;">(<span id="perCabangTgl">-</span>)</small>
            <div class="row g-3 mt-2" id="perCabangList"></div>
=======
            <h5 class="fw-bold mb-3" style="font-size: 16px;">Omset per Cabang</h5>
            <div class="row g-3" id="perCabangList"></div>
>>>>>>> cadaba1010525817e7deb653b328df011ebd81aa
        </div>

        <!-- Detail Transaksi Cabang -->
        <div id="detailCabangWrap" class="mb-4" style="display:none;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0" style="font-size: 16px;">Transaksi <span id="detailCabangNama"></span></h5>
                <button type="button" class="btn btn-sm wf-btn-light" id="btnTutupDetail">
                    <i class="bi bi-x-lg me-1"></i> Tutup
                </button>
            </div>
            <div class="wf-box-solid bg-white rounded-4 shadow-sm p-3">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="font-size: 13px;">ID</th>
                                <th style="font-size: 13px;">Kasir</th>
                                <th style="font-size: 13px;">Bayar</th>
                                <th style="font-size: 13px;">Item</th>
<<<<<<< HEAD
                                <th style="font-size: 13px;">Tanggal & Jam</th>
=======
>>>>>>> cadaba1010525817e7deb653b328df011ebd81aa
                                <th style="font-size: 13px;" class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody id="detailTransaksiBody" style="font-size: 13px;">
                            <tr><td colspan="5" class="text-center text-muted py-3">Memuat...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Kembali ke menu -->
        <div class="row g-3">
            <div class="col-6 col-md-4 col-lg">
                <a href="{{ route('owner.dashboard') }}" class="wf-box-solid p-3 p-lg-4 rounded-4 d-flex flex-column justify-content-center align-items-center text-center shadow-sm h-100 text-decoration-none text-dark bg-white" style="min-height: 130px;">
                    <i class="bi bi-grid-1x2-fill fs-1 mb-2" style="color: var(--gold-primary);"></i>
                    <span class="fw-bold" style="font-size: 14px;">Kembali Dashboard</span>
                </a>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const token = localStorage.getItem('annur_token');
            const LOGIN_URL = document.body.dataset.loginUrl;
            if (!token) { window.location.href = LOGIN_URL; return; }

            const rp = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 });
            const headers = { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' };

            function esc(s) {
                return String(s ?? '').replace(/[&<>"']/g, function (c) {
                    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
                });
            }

            function fetchJson(url) {
                return fetch(url, { headers: headers }).then(function (res) {
                    if (res.status === 401) {
                        localStorage.removeItem('annur_token');
                        localStorage.removeItem('annur_user');
                        window.location.href = LOGIN_URL;
                        return null;
                    }
                    return res.json();
                });
            }

            // Load total + per cabang
            fetchJson('/api/omset').then(function (hasil) {
                if (!hasil || !hasil.data) return;
                document.getElementById('tglOmset').textContent = hasil.data.tanggal;
<<<<<<< HEAD
                document.getElementById('perCabangTgl').textContent = hasil.data.tanggal;
                document.getElementById('totalOmset').textContent = rp.format(hasil.data.total_omset);
                document.getElementById('jmlTransaksi').textContent = hasil.data.jumlah_transaksi;

                // Total Omset Semua Masa + per cabang all-time dari /api/omset/sempurna
                fetchJson('/api/omset/sempurna').then(function (res2) {
                    if (!res2 || !res2.data) return;
                    document.getElementById('totalOmsetSemua').textContent = rp.format(res2.data.total_omset);
                    document.getElementById('jmlTransaksiSemua').textContent = res2.data.jumlah_transaksi;

                    const perCabangAll = res2.data.per_cabang_all || [];
                    // Also fetch today's omset per branch for the small badge
                    let todayData = {};
                    fetchJson('/api/omset?per_cabang=1').then(function (todayRes) {
                        if (todayRes && todayRes.data && todayRes.data.per_cabang) {
                            todayRes.data.per_cabang.forEach(function (pc) {
                                todayData[pc.id] = pc.total_omset;
                            });
                        }
                        renderBranchCards(perCabangAll, todayData);
                    }).catch(function () {
                        renderBranchCards(perCabangAll, {});
                    });

                    function renderBranchCards(allBranches, todayMap) {
                        document.getElementById('perCabangWrap').style.display = '';
                        const list = document.getElementById('perCabangList');
                        list.innerHTML = allBranches.map(function (c) {
                            const todayOmset = todayMap[c.id] || 0;
                            const totalOmset = c.total_omset;
                            // Color: red when 0, green when high relative to total
                            const pct = totalOmset > 0 ? Math.min(todayOmset / totalOmset, 1) : 0;
                            const r = Math.round(220 * (1 - pct));
                            const g = Math.round(60 * pct);
                            const badgeColor = 'rgb(' + r + ',' + g + ',60)';
                            const badgeText = rp.format(todayOmset);

                            return '<div class="col-md-6 col-lg-4">'
                                + '<button type="button" class="wf-box-solid p-3 d-block w-100 text-start text-decoration-none text-dark rounded-4 shadow-sm bg-white btn-cabang" data-branch-id="' + c.id + '" data-branch-nama="' + esc(c.nama) + '">'
                                + '<div class="d-flex justify-content-between align-items-center gap-3">'
                                + '<div>'
                                + '<small class="text-muted fw-bold d-block mb-1" style="font-size: 11px;">' + esc(c.nama) + '</small>'
                                + '<h4 class="fw-bold mb-0" style="font-size: 24px;">Rp ' + totalOmset.toLocaleString("id-ID") + '</h4>'
                                + '<small class="text-muted">(' + c.jumlah_transaksi + ' transaksi)</small></div>'
                                + '<div class="d-flex flex-column align-items-end gap-1 justify-content-center" style="flex-shrink:0;">'
                                + '<span class="badge rounded-pill" style="font-size: 10px; padding: 3px 8px; background-color: ' + badgeColor + '; color: #fff; white-space:nowrap; font-weight:600;">HARI INI</span>'
                                + '<div class="d-flex align-items-center gap-2"><small class="text-muted" style="font-size:11px; white-space:nowrap;">Rp ' + todayOmset.toLocaleString("id-ID") + '</small><i class="bi bi-chevron-right fs-5" style="color: var(--gold-primary);"></i></div>'
                                + '</div></div></button></div>';
                        }).join('');

                        // Klik kartu cabang -> tampilkan semua transaksi
                        list.querySelectorAll('.btn-cabang').forEach(function (btn) {
                            btn.addEventListener('click', function () {
                                const branchId = btn.getAttribute('data-branch-id');
                                const branchNama = btn.getAttribute('data-branch-nama');
                                document.getElementById('detailCabangNama').textContent = branchNama;
                                document.getElementById('detailCabangWrap').style.display = '';
                                const tbody = document.getElementById('detailTransaksiBody');
                                tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-3">Memuat...</td></tr>';
                                document.getElementById('detailCabangWrap').scrollIntoView({ behavior: 'smooth' });

                                fetchJson('/api/omset/branch/' + branchId + '/all').then(function (res) {
                                    if (!res || !res.data) { tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-3">Gagal memuat.</td></tr>'; return; }
                                    const trxs = res.data.transaksi || [];
                                    if (trxs.length === 0) {
                                        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-3">Belum ada transaksi.</td></tr>';
                                        return;
                                    }
                                    tbody.innerHTML = trxs.map(function (t) {
                                        return '<tr>'
                                            + '<td>#' + t.id + '</td>'
                                            + '<td>' + esc(t.kasir || '-') + '</td>'
                                            + '<td>' + esc(t.label_bayar || '-') + '</td>'
                                            + '<td>' + esc(t.item || '-') + '</td>'
                                            + '<td style="white-space:nowrap;">' + t.tanggal + ', ' + t.jam + '</td>'
                                            + '<td class="text-end">' + rp.format(t.total) + '</td>'
                                            + '</tr>';
                                    }).join('');
                                }).catch(function () {
                                    tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-3">Gagal memuat.</td></tr>';
                                });
                            });
                        });
                    }
                    }).catch(function () {});
=======
                document.getElementById('totalOmset').textContent = rp.format(hasil.data.total_omset);
                document.getElementById('jmlTransaksi').textContent = hasil.data.jumlah_transaksi;

                const perCabang = hasil.data.per_cabang || [];
                if (perCabang.length > 0) {
                    document.getElementById('perCabangWrap').style.display = '';
                    const list = document.getElementById('perCabangList');
                    list.innerHTML = perCabang.map(function (c) {
                        return '<div class="col-md-6 col-lg-4">'
                            + '<button type="button" class="wf-box-solid p-3 d-block w-100 text-start text-decoration-none text-dark rounded-4 shadow-sm bg-white btn-cabang" data-branch-id="' + c.id + '" data-branch-nama="' + esc(c.nama) + '">'
                            + '<div class="d-flex justify-content-between align-items-center">'
                            + '<div><small class="text-muted fw-bold d-block mb-1" style="font-size: 12px;">' + esc(c.nama) + '</small>'
                            + '<h4 class="fw-bold mb-0">' + rp.format(c.total_omset) + '</h4>'
                            + '<small class="text-muted">' + c.jumlah_transaksi + ' transaksi</small></div>'
                            + '<i class="bi bi-chevron-right fs-5" style="color: var(--gold-primary);"></i>'
                            + '</div></button></div>';
                    }).join('');

                    // Klik kartu cabang -> tampilkan semua transaksi cabang itu
                    list.querySelectorAll('.btn-cabang').forEach(function (btn) {
                        btn.addEventListener('click', function () {
                            const branchId = btn.getAttribute('data-branch-id');
                            const branchNama = btn.getAttribute('data-branch-nama');
                            document.getElementById('detailCabangNama').textContent = branchNama;
                            document.getElementById('detailCabangWrap').style.display = '';
                            const tbody = document.getElementById('detailTransaksiBody');
                            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">Memuat...</td></tr>';
                            document.getElementById('detailCabangWrap').scrollIntoView({ behavior: 'smooth' });

                            fetchJson('/api/omset/branch/' + branchId).then(function (res) {
                                if (!res || !res.data) { tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">Gagal memuat.</td></tr>'; return; }
                                const trxs = res.data.transaksi || [];
                                if (trxs.length === 0) {
                                    tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">Belum ada transaksi hari ini.</td></tr>';
                                    return;
                                }
                                tbody.innerHTML = trxs.map(function (t) {
                                    // Tampilkan nama produk + jumlah + harga satuan supaya
                                    // tidak ada baris "Item: -" walau items kosong.
                                    var list = t.items || [];
                                    var items = list.length
                                        ? list.map(function (i) {
                                            return esc(i.nama || i.sku || 'Produk') + ' x' + (i.jumlah || 0)
                                                + (i.harga ? ' @ ' + rp.format(i.harga) : '');
                                        }).join('<br>')
                                        : '-';
                                    return '<tr>'
                                        + '<td>#' + t.id + '</td>'
                                        + '<td>' + esc(t.kasir || '-') + '</td>'
                                        + '<td>' + esc(t.label_bayar || '-') + '</td>'
                                        + '<td>' + items + '</td>'
                                        + '<td class="text-end">' + rp.format(t.total) + '</td>'
                                        + '</tr>';
                                }).join('');
                            }).catch(function () {
                                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">Gagal memuat.</td></tr>';
                            });
                        });
                    });
                }
>>>>>>> cadaba1010525817e7deb653b328df011ebd81aa
            }).catch(function () {});

            document.getElementById('btnTutupDetail').addEventListener('click', function () {
                document.getElementById('detailCabangWrap').style.display = 'none';
            });
        })();
    </script>
</body>
</html>
