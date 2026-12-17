<?php $__env->startSection('title', 'Status Lamaran - Portal Kandidat PT Indostorage Solusi Teknologi'); ?>

<?php $__env->startSection('content'); ?>
<?php $__env->startComponent('pelamar.components.portal-shell', [
    'user' => $user,
    'activeNav' => 'dashboard',
    'pageTitle' => 'Status Lamaran Saya',
]); ?>

        
        <?php if(session('success')): ?>
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg text-sm font-medium flex items-center justify-between">
                <span><?php echo e(session('success')); ?></span>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-lg text-sm font-medium flex items-center justify-between">
                <span><?php echo e(session('error')); ?></span>
            </div>
        <?php endif; ?>

        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-1">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                    Halo, <?php echo e($user->name); ?>

                </h1>
                <p class="text-sm text-slate-600 mt-0.5">
                    <?php echo e($user->email); ?>

                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="<?php echo e(route('pelamar.history')); ?>"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 rounded-xl text-xs font-semibold transition">
                    <span>Riwayat Lamaran (<?php echo e($totalCount); ?>)</span>
                </a>
                <?php if(isset($eligibility) && $eligibility['allowed']): ?>
                    <a href="<?php echo e(route('lamar.form')); ?>"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-[#CC0000] hover:bg-red-700 text-white rounded-xl text-xs font-semibold transition shadow-xs">
                        <span>Ajukan Lamaran Baru</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <?php if(isset($eligibility) && !$eligibility['allowed'] && $eligibility['reason'] === 'cooldown'): ?>
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-xs sm:text-sm text-amber-900">
                <p class="font-bold text-amber-950 mb-0.5">Info Masa Tunggu Lamar Ulang</p>
                <p class="text-amber-800"><?php echo e($eligibility['message']); ?></p>
            </div>
        <?php endif; ?>

        
        <?php echo $__env->make('pelamar.components.summary-line', [
            'summaryText' => $primaryStatusData['summary_text']
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        
        <?php if($primaryStatusData['is_accepted']): ?>
            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-6 text-slate-800">
                <h2 class="text-lg font-semibold text-emerald-950">
                    Anda diterima sebagai <?php echo e($primaryStatusData['position']); ?>!
                </h2>
                <p class="text-sm text-slate-700 mt-1">
                    Selamat, Anda telah berhasil menyelesaikan seluruh rangkaian seleksi dengan hasil memenuhi kualifikasi.
                </p>

                <div class="mt-4 pt-4 border-t border-emerald-200/60">
                    <p class="text-xs font-semibold text-slate-900 uppercase tracking-wide mb-2">Langkah berikutnya:</p>
                    <ol class="list-decimal list-inside text-sm text-slate-700 space-y-1.5 font-normal">
                        <li>Lengkapi dokumen administrasi dan berkas identitas resmi.</li>
                        <li>Periksa dan pelajari surat penawaran resmi (Offering Letter) yang dikirimkan ke email Anda.</li>
                        <li>Konfirmasikan kesediaan dan tanggal mulai bekerja kepada tim HRD.</li>
                    </ol>
                </div>

                <div class="mt-5">
                    <a href="https://wa.me/62895321083074?text=<?php echo e(urlencode('Halo HRD PT Indostorage Solusi Teknologi, saya ' . $user->name . ' mengonfirmasi penerimaan penawaran kerja untuk posisi ' . $primaryStatusData['position'] . '.')); ?>" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center justify-center px-4 py-2.5 min-h-[40px] text-sm font-medium text-white bg-emerald-700 hover:bg-emerald-800 rounded-lg transition focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                        Hubungi HRD untuk konfirmasi
                    </a>
                </div>
            </div>
        <?php endif; ?>

        
        <?php if($primaryStatusData['is_rejected']): ?>
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-6 text-slate-700">
                <p class="text-sm leading-relaxed text-slate-800 font-normal">
                    Terima kasih telah mengikuti proses seleksi. Saat ini kami belum dapat melanjutkan lamaran Anda untuk posisi ini.
                </p>

                <div class="mt-4 pt-4 border-t border-slate-200/80 flex flex-wrap items-center gap-3">
                    <form action="<?php echo e(route('pelamar.save_for_next', $primaryApp?->id ?? 1)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit"
                            class="inline-flex items-center justify-center px-4 py-2 min-h-[40px] text-sm font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-100 rounded-lg transition focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                            Simpan data saya untuk lowongan berikutnya
                        </button>
                    </form>

                    <a href="<?php echo e(route('rekruitmen')); ?>"
                        class="inline-flex items-center justify-center px-4 py-2 min-h-[40px] text-sm font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-100 rounded-lg transition focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                        Lihat lowongan lain
                    </a>
                </div>
            </div>
        <?php endif; ?>

        
        <?php if($primaryStatusData['show_schedule_card']): ?>
            <?php echo $__env->make('pelamar.components.schedule-card', [
                'app' => $primaryApp,
                'schedule' => $primaryStatusData['schedule'],
                'userName' => $user->name,
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endif; ?>

        
        <div class="space-y-6">
            <?php $__empty_1 = true; $__currentLoopData = $processedApplications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $appStatusData = $app->statusData;
                    $badge = $appStatusData['badge'];
                    $showPositionBadge = !empty($appStatusData['show_position_badge']);
                ?>
                <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-xs space-y-5">
                    
                    
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                        <div>
                            <div class="flex flex-wrap items-center gap-2.5">
                                <h2 class="text-lg font-semibold text-slate-900">
                                    <?php echo e($app->job_position); ?>

                                </h2>
                                
                                
                                <?php if($showPositionBadge): ?>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium border <?php echo e($badge['class']); ?>">
                                        <span><?php echo e($badge['label']); ?></span>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">
                                Diajukan pada <?php echo e($appStatusData['created_at_formatted']); ?>

                            </p>
                        </div>

                        
                        <div class="shrink-0 flex items-center gap-2">
                            <?php if($app->cv_file): ?>
                                <a href="<?php echo e(asset($app->cv_file)); ?>" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 min-h-[40px] text-xs font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-lg transition focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span>Unduh CV</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    
                    <?php echo $__env->make('pelamar.components.application-stepper', [
                        'stepper' => $appStatusData['stepper']
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    
                    <?php if(!empty($appStatusData['show_note_below_stepper'])): ?>
                        <?php echo $__env->make('pelamar.components.hr-note', [
                            'note' => $appStatusData['hr_note'],
                            'date' => $appStatusData['status_changed_at'],
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php endif; ?>

                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="bg-white border border-slate-200 rounded-xl p-8 text-center text-slate-600">
                    <p class="text-sm">Belum ada berkas lamaran yang diajukan.</p>
                </div>
            <?php endif; ?>
        </div>

<?php echo $__env->renderComponent(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Companny-Profile\resources\views/pelamar-dashboard.blade.php ENDPATH**/ ?>