<x-app-layout>
    <x-slot name="header">
        {{ __('Riwayat Pembayaran') }}
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-slate-200 overflow-hidden shadow-xl sm:rounded-[2.5rem] p-8">
                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h2 class="text-3xl font-bold text-slate-900">Transaksi Terakhir</h2>
                        <p class="text-slate-500 mt-2">Daftar lengkap riwayat pembayaran layanan Anda.</p>
                    </div>
                </div>

                @if($payments->isEmpty())
                    <div class="text-center py-20 bg-slate-50 rounded-[2rem] border border-dashed border-slate-200">
                        <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900">Belum Ada Transaksi</h3>
                        <p class="text-slate-500 mt-2">Riwayat pembayaran Anda akan muncul di sini setelah Anda melakukan transaksi.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-slate-400 text-sm uppercase tracking-widest border-b border-slate-100">
                                    <th class="px-6 py-4">Layanan</th>
                                    <th class="px-6 py-4">Tanggal</th>
                                    <th class="px-6 py-4">Jumlah</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($payments as $payment)
                                    <tr class="group hover:bg-slate-50 transition-all">
                                        <td class="px-6 py-6">
                                            <div class="font-bold text-slate-900">{{ $payment->subscription ? $payment->subscription->service->name : 'Layanan Kustom' }}</div>
                                            <div class="text-xs text-slate-500 mt-1">ID Transaksi: #PAY-{{ $payment->id }}</div>
                                        </td>
                                        <td class="px-6 py-6 text-slate-600">
                                            {{ $payment->created_at->format('d M Y') }}
                                        </td>
                                        <td class="px-6 py-6">
                                            <div class="font-bold text-blue-600">Rp {{ number_format($payment->amount, 0, ',', '.') }}</div>
                                        </td>
                                        <td class="px-6 py-6">
                                            <span class="px-3 py-1 rounded-lg text-xs font-bold 
                                                @if($payment->status == 'paid') bg-emerald-50 text-emerald-600 
                                                @elseif($payment->status == 'pending') bg-amber-50 text-amber-600
                                                @else bg-red-50 text-red-600 @endif">
                                                {{ strtoupper($payment->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-6 text-right">
                                            <a href="{{ route('payments.invoice', $payment->id) }}" class="inline-flex p-2 rounded-xl border border-white/10 hover:bg-white/10 text-slate-400 hover:text-white transition">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                            </a>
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
