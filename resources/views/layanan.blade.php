@extends('layouts.landing')

@section('title', 'Layanan Kami')

@section('content')
<section class="snap-section snap-start snap-always h-screen w-full hero-gradient flex flex-col justify-center">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h1 class="animate-on-scroll text-5xl md:text-7xl font-bold mb-6 text-slate-900">PT Efha Sejahtera Bersama</h1>
        <p class="animate-on-scroll delay-100 text-slate-600 text-xl max-w-2xl mx-auto">
            Solusi infrastruktur jaringan terintegrasi untuk mendukung pertumbuhan bisnis dan digitalisasi hunian Anda.
        </p>
    </div>
</section>

<section class="snap-section snap-start snap-always h-screen w-full bg-white flex flex-col justify-center">
    <div class="max-w-7xl mx-auto px-6 w-full">
        <div class="grid md:grid-cols-3 gap-10">
            @foreach($services as $index => $service)
            <div class="animate-on-scroll p-8 rounded-[2.5rem] glass border border-blue-500/20 flex flex-col justify-between group hover:border-blue-500/50 transition-all duration-300 delay-{{ ($index % 3 + 1) * 100 }}">
                <div>
                    <div class="w-16 h-16 bg-blue-100 rounded-2xl mb-8 flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-all">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-slate-900">{{ $service->name }}</h3>
                    <p class="text-slate-600 mb-8 leading-relaxed">{{ $service->description }}</p>
                </div>
                <div>
                    <div class="text-blue-600 font-bold text-2xl mb-8">Rp {{ number_format($service->price, 0, ',', '.') }}</div>
                    @auth
                        <a href="{{ route('dashboard') }}?service_id={{ $service->id }}" class="block text-center w-full py-4 rounded-2xl bg-blue-600 hover:bg-blue-700 transition font-bold shadow-lg shadow-blue-500/20 text-white">Pesan Sekarang</a>
                    @else
                        <a href="{{ route('login') }}" class="block text-center w-full py-4 rounded-2xl border border-blue-600 text-blue-600 hover:bg-blue-50 transition font-bold">Log in untuk Memesan</a>
                    @endauth
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="snap-section snap-start snap-always h-screen w-full bg-white flex flex-col justify-center">
    <div class="max-w-7xl mx-auto px-6 w-full">
        <div class="animate-on-scroll p-12 rounded-[3.5rem] bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-100 text-center">
            <h2 class="text-3xl font-bold mb-6 text-slate-900">Butuh Solusi Kustom?</h2>
            <p class="text-slate-600 max-w-2xl mx-auto mb-10">
                Hubungi tim teknis kami untuk merancang infrastruktur jaringan yang khusus disesuaikan dengan kebutuhan gedung atau perusahaan Anda.
            </p>
            <a href="{{ route('kontak') }}" class="px-10 py-4 rounded-full bg-blue-600 text-white font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-500/30">Konsultasi Gratis</a>
        </div>
    </div>
</section>
@endsection
