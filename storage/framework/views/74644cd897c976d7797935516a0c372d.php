<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'variant' => 'dark',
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
    'variant' => 'dark',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
    $initialTimestamp = \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('l, d M Y • H.i.s') . ' WIB';
    $textClass = $variant === 'light'
        ? 'text-zinc-600 bg-zinc-50 border border-zinc-200/80 px-2.5 py-1 rounded-lg'
        : 'text-zinc-300';
?>

<div
    x-data="{
        teks: <?php echo \Illuminate\Support\Js::from($initialTimestamp)->toHtml() ?>,
        perbarui() {
            const now = new Date();
            const tanggal = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                weekday: 'long',
                day: '2-digit',
                month: 'short',
                year: 'numeric',
            }).format(now);
            const waktu = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false,
            }).format(now).replace(/:/g, '.');
            this.teks = `${tanggal} • ${waktu} WIB`;
        },
        init() {
            this.perbarui();
            this._timer = setInterval(() => this.perbarui(), 1000);
        },
        destroy() {
            if (this._timer) clearInterval(this._timer);
        }
    }"
    <?php echo e($attributes->merge(['class' => 'hidden md:inline-flex items-center text-xs font-medium tabular-nums whitespace-nowrap ' . $textClass])); ?>

    title="Waktu Server / Operasional (WIB)"
>
    <span x-text="teks"><?php echo e($initialTimestamp); ?></span>
</div>
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/components/live-timestamp.blade.php ENDPATH**/ ?>