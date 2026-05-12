<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserAccountRejected extends Notification
{
    use Queueable;

    public function __construct(public string $reason)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('❌ Pendaftaran Tidak Disetujui — Booking Meeting Room')
            ->greeting('Halo ' . $notifiable->name)
            ->line('Mohon maaf, pendaftaran Anda di sistem Booking Meeting Room **tidak dapat disetujui**.')
            ->line('---')
            ->line('**📝 Alasan:**')
            ->line('> ' . $this->reason)
            ->line('---')
            ->line('Jika Anda merasa ini adalah kesalahan, silakan hubungi admin atau bagian IT kantor.')
            ->salutation("Salam,\nTim Booking Meeting Room");
    }
}
