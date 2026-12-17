@props([
    'user',
    'activeNav' => 'dashboard',
    'pageTitle' => 'Portal Pelamar',
])

@php
    $navItems = [
        [
            'key' => 'dashboard',
            'label' => 'Dashboard',
            'href' => route('pelamar.dashboard'),
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
        ],
        [
            'key' => 'history',
            'label' => 'Riwayat Lamaran',
            'href' => route('pelamar.history'),
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        ],
        [
            'key' => 'apply',
            'label' => 'Lamar Pekerjaan',
            'href' => route('lamar.form'),
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>',
        ],
        [
            'key' => 'profile',
            'label' => 'Profil Saya',
            'href' => route('pelamar.profile'),
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>',
        ],
    ];
@endphp

<div class="min-h-screen bg-slate-50 flex font-sans text-slate-900" x-data="{ sidebarOpen: false, userMenu: false }">

    {{-- Mobile Backdrop --}}
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
        class="fixed inset-0 bg-slate-900/40 backdrop-blur-[1px] z-40 lg:hidden"></div>

    {{-- Desktop Fixed Sidebar + Mobile Slide-over Drawer --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200 flex flex-col transition-transform duration-200 ease-out">

        {{-- Brand Logo --}}
        <div class="h-16 px-5 border-b border-slate-200 flex items-center justify-between shrink-0">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 focus:outline-none">
                <img src="{{ asset('images/logo.png') }}" alt="PT Indostorage Solusi Teknologi" class="h-8">
            </a>
            <button type="button" @click="sidebarOpen = false"
                class="lg:hidden p-1.5 rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-800"
                aria-label="Tutup menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Candidate Identity Card --}}
        <div class="px-4 py-4 border-b border-slate-100">
            <div class="flex items-center gap-3 p-2.5 rounded-xl bg-slate-50 border border-slate-200/70">
                <div class="w-9 h-9 rounded-full bg-[#CC0000] text-white flex items-center justify-center font-bold text-xs shrink-0">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold text-slate-900 truncate">{{ $user->name }}</p>
                    <p class="text-[11px] text-slate-500 truncate">{{ $user->email }}</p>
                </div>
            </div>
        </div>

        {{-- Sidebar Navigation Links --}}
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-400">Portal Pelamar</p>
            @foreach($navItems as $item)
                @php
                    $isActive = ($activeNav === $item['key']);
                @endphp
                <a href="{{ $item['href'] }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition {{ $isActive ? 'bg-red-50 text-[#CC0000] font-semibold border border-red-100' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 font-medium' }}">
                    <svg class="w-4 h-4 shrink-0 {{ $isActive ? 'text-[#CC0000]' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        {!! $item['icon'] !!}
                    </svg>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach

            <div class="pt-4 mt-4 border-t border-slate-100">
                <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-400">Pintasan</p>
                <a href="{{ route('home') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition">
                    <svg class="w-4 h-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                    <span>Beranda Perusahaan</span>
                </a>
            </div>
        </nav>

        {{-- Logout Button at Bottom --}}
        <div class="p-3 border-t border-slate-200 shrink-0">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-[#CC0000] hover:bg-red-50 transition text-left">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>Keluar (Logout)</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Right Content Wrapper --}}
    <div class="flex-1 lg:pl-64 flex flex-col min-w-0 min-h-screen">

        {{-- Sticky Top Navbar --}}
        <header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-xs">
            <div class="px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" @click="sidebarOpen = true"
                        class="lg:hidden p-2 -ml-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 focus:outline-none"
                        aria-label="Buka menu navigasi">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h2 class="text-sm sm:text-base font-bold text-slate-900 truncate">{{ $pageTitle }}</h2>
                </div>

                {{-- User Avatar Dropdown --}}
                <div class="flex items-center gap-4">
                    <div class="relative">
                        <button type="button" @click="userMenu = !userMenu" @click.away="userMenu = false"
                            class="flex items-center gap-2 p-1.5 rounded-lg hover:bg-slate-100 transition focus:outline-none focus:ring-2 focus:ring-slate-300">
                            <div class="w-8 h-8 rounded-full bg-[#CC0000] text-white flex items-center justify-center font-medium text-xs">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <span class="hidden sm:inline-block text-xs font-semibold text-slate-800 max-w-[130px] truncate">
                                {{ $user->name }}
                            </span>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div x-show="userMenu" x-cloak
                            class="absolute right-0 mt-2 w-56 bg-white border border-slate-200 rounded-xl shadow-lg py-1.5 z-50 text-xs">
                            <div class="px-4 py-2 border-b border-slate-100">
                                <p class="font-semibold text-slate-900 truncate">{{ $user->name }}</p>
                                <p class="text-slate-500 text-[11px] truncate mt-0.5">{{ $user->email }}</p>
                            </div>
                            <a href="{{ route('pelamar.dashboard') }}" class="block px-4 py-2 text-slate-700 hover:bg-slate-50">Dashboard</a>
                            <a href="{{ route('pelamar.history') }}" class="block px-4 py-2 text-slate-700 hover:bg-slate-50">Riwayat Lamaran</a>
                            <a href="{{ route('pelamar.profile') }}" class="block px-4 py-2 text-slate-700 hover:bg-slate-50">Pengaturan Profil &amp; Password</a>
                            <div class="border-t border-slate-100 my-1"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-[#CC0000] hover:bg-red-50 font-semibold transition">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Main Body --}}
        <main class="flex-1 w-full max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-7 space-y-6">
            {{ $slot }}
        </main>

        {{-- Footer --}}
        <footer class="bg-white border-t border-slate-200 py-5 mt-auto">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} PT Indostorage Solusi Teknologi. Seluruh hak cipta dilindungi.</p>
                <p>Portal Kandidat &amp; Sistem Rekrutmen</p>
            </div>
        </footer>
    </div>

</div>
