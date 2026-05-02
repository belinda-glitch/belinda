<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Consultation;
use App\Models\ConsultationMessage;
use Illuminate\Support\Facades\Auth;

class ChatRoom extends Component
{
    public $consultations;
    public $selectedConsultationId;
    public $newMessage;
    public $isAdmin;

    public function mount()
    {
        $this->isAdmin = Auth::user()->role === 'admin';
        $this->loadConsultations();
        
        // Auto-select first consultation if available for admin
        if ($this->isAdmin && $this->consultations->count() > 0) {
            $this->selectConsultation($this->consultations->first()->id);
        } elseif (!$this->isAdmin && $this->consultations->count() > 0) {
            $this->selectConsultation($this->consultations->first()->id);
        }
    }

    public function loadConsultations()
    {
        if ($this->isAdmin) {
            $this->consultations = Consultation::with('user')->latest()->get();
        } else {
            $this->consultations = Consultation::where('user_id', Auth::id())->latest()->get();
        }
    }

    public function selectConsultation($id)
    {
        $this->selectedConsultationId = $id;
        $this->dispatch('scroll-to-bottom');
    }

    public function sendMessage()
    {
        if (!$this->newMessage || !$this->selectedConsultationId) return;

        ConsultationMessage::create([
            'consultation_id' => $this->selectedConsultationId,
            'user_id' => Auth::id(),
            'message' => $this->newMessage,
        ]);

        $this->newMessage = '';
        $this->dispatch('scroll-to-bottom');
    }

    public function render()
    {
        $activeConsultation = $this->selectedConsultationId 
            ? Consultation::with(['messages.user', 'user'])->find($this->selectedConsultationId) 
            : null;

        return view('livewire.chat-room', [
            'activeConsultation' => $activeConsultation
        ]);
    }
}
