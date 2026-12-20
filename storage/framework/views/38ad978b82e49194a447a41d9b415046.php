<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title' => 'Point of Sale · Sembada Coffee & Eatery',
    'activeMenu' => 'kasir',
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
    'title' => 'Point of Sale · Sembada Coffee & Eatery',
    'activeMenu' => 'kasir',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>
<?php
    $initialOnlineOrders = \App\Models\Pesanan::query()
        ->whereNull('kasir_id')
        ->where('status', \App\Enums\StatusPesanan::Lunas->value)
        ->whereDate('created_at', now()->today())
        ->latest('dibayar_pada')
        ->latest('created_at')
        ->get(['id', 'kode', 'nama_pemesan', 'jenis_layanan', 'total_akhir', 'dibayar_pada', 'created_at'])
        ->map(function (\App\Models\Pesanan $p): array {
            $layanan = $p->jenis_layanan instanceof \App\Enums\LayananPesanan
                ? $p->jenis_layanan->label()
                : ucfirst((string) $p->jenis_layanan);

            return [
                'id' => $p->id,
                'kode' => $p->kode,
                'nama_pemesan' => $p->nama_pemesan,
                'jenis_layanan' => $layanan,
                'total_akhir' => (int) $p->total_akhir,
                'waktu' => ($p->dibayar_pada ?? $p->created_at)?->format('H.i') ?? now()->format('H.i'),
                'url' => route('admin.pos.pesanan', ['selected_id' => $p->id]),
            ];
        })
        ->values();
?>
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link rel="icon" type="image/png" href="<?php echo e(asset('assets/images/logo-sembada.png')); ?>?v=3">
    <title><?php echo e($title); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        /* Touchscreen & POS Device Optimization */
        html, body {
            touch-action: manipulation;
            -webkit-touch-callout: none;
            -webkit-user-select: none;
            user-select: none;
            overscroll-behavior: none;
        }
        input, textarea, [contenteditable="true"] {
            -webkit-user-select: text;
            user-select: text;
        }
        button, a, [role="button"] {
            -webkit-tap-highlight-color: transparent;
        }
        /* Custom smooth scrollbar for POS lists */
        .pos-scroll {
            -webkit-overflow-scrolling: touch;
        }
        .pos-scroll::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }
        .pos-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .pos-scroll::-webkit-scrollbar-thumb {
            background: rgba(120, 83, 59, 0.25);
            border-radius: 9999px;
        }
        .pos-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(120, 83, 59, 0.45);
        }
        @media print {
            @page {
                size: A4 portrait;
                margin: 12mm;
            }
            html, body {
                height: auto !important;
                overflow: visible !important;
                background: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body
    x-data="{
        toastPesan: '<?php echo e(session('status') ?? session('success') ?? ''); ?>',
        toastMuncul: Boolean('<?php echo e(session('status') ?? session('success') ?? ''); ?>'),
        notifOnlineOrders: <?php echo \Illuminate\Support\Js::from($initialOnlineOrders)->toHtml() ?>,
        notifOnlineCount: <?php echo e($initialOnlineOrders->count()); ?>,
        notifDropdownTerbuka: false,
        seenOnlineIds: <?php echo \Illuminate\Support\Js::from($initialOnlineOrders->pluck('id')->values())->toHtml() ?>,
        init() {
            setInterval(() => this.pollNotifOnline(), 5000);
        },
        tampilkanToast(pesan) {
            this.toastPesan = pesan;
            this.toastMuncul = true;
            setTimeout(() => this.toastMuncul = false, 4000);
        },
        bunyikanNotif() {
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;
                const ctx = new AudioCtx();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(880, ctx.currentTime);
                osc.frequency.setValueAtTime(1174.66, ctx.currentTime + 0.12);
                gain.gain.setValueAtTime(0.12, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.35);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start();
                osc.stop(ctx.currentTime + 0.35);
            } catch (e) {}
        },
        async pollNotifOnline() {
            try {
                const res = await fetch('<?php echo e(route('admin.pos.notif-online')); ?>', {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!res.ok) return;
                const data = await res.json();
                const orders = Array.isArray(data.orders) ? data.orders : [];
                const newOrders = orders.filter(o => !this.seenOnlineIds.includes(o.id));
                this.notifOnlineOrders = orders;
                this.notifOnlineCount = Number(data.count || 0);
                if (newOrders.length > 0) {
                    newOrders.forEach(o => this.seenOnlineIds.push(o.id));
                    this.bunyikanNotif();
                    this.tampilkanToast('Pesanan online baru #' + newOrders[0].kode + ' sudah dibayar!');
                }
            } catch (e) {}
        }
    }"
    @toast.window="tampilkanToast($event.detail?.pesan ?? 'Operasi berhasil!')"
    class="h-full bg-[#161311] text-zinc-900 select-none antialiased flex flex-col overflow-hidden print:block print:h-auto print:overflow-visible print:bg-white"
>

    
    <header class="h-14 bg-[#161311] text-white px-5 flex items-center justify-between border-b border-zinc-800/80 shrink-0 z-30 print:hidden">
        
        <div class="flex items-center gap-4">
            <a href="<?php echo e(route('admin.pos.kasir')); ?>" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-full bg-white/10 border border-white/20 flex items-center justify-center p-1">
                    <img src="<?php echo e(asset('assets/images/logo-sembada.png')); ?>" alt="Sembada Logo" class="w-full h-full object-contain filter invert">
                </div>
                <div>
                    <span class="font-bold tracking-wider text-sm block leading-none">SEMBADA</span>
                    <span class="text-[10px] tracking-widest text-zinc-400 block font-medium">COFFEE & EATERY</span>
                </div>
            </a>

            <div class="h-5 w-px bg-zinc-800"></div>

            <div class="flex items-center gap-3">
                <span class="text-[11px] font-semibold tracking-wider uppercase px-2.5 py-0.5 rounded bg-zinc-800 text-zinc-200 border border-zinc-700/60">
                    POINT OF SALE
                </span>
                <span class="text-xs text-zinc-400 hidden sm:inline">
                    Outlet utama / Terminal 01
                </span>
            </div>
        </div>

        
        <div class="flex items-center gap-5 text-xs">
            <div class="flex items-center gap-2 text-zinc-300">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                <span class="font-medium text-emerald-400">Terhubung</span>
            </div>

            <div class="hidden md:flex items-center gap-2 text-zinc-400">
                <svg class="w-3.5 h-3.5 text-zinc-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Shift operasional · 13.00–23.00</span>
            </div>

            <?php if (isset($component)) { $__componentOriginal0522126f4abc90d2a9ec5a5dd4245883 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0522126f4abc90d2a9ec5a5dd4245883 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.live-timestamp','data' => ['variant' => 'dark']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('live-timestamp'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'dark']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0522126f4abc90d2a9ec5a5dd4245883)): ?>
<?php $attributes = $__attributesOriginal0522126f4abc90d2a9ec5a5dd4245883; ?>
<?php unset($__attributesOriginal0522126f4abc90d2a9ec5a5dd4245883); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0522126f4abc90d2a9ec5a5dd4245883)): ?>
<?php $component = $__componentOriginal0522126f4abc90d2a9ec5a5dd4245883; ?>
<?php unset($__componentOriginal0522126f4abc90d2a9ec5a5dd4245883); ?>
<?php endif; ?>

            
            <div class="relative" @click.outside="notifDropdownTerbuka = false">
                <button type="button"
                        @click="notifDropdownTerbuka = !notifDropdownTerbuka"
                        :class="notifOnlineCount > 0 ? 'bg-rose-500/15 border-rose-500/40 text-rose-200 hover:bg-rose-500/25' : 'bg-zinc-800/80 border-zinc-700/50 text-zinc-400 hover:text-zinc-200'"
                        class="relative inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border transition text-xs font-semibold">
                    <svg class="w-4 h-4" :class="notifOnlineCount > 0 ? 'text-rose-400 animate-bounce' : 'text-zinc-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span class="hidden sm:inline">Notif Pesanan</span>
                    <span x-cloak x-show="notifOnlineCount > 0"
                          class="min-w-[20px] h-5 px-1.5 rounded-full bg-rose-500 text-white text-[11px] font-black flex items-center justify-center shadow-sm"
                          x-text="notifOnlineCount"></span>
                </button>

                
                <div x-cloak x-show="notifDropdownTerbuka"
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                     x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                     class="absolute right-0 mt-2 w-80 bg-white text-zinc-900 rounded-2xl shadow-2xl border border-zinc-200 overflow-hidden z-50">
                    <div class="px-4 py-3 bg-zinc-50 border-b border-zinc-200 flex items-center justify-between">
                        <div>
                            <span class="text-xs font-extrabold text-zinc-900 block">Pesanan Online Dibayar</span>
                            <span class="text-[11px] text-zinc-500">Menunggu konfirmasi & dibuat</span>
                        </div>
                        <span x-show="notifOnlineCount > 0"
                              class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[11px] font-black"
                              x-text="notifOnlineCount + ' baru'"></span>
                    </div>

                    <div class="max-h-72 overflow-y-auto divide-y divide-zinc-100">
                        <template x-if="notifOnlineOrders.length === 0">
                            <div class="px-4 py-6 text-center text-xs text-zinc-400">
                                Belum ada pesanan online baru yang menunggu diproses.
                            </div>
                        </template>
                        <template x-for="ord in notifOnlineOrders" :key="ord.id">
                            <a :href="ord.url"
                               class="block px-4 py-3 hover:bg-[#78533B]/5 transition">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-xs font-black text-zinc-900" x-text="'#' + ord.kode"></span>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800" x-text="ord.waktu"></span>
                                </div>
                                <div class="flex items-center justify-between text-[11px] text-zinc-600">
                                    <span class="font-semibold truncate pr-2" x-text="ord.nama_pemesan + ' · ' + ord.jenis_layanan"></span>
                                    <span class="font-bold text-zinc-900 shrink-0" x-text="'Rp' + Number(ord.total_akhir).toLocaleString('id-ID')"></span>
                                </div>
                            </a>
                        </template>
                    </div>

                    <a href="<?php echo e(route('admin.pos.pesanan', ['status' => 'lunas'])); ?>"
                       class="block px-4 py-2.5 text-center text-xs font-bold text-[#78533B] bg-zinc-50 hover:bg-zinc-100 border-t border-zinc-200 transition">
                        Lihat semua pesanan lunas →
                    </a>
                </div>
            </div>

            <div class="flex items-center gap-2 text-zinc-300 bg-zinc-800/80 px-3 py-1 rounded-lg border border-zinc-700/50">
                <span class="text-zinc-400">Kasir:</span>
                <span class="font-semibold text-white"><?php echo e(auth()->user()->nama ?? 'Nadia'); ?></span>
            </div>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()?->adalahAdmin()): ?>
                <a href="<?php echo e(auth()->user()->adalahOwner() ? route('admin.owner.dashboard') : route('admin.dashboard')); ?>" 
                   title="Kembali ke Backoffice ERP"
                   class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-zinc-800 hover:bg-[#78533B] text-zinc-300 hover:text-white border border-zinc-700/70 transition text-xs font-medium">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <span>ERP</span>
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <form method="POST" action="<?php echo e(route('keluar')); ?>" class="inline">
                <?php echo csrf_field(); ?>
                <button type="submit" title="Keluar / Logout" class="text-zinc-500 hover:text-rose-400 transition p-1">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>
        </div>
    </header>

    
    <div class="flex-1 flex overflow-hidden print:block print:overflow-visible">
        
        <aside class="w-16 lg:w-20 bg-[#161311] border-r border-zinc-800/80 flex flex-col justify-between items-center py-3 lg:py-4 shrink-0 z-20 transition-all duration-200 print:hidden">
            <nav class="flex flex-col gap-1.5 lg:gap-2 w-full px-1.5 lg:px-2">
                
                <a href="<?php echo e(route('admin.pos.dashboard')); ?>"
                   class="flex flex-col items-center justify-center py-2.5 px-1 rounded-xl transition group <?php echo e($activeMenu === 'dashboard' ? 'bg-[#78533B] text-white shadow-sm' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/70'); ?>">
                    <svg class="w-5 h-5 mb-1 <?php echo e($activeMenu === 'dashboard' ? 'text-white' : 'text-zinc-400 group-hover:text-white'); ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    <span class="text-[11px] font-medium leading-none">Dashboard</span>
                </a>

                
                <a href="<?php echo e(route('admin.pos.kasir')); ?>"
                   class="flex flex-col items-center justify-center py-2.5 px-1 rounded-xl transition group <?php echo e($activeMenu === 'kasir' ? 'bg-[#78533B] text-white shadow-sm' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/70'); ?>">
                    <svg class="w-5 h-5 mb-1 <?php echo e($activeMenu === 'kasir' ? 'text-white' : 'text-zinc-400 group-hover:text-white'); ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span class="text-[11px] font-medium leading-none">Kasir</span>
                </a>

                
                <a href="<?php echo e(route('admin.pos.pesanan')); ?>"
                   class="relative flex flex-col items-center justify-center py-2.5 px-1 rounded-xl transition group <?php echo e($activeMenu === 'pesanan' ? 'bg-[#78533B] text-white shadow-sm' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/70'); ?>">
                    <span x-cloak x-show="notifOnlineCount > 0"
                          class="absolute top-1.5 right-1.5 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-black flex items-center justify-center shadow-md ring-2 ring-[#161311] animate-pulse"
                          x-text="notifOnlineCount"></span>
                    <svg class="w-5 h-5 mb-1 <?php echo e($activeMenu === 'pesanan' ? 'text-white' : 'text-zinc-400 group-hover:text-white'); ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                    <span class="text-[11px] font-medium leading-none">Pesanan</span>
                </a>

                
                <a href="<?php echo e(route('admin.pos.shift')); ?>"
                   class="flex flex-col items-center justify-center py-2.5 px-1 rounded-xl transition group <?php echo e($activeMenu === 'shift' ? 'bg-[#78533B] text-white shadow-sm' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/70'); ?>">
                    <svg class="w-5 h-5 mb-1 <?php echo e($activeMenu === 'shift' ? 'text-white' : 'text-zinc-400 group-hover:text-white'); ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-[11px] font-medium leading-none">Shift</span>
                </a>

                
                <?php
                    $posReservasiPending = \App\Models\Reservasi::query()
                        ->where('status', 'terkonfirmasi')
                        ->whereDate('tanggal', '>=', now()->today())
                        ->count();
                ?>
                <a href="<?php echo e(route('admin.pos.reservasi')); ?>"
                   class="relative flex flex-col items-center justify-center py-2.5 px-1 rounded-xl transition group <?php echo e($activeMenu === 'reservasi' ? 'bg-[#78533B] text-white shadow-sm' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/70'); ?>">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($posReservasiPending > 0): ?>
                        <span class="absolute top-1.5 right-1.5 min-w-[18px] h-[18px] px-1 rounded-full bg-amber-500 text-zinc-950 text-[10px] font-black flex items-center justify-center shadow-md ring-2 ring-[#161311]">
                            <?php echo e($posReservasiPending); ?>

                        </span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <svg class="w-5 h-5 mb-1 <?php echo e($activeMenu === 'reservasi' ? 'text-white' : 'text-zinc-400 group-hover:text-white'); ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="text-[11px] font-medium leading-none">Reservasi</span>
                </a>
            </nav>

            
            <div class="text-[10px] text-zinc-500 font-mono tracking-wider">
                POS v1.0
            </div>
        </aside>

        
        <main class="flex-1 bg-[#FAF9F6] text-zinc-800 flex overflow-hidden print:block print:bg-white print:overflow-visible">
            <?php echo e($slot); ?>

        </main>
    </div>

    
    <div x-cloak x-show="toastMuncul"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-3 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-3 scale-95"
         class="fixed bottom-6 right-6 z-50 bg-[#161311] text-white px-5 py-3 rounded-xl shadow-2xl border border-zinc-700/80 flex items-center gap-3 print:hidden">
        <div class="w-7 h-7 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
        </div>
        <div class="text-sm font-medium" x-text="toastPesan"></div>
    </div>

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/components/layouts/pos.blade.php ENDPATH**/ ?>