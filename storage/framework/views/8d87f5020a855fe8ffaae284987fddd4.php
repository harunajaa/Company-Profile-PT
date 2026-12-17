<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'IndoStorage - IT Consulting & System Integrator'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', 'Trusted Data Center, Cloud Storage, and IT Infrastructure solutions for your enterprise.'); ?>">

    <link rel="icon" href="images/logojudul.png" type="image/png">

    <!-- Intersect Plugin (Local first, CDN fallback) -->
    <script defer src="<?php echo e(asset('js/alpine-intersect.min.js')); ?>"></script>
    <!-- Alpine.js (Local first, CDN fallback) -->
    <script defer src="<?php echo e(asset('js/alpine.min.js')); ?>"></script>
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            if (typeof Alpine === 'undefined') {
                const s = document.createElement('script');
                s.src = 'https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js';
                s.defer = true;
                document.head.appendChild(s);
            }
        });
    </script>
    <!-- Tailwind CSS (Local first, CDN fallback) -->
    <script src="<?php echo e(asset('js/tailwindcss.js')); ?>"></script>
    <script>
        if (typeof tailwind === 'undefined') {
            document.write('<script src="https://cdn.tailwindcss.com"><\/script>');
        }
    </script>
    <script>
        if (typeof tailwind !== 'undefined') {
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            primary: {
                                50: '#eff6ff',
                                100: '#dbeafe',
                                500: '#CC0000',
                                600: '#CC0000',
                                700: '#CC0000',
                                900: '#CC0000',
                            },
                            dark: '#000000',
                        }
                    }
                }
            };
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-white text-slate-800 antialiased">

    <!-- ============ NAVBAR ============ -->
    <header class="fixed top-0 left-0 w-full bg-white/95 backdrop-blur-sm shadow-sm z-50">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            
            <!-- BAGIAN KIRI: LOGO & MENU NAVIGASI (Digeser ke Kiri) -->
            <div class="flex items-center gap-10">
                <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-2">
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="IndoStorage" width="200" height="50">
                </a>

                <!-- Menu Navigasi Desktop -->
                <div class="hidden lg:flex items-center gap-8">
                    <a href="<?php echo e(route('home')); ?>" class="relative inline-block text-sm font-semibold transition-colors duration-300 <?php echo e(request()->routeIs('home') ? 'text-primary-600' : 'text-slate-600 hover:text-primary-600'); ?> after:absolute after:-bottom-1 after:left-0 after:h-[1px] after:w-0 after:bg-primary-600 after:transition-all after:duration-300 hover:after:w-full">
                        <?php echo e(__('navbar.home')); ?>

                    </a>
                    
                    <a href="<?php echo e(route('about')); ?>" class="relative inline-block text-sm font-semibold transition-colors duration-300 <?php echo e(request()->routeIs('about') ? 'text-red-600' : 'text-slate-600 hover:text-red-600'); ?> after:absolute after:-bottom-1 after:left-0 after:h-[1px] after:w-0 after:bg-red-600 after:transition-all after:duration-300 hover:after:w-full">
                        <?php echo e(__('navbar.about')); ?>

                    </a>
                    
                    <!-- Wrapper Utama Services -->
                    <div class="group relative inline-block py-2">
                        <a href="#" class="relative inline-flex items-center gap-1 text-sm font-semibold transition-colors duration-300 <?php echo e(request()->routeIs('services*') ? 'text-red-600' : 'text-slate-600 hover:text-red-600'); ?> after:absolute after:-bottom-1 after:left-0 after:h-[1px] after:w-0 after:bg-red-600 after:transition-all after:duration-300 hover:after:w-full">
                            <?php echo e(__('navbar.services')); ?>

                            <!-- Icon panah bawah kecil -->
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </a>

                        <!-- AREA JEMBATAN HOVER -->
                        <div class="absolute left-0 top-full z-50 hidden pt-2 group-hover:block">
                            <!-- Kotak Putih Dropdown -->
                            <div class="w-56 border border-slate-100 bg-white p-5 shadow-lg">
                                <ul class="flex flex-col gap-4">
                                    <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li>
                                            <a href="<?php echo e(url('services/' . $service->slug)); ?>" class="relative inline-block text-sm font-medium text-slate-800 transition-colors duration-300 hover:text-red-600 after:absolute after:-bottom-1 after:left-0 after:h-[1px] after:w-0 after:bg-red-600 after:transition-all after:duration-300 hover:after:w-full">
                                                <?php echo e($service->title); ?>

                                            </a>
                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <a href="<?php echo e(route('portfolio')); ?>" class="relative inline-block text-sm font-semibold transition-colors duration-300 <?php echo e(request()->routeIs('portfolio*') ? 'text-red-600' : 'text-slate-600 hover:text-red-600'); ?> after:absolute after:-bottom-1 after:left-0 after:h-[1px] after:w-0 after:bg-red-600 after:transition-all after:duration-300 hover:after:w-full">
                        <?php echo e(__('navbar.insight')); ?>

                    </a>  
                    
                    <a href="<?php echo e(route('contact')); ?>" class="relative inline-block text-sm font-semibold transition-colors duration-300 <?php echo e(request()->routeIs('contact') ? 'text-red-600' : 'text-slate-600 hover:text-red-600'); ?> after:absolute after:-bottom-1 after:left-0 after:h-[1px] after:w-0 after:bg-red-600 after:transition-all after:duration-300 hover:after:w-full">
                        <?php echo e(__('navbar.contact')); ?>

                    </a>

                    <!-- Tambahan Menu Career sesuai request -->
                    <a href="<?php echo e(route('rekruitmen')); ?>" class="relative inline-block text-sm font-semibold transition-colors duration-300 <?php echo e(request()->routeIs('rekruitmen') ? 'text-red-600' : 'text-slate-600 hover:text-red-600'); ?> after:absolute after:-bottom-1 after:left-0 after:h-[1px] after:w-0 after:bg-red-600 after:transition-all after:duration-300 hover:after:w-full">
                        <?php echo e(__('navbar.career')); ?>

                    </a>
                </div>
            </div>

            <!-- BAGIAN KANAN: TOMBOL -->
            <div class="hidden lg:flex items-center gap-4">
                <div class="flex items-center gap-2">
                    <!-- Tombol 1: Login Pelamar (Merah ke Hitam) -->
                    <a href="<?php echo e(route('login')); ?>" class="group relative inline-flex justify-center items-center px-6 py-3 bg-red-600 text-white text-sm font-semibold transition-colors duration-300 hover:bg-black overflow-hidden">
                        <span class="transition-all duration-300 ease-out transform group-hover:-translate-y-8 group-hover:opacity-0"><?php echo e(__('navbar.applicant_login')); ?></span>
                        <span class="absolute transition-all duration-300 ease-out transform translate-y-8 opacity-0 group-hover:translate-y-0 group-hover:opacity-100"><?php echo e(__('navbar.applicant_login')); ?></span>
                    </a>
                    <!-- Tombol 2: Ready to Talk? (Memanggil Sidebar, Animasi asli dipertahankan) -->
                    <button onclick="toggleSidebar()" type="button" class="group relative inline-flex justify-center items-center px-6 py-3 bg-black text-white text-sm font-semibold transition-colors duration-300 hover:bg-red-600 overflow-hidden cursor-pointer">
                        <span class="transition-all duration-300 ease-out transform group-hover:-translate-y-8 group-hover:opacity-0"><?php echo e(__('navbar.ready')); ?></span>
                        <span class="absolute transition-all duration-300 ease-out transform translate-y-8 opacity-0 group-hover:translate-y-0 group-hover:opacity-100"><?php echo e(__('navbar.ready')); ?></span>
                    </button>
                </div>
            </div>

            <!-- Tombol Menu Mobile -->
            <button id="mobile-menu-btn" class="lg:hidden text-slate-700" aria-label="Toggle menu">
                <svg id="icon-open" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg id="icon-close" class="w-7 h-7 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden lg:hidden pb-6">
            <div class="flex flex-col gap-4">
                <a href="<?php echo e(route('home')); ?>" class="relative inline-block text-sm font-semibold text-slate-700 transition-colors duration-300 hover:text-red-600 after:absolute after:-bottom-1 after:left-0 after:h-[1px] after:w-0 after:bg-red-600 after:transition-all after:duration-300 hover:after:w-full"><?php echo e(__('navbar.home')); ?></a>
                <a href="<?php echo e(route('about')); ?>" class="relative inline-block text-sm font-semibold text-slate-700 transition-colors duration-300 hover:text-red-600 after:absolute after:-bottom-1 after:left-0 after:h-[1px] after:w-0 after:bg-red-600 after:transition-all after:duration-300 hover:after:w-full"><?php echo e(__('navbar.about')); ?></a>
                <a href="<?php echo e(route('home')); ?>#services" class="relative inline-block text-sm font-semibold text-slate-700 transition-colors duration-300 hover:text-red-600 after:absolute after:-bottom-1 after:left-0 after:h-[1px] after:w-0 after:bg-red-600 after:transition-all after:duration-300 hover:after:w-full"><?php echo e(__('navbar.services')); ?></a>
                <a href="<?php echo e(route('portfolio')); ?>" class="relative inline-block text-sm font-semibold text-slate-700 transition-colors duration-300 hover:text-red-600 after:absolute after:-bottom-1 after:left-0 after:h-[1px] after:w-0 after:bg-red-600 after:transition-all after:duration-300 hover:after:w-full"><?php echo e(__('navbar.portfolio')); ?></a>
                <a href="<?php echo e(route('rekruitmen')); ?>" class="relative inline-block text-sm font-semibold text-slate-700 transition-colors duration-300 hover:text-red-600 after:absolute after:-bottom-1 after:left-0 after:h-[1px] after:w-0 after:bg-red-600 after:transition-all after:duration-300 hover:after:w-full"><?php echo e(__('navbar.career')); ?></a>
                
                <div class="flex flex-col gap-2 mt-2">
                    <!-- Tombol Mobile 1 -->
    <a href="<?php echo e(route('login')); ?>" class="inline-flex justify-center items-center px-6 py-3 bg-red-600 text-white text-sm font-semibold transition-colors duration-300 hover:bg-black"><?php echo e(__('navbar.applicant_login')); ?></a><button onclick="toggleSidebar()" class="inline-flex justify-center items-center px-6 py-3 bg-black text-white text-sm font-semibold transition-colors duration-300 hover:bg-red-600"><?php echo e(__('navbar.ready')); ?></button>
                </div>
            </div>
        </div>
    </nav>
</header>

    <main class="pt-20">
        <?php echo $__env->yieldContent('content'); ?>
    </main>


    <!-- ============ FOOTER ============ -->
    <footer class="bg-black text-white font-sans">
    <div class="max-w-7xl mx-auto px-6 pt-12 pb-16 border-b border-neutral-800 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <div class="inline-block bg-[#1f0a0a] text-[#ff2b2b] text-xs font-medium px-2 py-1 mb-3">
                <?php echo e(__('footer.action')); ?>

            </div>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-normal leading-tight">
                <?php echo e(__('footer.transform')); ?>

            </h2>
        </div>
        <a href="<?php echo e(route('contact')); ?>" class="group relative inline-flex justify-center items-center px-6 py-3 bg-red-600 text-white font-medium text-sm transition-colors duration-300 hover:bg-white hover:text-black overflow-hidden">
    
    <!-- Konten Pertama: Bergerak ke atas dan memudar -->
    <span class="flex items-center gap-2 transition-all duration-300 ease-out transform group-hover:-translate-y-8 group-hover:opacity-0">
        <?php echo e(__('navbar.book_call')); ?>

    </span>
    
    <!-- Konten Kedua: Muncul dari bawah dan menjadi jelas -->
    <span class="absolute flex items-center gap-2 transition-all duration-300 ease-out transform translate-y-8 opacity-0 group-hover:translate-y-0 group-hover:opacity-100">
        <?php echo e(__('navbar.book_call')); ?>

    </span>

</a>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-12 border-b border-neutral-800">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-16">
            <div>
                <h3 class="text-base font-semibold mb-1"><?php echo e(__('footer.company')); ?></h3>
                <p class="text-sm text-neutral-400 mb-6"><?php echo e(__('footer.it')); ?></p>
                
                <ul class="space-y-3 text-xs text-neutral-300">
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-[#cc0000] mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 2H9c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-6 16h-2v-2h2v2zm0-4h-2v-2h2v2zm0-4h-2V8h2v2zm4 8h-2v-2h2v2zm0-4h-2v-2h2v2zm0-4h-2V8h2v2zM7 10H5v10h2v2H3V10c0-1.1.9-2 2-2h2v2z"/>
                        </svg>
                        <span>Jl. Pramuka 1 , Mampang, Pancoran Mas, Kota Depok, Jawa Barat 16433</span>
                    </li>
                </ul>
            </div>

            <div class="md:pl-12">
                <h3 class="text-base font-semibold mb-6">Contact</h3>
                <ul class="space-y-3 text-xs text-neutral-300">
                    <li class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-[#cc0000] flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                        </svg>
                        <a href="mailto:info@indostorage.co.id" class="hover:underline">info@indostorage.co.id</a>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-[#cc0000] flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                        </svg>
                        <span>+6221 3042 0653 (Hotline)</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-[#cc0000] flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                        </svg>
                        <span>+6221 1723 1563 (DID)</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-[#cc0000] flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm6 12H6v-1c0-2 4-3.1 6-3.1s6 1.1 6 3.1v1z"/>
                        </svg>
                        <span>+6221 1723 1563 (Fax)</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-6 flex flex-col sm:flex-row justify-between items-center text-xs text-neutral-300 gap-4">
        <p>&copy; <?php echo e(__('footer.company')); ?>. All Rights Reserved.</p>
        <div class="flex gap-6">
            <a href="#" class="hover:underline"><?php echo e(__('footer.terms')); ?></a>
            <a href="#" class="hover:underline"><?php echo e(__('footer.privacy')); ?></a>
        </div>
    </div>
</footer>
<!-- SIDEBAR / OFFCANVAS FORM -->
<div id="sidebarContact" class="fixed inset-y-0 right-0 w-full md:w-[450px] bg-white shadow-2xl transform translate-x-full transition-transform duration-300 ease-in-out z-[60]">
    <div class="p-8 h-full flex flex-col overflow-y-auto">
        
        <!-- Header Sidebar -->
        <div class="flex justify-between items-start mb-6">
            <div class="pr-4">
                <h2 class="text-3xl font-semibold text-slate-900"><?php echo e(__('footer.call')); ?></h2>
                <p class="text-sm text-slate-500 mt-3 leading-relaxed">
                    <?php echo e(__('footer.transform')); ?>

                </p>
            </div>
            <!-- Tombol Close (X) -->
            <button onclick="toggleSidebar()" class="text-slate-400 hover:text-red-600 transition p-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Form Input -->
        <form action="#" method="POST" class="space-y-5 flex-1 mt-4">
            <?php echo csrf_field(); ?>
            <div>
                <input type="text" name="name" placeholder="<?php echo e(__('contact.name')); ?>" class="w-full bg-slate-50 border border-slate-200 p-4 text-sm focus:outline-none focus:border-red-600 focus:ring-1 focus:ring-red-600 transition" required>
            </div>
            <div>
                <input type="email" name="email" placeholder="<?php echo e(__('contact.email')); ?>" class="w-full bg-slate-50 border border-slate-200 p-4 text-sm focus:outline-none focus:border-red-600 focus:ring-1 focus:ring-red-600 transition" required>
            </div>
            <div>
                <textarea name="message" placeholder="<?php echo e(__('contact.message')); ?>" rows="6" class="w-full bg-slate-50 border border-slate-200 p-4 text-sm focus:outline-none focus:border-red-600 focus:ring-1 focus:ring-red-600 transition resize-none" required></textarea>
            </div>
            
            <button type="submit" class="w-full bg-black hover:bg-red-600 text-white font-semibold py-4 mt-6 transition duration-300">
                <?php echo e(__('contact.submit')); ?>

            </button>
        </form>
    </div>
</div>

<!-- OVERLAY BACKGROUND GELAP -->
<div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/40 z-[55] hidden transition-opacity duration-300 backdrop-blur-sm"></div>

<!-- SCRIPT UNTUK MEMUNCULKAN SIDEBAR -->
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebarContact');
        const overlay = document.getElementById('sidebarOverlay');

        sidebar.classList.toggle('translate-x-full');
        overlay.classList.toggle('hidden');
    }
</script>
    <script>
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        const iconOpen = document.getElementById('icon-open');
        const iconClose = document.getElementById('icon-close');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
            iconOpen.classList.toggle('hidden');
            iconClose.classList.toggle('hidden');
        });
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
<?php echo $__env->make('pages.back-to-top', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>  
</body>
</html>
<?php /**PATH D:\laragon\www\Companny-Profile\resources\views/layouts/app.blade.php ENDPATH**/ ?>