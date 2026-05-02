<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'EfhaNet') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Outfit', sans-serif; }
            .glass {
                background: rgba(255, 255, 255, 0.7);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(0, 0, 0, 0.05);
            }
            .hero-gradient {
                background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);
            }
            /* Make date picker icon visible on light theme */
            input[type="date"]::-webkit-calendar-picker-indicator {
                filter: none;
                cursor: pointer;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-900" x-data="{ sidebarOpen: false }">
        <div class="min-h-screen flex flex-col">
            <header class="fixed top-0 left-0 right-0 z-40 glass border-b border-slate-200 px-6 py-4 flex items-center relative">
                <div class="flex items-center space-x-2 md:space-x-4 z-10">
                    <button 
                        @click="sidebarOpen = true"
                        class="p-2 rounded-xl hover:bg-white/5 transition text-blue-400"
                    >
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                    </button>
                    
                    <a href="{{ route('welcome') }}" class="p-2 rounded-xl hover:bg-white/5 transition text-slate-400 group border-l border-white/10 pl-2 md:pl-4" title="Kembali ke Beranda">
                        <svg class="w-6 h-6 group-hover:text-blue-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    </a>

                    <div class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-indigo-400 hidden sm:block">
                        <a href="/">EfhaNet</a>
                    </div>
                </div>

                @isset($header)
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <div class="text-blue-400/80 font-medium text-lg lowercase tracking-wide">
                            {{ $header }}
                        </div>
                    </div>
                @endisset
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

            @include('layouts.navigation')

            <!-- Main Content Area -->
            <div class="flex-1 pt-16 min-h-screen w-full">
                <!-- Page Content -->

                <!-- Page Content -->
                <main class="p-6 md:p-8">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
