<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-400 leading-tight">
            {{ __('admin dashboard - efhanet') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8" x-data="{ activeTab: 'booking' }">

            <!-- Tab Navigation -->
            <div class="glass sm:rounded-3xl p-2 mb-8 flex space-x-2 overflow-x-auto">
                <button 
                    @click="activeTab = 'booking'" 
                    :class="activeTab === 'booking' ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/20' : 'text-slate-600 hover:bg-slate-100'"
                    class="px-6 py-3 rounded-2xl font-bold transition-all duration-300 whitespace-nowrap"
                >
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                        <span>Daftar Booking Masuk</span>
                    </div>
                </button>
                <button 
                    @click="activeTab = 'layanan'" 
                    :class="activeTab === 'layanan' ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/20' : 'text-slate-600 hover:bg-slate-100'"
                    class="px-6 py-3 rounded-2xl font-bold transition-all duration-300 whitespace-nowrap"
                >
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        <span>Manajemen Layanan</span>
                    </div>
                </button>
                <button 
                    @click="activeTab = 'konsultasi'" 
                    :class="activeTab === 'konsultasi' ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/20' : 'text-slate-600 hover:bg-slate-100'"
                    class="px-6 py-3 rounded-2xl font-bold transition-all duration-300 whitespace-nowrap"
                >
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        <span>Pusat Konsultasi</span>
                    </div>
                </button>
            </div>

            <!-- Bookings Management -->
            <div x-show="activeTab === 'booking'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="glass overflow-hidden shadow-sm sm:rounded-3xl">
                <div class="p-8 text-white">
                    <h3 class="text-xl font-bold mb-6 text-blue-400">Daftar Booking Masuk</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-white/10">
                            <thead class="bg-white/5">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase tracking-wider">Klien</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase tracking-wider">Layanan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase tracking-wider">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-400 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5 text-slate-300">
                                @forelse($bookings as $booking)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-white font-medium">{{ $booking->user->name }}</div>
                                        <div class="text-xs text-slate-500">{{ $booking->user->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-white">{{ $booking->service->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $booking->booking_date }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $booking->status === 'approved' ? 'bg-green-500/20 text-green-400' : 
                                               ($booking->status === 'rejected' ? 'bg-red-500/20 text-red-400' : 'bg-yellow-500/20 text-yellow-400') }}">
                                            {{ strtoupper($booking->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-3">
                                        <form action="{{ route('admin.bookings.update', $booking->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="text-blue-400 hover:text-blue-300 transition">Approve</button>
                                        </form>
                                        <form action="{{ route('admin.bookings.update', $booking->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="text-red-400 hover:text-red-300 transition">Reject</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-slate-500">Belum ada booking.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Services Overview -->
            <div x-show="activeTab === 'layanan'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;" class="glass overflow-hidden shadow-sm sm:rounded-3xl">
                <div class="p-8 text-white">
                    <h3 class="text-xl font-bold mb-6 text-blue-400">Manajemen Layanan</h3>
                    <div class="grid md:grid-cols-3 gap-6">
                        @foreach($services as $service)
                        <div class="p-6 rounded-2xl bg-white/5 border border-white/10">
                            <h4 class="font-bold text-white mb-2">{{ $service->name }}</h4>
                            <p class="text-sm text-slate-400">{{ $service->description }}</p>
                            <div class="mt-4 text-blue-400 font-bold">Rp {{ number_format($service->price, 0, ',', '.') }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Consultation Management (Livewire Chat) -->
            <div x-show="activeTab === 'konsultasi'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
                <livewire:chat-room />
            </div>
        </div>
    </div>
</x-app-layout>
