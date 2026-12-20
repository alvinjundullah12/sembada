<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['status', 'erp' => false]));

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

foreach (array_filter((['status', 'erp' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
    $enum = $status instanceof \App\Enums\StatusPesanan
        ? $status
        : \App\Enums\StatusPesanan::tryFrom((string) $status);

    $kelas = $enum ? $enum->warnaBadge() : 'bg-zinc-100 text-zinc-700 border-zinc-200';
    $label = $enum ? $enum->label() : ucfirst(str_replace('_', ' ', (string) $status));
?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($erp): ?>
    <span <?php echo e($attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium border {$kelas}"])); ?>>
        <?php echo e($label); ?>

    </span>
<?php else: ?>
    <span <?php echo e($attributes->merge(['class' => "inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border shadow-sm {$kelas}"])); ?>>
        <span class="w-1.5 h-1.5 rounded-full bg-current opacity-70"></span>
        <span><?php echo e($label); ?></span>
    </span>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/components/badge-status.blade.php ENDPATH**/ ?>