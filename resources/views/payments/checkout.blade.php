<x-app-layout>
    <x-slot name="header">
        {{ __('Instruksi Pembayaran') }}
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-slate-900/50 backdrop-blur-xl border border-white/10 overflow-hidden shadow-2xl sm:rounded-[2.5rem] p-8">
                <div class="text-center mb-10">
                    <h2 class="text-3xl font-bold text-white">Selesaikan Pembayaran</h2>
                    <p class="text-slate-400 mt-2">Silakan transfer sesuai dengan detail di bawah ini.</p>
                </div>

                <!-- Bill Details -->
                <div class="bg-blue-600/10 border border-blue-500/20 rounded-3xl p-6 mb-8 flex justify-between items-center">
                    <div>
                        <div class="text-sm text-blue-400 font-bold uppercase tracking-widest">Total Tagihan</div>
                        <div class="text-3xl font-bold text-white mt-1">Rp {{ number_format($subscription->service->price, 0, ',', '.') }}</div>
                    </div>
                    <div class="text-right">
                        <div class="text-xs text-slate-500 uppercase">Layanan</div>
                        <div class="text-sm font-bold text-slate-300">{{ $subscription->service->name }}</div>
                    </div>
                </div>

                <!-- Payment Methods -->
                <div class="space-y-4 mb-10">
                    <div class="p-6 rounded-3xl bg-white/5 border border-white/10 flex items-center justify-between group hover:border-blue-500/30 transition">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center font-bold text-blue-900">BCA</div>
                            <div>
                                <div class="text-sm text-slate-400">Bank Central Asia</div>
                                <div class="text-lg font-bold text-white tracking-wider">1234567890</div>
                            </div>
                        </div>
                        <div class="text-xs text-slate-500 italic">a.n EfhaNet Admin</div>
                    </div>

                    <div class="p-6 rounded-3xl bg-white/5 border border-white/10 flex items-center justify-between group hover:border-blue-500/30 transition">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center font-bold text-white text-xs text-center">DANA</div>
                            <div>
                                <div class="text-sm text-slate-400">E-Wallet DANA</div>
                                <div class="text-lg font-bold text-white tracking-wider">0812-3456-7890</div>
                            </div>
                        </div>
                        <div class="text-xs text-slate-500 italic">a.n EfhaNet Admin</div>
                    </div>
                </div>

                <!-- Confirmation Form -->
                <div class="bg-slate-800/50 rounded-3xl p-8 border border-white/5">
                    <h3 class="text-xl font-bold text-white mb-4 text-center">Sudah Transfer?</h3>
                    <p class="text-sm text-slate-400 mb-6 text-center">Klik tombol di bawah ini untuk memberi tahu admin. Pembayaran Anda akan diverifikasi dalam 1x24 jam.</p>
                    
                    <form action="{{ route('payments.confirm') }}" method="POST">
                        @csrf
                        <input type="hidden" name="subscription_id" value="{{ $subscription->id }}">
                        <input type="hidden" name="amount" value="{{ $subscription->service->price }}">
                        
                        <div class="grid md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-400 mb-2">Pilih Bank / E-Wallet Tujuan</label>
                                <select name="payment_method" class="w-full rounded-xl bg-slate-900 border-white/10 text-white focus:ring-blue-500" required>
                                    <option value="BCA">Transfer Bank BCA</option>
                                    <option value="MANDIRI">Transfer Bank Mandiri</option>
                                    <option value="BNI">Transfer Bank BNI</option>
                                    <option value="BRI">Transfer Bank BRI</option>
                                    <option value="DANA">DANA (E-Wallet)</option>
                                    <option value="OVO">OVO (E-Wallet)</option>
                                    <option value="GOPAY">GoPay (E-Wallet)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-400 mb-2">Nama Pemilik Rekening Pengirim</label>
                                <input type="text" name="sender_name" class="w-full rounded-xl bg-slate-900 border-white/10 text-white focus:ring-blue-500" placeholder="Contoh: Budi Santoso" required>
                            </div>
                        </div>

                        <div class="mb-8">
                            <label class="block text-sm font-medium text-slate-400 mb-2">Nomor Rekening / No. HP Pengirim</label>
                            <input type="text" name="sender_account_number" class="w-full rounded-xl bg-slate-900 border-white/10 text-white focus:ring-blue-500" placeholder="Contoh: 1234567890" required>
                        </div>

                        <button type="submit" class="w-full py-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold rounded-2xl transition shadow-xl shadow-blue-500/20">
                            Konfirmasi Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
