<?php
// Halaman Notifikasi Owner - Toko Sepatu An-Nur
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - Toko Sepatu AN-NUR</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom Gold & White Luxury CSS -->
    <link rel="stylesheet" href="../style.css?v=<?php echo time(); ?>">
</head>
<body class="min-vh-100 m-0">
    <!-- Pembungkus utama dibuat transparan penuh agar background body terlihat -->
    <div class="w-100 min-vh-100 d-flex flex-column bg-transparent">
        
        <!-- HEADER -->
        <header class="app-header d-flex justify-content-between align-items-center px-4 py-2 border-bottom sticky-top" style="background-color: rgba(255, 255, 255, 0.92); backdrop-filter: blur(10px);">
            <div class="d-flex align-items-center gap-3">
                <a href="dasboard.php" class="wf-btn-light p-0 d-flex align-items-center justify-content-center text-decoration-none shadow-sm" style="width: 42px; height: 42px;">
                    <i class="bi bi-arrow-left fs-4 text-dark"></i>
                </a>
                <div class="d-flex align-items-center gap-2">
                    <div class="d-flex align-items-center justify-content-center overflow-hidden" style="width: 44px; height: 44px;">
                        <img src="../aset/logo.png" alt="Logo AN-NUR" class="w-100 h-100 object-fit-contain">
                    </div>
                    <div class="lh-xs">
                        <span class="text-uppercase fw-semibold text-muted d-block" style="font-size: 10px; letter-spacing: 1px;">Toko Sepatu</span>
                        <strong class="fw-bold text-dark" style="font-size: 20px; letter-spacing: -0.5px;">AN-NUR</strong>
                    </div>
                </div>
            </div>
        </header>

        <!-- MAIN CONTENT -->
        <main class="content-wrapper flex-grow-1 p-3 p-md-4 container-fluid" style="max-width: 1400px;">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-4 gap-2">
                <div>
                    <h3 class="fw-bold mb-1" style="font-size: 26px; color: var(--text-dark);">Notifikasi</h3>
                    <p class="text-muted mb-0 small">Pemberitahuan aktivitas dan sistem toko</p>
                </div>
                <button class="btn btn-sm wf-btn-light px-3 py-2 fw-bold shadow-sm text-dark" style="font-size: 12px; border-radius: 10px;">
                    <i class="bi bi-check2-all me-1 text-warning"></i> Tandai Semua Dibaca
                </button>
            </div>

            <!-- Daftar Notifikasi -->
            <div class="d-flex flex-column gap-3 mb-4">
                
                <!-- Notifikasi 1 -->
                <div class="wf-box-solid p-4 bg-white position-relative border-start border-4 rounded-4 shadow-sm" style="border-left-color: var(--gold-primary) !important;">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <strong style="font-size: 15px;" class="text-dark fw-bold"><i class="bi bi-cash-stack me-2 text-success"></i> Rekap Omset Harian</strong>
                        <small class="text-muted" style="font-size: 12px;">Hari ini, 20:00</small>
                    </div>
                    <p class="mb-0 text-muted mt-2" style="font-size: 13px;">Total omset Cabang Kediri (Pusat) hari ini mencapai Rp 4.250.000. Target tercapai dengan baik.</p>
                </div>

                <!-- Notifikasi 2 -->
                <div class="wf-box-solid p-4 bg-white position-relative border-start border-4 rounded-4 shadow-sm" style="border-left-color: #ffc107 !important;">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <strong style="font-size: 15px;" class="text-dark fw-bold"><i class="bi bi-box-seam me-2 text-warning"></i> Peringatan Stok Menipis</strong>
                        <small class="text-muted" style="font-size: 12px;">Kemarin, 14:32</small>
                    </div>
                    <p class="mb-0 text-muted mt-2" style="font-size: 13px;">Stok produk <strong>Sepatu Sneakers Casual (SPH-001)</strong> sisa 3 pasang di gudang.</p>
                </div>

                <!-- Notifikasi 3 -->
                <div class="wf-box-solid p-4 bg-white position-relative border-start border-4 rounded-4 shadow-sm" style="border-left-color: var(--text-dark) !important;">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <strong style="font-size: 15px;" class="text-dark fw-bold"><i class="bi bi-shield-check me-2 text-primary"></i> Tutup Kasir Berhasil</strong>
                        <small class="text-muted" style="font-size: 12px;">2 hari lalu</small>
                    </div>
                    <p class="mb-0 text-muted mt-2" style="font-size: 13px;">Shift kasir sore telah ditutup dan direkonsiliasi oleh admin kasir.</p>
                </div>

            </div>

            <div class="d-grid mb-5">
                <a href="dasboard.php" class="btn wf-btn-dark py-3 text-decoration-none text-center fw-bold shadow-sm rounded-4" style="font-size: 14px;">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                </a>
            </div>
        </main>
    </div>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>