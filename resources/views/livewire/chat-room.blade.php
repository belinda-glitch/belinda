<div class="flex h-[600px] bg-white rounded-[2rem] overflow-hidden shadow-2xl border border-slate-100" wire:poll.3s>
    <!-- Sidebar -->
    <div class="w-1/3 border-r border-slate-100 flex flex-col bg-slate-50/50">
        <div class="p-6 border-b border-slate-100 bg-white">
            <h3 class="text-xl font-bold text-slate-900">Percakapan</h3>
        </div>
        <div class="flex-1 overflow-y-auto">
            @foreach($consultations as $consultation)
                <button 
                    wire:click="selectConsultation({{ $consultation->id }})"
                    class="w-full p-6 text-left border-b border-slate-50 transition-all duration-200 {{ $selectedConsultationId == $consultation->id ? 'bg-blue-50 border-l-4 border-l-blue-600' : 'hover:bg-slate-100' }}"
                >
                    <div class="flex justify-between items-start mb-1">
                        <span class="font-bold text-slate-900 truncate pr-2">{{ $consultation->subject }}</span>
                        <span class="text-[10px] text-slate-400 whitespace-nowrap">{{ $consultation->created_at->format('H:i') }}</span>
                    </div>
                    <div class="text-xs text-slate-500 truncate">
                        @if($isAdmin)
                            {{ $consultation->user->name }}
                        @else
                            Admin EfhaNet
                        @endif
                    </div>
                </button>
            @endforeach
        </div>
    </div>

    <!-- Chat Area -->
    <div class="flex-1 flex flex-col bg-white">
        @if($activeConsultation)
            <!-- Header -->
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 rounded-full {{ $isAdmin ? 'bg-indigo-100 text-indigo-600' : 'bg-blue-100 text-blue-600' }} flex items-center justify-center font-bold">
                        @if($isAdmin)
                            {{ substr($activeConsultation->user->name, 0, 1) }}
                        @else
                            A
                        @endif
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900">{{ $activeConsultation->subject }}</h4>
                        <p class="text-xs text-green-500 flex items-center">
                            <span class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                            @if($isAdmin)
                                {{ $activeConsultation->user->name }}
                            @else
                                Admin EfhaNet
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Messages -->
            <div 
                id="chat-messages-container"
                class="flex-1 overflow-y-auto p-6 space-y-4 bg-slate-50/30"
                x-data
                x-init="$el.scrollTop = $el.scrollHeight"
                @scroll-to-bottom.window="setTimeout(() => { $el.scrollTop = $el.scrollHeight }, 100)"
            >
                @foreach($activeConsultation->messages as $msg)
                    <div class="flex {{ $msg->user_id == Auth::id() ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[70%]">
                            @if($msg->user_id != Auth::id())
                            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter mb-1 ml-4">
                                @if($isAdmin)
                                    {{ $activeConsultation->user->name }}
                                @else
                                    Admin EfhaNet
                                @endif
                            </div>
                            @endif
                            <div class="p-4 rounded-[1.5rem] shadow-sm {{ $msg->user_id == Auth::id() ? 'bg-blue-600 text-white rounded-tr-none' : 'bg-white border border-slate-100 text-slate-700 rounded-tl-none' }}">
                                <p class="text-sm leading-relaxed">{{ $msg->message }}</p>
                                <div class="text-[9px] mt-2 text-right {{ $msg->user_id == Auth::id() ? 'text-blue-100' : 'text-slate-400' }}">
                                    {{ $msg->created_at->format('H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Input -->
            <div class="p-6 border-t border-slate-100">
                <form wire:submit.prevent="sendMessage" class="flex space-x-4">
                    <input 
                        type="text" 
                        wire:model="newMessage"
                        placeholder="Ketik pesan..." 
                        class="flex-1 rounded-full border-slate-200 bg-slate-50 px-6 py-3 text-sm focus:border-blue-500 focus:ring-0 transition-all"
                    >
                    <button type="submit" class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center hover:bg-blue-700 transition shadow-lg shadow-blue-500/20">
                        <svg class="w-5 h-5 transform rotate-90" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"/>
                        </svg>
                    </button>
                </form>
            </div>
        @else
            <div class="flex-1 flex flex-col items-center justify-center text-slate-400 p-12 text-center">
                <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <h4 class="text-lg font-bold text-slate-900 mb-2">Pilih Percakapan</h4>
                <p class="text-sm max-w-xs">Silakan pilih salah satu percakapan di sebelah kiri untuk mulai mengobrol secara real-time.</p>
            </div>
        @endif
    </div>
</div>
