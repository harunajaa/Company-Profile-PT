<?php $__env->startSection('title', 'Riwayat Lamaran - Portal Kandidat PT Indostorage Solusi Teknologi'); ?>

<?php $__env->startSection('content'); ?>
<?php $__env->startComponent('pelamar.components.portal-shell', [
    'user' => $user,
    'activeNav' => 'history',
    'pageTitle' => 'Riwayat Lamaran Saya',
]); ?>
    <?php
        use App\Services\ApplicationStatusService;
    ?>

    <?php if(session('success')): ?>
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg text-sm font-medium">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-lg text-sm font-medium">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Riwayat Lamaran (<?php echo e($totalCount); ?>)</h1>
            <p class="text-sm text-slate-600 mt-0.5">Daftar lengkap pengajuan lamaran kerja Anda beserta catatan dan log tahapan seleksi.</p>
        </div>

        <?php if($eligibility['allowed']): ?>
            <a href="<?php echo e(route('lamar.form')); ?>"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#CC0000] hover:bg-red-700 text-white rounded-xl text-xs font-semibold transition shadow-xs shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Ajukan Lamaran Baru</span>
            </a>
        <?php else: ?>
            <span class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-slate-200 text-slate-600 rounded-xl text-xs font-semibold cursor-not-allowed shrink-0"
                title="<?php echo e($eligibility['message']); ?>">
                Belum Bisa Melamar Lagi
            </span>
        <?php endif; ?>
    </div>

    
    <?php if(!$eligibility['allowed']): ?>
        <?php if($eligibility['reason'] === 'cooldown'): ?>
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 sm:p-5 text-xs sm:text-sm text-amber-900">
                <p class="font-bold text-amber-950 mb-1">Masa Tunggu Lamar Ulang (<?php echo e($eligibility['cooldown_days']); ?> Hari) Sedang Berlaku</p>
                <p class="text-amber-800 leading-relaxed"><?php echo e($eligibility['message']); ?></p>
            </div>
        <?php elseif($eligibility['reason'] === 'active'): ?>
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 sm:p-5 text-xs sm:text-sm text-blue-900">
                <p class="font-bold text-blue-950 mb-1">Satu Lamaran Aktif Sedang Diproses</p>
                <p class="text-blue-800 leading-relaxed"><?php echo e($eligibility['message']); ?></p>
            </div>
        <?php elseif($eligibility['reason'] === 'accepted'): ?>
            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 sm:p-5 text-xs sm:text-sm text-emerald-900">
                <p class="font-bold text-emerald-950 mb-1">Selamat! Anda Telah Diterima</p>
                <p class="text-emerald-800 leading-relaxed"><?php echo e($eligibility['message']); ?></p>
            </div>
        <?php endif; ?>
    <?php elseif($totalCount > 0): ?>
        <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 text-xs sm:text-sm text-emerald-900 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <p class="font-bold text-emerald-950">Anda Memenuhi Syarat untuk Melamar Kembali</p>
                <p class="text-emerald-800 mt-0.5">Tidak ada lamaran aktif dan tidak ada masa tunggu yang tersisa.</p>
            </div>
            <a href="<?php echo e(route('lamar.form')); ?>" class="text-xs font-bold text-emerald-800 hover:text-emerald-950 underline shrink-0">
                Pilih Posisi &rarr;
            </a>
        </div>
    <?php endif; ?>

    
    <div class="space-y-4">
        <?php $__empty_1 = true; $__currentLoopData = $processedApplications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $sd = $app->statusData;
                $badge = $sd['badge'];
                $histories = $app->statusHistories;
            ?>
            <div x-data="{ showTimeline: <?php echo e($loop->first ? 'true' : 'false'); ?> }"
                class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 shadow-xs space-y-4">

                
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 pb-4 border-b border-slate-100">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-base sm:text-lg font-bold text-slate-900"><?php echo e($app->job_position); ?></h2>
                            <?php if($loop->first): ?>
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold uppercase tracking-wide bg-slate-900 text-white">
                                    Terbaru
                                </span>
                            <?php endif; ?>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium border <?php echo e($badge['class']); ?>">
                                <?php echo e($badge['label']); ?>

                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">
                            Diajukan pada <strong class="text-slate-700"><?php echo e($sd['created_at_formatted']); ?></strong>
                            &bull; Pembaruan terakhir: <strong class="text-slate-700"><?php echo e($sd['status_changed_at_formatted']); ?></strong>
                        </p>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <?php if($app->cv_file): ?>
                            <a href="<?php echo e($app->cv_url); ?>" target="_blank"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition">
                                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span>Unduh CV</span>
                            </a>
                        <?php endif; ?>
                        <button type="button" @click="showTimeline = !showTimeline"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-lg transition">
                            <span x-text="showTimeline ? 'Tutup Linimasa' : 'Lihat Linimasa (<?php echo e($histories->count()); ?>)'"></span>
                        </button>
                    </div>
                </div>

                
                <p class="text-sm text-slate-700"><?php echo e($sd['summary_text']); ?></p>

                <?php if($app->interview_at): ?>
                    <div class="p-3.5 rounded-lg bg-purple-50/70 border border-purple-200/80 text-xs text-purple-950 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="font-semibold">Jadwal Tes &amp; Wawancara:</span>
                            <?php echo e(ApplicationStatusService::formatDateTime($app->interview_at)); ?>

                            (<?php echo e(ucfirst(strtolower($app->interview_method ?: 'Online'))); ?>)
                        </div>
                        <?php if($app->pic_name): ?>
                            <span class="text-purple-800">PIC: <?php echo e($app->pic_name); ?></span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if(!empty($sd['hr_note'])): ?>
                    <?php echo $__env->make('pelamar.components.hr-note', [
                        'note' => $sd['hr_note'],
                        'date' => $sd['status_changed_at'],
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php endif; ?>

                
                <div x-show="showTimeline" x-cloak class="pt-3 border-t border-slate-100 space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Linimasa Perubahan Status</h3>
                    <?php if($histories->isEmpty()): ?>
                        <p class="text-xs text-slate-500">Belum ada catatan perubahan status terperinci.</p>
                    <?php else: ?>
                        <div class="space-y-2.5">
                            <?php $__currentLoopData = $histories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $hBadge = ApplicationStatusService::statusBadge($h->status, false);
                                    $ts = $h->changed_at ?? $h->created_at;
                                ?>
                                <div class="flex items-start gap-3 p-3 rounded-lg bg-slate-50 border border-slate-200/70 text-xs">
                                    <span class="w-2 h-2 rounded-full bg-slate-400 mt-1.5 shrink-0"></span>
                                    <div class="flex-1 min-w-0 space-y-1">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <div class="flex items-center gap-2">
                                                <span class="px-2 py-0.5 rounded text-[11px] font-medium border <?php echo e($hBadge['class']); ?>">
                                                    <?php echo e($hBadge['label']); ?>

                                                </span>
                                                <span class="text-slate-500 font-medium"><?php echo e($h->actor_name ?: 'Sistem'); ?></span>
                                            </div>
                                            <span class="text-slate-500 text-[11px]">
                                                <?php echo e($ts ? ApplicationStatusService::formatDateTime($ts->copy()) : '-'); ?>

                                            </span>
                                        </div>
                                        <p class="text-slate-700 leading-relaxed"><?php echo e($h->details ?: 'Status diperbarui.'); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="bg-white border border-slate-200 rounded-xl p-10 text-center space-y-3">
                <p class="text-sm font-semibold text-slate-800">Belum ada riwayat lamaran.</p>
                <p class="text-xs text-slate-500">Anda belum memiliki pengajuan lamaran kerja pada akun ini.</p>
                <div class="pt-2">
                    <a href="<?php echo e(route('lamar.form')); ?>" class="inline-block px-5 py-2.5 bg-[#CC0000] hover:bg-red-700 text-white rounded-xl text-xs font-semibold transition">
                        Lamar Pekerjaan Sekarang
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php echo $__env->renderComponent(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Companny-Profile\resources\views/pelamar-history.blade.php ENDPATH**/ ?>