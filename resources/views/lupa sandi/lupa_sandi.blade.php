<!-- Halaman Lupa Kata Sandi - Toko Sepatu An-Nur (Issue #57). Form ini POST ke /api/forgot-password. -->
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
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="min-vh-100 d-flex align-items-center justify-content-center m-0" data-login-url="{{ route('login') }}">

    <main class="d-flex align-items-center justify-content-center py-5 w-100">
        <div class="p-4 p-sm-5 w-100" style="max-width: 480px;">

            <!-- Logo & Title -->
            <div class="d-flex flex-column align-items-center text-center mb-4">
                <div class="rounded-circle d-flex align-items-center justify-content-center mb-3 overflow-hidden shadow-sm bg-white" style="width: 110px; height: 110px; border: 2px solid var(--gold-border);">
                    <img src="{{ asset('aset/logo.png') }}" alt="Logo Toko Sepatu AN-NUR" class="img-fluid w-100 h-100 object-fit-cover">
                </div>
                <span class="fs-4 fw-bold text-dark mb-1">Lupa Kata Sandi?</span>
                <p class="text-muted mb-0" style="font-size: 13px; max-width: 380px;">
                    Masukkan alamat email yang terdaftar pada akun Anda. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi.
                </p>
            </div>

            <!-- Pesan error dari API, disembunyikan sampai request gagal -->
            <div id="alertGagal" class="alert alert-wf-danger d-flex align-items-center gap-2 mb-4 p-3 rounded-4 shadow-sm d-none" role="alert">
                <i class="bi bi-exclamation-circle-fill fs-5 text-danger"></i>
                <div id="alertGagalTeks" style="font-size: 13px;"></div>
            </div>

            <!-- UI Notifikasi Sukses Tautan Terkirim -->
            <div id="suksesBox" class="wf-box-solid p-4 text-center mb-4 bg-white d-none">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; background-color: var(--gold-soft-bg); border: 1px solid var(--gold-border);">
                    <i class="bi bi-envelope-check-fill fs-2" style="color: var(--gold-primary);"></i>
                </div>
                <h6 class="fw-bold text-dark mb-2">Tautan Reset Terkirim!</h6>
                <p class="text-muted mb-3" style="font-size: 13px;">
                    Klik tombol di bawah untuk langsung buat kata sandi baru — tanpa perlu buka email. Email asli juga dikirim ke <strong class="text-dark" id="suksesEmail"></strong> untuk verifikasi.
                </p>
                <a id="btnBuatPassword" href="#" class="btn wf-btn-dark w-100 py-3 text-uppercase fw-bold tracking-wider text-center d-block shadow-sm mb-2" style="font-size: 12px; letter-spacing: 1px;">
                    Buat Kata Sandi Baru
                </a>
                <button type="button" id="btnKirimUlang" class="btn wf-btn-light w-100 py-2 text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.8px;">
                    Kirim Ulang Email
                </button>
            </div>

            <!-- Form Input Email Terdaftar -->
            <form id="forgotForm">
                <div class="mb-4">
                    <label for="email" class="form-label fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Email Terdaftar</label>
                    <div class="wf-box-solid d-flex align-items-center px-3 py-1 bg-white" id="emailBox">
                        <span class="text-muted me-2">
                            <i class="bi bi-envelope fs-5"></i>
                        </span>
                        <input type="email" id="email" name="email" class="form-control wf-input-custom py-2 border-0 shadow-none bg-transparent" placeholder="contoh@email.com" required style="font-size: 13px;">
                    </div>
                    <div class="invalid-feedback d-block mt-1 text-danger" id="emailClientError" style="font-size: 12px; display: none !important;">
                        Harap masukkan alamat email yang valid.
                    </div>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" id="btnKirim" class="btn wf-btn-dark w-100 py-3 text-uppercase fw-bold tracking-wider text-center d-block shadow-sm mb-4" style="font-size: 12px; letter-spacing: 1px;">
                    Kirim Tautan Reset
                </button>
            </form>

            <!-- Alur Navigasi Kembali ke Login -->
            <div class="text-center">
                <a href="{{ route('login') }}" class="text-dark fw-bold text-decoration-none d-inline-flex align-items-center gap-2 link-gold-hover" style="font-size: 13px;">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali ke Halaman Login</span>
                </a>
            </div>

        </div>
    </main>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // ---- Submit ke POST /api/forgot-password (Backend Issue #57) ----
        const forgotForm = document.getElementById('forgotForm');
        const btnKirim = document.getElementById('btnKirim');
        const alertGagal = document.getElementById('alertGagal');
        const alertGagalTeks = document.getElementById('alertGagalTeks');
        const suksesBox = document.getElementById('suksesBox');
        const suksesEmail = document.getElementById('suksesEmail');
        const emailInput = document.getElementById('email');
        const emailBox = document.getElementById('emailBox');
        const emailClientError = document.getElementById('emailClientError');
        const btnKirimUlang = document.getElementById('btnKirimUlang');
        const btnBuatPassword = document.getElementById('btnBuatPassword');

        function tampilkanError(pesan) {
            alertGagalTeks.textContent = pesan;
            alertGagal.classList.remove('d-none');
        }

        async function kirimLupaSandi() {
            alertGagal.classList.add('d-none');
            emailClientError.style.setProperty('display', 'none', 'important');
            emailBox.classList.remove('border-danger');

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(emailInput.value.trim())) {
                emailClientError.style.setProperty('display', 'block', 'important');
                emailBox.classList.add('border-danger');
                return;
            }

            btnKirim.disabled = true;
            btnKirim.textContent = 'Memproses...';

            try {
                const respons = await fetch('/api/forgot-password', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ email: emailInput.value.trim() }),
                });

                const hasil = await respons.json();

                if (!respons.ok || hasil.success !== true) {
                    const pesan = (hasil.errors && hasil.errors.email) ? hasil.errors.email[0] : (hasil.message || 'Gagal mengirim tautan reset. Coba lagi.');
                    tampilkanError(pesan);
                    return;
                }

                suksesEmail.textContent = emailInput.value.trim();
                // Dev mode: API return reset_url — pasang ke tombol Buat Kata Sandi Baru.
                if (hasil.data && hasil.data.reset_url && btnBuatPassword) {
                    btnBuatPassword.href = hasil.data.reset_url;
                }
                suksesBox.classList.remove('d-none');
                forgotForm.classList.add('d-none');
            } catch (error) {
                tampilkanError('Tidak dapat menghubungi server. Periksa koneksi lalu coba lagi.');
            } finally {
                btnKirim.disabled = false;
                btnKirim.textContent = 'Kirim Tautan Reset';
            }
        }

        if (forgotForm) {
            forgotForm.addEventListener('submit', function(e) {
                e.preventDefault();
                kirimLupaSandi();
            });
        }

        if (btnKirimUlang) {
            btnKirimUlang.addEventListener('click', function() {
                suksesBox.classList.add('d-none');
                forgotForm.classList.remove('d-none');
                kirimLupaSandi();
            });
        }
    </script>
</body>
</html>
