<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin Panel'); ?> - PT Indostorage Solusi Teknologi</title>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <!-- Script Pencegah Flash Tema (Immediate Anti-Flicker) -->
    <script>
        (function() {
            try {
                const savedTheme = localStorage.getItem('admin_theme');
                if (savedTheme === 'light') {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.classList.add('light');
                } else {
                    document.documentElement.classList.remove('light');
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    <!-- Tailwind CSS (Local first, CDN fallback) -->
    <script src="<?php echo e(asset('js/tailwindcss.js')); ?>"></script>
    <script>
        if (typeof tailwind === 'undefined') {
            document.write('<script src="https://cdn.tailwindcss.com"><\/script>');
        }
    </script>

    <!-- Alpine.js (Local first, CDN fallback) -->
    <script defer src="<?php echo e(asset('js/alpine.min.js')); ?>"></script>
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            if (typeof Alpine === 'undefined') {
                const s = document.createElement('script');
                s.src = 'https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js';
                s.defer = true;
                document.head.appendChild(s);
            }
        });
    </script>

    <style>
        [x-cloak] { display: none !important; }
        body {
            background-color: #0b0f19;
            color: #cbd5e1;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        .bg-sidebar { background-color: #0d121f; }
        .bg-card { background-color: #131b2e; }
        .bg-card-hover { background-color: #1a243d; }
        .border-panel { border-color: rgba(51, 65, 85, 0.6); }

        /* Scrollbar custom clean */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 0.6);
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(71, 85, 105, 0.6);
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(100, 116, 139, 0.8);
        }

        /* SVG defense */
        svg {
            display: inline-block;
            vertical-align: middle;
            flex-shrink: 0;
        }

        /* ==================== LIGHT MODE OVERRIDES ==================== */
        html.light body {
            background-color: #f8fafc !important;
            color: #1e293b !important;
        }

        /* Sidebar, Cards, Headers, & Main Panels */
        html.light aside,
        html.light .bg-sidebar,
        html.light .bg-card,
        html.light header.bg-sidebar,
        html.light header.border-b,
        html.light [class*="bg-[#1c2233]"],
        html.light [class*="bg-[#141926]"] {
            background-color: #ffffff !important;
        }

        html.light .bg-slate-950 {
            background-color: #f8fafc !important;
        }

        html.light .bg-slate-900,
        html.light [class*="bg-slate-900"] {
            background-color: #ffffff !important;
        }

        html.light [class*="bg-slate-800"]:not(.bg-blue-600):not(.bg-indigo-600):not(.bg-emerald-600):not(.bg-rose-600):not(.bg-red-600) {
            background-color: #f1f5f9 !important;
            color: #334155 !important;
        }

        html.light .hover\:bg-slate-800:hover,
        html.light [class*="hover:bg-slate-800"]:hover,
        html.light [class*="hover:bg-slate-700"]:hover,
        html.light .bg-card-hover:hover {
            background-color: #e2e8f0 !important;
            color: #0f172a !important;
        }

        /* Tables in Light Mode */
        html.light table thead,
        html.light table thead tr,
        html.light table thead th {
            background-color: #f8fafc !important;
            color: #475569 !important;
            border-color: #e2e8f0 !important;
        }
        html.light table tbody tr {
            background-color: #ffffff !important;
        }
        html.light table tbody tr:hover {
            background-color: #f8fafc !important;
        }
        html.light table td {
            border-color: #f1f5f9 !important;
        }

        /* Borders & Dividers */
        html.light [class*="border-slate-"],
        html.light .border-panel,
        html.light [class*="divide-slate-"] > :not([hidden]) ~ :not([hidden]) {
            border-color: #e2e8f0 !important;
        }

        /* Typography */
        html.light .text-white,
        html.light .text-slate-100,
        html.light .text-slate-200 {
            color: #0f172a !important;
        }

        html.light .text-slate-300 {
            color: #334155 !important;
        }

        html.light .text-slate-400 {
            color: #64748b !important;
        }

        html.light .text-slate-500 {
            color: #94a3b8 !important;
        }

        /* Colored Icons & Badges in Light Mode */
        html.light .text-yellow-400 { color: #d97706 !important; }
        html.light .text-blue-400 { color: #2563eb !important; }
        html.light .text-emerald-400 { color: #059669 !important; }
        html.light .text-red-400, html.light .text-rose-400 { color: #dc2626 !important; }
        html.light .text-indigo-400 { color: #4f46e5 !important; }
        html.light .text-purple-400 { color: #7c3aed !important; }
        html.light .text-amber-400 { color: #d97706 !important; }

        /* Solid Color Buttons & Badges (Keep bright white text) */
        html.light .bg-blue-600,
        html.light .bg-blue-600 *,
        html.light .bg-blue-700,
        html.light .bg-blue-700 *,
        html.light .bg-indigo-600,
        html.light .bg-indigo-600 *,
        html.light .bg-red-600,
        html.light .bg-red-600 *,
        html.light .bg-emerald-600,
        html.light .bg-emerald-600 *,
        html.light .bg-amber-600,
        html.light .bg-amber-600 *,
        html.light .bg-rose-600,
        html.light .bg-rose-600 * {
            color: #ffffff !important;
        }

        /* Form Inputs */
        html.light input:not([type="checkbox"]):not([type="radio"]):not([type="submit"]):not([type="button"]),
        html.light select,
        html.light textarea {
            background-color: #ffffff !important;
            border-color: #cbd5e1 !important;
            color: #0f172a !important;
        }

        html.light input:focus,
        html.light select:focus,
        html.light textarea:focus {
            background-color: #ffffff !important;
            border-color: #2563eb !important;
        }

        html.light input::placeholder,
        html.light textarea::placeholder {
            color: #94a3b8 !important;
        }

        /* Preserve Dark Overlays for Drawer and Modals */
        html.light .fixed.inset-0.bg-slate-950\/75,
        html.light .fixed.inset-0.bg-slate-950\/80,
        html.light [class*="bg-black/"],
        html.light [class*="bg-slate-950/"] {
            background-color: rgba(15, 23, 42, 0.65) !important;
        }

        /* Light Scrollbar */
        html.light ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        html.light ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        html.light ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body class="font-sans text-sm antialiased" 
      x-data="{ 
          sidebarOpen: false,
          darkMode: localStorage.getItem('admin_theme') !== 'light',
          toggleTheme() {
              this.darkMode = !this.darkMode;
              if (this.darkMode) {
                  document.documentElement.classList.remove('light');
                  document.documentElement.classList.add('dark');
                  localStorage.setItem('admin_theme', 'dark');
              } else {
                  document.documentElement.classList.remove('dark');
                  document.documentElement.classList.add('light');
                  localStorage.setItem('admin_theme', 'light');
              }
          }
      }">

    <!-- Mobile Drawer Overlay -->
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
        x-transition:enter="transition-opacity ease-linear duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-slate-950/75 backdrop-blur-xs z-40 lg:hidden"></div>

    <div class="flex h-screen overflow-hidden">

        <!-- Sidebar Navigation -->
        <aside :class="sidebarOpen ? 'translate-x-0 shadow-2xl' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 w-64 bg-sidebar flex flex-col border-r border-slate-800 z-50 transition-transform duration-200 ease-in-out lg:translate-x-0 lg:static lg:z-auto shrink-0 shadow-sm">

            <!-- Brand Header -->
            <div class="h-16 px-5 border-b border-slate-800 flex items-center justify-between shrink-0">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center text-white font-bold text-sm shadow-sm">
                        IS
                    </div>
                    <div>
                        <span class="text-white font-semibold text-sm tracking-tight block">Indostorage</span>
                        <span class="text-[10px] text-slate-400 font-medium tracking-wide uppercase block">Admin Panel</span>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white p-1 rounded-md hover:bg-slate-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Navigation Links (Structured, Logical Order) -->
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">

                <!-- 1. DASHBOARD (Top Priority) -->
                <a href="<?php echo e(route('admin.dashboard')); ?>" 
                    class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium transition <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/70'); ?>">
                    <svg class="w-4 h-4 <?php echo e(request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <!-- SECTION: LAYANAN & REKRUTMEN -->
                <div class="pt-4 pb-1 px-3">
                    <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Operasional</p>
                </div>

                <!-- 2. KELOLA LAMARAN -->
                <a href="<?php echo e(route('admin.applications.index')); ?>" 
                    class="flex items-center justify-between px-3 py-2 rounded-lg text-xs font-medium transition <?php echo e(request()->routeIs('admin.applications.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/70'); ?>">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 <?php echo e(request()->routeIs('admin.applications.*') ? 'text-white' : 'text-slate-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Kelola Lamaran</span>
                    </div>
                </a>

                <!-- 3. KONSULTASI -->
                <a href="<?php echo e(route('admin.consultations.index')); ?>" 
                    class="flex items-center justify-between px-3 py-2 rounded-lg text-xs font-medium transition <?php echo e(request()->routeIs('admin.consultations.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/70'); ?>">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 <?php echo e(request()->routeIs('admin.consultations.*') ? 'text-white' : 'text-slate-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Konsultasi Bisnis</span>
                    </div>
                </a>

                <!-- 4. PESAN KONTAK -->
                <a href="<?php echo e(route('admin.messages.index')); ?>" 
                    class="flex items-center justify-between px-3 py-2 rounded-lg text-xs font-medium transition <?php echo e(request()->routeIs('admin.messages.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/70'); ?>">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 <?php echo e(request()->routeIs('admin.messages.*') ? 'text-white' : 'text-slate-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span>Pesan Masuk</span>
                    </div>
                </a>

                <!-- SECTION: LAPORAN -->
                <div class="pt-4 pb-1 px-3">
                    <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Rekapitulasi</p>
                </div>

                <!-- 5. DOKUMENTASI & LAPORAN -->
                <a href="<?php echo e(route('admin.reports.index')); ?>" 
                    class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium transition <?php echo e(request()->routeIs('admin.reports.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/70'); ?>">
                    <svg class="w-4 h-4 <?php echo e(request()->routeIs('admin.reports.*') ? 'text-white' : 'text-slate-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Dokumentasi &amp; Laporan</span>
                </a>

                <!-- SECTION: PENGATURAN -->
                <div class="pt-4 pb-1 px-3">
                    <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Konfigurasi</p>
                </div>

                <!-- 6. PENGATURAN REKRUTMEN -->
                <a href="<?php echo e(route('admin.recruitment_settings.index')); ?>" 
                    class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium transition <?php echo e(request()->routeIs('admin.recruitment_settings.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/70'); ?>">
                    <svg class="w-4 h-4 <?php echo e(request()->routeIs('admin.recruitment_settings.*') ? 'text-white' : 'text-slate-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                    </svg>
                    <span>Pengaturan Rekrutmen</span>
                </a>

                <!-- 7. PENGATURAN SMTP -->
                <a href="<?php echo e(route('admin.smtp.index')); ?>" 
                    class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium transition <?php echo e(request()->routeIs('admin.smtp.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800/70'); ?>">
                    <svg class="w-4 h-4 <?php echo e(request()->routeIs('admin.smtp.*') ? 'text-white' : 'text-slate-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Server SMTP</span>
                </a>

            </nav>

            <!-- Mode Switcher (Light / Dark Mode Toggle) -->
            <div class="px-3 py-2 border-t border-slate-800 shrink-0">
                <button type="button" @click="toggleTheme()" 
                    class="flex items-center justify-between w-full px-3 py-2.5 rounded-lg text-xs font-medium bg-slate-900/60 hover:bg-slate-800/80 border border-slate-800 text-slate-300 hover:text-white transition group cursor-pointer shadow-xs">
                    <div class="flex items-center gap-2.5">
                        <template x-if="darkMode">
                            <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </template>
                        <template x-if="!darkMode">
                            <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                            </svg>
                        </template>
                        <span x-text="darkMode ? 'Mode Gelap' : 'Mode Terang'" class="font-medium"></span>
                    </div>

                    <!-- Switch Capsule Indicator -->
                    <div class="w-8 h-4 rounded-full p-0.5 transition-colors duration-200 ease-in-out relative flex items-center"
                        :class="darkMode ? 'bg-slate-700' : 'bg-blue-600'">
                        <div class="w-3 h-3 rounded-full bg-white transition-transform duration-200 ease-in-out transform shadow-xs"
                            :class="darkMode ? 'translate-x-0' : 'translate-x-4'"></div>
                    </div>
                </button>
            </div>

            <!-- User Footer & Logout -->
            <div class="p-3 border-t border-slate-800 shrink-0">
                <div class="px-3 py-2 rounded-lg bg-slate-900/60 border border-slate-800/80 mb-2">
                    <p class="text-xs font-medium text-slate-200 truncate"><?php echo e(auth()->guard('admin')->user()?->name ?? 'Administrator'); ?></p>
                    <p class="text-[11px] text-slate-400 truncate"><?php echo e(auth()->guard('admin')->user()?->email ?? 'admin@indostorage.co.id'); ?></p>
                </div>
                <form action="<?php echo e(route('admin.logout')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" 
                        class="flex items-center justify-center gap-2 w-full px-3 py-2 text-xs font-medium text-slate-400 hover:text-rose-400 hover:bg-rose-950/20 border border-transparent hover:border-rose-900/40 rounded-lg transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Keluar Sistem</span>
                    </button>
                </form>
            </div>

        </aside>

        <!-- Main Layout Container -->
        <div class="flex-1 flex flex-col h-full min-w-0 overflow-hidden bg-slate-950">

            <!-- Mobile Top Header Bar -->
            <header class="lg:hidden h-14 px-4 bg-sidebar border-b border-slate-800 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true" class="text-slate-300 hover:text-white p-1.5 rounded-lg hover:bg-slate-800 focus:outline-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <span class="text-white font-semibold text-sm">PT Indostorage</span>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" @click="toggleTheme()" class="p-1.5 text-slate-400 hover:text-white rounded-lg hover:bg-slate-800 transition" :title="darkMode ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap'">
                        <template x-if="darkMode">
                            <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </template>
                        <template x-if="!darkMode">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                            </svg>
                        </template>
                    </button>
                    <div class="text-xs text-slate-400">Admin Panel</div>
                </div>
            </header>

            <!-- Page Content Injection -->
            <main class="flex-1 flex flex-col h-full overflow-hidden min-w-0">
                <?php echo $__env->yieldContent('content'); ?>
            </main>

        </div>

    </div>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\laragon\www\Companny-Profile\resources\views/layouts/admin.blade.php ENDPATH**/ ?>