<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth snap-y snap-mandatory h-screen overflow-y-scroll overflow-x-hidden">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'EfhaNet') - PT Efha Sejahtera Bersama</title>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Outfit', sans-serif; }
            .glass {
                background: rgba(255, 255, 255, 0.8);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(0, 0, 0, 0.05);
            }
            .hero-gradient {
                background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);
            }
            /* Hide scrollbar for Chrome, Safari and Opera */
            html::-webkit-scrollbar {
                display: none;
            }
            /* Hide scrollbar for IE, Edge and Firefox */
            html {
                -ms-overflow-style: none;  /* IE and Edge */
                scrollbar-width: none;  /* Firefox */
            }
            /* Section Animations */
            .snap-section .animate-on-scroll {
                opacity: 0;
                transform: translateY(30px);
                transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .snap-section.is-visible .animate-on-scroll {
                opacity: 1;
                transform: translateY(0);
            }
            .snap-section.is-visible .delay-100 { transition-delay: 100ms; }
            .snap-section.is-visible .delay-200 { transition-delay: 200ms; }
            .snap-section.is-visible .delay-300 { transition-delay: 300ms; }
        </style>
    </head>
    <body class="antialiased bg-white text-slate-900" x-data="{ sidebarOpen: false }">
        <!-- Header -->
        <header class="fixed top-0 left-0 right-0 z-40 glass border-b border-slate-200 px-6 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-2 md:space-x-4 z-10">
                <button 
                    @click="sidebarOpen = true"
                    class="p-2 rounded-xl hover:bg-slate-100 transition text-blue-600"
                >
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                </button>

                <a href="{{ route('welcome') }}" class="p-2 rounded-xl hover:bg-slate-100 transition text-slate-500 group border-l border-slate-200 pl-2 md:pl-4" title="Kembali ke Beranda">
                    <svg class="w-6 h-6 group-hover:text-blue-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                </a>

                <div class="text-2xl font-black bg-clip-text text-transparent bg-gradient-to-r from-blue-700 to-indigo-700 hidden sm:block">
                    <a href="{{ route('welcome') }}">EfhaNet</a>
                </div>
            </div>

            <!-- Desktop Navigation Removed -->

            <!-- Fast Auth Links (Top Right) -->
            <div class="flex items-center space-x-6 z-10">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-6 py-2 rounded-xl bg-blue-600 text-white text-sm font-black hover:bg-blue-700 transition shadow-lg shadow-blue-500/20">
                            Dashboard Saya
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-slate-900 hover:text-blue-600 transition text-sm font-black uppercase tracking-wider">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-8 py-3 rounded-xl bg-slate-900 text-white hover:bg-blue-600 transition text-xs font-black uppercase tracking-widest shadow-xl">Register</a>
                        @endif
                    @endauth
                @endif
            </div>
        </header>

        <!-- Sidebar Backdrop -->
        <div 
            x-show="sidebarOpen" 
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-sm"
            @click="sidebarOpen = false"
        ></div>

        <aside 
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed top-0 left-0 z-[60] w-72 h-screen transition-transform duration-300 transform glass border-r border-white/10"
        >
            <div class="flex flex-col h-full px-6 py-8 overflow-y-auto">
                <div class="flex justify-between items-center mb-12">
                    <div class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-indigo-400">
                        EfhaNet
                    </div>
                    <button @click="sidebarOpen = false" class="text-slate-400 hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Navigation Links -->
                <div class="flex-1 space-y-4">
                    <div class="text-xs font-bold text-slate-800 uppercase tracking-widest mb-4 px-4">Menu Utama</div>
                    
                    <a href="{{ route('welcome') }}" class="flex items-center space-x-4 p-4 rounded-2xl transition hover:bg-slate-50 {{ request()->routeIs('welcome') ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'text-slate-600 hover:text-blue-600' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span class="font-semibold">Beranda</span>
                    </a>
                    <a href="{{ route('profil') }}" class="flex items-center space-x-4 p-4 rounded-2xl transition hover:bg-slate-50 {{ request()->routeIs('profil') ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'text-slate-600 hover:text-blue-600' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span class="font-semibold">Profil</span>
                    </a>
                    <a href="{{ route('layanan') }}" class="flex items-center space-x-4 p-4 rounded-2xl transition hover:bg-slate-50 {{ request()->routeIs('layanan') ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'text-slate-600 hover:text-blue-600' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                        <span class="font-semibold">Layanan</span>
                    </a>
                    <a href="{{ route('kontak') }}" class="flex items-center space-x-4 p-4 rounded-2xl transition hover:bg-slate-50 {{ request()->routeIs('kontak') ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'text-slate-600 hover:text-blue-600' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span class="font-semibold">Kontak</span>
                    </a>

                    <div class="pt-4 mt-4 border-t border-slate-200">
                        <div class="text-xs font-bold text-slate-800 uppercase tracking-widest mb-4 px-4">Akses Akun</div>
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="flex items-center space-x-4 p-4 rounded-2xl transition hover:bg-blue-50 bg-blue-50 text-blue-700 border border-blue-200">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                                    <span class="font-bold">Dashboard Saya</span>
                                </a>

                                <div class="text-xs font-bold text-slate-800 uppercase tracking-widest mt-8 mb-4 px-4">Layanan & Keuangan</div>
                                <a href="{{ route('subscriptions.index') }}" class="flex items-center space-x-4 p-4 rounded-2xl transition hover:bg-slate-50 {{ request()->routeIs('subscriptions.index') ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'text-slate-600 hover:text-blue-600' }}">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    <span class="font-bold">Langganan Saya</span>
                                </a>
                                <a href="{{ route('payments.index') }}" class="flex items-center space-x-4 p-4 rounded-2xl transition hover:bg-slate-50 {{ request()->routeIs('payments.index') ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'text-slate-600 hover:text-blue-600' }}">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    <span class="font-bold">Riwayat Pembayaran</span>
                                </a>
                            @endauth
                        @endif
                    </div>
                </div>

                <!-- User Section Footer -->
                @auth
                    <div class="mt-auto pt-8 border-t border-slate-200">
                        <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 mb-6 px-4 hover:bg-slate-50 p-2 rounded-2xl transition group">
                            <div class="w-10 h-10 rounded-full bg-blue-100 border border-blue-200 flex items-center justify-center text-blue-700 font-bold group-hover:scale-110 transition flex-shrink-0">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div class="flex-1 overflow-hidden">
                                <div class="text-sm font-bold text-slate-900 truncate group-hover:text-blue-700 transition">{{ Auth::user()->name }}</div>
                                <div class="text-xs text-slate-500 truncate">{{ Auth::user()->role }}</div>
                            </div>
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center space-x-4 w-full p-4 rounded-2xl text-red-600 hover:bg-red-50 hover:text-red-700 transition group">
                                <svg class="w-6 h-6 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                <span class="font-bold">Keluar</span>
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </aside>

        <!-- Main Content Area -->
        <main>
            @yield('content')
        </main>

        <!-- Navigation Dots Container -->
        <div id="section-dots" class="fixed right-6 top-1/2 transform -translate-y-1/2 z-50 flex flex-col space-y-4">
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const sections = document.querySelectorAll('.snap-section');
                const dotsContainer = document.getElementById('section-dots');
                
                if (sections.length > 0) {
                    sections.forEach((section, index) => {
                        // Create dot
                        const dot = document.createElement('button');
                        dot.className = 'w-3 h-3 rounded-full bg-slate-300 transition-all duration-300 hover:bg-blue-600 focus:outline-none';
                        dot.setAttribute('aria-label', 'Scroll to section ' + (index + 1));
                        
                        // Click to scroll
                        dot.addEventListener('click', () => {
                            section.scrollIntoView({ behavior: 'smooth' });
                        });
                        
                        dotsContainer.appendChild(dot);
                    });

                    // Update active dot on scroll
                    const dots = dotsContainer.querySelectorAll('button');
                    const observerOptions = {
                        root: null,
                        rootMargin: '0px',
                        threshold: 0.5 // trigger when 50% of the section is visible
                    };

                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                // Find index of intersecting section
                                const index = Array.from(sections).indexOf(entry.target);
                                // Reset all dots
                                dots.forEach(d => {
                                    d.classList.remove('bg-blue-600', 'scale-125');
                                    d.classList.add('bg-slate-300');
                                });
                                // Highlight active dot
                                if (dots[index]) {
                                    dots[index].classList.remove('bg-slate-300');
                                    dots[index].classList.add('bg-blue-600', 'scale-125');
                                }
                                
                                // Add visible class for animation
                                entry.target.classList.add('is-visible');
                            } else {
                                // Remove visible class when out of view so it animates again when scrolled back
                                entry.target.classList.remove('is-visible');
                            }
                        });
                    }, observerOptions);

                    sections.forEach(section => observer.observe(section));
                }
            });
        </script>
    </body>
</html>
