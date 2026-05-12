<?php

namespace App\Observers;

use App\Models\Booking;
use App\Notifications\BookingDibuat;

class BookingObserver
{
    /**
     * Handle the Booking "created" event.
     */
    public function created(Booking $booking): void
    {
        $booking->loadMissing('user');
        if ($booking->user) {
            $booking->user->notify(new BookingDibuat($booking));
        }
    }
}
