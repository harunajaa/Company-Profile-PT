@extends('layouts.admin')

@section('title', 'Dokumentasi & Laporan - Admin Panel')

@section('content')
<div class="flex-1 flex flex-col h-full overflow-hidden" 
     x-data="{ 
         activeTab: '{{ request('tab', 'applications') }}',
         showExportModal: false
     }">

    <!-- Top App Bar -->
    <header class="flex flex-col md:flex-row md:items-center justify-between px-4 sm:px-6 md:px-8 py-4 border-b border-panel bg-card shrink-0 gap-3">
        <div>
            <div class="flex items-center gap-2.5">
                <span class="p-2 bg-indigo-600/20 text-indigo-400 rounded-xl border border-indigo-500/20 shadow-inner">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </span>
                <h1 class="text-white text-xl font-bold tracking-tight">Dokumentasi &amp; Laporan Data</h1>
            </div>
            <p class="text-slate-400 text-xs mt-1">Pusat audit histori dan rekapitulasi data PT Indostorage Solusi Teknologi</p>
        </div>

        <!-- Export Hub Actions -->
        <div class="flex flex-wrap items-center gap-2.5">
            <!-- Ekspor Excel Dropdown/Button -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" @click.away="open = false" type="button" 
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-xs font-semibold shadow-md transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Ekspor Excel</span>
                    <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>

                <div x-show="open" x-cloak class="absolute right-0 mt-2 w-56 bg-slate-900 border border-slate-700/80 rounded-xl shadow-2xl py-1.5 z-50 text-xs">
                    <div class="px-3 py-1.5 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-800">Pilih Modul Data:</div>
                    <a href="{{ route('admin.reports.export.excel', array_merge(request()->all(), ['type' => 'all'])) }}" class="block px-3 py-2 text-slate-200 hover:bg-emerald-600/20 hover:text-emerald-300">
                        📊 <strong>Rekap Gabungan</strong> (Semua Data)
                    </a>
                    <a href="{{ route('admin.reports.export.excel', array_merge(request()->all(), ['type' => 'applications'])) }}" class="block px-3 py-2 text-slate-200 hover:bg-emerald-600/20 hover:text-emerald-300">
                        📄 Data Pelamar Kerja Saja
                    </a>
                    <a href="{{ route('admin.reports.export.excel', array_merge(request()->all(), ['type' => 'consultations'])) }}" class="block px-3 py-2 text-slate-200 hover:bg-emerald-600/20 hover:text-emerald-300">
                        📅 Data Permintaan Konsultasi Saja
                    </a>
                    <a href="{{ route('admin.reports.export.excel', array_merge(request()->all(), ['type' => 'messages'])) }}" class="block px-3 py-2 text-slate-200 hover:bg-emerald-600/20 hover:text-emerald-300">
                        ✉️ Data Pesan Masuk Saja
                    </a>
                </div>
            </div>

            <!-- Ekspor PDF / Print View Dropdown -->
            <div class="relative" x-data="{ openPdf: false }">
                <button @click="openPdf = !openPdf" @click.away="openPdf = false" type="button" 
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-rose-600 hover:bg-rose-500 text-white rounded-xl text-xs font-semibold shadow-md transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Cetak / PDF Resmi</span>
                    <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>

                <div x-show="openPdf" x-cloak class="absolute right-0 mt-2 w-56 bg-slate-900 border border-slate-700/80 rounded-xl shadow-2xl py-1.5 z-50 text-xs">
                    <div class="px-3 py-1.5 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-800">Format Cetak Kop Surat:</div>
                    <a href="{{ route('admin.reports.export.pdf', array_merge(request()->all(), ['type' => 'all'])) }}" target="_blank" class="block px-3 py-2 text-slate-200 hover:bg-rose-600/20 hover:text-rose-300">
                        📄 <strong>Cetak Rekap Gabungan</strong>
                    </a>
                    <a href="{{ route('admin.reports.export.pdf', array_merge(request()->all(), ['type' => 'applications'])) }}" target="_blank" class="block px-3 py-2 text-slate-200 hover:bg-rose-600/20 hover:text-rose-300">
                        👤 Cetak Laporan Pelamar
                    </a>
                    <a href="{{ route('admin.reports.export.pdf', array_merge(request()->all(), ['type' => 'consultations'])) }}" target="_blank" class="block px-3 py-2 text-slate-200 hover:bg-rose-600/20 hover:text-rose-300">
                        💼 Cetak Laporan Konsultasi
                    </a>
                    <a href="{{ route('admin.reports.export.pdf', array_merge(request()->all(), ['type' => 'messages'])) }}" target="_blank" class="block px-3 py-2 text-slate-200 hover:bg-rose-600/20 hover:text-rose-300">
                        📨 Cetak Laporan Pesan
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Scrollable Content -->
    <div class="flex-1 overflow-y-auto p-4 sm:p-6 md:p-8 space-y-5">

        <!-- 1. Filter Toolbar -->
        <div class="bg-card p-4 sm:p-5 rounded-2xl border border-panel shadow-sm">
            <form action="{{ route('admin.reports.index') }}" method="GET" class="space-y-4">
                
                <!-- Quick Preset Chips -->
                <div class="flex flex-wrap items-center gap-2 pb-3 border-b border-slate-700/40">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider mr-2">Filter Cepat:</span>
                    <a href="{{ route('admin.reports.index', ['preset' => 'all', 'tab' => request('tab')]) }}" 
                        class="px-3 py-1.5 rounded-lg text-xs font-medium border transition {{ $preset === 'all' ? 'bg-indigo-600 text-white border-indigo-500 shadow-sm' : 'bg-slate-800 text-slate-300 border-slate-700 hover:bg-slate-700' }}">
                        Semua Waktu
                    </a>
                    <a href="{{ route('admin.reports.index', ['preset' => 'today', 'tab' => request('tab')]) }}" 
                        class="px-3 py-1.5 rounded-lg text-xs font-medium border transition {{ $preset === 'today' ? 'bg-indigo-600 text-white border-indigo-500 shadow-sm' : 'bg-slate-800 text-slate-300 border-slate-700 hover:bg-slate-700' }}">
                        Hari Ini
                    </a>
                    <a href="{{ route('admin.reports.index', ['preset' => '7days', 'tab' => request('tab')]) }}" 
                        class="px-3 py-1.5 rounded-lg text-xs font-medium border transition {{ $preset === '7days' ? 'bg-indigo-600 text-white border-indigo-500 shadow-sm' : 'bg-slate-800 text-slate-300 border-slate-700 hover:bg-slate-700' }}">
                        7 Hari Terakhir
                    </a>
                    <a href="{{ route('admin.reports.index', ['preset' => 'this_month', 'tab' => request('tab')]) }}" 
                        class="px-3 py-1.5 rounded-lg text-xs font-medium border transition {{ $preset === 'this_month' ? 'bg-indigo-600 text-white border-indigo-500 shadow-sm' : 'bg-slate-800 text-slate-300 border-slate-700 hover:bg-slate-700' }}">
                        Bulan Ini
                    </a>
                    <a href="{{ route('admin.reports.index', ['preset' => 'this_year', 'tab' => request('tab')]) }}" 
                        class="px-3 py-1.5 rounded-lg text-xs font-medium border transition {{ $preset === 'this_year' ? 'bg-indigo-600 text-white border-indigo-500 shadow-sm' : 'bg-slate-800 text-slate-300 border-slate-700 hover:bg-slate-700' }}">
                        Tahun Ini
                    </a>
                </div>

                <!-- Custom Date & Search Bar -->
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3.5 items-end">
                    <input type="hidden" name="preset" value="custom">
                    <input type="hidden" name="tab" :value="activeTab">

                    <div class="md:col-span-3">
                        <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Dari Tanggal</label>
                        <input type="date" name="start_date" value="{{ $startDate }}"
                            class="w-full bg-slate-800 text-white px-3.5 py-2 rounded-xl border border-slate-600 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-xs">
                    </div>

                    <div class="md:col-span-3">
                        <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ $endDate }}"
                            class="w-full bg-slate-800 text-white px-3.5 py-2 rounded-xl border border-slate-600 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-xs">
                    </div>

                    <div class="md:col-span-4">
                        <label class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Pencarian Kata Kunci</label>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, email, perusahaan, posisi..."
                            class="w-full bg-slate-800 text-white px-3.5 py-2 rounded-xl border border-slate-600 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-xs">
                    </div>

                    <div class="md:col-span-2 flex gap-2">
                        <button type="submit" class="flex-1 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-semibold transition shadow-sm">
                            Terapkan
                        </button>
                        <a href="{{ route('admin.reports.index') }}" class="px-3.5 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl text-xs font-semibold border border-slate-700 transition text-center">
                            Reset
                        </a>
                    </div>
                </div>

                @if($startDate && $endDate)
                    <div class="text-xs text-indigo-300 bg-indigo-950/40 border border-indigo-500/30 px-3.5 py-2 rounded-lg flex items-center gap-2">
                        <span>📅</span>
                        <span>Menampilkan data periode: <strong>{{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</strong></span>
                    </div>
                @endif
            </form>
        </div>

        <!-- 2. Filtered KPI Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
            <!-- Pelamar KPI -->
            <div class="bg-card p-5 rounded-2xl border border-panel shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Rekap Pelamar</span>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-500/20 text-blue-300">Periode Ini</span>
                </div>
                <div class="flex items-baseline gap-2 mb-3">
                    <span class="text-3xl font-extrabold text-white">{{ $appStats['total'] }}</span>
                    <span class="text-xs text-slate-400">total pelamar</span>
                </div>
                <div class="grid grid-cols-2 gap-2 text-xs pt-3 border-t border-slate-700/50">
                    <div class="text-yellow-400">⏳ Berkas: <strong>{{ $appStats['pending'] }}</strong></div>
                    <div class="text-blue-400">⚙️ Diproses: <strong>{{ $appStats['in_process'] }}</strong></div>
                    <div class="text-emerald-400">✓ Diterima: <strong>{{ $appStats['accepted'] }}</strong></div>
                    <div class="text-red-400">✕ Ditolak: <strong>{{ $appStats['rejected'] }}</strong></div>
                </div>
            </div>

            <!-- Konsultasi KPI -->
            <div class="bg-card p-5 rounded-2xl border border-panel shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Rekap Konsultasi</span>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-500/20 text-purple-300">Periode Ini</span>
                </div>
                <div class="flex items-baseline gap-2 mb-3">
                    <span class="text-3xl font-extrabold text-white">{{ $consStats['total'] }}</span>
                    <span class="text-xs text-slate-400">total konsultasi</span>
                </div>
                <div class="grid grid-cols-2 gap-2 text-xs pt-3 border-t border-slate-700/50">
                    <div class="text-yellow-400">⏳ Pending: <strong>{{ $consStats['pending'] }}</strong></div>
                    <div class="text-indigo-400">📅 Terjadwal: <strong>{{ $consStats['scheduled'] }}</strong></div>
                    <div class="text-emerald-400">✓ Selesai: <strong>{{ $consStats['completed'] }}</strong></div>
                    <div class="text-red-400">✕ Dibatalkan: <strong>{{ $consStats['cancelled'] }}</strong></div>
                </div>
            </div>

            <!-- Pesan Masuk KPI -->
            <div class="bg-card p-5 rounded-2xl border border-panel shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Rekap Pesan Kontak</span>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300">Periode Ini</span>
                </div>
                <div class="flex items-baseline gap-2 mb-3">
                    <span class="text-3xl font-extrabold text-white">{{ $msgStats['total'] }}</span>
                    <span class="text-xs text-slate-400">total pesan</span>
                </div>
                <div class="grid grid-cols-2 gap-2 text-xs pt-3 border-t border-slate-700/50">
                    <div class="text-blue-400">✉️ Belum Dibaca: <strong>{{ $msgStats['unread'] }}</strong></div>
                    <div class="text-slate-400">✓ Sudah Dibaca: <strong>{{ $msgStats['read'] }}</strong></div>
                </div>
            </div>
        </div>

        <!-- 3. Tabbed Data Explorer -->
        <div class="bg-card rounded-2xl border border-panel shadow-sm overflow-hidden">
            
            <!-- Tab Navigation Header -->
            <div class="flex items-center gap-2 px-6 pt-4 border-b border-slate-700/60 bg-slate-800/30 overflow-x-auto">
                <button type="button" @click="activeTab = 'applications'"
                    :class="activeTab === 'applications' ? 'text-white border-b-2 border-blue-500 font-bold bg-blue-500/10' : 'text-slate-400 hover:text-slate-200 border-b-2 border-transparent'"
                    class="px-5 py-3 text-sm flex items-center gap-2.5 transition rounded-t-xl shrink-0">
                    <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Histori Lamaran</span>
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-500/20 text-blue-300">{{ $applications->total() }}</span>
                </button>

                <button type="button" @click="activeTab = 'consultations'"
                    :class="activeTab === 'consultations' ? 'text-white border-b-2 border-purple-500 font-bold bg-purple-500/10' : 'text-slate-400 hover:text-slate-200 border-b-2 border-transparent'"
                    class="px-5 py-3 text-sm flex items-center gap-2.5 transition rounded-t-xl shrink-0">
                    <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Histori Konsultasi</span>
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-purple-500/20 text-purple-300">{{ $consultations->total() }}</span>
                </button>

                <button type="button" @click="activeTab = 'messages'"
                    :class="activeTab === 'messages' ? 'text-white border-b-2 border-emerald-500 font-bold bg-emerald-500/10' : 'text-slate-400 hover:text-slate-200 border-b-2 border-transparent'"
                    class="px-5 py-3 text-sm flex items-center gap-2.5 transition rounded-t-xl shrink-0">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>Histori Pesan Masuk</span>
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-300">{{ $messages->total() }}</span>
                </button>
            </div>

            <!-- Tab 1: Histori Pelamar Content -->
            <div x-show="activeTab === 'applications'" class="p-0">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-800/60 text-slate-400 text-[11px] uppercase tracking-wider border-b border-slate-700/60">
                            <tr>
                                <th class="px-4 py-3">Pelamar</th>
                                <th class="px-3 py-3">Posisi</th>
                                <th class="px-3 py-3">Status</th>
                                <th class="px-3 py-3">Wawancara</th>
                                <th class="px-3 py-3">Tanggal Masuk</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/50">
                            @forelse($applications as $app)
                                <tr class="hover:bg-slate-800/40 transition">
                                    <td class="px-4 py-3">
                                        <p class="text-white font-medium text-xs">{{ $app->candidate_name }}</p>
                                        <p class="text-slate-400 text-[11px]">{{ $app->candidate_email }} &bull; {{ $app->candidate_phone }}</p>
                                    </td>
                                    <td class="px-3 py-3 text-slate-300 font-medium text-xs">{{ $app->job_position }}</td>
                                    <td class="px-3 py-3 whitespace-nowrap">
                                        <span class="px-2 py-0.5 text-[11px] rounded font-medium
                                            {{ $app->status === 'Menunggu Seleksi Berkas' ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30' : '' }}
                                            {{ in_array($app->status, ['Lolos Seleksi Berkas', 'Dijadwalkan Tes', 'Dijadwalkan Wawancara']) ? 'bg-blue-500/15 text-blue-300 border border-blue-500/30' : '' }}
                                            {{ $app->status === 'Diterima' ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' : '' }}
                                            {{ $app->status === 'Ditolak' ? 'bg-rose-500/15 text-rose-300 border border-rose-500/30' : '' }}">
                                            {{ $app->status }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-slate-400 text-xs whitespace-nowrap">
                                        {{ $app->interviewed_at ? $app->interviewed_at->format('d M Y, H:i') : '-' }}
                                    </td>
                                    <td class="px-3 py-3 text-slate-400 text-xs whitespace-nowrap">{{ $app->created_at->format('d M Y H:i') }}</td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <div class="flex items-center justify-end gap-1.5">
                                            @if($app->cv_file)
                                                <a href="{{ $app->cv_url }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-600/20 hover:bg-emerald-600 text-emerald-300 hover:text-white rounded text-xs font-medium border border-emerald-500/30 transition shadow-xs" title="Buka Berkas CV PDF">
                                                    <svg class="w-3 h-3 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                    <span>CV</span>
                                                </a>
                                            @endif
                                            <a href="{{ route('admin.applications.index', ['search' => $app->candidate_name]) }}" class="inline-flex items-center gap-1 px-2.5 py-1 bg-blue-600/20 hover:bg-blue-600 text-blue-300 hover:text-white rounded text-xs font-medium border border-blue-500/30 transition" title="Kelola data lamaran">
                                                <span>Detail &rarr;</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                        Tidak ada data pelamar pada periode yang dipilih.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($applications->hasPages())
                    <div class="px-6 py-4 border-t border-slate-700/60">
                        {{ $applications->links() }}
                    </div>
                @endif
            </div>

            <!-- Tab 2: Histori Konsultasi Content -->
            <div x-show="activeTab === 'consultations'" class="p-0" style="display: none;">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-800/60 text-slate-400 text-[11px] uppercase tracking-wider border-b border-slate-700/60">
                            <tr>
                                <th class="px-4 py-3">Klien &amp; Perusahaan</th>
                                <th class="px-3 py-3">Kontak</th>
                                <th class="px-3 py-3">Status</th>
                                <th class="px-3 py-3">Jadwal Sesi</th>
                                <th class="px-3 py-3">Tanggal Permintaan</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/50">
                            @forelse($consultations as $cons)
                                <tr class="hover:bg-slate-800/40 transition">
                                    <td class="px-4 py-3">
                                        <p class="text-white font-medium text-xs">{{ $cons->name }}</p>
                                        <p class="text-slate-400 text-[11px]">{{ $cons->company ?? '-' }}</p>
                                    </td>
                                    <td class="px-3 py-3 text-[11px]">
                                        <p class="text-slate-300">{{ $cons->email }}</p>
                                        <p class="text-slate-400">{{ $cons->phone }}</p>
                                    </td>
                                    <td class="px-3 py-3 whitespace-nowrap">
                                        <span class="px-2 py-0.5 text-[11px] rounded font-medium
                                            {{ $cons->status === 'Pending' ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30' : '' }}
                                            {{ $cons->status === 'Scheduled' ? 'bg-indigo-500/15 text-indigo-300 border border-indigo-500/30' : '' }}
                                            {{ $cons->status === 'Completed' ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' : '' }}
                                            {{ $cons->status === 'Cancelled' ? 'bg-rose-500/15 text-rose-300 border border-rose-500/30' : '' }}">
                                            {{ $cons->status }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-slate-400 text-xs whitespace-nowrap">
                                        {{ $cons->scheduled_at ? $cons->scheduled_at->format('d M Y, H:i') : '-' }}
                                    </td>
                                    <td class="px-3 py-3 text-slate-400 text-xs whitespace-nowrap">{{ $cons->created_at->format('d M Y H:i') }}</td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <a href="{{ route('admin.consultations.index') }}" class="inline-flex items-center gap-1 px-2.5 py-1 bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white rounded text-xs font-medium border border-slate-700 transition">
                                            <span>Kelola &rarr;</span>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                        Tidak ada data permintaan konsultasi pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($consultations->hasPages())
                    <div class="px-6 py-4 border-t border-slate-700/60">
                        {{ $consultations->links() }}
                    </div>
                @endif
            </div>

            <!-- Tab 3: Histori Pesan Content -->
            <div x-show="activeTab === 'messages'" class="p-0" style="display: none;">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-800/60 text-slate-400 text-[11px] uppercase tracking-wider border-b border-slate-700/60">
                            <tr>
                                <th class="px-4 py-3">Pengirim</th>
                                <th class="px-3 py-3">Subjek / Topik</th>
                                <th class="px-3 py-3">Ringkasan Pesan</th>
                                <th class="px-3 py-3">Status</th>
                                <th class="px-3 py-3">Tanggal</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/50">
                            @forelse($messages as $msg)
                                <tr class="hover:bg-slate-800/40 transition">
                                    <td class="px-4 py-3">
                                        <p class="text-white font-medium text-xs">{{ $msg->name }}</p>
                                        <p class="text-slate-400 text-[11px]">{{ $msg->email }} &bull; {{ $msg->phone ?? '-' }}</p>
                                    </td>
                                    <td class="px-3 py-3 text-slate-300 text-xs font-medium">{{ $msg->subject ?? 'Tanpa Subjek' }}</td>
                                    <td class="px-3 py-3 text-slate-400 text-xs max-w-xs truncate">{{ $msg->message }}</td>
                                    <td class="px-3 py-3 whitespace-nowrap">
                                        <span class="px-2 py-0.5 text-[11px] rounded font-medium {{ $msg->is_read ? 'bg-slate-800 text-slate-400' : 'bg-blue-500/15 text-blue-300 border border-blue-500/30' }}">
                                            {{ $msg->is_read ? 'Terbaca' : 'Belum Dibaca' }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-slate-400 text-xs whitespace-nowrap">{{ $msg->created_at->format('d M Y H:i') }}</td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <a href="{{ route('admin.messages.show', $msg->id) }}" class="inline-flex items-center gap-1 px-2.5 py-1 bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white rounded text-xs font-medium border border-slate-700 transition">
                                            <span>Baca &rarr;</span>
                                        </a>
                                    </td>
                                </tr>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                        Tidak ada pesan kontak pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($messages->hasPages())
                    <div class="px-6 py-4 border-t border-slate-700/60">
                        {{ $messages->links() }}
                    </div>
                @endif
            </div>

        </div>

    </div>

</div>
@endsection
