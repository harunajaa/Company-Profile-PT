
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'note' => '',
    'date' => null,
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
    'note' => '',
    'date' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php if(!empty(trim($note))): ?>
    <div class="mt-4 pt-3.5 border-t border-slate-100">
        <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Pesan dari Tim Rekrutmen</p>
        <div class="mt-1.5 text-sm text-slate-800 leading-relaxed">
            <?php echo linkify($note, 'text-[#CC0000] underline font-medium hover:text-[#990000]'); ?>

        </div>
        <?php if($date): ?>
            <p class="text-xs text-slate-500 mt-2">
                Diterima pada <?php echo e(\App\Services\ApplicationStatusService::formatDate(\Carbon\Carbon::parse($date))); ?>, <?php echo e(\Carbon\Carbon::parse($date)->format('H.i')); ?> WIB
            </p>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php /**PATH D:\laragon\www\Companny-Profile\resources\views/pelamar/components/hr-note.blade.php ENDPATH**/ ?>