<?php if (isset($component)) { $__componentOriginaldc4d54683c6887a944d55922532dde73 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldc4d54683c6887a944d55922532dde73 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.pelanggan','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.pelanggan'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php
        $slides = [
            [
                'id' => 0,
                'nama' => 'NASI KULIT',
                'tagline' => 'Khas Dapur Sembada',
                'deskripsi' => 'Kulit Crispy Gurih · Serundeng Rempah · Sambal Pedas',
                'foto' => asset('assets/images/menu/nasi-kulit-crispy.jpg'),
                'query' => 'Nasi Kulit',
            ],
            [
                'id' => 1,
                'nama' => 'MATCHA',
                'tagline' => 'Ceremonial Uji Kyoto',
                'deskripsi' => 'Ceremonial Grade Uji · Susu Segar Murni · Dingin & Hangat',
                'foto' => asset('assets/images/menu/uji-matcha-latte.jpg'),
                'query' => 'Matcha',
            ],
            [
                'id' => 2,
                'nama' => 'KOPI ARENIAN',
                'tagline' => 'Racikan Klasik Harian',
                'deskripsi' => 'Robusta Blend · Gula Aren Asli · Susu Segar',
                'foto' => asset('assets/images/menu/es-kopi-susu-arenian.jpg'),
                'query' => 'Arenian',
            ],
        ];
    ?>

    <style>
        /* === HERO & LANDING PAGE PREMIUM ANIMATIONS === */
        #hero-carousel .hero-bg {
            transition: opacity 1200ms cubic-bezier(0.22, 1, 0.36, 1), transform 6500ms cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        #hero-carousel .hero-slide {
            transition: opacity 680ms cubic-bezier(0.22, 1, 0.36, 1), transform 780ms cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }

        /* Staggered element choreography inside active hero slide */
        #hero-carousel .hero-anim-title {
            transition: opacity 720ms cubic-bezier(0.16, 1, 0.3, 1), transform 780ms cubic-bezier(0.16, 1, 0.3, 1), filter 720ms ease;
            transition-delay: 60ms;
        }
        #hero-carousel .hero-anim-divider {
            transition: transform 680ms cubic-bezier(0.16, 1, 0.3, 1), opacity 500ms ease;
            transition-delay: 150ms;
            transform-origin: center;
        }
        #hero-carousel .hero-anim-desc {
            transition: opacity 680ms cubic-bezier(0.16, 1, 0.3, 1), transform 720ms cubic-bezier(0.16, 1, 0.3, 1);
            transition-delay: 220ms;
        }
        #hero-carousel .hero-anim-visual {
            transition: opacity 760ms cubic-bezier(0.16, 1, 0.3, 1), transform 820ms cubic-bezier(0.34, 1.56, 0.64, 1);
            transition-delay: 280ms;
        }

        /* Inactive vs Active states for staggered children */
        #hero-carousel .hero-slide[aria-hidden="true"] .hero-anim-title {
            opacity: 0;
            transform: translateY(18px) scale(0.96);
            filter: blur(4px);
        }
        #hero-carousel .hero-slide[aria-hidden="false"] .hero-anim-title {
            opacity: 1;
            transform: translateY(0) scale(1);
            filter: blur(0);
        }
        #hero-carousel .hero-slide[aria-hidden="true"] .hero-anim-divider {
            opacity: 0;
            transform: scaleX(0);
        }
        #hero-carousel .hero-slide[aria-hidden="false"] .hero-anim-divider {
            opacity: 1;
            transform: scaleX(1);
        }
        #hero-carousel .hero-slide[aria-hidden="true"] .hero-anim-desc {
            opacity: 0;
            transform: translateY(14px);
        }
        #hero-carousel .hero-slide[aria-hidden="false"] .hero-anim-desc {
            opacity: 1;
            transform: translateY(0);
        }
        #hero-carousel .hero-slide[aria-hidden="true"] .hero-anim-visual {
            opacity: 0;
            transform: translateY(22px) scale(0.88);
        }
        #hero-carousel .hero-slide[aria-hidden="false"] .hero-anim-visual {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        #hero-carousel .hero-peek-card {
            transition: opacity 480ms cubic-bezier(0.22, 1, 0.36, 1), transform 580ms cubic-bezier(0.16, 1, 0.3, 1);
        }
        #hero-carousel .hero-showcase-img {
            transition: transform 900ms cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes heroProgressFill {
            from { width: 0%; }
            to { width: 100%; }
        }
        @keyframes heroFloatBob {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-7px); }
        }
        @keyframes heroOrbitSpin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        @keyframes heroAuraPulse {
            0%, 100% { opacity: 0.4; transform: scale(0.97); }
            50% { opacity: 0.78; transform: scale(1.07); }
        }
        @keyframes heroSteamRise {
            0% { opacity: 0; transform: translateY(16px) scale(0.85); }
            35% { opacity: 0.42; }
            75% { opacity: 0.22; }
            100% { opacity: 0; transform: translateY(-58px) scale(1.25); }
        }
        @keyframes heroCtaShine {
            0% { transform: translateX(-160%) skewX(-22deg); }
            35%, 100% { transform: translateX(260%) skewX(-22deg); }
        }
        @keyframes heroScrollNudge {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(4px); }
        }

        .hero-float-showcase {
            animation: heroFloatBob 4.6s ease-in-out infinite;
        }
        .hero-orbit-ring {
            animation: heroOrbitSpin 26s linear infinite;
        }
        .hero-aura-glow {
            animation: heroAuraPulse 3.8s ease-in-out infinite;
        }
        .hero-steam-1 {
            animation: heroSteamRise 4.2s ease-out infinite;
        }
        .hero-steam-2 {
            animation: heroSteamRise 5.1s ease-out 1.4s infinite;
        }
        .hero-steam-3 {
            animation: heroSteamRise 4.7s ease-out 2.7s infinite;
        }
        .hero-cta-shine {
            animation: heroCtaShine 4.5s cubic-bezier(0.16, 1, 0.3, 1) infinite;
        }
        .hero-scroll-nudge {
            animation: heroScrollNudge 2.2s ease-in-out infinite;
        }

        /* Scroll-triggered reveal system */
        .reveal-on-scroll {
            opacity: 0;
            transform: translateY(26px);
            transition: opacity 720ms cubic-bezier(0.16, 1, 0.3, 1), transform 760ms cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .reveal-on-scroll.reveal-scale {
            transform: translateY(18px) scale(0.96);
        }
        .reveal-on-scroll.is-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        @media (prefers-reduced-motion: reduce) {
            #hero-carousel .hero-bg,
            #hero-carousel .hero-slide,
            #hero-carousel .hero-peek-card,
            #hero-carousel .hero-showcase-img,
            #hero-carousel .hero-anim-title,
            #hero-carousel .hero-anim-divider,
            #hero-carousel .hero-anim-desc,
            #hero-carousel .hero-anim-visual,
            .reveal-on-scroll {
                transition-duration: 180ms !important;
                transition-delay: 0ms !important;
            }
            .hero-float-showcase,
            .hero-orbit-ring,
            .hero-aura-glow,
            .hero-steam-1,
            .hero-steam-2,
            .hero-steam-3,
            .hero-cta-shine,
            .hero-scroll-nudge {
                animation: none !important;
            }
            .reveal-on-scroll {
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>

    <!-- HERO SECTION FULL-BLEED (Floating Navbar + Smooth Auto-Rotating Peek Carousel) -->
    <section
        id="hero-carousel"
        class="relative bg-[#18120E] text-[#FAF7F2] min-h-[100svh] sm:min-h-[720px] lg:min-h-[780px] flex flex-col justify-between overflow-hidden select-none cursor-grab active:cursor-grabbing touch-pan-y"
        style="user-select: none; -webkit-user-select: none;"
    >
        <!-- Layered Background Crossfade + Gentle Ken Burns Motion -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $slides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div
                    id="hero-bg-<?php echo e($i); ?>"
                    class="hero-bg absolute inset-0 bg-cover bg-center <?php echo e($i === 0 ? 'opacity-45 scale-100 z-[1]' : 'opacity-0 scale-100 z-0'); ?>"
                    style="background-image: url('<?php echo e($s['foto']); ?>')"
                ></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <!-- Moody Dark Vignette + Warm Amber Espresso Spotlight + Seamless Bottom Transition -->
        <div class="absolute inset-0 z-[2] bg-gradient-to-b from-[#16100C]/85 via-[#1C130D]/55 to-[#160D08] pointer-events-none"></div>
        <div class="absolute inset-0 z-[2] pointer-events-none" style="background: radial-gradient(circle at 50% 54%, rgba(197, 154, 88, 0.16) 0%, rgba(140, 90, 60, 0.08) 34%, transparent 65%);"></div>

        <!-- Floating Navbar Spacer -->
        <div class="h-20 sm:h-24 shrink-0 pointer-events-none" aria-hidden="true"></div>

        <!-- Left Side Peek (Stacked Crossfade Thumbnails) -->
        <button
            type="button"
            id="hero-side-prev"
            class="hidden lg:flex items-center gap-4 absolute -left-8 xl:-left-4 top-[57%] -translate-y-1/2 z-20 group text-left transition-transform duration-300 hover:translate-x-2 focus:outline-none cursor-pointer"
            title="Geser ke Menu Sebelumnya"
        >
            <div class="relative w-24 h-24 xl:w-28 xl:h-28 rounded-full overflow-hidden border-2 border-white/20 shadow-[0_15px_35px_rgba(0,0,0,0.65)] bg-[#261B14] transition duration-300 group-hover:scale-105 group-hover:border-[#C59A58] shrink-0">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $slides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <img
                        id="hero-prev-img-<?php echo e($i); ?>"
                        src="<?php echo e($s['foto']); ?>"
                        alt="<?php echo e($s['nama']); ?>"
                        class="hero-peek-card absolute inset-0 w-full h-full object-cover pointer-events-none <?php echo e($i === 2 ? 'opacity-95 scale-100' : 'opacity-0 scale-110'); ?>"
                    >
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div class="pr-4">
                <span class="block text-[9px] uppercase tracking-[0.25em] text-[#C59A58] font-semibold opacity-0 group-hover:opacity-100 transition duration-300 mb-0.5">&lsaquo; Sebelumnya</span>
                <span id="hero-side-prev-txt" class="block text-[11px] xl:text-xs font-bold text-white/85 group-hover:text-white tracking-[0.28em] [word-spacing:0.35em] uppercase whitespace-nowrap drop-shadow transition-opacity duration-300">
                    <?php echo e($slides[2]['nama']); ?>

                </span>
            </div>
        </button>

        <!-- Right Side Peek (Stacked Crossfade Thumbnails) -->
        <button
            type="button"
            id="hero-side-next"
            class="hidden lg:flex items-center gap-4 absolute -right-8 xl:-right-4 top-[57%] -translate-y-1/2 z-20 group text-right transition-transform duration-300 hover:-translate-x-2 focus:outline-none cursor-pointer"
            title="Geser ke Menu Selanjutnya"
        >
            <div class="pl-4">
                <span class="block text-[9px] uppercase tracking-[0.25em] text-[#C59A58] font-semibold opacity-0 group-hover:opacity-100 transition duration-300 mb-0.5">Selanjutnya &rsaquo;</span>
                <span id="hero-side-next-txt" class="block text-[11px] xl:text-xs font-bold text-white/85 group-hover:text-white tracking-[0.28em] [word-spacing:0.35em] uppercase whitespace-nowrap drop-shadow transition-opacity duration-300">
                    <?php echo e($slides[1]['nama']); ?>

                </span>
            </div>
            <div class="relative w-24 h-24 xl:w-28 xl:h-28 rounded-full overflow-hidden border-2 border-white/20 shadow-[0_15px_35px_rgba(0,0,0,0.65)] bg-[#261B14] transition duration-300 group-hover:scale-105 group-hover:border-[#C59A58] shrink-0">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $slides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <img
                        id="hero-next-img-<?php echo e($i); ?>"
                        src="<?php echo e($s['foto']); ?>"
                        alt="<?php echo e($s['nama']); ?>"
                        class="hero-peek-card absolute inset-0 w-full h-full object-cover pointer-events-none <?php echo e($i === 1 ? 'opacity-95 scale-100' : 'opacity-0 scale-110'); ?>"
                    >
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </button>

        <!-- Central Hero Content -->
        <div class="relative z-10 mx-auto max-w-4xl px-4 sm:px-6 text-center pt-6 pb-10 flex-1 flex flex-col items-center justify-center w-full">
            <!-- Header Tagline -->
            <div class="mb-3 flex items-center justify-center gap-2.5">
                <span class="w-4 h-[1px] bg-[#C59A58]/60 hidden sm:inline-block"></span>
                <span class="inline-block text-[10px] sm:text-xs font-semibold tracking-[0.26em] sm:tracking-[0.38em] [word-spacing:0.3em] sm:[word-spacing:0.4em] uppercase text-[#EDE6DF]">
                    MENU UNGGULAN
                </span>
                <span class="w-4 h-[1px] bg-[#C59A58]/60 hidden sm:inline-block"></span>
            </div>

            <!-- Grid-Stacked Active Slide Container (Zero Layout Shift & Silky Choreographed Crossfade-Glide) -->
            <div class="grid w-full items-center">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $slides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div
                        id="hero-slide-<?php echo e($i); ?>"
                        aria-hidden="<?php echo e($i === 0 ? 'false' : 'true'); ?>"
                        class="hero-slide col-start-1 row-start-1 w-full flex flex-col items-center justify-center <?php echo e($i === 0 ? 'opacity-100 translate-x-0 scale-100 pointer-events-auto z-10' : 'opacity-0 translate-x-10 scale-95 pointer-events-none z-0'); ?>"
                    >
                        <h1 class="hero-anim-title font-sans text-3xl sm:text-6xl md:text-7xl font-black tracking-wide uppercase text-white leading-none drop-shadow-[0_6px_24px_rgba(0,0,0,0.6)]">
                            <?php echo e($s['nama']); ?>

                        </h1>

                        <!-- Warm Gold Accent Divider -->
                        <div class="hero-anim-divider w-12 h-[2px] bg-gradient-to-r from-[#A67C52] via-[#E5BF7D] to-[#A67C52] mx-auto my-4 sm:my-5 rounded-full shadow-sm"></div>

                        <p class="hero-anim-desc text-xs sm:text-sm text-[#E5DDD5]/90 max-w-xl mx-auto tracking-wider font-medium drop-shadow-sm px-2">
                            <?php echo e($s['deskripsi']); ?>

                        </p>

                        <!-- Visual Menu Circle + PESAN SEKARANG Button -->
                        <div class="hero-anim-visual mt-6 sm:mt-8 flex flex-col items-center">
                            <div class="relative flex flex-col items-center">
                                <!-- Ambient Warm Aura & Rising Aroma Wisps -->
                                <div class="hero-aura-glow absolute -top-3 w-36 h-36 sm:w-44 sm:h-44 rounded-full bg-radial from-[#C59A58]/30 via-[#8C5A3C]/10 to-transparent blur-xl pointer-events-none" style="background: radial-gradient(circle, rgba(197,154,88,0.28) 0%, rgba(140,90,60,0.08) 55%, transparent 75%);"></div>
                                <div class="absolute -top-8 inset-x-0 flex justify-center gap-4 pointer-events-none">
                                    <span class="hero-steam-1 w-2.5 h-8 rounded-full bg-[#FAF7F2]/20 blur-md"></span>
                                    <span class="hero-steam-2 w-3 h-10 rounded-full bg-[#C59A58]/25 blur-md"></span>
                                    <span class="hero-steam-3 w-2 h-7 rounded-full bg-[#FAF7F2]/15 blur-md"></span>
                                </div>

                                <!-- Floating Showcase Circle with Rotating Artisan Ring -->
                                <div class="hero-float-showcase relative -mb-5 z-0 group">
                                    <div class="hero-orbit-ring absolute -inset-2 rounded-full border border-dashed border-[#C59A58]/40 pointer-events-none"></div>
                                    <div class="w-28 h-28 sm:w-36 sm:h-36 rounded-full overflow-hidden border-[3px] border-white/30 ring-4 ring-[#C59A58]/20 shadow-[0_22px_55px_rgba(0,0,0,0.8)] bg-[#261B14] relative">
                                        <img src="<?php echo e($s['foto']); ?>" alt="<?php echo e($s['nama']); ?>" <?php if($i === 0): ?> fetchpriority="high" loading="eager" <?php else: ?> loading="lazy" <?php endif; ?> decoding="async" class="hero-showcase-img w-full h-full object-cover pointer-events-none group-hover:scale-110">
                                        <div class="absolute inset-0 bg-gradient-to-tr from-black/20 via-transparent to-white/15 pointer-events-none"></div>
                                    </div>
                                </div>

                                <a
                                    data-hero-cta
                                    href="<?php echo e(route('pelanggan.katalog', ['cari' => $s['query']])); ?>"
                                    class="group/cta relative z-10 overflow-hidden inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#FAF3E8] via-[#FFF9F0] to-[#F2E1C9] hover:from-[#FFFFFF] hover:to-[#F7E8D0] text-[#1A120D] ring-1 ring-[#C59A58]/50 px-7 sm:px-9 py-2.5 sm:py-3 text-[11px] sm:text-xs font-extrabold uppercase tracking-wider transition-all duration-300 shadow-[0_12px_32px_rgba(0,0,0,0.55)] hover:shadow-[0_16px_40px_rgba(197,154,88,0.45)] transform hover:-translate-y-0.5 active:translate-y-0"
                                >
                                    <span class="hero-cta-shine absolute inset-y-0 left-0 w-1/3 bg-gradient-to-r from-transparent via-[#C59A58]/35 to-transparent pointer-events-none"></span>
                                    <span class="relative">PESAN SEKARANG</span>
                                    <svg class="relative w-3.5 h-3.5 transition-transform duration-300 group-hover/cta:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Mobile Prev/Next Controls -->
            <div class="flex lg:hidden items-center justify-center gap-3 mt-6 z-20">
                <button type="button" id="hero-btn-prev-mob" class="px-4 py-1.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/15 text-[11px] font-bold uppercase tracking-wider text-white transition cursor-pointer active:scale-95">
                    &lsaquo; Sebelumnya
                </button>
                <button type="button" id="hero-btn-next-mob" class="px-4 py-1.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/15 text-[11px] font-bold uppercase tracking-wider text-white transition cursor-pointer active:scale-95">
                    Selanjutnya &rsaquo;
                </button>
            </div>

            <!-- Animated Progress Dots Indicator + Down Scroll Button -->
            <div class="mt-8 sm:mt-10 flex flex-col items-center gap-4 z-20">
                <div class="flex items-center gap-2" role="tablist" aria-label="Pilih menu unggulan">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $slides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button
                            type="button"
                            id="hero-dot-<?php echo e($i); ?>"
                            role="tab"
                            aria-selected="<?php echo e($i === 0 ? 'true' : 'false'); ?>"
                            onclick="window.heroSlider && window.heroSlider.goTo(<?php echo e($i); ?>)"
                            class="hero-dot relative h-1.5 rounded-full overflow-hidden transition-all duration-300 cursor-pointer <?php echo e($i === 0 ? 'w-10 bg-white/25' : 'w-2.5 bg-white/30 hover:bg-white/60'); ?>"
                            aria-label="<?php echo e($s['nama']); ?>"
                            title="<?php echo e($s['nama']); ?>"
                        >
                            <span
                                id="hero-dot-fill-<?php echo e($i); ?>"
                                class="block h-full rounded-full bg-white <?php echo e($i === 0 ? 'w-full' : 'w-0'); ?>"
                            ></span>
                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <a
                    href="#kenapa-sembada"
                    class="hero-scroll-nudge group w-10 h-10 rounded-full bg-[#2B221D]/90 hover:bg-[#3A2E27] border border-white/15 hover:border-[#C59A58]/60 flex items-center justify-center text-white/80 hover:text-[#E5BF7D] transition-all duration-300 shadow-lg"
                    title="Gulir ke bawah"
                >
                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-y-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Smooth Continuous Hero Carousel Engine (4.5s Auto-Cycle, Directional Crossfade-Glide, Synced Progress Pill) -->
    <script>
        (function () {
            const slidesData = <?php echo json_encode($slides, 15, 512) ?>;
            const total = slidesData.length;
            const DURATION_MS = 4500;
            let currentIdx = 0;
            let autoTimer = null;
            let remainingMs = DURATION_MS;
            let cycleStartedAt = performance.now();
            let isPaused = false;

            function animateProgressDot(activeIdx) {
                for (let i = 0; i < total; i++) {
                    const dotEl = document.getElementById('hero-dot-' + i);
                    const fillEl = document.getElementById('hero-dot-fill-' + i);
                    if (!dotEl || !fillEl) continue;

                    dotEl.setAttribute('aria-selected', i === activeIdx ? 'true' : 'false');
                    fillEl.style.animation = 'none';
                    fillEl.style.width = '0%';

                    if (i === activeIdx) {
                        dotEl.className = 'hero-dot relative h-1.5 rounded-full overflow-hidden transition-all duration-300 cursor-pointer w-10 bg-white/25';
                        void fillEl.offsetWidth;
                        fillEl.style.animation = 'heroProgressFill ' + DURATION_MS + 'ms linear forwards';
                        fillEl.style.animationPlayState = isPaused ? 'paused' : 'running';
                    } else {
                        dotEl.className = 'hero-dot relative h-1.5 rounded-full overflow-hidden transition-all duration-300 cursor-pointer w-2.5 bg-white/30 hover:bg-white/60';
                    }
                }
            }

            function setPaused(paused) {
                if (isPaused === paused) return;
                isPaused = paused;

                const activeFill = document.getElementById('hero-dot-fill-' + currentIdx);
                if (activeFill) {
                    activeFill.style.animationPlayState = paused ? 'paused' : 'running';
                }

                if (paused) {
                    if (autoTimer) {
                        clearTimeout(autoTimer);
                        autoTimer = null;
                    }
                    remainingMs = Math.max(200, remainingMs - (performance.now() - cycleStartedAt));
                } else {
                    cycleStartedAt = performance.now();
                    scheduleNext(remainingMs);
                }
            }

            function scheduleNext(delayMs) {
                if (autoTimer) clearTimeout(autoTimer);
                if (isPaused || document.hidden) return;
                cycleStartedAt = performance.now();
                autoTimer = setTimeout(() => {
                    renderSlide(currentIdx + 1, 1);
                    remainingMs = DURATION_MS;
                    scheduleNext(DURATION_MS);
                }, delayMs);
            }

            function resetCycle() {
                remainingMs = DURATION_MS;
                animateProgressDot(currentIdx);
                scheduleNext(DURATION_MS);
            }

            function updateSidePeeks(idx) {
                const prevIdx = (idx - 1 + total) % total;
                const nextIdx = (idx + 1) % total;

                for (let i = 0; i < total; i++) {
                    const pImg = document.getElementById('hero-prev-img-' + i);
                    const nImg = document.getElementById('hero-next-img-' + i);
                    if (pImg) {
                        pImg.classList.toggle('opacity-95', i === prevIdx);
                        pImg.classList.toggle('scale-100', i === prevIdx);
                        pImg.classList.toggle('opacity-0', i !== prevIdx);
                        pImg.classList.toggle('scale-110', i !== prevIdx);
                    }
                    if (nImg) {
                        nImg.classList.toggle('opacity-95', i === nextIdx);
                        nImg.classList.toggle('scale-100', i === nextIdx);
                        nImg.classList.toggle('opacity-0', i !== nextIdx);
                        nImg.classList.toggle('scale-110', i !== nextIdx);
                    }
                }

                const sidePrevTxt = document.getElementById('hero-side-prev-txt');
                const sideNextTxt = document.getElementById('hero-side-next-txt');
                if (sidePrevTxt) {
                    sidePrevTxt.style.opacity = '0.25';
                    setTimeout(() => {
                        sidePrevTxt.textContent = slidesData[prevIdx].nama;
                        sidePrevTxt.style.opacity = '1';
                    }, 160);
                }
                if (sideNextTxt) {
                    sideNextTxt.style.opacity = '0.25';
                    setTimeout(() => {
                        sideNextTxt.textContent = slidesData[nextIdx].nama;
                        sideNextTxt.style.opacity = '1';
                    }, 160);
                }
            }

            function renderSlide(targetIdx, direction) {
                const nextIdx = (targetIdx + total) % total;
                if (nextIdx === currentIdx) return;

                const prevIdx = currentIdx;
                currentIdx = nextIdx;
                const dir = direction >= 0 ? 1 : -1;

                const outSlide = document.getElementById('hero-slide-' + prevIdx);
                const inSlide = document.getElementById('hero-slide-' + currentIdx);

                if (outSlide) {
                    outSlide.setAttribute('aria-hidden', 'true');
                    outSlide.classList.remove('opacity-100', 'translate-x-0', 'translate-x-10', '-translate-x-10', 'scale-100', 'pointer-events-auto', 'z-10');
                    outSlide.classList.add('opacity-0', dir > 0 ? '-translate-x-10' : 'translate-x-10', 'scale-95', 'pointer-events-none', 'z-0');
                }

                if (inSlide) {
                    inSlide.setAttribute('aria-hidden', 'false');
                    inSlide.style.transition = 'none';
                    inSlide.classList.remove('opacity-100', 'translate-x-0', 'translate-x-10', '-translate-x-10', 'scale-100', 'scale-95', 'opacity-0', 'pointer-events-none', 'z-0');
                    inSlide.classList.add('opacity-0', dir > 0 ? 'translate-x-10' : '-translate-x-10', 'scale-95', 'pointer-events-auto', 'z-10');
                    void inSlide.offsetWidth;
                    inSlide.style.transition = '';
                    requestAnimationFrame(() => {
                        inSlide.classList.remove('opacity-0', 'translate-x-10', '-translate-x-10', 'scale-95');
                        inSlide.classList.add('opacity-100', 'translate-x-0', 'scale-100');
                    });
                }

                for (let i = 0; i < total; i++) {
                    const bgEl = document.getElementById('hero-bg-' + i);
                    if (!bgEl) continue;
                    if (i === currentIdx) {
                        bgEl.classList.remove('opacity-0', 'scale-100', 'z-0');
                        bgEl.classList.add('opacity-45', 'scale-105', 'z-[1]');
                    } else {
                        bgEl.classList.remove('opacity-45', 'scale-105', 'z-[1]');
                        bgEl.classList.add('opacity-0', 'scale-100', 'z-0');
                    }
                }

                updateSidePeeks(currentIdx);
                animateProgressDot(currentIdx);
            }

            function goTo(idx) {
                const target = (idx + total) % total;
                const dir = target > currentIdx ? 1 : -1;
                renderSlide(target, dir);
                resetCycle();
            }

            function next() {
                renderSlide(currentIdx + 1, 1);
                resetCycle();
            }

            function prev() {
                renderSlide(currentIdx - 1, -1);
                resetCycle();
            }

            window.heroSlider = { goTo, next, prev };

            function init() {
                const carousel = document.getElementById('hero-carousel');
                if (!carousel || carousel.dataset.carouselBound === '1') return;
                carousel.dataset.carouselBound = '1';

                const firstBg = document.getElementById('hero-bg-0');
                if (firstBg) {
                    requestAnimationFrame(() => {
                        firstBg.classList.remove('scale-100');
                        firstBg.classList.add('scale-105');
                    });
                }

                const sidePrev = document.getElementById('hero-side-prev');
                const sideNext = document.getElementById('hero-side-next');
                const btnPrevMob = document.getElementById('hero-btn-prev-mob');
                const btnNextMob = document.getElementById('hero-btn-next-mob');

                if (sidePrev) sidePrev.addEventListener('click', (e) => { e.preventDefault(); prev(); });
                if (sideNext) sideNext.addEventListener('click', (e) => { e.preventDefault(); next(); });
                if (btnPrevMob) btnPrevMob.addEventListener('click', (e) => { e.preventDefault(); prev(); });
                if (btnNextMob) btnNextMob.addEventListener('click', (e) => { e.preventDefault(); next(); });

                carousel.addEventListener('dragstart', (e) => e.preventDefault());

                let startX = 0;
                let startY = 0;
                let isDown = false;
                let swiped = false;

                carousel.addEventListener('pointerdown', (e) => {
                    if (e.target.closest('button') || e.target.closest('a') || e.target.closest('input') || e.target.closest('header')) return;
                    isDown = true;
                    setPaused(true);
                    swiped = false;
                    startX = e.clientX;
                    startY = e.clientY;
                });

                window.addEventListener('pointermove', (e) => {
                    if (!isDown || swiped) return;
                    const dx = e.clientX - startX;
                    const dy = e.clientY - startY;
                    if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) {
                        swiped = true;
                        setPaused(false);
                        if (dx < 0) next(); else prev();
                    }
                });

                const endPtr = () => {
                    if (isDown) setPaused(false);
                    isDown = false;
                    swiped = false;
                };
                window.addEventListener('pointerup', endPtr);
                window.addEventListener('pointercancel', endPtr);

                // Pause only while hovering CTA button so passive cursor resting anywhere on the hero still cycles smoothly
                carousel.querySelectorAll('[data-hero-cta]').forEach((el) => {
                    el.addEventListener('mouseenter', () => setPaused(true));
                    el.addEventListener('mouseleave', () => setPaused(false));
                });

                document.addEventListener('visibilitychange', () => {
                    if (document.hidden) {
                        if (autoTimer) clearTimeout(autoTimer);
                    } else {
                        resetCycle();
                    }
                });

                window.addEventListener('keydown', (e) => {
                    if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;
                    if (e.key === 'ArrowRight') next();
                    if (e.key === 'ArrowLeft') prev();
                });

                // Subtle desktop mouse parallax on hero background for depth
                const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                if (!prefersReducedMotion && window.matchMedia('(pointer: fine)').matches) {
                    const bgLayer = carousel.querySelector('.hero-bg')?.parentElement;
                    if (bgLayer) {
                        bgLayer.style.transition = 'transform 450ms cubic-bezier(0.16, 1, 0.3, 1)';
                        carousel.addEventListener('pointermove', (e) => {
                            if (isDown) return;
                            const rect = carousel.getBoundingClientRect();
                            const nx = ((e.clientX - rect.left) / rect.width - 0.5) * -14;
                            const ny = ((e.clientY - rect.top) / rect.height - 0.5) * -10;
                            bgLayer.style.transform = `translate3d(${nx.toFixed(1)}px, ${ny.toFixed(1)}px, 0) scale(1.03)`;
                        });
                        carousel.addEventListener('pointerleave', () => {
                            bgLayer.style.transform = 'translate3d(0px, 0px, 0) scale(1)';
                        });
                    }
                }

                resetCycle();
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', init);
            } else {
                init();
            }
        })();
    </script>

    <!-- EDITORIAL ROASTERY TICKER (Rich Roasted Espresso-Mahogany & Burnished Gold) -->
    <div
        class="relative border-y border-[#C59A58]/30 py-3.5 overflow-hidden select-none z-10 shadow-[0_8px_28px_rgba(20,13,8,0.22)]"
        style="background: linear-gradient(90deg, #160D08 0%, #2C1A10 30%, #3B2214 50%, #2C1A10 70%, #160D08 100%);"
    >
        <!-- Solid-matching edge fades so only text fades smoothly -->
        <div class="pointer-events-none absolute inset-y-0 left-0 w-16 sm:w-28 z-10" style="background: linear-gradient(to right, #160D08 15%, transparent 100%);"></div>
        <div class="pointer-events-none absolute inset-y-0 right-0 w-16 sm:w-28 z-10" style="background: linear-gradient(to left, #160D08 15%, transparent 100%);"></div>

        <div class="flex items-center gap-10 animate-marquee whitespace-nowrap text-[11px] font-semibold tracking-[0.22em] uppercase text-[#F5ECE0]">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($loopPass = 0; $loopPass < 2; $loopPass++): ?>
                <span class="inline-flex items-center gap-3 transition-colors duration-300 hover:text-[#F0CB8B]">
                    <span class="px-2 py-0.5 rounded-full bg-[#C59A58]/20 border border-[#C59A58]/40 font-mono text-[10px] font-bold tracking-wider text-[#E8C17D]">01</span>
                    <span>100% Biji Kopi Nusantara Pilihan</span>
                </span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#C59A58]/70 shrink-0"></span>
                <span class="inline-flex items-center gap-3 transition-colors duration-300 hover:text-[#F0CB8B]">
                    <span class="px-2 py-0.5 rounded-full bg-[#C59A58]/20 border border-[#C59A58]/40 font-mono text-[10px] font-bold tracking-wider text-[#E8C17D]">02</span>
                    <span>Ceremonial Grade Uji Matcha Kyoto</span>
                </span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#C59A58]/70 shrink-0"></span>
                <span class="inline-flex items-center gap-3 transition-colors duration-300 hover:text-[#F0CB8B]">
                    <span class="px-2 py-0.5 rounded-full bg-[#C59A58]/20 border border-[#C59A58]/40 font-mono text-[10px] font-bold tracking-wider text-[#E8C17D]">03</span>
                    <span>Nasi Kulit Crispy Rempah Sembada</span>
                </span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#C59A58]/70 shrink-0"></span>
                <span class="inline-flex items-center gap-3 transition-colors duration-300 hover:text-[#F0CB8B]">
                    <span class="px-2 py-0.5 rounded-full bg-[#C59A58]/20 border border-[#C59A58]/40 font-mono text-[10px] font-bold tracking-wider text-[#E8C17D]">04</span>
                    <span>Fresh Micro-Batch Roasting Weekly</span>
                </span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#C59A58]/70 shrink-0"></span>
                <span class="inline-flex items-center gap-3 transition-colors duration-300 hover:text-[#F0CB8B]">
                    <span class="px-2 py-0.5 rounded-full bg-[#C59A58]/20 border border-[#C59A58]/40 font-mono text-[10px] font-bold tracking-wider text-[#E8C17D]">05</span>
                    <span>Ruang Temu Semi-Outdoor &amp; Indoor Cozy</span>
                </span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#C59A58]/70 shrink-0"></span>
                <span class="inline-flex items-center gap-3 transition-colors duration-300 hover:text-[#F0CB8B]">
                    <span class="px-2 py-0.5 rounded-full bg-[#C59A58]/20 border border-[#C59A58]/40 font-mono text-[10px] font-bold tracking-wider text-[#E8C17D]">06</span>
                    <span>Barista Terkurasi &amp; Hospitality Ramah</span>
                </span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#C59A58]/70 shrink-0"></span>
                <span class="inline-flex items-center gap-3 transition-colors duration-300 hover:text-[#F0CB8B]">
                    <span class="px-2 py-0.5 rounded-full bg-[#C59A58]/20 border border-[#C59A58]/40 font-mono text-[10px] font-bold tracking-wider text-[#E8C17D]">07</span>
                    <span>Pesan Cepat Dine-In &amp; Delivery</span>
                </span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#C59A58]/70 shrink-0"></span>
            <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <!-- KENAPA KOPI SEMBADA? (Architectural Bento Grid - Bespoke & Anti-AI Slop) -->
    <section id="kenapa-sembada" class="py-12 sm:py-18 lg:py-24 bg-[#FAF7F2] relative">
        <div class="mx-auto max-w-[1320px] px-4 sm:px-6 lg:px-8">
            <div class="reveal-on-scroll max-w-2xl mb-8 sm:mb-12">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#EFE9DF] border border-[#DDD3C3] text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.18em] sm:tracking-[0.2em] text-[#8C5A3C] mb-2.5 sm:mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#8C5A3C]"></span>
                    Filosofi &amp; Keunggulan
                </div>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#1B140F] tracking-tight">
                    Kenapa Memilih Kopi Sembada?
                </h2>
                <p class="mt-2 sm:mt-2.5 text-xs sm:text-sm lg:text-[15px] text-[#6E6359] leading-relaxed">
                    Setiap seduhan dan sajian diracik dengan dedikasi tinggi, menghargai keringat petani Nusantara dan kenyamanan waktu Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 min-[480px]:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-5 lg:gap-6">
                <!-- Bento 1 -->
                <div class="reveal-on-scroll luxury-card-hover bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 lg:p-7 border border-[#EBE4D8] shadow-[0_8px_30px_rgba(26,17,11,0.03)] flex flex-col justify-between group" style="transition-delay: 0ms;">
                    <div>
                        <div class="flex items-center justify-between mb-6">
                            <span class="text-xs font-mono font-bold tracking-[0.25em] text-[#C59A58]">01</span>
                            <span class="text-[10px] uppercase font-bold tracking-wider px-3 py-1 rounded-full bg-[#FAF6F0] border border-[#EADBCC] text-[#8C5A3C]">
                                SINGLE ORIGIN
                            </span>
                        </div>
                        <div class="w-11 h-11 rounded-2xl bg-[#F6F1EA] text-[#8C5A3C] flex items-center justify-center mb-5 group-hover:bg-[#8C5A3C] group-hover:text-white group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                            </svg>
                        </div>
                        <h3 class="font-bold text-lg text-[#1B140F] mb-2.5">Kopi &amp; F&amp;B Berkualitas</h3>
                        <p class="text-xs sm:text-[13px] text-[#6E6359] leading-relaxed">
                            Biji kopi asli Nusantara disangrai berkala di roastery mandiri, dipadukan susu segar murni, matcha Uji Kyoto, serta menu dapur lezat.
                        </p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-[#F2EDE5] flex items-center justify-between">
                        <span class="text-xs font-semibold text-[#8C5A3C]">Biji Kopi Terpilih</span>
                        <span class="text-xs text-[#A89A8D] transition-transform duration-300 group-hover:translate-x-1 group-hover:text-[#8C5A3C]">&rarr;</span>
                    </div>
                </div>

                <!-- Bento 2 -->
                <div class="reveal-on-scroll luxury-card-hover bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 lg:p-7 border border-[#EBE4D8] shadow-[0_8px_30px_rgba(26,17,11,0.03)] flex flex-col justify-between group" style="transition-delay: 90ms;">
                    <div>
                        <div class="flex items-center justify-between mb-6">
                            <span class="text-xs font-mono font-bold tracking-[0.25em] text-[#C59A58]">02</span>
                            <span class="text-[10px] uppercase font-bold tracking-wider px-3 py-1 rounded-full bg-[#FAF6F0] border border-[#EADBCC] text-[#8C5A3C]">
                                AMBIENCE
                            </span>
                        </div>
                        <div class="w-11 h-11 rounded-2xl bg-[#F6F1EA] text-[#8C5A3C] flex items-center justify-center mb-5 group-hover:bg-[#8C5A3C] group-hover:text-white group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        </div>
                        <h3 class="font-bold text-lg text-[#1B140F] mb-2.5">Ruang Berkumpul Hangat</h3>
                        <p class="text-xs sm:text-[13px] text-[#6E6359] leading-relaxed">
                            Area semi-outdoor berangin sejuk dan indoor AC tenang dengan Wi-Fi kencang serta colokan di setiap meja untuk WFC produktif.
                        </p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-[#F2EDE5] flex items-center justify-between">
                        <span class="text-xs font-semibold text-[#8C5A3C]">Cozy Indoor &amp; Outdoor</span>
                        <span class="text-xs text-[#A89A8D] transition-transform duration-300 group-hover:translate-x-1 group-hover:text-[#8C5A3C]">&rarr;</span>
                    </div>
                </div>

                <!-- Bento 3 -->
                <div class="reveal-on-scroll luxury-card-hover bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 lg:p-7 border border-[#EBE4D8] shadow-[0_8px_30px_rgba(26,17,11,0.03)] flex flex-col justify-between group" style="transition-delay: 180ms;">
                    <div>
                        <div class="flex items-center justify-between mb-6">
                            <span class="text-xs font-mono font-bold tracking-[0.25em] text-[#C59A58]">03</span>
                            <span class="text-[10px] uppercase font-bold tracking-wider px-3 py-1 rounded-full bg-[#FAF6F0] border border-[#EADBCC] text-[#8C5A3C]">
                                COMMUNITY
                            </span>
                        </div>
                        <div class="w-11 h-11 rounded-2xl bg-[#F6F1EA] text-[#8C5A3C] flex items-center justify-center mb-5 group-hover:bg-[#8C5A3C] group-hover:text-white group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <h3 class="font-bold text-lg text-[#1B140F] mb-2.5">Jiwa Komunitas Dekat</h3>
                        <p class="text-xs sm:text-[13px] text-[#6E6359] leading-relaxed">
                            Berawal dari silaturahmi pecinta otomotif lokal, Sembada merangkul semua kalangan: komunitas kreatif, keluarga, dan para perantau.
                        </p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-[#F2EDE5] flex items-center justify-between">
                        <span class="text-xs font-semibold text-[#8C5A3C]">Ruang Temu Inklusif</span>
                        <span class="text-xs text-[#A89A8D] transition-transform duration-300 group-hover:translate-x-1 group-hover:text-[#8C5A3C]">&rarr;</span>
                    </div>
                </div>

                <!-- Bento 4 -->
                <div class="reveal-on-scroll luxury-card-hover bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 lg:p-7 border border-[#EBE4D8] shadow-[0_8px_30px_rgba(26,17,11,0.03)] flex flex-col justify-between group" style="transition-delay: 270ms;">
                    <div>
                        <div class="flex items-center justify-between mb-6">
                            <span class="text-xs font-mono font-bold tracking-[0.25em] text-[#C59A58]">04</span>
                            <span class="text-[10px] uppercase font-bold tracking-wider px-3 py-1 rounded-full bg-[#FAF6F0] border border-[#EADBCC] text-[#8C5A3C]">
                                GATHERING
                            </span>
                        </div>
                        <div class="w-11 h-11 rounded-2xl bg-[#F6F1EA] text-[#8C5A3C] flex items-center justify-center mb-5 group-hover:bg-[#8C5A3C] group-hover:text-white group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h3 class="font-bold text-lg text-[#1B140F] mb-2.5">Cocok untuk Acara</h3>
                        <p class="text-xs sm:text-[13px] text-[#6E6359] leading-relaxed">
                            Layanan reservasi meja VIP, paket bulk order seduhan pesta, hingga sewa venue untuk rapat kerja, workshop, atau perayaan hangat.
                        </p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-[#F2EDE5] flex items-center justify-between">
                        <span class="text-xs font-semibold text-[#8C5A3C]">Paket Acara Khusus</span>
                        <span class="text-xs text-[#A89A8D] transition-transform duration-300 group-hover:translate-x-1 group-hover:text-[#8C5A3C]">&rarr;</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ARTISANAL STORYTELLING & ATMOSPHERE SHOWCASE (Editorial Craftsmanship) -->
    <section class="py-12 sm:py-20 lg:py-28 bg-[#1B130E] text-[#FAF7F2] relative overflow-hidden">
        <!-- Ambient Warm Glow in Background -->
        <div class="absolute -top-40 -right-40 w-96 h-96 rounded-full bg-[#8C5A3C]/15 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 rounded-full bg-[#C59A58]/10 blur-3xl pointer-events-none"></div>

        <div class="mx-auto max-w-[1320px] px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                <!-- Left: Narrative & Craft Metrics -->
                <div class="reveal-on-scroll lg:col-span-6 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-bold uppercase tracking-[0.2em] text-[#C59A58]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#C59A58] animate-ping"></span>
                        Cerita Seduhan Sembada
                    </div>

                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-black text-white leading-tight tracking-tight">
                        Dari Lereng Gunung Hingga Meja Seduh Anda.
                    </h2>

                    <p class="text-sm sm:text-base text-[#D0C5B8] leading-relaxed font-light">
                        Di Sembada, secangkir kopi bukan sekadar pelepas dahaga. Ia adalah mata rantai penghormatan: dari tangan teliti para petani Nusantara yang memanen buah kopi matang sempurna, kurva roasting mikro berpresisi tinggi, hingga sentuhan ramah sang barista di balik bar.
                    </p>

                    <div class="grid grid-cols-3 gap-4 pt-4 border-t border-white/10">
                        <div class="p-4 rounded-2xl bg-white/[0.04] border border-white/10 hover:border-[#C59A58]/40 transition-colors duration-300">
                            <span class="block text-2xl sm:text-3xl font-extrabold text-[#C59A58]" data-count-target="5" data-count-suffix="">5</span>
                            <span class="block text-[11px] text-[#A6998C] font-medium mt-1">Varietas Biji Nusantara</span>
                        </div>
                        <div class="p-4 rounded-2xl bg-white/[0.04] border border-white/10 hover:border-[#C59A58]/40 transition-colors duration-300">
                            <span class="block text-2xl sm:text-3xl font-extrabold text-[#C59A58]" data-count-target="10" data-count-suffix="k+">10k+</span>
                            <span class="block text-[11px] text-[#A6998C] font-medium mt-1">Cangkir Terhidang</span>
                        </div>
                        <div class="p-4 rounded-2xl bg-white/[0.04] border border-white/10 hover:border-[#C59A58]/40 transition-colors duration-300">
                            <span class="block text-2xl sm:text-3xl font-extrabold text-[#C59A58]" data-count-target="2000" data-count-suffix="+">2000+</span>
                            <span class="block text-[11px] text-[#A6998C] font-medium mt-1">Dipercaya Pelanggan</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a
                            href="<?php echo e(route('pelanggan.cerita')); ?>"
                            class="group/story inline-flex items-center gap-2 rounded-full bg-[#C59A58] hover:bg-[#D5AA68] text-[#140D08] px-7 py-3 text-xs font-bold tracking-wide uppercase transition-all duration-300 shadow-[0_10px_25px_rgba(197,154,88,0.35)] transform hover:-translate-y-0.5 active:translate-y-0"
                        >
                            <span>Jelajahi Cerita Kopi</span>
                            <svg class="w-4 h-4 transition-transform duration-300 group-hover/story:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                        <a
                            href="<?php echo e(route('pelanggan.katalog')); ?>"
                            class="inline-flex items-center rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-white px-7 py-3 text-xs font-semibold tracking-wide transition"
                        >
                            Buka Katalog Menu
                        </a>
                    </div>
                </div>

                <!-- Right: High-End Framed Photo & Floating Badges -->
                <div class="reveal-on-scroll reveal-scale lg:col-span-6 relative" style="transition-delay: 140ms;">
                    <div class="relative rounded-3xl overflow-hidden border border-white/20 shadow-[0_24px_60px_rgba(0,0,0,0.6)] aspect-[4/3] group">
                        <img
                            src="<?php echo e(asset('assets/images/kedai-sembada.jpg')); ?>"
                            alt="Suasana Kedai Kopi Sembada"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-[#160E0A]/85 via-transparent to-transparent pointer-events-none"></div>

                        <!-- Floating Micro Badges -->
                        <div class="animate-float-slow absolute top-4 left-4 rounded-xl px-3.5 py-2 bg-[#1C130D]/85 backdrop-blur-md border border-white/15 text-white flex items-center gap-2.5 shadow-lg">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span class="text-xs font-semibold tracking-wide">Micro-Batch Roastery &amp; Slow Bar</span>
                        </div>

                        <div class="absolute bottom-4 left-4 right-4 rounded-2xl p-4 bg-[#1C130D]/90 backdrop-blur-md border border-white/15 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-[#8C5A3C] flex items-center justify-center text-white shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <span class="block text-xs font-bold text-white">Buka Setiap Hari</span>
                                    <span class="block text-[11px] text-[#C5B4A5]">13.00 - 23.00 WIB · Condet, Jakarta</span>
                                </div>
                            </div>
                            <a
                                href="<?php echo e(route('pelanggan.lokasi')); ?>"
                                class="text-xs font-bold text-[#C59A58] hover:text-white transition flex items-center gap-1 shrink-0"
                            >
                                Rute &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PROMO BULAN INI (Luxury VIP Member Pass - Gold-Stitched & Anti-AI Slop) -->
    <?php
        $userSudahKlaimPromoBeranda = false;
        try {
            if (auth()->check()) {
                $userSudahKlaimPromoBeranda = auth()->user()->voucherMember()->exists();
            }
        } catch (\Throwable) {
            $userSudahKlaimPromoBeranda = false;
        }
    ?>
    <section class="py-14 sm:py-20 bg-[#FAF7F2]">
        <div class="mx-auto max-w-[1320px] px-4 sm:px-6 lg:px-8">
            <div class="reveal-on-scroll reveal-scale shimmer-trigger relative rounded-2xl sm:rounded-3xl bg-gradient-to-br from-[#241710] via-[#332217] to-[#1C110B] text-white p-6 sm:p-10 lg:p-14 border border-[#C59A58]/35 shadow-[0_20px_50px_rgba(28,17,11,0.28)] overflow-hidden group">
                <!-- Interactive Shimmer Sweep on Hover -->
                <div class="shimmer-effect pointer-events-none absolute inset-y-0 left-0 w-1/3 bg-gradient-to-r from-transparent via-white/10 to-transparent -translate-x-full"></div>
                <!-- Decorative Corner Gold Flourish -->
                <div class="absolute -top-16 -right-16 w-52 h-52 rounded-full bg-[#C59A58]/20 blur-3xl pointer-events-none"></div>

                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-8 space-y-3.5">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#C59A58]/20 border border-[#C59A58]/40 text-[10px] font-extrabold uppercase tracking-[0.25em] text-[#E5BF7D]">
                            <span>★</span>
                            VIP MEMBER PRIVILEGE
                        </div>
                        <h3 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white tracking-tight leading-tight">
                            Diskon 20% untuk Seduhan Pertamamu
                        </h3>
                        <p class="text-xs sm:text-sm text-[#D7C9BD] max-w-xl font-normal leading-relaxed">
                            Daftarkan dirimu sebagai member Sembada dan nikmati potongan harga langsung untuk menu kopi signature, matcha ceremonial, dan pastry hangat.
                        </p>
                        <div class="flex items-center gap-3 pt-2">
                            <div class="animate-pulse-gold inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-white/[0.08] border border-[#C59A58]/35 text-xs font-mono font-bold tracking-widest text-white">
                                <span class="text-[#C59A58]">KODE:</span> NGOPIBARENG20
                            </div>
                            <span class="text-[11px] text-[#B0A093]">✦ Otomatis aktif saat checkout</span>
                        </div>
                    </div>

                    <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col items-start lg:items-end justify-center gap-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($userSudahKlaimPromoBeranda): ?>
                                <a
                                    href="<?php echo e(route('pelanggan.promo')); ?>"
                                    class="inline-flex items-center justify-center gap-2 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white px-8 py-3.5 text-xs font-extrabold tracking-wider uppercase transition shadow-[0_12px_28px_rgba(5,150,105,0.35)] transform hover:-translate-y-0.5 active:translate-y-0 w-full sm:w-auto"
                                >
                                    <svg class="w-4 h-4 text-emerald-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    <span>Sudah Diklaim</span>
                                </a>
                            <?php else: ?>
                                <a
                                    href="<?php echo e(route('pelanggan.promo')); ?>"
                                    class="inline-flex items-center justify-center rounded-full bg-[#FAF7F2] hover:bg-white text-[#1B140F] px-8 py-3.5 text-xs font-extrabold tracking-wider uppercase transition shadow-[0_12px_28px_rgba(0,0,0,0.35)] transform hover:-translate-y-0.5 active:translate-y-0 w-full sm:w-auto"
                                >
                                    Klaim Voucher Sekarang
                                </a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php else: ?>
                            <a
                                href="<?php echo e(route('masuk')); ?>"
                                class="inline-flex items-center justify-center gap-2 rounded-full bg-[#FAF7F2] hover:bg-white text-[#1B140F] px-8 py-3.5 text-xs font-extrabold tracking-wider uppercase transition shadow-[0_12px_28px_rgba(0,0,0,0.35)] transform hover:-translate-y-0.5 active:translate-y-0 w-full sm:w-auto"
                            >
                                <svg class="w-4 h-4 text-[#78533B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                <span>Masuk untuk Klaim Promo</span>
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <span class="text-[11px] text-[#A6998C] text-center lg:text-right w-full sm:w-auto">
                            Khusus Member Sembada &bull; Berlaku Dine-In &amp; Online
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- KATA MEREKA - TENTANG SEMBADA (Editorial Guest Reviews) -->
    <section class="py-12 sm:py-18 lg:py-24 bg-[#FAF7F2]">
        <div class="mx-auto max-w-[1320px] px-4 sm:px-6 lg:px-8">
            <div class="reveal-on-scroll text-center max-w-xl mx-auto mb-8 sm:mb-14">
                <span class="inline-block text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.22em] sm:tracking-[0.25em] text-[#8C5A3C] mb-2">
                    KATA MEREKA
                </span>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#1B140F] tracking-tight">
                    Suara Sahabat Sembada
                </h2>
                <p class="mt-2 text-xs sm:text-sm text-[#786E65]">
                    Pengalaman nyata dari mereka yang telah merasakan kehangatan cangkir dan suasana kedai kami.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6">
                <!-- Testimonial 1 -->
                <div class="reveal-on-scroll luxury-card-hover bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-7 lg:p-8 border border-[#EBE4D8] shadow-[0_8px_30px_rgba(26,17,11,0.025)] flex flex-col justify-between group" style="transition-delay: 0ms;">
                    <div>
                        <div class="flex items-center gap-1 text-[#D99B26] mb-4 transition-transform duration-300 group-hover:scale-105 origin-left" aria-label="Rating 5 dari 5 bintang">
                            <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                        </div>
                        <p class="text-xs sm:text-[13px] text-[#423932] leading-relaxed mb-6 font-normal italic">
                            &ldquo;Rasa Kopi Susu Sembada bener-bener khas, gula arennya pas gak bikin eneg. Tempat langganan mampir sore-sore sepulang kerja buat santai sejenak.&rdquo;
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-5 border-t border-[#F3ECE3]">
                        <div class="w-10 h-10 rounded-full bg-[#3B281D] text-[#EAD8C7] flex items-center justify-center font-bold text-xs uppercase shrink-0">
                            AJ
                        </div>
                        <div>
                            <h4 class="font-bold text-xs text-[#1B140F]">Ami Junior</h4>
                            <span class="text-[11px] text-[#8C7A6B]">Pecinta Kopi · Jakarta Selatan</span>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="reveal-on-scroll luxury-card-hover bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-7 lg:p-8 border border-[#EBE4D8] shadow-[0_8px_30px_rgba(26,17,11,0.025)] flex flex-col justify-between group" style="transition-delay: 110ms;">
                    <div>
                        <div class="flex items-center gap-1 text-[#D99B26] mb-4 transition-transform duration-300 group-hover:scale-105 origin-left" aria-label="Rating 5 dari 5 bintang">
                            <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                        </div>
                        <p class="text-xs sm:text-[13px] text-[#423932] leading-relaxed mb-6 font-normal italic">
                            &ldquo;Makanan dan minumannya murah dan enak. Nyobain racikan signature dan matchanya pas pertama kali masuk ke mulut flavor-nya pecah banget, bener-bener sedap!&rdquo;
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-5 border-t border-[#F3ECE3]">
                        <div class="w-10 h-10 rounded-full bg-[#8C5A3C] text-white flex items-center justify-center font-bold text-xs uppercase shrink-0">
                            HM
                        </div>
                        <div>
                            <h4 class="font-bold text-xs text-[#1B140F]">Hanif Hasyimawan M.</h4>
                            <span class="text-[11px] text-[#8C7A6B]">Coffee Enthusiast · Member VIP</span>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="reveal-on-scroll luxury-card-hover bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-7 lg:p-8 border border-[#EBE4D8] shadow-[0_8px_30px_rgba(26,17,11,0.025)] flex flex-col justify-between group" style="transition-delay: 220ms;">
                    <div>
                        <div class="flex items-center gap-1 text-[#D99B26] mb-4 transition-transform duration-300 group-hover:scale-105 origin-left" aria-label="Rating 5 dari 5 bintang">
                            <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                        </div>
                        <p class="text-xs sm:text-[13px] text-[#423932] leading-relaxed mb-6 font-normal italic">
                            &ldquo;Gak tau lagi, waktu nyoba coffee shop ini langsung klop banget sama beans-nya. Pelayanannya super ramah dan barista edukatif banget saat kita tanya profil kopi.&rdquo;
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-5 border-t border-[#F3ECE3]">
                        <div class="w-10 h-10 rounded-full bg-[#2B1F17] text-[#EAD8C7] flex items-center justify-center font-bold text-xs uppercase shrink-0">
                            RJ
                        </div>
                        <div>
                            <h4 class="font-bold text-xs text-[#1B140F]">Rina Jlynt16</h4>
                            <span class="text-[11px] text-[#8C7A6B]">Freelance Designer · WFC Regular</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Scroll-Triggered Reveal & Metric Count-Up Engine -->
    <script>
        (function () {
            function initScrollAnimations() {
                const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                const revealEls = document.querySelectorAll('.reveal-on-scroll');

                if (prefersReduced || !('IntersectionObserver' in window)) {
                    revealEls.forEach((el) => el.classList.add('is-visible'));
                    return;
                }

                const revealObserver = new IntersectionObserver((entries, obs) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    });
                }, { threshold: 0.14, rootMargin: '0px 0px -30px 0px' });

                revealEls.forEach((el) => revealObserver.observe(el));

                const counterEls = document.querySelectorAll('[data-count-target]');
                const counterObserver = new IntersectionObserver((entries, obs) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;
                        const el = entry.target;
                        const target = parseInt(el.dataset.countTarget || '0', 10);
                        const suffix = el.dataset.countSuffix || '';
                        const duration = 1200;
                        const start = performance.now();

                        function tick(now) {
                            const progress = Math.min((now - start) / duration, 1);
                            const eased = 1 - Math.pow(1 - progress, 3);
                            el.textContent = Math.round(eased * target) + suffix;
                            if (progress < 1) {
                                requestAnimationFrame(tick);
                            } else {
                                el.textContent = target + suffix;
                            }
                        }

                        requestAnimationFrame(tick);
                        obs.unobserve(el);
                    });
                }, { threshold: 0.4 });

                counterEls.forEach((el) => counterObserver.observe(el));
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initScrollAnimations);
            } else {
                initScrollAnimations();
            }
        })();
    </script>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldc4d54683c6887a944d55922532dde73)): ?>
<?php $attributes = $__attributesOriginaldc4d54683c6887a944d55922532dde73; ?>
<?php unset($__attributesOriginaldc4d54683c6887a944d55922532dde73); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldc4d54683c6887a944d55922532dde73)): ?>
<?php $component = $__componentOriginaldc4d54683c6887a944d55922532dde73; ?>
<?php unset($__componentOriginaldc4d54683c6887a944d55922532dde73); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/pelanggan/beranda.blade.php ENDPATH**/ ?>