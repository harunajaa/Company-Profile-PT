<?php $__env->startSection('title', 'Kelola Lamaran'); ?>

<?php $__env->startSection('content'); ?>
<?php
    use App\Services\ApplicationStatusService;

    $statusLabels = [
        'submitted' => 'Berkas masuk',
        'screening' => 'Seleksi berkas',
        'screening_passed' => 'Lolos seleksi berkas',
        'interview_scheduled' => 'Tes & wawancara dijadwalkan',
        'awaiting_decision' => 'Menunggu keputusan',
        'accepted' => 'Diterima',
        'rejected' => 'Tidak lolos',
        'withdrawn' => 'Dibatalkan',
    ];
?>

<div x-data="applicationsManagement()" class="flex-1 flex flex-col h-full overflow-hidden">

    <!-- Header Halaman -->
    <header class="px-4 sm:px-6 py-4 border-b border-slate-700/60 bg-card shrink-0">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2 mb-0.5">
                    <span class="text-xs text-slate-400 font-medium">Rekrutmen &amp; Seleksi</span>
                    <span class="text-slate-600">/</span>
                    <span class="text-xs text-blue-400 font-medium">Daftar Lamaran</span>
                </div>
                <h1 class="text-white text-xl sm:text-2xl font-bold tracking-tight flex items-center gap-2">
                    <span>Kelola Lamaran</span>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-blue-500/10 text-blue-400 border border-blue-500/30">
                        <?php echo e($allCount); ?>

                    </span>
                </h1>
            </div>

            <div class="flex items-center gap-2">
                <a href="<?php echo e(route('admin.recruitment_settings.index')); ?>" 
                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white rounded-lg text-xs font-medium border border-slate-700/80 transition">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                    <span class="hidden sm:inline">Pengaturan</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Scrollable Area -->
    <div class="flex-1 overflow-y-auto p-4 sm:p-5 md:p-6 space-y-4">
        
        <?php if(session('success')): ?>
            <div class="bg-emerald-500/10 border border-emerald-500/40 text-emerald-300 px-5 py-3.5 rounded-xl flex items-center gap-3 shadow-sm">
                <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="text-sm font-medium"><?php echo e(session('success')); ?></span>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="bg-rose-500/10 border border-rose-500/40 text-rose-300 px-5 py-3.5 rounded-xl flex items-center gap-3 shadow-sm">
                <svg class="w-5 h-5 text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="text-sm font-medium"><?php echo e(session('error')); ?></span>
            </div>
        <?php endif; ?>

        <?php if(isset($errors) && $errors->any()): ?>
            <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-5 py-4 rounded-xl text-xs space-y-2">
                <p class="font-semibold text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>Penyimpanan gagal, periksa isian form:</span>
                </p>
                <ul class="list-disc list-inside space-y-1 pl-1">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- 3. Tab Cepat (Segmented Controls) -->
        <div class="flex items-center gap-3 pb-1 border-b border-slate-700/60 text-xs font-medium overflow-x-auto">
            
            <!-- Tab: Semua -->
            <a href="<?php echo e(route('admin.applications.index', array_merge(request()->except('tab', 'page'), ['tab' => 'all']))); ?>"
                class="px-4 py-2.5 rounded-lg transition flex items-center gap-2 <?php echo e($tab === 'all' ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800'); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <span>Semua Lamaran</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] <?php echo e($tab === 'all' ? 'bg-white/20 text-white' : 'bg-slate-800 text-slate-400'); ?>"><?php echo e($allCount); ?></span>
            </a>
            
            <!-- Tab: Butuh Tindakan -->
            <a href="<?php echo e(route('admin.applications.index', array_merge(request()->except('tab', 'page'), ['tab' => 'needs_action']))); ?>"
                class="px-4 py-2.5 rounded-lg transition flex items-center gap-2 <?php echo e($tab === 'needs_action' ? 'bg-amber-500 text-slate-950 font-bold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800'); ?>">
                <span class="relative flex h-2 w-2">
                    <?php if($needsActionCount > 0): ?>
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                    <?php endif; ?>
                    <span class="relative inline-flex rounded-full h-2 w-2 <?php echo e($needsActionCount > 0 ? 'bg-amber-400' : 'bg-slate-600'); ?>"></span>
                </span>
                <span>Butuh Tindakan</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] <?php echo e($tab === 'needs_action' ? 'bg-slate-950/20 text-slate-950 font-bold' : ($needsActionCount > 0 ? 'bg-amber-500/20 text-amber-300 font-bold' : 'bg-slate-800 text-slate-400')); ?>">
                    <?php echo e($needsActionCount); ?>

                </span>
            </a>

            <!-- Tab: Jadwal Hari Ini -->
            <a href="<?php echo e(route('admin.applications.index', array_merge(request()->except('tab', 'page'), ['tab' => 'today']))); ?>"
                class="px-4 py-2.5 rounded-lg transition flex items-center gap-2 <?php echo e($tab === 'today' ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800'); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Jadwal Hari Ini</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] <?php echo e($tab === 'today' ? 'bg-white/20 text-white' : 'bg-slate-800 text-slate-400'); ?>"><?php echo e($todayCount); ?></span>
            </a>

        </div>

        <!-- 3. Filter Bar -->
        <div class="bg-card rounded-xl p-3 sm:p-4 border border-slate-700/60 shadow-sm">
            <form method="GET" action="<?php echo e(route('admin.applications.index')); ?>" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5 items-center">
                <input type="hidden" name="tab" value="<?php echo e($tab); ?>">

                <!-- Input Pencarian dengan Ikon -->
                <div class="relative lg:col-span-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari nama atau email..." 
                        class="w-full bg-slate-800 text-white pl-9 pr-3.5 py-2.5 rounded-lg border border-slate-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-xs transition placeholder-slate-400">
                </div>

                <!-- Dropdown Status (8 status baku) -->
                <div>
                    <select name="status" class="w-full bg-slate-800 text-white px-3.5 py-2.5 rounded-lg border border-slate-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-xs transition">
                        <option value="">Semua status</option>
                        <?php $__currentLoopData = $statusLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sKey => $sVal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($sKey); ?>" <?php echo e(request('status') === $sKey ? 'selected' : ''); ?>>
                                <?php echo e($sVal); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <!-- Dropdown Kehadiran -->
                <div>
                    <select name="attendance_status" class="w-full bg-slate-800 text-white px-3.5 py-2.5 rounded-lg border border-slate-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-xs transition">
                        <option value="">Semua kehadiran</option>
                        <option value="pending" <?php echo e(request('attendance_status') === 'pending' ? 'selected' : ''); ?>>Belum dikonfirmasi</option>
                        <option value="confirmed" <?php echo e(request('attendance_status') === 'confirmed' ? 'selected' : ''); ?>>Dikonfirmasi</option>
                        <option value="reschedule_requested" <?php echo e(request('attendance_status') === 'reschedule_requested' ? 'selected' : ''); ?>>Minta jadwal ulang</option>
                    </select>
                </div>

                <!-- Dropdown Jadwal -->
                <div>
                    <select name="schedule_filter" class="w-full bg-slate-800 text-white px-3.5 py-2.5 rounded-lg border border-slate-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-xs transition">
                        <option value="">Semua jadwal</option>
                        <option value="today" <?php echo e(request('schedule_filter') === 'today' ? 'selected' : ''); ?>>Hari ini</option>
                        <option value="next_7_days" <?php echo e(request('schedule_filter') === 'next_7_days' ? 'selected' : ''); ?>>7 hari ke depan</option>
                        <option value="past_unprocessed" <?php echo e(request('schedule_filter') === 'past_unprocessed' ? 'selected' : ''); ?>>Sudah lewat belum diproses</option>
                    </select>
                </div>

                <!-- Tombol Aksi Filter -->
                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2.5 px-4 rounded-lg font-semibold text-xs transition flex items-center justify-center gap-1.5 shadow-sm">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        <span>Terapkan</span>
                    </button>
                    <a href="<?php echo e(route('admin.applications.index', ['tab' => $tab])); ?>" 
                        class="bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white py-2.5 px-3 rounded-lg font-semibold text-xs border border-slate-700 transition text-center" title="Reset filter">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- 2. Tabel Lamaran -->
        <div class="bg-card rounded-xl border border-slate-800 overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300 border-collapse">
                    <thead class="bg-slate-900/80 border-b border-slate-800 uppercase text-[10px] font-semibold text-slate-400 tracking-wider">
                        <tr>
                            <th class="py-3 px-3.5 sm:w-1/4">Pelamar</th>
                            <th class="py-3 px-3 sm:w-1/6">Posisi</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-3">Jadwal</th>
                            <th class="py-3 px-2.5">Kehadiran</th>
                            <th class="py-3 px-2.5 hidden 2xl:table-cell">Diperbarui</th>
                            <th class="py-3 pl-2 pr-4 text-right whitespace-nowrap w-24">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/70">
                        <?php $__empty_1 = true; $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $normStatus = ApplicationStatusService::normalize($app->status);
                                $statusBadge = ApplicationStatusService::statusBadge($normStatus, true);
                                $isScheduled = ($normStatus === 'interview_scheduled' && $app->interview_at);
                                $needsAction = $app->needs_action;

                                $appJsonData = [
                                    'id' => $app->id,
                                    'status' => $normStatus,
                                    'job_position' => $app->job_position,
                                    'has_account' => !is_null($app->user_id),
                                    'user' => [
                                        'name' => $app->candidate_name,
                                        'email' => $app->candidate_email,
                                    ],
                                    'interview_at_iso' => $app->interview_at ? $app->interview_at->format('Y-m-d\TH:i') : '',
                                    'interview_at_formatted' => $app->interview_at ? ApplicationStatusService::formatDateTime($app->interview_at) : '',
                                    'interview_method' => $app->interview_method ?: 'Online',
                                    'interview_location' => $app->interview_location ?: '',
                                    'interview_preparation' => $app->interview_preparation ?: '',
                                    'pic_name' => $app->pic_name ?: '',
                                    'pic_phone' => $app->pic_phone ?: '',
                                    'hr_note' => $app->hr_note ?: '',
                                    'attendance_status' => $app->attendance_status ?: 'pending',
                                    'reschedule_reason' => $app->reschedule_reason ?: '',
                                    'reschedule_requested_at_formatted' => $app->reschedule_requested_at ? ApplicationStatusService::formatDateTime($app->reschedule_requested_at) : ($app->attendance_updated_at ? ApplicationStatusService::formatDateTime($app->attendance_updated_at) : ''),
                                    'is_past' => $app->interview_at ? $app->interview_at->isPast() : false,
                                ];
                            ?>
                            <tr class="hover:bg-slate-800/30 transition <?php echo e($needsAction ? 'border-l-2 border-l-amber-400 bg-amber-500/[0.02]' : ''); ?>">
                                
                                <!-- 1. Pelamar -->
                                <td class="py-2.5 px-3.5">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-7 h-7 rounded-full bg-slate-800 border border-slate-700 text-slate-200 font-semibold text-xs flex items-center justify-center shrink-0">
                                            <?php echo e(strtoupper(substr($app->candidate_name, 0, 1))); ?>

                                        </div>
                                        <div class="min-w-0">
                                            <div class="font-medium text-slate-100 text-xs flex items-center gap-1.5 flex-wrap">
                                                <span class="truncate"><?php echo e($app->candidate_name); ?></span>
                                                <?php if(!$app->has_account): ?>
                                                    <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-medium bg-amber-500/15 text-amber-300 border border-amber-500/30 shrink-0" title="Akun Portal Pelamar belum dibuat sebelum CV divalidasi">
                                                        Perlu Validasi CV
                                                    </span>
                                                <?php endif; ?>
                                                <?php if($app->cv_file): ?>
                                                    <a href="<?php echo e($app->cv_url); ?>" target="_blank" class="inline-flex items-center gap-0.5 text-[10px] bg-emerald-500/15 text-emerald-300 hover:bg-emerald-500/25 px-1.5 py-0.2 rounded border border-emerald-500/30 transition font-medium shrink-0" title="Buka CV PDF">
                                                        <svg class="w-2.5 h-2.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                                        <span>CV</span>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                            <p class="text-slate-400 text-[11px] truncate">
                                                <?php echo e($app->candidate_email); ?>

                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <!-- 2. Posisi -->
                                <td class="py-2.5 px-3">
                                    <span class="font-medium text-slate-200 text-xs block leading-snug">
                                        <?php echo e($app->job_position); ?>

                                    </span>
                                </td>

                                <!-- 3. Status -->
                                <td class="py-2.5 px-3 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-medium <?php echo e($statusBadge['class']); ?>">
                                        <span><?php echo e($statusBadge['label']); ?></span>
                                    </span>
                                </td>

                                <!-- 4. Jadwal -->
                                <td class="py-2.5 px-3 whitespace-nowrap">
                                    <?php if($isScheduled): ?>
                                        <div class="text-slate-200 font-medium text-xs">
                                            <?php echo e(ApplicationStatusService::formatDate($app->interview_at)); ?>, <?php echo e(ApplicationStatusService::formatTime($app->interview_at)); ?>

                                        </div>
                                        <div class="mt-0.5 flex items-center gap-1 text-[11px] text-slate-400">
                                            <?php if(strtolower($app->interview_method ?: '') === 'offline'): ?>
                                                <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                <span>Offline</span>
                                            <?php else: ?>
                                                <svg class="w-3 h-3 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                                <span class="text-blue-300">Online</span>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-slate-500 font-mono">-</span>
                                    <?php endif; ?>
                                </td>

                                <!-- 5. Kehadiran -->
                                <td class="py-2.5 px-2.5 whitespace-nowrap">
                                    <?php if($isScheduled): ?>
                                        <?php if($app->attendance_status === 'confirmed'): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-950/60 text-emerald-300 border border-emerald-800/60">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                                <span>Hadir</span>
                                            </span>
                                        <?php elseif($app->attendance_status === 'reschedule_requested'): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-medium bg-amber-950/60 text-amber-300 border border-amber-800/60">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                                <span>Reschedule</span>
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-medium bg-slate-800 text-slate-400 border border-slate-700">
                                                <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>
                                                <span>Pending</span>
                                            </span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-slate-500 font-mono">-</span>
                                    <?php endif; ?>
                                </td>

                                <!-- 6. Diperbarui (Large screen only) -->
                                <td class="py-2.5 px-2.5 whitespace-nowrap hidden 2xl:table-cell text-slate-400 text-[11px]">
                                    <span title="<?php echo e(ApplicationStatusService::formatDateTime($app->updated_at)); ?>">
                                        <?php echo e(ApplicationStatusService::formatRelative($app->updated_at)); ?>

                                    </span>
                                </td>

                                <!-- 7. Aksi -->
                                <td class="py-2.5 pl-2 pr-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1 relative" x-data="{ menuOpen: false }">
                                        
                                        <!-- Tombol Utama: Kelola -->
                                        <button type="button" @click="openEdit(<?php echo e(json_encode($appJsonData)); ?>)"
                                            class="px-2.5 py-1 bg-blue-600 hover:bg-blue-500 text-white rounded text-xs font-medium transition shadow-xs flex items-center gap-1">
                                            <span>Kelola</span>
                                        </button>

                                        <!-- Menu Titik Tiga -->
                                        <button type="button" @click="menuOpen = !menuOpen" @click.away="menuOpen = false"
                                            class="p-1 text-slate-400 hover:text-white rounded hover:bg-slate-800 transition"
                                            title="Opsi lainnya">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                                            </svg>
                                        </button>

                                        <!-- Dropdown Menu -->
                                        <div x-show="menuOpen" x-cloak
                                            class="absolute right-0 top-full mt-1 w-44 bg-slate-900 border border-slate-700 rounded-lg shadow-xl py-1 z-30 text-left text-xs divide-y divide-slate-800">
                                            
                                            <div class="py-0.5">
                                                <button type="button" @click="menuOpen = false; openPreview(<?php echo e($app->id); ?>)"
                                                    class="w-full px-3 py-1.5 text-slate-300 hover:bg-slate-800 hover:text-white flex items-center gap-2 transition">
                                                    <svg class="w-3.5 h-3.5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                    <span>Lihat Pratinjau</span>
                                                </button>

                                                <button type="button" @click="menuOpen = false; openHistory(<?php echo e($app->id); ?>)"
                                                    class="w-full px-3 py-1.5 text-slate-300 hover:bg-slate-800 hover:text-white flex items-center gap-2 transition">
                                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    <span>Riwayat Status</span>
                                                </button>

                                                <?php if($app->cv_file): ?>
                                                    <a href="<?php echo e($app->cv_url); ?>" target="_blank"
                                                        class="w-full px-3 py-1.5 text-emerald-400 hover:bg-slate-800 hover:text-emerald-300 flex items-center gap-2 transition">
                                                        <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                        <span>Unduh CV PDF</span>
                                                    </a>
                                                <?php endif; ?>
                                            </div>

                                            <div class="py-0.5">
                                                <button type="button" @click="menuOpen = false; confirmDelete(<?php echo e(json_encode($appJsonData)); ?>, '<?php echo e(route('admin.applications.destroy', $app->id)); ?>')"
                                                    class="w-full px-3 py-1.5 text-rose-400 hover:bg-rose-950/30 hover:text-rose-300 flex items-center gap-2 transition">
                                                    <svg class="w-3.5 h-3.5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    <span>Hapus Lamaran</span>
                                                </button>
                                            </div>

                                        </div>

                                    </div>
                                </td>

                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                    <div class="max-w-sm mx-auto space-y-2">
                                        <svg class="w-8 h-8 text-slate-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <p class="font-medium text-slate-300 text-xs">Tidak ada data lamaran</p>
                                        <p class="text-[11px] text-slate-500">Tidak ada data yang cocok dengan kriteria filter yang dipilih.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if($applications->hasPages()): ?>
                <div class="px-6 py-4 border-t border-slate-700/60 bg-slate-800/40">
                    <?php echo e($applications->links()); ?>

                </div>
            <?php endif; ?>
        </div>

    </div>

    <!-- 6. MODAL KELOLA LAMARAN -->
    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div @click="showModal = false" class="absolute inset-0 bg-black/70 backdrop-blur-xs"></div>
        
        <div class="relative bg-slate-900 border border-slate-700 rounded-2xl w-full max-w-2xl max-h-[92vh] flex flex-col z-10 shadow-2xl overflow-hidden">
            
            <!-- Modal Header -->
            <div class="px-6 py-4.5 border-b border-slate-700/80 bg-slate-800/60 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-blue-600/20 text-blue-400 font-bold text-sm flex items-center justify-center border border-blue-500/30">
                        <span x-text="currentApp?.user?.name ? currentApp.user.name.charAt(0).toUpperCase() : 'P'"></span>
                    </div>
                    <div>
                        <h2 class="text-white font-bold text-base" x-text="'Kelola Lamaran: ' + (currentApp?.user?.name || '')"></h2>
                        <p class="text-slate-400 text-xs mt-0.5">
                            <span class="text-slate-200 font-medium" x-text="currentApp?.job_position"></span> · <span x-text="currentApp?.user?.email"></span>
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" @click="openPreview(currentApp.id)"
                        class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-lg text-xs font-semibold border border-slate-700 transition flex items-center gap-1.5 shadow-sm">
                        <svg class="w-3.5 h-3.5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <span>Lihat sebagai pelamar</span>
                    </button>
                    <button type="button" @click="showModal = false" class="text-slate-400 hover:text-white p-1 text-xl leading-none">
                        &times;
                    </button>
                </div>
            </div>

            <!-- Modal Body (Scrollable) -->
            <div class="p-6 overflow-y-auto space-y-5 flex-1 text-xs">
                
                <!-- 4. Penanganan Jadwal Ulang Banner -->
                <template x-if="currentApp?.attendance_status === 'reschedule_requested'">
                    <div class="p-4 bg-amber-950/40 border border-amber-600/70 rounded-xl space-y-3 shadow-inner">
                        <div class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-amber-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <div class="flex-1">
                                <span class="font-bold text-amber-300 block text-xs">
                                    Pelamar meminta jadwal ulang <span x-text="currentApp.reschedule_requested_at_formatted ? 'pada ' + currentApp.reschedule_requested_at_formatted : ''"></span>
                                </span>
                                <div class="p-2.5 mt-2 bg-slate-900/80 rounded-lg border border-amber-700/40 text-slate-200 italic leading-relaxed" x-text="'&ldquo;' + currentApp.reschedule_reason + '&rdquo;'"></div>
                            </div>
                        </div>

                        <!-- Opsi Reschedule: Atur Jadwal Baru vs Tetap pada Jadwal Lama -->
                        <div class="pt-2 flex flex-wrap items-center gap-2 border-t border-amber-700/40">
                            <button type="button" @click="focusScheduleForm()"
                                class="px-3.5 py-1.5 bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold rounded-lg text-xs transition shadow-sm">
                                Atur jadwal baru
                            </button>
                            <button type="button" @click="showKeepScheduleModal = !showKeepScheduleModal"
                                class="px-3.5 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold border border-slate-600 rounded-lg text-xs transition">
                                Tetap pada jadwal lama
                            </button>
                        </div>

                        <!-- Form Penjelasan: Tetap pada Jadwal Lama -->
                        <div x-show="showKeepScheduleModal" x-cloak class="pt-3 border-t border-amber-800/40 space-y-2">
                            <label class="block text-slate-200 font-semibold">
                                Pesan singkat ke pelamar (wajib diisi):
                            </label>
                            <textarea x-model="keepScheduleMessage" rows="2" placeholder="Contoh: Mohon maaf, jadwal wawancara tidak dapat digeser karena tim seleksi sudah diagendakan..."
                                class="w-full bg-slate-800 text-white p-2.5 rounded-lg border border-slate-600 text-xs focus:border-amber-500 focus:ring-1 focus:ring-amber-500"></textarea>
                            <div class="flex justify-end gap-2 pt-1">
                                <form :action="'/admin/applications/' + currentApp.id" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>
                                    <input type="hidden" name="action" value="keep_schedule">
                                    <input type="hidden" name="keep_schedule_message" :value="keepScheduleMessage">
                                    <input type="hidden" name="send_email" :value="sendEmail ? '1' : '0'">
                                    <button type="submit" :disabled="keepScheduleMessage.trim().length < 5"
                                        class="px-4 py-2 bg-red-600 hover:bg-red-700 disabled:bg-slate-700 disabled:cursor-not-allowed text-white font-semibold rounded-lg text-xs transition">
                                        Kirim keputusan tetap pada jadwal lama
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- 5. Jadwal Lewat, Hasil Belum Diisi Banner -->
                <template x-if="currentApp?.status === 'interview_scheduled' && currentApp?.is_past">
                    <div class="p-4 bg-blue-950/40 border border-blue-600/70 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-inner">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-blue-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <div>
                                <span class="font-bold text-blue-300 block">Sesi sudah berlangsung. Perbarui status lamaran.</span>
                                <span class="text-slate-400 text-[11px]">Silakan tentukan hasil kelanjutan evaluasi kandidat ini.</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="quickMoveStatus('awaiting_decision')"
                                class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg text-xs transition shadow-sm">
                                Pindah ke Menunggu keputusan
                            </button>
                            <button type="button" @click="quickMoveStatus('rejected')"
                                class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold border border-slate-700 rounded-lg text-xs transition">
                                Tandai Tidak lolos
                            </button>
                        </div>
                    </div>
                </template>

                <!-- Info Akun Pelamar Belum Aktif -->
                <template x-if="currentApp && !currentApp.has_account">
                    <div class="p-3.5 bg-amber-950/35 border border-amber-700/50 rounded-xl text-amber-200/90 text-xs leading-relaxed">
                        <p class="font-semibold text-amber-300 mb-0.5">Akun Portal Pelamar Belum Dibuat (Validasi CV Diperlukan)</p>
                        <p>Mengubah status ke <strong>Seleksi Berkas</strong> atau tahap selanjutnya akan otomatis mengaktifkan akun Portal Pelamar dan mengirimkan kredensial login ke email kandidat. Jika lamaran ditolak (<strong>Tidak lolos</strong>), tidak ada akun yang dibuat.</p>
                    </div>
                </template>

                <!-- Form Utama Edit Status & Jadwal -->
                <form x-ref="editForm" :action="'/admin/applications/' + (currentApp?.id || '')" method="POST" class="space-y-5">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <!-- Dropdown Status (8 status baku) -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wide mb-1.5">
                            Status Lamaran <span class="text-red-400">*</span>
                        </label>
                        <select name="status" x-model="selectedStatus" required
                            class="w-full bg-slate-800 text-white px-3.5 py-2.5 rounded-lg border border-slate-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-xs transition">
                            <?php $__currentLoopData = $statusLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sKey => $sVal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($sKey); ?>"><?php echo e($sVal); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <!-- Blok Isian Jadwal: HANYA jika status = interview_scheduled -->
                    <div x-show="selectedStatus === 'interview_scheduled'" x-cloak class="p-5 bg-slate-800/50 rounded-xl border border-slate-700 space-y-4">
                        <div class="flex items-center justify-between border-b border-slate-700/80 pb-2.5">
                            <h3 class="font-semibold text-white text-xs flex items-center gap-2">
                                <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>Rincian Jadwal Wawancara</span>
                            </h3>
                            <span class="text-[11px] text-slate-400">Wajib diisi untuk sesi seleksi</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-slate-300 font-semibold mb-1.5">
                                    Tanggal &amp; Jam (WIB) <span class="text-red-400">*</span>
                                </label>
                                <input type="datetime-local" id="modal-interview-at" name="interview_at" x-model="interviewAt"
                                    :min="selectedStatus === 'interview_scheduled' ? minDateTime : null"
                                    class="w-full bg-slate-800 text-white px-3.5 py-2 rounded-lg border border-slate-600 focus:border-blue-500 text-xs">
                                <p class="text-[11px] text-slate-400 mt-1">Hanya dapat memilih tanggal dan jam ke depan.</p>
                            </div>

                            <!-- Segmented Pill Toggle: Online vs Offline -->
                            <div>
                                <label class="block text-slate-300 font-semibold mb-1.5">
                                    Metode Wawancara <span class="text-red-400">*</span>
                                </label>
                                <div class="grid grid-cols-2 gap-2 bg-slate-800 p-1 rounded-lg border border-slate-600">
                                    <button type="button" @click="selectedMethod = 'Online'"
                                        :class="selectedMethod === 'Online' ? 'bg-blue-600 text-white font-semibold shadow-xs' : 'text-slate-300 hover:text-white'"
                                        class="py-1.5 text-xs rounded transition flex items-center justify-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        <span>Online</span>
                                    </button>
                                    <button type="button" @click="selectedMethod = 'Offline'"
                                        :class="selectedMethod === 'Offline' ? 'bg-blue-600 text-white font-semibold shadow-xs' : 'text-slate-300 hover:text-white'"
                                        class="py-1.5 text-xs rounded transition flex items-center justify-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                        <span>Offline</span>
                                    </button>
                                </div>
                                <input type="hidden" name="interview_method" :value="selectedMethod">
                            </div>
                        </div>

                        <div>
                            <label class="block text-slate-300 font-semibold mb-1.5">
                                <span x-text="selectedMethod === 'Offline' ? 'Alamat Lokasi Seleksi' : 'Link Pertemuan (Google Meet / Zoom)'"></span> <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="interview_location" x-model="interviewLocation"
                                :placeholder="selectedMethod === 'Offline' ? 'Contoh: Lt. 3 Gedung Cyber 2, Jl. HR Rasuna Said, Jakarta Selatan' : 'https://meet.google.com/xyz-abcd-efg'"
                                class="w-full bg-slate-800 text-white px-3.5 py-2.5 rounded-lg border border-slate-600 focus:border-blue-500 text-xs">
                        </div>

                        <div>
                            <label class="block text-slate-300 font-semibold mb-1.5">
                                Yang Perlu Dibawa / Disiapkan
                            </label>
                            <textarea name="interview_preparation" x-model="preparation" rows="2"
                                class="w-full bg-slate-800 text-white px-3.5 py-2 rounded-lg border border-slate-600 focus:border-blue-500 text-xs resize-none"></textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-slate-300 font-semibold mb-1.5">Nama PIC Hari H</label>
                                <input type="text" name="pic_name" x-model="picName"
                                    class="w-full bg-slate-800 text-white px-3.5 py-2 rounded-lg border border-slate-600 focus:border-blue-500 text-xs">
                            </div>
                            <div>
                                <label class="block text-slate-300 font-semibold mb-1.5">Nomor Telepon PIC</label>
                                <input type="text" name="pic_phone" x-model="picPhone" placeholder="0895321083074"
                                    class="w-full bg-slate-800 text-white px-3.5 py-2 rounded-lg border border-slate-600 focus:border-blue-500 text-xs">
                            </div>
                        </div>
                    </div>

                    <!-- Catatan untuk Pelamar + Dropdown "Pakai template" -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wide">
                                Catatan untuk Pelamar (opsional)
                            </label>
                            
                            <!-- Template Catatan Dropdown -->
                            <div class="relative" x-data="{ tmplOpen: false }">
                                <button type="button" @click="tmplOpen = !tmplOpen" @click.away="tmplOpen = false"
                                    class="text-blue-400 hover:text-blue-300 font-medium text-xs flex items-center gap-1.5 focus:outline-none bg-slate-800/80 px-2.5 py-1 rounded-md border border-slate-700">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                                    <span>Pakai template</span>
                                    <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                <div x-show="tmplOpen" x-cloak
                                    class="absolute right-0 bottom-full mb-1.5 w-72 bg-slate-800 border border-slate-700 rounded-xl shadow-2xl py-1.5 z-20 text-xs">
                                    <div class="px-3.5 py-1.5 text-[10px] text-slate-400 font-semibold uppercase tracking-wider border-b border-slate-700/80">
                                        Pilih template pesan
                                    </div>
                                    <?php $__currentLoopData = $noteTemplates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tmplText): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <button type="button" @click="applyTemplate(<?php echo \Illuminate\Support\Js::from($tmplText)->toHtml() ?>); tmplOpen = false"
                                            class="w-full text-left px-3.5 py-2.5 text-slate-300 hover:bg-slate-700 hover:text-white transition text-xs leading-snug block">
                                            <?php echo e($tmplText); ?>

                                        </button>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>

                        <textarea name="hr_note" x-model="hrNote" rows="3"
                            placeholder="Tuliskan catatan khusus atau instruksi tambahan untuk kandidat..."
                            class="w-full bg-slate-800 text-white px-3.5 py-2.5 rounded-lg border border-slate-600 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-xs resize-none"></textarea>
                    </div>

                    <!-- Checkbox: Kirim email pemberitahuan ke pelamar -->
                    <div class="pt-1">
                        <label class="inline-flex items-center gap-2.5 cursor-pointer text-slate-300 text-xs select-none p-2 rounded-lg hover:bg-slate-800/50 transition">
                            <input type="checkbox" name="send_email" value="1" x-model="sendEmail" class="w-4 h-4 rounded border-slate-600 text-blue-600 focus:ring-0">
                            <span>Kirim email pemberitahuan ke pelamar</span>
                        </label>
                    </div>

                    <!-- Ringkasan Perubahan sebelum Menyimpan -->
                    <template x-if="selectedStatus !== initialStatus">
                        <div class="p-3.5 bg-blue-950/40 border border-blue-800/60 rounded-xl text-slate-300 text-xs leading-relaxed flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-blue-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <div>
                                Status akan diubah dari <strong class="text-white" x-text="statusLabels[initialStatus] || initialStatus"></strong> ke <strong class="text-blue-300" x-text="statusLabels[selectedStatus] || selectedStatus"></strong>.
                                <span class="block mt-0.5" x-text="sendEmail ? 'Email pemberitahuan otomatis akan dikirimkan ke ' + (currentApp?.user?.email || 'pelamar') + '.' : 'Pemberitahuan email dinonaktifkan.'"></span>
                            </div>
                        </div>
                    </template>

                    <!-- Tombol Aksi Modal -->
                    <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-700/80">
                        <button type="button" @click="showModal = false"
                            class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-lg text-xs font-semibold transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold transition flex items-center gap-2 shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>

    <!-- 7. DRAWER: LIHAT SEBAGAI PELAMAR -->
    <div x-show="showPreviewDrawer" x-cloak class="fixed inset-0 z-50 flex justify-end">
        <div @click="showPreviewDrawer = false" class="absolute inset-0 bg-black/60 backdrop-blur-xs"></div>
        
        <div class="relative w-full max-w-2xl bg-white h-full shadow-2xl flex flex-col z-10 overflow-hidden">
            <div class="px-6 py-4.5 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Lihat Sebagai Pelamar</h3>
                    <p class="text-xs text-slate-500">Pratinjau persis sesuai tampilan kandidat pada portal rekrutmen</p>
                </div>
                <button type="button" @click="showPreviewDrawer = false" class="p-1.5 text-slate-400 hover:text-slate-700 text-xl leading-none">
                    &times;
                </button>
            </div>

            <div class="flex-1 overflow-y-auto p-6">
                <template x-if="previewLoading">
                    <div class="py-16 text-center text-slate-500 text-sm">
                        <svg class="w-8 h-8 text-blue-600 animate-spin mx-auto mb-2" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        <span>Memuat tampilan portal pelamar...</span>
                    </div>
                </template>
                <div x-html="previewHtml"></div>
            </div>
        </div>
    </div>

    <!-- 8. DRAWER: RIWAYAT LAMARAN -->
    <div x-show="showHistoryDrawer" x-cloak class="fixed inset-0 z-50 flex justify-end">
        <div @click="showHistoryDrawer = false" class="absolute inset-0 bg-black/60 backdrop-blur-xs"></div>
        
        <div class="relative w-full max-w-xl bg-slate-900 h-full border-l border-slate-700 shadow-2xl flex flex-col z-10 overflow-hidden">
            <div class="px-6 py-4.5 border-b border-slate-700/80 bg-slate-800/60 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-white">Riwayat &amp; Log Peristiwa</h3>
                    <p class="text-xs text-slate-400">Catatan kronologis perubahan status, jadwal, kehadiran, dan email</p>
                </div>
                <button type="button" @click="showHistoryDrawer = false" class="p-1.5 text-slate-400 hover:text-white text-xl leading-none">
                    &times;
                </button>
            </div>

            <div class="flex-1 overflow-y-auto p-6">
                <template x-if="historyLoading">
                    <div class="py-16 text-center text-slate-400 text-sm">
                        <svg class="w-8 h-8 text-blue-500 animate-spin mx-auto mb-2" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        <span>Memuat linimasa aktivitas...</span>
                    </div>
                </template>
                <div x-html="historyHtml"></div>
            </div>
        </div>
    </div>

    <!-- MODAL KONFIRMASI HAPUS (Soft Delete) -->
    <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div @click="showDeleteModal = false" class="absolute inset-0 bg-black/70 backdrop-blur-xs"></div>
        
        <div class="relative bg-slate-900 border border-slate-700 rounded-2xl w-full max-w-md p-6 z-10 shadow-2xl text-left">
            <div class="w-12 h-12 rounded-full bg-red-950/60 border border-red-800/60 text-red-400 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </div>

            <h3 class="text-base font-bold text-white">Konfirmasi Penghapusan</h3>
            <p class="text-xs text-slate-300 mt-2 leading-relaxed">
                Apakah Anda yakin ingin menghapus berkas lamaran <strong class="text-white" x-text="deleteApp?.user?.name || 'pelamar'"></strong> untuk posisi <strong class="text-white" x-text="deleteApp?.job_position || ''"></strong>?
            </p>
            <p class="text-[11px] text-slate-400 mt-1">
                Data akan dipindahkan ke arsip terhapus (soft delete) dan tidak akan ditampilkan pada daftar aktif.
            </p>

            <form :action="deleteActionUrl" method="POST" class="mt-6 flex items-center justify-end gap-3">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="button" @click="showDeleteModal = false"
                    class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-lg text-xs font-semibold transition">
                    Batal
                </button>
                <button type="submit"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-semibold transition shadow-sm">
                    Hapus lamaran
                </button>
            </form>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function applicationsManagement() {
    return {
        // Modal Kelola
        showModal: false, 
        currentApp: null,
        selectedStatus: '',
        initialStatus: '',
        selectedMethod: 'Online',
        interviewAt: '',
        minDateTime: '',
        interviewLocation: '',
        picName: '',
        picPhone: '',
        preparation: '',
        hrNote: '',
        sendEmail: true,
        showKeepScheduleModal: false,
        keepScheduleMessage: '',

        // Drawer Pratinjau Pelamar & Riwayat
        showPreviewDrawer: false,
        previewLoading: false,
        previewHtml: '',
        showHistoryDrawer: false,
        historyLoading: false,
        historyHtml: '',

        // Modal Konfirmasi Hapus
        showDeleteModal: false,
        deleteApp: null,
        deleteActionUrl: '',

        // Dropdown aksi baris aktif
        activeDropdownId: null,

        statusLabels: <?php echo \Illuminate\Support\Js::from($statusLabels)->toHtml() ?>,

        getNowMinDateTime() {
            const now = new Date();
            const pad = (n) => String(n).padStart(2, '0');
            return `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}T${pad(now.getHours())}:${pad(now.getMinutes())}`;
        },

        openEdit(app) {
            this.currentApp = app;
            this.initialStatus = app.status;
            this.selectedStatus = app.status;
            this.selectedMethod = app.interview_method ? (app.interview_method.toLowerCase() === 'offline' ? 'Offline' : 'Online') : 'Online';
            this.minDateTime = this.getNowMinDateTime();
            this.interviewAt = app.interview_at_iso || '';
            this.interviewLocation = app.interview_location || '';
            this.picName = app.pic_name || <?php echo \Illuminate\Support\Js::from($defaults['pic_name'] ?? '')->toHtml() ?>;
            this.picPhone = app.pic_phone || <?php echo \Illuminate\Support\Js::from($defaults['pic_phone'] ?? '')->toHtml() ?>;
            this.preparation = app.interview_preparation || <?php echo \Illuminate\Support\Js::from($defaults['preparation'] ?? '')->toHtml() ?>;
            this.hrNote = app.hr_note || '';
            this.sendEmail = true;
            this.showKeepScheduleModal = false;
            this.keepScheduleMessage = '';
            this.showModal = true;
        },

        openPreview(appId) {
            this.previewLoading = true;
            this.showPreviewDrawer = true;
            this.previewHtml = '';
            fetch('/admin/applications/' + appId + '/preview?partial=1')
                .then(res => res.text())
                .then(html => {
                    this.previewHtml = html;
                    this.previewLoading = false;
                })
                .catch(() => {
                    this.previewHtml = '<div class="p-6 text-red-400">Gagal memuat pratinjau pelamar.</div>';
                    this.previewLoading = false;
                });
        },

        openHistory(appId) {
            this.historyLoading = true;
            this.showHistoryDrawer = true;
            this.historyHtml = '';
            fetch('/admin/applications/' + appId + '/history')
                .then(res => res.text())
                .then(html => {
                    this.historyHtml = html;
                    this.historyLoading = false;
                })
                .catch(() => {
                    this.historyHtml = '<div class="p-6 text-red-400">Gagal memuat riwayat lamaran.</div>';
                    this.historyLoading = false;
                });
        },

        confirmDelete(app, url) {
            this.deleteApp = app;
            this.deleteActionUrl = url;
            this.showDeleteModal = true;
        },

        applyTemplate(text) {
            if (!text) return;
            if (this.hrNote && this.hrNote.trim() !== '') {
                this.hrNote += '\n' + text;
            } else {
                this.hrNote = text;
            }
        },

        focusScheduleForm() {
            this.selectedStatus = 'interview_scheduled';
            this.$nextTick(() => {
                const input = document.getElementById('modal-interview-at');
                if (input) input.focus();
            });
        },

        quickMoveStatus(newStatus) {
            if (!confirm('Ubah status lamaran ke ' + (this.statusLabels[newStatus] || newStatus) + '?')) {
                return;
            }
            this.selectedStatus = newStatus;
            this.$nextTick(() => {
                this.$refs.editForm.submit();
            });
        }
    };
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Companny-Profile\resources\views/admin/applications/index.blade.php ENDPATH**/ ?>