<?php
// Halaman Pindai Barcode - Toko Sepatu An-Nur
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pindai Barcode Langsung - Toko Sepatu AN-NUR</title>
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
        <header class="d-flex justify-content-between align-items-center px-4 py-2 border-bottom sticky-top" style="background-color: rgba(255, 255, 255, 0.92); backdrop-filter: blur(10px); border-color: var(--gold-border) !important;">
            <div class="d-flex align-items-center gap-3">
                <a href="dashboardK.php" class="wf-btn-light p-0 d-flex align-items-center justify-content-center text-decoration-none shadow-sm" style="width: 40px; height: 40px;">
                    <i class="bi bi-arrow-left fs-4 text-dark"></i>
                </a>
                <div class="d-flex align-items-center gap-2">
                    <div class="d-flex align-items-center justify-content-center overflow-hidden" style="width: 42px; height: 42px;">
                        <img src="../aset/logo.png" alt="Logo AN-NUR" class="w-100 h-100 object-fit-contain">
                    </div>
                    <div class="lh-xs">
                        <span class="text-uppercase fw-semibold text-muted d-block" style="font-size: 10px; letter-spacing: 1px;">Toko Sepatu</span>
                        <strong class="fw-bold text-dark" style="font-size: 18px; letter-spacing: -0.5px;">AN-NUR</strong>
                    </div>
                </div>
            </div>
            <div class="text-muted fw-bold" style="font-size: 12px;">
                Scanner Mode
            </div>
        </header>

        <!-- KONTEN UTAMA KAMERA PEMINDAI -->
        <main class="flex-grow-1 bg-black d-flex flex-column align-items-center justify-content-between text-white p-4 position-relative">
            <div class="position-absolute top-0 start-0 w-100 h-100 bg-secondary opacity-25" style="z-index: 1;"></div>

            <div class="text-center position-relative" style="z-index: 2; margin-top: 20px;">
                <span class="badge bg-light text-dark fw-bold px-3 py-2 mb-2 shadow-sm" style="font-size: 12px;">
                    <i class="bi bi-camera-fill text-danger me-1"></i> Kamera Utama Aktif
                </span>
                <p class="text-white fw-bold mb-0" style="font-size: 15px;">Arahkan kamera ke Barcode / QR Produk</p>
                <small class="text-white-50" style="font-size: 12px;">Posisikan kode di dalam area kotak pemindai</small>
            </div>

            <div class="position-relative d-flex align-items-center justify-content-center my-auto" style="z-index: 2;">
                <div class="scanner-viewfinder">
                    <div class="scanner-laser"></div>
                    <div class="text-center opacity-50">
                        <i class="bi bi-upc-scan display-1 text-white"></i>
                    </div>
                </div>
            </div>

            <!-- BAGIAN TOMBOL BAWAH -->
            <div class="w-100 text-center position-relative pb-3" style="max-width: 400px; z-index: 2;">
                
                <!-- Tombol Input Manual -->
                <div class="mb-2">
                    <a href="input_manual.php" class="btn btn-outline-light w-100 py-2.5 fw-bold text-white text-decoration-none rounded-pill shadow-sm" style="border-color: #fff; font-size: 14px;">
                        <i class="bi bi-keyboard-fill me-2"></i> Input Manual
                    </a>
                </div>

                <!-- Tombol Dipindai -->
                <div class="mb-3">
                    <a href="kasir.php" class="btn btn-light w-100 py-3 fw-bold text-dark shadow-sm rounded-pill">
                        <i class="bi bi-check-circle-fill text-success me-2"></i> Dipindai
                    </a>
                </div>
                
                <div class="d-flex justify-content-center gap-3">
                    <a href="dashboardK.php" class="text-white text-decoration-none fw-bold small">
                        <i class="bi bi-x-circle me-1"></i> Batalkan & Kembali
                    </a>
                </div>
            </div>
        </main>
    </div>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>