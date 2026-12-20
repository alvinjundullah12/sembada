<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['judul', 'nilai', 'subteks' => null, 'aksen' => 'cokelat']));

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

foreach (array_filter((['judul', 'nilai', 'subteks' => null, 'aksen' => 'cokelat']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
    $warnaSubteks = match ($aksen) {
        'merah' => 'text-rose-600',
        'hijau' => 'text-emerald-700',
        default => 'text-zinc-500',
    };
?>

<div class="bg-white rounded-xl border border-zinc-200/90 p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
    <p class="text-[13px] font-medium text-zinc-500 leading-snug"><?php echo e($judul); ?></p>
    <p class="text-2xl font-semibold text-zinc-900 tracking-tight tabular-nums mt-1.5"><?php echo e($nilai); ?></p>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($subteks): ?>
        <p class="text-xs font-medium <?php echo e($warnaSubteks); ?> mt-2 leading-relaxed"><?php echo e($subteks); ?></p>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/components/kpi-card.blade.php ENDPATH**/ ?>