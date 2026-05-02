<x-app-layout>
    <x-slot name="header">
        {{ __('Manajemen Pembayaran Klien') }}
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="glass overflow-hidden shadow-sm sm:rounded-3xl p-8">
                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h2 class="text-3xl font-bold text-slate-900">Semua Transaksi</h2>
                        <p class="text-slate-500 mt-2">Pantau dan kontrol seluruh aktivitas pembayaran klien.</p>
                    </div>
                </div>

                @if($payments->isEmpty())
                    <div class="text-center py-20 bg-slate-50 rounded-[2rem] border border-dashed border-slate-200">
                        <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900">Belum Ada Transaksi</h3>
                        <p class="text-slate-500 mt-2">Belum ada data pembayaran yang tercatat di sistem.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-slate-500 text-sm uppercase tracking-widest border-b border-slate-200">
                                    <th class="px-6 py-4">Klien</th>
                                    <th class="px-6 py-4">Layanan</th>
                                    <th class="px-6 py-4">Tanggal</th>
                                    <th class="px-6 py-4">Jumlah</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($payments as $payment)
                                    <tr class="group hover:bg-blue-50/50 transition-all">
                                        <td class="px-6 py-6">
                                            <div class="font-bold text-slate-900">{{ $payment->user->name }}</div>
                                            <div class="text-xs text-slate-400 mt-1">{{ $payment->user->email }}</div>
                                        </td>
                                        <td class="px-6 py-6">
                                            <div class="text-slate-900 font-medium">{{ $payment->subscription ? $payment->subscription->service->name : 'Layanan Kustom' }}</div>
                                            <div class="text-xs text-slate-400 mt-1">Metode: {{ $payment->payment_method }}</div>
                                            <div class="text-xs text-slate-400">ID: #PAY-{{ $payment->id }}</div>
                                        </td>
                                        <td class="px-6 py-6">
                                            <div class="text-slate-900 font-medium">{{ $payment->sender_name ?? '-' }}</div>
                                            <div class="text-xs text-slate-400">{{ $payment->sender_account_number ?? '-' }}</div>
                                            <div class="text-[10px] text-slate-400 mt-1">{{ $payment->created_at->format('d M Y, H:i') }}</div>
                                        </td>
                                        <td class="px-6 py-6">
                                            <div class="font-bold text-blue-600">Rp {{ number_format($payment->amount, 0, ',', '.') }}</div>
                                        </td>
                                        <td class="px-6 py-6">
                                            <span class="px-3 py-1 rounded-lg text-xs font-bold 
                                                @if($payment->status == 'paid') bg-emerald-100 text-emerald-700 
                                                @elseif($payment->status == 'pending') bg-amber-100 text-amber-700
                                                @else bg-red-100 text-red-700 @endif">
                                                {{ strtoupper($payment->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-6 text-right">
                                            @if($payment->status == 'pending')
                                                <form action="{{ route('admin.payments.update', $payment->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition shadow-lg shadow-emerald-500/20">
                                                        Konfirmasi Lunas
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-slate-400 text-xs italic">Sudah Diverifikasi</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
