<?php
// Halaman Profil Kasir - Toko Sepatu An-Nur
$data = (object) [
    'name' => 'Kasir Pusat',
    'email' => 'kasir@an-nur.com',
    'branch' => (object) ['name' => 'Kediri (Pusat)'],
];
if (isset($_SESSION['annur_user'])) {
    $u = json_decode($_SESSION['annur_user']);
    if (isset($u->name)) $data->name = $u->name;
    if (isset($u->email)) $data->email = $u->email;
    if (isset($u->branch) && $u->branch && isset($u->branch->name)) $data->branch->name = $u->branch->name;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Kasir - Toko Sepatu AN-NUR</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=<?php echo time(); ?>">
</head>
<body class="min-vh-100 m-0" data-login-url="{{ route('login') }}">
    <div class="w-100 min-vh-100 d-flex flex-column bg-transparent">
        <!-- HEADER -->
        <header class="app-header d-flex justify-content-between align-items-center px-4 py-2 border-bottom sticky-top" style="background-color: rgba(255, 255, 255, 0.92); backdrop-filter: blur(10px);">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('kasir.dashboard') }}" class="wf-btn-light p-0 d-flex align-items-center justify-content-center text-decoration-none shadow-none" style="width: 40px; height: 40px;">
                    <i class="bi bi-arrow-left fs-4"></i>
                </a>
                <div class="d-flex align-items-center gap-2">
                    <div class="d-flex align-items-center justify-content-center overflow-hidden" style="width: 38px; height: 38px;">
                        <img src="{{ asset('aset/logo.png') }}" alt="Logo AN-NUR" class="w-100 h-100 object-fit-contain">
                    </div>
                    <div class="lh-xs">
                        <span class="text-uppercase fw-bold" style="font-size: 9px; letter-spacing: 0.5px;">Toko Sepatu</span>
                        <strong class="fw-bold" style="font-size: 15px;">AN-NUR</strong>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <div class="vr mx-1 my-auto" style="height: 24px;"></div>
                <!-- Profil Kasir: klik -> dropdown profil + logout -->
                <div class="dropdown">
                    <button type="button" id="profilKasirBtn" data-bs-toggle="dropdown" aria-expanded="false" class="btn p-0 border-0 bg-transparent d-flex align-items-center gap-2" title="Profil">
                        <span class="text-end lh-sm d-none d-sm-block">
                            <strong class="d-block fw-bold text-dark" id="kasirNamaHeader" style="font-size: 13px;"><?php echo $data->name; ?></strong>
                            <small class="text-muted" id="kasirCabangHeader" style="font-size: 11px;"><?php echo $data->branch->name; ?></small>
                        </span>
                        <span class="wf-btn-dark p-0 d-flex align-items-center justify-content-center shadow-sm" style="width: 42px; height: 42px;">
                            <i class="bi bi-person-circle fs-5"></i>
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="profilKasirBtn">
                        <li class="px-3 py-2">
                            <strong class="d-block text-dark" id="kasirNamaMenu" style="font-size: 13px;"><?php echo $data->name; ?></strong>
                            <small class="text-muted d-block" id="kasirEmailMenu" style="font-size: 11px;"><?php echo $data->email; ?></small>
                            <small class="text-muted d-block" id="kasirCabMenu" style="font-size: 11px;"><?php echo $data->branch->name; ?></small>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a href="{{ route('kasir.profile') }}" class="dropdown-item"><i class="bi bi-person-circle me-2"></i>Lihat Profil</a></li>
                        <li><button type="button" class="dropdown-item" id="btnLogoutKasir"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button></li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- MAIN CONTENT -->
        <main class="content-wrapper flex-grow-1 p-3 p-md-4 container-fluid" style="max-width: 1400px;">
            <div class="mb-4">
                <h3 class="fw-bold mb-1" style="font-size: 26px; color: var(--text-dark);">Profil Kasir</h3>
                <p class="text-muted mb-0 small">Data akun dan pengaturan kasir</p>
            </div>

            <!-- Avatar / Foto Profil Section -->
            <div class="wf-box-solid p-4 mb-4 bg-white text-center shadow-sm">
                <div class="wf-box rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3 bg-light" style="width: 110px; height: 110px; border: 3px solid var(--gold-border);">
                    <i class="bi bi-person-circle display-1" style="color: var(--gold-primary);"></i>
                </div>
                <h3 class="fw-bold mb-1 text-dark" id="profilNama"><?php echo $data->name; ?></h3>
                <span class="badge px-3 py-2 rounded-pill border" style="background-color: var(--gold-soft-bg); border-color: var(--gold-border) !important; color: var(--gold-hover); font-size: 13px;">Petugas Kasir</span>
            </div>

            <!-- Informasi Akun -->
            <div class="wf-box-solid p-4 mb-4 bg-white shadow-sm">
                <h5 class="fw-bold mb-4 border-bottom pb-3 text-dark" style="border-color: var(--gold-border) !important;">
                    <i class="bi bi-card-heading me-2" style="color: var(--gold-primary);"></i>Informasi Akun
                </h5>
                <div class="row g-4">
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold small text-muted d-block mb-1">Nama Lengkap</label>
                        <input type="text" class="form-control wf-input shadow-none" id="inputNama" value="<?php echo $data->name; ?>" readonly style="font-size: 14px; background: #f8f9fa;">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold small text-muted d-block mb-1">Email</label>
                        <input type="email" class="form-control wf-input shadow-none" id="inputEmail" value="<?php echo $data->email; ?>" readonly style="font-size: 14px; background: #f8f9fa;">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold small text-muted d-block mb-1">Role</label>
                        <input type="text" class="form-control wf-input shadow-none" value="kasir" readonly style="font-size: 14px; background: #f8f9fa;">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold small text-muted d-block mb-1">Cabang Aktif</label>
                        <input type="text" class="form-control wf-input shadow-none" id="inputCabang" value="<?php echo $data->branch->name; ?>" readonly style="font-size: 14px; background: #f8f9fa;">
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="{{ route('kasir.dashboard') }}" class="btn wf-btn-light py-2 px-4 text-decoration-none fw-bold text-dark">
                    Kembali ke Dashboard
                </a>
                <button type="button" class="btn btn-danger py-2 px-4 fw-bold" onclick="document.getElementById('btnLogoutKasir').click()">
                    Keluar
                </button>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Muat data nyata dari /api/me
        (function () {
            var token = localStorage.getItem('annur_token');
            var loginUrl = document.body.dataset.loginUrl || '/login';
            if (!token) { window.location.href = loginUrl; return; }

            fetch('/api/me', {
                headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
            }).then(function (res) {
                if (res.status === 401) {
                    localStorage.removeItem('annur_token');
                    localStorage.removeItem('annur_user');
                    window.location.href = loginUrl;
                    return null;
                }
                return res.json();
            }).then(function (hasil) {
                if (!hasil || !hasil.success || !hasil.data) return;
                var u = hasil.data.user;
                ['kasirNamaHeader','kasirNamaMenu','profilNama','inputNama'].forEach(function (id) {
                    var el = document.getElementById(id);
                    if (el) el.textContent = u.name || 'Kasir Pusat';
                });
                ['kasirEmailMenu','inputEmail'].forEach(function (id) {
                    var el = document.getElementById(id);
                    if (el) el.textContent = u.email || 'kasir@an-nur.com';
                });
                ['kasirCabMenu','inputCabang'].forEach(function (id) {
                    var el = document.getElementById(id);
                    if (el) el.textContent = (u.branch && u.branch.name) ? u.branch.name : 'Kediri (Pusat)';
                });
                if (u.branch && u.branch.name) {
                    document.getElementById('kasirCabMenu').textContent = u.branch.name;
                }
            }).catch(function () {
                // API mati: teks default tetap
            });

            // Tombol Keluar di dropdown
            var btnLogoutKasir = document.getElementById('btnLogoutKasir');
            if (btnLogoutKasir) btnLogoutKasir.addEventListener('click', function () {
                fetch('/api/logout', { method: 'POST', headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' } })
                    .catch(function () {})
                    .finally(function () {
                        localStorage.removeItem('annur_token');
                        localStorage.removeItem('annur_user');
                        window.location.href = loginUrl;
                    });
            });
        })();
    </script>
</body>
</html>
