<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['theme' => 'pelanggan']));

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

foreach (array_filter((['theme' => 'pelanggan']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<div
    x-data="{
        toasts: [],
        counter: 0,
        init() {
            <?php if(session('sukses')): ?>
                this.tambah({
                    tipe: 'sukses',
                    judul: 'Berhasil',
                    pesan: <?php echo \Illuminate\Support\Js::from(session('sukses'))->toHtml() ?>,
                    durasi: 2500
                });
            <?php endif; ?>

            <?php if(session('status')): ?>
                this.tambah({
                    tipe: 'info',
                    judul: 'Pemberitahuan',
                    pesan: <?php echo \Illuminate\Support\Js::from(session('status'))->toHtml() ?>,
                    durasi: 2500
                });
            <?php endif; ?>

            <?php if(session('galat')): ?>
                this.tambah({
                    tipe: 'galat',
                    judul: 'Perhatian',
                    pesan: <?php echo \Illuminate\Support\Js::from(session('galat'))->toHtml() ?>,
                    durasi: 3200
                });
            <?php endif; ?>

            <?php if(session('error')): ?>
                this.tambah({
                    tipe: 'galat',
                    judul: 'Terjadi Kendala',
                    pesan: <?php echo \Illuminate\Support\Js::from(session('error'))->toHtml() ?>,
                    durasi: 3200
                });
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    this.tambah({
                        tipe: 'galat',
                        judul: 'Pemeriksaan Data',
                        pesan: <?php echo \Illuminate\Support\Js::from($err)->toHtml() ?>,
                        durasi: 3200
                    });
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        },
        tambah(data) {
            const id = ++this.counter;
            const pesan = typeof data === 'string' ? data : (data?.pesan || '');
            if (!pesan) return;
            const tipe = data?.tipe || 'sukses';
            const judul = data?.judul || (tipe === 'sukses' ? 'Berhasil' : (tipe === 'galat' ? 'Perhatian' : 'Informasi'));
            const durasi = data?.durasi || (tipe === 'galat' ? 3200 : 2500);

            const item = {
                id,
                tipe,
                judul,
                pesan,
                durasi,
                tampil: false,
                jeda: false,
                sisa: durasi,
                interval: null
            };

            this.toasts.push(item);
            const reactiveItem = this.toasts[this.toasts.length - 1];

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    reactiveItem.tampil = true;
                });
            });

            const step = 25;
            reactiveItem.interval = setInterval(() => {
                if (!reactiveItem.jeda && reactiveItem.tampil) {
                    reactiveItem.sisa -= step;
                    if (reactiveItem.sisa <= 0) {
                        this.hapus(id);
                    }
                }
            }, step);
        },
        hapus(id) {
            const idx = this.toasts.findIndex(t => t.id === id);
            if (idx === -1) return;

            const target = this.toasts[idx];
            if (target.interval) {
                clearInterval(target.interval);
                target.interval = null;
            }
            if (!target.tampil) return;

            target.tampil = false;
            setTimeout(() => {
                const removeIdx = this.toasts.findIndex(t => t.id === id);
                if (removeIdx !== -1) {
                    this.toasts.splice(removeIdx, 1);
                }
            }, 300);
        }
    }"
    @toast.window="tambah($event.detail)"
    aria-live="polite"
    class="fixed <?php echo e($theme === 'admin' ? 'top-5 right-5 sm:top-6 sm:right-6 flex-col' : 'bottom-5 right-4 sm:bottom-6 sm:right-6 flex-col-reverse'); ?> z-[99999] flex gap-2.5 max-w-[340px] w-[calc(100%-2rem)] sm:w-full pointer-events-none"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-show="toast.tampil"
            x-transition:enter="transition-all duration-300 ease-[cubic-bezier(0.16,1,0.3,1)]"
            x-transition:enter-start="opacity-0 <?php echo e($theme === 'admin' ? 'translate-y-2 sm:translate-y-0 sm:translate-x-8' : 'translate-y-4'); ?> scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0 scale-100"
            x-transition:leave="transition-all duration-200 ease-in"
            x-transition:leave-start="opacity-100 translate-y-0 sm:translate-x-0 scale-100"
            x-transition:leave-end="opacity-0 <?php echo e($theme === 'admin' ? 'translate-y-1 sm:translate-x-8' : 'translate-y-3'); ?> scale-95"
            @mouseenter="toast.jeda = true"
            @mouseleave="toast.jeda = false"
            :class="{
                <?php if($theme === 'admin'): ?>
                    'bg-white/95 border-zinc-200/90 text-zinc-900 shadow-[0_14px_38px_rgba(0,0,0,0.12)] border-l-4': true,
                    'border-l-emerald-600': toast.tipe === 'sukses',
                    'border-l-rose-600': toast.tipe === 'galat',
                    'border-l-[#C5A880]': toast.tipe === 'info' || toast.tipe === 'warning'
                <?php else: ?>
                    'bg-[#18110C]/92 text-[#FAF7F2] shadow-[0_18px_45px_rgba(10,6,3,0.55),inset_0_1px_0_rgba(255,255,255,0.08)]': true,
                    'border-emerald-400/25': toast.tipe === 'sukses',
                    'border-rose-400/25': toast.tipe === 'galat',
                    'border-[#C5A880]/30': toast.tipe === 'info' || toast.tipe === 'warning'
                <?php endif; ?>
            }"
            class="pointer-events-auto relative overflow-hidden rounded-2xl border backdrop-blur-2xl <?php echo e($theme === 'admin' ? 'p-4 sm:p-4.5 gap-3.5' : 'px-3.5 py-3 sm:px-4 sm:py-3.5 gap-3'); ?> flex items-center transition group"
        >
            <!-- Icon by Type -->
            <div class="shrink-0">
                <template x-if="toast.tipe === 'sukses'">
                    <span class="<?php echo e($theme === 'admin' ? 'w-8 h-8 bg-emerald-100 text-emerald-800 ring-2 ring-emerald-200/60' : 'w-8 h-8 bg-emerald-500/15 text-emerald-300 ring-1 ring-emerald-400/30'); ?> rounded-full flex items-center justify-center font-bold text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </span>
                </template>
                <template x-if="toast.tipe === 'galat'">
                    <span class="<?php echo e($theme === 'admin' ? 'w-8 h-8 bg-rose-100 text-rose-800 ring-2 ring-rose-200/60' : 'w-8 h-8 bg-rose-500/15 text-rose-300 ring-1 ring-rose-400/30'); ?> rounded-full flex items-center justify-center font-bold text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </span>
                </template>
                <template x-if="toast.tipe === 'info' || toast.tipe === 'warning'">
                    <span class="<?php echo e($theme === 'admin' ? 'w-8 h-8 bg-amber-100 text-amber-900 ring-2 ring-amber-200/60' : 'w-8 h-8 bg-[#C5A880]/15 text-[#D5B588] ring-1 ring-[#C5A880]/35'); ?> rounded-full flex items-center justify-center font-bold text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                </template>
            </div>

            <!-- Body -->
            <div class="flex-1 min-w-0">
                <h4
                    class="text-[10px] font-bold uppercase tracking-[0.18em]"
                    :class="{
                        <?php if($theme === 'admin'): ?>
                            'text-zinc-500': true
                        <?php else: ?>
                            'text-emerald-300/90': toast.tipe === 'sukses',
                            'text-rose-300/90': toast.tipe === 'galat',
                            'text-[#D5B588]': toast.tipe === 'info' || toast.tipe === 'warning'
                        <?php endif; ?>
                    }"
                    x-text="toast.judul"
                ></h4>
                <p class="text-[12.5px] font-medium leading-snug mt-0.5 <?php echo e($theme === 'admin' ? 'text-zinc-800' : 'text-[#F3ECE2]'); ?>" x-text="toast.pesan"></p>
            </div>

            <!-- Close Button -->
            <button
                type="button"
                @click="hapus(toast.id)"
                class="shrink-0 w-6 h-6 rounded-full flex items-center justify-center <?php echo e($theme === 'admin' ? 'text-zinc-400 hover:text-zinc-800 hover:bg-zinc-100/70' : 'text-[#9C8D7E] hover:text-[#FAF7F2] hover:bg-white/10'); ?> transition cursor-pointer"
                title="Tutup Notifikasi"
                aria-label="Tutup Notifikasi"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <!-- Bottom Progress Countdown Line -->
            <div class="absolute bottom-0 left-0 right-0 h-[2px] <?php echo e($theme === 'admin' ? 'bg-zinc-100/80' : 'bg-white/[0.06]'); ?> overflow-hidden">
                <div
                    class="h-full transition-all duration-75"
                    :class="{
                        <?php if($theme === 'admin'): ?>
                            'bg-emerald-600': toast.tipe === 'sukses',
                            'bg-rose-600': toast.tipe === 'galat',
                            'bg-[#C5A880]': toast.tipe === 'info' || toast.tipe === 'warning'
                        <?php else: ?>
                            'bg-emerald-400/75': toast.tipe === 'sukses',
                            'bg-rose-400/75': toast.tipe === 'galat',
                            'bg-[#C5A880]/85': toast.tipe === 'info' || toast.tipe === 'warning'
                        <?php endif; ?>
                    }"
                    :style="`width: ${(toast.sisa / toast.durasi) * 100}%`"
                ></div>
            </div>
        </div>
    </template>
</div>
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/components/luxury-toast.blade.php ENDPATH**/ ?>