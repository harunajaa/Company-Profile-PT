<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applicant Login - IndoStorage Solution</title>
    <!-- Tailwind CSS (Local first, CDN fallback) -->
    <script src="<?php echo e(asset('js/tailwindcss.js')); ?>"></script>
    <script>
        if (typeof tailwind === 'undefined') {
            document.write('<script src="https://cdn.tailwindcss.com"><\/script>');
        }
    </script>
    <style>
        body {
            background: linear-gradient(135deg, #fdf8f8 0%, #f8fafc 50%, #f1f5f9 100%);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        svg { max-width: 100%; vertical-align: middle; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4 sm:p-6 text-slate-800">
    
    <div class="w-full max-w-md">
        <!-- Card Login Pelamar Putih -->
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/70 border border-slate-200/80 overflow-hidden">
            <!-- Header Card (Warna Aksen Korporat Indostorage) -->
            <div class="px-8 py-7 bg-gradient-to-r from-red-50/80 via-white to-slate-50 border-b border-slate-100">
                <div class="inline-flex items-center gap-2 mb-2 px-2.5 py-1 rounded-full bg-red-50 border border-red-100 text-red-700">
                    <span class="w-2 h-2 rounded-full bg-red-600 animate-pulse"></span>
                    <span class="text-[11px] font-bold uppercase tracking-wider">Portal Rekrutmen</span>
                </div>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight mb-1">Applicant Portal</h1>
                <p class="text-slate-500 text-xs sm:text-sm">Masuk untuk memantau status lamaran kerja Anda</p>
            </div>
            
            <!-- Form Login -->
            <form action="<?php echo e(route('login')); ?>" method="POST" class="p-8 space-y-5">
                <?php echo csrf_field(); ?>
                
                <!-- Notifikasi Error -->
                <?php if($errors->any()): ?>
                    <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs sm:text-sm flex items-start gap-2.5">
                        <svg class="w-5 h-5 text-rose-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <span><?php echo e($errors->first()); ?></span>
                    </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs sm:text-sm flex items-start gap-2.5">
                        <svg class="w-5 h-5 text-rose-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <span><?php echo e(session('error')); ?></span>
                    </div>
                <?php endif; ?>

                <?php if(session('success')): ?>
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs sm:text-sm flex items-start gap-2.5">
                        <svg class="w-5 h-5 text-emerald-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span><?php echo e(session('success')); ?></span>
                    </div>
                <?php endif; ?>
                
                <!-- Input Email -->
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-2">Email</label>
                    <div class="relative">
                        <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus
                            placeholder="nama@email.com"
                            class="w-full px-4 py-3 bg-slate-50 hover:bg-white focus:bg-white text-slate-900 border border-slate-300 rounded-xl focus:outline-none focus:border-red-600 focus:ring-4 focus:ring-red-100 transition placeholder-slate-400 text-sm">
                    </div>
                </div>
                
                <!-- Input Password -->
                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-2">Password</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required
                            placeholder="••••••••"
                            class="w-full px-4 py-3 bg-slate-50 hover:bg-white focus:bg-white text-slate-900 border border-slate-300 rounded-xl focus:outline-none focus:border-red-600 focus:ring-4 focus:ring-red-100 transition placeholder-slate-400 text-sm">
                    </div>
                </div>
                
                <!-- Remember Me & Lamar Baru -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input type="checkbox" id="remember" name="remember" class="w-4 h-4 text-red-600 bg-white border-slate-300 rounded focus:ring-red-500">
                        <label for="remember" class="ml-2 text-xs sm:text-sm text-slate-600 select-none cursor-pointer">Ingat saya</label>
                    </div>
                    
                    <a href="<?php echo e(route('rekruitmen')); ?>" class="text-xs font-semibold text-red-600 hover:text-red-700 hover:underline transition">
                        Daftar Lowongan Kerja &rarr;
                    </a>
                </div>
                
                <!-- Tombol Submit -->
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3.5 rounded-xl transition duration-200 shadow-md shadow-red-600/20 hover:shadow-lg hover:shadow-red-600/30 text-sm">
                    Masuk ke Portal Pelamar
                </button>
            </form>
        </div>
        
        <!-- Link Kembali ke Beranda -->
        <div class="mt-6 text-center">
            <a href="/" class="text-slate-500 hover:text-slate-900 text-xs sm:text-sm font-medium transition inline-flex items-center gap-1.5">
                <span>&larr;</span> Kembali ke beranda
            </a>
        </div>
    </div>

</body>
</html>
<?php /**PATH D:\laragon\www\Companny-Profile\resources\views/auth/login.blade.php ENDPATH**/ ?>