<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Email tautan reset kata sandi (Issue #57).
 *
 * Tautan menuju halaman Blade reset sandi (FE), bukan endpoint API.
 * Token dikirim apa adanya di URL supaya bisa disalin/dibuka FE.
 */
class ResetPasswordNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $token,
        public string $email,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = url('/reset-sandi?email='.urlencode($this->email).'&token='.urlencode($this->token));

        return (new MailMessage)
            ->subject('Atur Ulang Kata Sandi - Toko Sepatu An-Nur')
            ->greeting('Halo!')
            ->line('Kami menerima permintaan pengaturan ulang kata sandi untuk akun Anda.')
            ->action('Atur Ulang Kata Sandi', $url)
            ->line('Tautan ini berlaku selama 60 menit.')
            ->line('Jika Anda tidak meminta pengaturan ulang kata sandi, abaikan email ini. Akun Anda tetap aman.')
            ->line('---')
            ->line('Tautan mentah (bila tombol di atas tidak bisa diklik):')
            ->line($url);
    }
}
