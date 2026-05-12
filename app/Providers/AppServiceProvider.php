<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
public function boot(): void
{
    \Carbon\Carbon::setLocale('id');
    setlocale(LC_TIME, 'id_ID.utf8', 'id_ID', 'id');

    \App\Models\Booking::observe(\App\Observers\BookingObserver::class);

    if ($redirectTo = env('MAIL_REDIRECT_TO')) {
        \Illuminate\Support\Facades\Mail::alwaysTo($redirectTo);

        \Illuminate\Support\Facades\Event::listen(
            \Illuminate\Mail\Events\MessageSending::class,
            function ($event) {
                $message = $event->message;
                $originalTo = collect($message->getTo())
                    ->map(fn ($addr) => $addr->getAddress())
                    ->implode(', ');

                $currentSubject = $message->getSubject();
                $message->subject('[Untuk: ' . $originalTo . '] ' . $currentSubject);
            }
        );
    }

    // Super Admin: bypass semua permission check
    \Illuminate\Support\Facades\Gate::before(function ($user, $ability) {
        return $user->hasRole('super_admin') ? true : null;
    });
}
}
