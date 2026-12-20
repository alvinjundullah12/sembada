<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['floating' => false]));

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

foreach (array_filter((['floating' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
    $jumlahItemKeranjang = 0;
    try {
        if (auth()->check()) {
            $keranjangAktif = \App\Models\Keranjang::where('user_id', auth()->id())->first();
        } else {
            $keranjangAktif = \App\Models\Keranjang::where('session_id', session()->getId())->first();
        }
        if ($keranjangAktif) {
            $jumlahItemKeranjang = (int) $keranjangAktif->items()->sum('qty');
        }
    } catch (\Throwable) {
        $jumlahItemKeranjang = 0;
    }

    $jumlahNotifBelumDibaca = 0;
    try {
        if (auth()->check()) {
            $jumlahNotifBelumDibaca = \App\Models\Notifikasi::where('user_id', auth()->id())->whereNull('dibaca_pada')->count();
        }
    } catch (\Throwable) {
        $jumlahNotifBelumDibaca = 0;
    }
?>

<header
    id="site-navbar"
    class="fixed top-0 inset-x-0 z-50 pointer-events-none pt-3 sm:pt-4 px-4 sm:px-6 lg:px-8 transition-all duration-300"
>
    <div class="mx-auto max-w-[1320px] relative pointer-events-auto">
        <!-- Dark Espresso Pill Capsule Navbar -->
        <div
            id="site-navbar-capsule"
            class="rounded-full bg-[#18110C]/90 backdrop-blur-2xl border border-white/15 shadow-[0_20px_50px_rgba(0,0,0,0.55)] px-3 sm:px-6 lg:px-7 h-14 sm:h-16 lg:h-[68px] flex items-center justify-between gap-2 sm:gap-4 transition-all duration-300"
        >

            <!-- Brand Logo -->
            <a href="<?php echo e(route('beranda')); ?>" class="flex items-center gap-2 sm:gap-3 group shrink-0">
                <div class="w-9 h-9 sm:w-11 sm:h-11 lg:w-12 lg:h-12 rounded-full bg-white overflow-hidden shrink-0 shadow-[0_2px_12px_rgba(0,0,0,0.35)] ring-2 ring-white/20 transition duration-300 group-hover:scale-105 group-hover:ring-[#C59A58]">
                    <img
                        src="<?php echo e(asset('assets/images/logo-sembada.png')); ?>"
                        alt="Logo Sembada Coffee &amp; Eatery"
                        class="w-full h-full object-contain block"
                    >
                </div>
                <div class="leading-none">
                    <span class="block font-sans font-bold tracking-[0.18em] sm:tracking-[0.22em] text-[11px] sm:text-[13px] uppercase text-white group-hover:text-[#D5B588] transition">S E M B A D A</span>
                    <span class="hidden min-[360px]:block text-[10px] tracking-wide text-[#B8A99D] font-serif italic mt-0.5">Coffee &amp; Eatery</span>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <nav class="hidden lg:flex items-center gap-7 text-[13px] font-medium tracking-wide">
                <a href="<?php echo e(route('beranda')); ?>" class="nav-link-luxury py-1.5 transition <?php echo e(request()->routeIs('beranda') ? 'is-active text-white font-semibold' : 'text-[#CFC4BA] hover:text-[#E8DDD1]'); ?>">
                    Beranda
                </a>
                <a href="<?php echo e(route('pelanggan.katalog')); ?>" class="nav-link-luxury py-1.5 transition <?php echo e(request()->routeIs('pelanggan.katalog*') ? 'is-active text-white font-semibold' : 'text-[#CFC4BA] hover:text-[#E8DDD1]'); ?>">
                    Menu
                </a>
                <a href="<?php echo e(route('pelanggan.tentang')); ?>" class="nav-link-luxury py-1.5 transition <?php echo e(request()->routeIs('pelanggan.tentang', 'pelanggan.cerita') ? 'is-active text-white font-semibold' : 'text-[#CFC4BA] hover:text-[#E8DDD1]'); ?>">
                    Tentang
                </a>
                <a href="<?php echo e(route('pelanggan.lokasi')); ?>" class="nav-link-luxury py-1.5 transition <?php echo e(request()->routeIs('pelanggan.lokasi') ? 'is-active text-white font-semibold' : 'text-[#CFC4BA] hover:text-[#E8DDD1]'); ?>">
                    Lokasi
                </a>
                <a href="<?php echo e(route('pelanggan.promo')); ?>" class="nav-link-luxury py-1.5 transition <?php echo e(request()->routeIs('pelanggan.promo') ? 'is-active text-white font-semibold' : 'text-[#CFC4BA] hover:text-[#E8DDD1]'); ?>">
                    Promo
                </a>
            </nav>

            <!-- Search & Actions -->
            <div class="flex items-center gap-1.5 sm:gap-3 shrink-0">
                <!-- Cart Button -->
                <a
                    href="<?php echo e(route('pelanggan.keranjang')); ?>"
                    title="Keranjang Belanja"
                    class="w-9 h-9 rounded-full bg-white hover:bg-[#FAF7F2] hover:ring-2 hover:ring-[#C59A58]/50 flex items-center justify-center text-[#1F1A16] relative transition-all duration-200 shadow-sm shrink-0 hover:scale-105 active:scale-95"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span
                        id="nav-cart-badge"
                        class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-[#8C5A3C] text-white text-[10px] font-bold flex items-center justify-center shadow ring-2 ring-[#18110C] <?php echo e($jumlahItemKeranjang > 0 ? '' : 'hidden'); ?>"
                    ><?php echo e($jumlahItemKeranjang); ?></span>
                </a>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                    <!-- Pengaturan Akun Member -->
                    <a
                        href="<?php echo e(auth()->user()->adalahAdminAtauKasir() ? route('admin.dashboard') : route('akun.profil')); ?>"
                        title="<?php echo e(auth()->user()->adalahAdminAtauKasir() ? 'Panel Admin' : 'Pengaturan Akun Member'); ?>"
                        class="w-9 h-9 rounded-full bg-white hover:bg-[#FAF7F2] hover:ring-2 hover:ring-[#C59A58]/50 flex items-center justify-center text-[#1F1A16] relative transition-all duration-200 shadow-sm shrink-0 hover:scale-105 active:scale-95"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </a>
                <?php else: ?>
                    <!-- Lacak Pesanan Langsung Tamu -->
                    <a
                        href="<?php echo e(route('pelanggan.lacak')); ?>"
                        title="Lacak Pesanan"
                        class="w-9 h-9 rounded-full bg-white hover:bg-[#FAF7F2] hover:ring-2 hover:ring-[#C59A58]/50 flex items-center justify-center text-[#1F1A16] relative transition-all duration-200 shadow-sm shrink-0 hover:scale-105 active:scale-95"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(auth()->user()->adalahAdminAtauKasir() ? route('admin.dashboard') : route('akun.profil')); ?>" class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#8C5A3C] to-[#9E6745] hover:from-[#9E6745] hover:to-[#B37750] border border-white/20 text-white px-4 sm:px-5 py-2 text-xs font-semibold transition-all duration-200 shadow-[0_4px_15px_rgba(140,90,60,0.3)] shrink-0 hover:scale-[1.02] active:scale-95">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span class="hidden sm:inline"><?php echo e(Str::words(auth()->user()->nama, 2, '')); ?></span>
                        <span class="sm:hidden">Akun</span>
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('masuk')); ?>" class="inline-flex items-center rounded-full bg-gradient-to-r from-[#8C5A3C] to-[#9E6745] hover:from-[#9E6745] hover:to-[#B37750] border border-white/20 text-white px-5 sm:px-6 py-2 text-xs font-semibold tracking-wide transition-all duration-200 shadow-[0_4px_15px_rgba(140,90,60,0.3)] shrink-0 hover:scale-[1.02] active:scale-95">
                        Masuk
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <!-- Mobile & Tablet Menu Hamburger -->
                <button
                    type="button"
                    id="btn-menu-mobile"
                    aria-controls="mobile-nav-drawer"
                    aria-expanded="false"
                    aria-label="Buka Menu Navigasi"
                    class="lg:hidden relative z-50 w-9 h-9 rounded-full bg-white/15 hover:bg-white/25 border border-white/15 flex items-center justify-center text-white transition cursor-pointer shrink-0 active:scale-95"
                >
                    <svg id="icon-menu-open" class="w-5 h-5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="icon-menu-close" class="w-5 h-5 hidden pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</header>

<script>
    (function () {
        function setupNavbarScroll() {
            const capsule = document.getElementById('site-navbar-capsule');
            if (!capsule) return;

            let ticking = false;
            function updateNavbar() {
                if (window.scrollY > 20) {
                    capsule.classList.add('bg-[#140D08]/95', 'border-white/25', 'shadow-[0_25px_60px_rgba(0,0,0,0.7)]');
                    capsule.classList.remove('bg-[#18110C]/90', 'border-white/15', 'shadow-[0_20px_50px_rgba(0,0,0,0.55)]');
                } else {
                    capsule.classList.remove('bg-[#140D08]/95', 'border-white/25', 'shadow-[0_25px_60px_rgba(0,0,0,0.7)]');
                    capsule.classList.add('bg-[#18110C]/90', 'border-white/15', 'shadow-[0_20px_50px_rgba(0,0,0,0.55)]');
                }
                ticking = false;
            }

            window.addEventListener('scroll', function () {
                if (!ticking) {
                    window.requestAnimationFrame(updateNavbar);
                    ticking = true;
                }
            }, { passive: true });

            updateNavbar();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', setupNavbarScroll);
        } else {
            setupNavbarScroll();
        }
    })();
</script>
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/components/navbar.blade.php ENDPATH**/ ?>