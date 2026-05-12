<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/booking');
});

Route::get('/email/verify/{id}/{hash}', function (Request $request, $id, $hash) {
    if (!$request->hasValidSignature()) {
        return view('auth.verify-failed', [
            'message' => 'Link verifikasi tidak valid atau sudah kedaluwarsa.'
        ]);
    }

    $user = User::findOrFail($id);

    if (!hash_equals(sha1($user->email), $hash)) {
        return view('auth.verify-failed', [
            'message' => 'Link verifikasi tidak valid.'
        ]);
    }

    if ($user->email_verified_at) {
        return view('auth.verify-success', [
            'user' => $user,
            'alreadyVerified' => true,
        ]);
    }

    $user->update([
        'email_verified_at' => now(),
    ]);

    return view('auth.verify-success', [
        'user' => $user,
        'alreadyVerified' => false,
    ]);
})->name('verification.verify');
