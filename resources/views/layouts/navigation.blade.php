<aside 
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed top-0 left-0 z-[60] w-72 h-screen transition-transform duration-300 transform glass border-r border-slate-200"
>
    <div class="flex flex-col h-full px-6 py-8 overflow-y-auto">
        <!-- Logo & Close -->
        <div class="flex justify-between items-center mb-12">
            <div class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-indigo-600">
                <a href="/">EfhaNet</a>
            </div>
            <button @click="sidebarOpen = false" class="text-slate-400 hover:text-slate-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Navigation Links -->
        <div class="flex-1 space-y-4">
            <div class="text-xs font-black text-slate-900 uppercase tracking-widest mb-4 px-4 border-b border-slate-100 pb-2">Menu Utama</div>
            
            <a href="{{ route('welcome') }}" class="flex items-center space-x-4 p-4 rounded-2xl transition hover:bg-slate-100 text-slate-900 group">
                <svg class="w-6 h-6 text-slate-800 group-hover:text-blue-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span class="font-semibold text-[15px]">Beranda</span>
            </a>
            <a href="{{ route('profil') }}" class="flex items-center space-x-4 p-4 rounded-2xl transition hover:bg-slate-100 text-slate-900 group">
                <svg class="w-6 h-6 text-slate-800 group-hover:text-blue-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span class="font-semibold text-[15px]">Profil</span>
            </a>
            <a href="{{ route('layanan') }}" class="flex items-center space-x-4 p-4 rounded-2xl transition hover:bg-slate-100 text-slate-900 group">
                <svg class="w-6 h-6 text-slate-800 group-hover:text-blue-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                <span class="font-semibold text-[15px]">Layanan</span>
            </a>
            <a href="{{ route('kontak') }}" class="flex items-center space-x-4 p-4 rounded-2xl transition hover:bg-slate-100 text-slate-900 group">
                <svg class="w-6 h-6 text-slate-800 group-hover:text-blue-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <span class="font-semibold text-[15px]">Kontak</span>
            </a>

            <div class="pt-6 mt-6 border-t border-slate-200">
                <div class="text-xs font-black text-slate-900 uppercase tracking-widest mb-4 px-4 border-b border-slate-100 pb-2">Panel Kontrol</div>
                @auth
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-4 p-4 rounded-2xl transition hover:bg-slate-100 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-lg' : 'text-slate-900' }} group">
                            <svg class="w-6 h-6 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-800 group-hover:text-blue-600' }} transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            <span class="font-semibold text-[15px]">Admin Panel</span>
                        </a>
                        <a href="{{ route('admin.payments.index') }}" class="flex items-center space-x-4 p-4 rounded-2xl transition hover:bg-slate-100 {{ request()->routeIs('admin.payments.index') ? 'bg-blue-600 text-white shadow-lg' : 'text-slate-900' }} group">
                            <svg class="w-6 h-6 {{ request()->routeIs('admin.payments.index') ? 'text-white' : 'text-slate-800 group-hover:text-blue-600' }} transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <span class="font-semibold text-[15px]">Manajemen Pembayaran</span>
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="flex items-center space-x-4 p-4 rounded-2xl transition hover:bg-slate-100 {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-lg' : 'text-slate-900' }} group">
                            <svg class="w-6 h-6 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-800 group-hover:text-blue-600' }} transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                            <span class="font-semibold text-[15px]">Dashboard Klien</span>
                        </a>
                    @endif

                    @if(Auth::user()->role === 'client')
                    <div class="text-xs font-black text-slate-900 uppercase tracking-widest mt-8 mb-4 px-4 border-b border-slate-100 pb-2">Layanan & Keuangan</div>
                    <a href="{{ route('subscriptions.index') }}" class="flex items-center space-x-4 p-4 rounded-2xl transition hover:bg-slate-100 {{ request()->routeIs('subscriptions.index') ? 'bg-blue-600 text-white shadow-lg' : 'text-slate-900' }} group">
                        <svg class="w-6 h-6 {{ request()->routeIs('subscriptions.index') ? 'text-white' : 'text-slate-800 group-hover:text-blue-600' }} transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <span class="font-semibold text-[15px]">Langganan Saya</span>
                    </a>
                    <a href="{{ route('payments.index') }}" class="flex items-center space-x-4 p-4 rounded-2xl transition hover:bg-slate-100 {{ request()->routeIs('payments.index') ? 'bg-blue-600 text-white shadow-lg' : 'text-slate-900' }} group">
                        <svg class="w-6 h-6 {{ request()->routeIs('payments.index') ? 'text-white' : 'text-slate-800 group-hover:text-blue-600' }} transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span class="font-semibold text-[15px]">Riwayat Pembayaran</span>
                    </a>
                    @endif
                @endauth
            </div>
        </div>

        <!-- User Section Footer -->
        @auth
        <div class="mt-auto pt-8 border-t border-slate-200">
            <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 mb-6 px-4 hover:bg-slate-50 p-2 rounded-2xl transition group">
                <div class="w-12 h-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center font-black text-xl shadow-lg flex-shrink-0">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="flex-1 overflow-hidden">
                    <div class="text-base font-black text-slate-900 truncate group-hover:text-blue-600 transition">{{ Auth::user()->name }}</div>
                    <div class="text-xs font-bold text-slate-500 uppercase tracking-tighter">{{ Auth::user()->role }}</div>
                </div>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center space-x-4 w-full p-4 rounded-2xl text-red-600 hover:bg-red-50 transition group">
                    <svg class="w-6 h-6 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span class="font-semibold text-[15px]">Keluar</span>
                </button>
            </form>
        </div>
        @endauth
    </div>
</aside>
