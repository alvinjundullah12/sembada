<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['produk']));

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

foreach (array_filter((['produk']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
    $habis = $produk->apakahHabis() || ($produk->stock === 0);
    $skuPrefix = strtoupper(substr((string) ($produk->sku ?? ''), 0, 6));
    $katNama = strtolower((string) ($produk->kategori?->nama ?? ''));
    $tagLabel = match (true) {
        (bool) $produk->unggulan => 'SIGNATURE',
        str_starts_with($skuPrefix, 'SMB-BN') || str_contains($katNama, 'roastery') => 'ROASTERY',
        str_contains($katNama, 'manual brew') => 'MANUAL BREW',
        str_starts_with($skuPrefix, 'SMB-NC') || str_contains($katNama, 'non-kopi') => 'NON-KOPI',
        str_starts_with($skuPrefix, 'SMB-TP') || str_contains($katNama, 'topping') => 'TOPPING',
        str_starts_with($skuPrefix, 'SMB-PS') || str_contains($katNama, 'pastry') || str_contains($katNama, 'camilan') => 'CAMILAN',
        str_starts_with($skuPrefix, 'SMB-FD') || str_contains($katNama, 'hidangan') || str_contains($katNama, 'makan') => 'EATERY',
        default => 'SIGNATURE',
    };
    $gambarUrl = $produk->urlGambar();
?>

<article class="sembada-reveal bg-white rounded-2xl sm:rounded-3xl border border-[#ECE5DA] p-3 sm:p-4 shadow-[0_4px_20px_rgba(28,18,12,0.03)] transition-all duration-300 flex flex-col justify-between group <?php echo e($habis ? 'opacity-60 select-none cursor-not-allowed' : 'luxury-card-hover hover:shadow-[0_16px_36px_rgba(28,18,12,0.08)] hover:border-[#D5C2B0]'); ?>">
    <div>
        <!-- Clean Food & Beverage Photo Frame (GoFood Style Grayscale & Habis Badge) -->
        <button
            type="button"
            <?php if(!$habis): ?> onclick="window.Livewire && Livewire.dispatch('buka-detail-produk', { produkId: '<?php echo e($produk->id); ?>' })" <?php endif; ?>
            <?php if($habis): ?> disabled <?php endif; ?>
            class="w-full text-left relative rounded-xl sm:rounded-2xl overflow-hidden bg-[#F3EFE8] mb-3 sm:mb-3.5 aspect-[4/4.3] block focus:outline-none <?php echo e($habis ? 'cursor-not-allowed' : 'cursor-pointer'); ?>"
        >
            <img
                src="<?php echo e($gambarUrl); ?>"
                alt="<?php echo e($produk->nama); ?>"
                class="w-full h-full object-cover transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] <?php echo e($habis ? 'grayscale contrast-90' : 'group-hover:scale-108'); ?>"
                loading="lazy"
                decoding="async"
                onerror="this.onerror=null;this.src='<?php echo e(asset('assets/images/kopi-arenian.jpg')); ?>';"
            >

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($produk->unggulan && !$habis): ?>
                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-[#1F140E]/90 text-[#E5C9A1] text-[9.5px] font-bold uppercase tracking-widest border border-[#C59A58]/35 shadow-sm flex items-center gap-1.5 z-10">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#C59A58]"></span>
                    Unggulan
                </span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <!-- Quick View Peek on Hover (Available only) -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$habis): ?>
                <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center z-15">
                    <span class="px-3.5 py-1.5 rounded-full bg-white/95 text-[#1F1A16] text-[11px] font-bold shadow-lg transform translate-y-2 group-hover:translate-y-0 transition-transform duration-300 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-[#8C5A3C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <span>Lihat Detail</span>
                    </span>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <!-- GoFood Style Out of Stock 'Habis' Overlay Badge -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($habis): ?>
                <div class="absolute inset-0 bg-black/45 backdrop-blur-[1px] flex items-center justify-center z-20">
                    <span class="px-3.5 py-1.5 rounded-full bg-zinc-950/90 text-white text-[11px] font-black uppercase tracking-wider shadow-lg border border-white/20 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                        <span>Habis</span>
                    </span>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </button>

        <!-- Meta Category/Origin Label + Star Rating Row -->
        <div class="flex items-center justify-between text-xs mb-1.5">
            <span class="text-[10px] font-extrabold uppercase tracking-[0.12em] px-2.5 py-0.5 rounded-full bg-[#FAF6F0] border border-[#EADBCC] text-[#8C5A3C]">
                <?php echo e($tagLabel); ?>

            </span>
            <div class="flex items-center gap-1 text-[11px] font-bold text-[#1F1A16] bg-[#FAF7F2] px-2 py-0.5 rounded-full border border-[#EFEAE2]">
                <svg class="w-3.5 h-3.5 text-[#D99B26] fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <span><?php echo e(number_format((float) ($produk->rating_rata ?: 4.8), 1)); ?></span>
            </div>
        </div>

        <!-- Product Name -->
        <h3
            <?php if(!$habis): ?> onclick="window.Livewire && Livewire.dispatch('buka-detail-produk', { produkId: '<?php echo e($produk->id); ?>' })" <?php endif; ?>
            class="font-bold text-sm text-[#1F1A16] transition mb-1 line-clamp-1 leading-snug <?php echo e($habis ? 'text-zinc-500 cursor-not-allowed' : 'group-hover:text-[#8C5A3C] cursor-pointer'); ?>"
        >
            <?php echo e($produk->nama); ?>

        </h3>

        <!-- Subtle Flavor / Description Excerpt -->
        <p class="text-[11px] text-[#786E65] line-clamp-1 mb-3 font-light">
            <?php echo e($produk->deskripsi ?: 'Racikan artisan dapur Sembada dengan cita rasa otentik.'); ?>

        </p>
    </div>

    <!-- Bottom Price + Coffee Add Button -->
    <div class="flex items-center justify-between pt-2.5 border-t border-[#F6F1EA]">
        <div>
            <span class="block text-[10px] text-[#A6998C] font-semibold uppercase tracking-wider">Harga Mulai</span>
            <span class="text-sm sm:text-[15px] font-black <?php echo e($habis ? 'text-zinc-400' : 'text-[#1F1A16]'); ?>">
                <?php echo e(format_rupiah($produk->harga_dasar)); ?>

            </span>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$habis): ?>
            <button
                type="button"
                onclick="window.Livewire && Livewire.dispatch('buka-detail-produk', { produkId: '<?php echo e($produk->id); ?>' })"
                title="Pilih Racikan &amp; Tambah"
                class="group/btn w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-gradient-to-r from-[#8C5A3C] to-[#A06946] hover:from-[#A06946] hover:to-[#B67850] text-white flex items-center justify-center shadow-md transition-all duration-300 transform hover:scale-110 active:scale-95 cursor-pointer ring-2 ring-[#8C5A3C]/20"
            >
                <svg class="w-4 h-4 transition-transform duration-300 group-hover/btn:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M12 5v14m-7-7h14"/></svg>
            </button>
        <?php else: ?>
            <!-- GoFood Style Disabled Add Button with 'Habis' Label -->
            <button
                type="button"
                disabled
                title="Stok menu ini sedang habis"
                class="px-3.5 py-1.5 rounded-full bg-zinc-200 text-zinc-500 text-xs font-bold uppercase tracking-wider cursor-not-allowed border border-zinc-300 opacity-80"
            >
                Habis
            </button>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</article>
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/components/kartu-produk.blade.php ENDPATH**/ ?>