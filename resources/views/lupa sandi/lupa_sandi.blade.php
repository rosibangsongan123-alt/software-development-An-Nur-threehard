<?php
// Halaman Lupa Kata Sandi - Toko Sepatu An-Nur
$isSubmitted = false;
$submittedEmail = '';
$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedEmail = trim($_POST['email'] ?? '');
    if (filter_var($submittedEmail, FILTER_VALIDATE_EMAIL)) {
        // Simulasi UI sukses pengiriman tautan/kode reset
        $isSubmitted = true;
    } else {
        $errorMsg = 'Format alamat email tidak valid. Harap periksa kembali.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi - Toko Sepatu AN-NUR</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body class="min-vh-100 d-flex align-items-center justify-content-center m-0">

    <main class="d-flex align-items-center justify-content-center py-5 w-100">
        <div class="p-4 p-sm-5 w-100" style="max-width: 480px;">
            
            <!-- Logo & Title -->
            <div class="d-flex flex-column align-items-center text-center mb-4">
                <div class="rounded-circle d-flex align-items-center justify-content-center mb-3 overflow-hidden shadow-sm bg-white" style="width: 110px; height: 110px; border: 2px solid var(--gold-border);">
                    <img src="aset/logo.png" alt="Logo Toko Sepatu AN-NUR" class="img-fluid w-100 h-100 object-fit-cover">
                </div>
                <span class="fs-4 fw-bold text-dark mb-1">Lupa Kata Sandi?</span>
                <p class="text-muted mb-0" style="font-size: 13px; max-width: 380px;">
                    Masukkan alamat email yang terdaftar pada akun Anda. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi.
                </p>
            </div>

            <!-- UI Notifikasi Error Validasi -->
            <?php if (!empty($errorMsg)): ?>
            <div class="alert alert-wf-danger d-flex align-items-center gap-2 mb-4 p-3 rounded-4 shadow-sm" role="alert">
                <i class="bi bi-exclamation-circle-fill fs-5 text-danger"></i>
                <div style="font-size: 13px;"><?php echo htmlspecialchars($errorMsg); ?></div>
            </div>
            <?php endif; ?>

            <!-- UI Notifikasi Sukses Tautan Terkirim (#65) -->
            <?php if ($isSubmitted): ?>
            <div class="wf-box-solid p-4 text-center mb-4 bg-white">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; background-color: var(--gold-soft-bg); border: 1px solid var(--gold-border);">
                    <i class="bi bi-envelope-check-fill fs-2" style="color: var(--gold-primary);"></i>
                </div>
                <h6 class="fw-bold text-dark mb-2">Tautan Reset Terkirim!</h6>
                <p class="text-muted mb-3" style="font-size: 13px;">
                    Kami telah mengirimkan instruksi dan tautan pengaturan ulang kata sandi ke <strong class="text-dark"><?php echo htmlspecialchars($submittedEmail); ?></strong>. Silakan periksa kotak masuk atau folder spam Anda.
                </p>
                
                <!-- Tombol Simulasi Preview Slicing ke Halaman Reset Kata Sandi -->
                <a href="reset_sandi.php?email=<?php echo urlencode($submittedEmail); ?>" class="btn wf-btn-dark w-100 py-2 text-uppercase fw-bold mb-2" style="font-size: 11px; letter-spacing: 0.8px;">
                    Buka Halaman Reset Sandi (Preview UI)
                </a>
                <a href="lupa_sandi.php" class="btn wf-btn-light w-100 py-2 text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.8px;">
                    Kirim Ulang Email
                </a>
            </div>

            <?php else: ?>
            <!-- Form Input Email Terdaftar (#63) -->
            <form action="lupa_sandi.php" method="POST" novalidate id="forgotForm">
                <div class="mb-4">
                    <label for="email" class="form-label fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Email Terdaftar</label>
                    <div class="wf-box-solid d-flex align-items-center px-3 py-1 bg-white">
                        <span class="text-muted me-2">
                            <i class="bi bi-envelope fs-5"></i>
                        </span>
                        <input type="email" id="email" name="email" class="form-control wf-input-custom py-2 border-0 shadow-none bg-transparent" placeholder="contoh@email.com" required style="font-size: 13px;">
                    </div>
                    <div class="invalid-feedback d-block mt-1" id="emailClientError" style="font-size: 12px; display: none !important;">
                        Harap masukkan alamat email yang valid.
                    </div>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="btn wf-btn-dark w-100 py-3 text-uppercase fw-bold tracking-wider text-center d-block shadow-sm mb-4" style="font-size: 12px; letter-spacing: 1px;">
                    Kirim Tautan Reset
                </button>
            </form>
            <?php endif; ?>

            <!-- Alur Navigasi Kembali ke Login (#66) -->
            <div class="text-center">
                <a href="login.php" class="text-dark fw-bold text-decoration-none d-inline-flex align-items-center gap-2 link-gold-hover" style="font-size: 13px;">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali ke Halaman Login</span>
                </a>
            </div>

        </div>
    </main>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const forgotForm = document.getElementById('forgotForm');
        if (forgotForm) {
            forgotForm.addEventListener('submit', function(e) {
                const emailInput = document.getElementById('email');
                const errorText = document.getElementById('emailClientError');
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                if (!emailRegex.test(emailInput.value.trim())) {
                    e.preventDefault();
                    errorText.style.setProperty('display', 'block', 'important');
                    emailInput.closest('.wf-box-solid').classList.add('border-danger');
                }
            });
        }
    </script>
</body>
</html>