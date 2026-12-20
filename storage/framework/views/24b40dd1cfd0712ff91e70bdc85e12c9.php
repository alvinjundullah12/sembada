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
    <div class="bg-[#FAF7F2] text-[#1F140E]">
        <!-- Unified Atmospheric Dark Editorial Hero + Integrated Metrics -->
        <section class="relative bg-[#16100C] text-[#FAF7F2] overflow-hidden pb-10 sm:pb-12">
            <img
                src="<?php echo e(asset('assets/images/cerita/roastery-drum.jpg')); ?>"
                onerror="this.onerror=null;this.src='<?php echo e(asset('assets/images/kedai-sembada.jpg')); ?>'"
                alt="Dapur Sangrai Sembada Coffee and Eatery"
                class="absolute inset-0 w-full h-full object-cover object-center opacity-35 scale-[1.02] pointer-events-none"
            >
            <div class="absolute inset-0 bg-gradient-to-b from-[#140D08]/85 via-[#18110C]/65 to-[#16100C] pointer-events-none"></div>

            <!-- Floating Navbar Spacer -->
            <div class="h-20 sm:h-24 shrink-0 pointer-events-none" aria-hidden="true"></div>

            <!-- Editorial Masthead Copy -->
            <div class="relative z-10 mx-auto max-w-[1320px] px-4 sm:px-6 lg:px-8 pt-7 sm:pt-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end">
                    <div class="lg:col-span-8 space-y-3">
                        <div class="sembada-hero-enter inline-flex items-center gap-2.5 text-[10px] font-bold uppercase tracking-[0.24em] text-[#D5B588]">
                            <span class="w-6 h-[1px] bg-[#C59A58]"></span>
                            <span>Profil Brand &amp; Dapur Sangrai</span>
                        </div>
                        <h1 class="sembada-hero-enter sembada-hero-delay-1 text-3xl sm:text-5xl lg:text-[50px] font-extrabold text-[#FAF7F2] tracking-tight leading-[1.08]">
                            Mengenal <span class="font-serif italic font-normal text-[#E5C9A1]">Sembada &amp; Roastery</span>
                        </h1>
                        <p class="sembada-hero-enter sembada-hero-delay-2 text-xs sm:text-sm text-[#D6CBC0] max-w-2xl leading-relaxed font-light">
                            Dari kebun mitra di dataran tinggi Nusantara ke mesin drum sangrai batch mikro hingga meja seduh Kramat Jati&mdash;merawat rasa tanpa mengabaikan kemanusiaan.
                        </p>
                    </div>

                    <div class="sembada-hero-enter sembada-hero-delay-2 lg:col-span-4 flex flex-wrap lg:justify-end items-center gap-5 text-xs text-[#CFC4BA] border-t lg:border-t-0 border-white/10 pt-4 lg:pt-0">
                        <div>
                            <span class="block text-[10px] uppercase tracking-[0.18em] text-[#A89686]">Berdiri Sejak</span>
                            <span class="font-bold text-sm text-white tabular-nums">Tahun 2022</span>
                        </div>
                        <span class="w-px h-7 bg-white/15" aria-hidden="true"></span>
                        <a
                            href="<?php echo e(route('pelanggan.cerita')); ?>"
                            class="sembada-cta-shine inline-flex items-center gap-2 rounded-full border border-[#C59A58]/40 bg-[#C59A58]/15 hover:bg-[#8C5A3C] hover:border-[#8C5A3C] text-white px-4 py-2 text-xs font-semibold transition"
                        >
                            <span>Cerita Sembada</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Integrated 3 Impact Metric Cards (Synced with Beranda + Count-Up Animation) -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5 mt-8 pt-7 border-t border-white/10">
                    <div class="rounded-2xl bg-white/[0.04] border border-white/10 p-5 space-y-1.5 hover:border-[#C59A58]/40 transition-colors duration-300">
                        <p class="font-sans text-3xl sm:text-4xl font-extrabold text-[#C59A58] tracking-tight tabular-nums" data-tentang-count="5" data-tentang-suffix="">5</p>
                        <h2 class="text-xs sm:text-sm font-bold text-[#F3ECE4]">Varietas Biji Nusantara</h2>
                        <p class="text-[11px] sm:text-xs text-[#C7BBAE] leading-relaxed font-light">
                            Dipilah dari mikrolot terpilih Aceh Gayo, Toraja Sapan, Bali Kintamani, Flores Bajawa, hingga lereng Kerinci.
                        </p>
                    </div>
                    <div class="rounded-2xl bg-white/[0.04] border border-white/10 p-5 space-y-1.5 hover:border-[#C59A58]/40 transition-colors duration-300">
                        <p class="font-sans text-3xl sm:text-4xl font-extrabold text-[#C59A58] tracking-tight tabular-nums" data-tentang-count="10" data-tentang-suffix="k+">10k+</p>
                        <h2 class="text-xs sm:text-sm font-bold text-[#F3ECE4]">Cangkir Terhidang</h2>
                        <p class="text-[11px] sm:text-xs text-[#C7BBAE] leading-relaxed font-light">
                            Menemani sesi kerja fokus, obrolan sore, dan kehangatan temu kawan di ruang seduh kami.
                        </p>
                    </div>
                    <div class="rounded-2xl bg-white/[0.04] border border-white/10 p-5 space-y-1.5 hover:border-[#C59A58]/40 transition-colors duration-300">
                        <p class="font-sans text-3xl sm:text-4xl font-extrabold text-[#C59A58] tracking-tight tabular-nums" data-tentang-count="2000" data-tentang-suffix="+">2000+</p>
                        <h2 class="text-xs sm:text-sm font-bold text-[#F3ECE4]">Dipercaya Pelanggan</h2>
                        <p class="text-[11px] sm:text-xs text-[#C7BBAE] leading-relaxed font-light">
                            Menjadi ruang singgah andalan penikmat kopi harian, komunitas kreatif, dan keluarga di Kramat Jati.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Editorial Content -->
        <div class="mx-auto max-w-[1320px] px-4 sm:px-6 lg:px-8 py-12 sm:py-14 space-y-16">
            <!-- Prinsip Kami -->
            <section class="sembada-reveal space-y-8">
                <div class="space-y-2 max-w-2xl">
                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#8C5A3C] block">Prinsip Kami</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#1F140E] tracking-tight">
                        Menjaga Kualitas Tanpa Mengabaikan Kemanusiaan.
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white rounded-[24px] border border-[#EAE1D5] p-7 space-y-4 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <span class="w-10 h-10 rounded-2xl bg-[#F5EFE6] border border-[#EAE1D5] flex items-center justify-center text-[#8C5A3C]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 21c4.5-6.5 9.5-10 14-12-1 6-4.5 11-11 12-1.2.2-2.2 0-3 0zm0 0C5 14 9.5 9.5 17 5"/>
                                </svg>
                            </span>
                            <span class="font-mono text-[11px] font-bold tracking-[0.18em] text-[#B4A79B]">01</span>
                        </div>
                        <h3 class="font-bold text-base text-[#1F140E]">Kopi Berkelanjutan</h3>
                        <p class="text-xs text-[#6B6158] leading-relaxed">
                            Kami mengutamakan pengolahan ramah alam, mulai dari konservasi air pada proses basah (<span class="italic">wet wash</span>) hingga pemanfaatan ampas kopi sebagai kompos organik di kebun mitra.
                        </p>
                    </div>

                    <div class="bg-white rounded-[24px] border border-[#EAE1D5] p-7 space-y-4 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <span class="w-10 h-10 rounded-2xl bg-[#F5EFE6] border border-[#EAE1D5] flex items-center justify-center text-[#8C5A3C]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3c2.5 3.5 5 6.2 5 9.5a5 5 0 11-10 0c0-3.3 2.5-6 5-9.5z"/>
                                </svg>
                            </span>
                            <span class="font-mono text-[11px] font-bold tracking-[0.18em] text-[#B4A79B]">02</span>
                        </div>
                        <h3 class="font-bold text-base text-[#1F140E]">Artisan Roasting</h3>
                        <p class="text-xs text-[#6B6158] leading-relaxed">
                            Profil pemanggangan disesuaikan secara presisi per varietas dan ketinggian panen. Mengedepankan catatan rasa manis alami, kejernihan asam buah, dan bodi yang seimbang.
                        </p>
                    </div>

                    <div class="bg-white rounded-[24px] border border-[#EAE1D5] p-7 space-y-4 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <span class="w-10 h-10 rounded-2xl bg-[#F5EFE6] border border-[#EAE1D5] flex items-center justify-center text-[#8C5A3C]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </span>
                            <span class="font-mono text-[11px] font-bold tracking-[0.18em] text-[#B4A79B]">03</span>
                        </div>
                        <h3 class="font-bold text-base text-[#1F140E]">Ruang Hangat Komunitas</h3>
                        <p class="text-xs text-[#6B6158] leading-relaxed">
                            Lebih dari sekadar kedai, Sembada dirancang sebagai ruang temu yang tenang di Batu Ampar. Tempat ide tumbuh, buku dibaca perlahan, dan obrolan saling bersambut tanpa tergesa.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Dapur Sangrai Sembada (3 Photo Cards with Local Assets) -->
            <section class="sembada-reveal space-y-8">
                <div class="space-y-2 max-w-3xl">
                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#8C5A3C] block">Dapur Sangrai Sembada</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#1F140E] tracking-tight">
                        Presisi di Balik Setiap Butir Emas Hitam.
                    </h2>
                    <p class="text-xs sm:text-sm text-[#6B6158] leading-relaxed">
                        Dari pengujian kadar air biji hijau hingga &lsquo;First Crack&rsquo; di mesin drum roaster besi cor, kami merayakan sains dan intuisi di setiap putaran.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                        [
                            'langkah' => 'Langkah 01',
                            'foto' => asset('assets/images/cerita/petani-panen.jpg'),
                            'fallback' => asset('assets/images/menu/biji-kopi-gayo.jpg'),
                            'judul' => 'Sortir Manual & Pengujian Kadar Air',
                            'deskripsi' => 'Hanya biji petik merah dengan densitas seragam dan kelembapan ideal 10–12% yang lolos ke tahap pemanggangan.',
                        ],
                        [
                            'langkah' => 'Langkah 02',
                            'foto' => asset('assets/images/cerita/roastery-drum.jpg'),
                            'fallback' => asset('assets/images/menu/biji-kopi-toraja.jpg'),
                            'judul' => 'Pemanggangan Kurva Suhu Lambat',
                            'deskripsi' => 'Mengontrol aliran udara dan kurva suhu secara detail demi mengoptimalkan karamelisasi gula alami tanpa aroma hangus.',
                        ],
                        [
                            'langkah' => 'Langkah 03',
                            'foto' => asset('assets/images/cerita/slowbar-seduh.jpg'),
                            'fallback' => asset('assets/images/menu/v60-pour-over.jpg'),
                            'judul' => 'Cupping & Evaluasi Sensoris',
                            'deskripsi' => 'Setiap lot sangrai dicicipi 24 jam kemudian oleh tim roaster bersertifikat untuk menjamin konsistensi profil rasa dan kejernihan karakter.',
                        ],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="bg-white rounded-[24px] border border-[#EAE1D5] overflow-hidden shadow-sm hover:shadow-[0_14px_34px_rgba(31,20,14,0.08)] transition-all duration-300 group flex flex-col">
                            <div class="aspect-[16/10] bg-[#221812] relative overflow-hidden">
                                <img
                                    src="<?php echo e($step['foto']); ?>"
                                    onerror="this.onerror=null;this.src='<?php echo e($step['fallback']); ?>'"
                                    alt="<?php echo e($step['judul']); ?>"
                                    loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                >
                                <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full bg-[#1F1510]/85 backdrop-blur-sm text-white text-[10px] font-bold tracking-wide border border-white/10">
                                    <?php echo e($step['langkah']); ?>

                                </span>
                            </div>
                            <div class="p-6 space-y-2 flex-1">
                                <h3 class="font-bold text-base text-[#1F140E]"><?php echo e($step['judul']); ?></h3>
                                <p class="text-xs text-[#6B6158] leading-relaxed"><?php echo e($step['deskripsi']); ?></p>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </section>

            <!-- Sosok di Balik Meja Bar (3 Portrait Team Cards) -->
            <section class="sembada-reveal space-y-8">
                <div class="text-center max-w-2xl mx-auto space-y-2">
                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#8C5A3C] block">Sosok di Balik Meja Bar</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#1F140E] tracking-tight">
                        Para Peracik &amp; Penjaga Dedikasi
                    </h2>
                    <p class="text-xs sm:text-sm text-[#6B6158] leading-relaxed">
                        Orang-orang yang menuangkan ketulusan di setiap tetes espresso, seduh manual, dan sajian dapur yang Anda nikmati hari ini.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                        [
                            'role' => 'Head Roaster',
                            'foto' => asset('assets/images/tim/danang-roaster.jpg'),
                            'fallback' => asset('assets/images/cerita/roastery-drum.jpg'),
                            'nama' => 'Danang Prasetyo',
                            'kredensial' => 'Q-Grader Bersertifikat & Roaster',
                            'bio' => '9 tahun menyelami dunia biji sangrai Nusantara. Danang rutin berkeliling ke kebun dataran tinggi Gayo dan Enrekang untuk kurasi bibit unggul.',
                            'favorit' => 'Favorit: V60 Pour Over Gayo & Toraja',
                            'cari' => 'Gayo',
                        ],
                        [
                            'role' => 'Lead Barista',
                            'foto' => asset('assets/images/tim/rania-barista.jpg'),
                            'fallback' => asset('assets/images/cerita/slowbar-seduh.jpg'),
                            'nama' => 'Rania Saraswati',
                            'kredensial' => 'Juara 2 National Brewers Cup 2023',
                            'bio' => 'Rania adalah kurator menu seduh manual di Sembada. Baginya, setiap cangkir seduhan adalah dialog personal antara penyeduh dan penikmatnya.',
                            'favorit' => 'Favorit: Toraja Sapan V60',
                            'cari' => 'V60',
                        ],
                        [
                            'role' => 'Head of Eatery',
                            'foto' => asset('assets/images/tim/bagus-pastry.jpg'),
                            'fallback' => asset('assets/images/menu/almond-croissant.jpg'),
                            'nama' => 'Bagus Wicaksono',
                            'kredensial' => 'Pastry & Culinary Lead',
                            'bio' => 'Menyempurnakan kenikmatan kopi dengan racikan pastry artisan lapis tipis dan santapan hangat berbasis bahan rempah lokal yang seimbang.',
                            'favorit' => 'Favorit: Almond Croissant & Pain au Chocolat',
                            'cari' => 'Croissant',
                        ],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tim): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="bg-white rounded-[26px] border border-[#EAE1D5] overflow-hidden shadow-sm hover:shadow-[0_14px_34px_rgba(31,20,14,0.08)] transition-all duration-300 group flex flex-col">
                            <div class="aspect-[4/4.2] bg-[#221812] relative overflow-hidden">
                                <img
                                    src="<?php echo e($tim['foto']); ?>"
                                    onerror="this.onerror=null;this.src='<?php echo e($tim['fallback']); ?>'"
                                    alt="<?php echo e($tim['nama']); ?> - <?php echo e($tim['role']); ?>"
                                    loading="lazy"
                                    class="w-full h-full object-cover object-top group-hover:scale-[1.03] transition duration-500"
                                >
                                <span class="absolute bottom-3.5 left-3.5 px-3 py-1 rounded-full bg-[#1F1510]/85 backdrop-blur-sm text-white text-[10px] font-bold tracking-wide border border-white/10">
                                    <?php echo e($tim['role']); ?>

                                </span>
                            </div>

                            <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                                <div class="space-y-2">
                                    <div>
                                        <h3 class="font-bold text-base text-[#1F140E]"><?php echo e($tim['nama']); ?></h3>
                                        <p class="text-[11px] font-semibold text-[#8C5A3C]"><?php echo e($tim['kredensial']); ?></p>
                                    </div>
                                    <p class="text-xs text-[#5E544C] leading-relaxed"><?php echo e($tim['bio']); ?></p>
                                </div>

                                <div class="pt-3.5 border-t border-[#F2ECE3] flex items-center justify-between gap-2 text-[11px] text-[#786E65]">
                                    <span class="font-medium truncate"><?php echo e($tim['favorit']); ?></span>
                                    <a
                                        href="<?php echo e(route('pelanggan.katalog', ['cari' => $tim['cari']])); ?>"
                                        title="Cari racikan favorit di Katalog"
                                        class="text-[#8C5A3C] hover:text-[#1F140E] font-bold shrink-0 transition"
                                    >
                                        Katalog &rarr;
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </section>

            <!-- Bottom Dark Espresso Invitation Banner (Hours synced with Kramat Jati Store) -->
            <div class="bg-[#231914] text-white rounded-[30px] p-8 sm:p-12 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8 shadow-[0_16px_40px_rgba(20,13,8,0.18)]">
                <div class="space-y-3 max-w-2xl">
                    <span class="block text-[10px] font-bold uppercase tracking-[0.2em] text-[#D5B588]">
                        BUKA SETIAP HARI: 13.00 &ndash; 23.00 WIB &bull; KRAMAT JATI
                    </span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold leading-tight text-white">
                        Mari Bertandang dan Berbincang<br class="hidden sm:inline"> di Meja Seduh Kami.
                    </h2>
                    <p class="text-xs sm:text-sm text-[#CFC4BA] font-light leading-relaxed max-w-xl">
                        Entah untuk menikmati seduhan filter sore hari, bersantap menu hangat dapur eatery, atau berdiskusi seputar profil sangrai dengan barista kami.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a
                        href="<?php echo e(route('pelanggan.lokasi')); ?>"
                        class="rounded-full bg-[#9D6644] hover:bg-[#B27753] text-white px-6 py-3 text-xs font-bold transition shadow-md"
                    >
                        Kunjungi Lokasi
                    </a>
                    <a
                        href="<?php echo e(route('pelanggan.katalog')); ?>"
                        class="rounded-full bg-white/10 hover:bg-white/20 border border-white/15 text-white px-6 py-3 text-xs font-bold transition"
                    >
                        Lihat Katalog Biji
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Optimized Metric Count-Up Engine (Synced with Beranda) -->
    <script>
        (function () {
            function initTentangCounters() {
                const els = document.querySelectorAll('[data-tentang-count]');
                if (!els.length) return;
                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
                    return;
                }

                const observer = new IntersectionObserver((entries, obs) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;
                        const el = entry.target;
                        const target = parseInt(el.dataset.tentangCount || '0', 10);
                        const suffix = el.dataset.tentangSuffix || '';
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
                }, { threshold: 0.35 });

                els.forEach((el) => observer.observe(el));
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initTentangCounters);
            } else {
                initTentangCounters();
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
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/pelanggan/konten/tentang.blade.php ENDPATH**/ ?>