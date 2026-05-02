<x-app-layout>
    <x-slot name="header">
        {{ __('Langganan Saya') }}
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-slate-900/50 backdrop-blur-xl border border-white/10 overflow-hidden shadow-2xl sm:rounded-[2.5rem] p-8">
                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h2 class="text-3xl font-bold text-white">Paket Aktif</h2>
                        <p class="text-slate-400 mt-2">Kelola layanan internet dan infrastruktur Anda.</p>
                    </div>
                </div>

                @if($subscriptions->isEmpty())
                    <div class="text-center py-20 bg-slate-800/30 rounded-[2rem] border border-dashed border-white/10">
                        <div class="w-20 h-20 bg-blue-500/20 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div class="text-center py-20 bg-slate-50 rounded-[2rem] border border-dashed border-slate-200">
                        <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900">Belum Ada Langganan</h3>
                        <p class="text-slate-600 mt-2 mb-8">Anda belum memiliki paket layanan yang aktif saat ini.</p>
                        <a href="{{ route('layanan') }}" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-full font-bold transition shadow-lg shadow-blue-500/20">Lihat Layanan</a>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($subscriptions as $sub)
                    <div class="bg-white border border-slate-200 rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group">
                        <div class="p-8">
                            <div class="flex justify-between items-start mb-6">
                                <div class="p-4 bg-blue-50 rounded-2xl text-blue-600 group-hover:scale-110 transition">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </div>
                            </div>
                            
                            <h3 class="text-2xl font-bold text-slate-900 mb-2">{{ $sub->service->name }}</h3>
                            <p class="text-slate-500 text-sm mb-6 leading-relaxed">{{ $sub->service->description }}</p>
                            
                            <div class="pt-6 border-t border-slate-100 flex justify-between items-end">
                                <div>
                                    <div class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Tagihan Berikutnya</div>
                                    <div class="text-xl font-bold {{ $sub->due_date->isPast() ? 'text-red-600' : 'text-blue-600' }}">
                                        {{ $sub->due_date->format('d M Y') }}
                                    </div>
                                    <div class="mt-4 flex flex-col md:flex-row items-center md:justify-end gap-4">
                                        <span class="px-4 py-2 rounded-xl text-xs font-bold {{ $sub->status == 'active' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                                            {{ strtoupper($sub->status) }}
                                        </span>
                                        @if($sub->status == 'active' || $sub->status == 'pending')
                                            <a href="{{ route('payments.checkout', $sub->id) }}" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition shadow-lg shadow-blue-500/20">
                                                Bayar Sekarang
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
