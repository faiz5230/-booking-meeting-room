<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingDisetujui extends Notification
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
            ->subject('✅ Booking Disetujui — ' . $booking->kode_booking)
            ->greeting('Halo ' . $booking->user->name . '! 🎉')
            ->line('Kabar baik! Booking ruangan Anda telah **DISETUJUI**.')
            ->line('**Detail Meeting:**')
            ->line('🆔 Kode: **' . $booking->kode_booking . '**')
            ->line('📅 Judul: ' . $booking->judul)
            ->line('🏢 Ruangan: ' . $booking->ruangan->nama)
            ->line('📍 Lokasi: ' . $booking->ruangan->lokasi)
            ->line('🕐 Waktu: ' . $booking->waktu_formatted)
            ->line('⏱️ Durasi: ' . $booking->durasi)
            ->line('👥 Peserta: ' . $booking->jumlah_peserta . ' orang')
            ->line('✍️ Disetujui oleh: ' . ($booking->approver?->name ?? 'Admin'))
            ->action('Lihat Detail', url('/admin/bookings/' . $booking->id))
            ->line('💡 **Tips:** Datang 5 menit lebih awal untuk memastikan ruangan siap dipakai.')
            ->line('Selamat menjalankan meeting yang produktif!')
            ->salutation("Salam,\nTim Booking Meeting Room");
    }

    public function toArray(object $notifiable): array
    {
        return [
            'kode_booking' => $this->booking->kode_booking,
            'judul' => $this->booking->judul,
            'status' => 'disetujui',
        ];
    }
}
