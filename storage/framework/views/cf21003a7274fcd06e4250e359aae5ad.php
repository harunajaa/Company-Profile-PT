<?php $__env->startSection('title', 'Profil Saya - IndoStorage Career'); ?>

<?php $__env->startSection('content'); ?>
<?php $__env->startComponent('pelamar.components.portal-shell', [
    'user' => $user,
    'activeNav' => 'profile',
    'pageTitle' => 'Profil & Keamanan Akun',
]); ?>

        <?php if(session('success')): ?>
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-3.5 rounded-xl flex items-center gap-3 shadow-xs">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="text-sm font-medium"><?php echo e(session('success')); ?></span>
            </div>
        <?php endif; ?>

        <?php if(isset($errors) && $errors->any()): ?>
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-4 rounded-xl shadow-xs">
                <p class="font-bold text-xs mb-1">Periksa kembali data Anda:</p>
                <ul class="list-disc list-inside text-xs space-y-1">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Sapaan Header -->
        <div class="pb-2 border-b border-slate-200">
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Pengaturan Profil &amp; Keamanan Akun</h1>
            <p class="text-xs text-slate-500 mt-1">Perbarui data kontak Anda untuk keperluan panggilan wawancara dan administrasi rekrutmen</p>
        </div>

        <!-- Form 1: Data Diri -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 md:p-8">
            <h2 class="text-base font-bold text-slate-900 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span>Informasi Pribadi</span>
            </h2>

            <form action="<?php echo e(route('pelamar.profile.update')); ?>" method="POST" class="space-y-5">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Lengkap *</label>
                    <input type="text" name="name" value="<?php echo e(old('name', $user->name)); ?>" required 
                        class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-transparent text-sm">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Alamat Email</label>
                        <input type="email" name="email" value="<?php echo e(old('email', $user->email)); ?>" required readonly
                            class="w-full px-4 py-2.5 bg-slate-100 text-slate-600 border border-slate-300 rounded-xl text-sm cursor-not-allowed">
                        <p class="text-[11px] text-slate-500 mt-1">Email digunakan sebagai identitas akun login Anda.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nomor WhatsApp *</label>
                        <input type="text" name="phone" value="<?php echo e(old('phone', $user->phone)); ?>" required
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-transparent text-sm"
                            placeholder="08xxxxxxxxxx">
                        <p class="text-[11px] text-slate-500 mt-1">Pastikan nomor aktif untuk konfirmasi jadwal wawancara.</p>
                    </div>
                </div>

                <div class="pt-3 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <!-- Form 2: Ganti Password -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 md:p-8">
            <h2 class="text-base font-bold text-slate-900 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                <span>Perbarui Kata Sandi (Password)</span>
            </h2>

            <form action="<?php echo e(route('pelamar.password.update')); ?>" method="POST" class="space-y-5">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Password Saat Ini *</label>
                    <input type="password" name="current_password" required 
                        placeholder="Masukkan password lama Anda"
                        class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-slate-900 focus:border-transparent text-sm">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Password Baru *</label>
                        <input type="password" name="password" required 
                            placeholder="Minimal 6 karakter"
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-slate-900 focus:border-transparent text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Konfirmasi Password Baru *</label>
                        <input type="password" name="password_confirmation" required 
                            placeholder="Ulangi password baru"
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-slate-900 focus:border-transparent text-sm">
                    </div>
                </div>

                <div class="pt-3 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition shadow-sm">
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </div>

<?php echo $__env->renderComponent(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Companny-Profile\resources\views/pelamar-profile.blade.php ENDPATH**/ ?>