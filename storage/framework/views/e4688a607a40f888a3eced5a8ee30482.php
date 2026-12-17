<?php $__env->startSection('title', __('career.apply')); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-20 px-6">
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-xl p-8 border border-slate-200">
        
        <?php if(isset($user) && $user): ?>
            <div class="mb-6 p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-900 text-sm flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-xs">
                        <?php echo e(strtoupper(substr($user->name, 0, 2))); ?>

                    </div>
                    <div>
                        <p class="font-semibold text-slate-800">Login sebagai: <?php echo e($user->name); ?></p>
                        <p class="text-xs text-slate-500"><?php echo e($user->email); ?></p>
                    </div>
                </div>
                <a href="<?php echo e(route('pelamar.dashboard')); ?>" class="text-xs font-semibold text-blue-600 hover:text-blue-800 underline">
                    Dashboard &rarr;
                </a>
            </div>
        <?php endif; ?>

        <h1 class="text-3xl font-extrabold text-slate-900 mb-2"><?php echo e(__('career.apply')); ?></h1>
        <p class="text-slate-600 mb-6 text-sm">Lengkapi formulir di bawah untuk melamar posisi yang tersedia di PT Indostorage Solusi Teknologi</p>

        <?php if(session('success')): ?>
            <div class="bg-emerald-50 border border-emerald-300 text-emerald-900 px-5 py-4 rounded-xl mb-6 shadow-sm">
                <div class="flex items-start gap-2.5">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div class="text-sm leading-relaxed">
                        <p class="font-bold text-emerald-950 mb-1">Lamaran Berhasil Dikirim</p>
                        <p><?php echo e(session('success')); ?></p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if(isset($errors) && $errors->any()): ?>
            <div class="bg-red-50 border border-red-300 text-red-800 px-5 py-4 rounded-xl mb-6 shadow-sm">
                <div class="flex items-center gap-2 font-bold mb-1">
                    <svg class="w-5 h-5 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Pengajuan Lamaran Belum Dapat Diproses:</span>
                </div>
                <ul class="list-disc list-inside text-sm space-y-1 pl-1">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php
            $availablePositions = $availablePositions ?? [
                'System Engineer',
                'DevOps Engineer',
                'Security Engineer',
            ];
            $isBlocked = isset($eligibility) && ($eligibility['allowed'] ?? true) === false;
            $blockReason = $eligibility['reason'] ?? null;
        ?>

        <?php if($isBlocked): ?>
            <div class="bg-amber-50 border border-amber-300 text-amber-900 p-5 rounded-xl mb-6">
                <p class="font-bold text-base mb-1">
                    <?php if($blockReason === 'cooldown'): ?>
                        Masa Tunggu Lamar Ulang Masih Berlangsung
                    <?php elseif($blockReason === 'accepted'): ?>
                        Anda Sudah Dinyatakan Diterima
                    <?php else: ?>
                        Anda Masih Memiliki Lamaran Aktif
                    <?php endif; ?>
                </p>
                <p class="text-xs text-amber-800 leading-relaxed">
                    <?php echo e($eligibility['message']); ?>

                </p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="<?php echo e(route('pelamar.dashboard')); ?>" class="inline-block px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-xs font-bold transition shadow">
                        Kembali ke Dashboard
                    </a>
                    <a href="<?php echo e(route('pelamar.history')); ?>" class="inline-block px-4 py-2 bg-white border border-amber-300 hover:bg-amber-100 text-amber-900 rounded-lg text-xs font-bold transition">
                        Lihat Riwayat Lamaran
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('lamar.store')); ?>" method="POST" enctype="multipart/form-data" class="space-y-5">
            <?php echo csrf_field(); ?>
            
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap *</label>
                <input type="text" name="name" value="<?php echo e(old('name', $user->name ?? '')); ?>" required 
                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Email *</label>
                <input type="email" name="email" value="<?php echo e(old('email', $user->email ?? '')); ?>" required 
                    <?php echo e(isset($user) && $user ? 'readonly' : ''); ?>

                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent text-sm <?php echo e(isset($user) && $user ? 'bg-slate-100 text-slate-600 cursor-not-allowed' : ''); ?>">
                <?php if(isset($user) && $user): ?>
                    <p class="text-xs text-slate-500 mt-1">Terkunci ke akun Anda yang sedang aktif</p>
                <?php else: ?>
                    <p class="text-xs text-slate-500 mt-1">Akun login Portal Pelamar akan diaktifkan &amp; dikirim ke email ini setelah CV Anda lolos validasi admin.</p>
                <?php endif; ?>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nomor WhatsApp *</label>
                <input type="text" name="phone" value="<?php echo e(old('phone', $user->phone ?? '')); ?>" required 
                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent text-sm"
                    placeholder="08xxxxxxxxxx">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Posisi yang Dilamar *</label>
                <select name="job_position" required <?php echo e($isBlocked ? 'disabled' : ''); ?>

                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent text-sm <?php $__errorArgs = ['job_position'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50/40 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <option value="">-- Pilih Posisi Pekerjaan --</option>
                    <?php $__currentLoopData = $availablePositions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pos): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($pos); ?>" <?php echo e(old('job_position') === $pos ? 'selected' : ''); ?>>
                            <?php echo e($pos); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['job_position'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-xs text-red-600 mt-1.5 font-medium"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <p class="text-xs text-slate-500 mt-1">Setiap pelamar maksimal memiliki 1 lamaran aktif dalam satu waktu.</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Upload CV (PDF) *</label>
                <input type="file" name="cv" accept=".pdf" required <?php echo e($isBlocked ? 'disabled' : ''); ?>

                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent text-sm file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
                <p class="text-xs text-slate-500 mt-1">Maksimal 2MB, wajib berupa berkas PDF asli yang valid (divalidasi oleh admin).</p>
            </div>

            <div class="pt-4">
                <button type="submit" <?php echo e($isBlocked ? 'disabled' : ''); ?>

                    class="w-full <?php echo e($isBlocked ? 'bg-slate-400 cursor-not-allowed' : 'bg-red-600 hover:bg-red-700 shadow-md hover:shadow-lg'); ?> text-white font-semibold py-3 px-6 rounded-lg transition duration-200 text-sm">
                    <?php echo e($isBlocked ? 'Belum Dapat Mengajukan Lamaran Baru' : 'Kirim Lamaran Pekerjaan'); ?>

                </button>
            </div>

            <?php if(auth()->guard()->guest()): ?>
                <p class="text-sm text-slate-600 text-center mt-4">
                    Sudah punya akun pelamar? <a href="<?php echo e(route('login')); ?>" class="text-red-600 font-semibold hover:underline">Login di sini</a>
                </p>
            <?php endif; ?>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Companny-Profile\resources\views/lamar-form.blade.php ENDPATH**/ ?>