@extends('layouts.landing')

@section('title', 'Profil Perusahaan')

@section('content')
<section class="snap-section snap-start snap-always h-screen w-full hero-gradient flex flex-col justify-center">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h1 class="animate-on-scroll text-5xl md:text-7xl font-bold mb-6 text-slate-900">PT Efha Sejahtera Bersama</h1>
        <p class="animate-on-scroll delay-100 text-slate-600 text-xl max-w-2xl mx-auto">
            Membangun masa depan digital Indonesia melalui infrastruktur telekomunikasi yang handal dan inovatif.
        </p>
    </div>
</section>

<section class="snap-section snap-start snap-always h-screen w-full bg-white flex flex-col justify-center">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-16 items-center mb-24">
            <div class="animate-on-scroll">
                <h2 class="text-3xl font-bold mb-6 text-blue-600">Siapa Kami?</h2>
                <p class="text-slate-600 leading-relaxed mb-6">
                    PT Efha Sejahtera Bersama (EfhaNet) adalah perusahaan yang bergerak di bidang infrastruktur teknologi informasi dan telekomunikasi. Kami berdedikasi untuk menyediakan solusi konektivitas terbaik bagi sektor bisnis maupun residensial.
                </p>
                <p class="text-slate-600 leading-relaxed">
                    Dengan dukungan teknisi ahli dan peralatan modern, kami memastikan setiap instalasi jaringan memenuhi standar internasional, memberikan kecepatan dan stabilitas yang Anda butuhkan.
                </p>
            </div>
            <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?auto=format&fit=crop&q=80&w=800" class="animate-on-scroll delay-200 rounded-3xl shadow-2xl border border-white/10" alt="Office Professional">
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="animate-on-scroll delay-100 p-8 rounded-3xl glass">
                <div class="w-12 h-12 bg-blue-500 rounded-xl mb-6 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h3 class="text-xl font-bold mb-4 text-slate-900">Visi</h3>
                <p class="text-slate-600">Menjadi pemimpin pasar dalam solusi infrastruktur digital yang berkelanjutan dan terpercaya.</p>
            </div>
            <div class="animate-on-scroll delay-200 p-8 rounded-3xl glass">
                <div class="w-12 h-12 bg-indigo-500 rounded-xl mb-6 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <h3 class="text-xl font-bold mb-4 text-slate-900">Tim Ahli</h3>
                <p class="text-slate-600">Dikawal oleh tenaga profesional bersertifikasi yang siap memberikan hasil terbaik.</p>
            </div>
            <div class="animate-on-scroll delay-300 p-8 rounded-3xl glass">
                <div class="w-12 h-12 bg-purple-500 rounded-xl mb-6 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.040L3 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622l-.382-3.040z"/></svg>
                </div>
                <h3 class="text-xl font-bold mb-4 text-slate-900">Kualitas</h3>
                <p class="text-slate-600">Memberikan jaminan kualitas terbaik untuk setiap proyek yang kami tangani.</p>
            </div>
        </div>
    </div>
</section>
@endsection
