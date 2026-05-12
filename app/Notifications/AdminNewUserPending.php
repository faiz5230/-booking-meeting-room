<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminNewUserPending extends Notification
{
    use Queueable;

    public function __construct(public User $newUser)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $newUser = $this->newUser->load('departemen');

        return (new MailMessage)
            ->subject('🔔 User Baru Menunggu Approval — ' . $newUser->name)
            ->greeting('Halo Admin!')
            ->line('Ada pendaftaran user baru yang menunggu approval Anda.')
            ->line('**Detail Pendaftar:**')
            ->line('👤 Nama: **' . $newUser->name . '**')
            ->line('📧 Email: ' . $newUser->email)
            ->line('🏢 Departemen: ' . ($newUser->departemen?->nama ?? '-'))
            ->line('🆔 NIP: ' . ($newUser->nip ?? '-'))
            ->line('💼 Jabatan: ' . ($newUser->jabatan ?? '-'))
            ->line('📱 Telepon: ' . ($newUser->telepon ?? '-'))
            ->line('🕐 Daftar pada: ' . $newUser->created_at->translatedFormat('l, j F Y H:i'))
            ->action('Review di Admin Panel', url('/admin/users/' . $newUser->id))
            ->line('⚠️ User ini tidak bisa login sebelum Anda approve.')
            ->salutation("Salam,\nSistem Booking Meeting Room");
    }

    public function toArray(object $notifiable): array
    {
        return [
            'user_id' => $this->newUser->id,
            'name' => $this->newUser->name,
            'email' => $this->newUser->email,
        ];
    }
}
