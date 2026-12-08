<?php
// Halaman Input Manual Barcode / Kode Produk - Toko Sepatu An-Nur
$pesan_error = "";
$pesan_sukses = "";

if (isset($_POST['submit_manual'])) {
    $kode_sku = trim($_POST['kode_sku']);
    if (!empty($kode_sku)) {
        // Simulasi pengalihan ke proses transaksi/produk berdasarkan SKU yang dimasukkan manual
        // Contoh: header("Location: proses_transaksi.php?sku=" . urlencode($kode_sku));
        // exit();
        $pesan_sukses = "Kode SKU/Barcode <strong>" . htmlspecialchars($kode_sku) . "</strong> berhasil diproses!";
    } else {
        $pesan_error = "Kode SKU atau Barcode tidak boleh kosong!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Manual Barcode - Toko Sepatu AN-NUR</title>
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
                <a href="javascript:history.back()" class="wf-btn-light p-0 d-flex align-items-center justify-content-center text-decoration-none shadow-sm" style="width: 40px; height: 40px; border-radius: 50%;">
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
            <span class="badge px-3 py-2 border shadow-sm" style="background-color: var(--gold-soft-bg); border-color: var(--gold-border) !important; color: var(--gold-hover); font-size: 12px;">
                Manual Mode
            </span>
        </header>

        <!-- MAIN CONTENT -->
        <main class="content-wrapper flex-grow-1 d-flex flex-column justify-content-center align-items-center px-4 py-5" style="max-width: 480px; margin: 0 auto; width: 100%;">
            
            <!-- Card Putih Transparan (Glassmorphism) untuk Form Input -->
            <div class="wf-box-solid p-4 p-sm-5 w-100 bg-white shadow-sm rounded-4">
                <div class="text-center mb-4">
                    <div class="mb-3">
                        <i class="bi bi-keyboard-fill display-4" style="color: var(--gold-primary);"></i>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark" style="font-size: 22px;">Input Kode Produk</h3>
                    <p class="text-muted small">Masukkan nomor SKU, Barcode, atau nama produk secara manual pada kolom di bawah ini.</p>
                </div>

                <?php if (!empty($pesan_error)): ?>
                    <div class="alert alert-danger w-100 py-2 small text-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> <?php echo $pesan_error; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($pesan_sukses)): ?>
                    <div class="alert alert-success w-100 py-2 small text-center" role="alert">
                        <i class="bi bi-check-circle-fill me-1"></i> <?php echo $pesan_sukses; ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST" class="w-100">
                    <div class="mb-3">
                        <label for="kode_sku" class="form-label small fw-bold text-uppercase text-dark" style="font-size: 11px;">KODE SKU / BARCODE</label>
                        <div class="input-group wf-box-solid bg-light p-1">
                            <span class="input-group-text bg-transparent border-0 text-dark ps-3">
                                <i class="bi bi-upc-scan"></i>
                            </span>
                            <input type="text" class="form-control bg-transparent border-0 text-dark py-2 shadow-none" id="kode_sku" name="kode_sku" placeholder="Contoh: SPH-001" autofocus required style="font-size: 14px;">
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" name="submit_manual" class="btn wf-btn-dark py-3 fw-bold text-uppercase shadow-sm text-white" style="font-size: 13px; letter-spacing: 0.5px;">
                            <i class="bi bi-search me-1"></i> Cari & Proses Produk
                        </button>
                        <a href="javascript:history.back()" class="btn wf-btn-light py-2 text-dark text-decoration-none fw-bold shadow-sm" style="font-size: 13px; border-radius: 10px;">
                            Kembali ke Scanner Kamera
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>