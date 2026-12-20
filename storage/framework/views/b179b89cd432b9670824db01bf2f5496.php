<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="theme-color" content="#1C1511">
    <meta name="sw-url" content="<?php echo e(asset('sw.js')); ?>">
    <link rel="manifest" href="<?php echo e(asset('manifest.webmanifest')); ?>">
    <link rel="icon" type="image/png" href="<?php echo e(asset('assets/images/logo-sembada.png')); ?>?v=3">
    <link rel="apple-touch-icon" href="<?php echo e(asset('icons/icon-192x192.png')); ?>?v=3">
    <title><?php echo e($title ?? 'Sembada Caffe & Eatery · Seduhan Hangat, Rasa yang Membumi'); ?></title>
    <meta name="description" content="Pesan kopi artisan Nusantara, Uji Matcha, dan Nasi Kulit Crispy langsung dari PWA Sembada Caffe & Eatery.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;0,800;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,500,1,0" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

</head>
<body class="min-h-screen flex flex-col bg-[#FAF7F2] text-[#1F140E] antialiased selection:bg-[#C5A880] selection:text-[#140D08]">
    <div id="sembada-scroll-progress" class="sembada-scroll-progress" aria-hidden="true"></div>
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:bg-[#140D08] focus:text-[#FAF7F2] focus:px-4 focus:py-2 focus:rounded-lg text-xs font-bold border border-[#C5A880]/30 shadow-lg">
        Loncat ke konten utama
    </a>

    <?php if (isset($component)) { $__componentOriginala591787d01fe92c5706972626cdf7231 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala591787d01fe92c5706972626cdf7231 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.navbar','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala591787d01fe92c5706972626cdf7231)): ?>
<?php $attributes = $__attributesOriginala591787d01fe92c5706972626cdf7231; ?>
<?php unset($__attributesOriginala591787d01fe92c5706972626cdf7231); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala591787d01fe92c5706972626cdf7231)): ?>
<?php $component = $__componentOriginala591787d01fe92c5706972626cdf7231; ?>
<?php unset($__componentOriginala591787d01fe92c5706972626cdf7231); ?>
<?php endif; ?>

    <?php if (isset($component)) { $__componentOriginaladbdd8ac1ea86a411f340473ab665c0d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaladbdd8ac1ea86a411f340473ab665c0d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.luxury-toast','data' => ['theme' => 'pelanggan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('luxury-toast'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['theme' => 'pelanggan']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaladbdd8ac1ea86a411f340473ab665c0d)): ?>
<?php $attributes = $__attributesOriginaladbdd8ac1ea86a411f340473ab665c0d; ?>
<?php unset($__attributesOriginaladbdd8ac1ea86a411f340473ab665c0d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaladbdd8ac1ea86a411f340473ab665c0d)): ?>
<?php $component = $__componentOriginaladbdd8ac1ea86a411f340473ab665c0d; ?>
<?php unset($__componentOriginaladbdd8ac1ea86a411f340473ab665c0d); ?>
<?php endif; ?>

    <main id="konten-utama" class="flex-1 <?php echo e(request()->routeIs('beranda', 'pelanggan.cerita', 'pelanggan.tentang') ? '' : 'pt-24 sm:pt-28'); ?>">
        <?php echo e($slot); ?>

    </main>

    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('pelanggan.modal-detail-produk', []);

$__key = null;

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3390899278-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key);

echo $__html;

unset($__html);
unset($__key);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>

    <?php if (isset($component)) { $__componentOriginal8a8716efb3c62a45938aca52e78e0322 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8a8716efb3c62a45938aca52e78e0322 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.footer','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('footer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8a8716efb3c62a45938aca52e78e0322)): ?>
<?php $attributes = $__attributesOriginal8a8716efb3c62a45938aca52e78e0322; ?>
<?php unset($__attributesOriginal8a8716efb3c62a45938aca52e78e0322); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8a8716efb3c62a45938aca52e78e0322)): ?>
<?php $component = $__componentOriginal8a8716efb3c62a45938aca52e78e0322; ?>
<?php unset($__componentOriginal8a8716efb3c62a45938aca52e78e0322); ?>
<?php endif; ?>

    <!-- Right-Side Slide-Over Navigation Drawer (Kopi Tuku / Fore Editorial Style) -->
    <div
        id="mobile-nav-drawer"
        class="fixed inset-0 z-[120] hidden lg:hidden"
        role="dialog"
        aria-modal="true"
        aria-label="Menu Navigasi Sembada"
    >
        <!-- Dimmed Backdrop -->
        <div
            id="mobile-nav-backdrop"
            class="fixed inset-0 bg-[#120C08]/60 backdrop-blur-[2px] opacity-0 transition-opacity duration-300"
        ></div>

        <!-- Slide-In Crema Sheet -->
        <div
            id="mobile-nav-panel"
            class="fixed inset-y-0 right-0 w-[88vw] max-w-[360px] bg-[#FAF7F2] text-[#1F1510] shadow-[-24px_0_60px_rgba(18,12,8,0.28)] border-l border-[#E7DDD0] flex flex-col justify-between translate-x-full transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]"
        >
            <!-- Top Bar inside Drawer -->
            <div class="px-6 pt-5 pb-4 border-b border-[#EAE1D5] flex items-center justify-between gap-3">
                <a href="<?php echo e(route('beranda')); ?>" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-white border border-[#DFD5C8] overflow-hidden shrink-0 shadow-sm">
                        <img
                            src="<?php echo e(asset('assets/images/logo-sembada.png')); ?>"
                            alt="Logo Sembada Coffee &amp; Eatery"
                            class="w-full h-full object-contain block"
                        >
                    </div>
                    <div class="leading-none">
                        <span class="block font-sans text-[11px] font-bold tracking-[0.22em] uppercase text-[#1F1510]">S E M B A D A</span>
                        <span class="block text-[11px] font-serif italic text-[#8C7A6B] mt-0.5">Coffee &amp; Eatery</span>
                    </div>
                </a>
                <button
                    type="button"
                    id="btn-menu-mobile-close"
                    aria-label="Tutup Menu"
                    class="w-9 h-9 rounded-full border border-[#DFD5C8] bg-white hover:bg-[#1F1510] hover:text-white hover:border-[#1F1510] text-[#1F1510] flex items-center justify-center transition cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Scrollable Content: Clean Editorial Link List -->
            <div class="flex-1 overflow-y-auto px-6 py-5 space-y-6">
                <!-- Search (Mobile Only) -->
                <form action="<?php echo e(route('pelanggan.katalog')); ?>" method="GET" class="relative md:hidden">
                    <svg class="w-4 h-4 text-[#8C7A6B] absolute left-3.5 top-3 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input
                        type="text"
                        name="cari"
                        placeholder="Cari kopi, matcha, makanan..."
                        value="<?php echo e(request('cari')); ?>"
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-white border border-[#E5DDD2] text-[#1F1A16] placeholder-[#9B8D81] text-xs font-medium focus:border-[#8C5A3C] focus:outline-none"
                    >
                </form>

                <!-- Primary Navigation Links (Pure Editorial Hairlines, Zero Pill-Box Clutter) -->
                <nav class="divide-y divide-[#EAE1D5]">
                    <?php
                        $navItems = [
                            ['label' => 'Beranda', 'route' => 'beranda', 'active' => request()->routeIs('beranda')],
                            ['label' => 'Daftar Menu', 'route' => 'pelanggan.katalog', 'active' => request()->routeIs('pelanggan.katalog*')],
                            ['label' => 'Tentang Kami', 'route' => 'pelanggan.tentang', 'active' => request()->routeIs('pelanggan.tentang', 'pelanggan.cerita')],
                            ['label' => 'Lokasi & Reservasi', 'route' => 'pelanggan.lokasi', 'active' => request()->routeIs('pelanggan.lokasi')],
                            ['label' => 'Promo & Voucher', 'route' => 'pelanggan.promo', 'active' => request()->routeIs('pelanggan.promo')],
                            ['label' => 'Lacak Pesanan', 'route' => 'pelanggan.lacak', 'active' => request()->routeIs('pelanggan.lacak')],
                        ];
                    ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a
                            href="<?php echo e(route($item['route'])); ?>"
                            class="group flex items-center justify-between py-3.5 text-[15px] transition <?php echo e($item['active'] ? 'font-bold text-[#8C5A3C]' : 'font-medium text-[#1F1510] hover:text-[#8C5A3C]'); ?>"
                        >
                            <span><?php echo e($item['label']); ?></span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item['active']): ?>
                                <span class="w-1.5 h-1.5 rounded-full bg-[#8C5A3C]"></span>
                            <?php else: ?>
                                <svg class="w-4 h-4 text-[#B7A696] group-hover:text-[#8C5A3C] group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5l7 7-7 7"/>
                                </svg>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </nav>

                <!-- Secondary Info Links -->
                <div class="pt-1 flex items-center gap-4 text-xs font-medium text-[#786E65]">
                    <a href="<?php echo e(route('pelanggan.cerita')); ?>" class="hover:text-[#1F1510] transition">Cerita Kopi</a>
                    <span class="text-[#D4C8BA]">&bull;</span>
                    <a href="<?php echo e(route('pelanggan.bantuan')); ?>" class="hover:text-[#1F1510] transition">Pusat Bantuan</a>
                </div>
            </div>

            <!-- Drawer Footer -->
            <div class="px-6 py-5 border-t border-[#EAE1D5] bg-[#F4EFE6]/70 space-y-3.5">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                    <div class="flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-[#1F1510] truncate"><?php echo e(auth()->user()->nama); ?></p>
                            <p class="text-[11px] text-[#786E65] truncate"><?php echo e(auth()->user()->email); ?></p>
                        </div>
                        <form method="POST" action="<?php echo e(route('keluar')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="text-xs font-semibold text-rose-700 hover:underline shrink-0">Keluar</button>
                        </form>
                    </div>
                    <a
                        href="<?php echo e(auth()->user()->adalahAdminAtauKasir() ? route('admin.dashboard') : route('akun.profil')); ?>"
                        class="block w-full text-center rounded-xl bg-[#1F1510] hover:bg-[#8C5A3C] text-white py-2.5 text-xs font-bold transition"
                    >
                        <?php echo e(auth()->user()->adalahAdminAtauKasir() ? 'Buka Panel ERP Admin' : 'Profil Akun Member'); ?>

                    </a>
                <?php else: ?>
                    <div class="grid grid-cols-2 gap-2.5">
                        <a href="<?php echo e(route('masuk')); ?>" class="text-center rounded-xl border border-[#1F1510]/25 bg-white hover:border-[#1F1510] text-[#1F1510] py-2.5 text-xs font-bold transition">
                            Masuk
                        </a>
                        <a href="<?php echo e(route('daftar')); ?>" class="text-center rounded-xl bg-[#1F1510] hover:bg-[#8C5A3C] text-white py-2.5 text-xs font-bold transition">
                            Daftar
                        </a>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <p class="text-[11px] text-[#8C7A6B] flex items-center justify-between">
                    <span>Kedai Sembada Pusat</span>
                    <span class="font-medium text-[#5A4B40]">13.00 – 23.00 WIB</span>
                </p>
            </div>
        </div>
    </div>

    <script>
        (function () {
            function initNavbarDrawer() {
                const btnOpen = document.getElementById('btn-menu-mobile');
                const btnClose = document.getElementById('btn-menu-mobile-close');
                const drawer = document.getElementById('mobile-nav-drawer');
                const backdrop = document.getElementById('mobile-nav-backdrop');
                const panel = document.getElementById('mobile-nav-panel');
                const iconOpen = document.getElementById('icon-menu-open');
                const iconClose = document.getElementById('icon-menu-close');
                const cartBadge = document.getElementById('nav-cart-badge');

                if (!btnOpen || !drawer || !panel || btnOpen.dataset.drawerBound === '1') return;
                btnOpen.dataset.drawerBound = '1';

                let closeTimer = null;

                function openDrawer() {
                    if (closeTimer) clearTimeout(closeTimer);
                    drawer.classList.remove('hidden');
                    btnOpen.setAttribute('aria-expanded', 'true');
                    if (iconOpen) iconOpen.classList.add('hidden');
                    if (iconClose) iconClose.classList.remove('hidden');
                    document.body.style.overflow = 'hidden';

                    requestAnimationFrame(() => {
                        if (backdrop) backdrop.classList.remove('opacity-0');
                        panel.classList.remove('translate-x-full');
                    });
                }

                function closeDrawer() {
                    btnOpen.setAttribute('aria-expanded', 'false');
                    if (iconOpen) iconOpen.classList.remove('hidden');
                    if (iconClose) iconClose.classList.add('hidden');
                    document.body.style.overflow = '';

                    if (backdrop) backdrop.classList.add('opacity-0');
                    panel.classList.add('translate-x-full');

                    closeTimer = setTimeout(() => {
                        drawer.classList.add('hidden');
                    }, 280);
                }

                btnOpen.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    if (drawer.classList.contains('hidden')) {
                        openDrawer();
                    } else {
                        closeDrawer();
                    }
                });

                if (btnClose) {
                    btnClose.addEventListener('click', function (e) {
                        e.preventDefault();
                        closeDrawer();
                    });
                }

                if (backdrop) {
                    backdrop.addEventListener('click', closeDrawer);
                }

                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && !drawer.classList.contains('hidden')) {
                        closeDrawer();
                    }
                });

                window.addEventListener('keranjang-diperbarui', function (e) {
                    if (!cartBadge) return;
                    const jumlah = e.detail && typeof e.detail.jumlah !== 'undefined' ? Number(e.detail.jumlah) : null;
                    if (jumlah !== null && !Number.isNaN(jumlah)) {
                        cartBadge.textContent = String(jumlah);
                        cartBadge.classList.toggle('hidden', jumlah <= 0);
                    }
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initNavbarDrawer);
            } else {
                initNavbarDrawer();
            }
        })();
    </script>

    <?php echo str_replace(
        'data-update-uri="' . app('livewire')->getUpdateUri() . '"',
        'data-update-uri="' . e(url('/livewire/update')) . '"',
        \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts()
    ); ?>


    <script>
        (function () {
            function initSembadaReveals() {
                const els = document.querySelectorAll('.sembada-reveal:not(.is-visible), .reveal-on-scroll:not(.is-visible)');
                if (!els.length) return;

                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
                    els.forEach((el) => el.classList.add('is-visible'));
                    return;
                }

                const observer = new IntersectionObserver((entries, obs) => {
                    let batchIndex = 0;
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;
                        const el = entry.target;
                        if (!el.style.transitionDelay) {
                            const delay = Math.min(batchIndex * 70, 280);
                            el.style.transitionDelay = delay + 'ms';
                            batchIndex++;
                        }
                        el.classList.add('is-visible');
                        obs.unobserve(el);
                    });
                }, { threshold: 0.06, rootMargin: '0px 0px -20px 0px' });

                els.forEach((el) => observer.observe(el));
            }

            function initScrollProgress() {
                const bar = document.getElementById('sembada-scroll-progress');
                if (!bar || bar.dataset.bound === '1') return;
                bar.dataset.bound = '1';

                let ticking = false;
                function updateProgress() {
                    const doc = document.documentElement;
                    const maxScroll = doc.scrollHeight - window.innerHeight;
                    const ratio = maxScroll > 0 ? Math.min(Math.max(window.scrollY / maxScroll, 0), 1) : 0;
                    bar.style.transform = `scaleX(${ratio.toFixed(4)})`;
                    ticking = false;
                }

                window.addEventListener('scroll', () => {
                    if (!ticking) {
                        window.requestAnimationFrame(updateProgress);
                        ticking = true;
                    }
                }, { passive: true });
                updateProgress();
            }

            function bootLuxuryMotion() {
                initSembadaReveals();
                initScrollProgress();
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', bootLuxuryMotion);
            } else {
                bootLuxuryMotion();
            }
            document.addEventListener('livewire:navigated', bootLuxuryMotion);
        })();
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/components/layouts/pelanggan.blade.php ENDPATH**/ ?>