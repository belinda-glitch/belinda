@extends('layouts.landing')

@section('content')
<!-- Hero Section -->
<section class="snap-section snap-start snap-always h-screen w-full relative flex flex-col justify-center overflow-hidden bg-white">
    <!-- Background Decoration -->
    <div class="absolute top-0 right-0 w-1/2 h-full bg-blue-50/50 skew-x-12 transform origin-top translate-x-32 z-0"></div>
    <div class="absolute bottom-0 left-0 w-64 h-64 bg-indigo-50 rounded-full blur-3xl -translate-x-32 translate-y-32 z-0"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 w-full py-24 text-center">
        <div class="max-w-4xl mx-auto">
            
            <h1 class="animate-on-scroll text-6xl md:text-8xl font-black leading-[1.1] mb-10 text-slate-900 tracking-tight">
                PT Efha <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-700 to-indigo-700">Sejahtera</span> Bersama
            </h1>
            
            <p class="animate-on-scroll delay-100 text-slate-800 text-xl md:text-2xl mb-14 max-w-3xl mx-auto leading-relaxed font-bold">
                Kami menghadirkan layanan telekomunikasi terintegrasi dan solusi infrastruktur jaringan cerdas untuk mendesain masa depan transformasi digital bisnis Anda.
            </p>
            
            <div class="animate-on-scroll delay-200 flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-8">
                <a href="{{ route('layanan') }}" class="group relative px-12 py-5 rounded-[2rem] bg-blue-700 text-white font-black transition overflow-hidden shadow-2xl shadow-blue-900/30 w-full sm:w-auto text-center text-lg">
                    <span class="relative flex items-center justify-center space-x-2">
                        <span>Lihat Layanan</span>
                        <svg class="w-6 h-6 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </span>
                </a>
                <a href="{{ route('profil') }}" class="group px-12 py-5 rounded-[2rem] bg-white border-2 border-slate-200 hover:border-blue-600 text-slate-900 font-black transition w-full sm:w-auto text-center shadow-md text-lg">
                    <span class="flex items-center justify-center space-x-2">
                        <span>Tentang Kami</span>
                        <svg class="w-6 h-6 opacity-60 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Quick Info Section -->
<section class="snap-section snap-start snap-always h-screen w-full flex flex-col justify-center bg-slate-50">
    <div class="max-w-7xl mx-auto px-6 text-center w-full">
        <h2 class="animate-on-scroll text-4xl font-bold mb-4 text-slate-950">Mengapa Memilih Kami?</h2>
        <p class="animate-on-scroll delay-100 text-slate-900 mb-20 max-w-2xl mx-auto font-bold">Solusi infrastruktur jaringan terbaik untuk mendukung pertumbuhan bisnis Anda.</p>
        
        <div class="grid md:grid-cols-3 gap-8">
            <div class="animate-on-scroll delay-100 p-12 rounded-[3rem] bg-white border border-slate-300 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300">
                <div class="w-16 h-16 bg-blue-900 rounded-2xl flex items-center justify-center text-white mb-8 mx-auto">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h3 class="text-xl font-bold mb-4 text-slate-950">Teknologi Terbaru</h3>
                <p class="text-slate-900 leading-relaxed font-bold">Kami menggunakan peralatan dan teknologi infrastruktur terkini untuk menjamin kualitas jaringan.</p>
            </div>
            <div class="animate-on-scroll delay-200 p-12 rounded-[3rem] bg-white border border-slate-300 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300">
                <div class="w-16 h-16 bg-indigo-900 rounded-2xl flex items-center justify-center text-white mb-8 mx-auto">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h3 class="text-xl font-bold mb-4 text-slate-950">Solusi Terpercaya</h3>
                <p class="text-slate-900 leading-relaxed font-bold">Pengalaman bertahun-tahun dalam menangani proyek infrastruktur skala besar.</p>
            </div>
            <div class="animate-on-scroll delay-300 p-12 rounded-[3rem] bg-white border border-slate-300 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300">
                <div class="w-16 h-16 bg-emerald-900 rounded-2xl flex items-center justify-center text-white mb-8 mx-auto">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-xl font-bold mb-4 text-slate-950">Layanan 24/7</h3>
                <p class="text-slate-900 leading-relaxed font-bold">Tim bantuan teknis kami siap memberikan dukungan teknis kapan pun Anda butuhkan.</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="snap-section snap-start snap-always h-screen w-full flex flex-col justify-center bg-slate-50">
    <div class="max-w-7xl mx-auto px-6 w-full">
        <div class="animate-on-scroll p-16 rounded-[4rem] bg-white flex flex-col md:flex-row items-center justify-between text-center md:text-left shadow-xl border border-slate-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-blue-50 blur-[100px]"></div>
            <div class="relative z-10 mb-8 md:mb-0">
                <h2 class="text-4xl md:text-5xl font-black mb-6 text-slate-900 leading-tight tracking-tight">Siap Memulai<br>Proyek Anda?</h2>
                <p class="text-slate-600 text-xl max-w-md font-bold">Konsultasikan kebutuhan infrastruktur jaringan Anda dengan tim ahli kami sekarang.</p>
            </div>
            <a href="{{ route('layanan') }}" class="relative z-10 px-12 py-5 rounded-[2rem] bg-blue-600 text-white font-black hover:bg-blue-700 transition shadow-xl shadow-blue-500/20 text-lg">Konsultasi Gratis</a>
        </div>
    </div>
</section>
@endsection
