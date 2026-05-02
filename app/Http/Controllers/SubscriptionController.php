<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class SubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = Auth::user()->subscriptions()->with('service')->latest()->get();
        return view('subscriptions.index', compact('subscriptions'));
    }

    public function payments()
    {
        $payments = Auth::user()->payments()->with('subscription.service')->latest()->get();
        return view('payments.index', compact('payments'));
    }

    public function downloadInvoice($id)
    {
        $payment = Payment::with(['user', 'subscription.service'])->where('user_id', Auth::id())->findOrFail($id);
        
        $pdf = Pdf::loadView('payments.invoice', compact('payment'));
        
        return $pdf->download('Invoice-PAY-'.$payment->id.'.pdf');
    }

    public function checkout($id)
    {
        $subscription = Subscription::with('service')->where('user_id', Auth::id())->findOrFail($id);
        return view('payments.checkout', compact('subscription'));
    }

    public function confirm(Request $request)
    {
        $request->validate([
            'subscription_id' => 'required|exists:subscriptions,id',
            'amount' => 'required|numeric',
            'payment_method' => 'required|string',
            'sender_name' => 'required|string|max:255',
            'sender_account_number' => 'required|string|max:50',
        ]);

        Payment::create([
            'user_id' => Auth::id(),
            'subscription_id' => $request->subscription_id,
            'amount' => $request->amount,
            'status' => 'pending',
            'payment_method' => $request->payment_method,
            'sender_name' => $request->sender_name,
            'sender_account_number' => $request->sender_account_number,
        ]);

        return redirect()->route('payments.index')->with('success', 'Konfirmasi terkirim! Admin akan segera memverifikasi pembayaran Anda.');
    }
}
