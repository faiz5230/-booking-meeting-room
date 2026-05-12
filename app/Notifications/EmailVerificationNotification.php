<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class EmailVerificationNotification extends Notification
{
    use Queueable;

    public function __construct(public User $user)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addHours(24),
            [
                'id' => $this->user->id,
                'hash' => sha1($this->user->email),
            ]
        );

        return (new MailMessage)
            ->subject('Verifikasi Email - Booking Meeting Room')
            ->greeting('Halo ' . $this->user->name . '!')
            ->line('Terima kasih telah mendaftar di sistem Booking Meeting Room kantor.')
            ->line('Untuk melanjutkan, silakan verifikasi alamat email Anda dengan klik tombol di bawah ini:')
            ->action('Verifikasi Email Saya', $verificationUrl)
            ->line('⏰ Link ini hanya berlaku selama **24 jam**.')
            ->line('Setelah verifikasi, akun Anda akan direview oleh admin sebelum bisa digunakan.')
            ->line('Jika Anda tidak merasa mendaftar di sistem ini, abaikan email ini.')
            ->salutation("Salam,\nTim Booking Meeting Room");
    }
}
