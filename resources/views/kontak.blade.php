@extends('layouts.landing')

@section('title', 'Kontak Kami')

@section('content')
<section class="snap-section snap-start snap-always h-screen w-full hero-gradient flex flex-col justify-center">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h1 class="animate-on-scroll text-5xl md:text-7xl font-bold mb-6 text-slate-900">Hubungi Kami</h1>
        <p class="animate-on-scroll delay-100 text-slate-600 text-xl max-w-2xl mx-auto">
            Tim kami siap membantu Anda dengan solusi telekomunikasi terbaik. Silakan hubungi kami melalui saluran berikut.
        </p>
    </div>
</section>

<section class="snap-section snap-start snap-always h-screen w-full bg-white flex flex-col justify-center">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-16">
            <!-- Contact Info -->
            <div class="animate-on-scroll space-y-12">
                <div>
                    <h2 class="text-3xl font-bold mb-8 text-blue-600">Informasi Kontak</h2>
                    <p class="text-slate-600 mb-10 leading-relaxed">
                        Kunjungi kantor kami atau hubungi kami melalui telepon dan email. Layanan pelanggan kami tersedia selama jam kerja (08:00 - 17:00 WIB).
                    </p>
                </div>

                <div class="flex items-start space-x-6">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 mb-2 text-lg">Alamat Kantor</h4>
                        <p class="text-slate-600">Gedung Teknologi Ruko C-7, Jakarta, Indonesia</p>
                    </div>
                </div>

                <div class="flex items-start space-x-6">
                    <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center text-indigo-600 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 mb-2 text-lg">Telepon</h4>
                        <p class="text-slate-600">+62 21 1234 5678</p>
                    </div>
                </div>

                <div class="flex items-start space-x-6">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center text-purple-600 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 mb-2 text-lg">Email</h4>
                        <p class="text-slate-600">info@efhanet.com</p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="animate-on-scroll delay-200 glass p-10 rounded-[3rem] shadow-xl">
                <h3 class="text-2xl font-bold mb-8 text-blue-600">Kirim Pesan Konsultasi</h3>
                
                @if(session('success'))
                    <div class="mb-6 p-4 rounded-2xl bg-green-500/20 text-green-400 border border-green-500/50">
                        {{ session('success') }}
                    </div>
                @endif

                @auth
                    <form action="{{ route('consultations.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Subjek Konsultasi</label>
                            <input type="text" name="subject" class="w-full rounded-2xl bg-white border border-slate-300 text-slate-900 focus:border-blue-500 focus:ring-blue-500 transition-all p-4" placeholder="Contoh: Pemasangan Jaringan Kantor Baru" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Pesan / Detail Kebutuhan</label>
                            <textarea name="message" rows="4" class="w-full rounded-2xl bg-white border border-slate-300 text-slate-900 focus:border-blue-500 focus:ring-blue-500 transition-all p-4" placeholder="Tuliskan detail kebutuhan infrastruktur Anda..." required></textarea>
                        </div>
                        <button type="submit" class="w-full py-4 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold transition-all shadow-lg shadow-blue-500/20">
                            Kirim Konsultasi
                        </button>
                    </form>
                @else
                    <div class="text-center py-12">
                        <p class="text-slate-600 mb-6">Silakan login terlebih dahulu untuk mengirimkan permintaan konsultasi.</p>
                        <a href="{{ route('login') }}" class="inline-block px-8 py-3 rounded-full bg-blue-600 hover:bg-blue-700 text-white font-bold transition">Log In Sekarang</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</section>
@endsection
