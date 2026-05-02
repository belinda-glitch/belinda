<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $bookings = \App\Models\Booking::with(['user', 'service'])->latest()->get();
        $services = \App\Models\Service::all();
        $consultations = \App\Models\Consultation::with('user')->latest()->get();
        return view('admin.dashboard', compact('bookings', 'services', 'consultations'));
    }

    public function payments()
    {
        $payments = \App\Models\Payment::with(['user', 'subscription.service'])->latest()->get();
        return view('admin.payments.index', compact('payments'));
    }

    public function updatePaymentStatus($id)
    {
        $payment = \App\Models\Payment::findOrFail($id);
        $payment->update([
            'status' => 'paid',
            'paid_at' => now()
        ]);
        
        return back()->with('success', 'Pembayaran berhasil dikonfirmasi lunas.');
    }

    public function updateBookingStatus(Request $request, $id)
    {
        $booking = \App\Models\Booking::findOrFail($id);
        $booking->update(['status' => $request->status]);
        return back()->with('success', 'Status booking berhasil diperbarui.');
    }

    public function replyConsultation(Request $request, $id)
    {
        $consultation = \App\Models\Consultation::findOrFail($id);
        $consultation->update([
            'reply' => $request->reply,
            'status' => 'replied'
        ]);
        return back()->with('success', 'Balasan konsultasi berhasil dikirim.');
    }
}
