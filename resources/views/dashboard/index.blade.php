<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('dashboard.title') }} - Service Desk</title>
    <!-- Tailwind CSS (Local first, CDN fallback) -->
    <script src="{{ asset('js/tailwindcss.js') }}"></script>
    <script>
        if (typeof tailwind === 'undefined') {
            document.write('<script src="https://cdn.tailwindcss.com"><\/script>');
        }
    </script>
    <style>
        /* Konfigurasi warna kustom menyerupai gambar */
        body {
            background-color: #171b29; /* Background utama */
            color: #d1d5db;
        }
        .bg-sidebar { background-color: #0f121a; }
        .bg-card { background-color: #1f2537; }
        .bg-card-hover { background-color: #282f45; }
    </style>
</head>
<body class="flex h-screen overflow-hidden font-sans text-sm">

    <!-- Sidebar Kiri -->
    <aside class="w-16 bg-sidebar flex flex-col items-center py-4 border-r border-slate-700/50 z-20 space-y-6">
        <!-- Logo Icon -->
        <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center mb-4">
            <span class="text-black font-bold">SD</span>
        </div>
        <!-- Menu Icons (Mockup) -->
        <div class="w-10 h-10 bg-white text-black flex items-center justify-center rounded-lg cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        </div>
        <div class="w-10 h-10 text-slate-400 hover:text-white flex items-center justify-center cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 00-2-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
        </div>
        <div class="w-10 h-10 text-slate-400 hover:text-white flex items-center justify-center cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2.25 2.25 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        </div>
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 flex flex-col h-full overflow-hidden">
        
        <!-- Top Navbar -->
        <header class="flex items-center justify-between px-6 py-4 border-b border-slate-700/50">
            <div class="flex items-center space-x-6">
                <h1 class="text-white text-lg font-semibold">{{ __('dashboard.title') }}</h1>
                <div class="flex items-center space-x-4 text-sm text-slate-400">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="radio" name="view" class="form-radio text-blue-500 bg-transparent border-slate-500" checked>
                        <span class="text-white">{{ __('dashboard.tickets') }}</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="radio" name="view" class="form-radio text-blue-500 bg-transparent border-slate-500">
                        <span>{{ __('dashboard.groups') }}</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <div class="relative">
                    <svg class="w-4 h-4 absolute left-3 top-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" placeholder="{{ __('dashboard.search') }}" class="bg-[#2a3042] text-white text-sm rounded-md pl-9 pr-4 py-1.5 focus:outline-none focus:ring-1 focus:ring-blue-500 w-64 border border-slate-600">
                </div>
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded-md text-sm flex items-center space-x-1">
                    <span>{{ __('dashboard.create') }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
            </div>
        </header>

        <!-- Area Scrollable Content -->
        <div class="flex-1 overflow-y-auto p-6">
            
            <!-- Widget Ringkasan (Seperti di gambar) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Assigned Tickets -->
                <div class="bg-card rounded-lg p-5 shadow-lg border border-slate-700/50">
                    <h2 class="text-white font-medium mb-4">{{ __('dashboard.assigned') }}</h2>
                    <div class="grid grid-cols-4 gap-4">
                        <div>
                            <p class="text-slate-400 text-xs mb-1">{{ __('dashboard.pending') }}</p>
                            <p class="text-3xl text-white font-light">12</p>
                        </div>
                        <div>
                            <p class="text-slate-400 text-xs mb-1">{{ __('dashboard.on_hold') }}</p>
                            <p class="text-3xl text-white font-light">3</p>
                        </div>
                        <div>
                            <p class="text-slate-400 text-xs mb-1">{{ __('dashboard.resolution') }}</p>
                            <p class="text-3xl text-white font-light">0</p>
                        </div>
                        <div>
                            <p class="text-slate-400 text-xs mb-1">{{ __('dashboard.response') }}</p>
                            <p class="text-3xl text-white font-light">5</p>
                        </div>
                    </div>
                </div>

                <!-- Customer Satisfaction -->
                <div class="bg-card rounded-lg p-5 shadow-lg border border-slate-700/50 flex justify-between items-center">
                    <div class="w-full">
                        <h2 class="text-white font-medium mb-4">{{ __('dashboard.satisfaction') }} <span class="text-xs text-slate-500 font-normal">(Last 30 days)</span></h2>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <p class="text-green-400 flex items-center gap-1 text-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> {{ __('dashboard.positive') }}</p>
                                <p class="text-2xl text-white font-light mt-1">95%</p>
                            </div>
                            <div>
                                <p class="text-yellow-400 flex items-center gap-1 text-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.933 12.8a1 1 0 000-1.6L6.6 7.2A1 1 0 005 8v8a1 1 0 001.6.8l5.333-4zM19.933 12.8a1 1 0 000-1.6l-5.333-4A1 1 0 0013 8v8a1 1 0 001.6.8l5.333-4z"></path></svg> {{ __('dashboard.neutral') }}</p>
                                <p class="text-2xl text-white font-light mt-1">5%</p>
                            </div>
                            <div>
                                <p class="text-red-400 flex items-center gap-1 text-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14a2 2 0 100-4 2 2 0 000 4z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> {{ __('dashboard.negative') }}</p>
                                <p class="text-2xl text-white font-light mt-1">0%</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Request User (Integrasi Form 1 & Form 2) -->
            <div class="bg-card rounded-lg shadow-lg border border-slate-700/50 h-[500px] flex flex-col">
                
                <!-- Tab Menu Navigasi -->
                <div class="flex items-center space-x-6 border-b border-slate-700/50 px-6 pt-4 text-sm">
                    <button class="pb-3 text-blue-400 border-b-2 border-blue-500 font-medium">{{ __('dashboard.consultations') }} (7)</button>
                    <button class="pb-3 text-slate-400 hover:text-white transition-colors">{{ __('dashboard.contacts') }} (5)</button>
                    <button class="pb-3 text-slate-400 hover:text-white transition-colors">{{ __('dashboard.resolved') }} (20)</button>
                </div>

                <div class="p-4 border-b border-slate-700/50 flex space-x-3">
                    <div class="relative flex-1 max-w-sm">
                        <svg class="w-4 h-4 absolute left-3 top-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <input type="text" placeholder="{{ __('dashboard.search_placeholder') }}" class="bg-[#171b29] text-white text-sm rounded-full pl-9 pr-4 py-1.5 focus:outline-none focus:ring-1 focus:ring-blue-500 w-full border border-slate-600">
                    </div>
                </div>

                <!-- List/Tabel Isi dari Form User -->
                <div class="flex-1 overflow-y-auto">
                    
                    <!-- Item 1: Dari Form Consultation (Book free consultation) -->
                    <div class="p-4 border-b border-slate-700/50 hover:bg-card-hover transition-colors flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center space-x-3 mb-1">
                                <span class="bg-blue-900 text-blue-300 text-xs px-2 py-0.5 rounded">{{ __('dashboard.consultation') }}</span>
                                <h3 class="text-white font-medium">Budi Santoso</h3>
                                <span class="text-xs text-slate-500">2 hours ago</span>
                            </div>
                            <p class="text-sm text-slate-400 mb-2">
                                <span class="font-semibold text-slate-300">Company:</span> PT Maju Mundur | 
                                <span class="font-semibold text-slate-300">Phone:</span> 08123456789 |
                                <span class="font-semibold text-slate-300">Email:</span> budi@example.com
                            </p>
                            <p class="text-sm text-slate-400 italic">"We need to discuss cloud storage solutions for our new branch."</p>
                        </div>
                        <div>
                            <!-- Tombol ini nanti diarahkan ke halaman balas/reply di backend -->
                            <button class="px-4 py-2 bg-[#cc0000] hover:bg-[#aa0000] text-white text-xs font-semibold rounded shadow transition-colors">
                                {{ __('dashboard.reply') }}
                            </button>
                        </div>
                    </div>

                    <!-- Item 2: Dari Form Contact Us (Have questions?) -->
                    <div class="p-4 border-b border-slate-700/50 hover:bg-card-hover transition-colors flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center space-x-3 mb-1">
                                <span class="bg-purple-900 text-purple-300 text-xs px-2 py-0.5 rounded">{{ __('dashboard.contact_query') }}</span>
                                <h3 class="text-white font-medium">Siti Aminah</h3>
                                <span class="text-xs text-slate-500">5 hours ago</span>
                            </div>
                            <p class="text-sm text-slate-400 mb-2">
                                <span class="font-semibold text-slate-300">Email:</span> siti.aminah@gmail.com
                            </p>
                            <p class="text-sm text-slate-400 italic">"How can I reset my active directory password if I lost my phone?"</p>
                        </div>
                        <div>
                            <button class="px-4 py-2 bg-[#cc0000] hover:bg-[#aa0000] text-white text-xs font-semibold rounded shadow transition-colors">
                                {{ __('dashboard.reply') }}
                            </button>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </main>

</body>
</html>
