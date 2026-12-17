<?php $__env->startSection('title', 'IndoStorage Solution - IT Infrastructure & Data Storage Provider'); ?>

<?php $__env->startSection('content'); ?>

<!-- HERO SECTION -->
<section class="relative bg-cover bg-center py-20 lg:py-28 min-h-screen flex items-center" style="background-image: url('<?php echo e(asset('images/hero-server-room.jpg')); ?>');">
    <div class="absolute inset-0 bg-black/60"></div>

    <div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10 w-full">
        <div class="grid lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-7 text-white space-y-6">
                <div class="inline-block px-3 py-1 bg-slate-800/80 border border-slate-700 text-xs font-medium tracking-wide">
                    <?php echo e(__('hero.tagline')); ?>

                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight tracking-tight">
                    <?php echo e(__('hero.title')); ?>

                </h1>

                <p class="text-base sm:text-lg text-slate-300 font-light max-w-xl">
                    Seamless IT Integration. Faster Business Growth.<br>
                    We Simplify Complexity, So You Can Focus on Growth.
                </p>

                <div class="pt-4">
                <a href="#services" class="group relative inline-flex justify-center items-center px-6 py-3 bg-red-600 text-white font-medium text-sm transition-colors duration-300 hover:bg-white hover:text-black overflow-hidden">
    
    <!-- Konten Pertama: Bergerak ke atas dan memudar -->
    <span class="flex items-center gap-2 transition-all duration-300 ease-out transform group-hover:-translate-y-8 group-hover:opacity-0">
        <?php echo e(__('hero.learn_more')); ?>

        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
        </svg>
    </span>
    
    <!-- Konten Kedua: Muncul dari bawah dan menjadi jelas -->
    <span class="absolute flex items-center gap-2 transition-all duration-300 ease-out transform translate-y-8 opacity-0 group-hover:translate-y-0 group-hover:opacity-100">
        <?php echo e(__('hero.learn_more')); ?>

        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
        </svg>
    </span>

</a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="bg-white p-8 shadow-2xl text-slate-800">
                    <h2 class="text-2xl font-bold text-slate-900 mb-2"><?php echo e(__('hero.consultation')); ?></h2>
                    <p class="text-sm text-slate-500 mb-6 leading-relaxed">
                        Fill out the form below, and we'll arrange a consultation at a time most suitable for you.
                    </p>

                    <?php if(session('success')): ?>
                        <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs leading-relaxed">
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>

                    <?php if($errors->any()): ?>
                        <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 text-xs leading-relaxed">
                            <ul class="list-disc list-inside space-y-1">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php elseif(session('error')): ?>
                        <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 text-xs leading-relaxed">
                            <?php echo e(session('error')); ?>

                        </div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('consultation.store')); ?>" method="POST" class="space-y-4">
                        <?php echo csrf_field(); ?>
                        
                        <input type="hidden" name="_form_time" value="<?php echo e(\Illuminate\Support\Facades\Crypt::encrypt(time())); ?>">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <input type="text" name="name" value="<?php echo e(old('name')); ?>" placeholder="<?php echo e(__('hero.your_name')); ?> *" required class="w-full px-3 py-2.5 text-sm border border-slate-300 focus:outline-none focus:border-slate-500">
                            </div>
                            <div>
                                <input type="text" name="company" value="<?php echo e(old('company')); ?>" placeholder="<?php echo e(__('hero.company')); ?>" class="w-full px-3 py-2.5 text-sm border border-slate-300 focus:outline-none focus:border-slate-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <input type="tel" name="phone" value="<?php echo e(old('phone')); ?>" placeholder="<?php echo e(__('hero.phone')); ?> *" required class="w-full px-3 py-2.5 text-sm border border-slate-300  focus:outline-none focus:border-slate-500">
                            </div>
                            <div>
                                <input type="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="<?php echo e(__('hero.email')); ?> *" required class="w-full px-3 py-2.5 text-sm border border-slate-300 rounded focus:outline-none focus:border-slate-500">
                            </div>
                        </div>

<div>
    <textarea name="message" rows="4" placeholder="<?php echo e(__('hero.anything')); ?>" class="w-full px-3 py-2.5 text-sm border border-slate-300 focus:outline-none focus:border-slate-500 resize-y min-h-[110px]"><?php echo e(old('message')); ?></textarea>
</div>
                        <div class="flex items-start gap-2 pt-1">
                            <input type="checkbox" id="privacy" required class="mt-1 h-4 w-4  border-slate-300 text-rose-500 focus:ring-rose-500">
                            <label for="privacy" class="text-xs text-slate-600">
                                <?php echo e(__('hero.privacy')); ?> <a href="#" class="underline font-semibold text-slate-900"><?php echo e(__('footer.privacy')); ?></a>.
                            </label>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="w-full py-3 bg border-0 bg-[#e57373] hover:bg-[#ef5350] text-white font-medium text-sm  transition duration-200">
                                <?php echo e(__('hero.submit')); ?>

                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Simpan kode ini di dalam file view Laravel kamu, misalnya di resources/views/home.blade.php -->

<section class="bg-[#f7f8f9] py-20 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Wadah Flexbox untuk 3 Kolom -->
        <div class="flex flex-col lg:flex-row items-center justify-between gap-10 lg:gap-16">
            
            <!-- 1. Kolom Kiri: Judul -->
            <div class="w-full lg:w-1/3">
                <h2 class="text-4xl lg:text-5xl font-medium text-black leading-tight">
                    <?php echo e(__('hero.big_small')); ?>

                </h2>
            </div>

            <!-- 2. Kolom Tengah: Teks Deskripsi -->
            <div class="w-full lg:w-1/3">
                <p class="text-slate-600 text-base leading-relaxed">
                    From startups to enterprises and government institutions, we deliver the right technology solutions powered by our certified expertise to help your business grow, compete, and thrive in the digital era.
                </p>
            </div>

            <!-- 3. Kolom Kanan: Tombol -->
            <div class="w-full lg:w-1/3 flex lg:justify-end">
                
                <a href="<?php echo e(url('/about')); ?>" class="group relative inline-flex items-center justify-center bg-black text-white px-8 py-4 text-sm font-medium hover:bg-red-600 transition-colors duration-300 overflow-hidden">
    
    <!-- Konten Pertama: Bergerak ke atas dan memudar -->
    <span class="flex items-center transition-all duration-300 ease-out transform group-hover:-translate-y-8 group-hover:opacity-0">
        <?php echo e(__('hero.about_us')); ?>

        <svg class="w-4 h-4 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
        </svg>
    </span>
    
    <!-- Konten Kedua: Muncul dari bawah dan menjadi jelas -->
    <span class="absolute flex items-center transition-all duration-300 ease-out transform translate-y-8 opacity-0 group-hover:translate-y-0 group-hover:opacity-100">
        <?php echo e(__('hero.about_us')); ?>

        <svg class="w-4 h-4 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
        </svg>
    </span>

</a>
            </div>

        </div>
        
    </div>
</section>

<!-- KEUNGGULAN -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-primary-600 font-semibold text-sm uppercase tracking-wide">Why Choose Us</span>
            <h2 class="text-3xl lg:text-4xl font-extrabold text-dark mt-3"><?php echo e(__('features.title')); ?></h2>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="p-8 border border-slate-100 hover:shadow-xl transition">
                <div class="w-14 h-14 bg-primary-100 flex items-center justify-center mb-5">
                    <svg class="w-7 h-7 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <h3 class="text-lg font-bold text-dark mb-2"><?php echo e(__('features.security')); ?></h3>
                <p class="text-slate-600 text-sm leading-relaxed">Multi-layered security systems with enterprise-grade encryption to safeguard your sensitive corporate data.</p>
            </div>
            <div class="p-8 rounded-2xl border border-slate-100 hover:shadow-xl transition">
                <div class="w-14 h-14  bg-primary-100 flex items-center justify-center mb-5">
                    <svg class="w-7 h-7 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                </div>
                <h3 class="text-lg font-bold text-dark mb-2"><?php echo e(__('features.performance')); ?></h3>
                <p class="text-slate-600 text-sm leading-relaxed">Fast and resilient infrastructure with 99.9% uptime SLA to keep your business operating continuously.</p>
            </div>
            <div class="p-8 rounded-2xl border border-slate-100 hover:shadow-xl transition">
                <div class="w-14 h-14  bg-primary-100 flex items-center justify-center mb-5">
                    <svg class="w-7 h-7 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" /></svg>
                </div>
                <h3 class="text-lg font-bold text-dark mb-2"><?php echo e(__('features.team')); ?></h3>
                <p class="text-slate-600 text-sm leading-relaxed">Backed by internationally certified technical experts ready 24/7 to solve your enterprise technology challenges.</p>
            </div>
        </div>
    </div>
</section>

<!-- RINGKASAN LAYANAN -->
<section id="services" class="relative py-12 bg-white" x-data="{ activeSection: '<?php echo e($services->first()->slug ?? ''); ?>' }">
    <div class="sticky top-20 z-30 bg-white border-b border-slate-200 transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-start sm:justify-center space-x-6 sm:space-x-10 md:space-x-12 overflow-x-auto no-scrollbar -mb-px">
                <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a 
                        href="#service-<?php echo e($service->slug); ?>"
                        @click.prevent="
                            activeSection = '<?php echo e($service->slug); ?>';
                            const el = document.getElementById('service-<?php echo e($service->slug); ?>');
                            if (el) {
                                const yOffset = -140;
                                const y = el.getBoundingClientRect().top + window.pageYOffset + yOffset;
                                window.scrollTo({ top: y, behavior: 'smooth' });
                            }
                        "
                        :class="activeSection === '<?php echo e($service->slug); ?>' 
                            ? 'border-red-600 text-red-600 font-semibold' 
                            : 'border-transparent text-slate-900 hover:text-red-600 hover:border-slate-300 font-medium'"
                        class="whitespace-nowrap py-3.5 px-1 border-b-2 text-sm lg:text-base transition-all duration-200 cursor-pointer">
                        <?php echo e($service->title); ?>

                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 space-y-20">

        <?php if($services->isEmpty()): ?>
            <p class="text-center text-slate-500 py-12"><?php echo e(__('services.empty')); ?>.</p>
        <?php else: ?>
            <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div 
                    id="service-<?php echo e($service->slug); ?>"
                    x-intersect:enter.threshold.20="activeSection = '<?php echo e($service->slug); ?>'"
                    class="scroll-mt-36 bg-slate-50 p-8 lg:p-12 border border-slate-100 shadow-sm transition-all duration-300">
                    
                    <div class="grid lg:grid-cols-12 gap-8 items-center">
                        
                        <div class="lg:col-span-5 space-y-5">
                            <span class="inline-block text-xs font-semibold uppercase tracking-wider text-red-600 bg-red-50 px-3 py-1 -md">
                                <?php echo e(__('services.title')); ?>

                            </span>
                            
                            <h2 class="text-3xl lg:text-4xl font-bold text-slate-900 tracking-tight">
                                <?php echo e($service->title); ?>

                            </h2>
                            
                            <p class="text-slate-600 text-base leading-relaxed">
                                <?php echo e($service->short_description); ?>

                            </p>
                            
                            <div class="pt-2">
                                <a href="<?php echo e(route('services.detail', $service->slug)); ?>" class="group relative inline-flex items-center justify-center bg-black text-white font-medium px-6 py-3 transition-colors duration-300 hover:bg-red-600 overflow-hidden">
                                    
    <!-- Konten Pertama: Bergerak ke atas dan memudar -->
    <span class="flex items-center space-x-2 transition-all duration-300 ease-out transform group-hover:-translate-y-8 group-hover:opacity-0">
        <span><?php echo e(__('services.learn_more')); ?></span>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
        </svg>
    </span>

    <!-- Konten Kedua: Muncul dari bawah dan menjadi jelas -->
    <span class="absolute flex items-center space-x-2 transition-all duration-300 ease-out transform translate-y-8 opacity-0 group-hover:translate-y-0 group-hover:opacity-100">
        <span><?php echo e(__('services.learn_more')); ?></span>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
        </svg>
    </span>

</a>
                            </div>
                        </div>

                        <div class="lg:col-span-7">
                            <div class="relative overflow-hidden shadow-md group">
                                <img 
                                    src="<?php echo e($service->image_url); ?>" 
                                    alt="<?php echo e($service->title); ?>" 
                                    class="w-full h-[320px] lg:h-[400px] object-cover object-center group-hover:scale-105 transition-transform duration-500">
                            </div>
                        </div>

                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>

    </div>
</section>




<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\Companny-Profile\resources\views/pages/home.blade.php ENDPATH**/ ?>