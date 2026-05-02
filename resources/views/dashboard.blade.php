<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-600 leading-tight">
            {{ __('dashboard klien - efhanet') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8" x-data="{ activeTab: 'riwayat-pesanan' }">
            
            @if(Auth::user()->role === 'client')
            <!-- Tab Navigation -->
            <div class="glass sm:rounded-3xl p-2 mb-8 flex space-x-2 overflow-x-auto">
                <button 
                    @click="activeTab = 'buat-pesanan'" 
                    :class="activeTab === 'buat-pesanan' ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/20' : 'text-slate-600 hover:bg-slate-100'"
                    class="px-6 py-3 rounded-2xl font-bold transition-all duration-300 whitespace-nowrap"
                >
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Buat Pesanan Baru</span>
                    </div>
                </button>
                <button 
                    @click="activeTab = 'riwayat-pesanan'" 
                    :class="activeTab === 'riwayat-pesanan' ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/20' : 'text-slate-600 hover:bg-slate-100'"
                    class="px-6 py-3 rounded-2xl font-bold transition-all duration-300 whitespace-nowrap"
                >
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                        <span>Riwayat Pesanan</span>
                    </div>
                </button>
                <button 
                    @click="activeTab = 'riwayat-konsultasi'" 
                    :class="activeTab === 'riwayat-konsultasi' ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/20' : 'text-slate-600 hover:bg-slate-100'"
                    class="px-6 py-3 rounded-2xl font-bold transition-all duration-300 whitespace-nowrap"
                >
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        <span>Riwayat Konsultasi</span>
                    </div>
                </button>
            </div>
            @endif

            <!-- New Booking Form -->
            @if(Auth::user()->role === 'client')
            <div x-show="activeTab === 'buat-pesanan'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;" class="glass overflow-hidden shadow-sm sm:rounded-3xl">
                <div class="p-8">
                    <h3 class="text-xl font-bold mb-6 text-blue-600">Buat Pesanan Baru</h3>
                    <form action="{{ route('bookings.store') }}" method="POST" class="grid md:grid-cols-2 gap-6">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Pilih Layanan</label>
                            <select name="service_id" class="mt-1 block w-full rounded-xl border-slate-300 bg-white text-slate-900 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                @foreach(\App\Models\Service::all() as $service)
                                    <option value="{{ $service->id }}" {{ request()->service_id == $service->id ? 'selected' : '' }}>
                                        {{ $service->name }} (Rp {{ number_format($service->price, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Tanggal Booking</label>
                            <input type="date" name="booking_date" class="mt-1 block w-full rounded-xl border-slate-300 bg-white text-slate-900 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700">Catatan Tambahan</label>
                            <textarea name="notes" rows="3" class="mt-1 block w-full rounded-xl border-slate-300 bg-white text-slate-900 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Contoh: Lokasi detail, kendala, dll."></textarea>
                        </div>
                        <div>
                            <button type="submit" class="px-8 py-3 bg-blue-600 text-white font-bold rounded-full hover:bg-blue-700 transition shadow-lg shadow-blue-500/20">
                                Pesan Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif

            <!-- Booking History -->
            @if(Auth::user()->role === 'client')
            <div x-show="activeTab === 'riwayat-pesanan'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="glass overflow-hidden shadow-sm sm:rounded-3xl">
                <div class="p-8">
                    <h3 class="text-xl font-bold mb-6 text-blue-600">Riwayat Pesanan Anda</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-700 uppercase tracking-wider">Layanan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-700 uppercase tracking-wider">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-700 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-700 uppercase tracking-wider">Catatan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-700 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-600">
                                @forelse($bookings as $booking)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap font-medium text-slate-900">{{ $booking->service->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $booking->booking_date }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $booking->status === 'approved' ? 'bg-green-100 text-green-700' : 
                                               ($booking->status === 'cancelled' ? 'bg-slate-100 text-slate-700' :
                                               ($booking->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700')) }}">
                                            {{ strtoupper($booking->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $booking->notes ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if($booking->status === 'pending')
                                        <div>
                                            <form id="cancel-form-{{ $booking->id }}" action="{{ route('bookings.cancel', $booking->id) }}" method="POST" class="hidden">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                            <button 
                                                onclick="if(confirm('Yakin ingin membatalkan dan menghapus pesanan ini?')) document.getElementById('cancel-form-{{ $booking->id }}').submit()"
                                                type="button" 
                                                class="px-3 py-1.5 bg-red-500/10 hover:bg-red-500 text-red-500 hover:text-white border border-red-500/20 rounded-lg transition-all duration-300 font-bold uppercase text-[10px] tracking-widest"
                                            >
                                                Batalkan
                                            </button>
                                        </div>
                                        @else
                                        <span class="text-slate-600 text-xs italic">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-slate-500">Anda belum memiliki pesanan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- Consultation History (Livewire Chat) -->
            @if(Auth::user()->role === 'client')
            <div x-show="activeTab === 'riwayat-konsultasi'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
                <livewire:chat-room />
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
