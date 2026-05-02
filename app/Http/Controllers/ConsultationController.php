<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $consultation = Consultation::create([
            'user_id' => auth()->id(),
            'subject' => $request->subject,
            'message' => $request->message, // Keep for legacy/summary purposes
            'status' => 'pending',
        ]);

        $consultation->messages()->create([
            'user_id' => auth()->id(),
            'message' => $request->message,
        ]);

        return back()->with('success', 'Konsultasi Anda telah terkirim! Admin akan segera membalasnya.');
    }
}
