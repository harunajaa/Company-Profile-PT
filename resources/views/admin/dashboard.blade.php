@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="flex-1 flex flex-col h-full overflow-hidden bg-slate-950">

    <!-- Top Header -->
    <header class="h-16 px-5 sm:px-8 border-b border-slate-800 bg-sidebar/80 backdrop-blur-xs flex items-center justify-between shrink-0">
        <div>
            <h1 class="text-white text-base sm:text-lg font-bold tracking-tight">Dashboard Overview</h1>
            <p class="text-slate-400 text-xs hidden sm:block">Ringkasan operasional rekrutmen, konsultasi, dan komunikasi kandidat</p>
        </div>

        <div class="flex items-center gap-3">
            <span class="text-xs text-slate-400 bg-slate-900 border border-slate-800 px-3 py-1.5 rounded-lg hidden md:inline-flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span>{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
            </span>
            <a href="{{ route('admin.reports.index') }}" 
                class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-medium rounded-lg border border-slate-700 transition">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Unduh Laporan</span>
            </a>
        </div>
    </header>

    <!-- Scrollable Content Area -->
    <div class="flex-1 overflow-y-auto p-4 sm:p-6 md:p-8 space-y-6">

        @if(session('success'))
            <div class="bg-emerald-950/40 border border-emerald-700/50 text-emerald-300 px-4 py-3 rounded-xl text-xs font-medium flex items-center gap-2.5">
                <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Action Items Alert Banner (Clean, Minimal, Purposeful) -->
        @if(($recruitmentAlerts['total'] ?? 0) > 0)
            <div class="bg-amber-950/20 border border-amber-800/40 rounded-xl p-4 text-xs space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                        <h2 class="text-amber-200 font-semibold text-xs tracking-wide uppercase">Tindakan Mendesak ({{ $recruitmentAlerts['total'] }})</h2>
                    </div>
                    <span class="text-[11px] text-amber-400/80">Memerlukan tinjauan admin hari ini</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                    @if(($recruitmentAlerts['reschedule_requested'] ?? 0) > 0)
                        <a href="{{ route('admin.applications.index', ['attendance_status' => 'reschedule_requested']) }}" 
                            class="flex items-center justify-between p-2.5 bg-slate-900/80 hover:bg-slate-800 rounded-lg border border-amber-900/50 text-slate-300 hover:text-white transition">
                            <span>Permintaan Jadwal Ulang</span>
                            <span class="px-2 py-0.5 rounded bg-amber-500/20 text-amber-300 font-bold text-xs">{{ $recruitmentAlerts['reschedule_requested'] }}</span>
                        </a>
                    @endif

                    @if(($recruitmentAlerts['today_scheduled'] ?? 0) > 0)
                        <a href="{{ route('admin.applications.index', ['schedule_filter' => 'today']) }}" 
                            class="flex items-center justify-between p-2.5 bg-slate-900/80 hover:bg-slate-800 rounded-lg border border-slate-800 text-slate-300 hover:text-white transition">
                            <span>Jadwal Wawancara Hari Ini</span>
                            <span class="px-2 py-0.5 rounded bg-blue-500/20 text-blue-300 font-bold text-xs">{{ $recruitmentAlerts['today_scheduled'] }}</span>
                        </a>
                    @endif

                    @if(($recruitmentAlerts['past_unprocessed'] ?? 0) > 0)
                        <a href="{{ route('admin.applications.index', ['schedule_filter' => 'past_unprocessed']) }}" 
                            class="flex items-center justify-between p-2.5 bg-slate-900/80 hover:bg-slate-800 rounded-lg border border-amber-900/50 text-slate-300 hover:text-white transition">
                            <span>Sesi Lewat Belum Dinilai</span>
                            <span class="px-2 py-0.5 rounded bg-amber-500/20 text-amber-300 font-bold text-xs">{{ $recruitmentAlerts['past_unprocessed'] }}</span>
                        </a>
                    @endif

                    @if(($recruitmentAlerts['screening_passed_unscheduled'] ?? 0) > 0)
                        <a href="{{ route('admin.applications.index', ['status' => 'screening_passed']) }}" 
                            class="flex items-center justify-between p-2.5 bg-slate-900/80 hover:bg-slate-800 rounded-lg border border-slate-800 text-slate-300 hover:text-white transition">
                            <span>Lolos Seleksi Belum Dijadwalkan</span>
                            <span class="px-2 py-0.5 rounded bg-blue-500/20 text-blue-300 font-bold text-xs">{{ $recruitmentAlerts['screening_passed_unscheduled'] }}</span>
                        </a>
                    @endif
                </div>
            </div>
        @endif

        <!-- 3 KPI Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <!-- Card 1: Rekrutmen -->
            <div class="bg-card border border-slate-800 rounded-xl p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between text-xs text-slate-400 mb-2">
                        <span class="font-semibold uppercase tracking-wider text-[11px]">Lamaran Pekerjaan</span>
                        <a href="{{ route('admin.applications.index') }}" class="text-blue-400 hover:text-blue-300 font-medium">Buka Tabel &rarr;</a>
                    </div>
                    <div class="flex items-baseline gap-2 mb-4">
                        <span class="text-3xl font-extrabold text-white tracking-tight">{{ $stats['total_applications'] }}</span>
                        <span class="text-xs text-slate-400">total berkas</span>
                    </div>

                    <div class="grid grid-cols-3 gap-2 pt-3 border-t border-slate-800/80 text-center text-xs">
                        <div class="bg-slate-900/70 p-2 rounded-lg border border-slate-800">
                            <span class="text-[10px] text-amber-400 font-semibold block uppercase">Masuk</span>
                            <span class="text-base font-bold text-white mt-0.5 block">{{ $stats['pending_applications'] }}</span>
                        </div>
                        <div class="bg-slate-900/70 p-2 rounded-lg border border-slate-800">
                            <span class="text-[10px] text-blue-400 font-semibold block uppercase">Diproses</span>
                            <span class="text-base font-bold text-white mt-0.5 block">{{ $stats['in_process_applications'] }}</span>
                        </div>
                        <div class="bg-slate-900/70 p-2 rounded-lg border border-slate-800">
                            <span class="text-[10px] text-emerald-400 font-semibold block uppercase">Diterima</span>
                            <span class="text-base font-bold text-white mt-0.5 block">{{ $stats['accepted'] }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-slate-800/60">
                    <div class="flex items-center justify-between text-[11px] text-slate-400 mb-1.5">
                        <span>Penyelesaian:</span>
                        <span class="text-slate-300 font-medium">{{ $funnel['accepted_pct'] + $funnel['rejected_pct'] }}%</span>
                    </div>
                    <div class="w-full h-1.5 bg-slate-800 rounded-full overflow-hidden flex">
                        <div style="width: {{ $funnel['accepted_pct'] }}%" class="bg-emerald-500" title="Diterima"></div>
                        <div style="width: {{ $funnel['process_pct'] }}%" class="bg-blue-500" title="Diproses"></div>
                        <div style="width: {{ $funnel['berkas_pct'] }}%" class="bg-amber-500" title="Pending"></div>
                        <div style="width: {{ $funnel['rejected_pct'] }}%" class="bg-rose-500" title="Ditolak"></div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Konsultasi -->
            <div class="bg-card border border-slate-800 rounded-xl p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between text-xs text-slate-400 mb-2">
                        <span class="font-semibold uppercase tracking-wider text-[11px]">Permintaan Konsultasi</span>
                        <a href="{{ route('admin.consultations.index') }}" class="text-blue-400 hover:text-blue-300 font-medium">Buka Jadwal &rarr;</a>
                    </div>
                    <div class="flex items-baseline gap-2 mb-4">
                        <span class="text-3xl font-extrabold text-white tracking-tight">{{ $stats['total_consultations'] }}</span>
                        <span class="text-xs text-slate-400">permintaan masuk</span>
                    </div>

                    <div class="grid grid-cols-3 gap-2 pt-3 border-t border-slate-800/80 text-center text-xs">
                        <div class="bg-slate-900/70 p-2 rounded-lg border border-slate-800">
                            <span class="text-[10px] text-amber-400 font-semibold block uppercase">Pending</span>
                            <span class="text-base font-bold text-white mt-0.5 block">{{ $stats['pending_consultations'] }}</span>
                        </div>
                        <div class="bg-slate-900/70 p-2 rounded-lg border border-slate-800">
                            <span class="text-[10px] text-indigo-400 font-semibold block uppercase">Terjadwal</span>
                            <span class="text-base font-bold text-white mt-0.5 block">{{ $stats['scheduled_consultations'] }}</span>
                        </div>
                        <div class="bg-slate-900/70 p-2 rounded-lg border border-slate-800">
                            <span class="text-[10px] text-emerald-400 font-semibold block uppercase">Selesai</span>
                            <span class="text-base font-bold text-white mt-0.5 block">{{ $stats['completed_consultations'] }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-slate-800/60 flex items-center justify-between text-[11px] text-slate-400">
                    <span>Notifikasi Jadwal:</span>
                    <a href="{{ route('admin.smtp.index') }}" class="text-slate-300 hover:text-white underline">Konfigurasi SMTP &rarr;</a>
                </div>
            </div>

            <!-- Card 3: Pesan Kontak -->
            <div class="bg-card border border-slate-800 rounded-xl p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between text-xs text-slate-400 mb-2">
                        <span class="font-semibold uppercase tracking-wider text-[11px]">Kotak Pesan Masuk</span>
                        <a href="{{ route('admin.messages.index') }}" class="text-blue-400 hover:text-blue-300 font-medium">Buka Inbox &rarr;</a>
                    </div>
                    <div class="flex items-baseline gap-2 mb-4">
                        <span class="text-3xl font-extrabold text-white tracking-tight">{{ $stats['total_messages'] }}</span>
                        <span class="text-xs text-slate-400">total pesan</span>
                    </div>

                    <div class="grid grid-cols-2 gap-2 pt-3 border-t border-slate-800/80 text-center text-xs">
                        <div class="bg-slate-900/70 p-2 rounded-lg border border-slate-800">
                            <span class="text-[10px] text-blue-400 font-semibold block uppercase">Belum Dibaca</span>
                            <span class="text-base font-bold text-white mt-0.5 block">{{ $stats['unread_messages'] }}</span>
                        </div>
                        <div class="bg-slate-900/70 p-2 rounded-lg border border-slate-800">
                            <span class="text-[10px] text-slate-400 font-semibold block uppercase">Sudah Dibaca</span>
                            <span class="text-base font-bold text-slate-300 mt-0.5 block">{{ $stats['total_messages'] - $stats['unread_messages'] }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-slate-800/60 flex items-center justify-between text-[11px]">
                    <span class="text-slate-400">Status Respon:</span>
                    <span class="{{ $stats['unread_messages'] > 0 ? 'text-amber-400 font-medium' : 'text-emerald-400 font-medium' }}">
                        {{ $stats['unread_messages'] > 0 ? $stats['unread_messages'] . ' belum dibaca' : 'Semua telah direspon' }}
                    </span>
                </div>
            </div>

        </div>

        <!-- 2-Column Split: Lamaran Terbaru Masuk & Pesan Terbaru -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Left: Lamaran Terbaru (7 Cols) -->
            <div class="lg:col-span-7 bg-card rounded-xl border border-slate-800 overflow-hidden shadow-sm">
                <div class="px-5 py-3.5 border-b border-slate-800 flex items-center justify-between bg-slate-900/50">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-300">Lamaran Masuk Terbaru</h3>
                    <a href="{{ route('admin.applications.index') }}" class="text-xs text-blue-400 hover:text-blue-300">Lihat Semua</a>
                </div>

                <div class="divide-y divide-slate-800/60 text-xs">
                    @forelse($recent_applications as $app)
                        <div class="p-3.5 hover:bg-slate-800/30 transition flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-8 h-8 rounded-full bg-slate-800 border border-slate-700 text-slate-200 flex items-center justify-center font-semibold text-xs shrink-0">
                                    {{ strtoupper(substr($app->candidate_name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <p class="text-slate-200 font-medium truncate">{{ $app->candidate_name }}</p>
                                        <span class="px-1.5 py-0.2 rounded text-[10px] font-medium shrink-0 bg-slate-800 text-slate-300 border border-slate-700">
                                            {{ $app->status }}
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-slate-400 truncate mt-0.5">{{ $app->job_position }} &bull; {{ $app->candidate_email }}</p>
                                </div>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="text-[10px] text-slate-500 mb-1">{{ $app->created_at->diffForHumans() }}</p>
                                <a href="{{ route('admin.applications.index', ['search' => $app->candidate_name]) }}" 
                                    class="px-2.5 py-1 bg-slate-800 hover:bg-blue-600 hover:text-white text-slate-300 rounded text-[11px] font-medium border border-slate-700 transition">
                                    Kelola
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-slate-500 text-xs">Belum ada lamaran masuk.</div>
                    @endforelse
                </div>
            </div>

            <!-- Right: Pesan Kontak Terbaru (5 Cols) -->
            <div class="lg:col-span-5 bg-card rounded-xl border border-slate-800 overflow-hidden shadow-sm">
                <div class="px-5 py-3.5 border-b border-slate-800 flex items-center justify-between bg-slate-900/50">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-300">Pesan Kontak Terbaru</h3>
                    <a href="{{ route('admin.messages.index') }}" class="text-xs text-blue-400 hover:text-blue-300">Lihat Semua</a>
                </div>

                <div class="divide-y divide-slate-800/60 text-xs">
                    @forelse($recent_messages as $msg)
                        <div class="p-3.5 hover:bg-slate-800/30 transition {{ !$msg->is_read ? 'bg-blue-950/10' : '' }}">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <div class="flex items-center gap-2 min-w-0">
                                    <p class="text-slate-200 font-medium truncate">{{ $msg->name }}</p>
                                    @if(!$msg->is_read)
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500 shrink-0" title="Belum dibaca"></span>
                                    @endif
                                </div>
                                <span class="text-[10px] text-slate-500 shrink-0">{{ $msg->created_at->diffForHumans() }}</span>
                            </div>
                            @if($msg->subject)
                                <p class="text-slate-300 text-[11px] font-medium truncate mb-0.5">{{ $msg->subject }}</p>
                            @endif
                            <p class="text-slate-400 text-[11px] line-clamp-1 leading-normal">{{ $msg->message }}</p>
                            <div class="mt-2 flex items-center justify-between text-[11px]">
                                <span class="text-slate-500 truncate max-w-[150px]">{{ $msg->email }}</span>
                                <a href="{{ route('admin.messages.show', $msg->id) }}" class="text-blue-400 hover:text-blue-300 font-medium">
                                    Buka &rarr;
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-slate-500 text-xs">Tidak ada pesan masuk.</div>
                    @endforelse
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
