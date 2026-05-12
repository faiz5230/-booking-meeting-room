<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingDitolak extends Notification
{
    use Queueable;

    public function __construct(public Booking $booking)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $booking = $this->booking->load(['ruangan', 'user', 'approver']);

        return (new MailMessage)
            ->subject('❌ Booking Tidak Dapat Disetujui — ' . $booking->kode_booking)
            ->greeting('Halo ' . $booking->user->name)
            ->line('Mohon maaf, booking ruangan Anda tidak dapat disetujui oleh admin.')
            ->line('**Detail Booking:**')
            ->line('🆔 Kode: **' . $booking->kode_booking . '**')
            ->line('📅 Judul: ' . $booking->judul)
            ->line('🏢 Ruangan yang diminta: ' . $booking->ruangan->nama)
            ->line('🕐 Waktu yang diminta: ' . $booking->waktu_formatted)
            ->line('---')
            ->line('**📝 Alasan Penolakan:**')
            ->line('> ' . ($booking->catatan_admin ?? 'Tidak ada catatan dari admin.'))
            ->line('---')
            ->action('Buat Booking Baru', url('/admin/bookings/create'))
            ->line('Silakan ajukan booking baru dengan ruangan/waktu yang berbeda. Hubungi admin jika ada pertanyaan lebih lanjut.')
            ->salutation("Salam,\nTim Booking Meeting Room");
    }

    public function toArray(object $notifiable): array
    {
        return [
            'kode_booking' => $this->booking->kode_booking,
            'judul' => $this->booking->judul,
            'status' => 'ditolak',
            'alasan' => $this->booking->catatan_admin,
        ];
    }
}
