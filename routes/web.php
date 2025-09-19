<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Http\Controllers\WhatsappController;

// =======================
// Email Verification
// =======================
Route::get('/email/verify/{id}/{hash}', function (Request $request) {
    $user = User::findOrFail($request->route('id'));

    if (! hash_equals(sha1($user->getEmailForVerification()), (string) $request->route('hash'))) {
        abort(403, 'Link verifikasi tidak valid.');
    }

    if (! $user->hasVerifiedEmail()) {
        $user->markEmailAsVerified();
        event(new Verified($user));
    }

    Auth::logout();

    return redirect('/login')->with('status', 'Email berhasil diverifikasi. Silakan login.');
})->middleware(['signed'])->name('verification.verify');

// =======================
// Default Redirect
// =======================
Route::get('/', function () {
    return redirect()->route('filament.admin.auth.login');
});

// =======================
// WhatsApp Wablas Routes
// =======================
Route::prefix('wa')->group(function () {
    Route::get('/test', [WhatsappController::class, 'testKirim'])->name('wa.test');
    Route::post('/kirim', [WhatsappController::class, 'kirim'])->name('wa.kirim');
});