<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserAccountApproved extends Notification
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('✅ Akun Anda Telah Disetujui — Booking Meeting Room')
            ->greeting('Halo ' . $notifiable->name . '! 🎉')
            ->line('Kabar baik! Akun Anda di sistem Booking Meeting Room **telah disetujui** oleh admin.')
            ->line('Sekarang Anda bisa:')
            ->line('• 📅 Booking ruangan meeting')
            ->line('• 🗓️ Lihat kalender booking semua ruangan')
            ->line('• 📋 Kelola booking sendiri (edit/cancel)')
            ->action('Login Sekarang', url('/booking/login'))
            ->line('Selamat menggunakan sistem Booking Meeting Room kantor!')
            ->salutation("Salam,\nTim Booking Meeting Room");
    }
}
