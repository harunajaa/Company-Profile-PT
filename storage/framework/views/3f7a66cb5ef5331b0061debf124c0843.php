
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'stepper' => [],
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'stepper' => [],
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
    $steps = [
        1 => $stepper[1] ?? ['name' => 'Berkas Masuk', 'state' => 'completed', 'subtext' => ''],
        2 => $stepper[2] ?? ['name' => 'Seleksi Berkas', 'state' => 'upcoming', 'subtext' => ''],
        3 => $stepper[3] ?? ['name' => 'Tes & Wawancara', 'state' => 'upcoming', 'subtext' => ''],
        4 => $stepper[4] ?? ['name' => 'Keputusan Akhir', 'state' => 'upcoming', 'subtext' => ''],
    ];
?>

<div class="w-full max-w-3xl mx-auto py-4">

    
    <div class="hidden sm:block">
        <div class="relative flex items-start justify-between">
            
            
            <div class="absolute top-5 left-10 right-10 h-0.5 bg-slate-200 -z-0">
                <?php
                    // Hitung progres bar berdasarkan step terakhir yang completed
                    $completedCount = 0;
                    foreach ($steps as $idx => $s) {
                        if ($s['state'] === 'completed') {
                            $completedCount = $idx;
                        }
                    }
                    $widthPercent = match($completedCount) {
                        1 => '15%',
                        2 => '48%',
                        3 => '80%',
                        4 => '100%',
                        default => '0%',
                    };
                ?>
                <div class="h-full bg-emerald-600 transition-all duration-300" style="width: <?php echo e($widthPercent); ?>;"></div>
            </div>

            
            <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $number => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="relative z-10 flex flex-col items-center text-center max-w-[140px]">
                    
                    
                    <?php if($step['state'] === 'completed'): ?>
                        <div class="w-10 h-10 rounded-full bg-emerald-600 text-white flex items-center justify-center shadow-xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                    <?php elseif($step['state'] === 'active'): ?>
                        <div class="w-10 h-10 rounded-full bg-purple-600 text-white flex items-center justify-center font-semibold text-sm ring-4 ring-purple-100 shadow-xs">
                            <span><?php echo e($number); ?></span>
                        </div>
                    <?php else: ?>
                        <div class="w-10 h-10 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center font-medium text-sm">
                            <span><?php echo e($number); ?></span>
                        </div>
                    <?php endif; ?>

                    
                    <p class="mt-3 text-sm font-semibold <?php echo e($step['state'] === 'active' ? 'text-purple-900' : ($step['state'] === 'completed' ? 'text-slate-900' : 'text-slate-500')); ?>">
                        <?php echo e($step['name']); ?>

                    </p>

                    
                    <?php if($step['state'] === 'active'): ?>
                        <span class="inline-block mt-0.5 text-xs font-medium text-purple-700">
                            Sedang berlangsung
                        </span>
                    <?php endif; ?>

                    
                    <?php if(!empty($step['subtext'])): ?>
                        <span class="text-[13px] font-medium text-slate-600 mt-0.5 leading-tight">
                            <?php echo e($step['subtext']); ?>

                        </span>
                    <?php endif; ?>

                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>
    </div>

    
    <div class="block sm:hidden space-y-6">
        <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $number => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $isLast = ($number === 4);
            ?>
            <div class="relative flex items-start gap-4">
                
                
                <?php if(!$isLast): ?>
                    <div class="absolute left-4 top-8 bottom-0 w-0.5 -ml-px <?php echo e($step['state'] === 'completed' ? 'bg-emerald-600' : 'bg-slate-200'); ?>"></div>
                <?php endif; ?>

                
                <div class="relative z-10 shrink-0">
                    <?php if($step['state'] === 'completed'): ?>
                        <div class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                    <?php elseif($step['state'] === 'active'): ?>
                        <div class="w-8 h-8 rounded-full bg-purple-600 text-white flex items-center justify-center font-semibold text-xs ring-4 ring-purple-100">
                            <span><?php echo e($number); ?></span>
                        </div>
                    <?php else: ?>
                        <div class="w-8 h-8 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center font-medium text-xs">
                            <span><?php echo e($number); ?></span>
                        </div>
                    <?php endif; ?>
                </div>

                
                <div class="flex-1 pt-0.5">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold <?php echo e($step['state'] === 'active' ? 'text-purple-900' : ($step['state'] === 'completed' ? 'text-slate-900' : 'text-slate-500')); ?>">
                            <?php echo e($step['name']); ?>

                        </p>
                        <?php if($step['state'] === 'active'): ?>
                            <span class="text-xs font-medium text-purple-700 bg-purple-50 px-2 py-0.5 rounded">
                                Sedang berlangsung
                            </span>
                        <?php endif; ?>
                    </div>
                    <?php if(!empty($step['subtext'])): ?>
                        <p class="text-[13px] font-medium text-slate-600 mt-0.5">
                            <?php echo e($step['subtext']); ?>

                        </p>
                    <?php endif; ?>
                </div>

            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

</div>
<?php /**PATH D:\laragon\www\Companny-Profile\resources\views/pelamar/components/application-stepper.blade.php ENDPATH**/ ?>