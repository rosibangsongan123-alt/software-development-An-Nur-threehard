<?php
// Halaman Profil Owner - Toko Sepatu An-Nur
$pesan_sukses = "";

if (isset($_POST['update_profil'])) {
    $nama_owner = trim($_POST['nama_owner']);
    $email = trim($_POST['email']);
    $no_hp = trim($_POST['no_hp']);
    $pesan_sukses = "Informasi profil owner berhasil diperbarui!";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Owner - Toko Sepatu AN-NUR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="app-container">
        <!-- HEADER -->
        <header class="d-flex justify-content-between align-items-center px-4 py-3 bg-white border-bottom border-dark border-2">
            <div class="d-flex align-items-center gap-3">
                <a href="dasboard.php" class="wf-btn-light p-0 d-flex align-items-center justify-content-center text-decoration-none shadow-none" style="width: 40px; height: 40px;">
                    <i class="bi bi-arrow-left fs-4"></i>
                </a>
                <div class="d-flex align-items-center gap-2">
                    <div class="wf-box d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px; font-size: 8px;">
                        [ LOGO ]
                    </div>
                    <div class="lh-sm">
                        <span class="text-uppercase fw-bold" style="font-size: 9px; letter-spacing: 0.5px;">Toko Sepatu</span>
                        <strong class="fw-bold" style="font-size: 15px;">AN-NUR</strong>
                    </div>
                </div>
            </div>
        </header>

        <!-- MAIN CONTENT -->
        <main class="content-wrapper flex-grow-1">
            <div class="mb-4">
                <h3 class="fw-bold mb-0">Profile Owner</h3>
                <small class="fw-bold"></small>
            </div>

            <?php if (!empty($pesan_sukses)): ?>
                <div class="alert alert-success border-dark py-2 small fw-bold mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> <?php echo $pesan_sukses; ?>
                </div>
            <?php endif; ?>

            <!-- Avatar / Foto Profil Section -->
            <div class="wf-box-solid p-4 mb-4 bg-white text-center">
                <div class="wf-box rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3 bg-light" style="width: 80px; height: 80px; font-size: 28px;">
                    <i class="bi bi-person-fill"></i>
                </div>
                <h5 class="fw-bold mb-1">H. samsudin </h5>
                <span class="badge bg-black text-white" style="font-size: 11px;">Owner</span>
            </div>

            <!-- Form Edit Profil -->
            <form action="" method="POST" class="wf-box-solid p-4 bg-white mb-4">
                <div class="mb-3">
                    <label for="nama_owner" class="form-label fw-bold" style="font-size: 12px;">NAMA LENGKAP</label>
                    <input type="text" class="form-control wf-input shadow-none" id="nama_owner" name="nama_owner" value="H. samsudin" required style="font-size: 14px;">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-bold" style="font-size: 12px;">ALAMAT EMAIL</label>
                    <input type="email" class="form-control wf-input shadow-none" id="email" name="email" value="annur.owner@store.com" required style="font-size: 14px;">
                </div>

                <div class="mb-3">
                    <label for="no_hp" class="form-label fw-bold" style="font-size: 12px;">NOMOR TELEPON / WHATSAPP</label>
                    <input type="text" class="form-control wf-input shadow-none" id="no_hp" name="no_hp" value="081234567890" required style="font-size: 14px;">
                </div>

                <div class="mb-3">
                    <label for="password_baru" class="form-label fw-bold" style="font-size: 12px;">PASSWORD BARU (Opsional)</label>
                    <input type="password" class="form-control wf-input shadow-none" id="password_baru" name="password_baru" placeholder="Kosongkan jika tidak diubah" style="font-size: 14px;">
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" name="update_profil" class="btn wf-btn-dark py-2 fw-bold" style="font-size: 13px;">
                        Simpan Perubahan Profil
                    </button>
                    <a href="dasboard.php" class="btn wf-btn-light py-2 text-decoration-none text-center fw-bold text-dark" style="font-size: 13px;">
                        Kembali ke Dashboard
                    </a>
                </div>
            </form>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>