<?php
// Halaman Reset Kata Sandi - Toko Sepatu An-Nur
$email = isset($_GET['email']) ? htmlspecialchars($_GET['email']) : '';
$resetSuccess = false;
$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (strlen($newPassword) < 8) {
        $errorMsg = 'Kata sandi baru minimal harus terdiri dari 8 karakter.';
    } elseif ($newPassword !== $confirmPassword) {
        $errorMsg = 'Konfirmasi kata sandi tidak cocok dengan kata sandi baru.';
    } else {
        // Simulasi UI sukses reset kata sandi
        $resetSuccess = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Kata Sandi - Toko Sepatu AN-NUR</title>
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
                <span class="fs-4 fw-bold text-dark mb-1">Buat Kata Sandi Baru</span>
                <p class="text-muted mb-0" style="font-size: 13px; max-width: 380px;">
                    Silakan masukkan kata sandi baru yang kuat dan mudah Anda ingat untuk mengamankan akun Anda.
                </p>
            </div>

            <!-- UI Notifikasi Error Validasi (#65) -->
            <?php if (!empty($errorMsg)): ?>
            <div class="alert alert-wf-danger d-flex align-items-center gap-2 mb-4 p-3 rounded-4 shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
                <div style="font-size: 13px;"><?php echo htmlspecialchars($errorMsg); ?></div>
            </div>
            <?php endif; ?>

            <!-- UI Notifikasi Sukses Reset Kata Sandi (#65) -->
            <?php if ($resetSuccess): ?>
            <div class="wf-box-solid p-4 text-center mb-4 bg-white">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; background-color: #eafaf1; border: 1px solid #a9dfbf;">
                    <i class="bi bi-shield-check fs-2 text-success"></i>
                </div>
                <h6 class="fw-bold text-dark mb-2">Kata Sandi Berhasil Diubah!</h6>
                <p class="text-muted mb-4" style="font-size: 13px;">
                    Kata sandi akun Anda telah berhasil diperbarui. Anda sekarang dapat masuk kembali menggunakan kata sandi yang baru.
                </p>
                <a href="login.php?status=reset_success" class="btn wf-btn-dark w-100 py-3 text-uppercase fw-bold tracking-wider text-center d-block shadow-sm" style="font-size: 12px; letter-spacing: 1px;">
                    Masuk Sekarang
                </a>
            </div>

            <?php else: ?>
            <!-- Form Input Kata Sandi Baru & Konfirmasi (#64) -->
            <form action="reset_sandi.php" method="POST" id="resetForm">
                <input type="hidden" name="email" value="<?php echo $email; ?>">

                <!-- Kata Sandi Baru -->
                <div class="mb-3">
                    <label for="new_password" class="form-label fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Kata Sandi Baru</label>
                    <div class="wf-box-solid d-flex align-items-center px-3 py-1 bg-white">
                        <span class="text-muted me-2">
                            <i class="bi bi-lock fs-5"></i>
                        </span>
                        <input type="password" id="new_password" name="new_password" class="form-control wf-input-custom py-2 border-0 shadow-none bg-transparent" placeholder="Minimal 8 karakter" required minlength="8" style="font-size: 13px;">
                        <button type="button" class="btn border-0 text-muted p-0 ms-2 bg-transparent shadow-none toggle-pass" data-target="new_password">
                            <i class="bi bi-eye-slash fs-5"></i>
                        </button>
                    </div>
                    <!-- Indikator Kekuatan Sandi -->
                    <div class="progress mt-2" style="height: 4px; background-color: #eee;">
                        <div class="progress-bar" id="strengthBar" role="progressbar" style="width: 0%; transition: width 0.3s ease;"></div>
                    </div>
                    <small class="text-muted d-block mt-1" id="strengthText" style="font-size: 11px;">Gunakan minimal 8 karakter kombinasi huruf & angka.</small>
                </div>

                <!-- Konfirmasi Kata Sandi Baru -->
                <div class="mb-4">
                    <label for="confirm_password" class="form-label fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Konfirmasi Kata Sandi Baru</label>
                    <div class="wf-box-solid d-flex align-items-center px-3 py-1 bg-white" id="confirmBox">
                        <span class="text-muted me-2">
                            <i class="bi bi-lock-fill fs-5"></i>
                        </span>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control wf-input-custom py-2 border-0 shadow-none bg-transparent" placeholder="Ulangi kata sandi baru" required style="font-size: 13px;">
                        <button type="button" class="btn border-0 text-muted p-0 ms-2 bg-transparent shadow-none toggle-pass" data-target="confirm_password">
                            <i class="bi bi-eye-slash fs-5"></i>
                        </button>
                    </div>
                    <small class="mt-1 d-none" id="matchFeedback" style="font-size: 12px;"></small>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" id="btnSubmitReset" class="btn wf-btn-dark w-100 py-3 text-uppercase fw-bold tracking-wider text-center d-block shadow-sm mb-4" style="font-size: 12px; letter-spacing: 1px;">
                    Simpan Kata Sandi Baru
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
        // 1. Toggle Visibility untuk kedua input password
        document.querySelectorAll('.toggle-pass').forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const input = document.getElementById(targetId);
                const icon = this.querySelector('i');
                
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
                icon.classList.toggle('bi-eye');
                icon.classList.toggle('bi-eye-slash');
            });
        });

        // 2. Validasi Real-time Kekuatan Sandi & Kecocokan Konfirmasi
        const newPass = document.getElementById('new_password');
        const confirmPass = document.getElementById('confirm_password');
        const strengthBar = document.getElementById('strengthBar');
        const strengthText = document.getElementById('strengthText');
        const matchFeedback = document.getElementById('matchFeedback');
        const confirmBox = document.getElementById('confirmBox');

        if (newPass && confirmPass) {
            newPass.addEventListener('input', function() {
                const val = this.value;
                let score = 0;
                if (val.length >= 8) score += 40;
                if (/[A-Z]/.test(val)) score += 20;
                if (/[0-9]/.test(val)) score += 20;
                if (/[^A-Za-z0-9]/.test(val)) score += 20;

                strengthBar.style.width = score + '%';
                if (score === 0) {
                    strengthBar.className = 'progress-bar';
                    strengthText.textContent = 'Gunakan minimal 8 karakter kombinasi huruf & angka.';
                } else if (score <= 40) {
                    strengthBar.className = 'progress-bar bg-danger';
                    strengthText.textContent = 'Lemah — Tambahkan huruf kapital atau angka.';
                } else if (score <= 80) {
                    strengthBar.className = 'progress-bar bg-warning';
                    strengthText.textContent = 'Sedang — Cukup aman.';
                } else {
                    strengthBar.className = 'progress-bar bg-success';
                    strengthText.textContent = 'Kuat — Kata sandi sangat aman.';
                }
                checkMatch();
            });

            confirmPass.addEventListener('input', checkMatch);

            function checkMatch() {
                if (confirmPass.value.length === 0) {
                    matchFeedback.classList.add('d-none');
                    confirmBox.style.removeProperty('border-color');
                    return;
                }
                matchFeedback.classList.remove('d-none');
                if (newPass.value === confirmPass.value) {
                    matchFeedback.textContent = '✓ Kata sandi cocok.';
                    matchFeedback.className = 'mt-1 d-block text-success fw-semibold';
                    confirmBox.style.setProperty('border-color', '#198754', 'important');
                } else {
                    matchFeedback.textContent = '✕ Kata sandi tidak cocok.';
                    matchFeedback.className = 'mt-1 d-block text-danger fw-semibold';
                    confirmBox.style.setProperty('border-color', '#dc3545', 'important');
                }
            }
        }
    </script>
</body>
</html>