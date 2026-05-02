<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\LandingController;

Route::get('/', [LandingController::class, 'index'])->name('welcome');
Route::get('/profil', [LandingController::class, 'profil'])->name('profil');
Route::get('/layanan', [LandingController::class, 'layanan'])->name('layanan');
Route::get('/kontak', [LandingController::class, 'kontak'])->name('kontak');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $bookings = \App\Models\Booking::where('user_id', auth()->id())->with('service')->latest()->get();
        return view('dashboard', compact('bookings'));
    })->name('dashboard');

    Route::post('/bookings', function (Request $request) {
        \App\Models\Booking::create([
            'user_id' => auth()->id(),
            'service_id' => $request->service_id,
            'booking_date' => $request->booking_date,
            'notes' => $request->notes,
        ]);
        return redirect()->route('dashboard')->with('success', 'Booking berhasil dibuat!');
    })->name('bookings.store');

    Route::post('/consultations', [\App\Http\Controllers\ConsultationController::class, 'store'])->name('consultations.store');

    Route::delete('/bookings/{id}/cancel', function ($id) {
        $booking = \App\Models\Booking::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $booking->delete();
        return back()->with('success', 'Pesanan berhasil dibatalkan dan dihapus.');
    })->name('bookings.cancel');

    Route::get('/subscriptions', [\App\Http\Controllers\SubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::get('/payments', [\App\Http\Controllers\SubscriptionController::class, 'payments'])->name('payments.index');
    Route::get('/payments/{id}/invoice', [\App\Http\Controllers\SubscriptionController::class, 'downloadInvoice'])->name('payments.invoice');
    Route::get('/payments/checkout/{id}', [\App\Http\Controllers\SubscriptionController::class, 'checkout'])->name('payments.checkout');
    Route::post('/payments/confirm', [\App\Http\Controllers\SubscriptionController::class, 'confirm'])->name('payments.confirm');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::get('/dashboard', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/payments', [\App\Http\Controllers\AdminController::class, 'payments'])->name('payments.index');
    Route::patch('/payments/{id}', [\App\Http\Controllers\AdminController::class, 'updatePaymentStatus'])->name('payments.update');
    Route::patch('/bookings/{id}', [\App\Http\Controllers\AdminController::class, 'updateBookingStatus'])->name('bookings.update');
    Route::patch('/consultations/{id}', [\App\Http\Controllers\AdminController::class, 'replyConsultation'])->name('consultations.reply');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
