<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingDibuat extends Notification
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
        $booking = $this->booking->load(['ruangan', 'user']);

        return (new MailMessage)
            ->subject('Booking Ruangan Anda Telah Diterima — ' . $booking->kode_booking)
            ->greeting('Halo ' . $booking->user->name . '!')
            ->line('Booking ruangan Anda telah berhasil dibuat dan sedang menunggu persetujuan admin.')
            ->line('**Detail Booking:**')
            ->line('🆔 Kode Booking: **' . $booking->kode_booking . '**')
            ->line('📅 Judul: ' . $booking->judul)
            ->line('🏢 Ruangan: ' . $booking->ruangan->nama . ' (' . $booking->ruangan->lokasi . ')')
            ->line('🕐 Waktu: ' . $booking->waktu_formatted)
            ->line('⏱️ Durasi: ' . $booking->durasi)
            ->line('👥 Jumlah Peserta: ' . $booking->jumlah_peserta . ' orang')
            ->line('📝 Status: **Menunggu Persetujuan**')
            ->action('Lihat Detail Booking', url('/admin/bookings/' . $booking->id))
            ->line('Anda akan menerima email lagi setelah admin memproses booking ini.')
            ->salutation("Salam,\nTim Booking Meeting Room");
    }

    public function toArray(object $notifiable): array
    {
        return [
            'kode_booking' => $this->booking->kode_booking,
            'judul' => $this->booking->judul,
            'status' => 'pending',
        ];
    }
}
