<?php
    $jamSekarangWib = (int) now('Asia/Jakarta')->format('H');
    $sedangBuka = $jamSekarangWib >= 13 && $jamSekarangWib < 23;
    $totalKursi = (int) ($daftarMeja->sum('kapasitas') ?: 30);
    $jumlahMeja = $daftarMeja->count();
    $googleMapsUrl = 'https://maps.app.goo.gl/DujFYZj2WNrt4fbe7';
    $googleMapsEmbedUrl = 'https://maps.google.com/maps?q=' . urlencode('Jl. Batu Ampar 3, RT.7/RW.3, Batu Ampar, Kec. Kramat jati, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13520') . '&t=&z=16&ie=UTF8&iwloc=&output=embed';
    $wazeUrl = 'https://waze.com/ul?ll=-6.278550,106.862420&navigate=yes';
?>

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
    <div
        x-data="{
            zoom: 1,
            zoomIn() {
                this.zoom = Math.min(1.45, Number((this.zoom + 0.15).toFixed(2)));
            },
            zoomOut() {
                this.zoom = Math.max(0.85, Number((this.zoom - 0.15).toFixed(2)));
            },
            resetZoom() {
                this.zoom = 1;
            },
            async bagikanLokasi() {
                const url = window.location.href;
                const teks = 'SEMBADA Coffee & Eatery - Jl. Batu Ampar 3, RT.7/RW.3, Batu Ampar, Kec. Kramat jati, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13520';
                if (navigator.share) {
                    try {
                        await navigator.share({ title: 'Sembada Coffee & Eatery', text: teks, url: url });
                        return;
                    } catch (e) {}
                }
                const isiSalinan = teks + ' (' + url + ')';
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    try {
                        await navigator.clipboard.writeText(isiSalinan);
                    } catch (e) {}
                } else {
                    const el = document.createElement('textarea');
                    el.value = isiSalinan;
                    el.setAttribute('readonly', '');
                    el.style.position = 'absolute';
                    el.style.left = '-9999px';
                    document.body.appendChild(el);
                    el.select();
                    try { document.execCommand('copy'); } catch (e) {}
                    document.body.removeChild(el);
                }
                $dispatch('toast', { pesan: 'Alamat & tautan kedai berhasil disalin ke papan klip.', tipe: 'info' });
            }
        }"
        class="mx-auto max-w-[1320px] px-4 sm:px-6 lg:px-8 pt-10 pb-16 space-y-12 sm:space-y-14"
    >
        <!-- Editorial Left-Aligned Header (Matches PDF Reference) -->
        <header class="text-left space-y-4 max-w-2xl">
            <span class="sembada-hero-enter inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#221812] text-[#FBF9F4] text-[10px] font-bold uppercase tracking-[0.2em]">
                <span class="w-1.5 h-1.5 rounded-full bg-[#C59A58] animate-pulse"></span>
                Kedai Kopi &amp; Ruang Temu
            </span>
            <h1 class="sembada-hero-enter sembada-hero-delay-1 text-4xl sm:text-5xl lg:text-[54px] font-extrabold text-[#1F140E] tracking-tight leading-[1.08]">
                Kunjungi <span class="font-serif italic font-medium text-[#2A1E17]">Kedai</span> Kami
            </h1>
            <p class="sembada-hero-enter sembada-hero-delay-2 text-xs sm:text-sm text-[#6E6257] leading-relaxed max-w-xl">
                Menghadirkan kehangatan seduhan kopi artisanal nusantara di tengah ketenangan suasana tropis Jakarta Timur. Temukan ruang nyaman untuk rehat, berkarya, atau sekadar berbincang santai.
            </p>
        </header>

        <!-- Main Bento Store Showcase -->
        <section class="sembada-reveal grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <!-- Left Primary Store Card -->
            <div class="lg:col-span-7 bg-white rounded-[28px] border border-[#EDE6DC] p-6 sm:p-8 shadow-[0_6px_28px_rgba(29,21,16,0.04)] flex flex-col justify-between space-y-5">
                <div class="space-y-4">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#8C5A3C] block">Cabang Utama</span>
                            <h2 class="text-2xl sm:text-[26px] font-extrabold text-[#1F140E] tracking-tight mt-0.5">
                                SEMBADA Kramat Jati
                            </h2>
                        </div>
                        <span
                            title="Jam operasional setiap hari pukul 13.00 - 23.00 WIB"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#F7F3EC] border border-[#E5DDD2] text-[#2B1D15] text-[10.5px] font-bold"
                        >
                            <span class="w-1.5 h-1.5 rounded-full <?php echo e($sedangBuka ? 'bg-[#3D6B4F]' : 'bg-[#B7791F]'); ?>"></span>
                            <?php echo e($sedangBuka ? 'Buka Sekarang' : 'Buka 13.00 WIB'); ?>

                        </span>
                    </div>

                    <p class="flex items-start gap-2 text-xs text-[#6E6257] leading-relaxed">
                        <svg class="w-4 h-4 text-[#8C5A3C] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Jl. Batu Ampar 3, RT.7/RW.3, Batu Ampar, Kec. Kramat Jati, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13520</span>
                    </p>

                    <!-- Architectural Storefront Photo -->
                    <div class="aspect-[16/9] rounded-2xl overflow-hidden bg-[#221812] shadow-inner relative group">
                        <img
                            src="<?php echo e(asset('assets/images/kedai-sembada.jpg')); ?>"
                            onerror="this.onerror=null;this.src='<?php echo e(asset('assets/images/kopi-arenian.jpg')); ?>'"
                            alt="Fasad Eksterior dan Ruang Semi-Outdoor Kedai Sembada Kramat Jati"
                            class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-700"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/15 to-transparent"></div>
                        <div class="absolute bottom-3.5 left-3.5 right-3.5 flex flex-wrap items-center justify-between text-white font-semibold gap-2">
                            <span class="px-3 py-1 rounded-full bg-black/50 backdrop-blur-sm text-[10.5px] border border-white/15">
                                Fasad Eksterior &amp; Ruang Semi-Outdoor
                            </span>
                            <span class="px-3 py-1 rounded-full bg-black/50 backdrop-blur-sm text-[10.5px] border border-white/15">
                                <?php echo e($jumlahMeja > 0 ? "Kapasitas {$totalKursi} Kursi · {$jumlahMeja} Meja" : 'Kapasitas 30 Kursi'); ?>

                            </span>
                        </div>
                    </div>

                    <!-- 3-Action Bar -->
                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a
                            href="<?php echo e($googleMapsUrl); ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex-1 min-w-[175px] inline-flex items-center justify-center gap-2 rounded-xl bg-[#221812] hover:bg-[#3A281E] text-white py-3 px-4 text-xs font-bold transition shadow-sm"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                            </svg>
                            <span>Buka di Google Maps</span>
                        </a>
                        <a
                            href="#panduan-rute"
                            class="flex-1 min-w-[150px] inline-flex items-center justify-center gap-2 rounded-xl border border-[#E5DDD2] bg-white hover:bg-[#FAF7F2] text-[#1F140E] py-3 px-4 text-xs font-bold transition"
                        >
                            <svg class="w-4 h-4 text-[#8C5A3C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                            <span>Petunjuk Arah</span>
                        </a>
                        <button
                            type="button"
                            @click="bagikanLokasi()"
                            aria-label="Bagikan Lokasi Kedai"
                            title="Salin & bagikan tautan lokasi"
                            class="w-11 h-11 rounded-xl border border-[#E5DDD2] bg-white hover:bg-[#FAF7F2] text-[#1F140E] flex items-center justify-center transition shrink-0 cursor-pointer"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="pt-4 border-t border-[#F2ECE3] flex flex-wrap items-center justify-between gap-2 text-[11px] text-[#786E65]">
                    <span>Tersedia Parkir Valet &amp; Jalur Sepeda</span>
                    <span class="font-semibold text-[#1F140E]">Akses Dekat PGC Cililitan &amp; St. Ps. Minggu</span>
                </div>
            </div>

            <!-- Right Stacked Column -->
            <div class="lg:col-span-5 flex flex-col justify-between gap-6">
                <!-- Operational Hours Card -->
                <div class="bg-white rounded-[28px] border border-[#EDE6DC] p-6 sm:p-7 shadow-[0_4px_20px_rgba(29,21,16,0.03)] space-y-5">
                    <div class="flex items-center gap-3.5">
                        <span class="w-10 h-10 rounded-full bg-[#F5EFE6] border border-[#EAE1D5] flex items-center justify-center text-[#8C5A3C] shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                        <div>
                            <h3 class="text-[15px] font-bold text-[#1F140E] leading-tight">Jam Operasional</h3>
                            <p class="text-xs text-[#786E65] mt-0.5">Seduhan segar setiap hari untuk Anda</p>
                        </div>
                    </div>

                    <div class="rounded-xl bg-[#FAF7F2] border border-[#EFEAE2] px-4 py-3.5 flex items-center justify-between text-xs">
                        <span class="font-semibold text-[#4A423B] inline-flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#8C5A3C]"></span>
                            Setiap Hari
                        </span>
                        <span class="font-extrabold text-[#1F140E] tabular-nums">13.00 &ndash; 23.00 WIB</span>
                    </div>

                    <div class="rounded-2xl bg-[#FAF7F2] border border-[#EDE5D9] p-4 flex items-start gap-3 text-[11px] text-[#5E544C] leading-relaxed">
                        <svg class="w-4 h-4 text-[#8C5A3C] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3v7a2 2 0 01-2 2H4v9M10 3v7a2 2 0 01-2 2M17 3v18m0-18c1.5 0 2.5 1.8 2.5 5s-1 5-2.5 5"/>
                        </svg>
                        <span>
                            Dapur makanan berat (Eatery Menu) buka mulai pukul <strong class="font-bold text-[#1F140E]">13.00</strong> hingga 30 menit sebelum tutup.
                        </span>
                    </div>
                </div>

                <!-- Dark Vibe Card -->
                <div class="bg-[#231914] text-[#FAF7F2] rounded-[28px] p-6 sm:p-7 shadow-[0_14px_34px_rgba(20,13,8,0.16)] flex flex-col justify-between space-y-5 flex-1">
                    <div class="space-y-3">
                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#D5B588] block">Nuansa Kedai</span>
                        <h3 class="text-xl sm:text-[22px] font-bold text-white tracking-tight leading-snug">
                            Ruang Teduh Bernafas Tropis
                        </h3>
                        <p class="text-xs text-[#D6CBC0] leading-relaxed font-light">
                            Didesain khusus untuk Anda yang mencari perpaduan antara aroma biji kopi yang di-roast harian, gemericik air taman kering, serta playlist akustik lembut yang menenangkan.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2.5 pt-1">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/10 border border-white/10 text-[11px] font-semibold text-[#FAF7F2]">
                            <svg class="w-3.5 h-3.5 text-[#D5B588]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19V6l12-3v13M9 19a2 2 0 11-4 0 2 2 0 014 0zm12-3a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            Musik Santai
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/10 border border-white/10 text-[11px] font-semibold text-[#FAF7F2]">
                            <svg class="w-3.5 h-3.5 text-[#D5B588]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 21c4.5-6.5 9.5-10 14-12-1 6-4.5 11-11 12-1.2.2-2.2 0-3 0zm0 0C5 14 9.5 9.5 17 5"/>
                            </svg>
                            Taman Semi-Terbuka
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Horizontal 5-Column Facilities Band -->
        <section class="sembada-reveal rounded-[30px] bg-[#F4EFE7] border border-[#EAE1D5] px-6 py-9 sm:p-10 space-y-8">
            <div class="text-center max-w-xl mx-auto space-y-2">
                <span class="text-[10px] font-bold uppercase tracking-[0.22em] text-[#8C5A3C] block">Kenyamanan Patrons</span>
                <h2 class="text-2xl sm:text-[30px] font-extrabold text-[#1F140E] tracking-tight">
                    Fasilitas Lengkap Kedai
                </h2>
                <p class="text-xs text-[#6E6257] leading-relaxed">
                    Kami memikirkan setiap sudut agar Anda betah, baik untuk bekerja jarak jauh, pertemuan intim, hingga ibadah yang khusyuk.
                </p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                <!-- 1: Wi-Fi Cepat -->
                <div class="bg-white rounded-2xl border border-[#EDE5D9] p-5 text-center flex flex-col items-center space-y-3 shadow-sm hover:shadow-md transition">
                    <span class="w-11 h-11 rounded-2xl bg-[#FAF7F2] border border-[#EDE5D9] flex items-center justify-center text-[#5C4535]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.14 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-xs font-bold text-[#1F140E]">Wi-Fi Cepat</h3>
                        <p class="text-[11px] text-[#786E65] mt-0.5">Dedicated 150 Mbps</p>
                    </div>
                </div>

                <!-- 2: Colokan Meja -->
                <div class="bg-white rounded-2xl border border-[#EDE5D9] p-5 text-center flex flex-col items-center space-y-3 shadow-sm hover:shadow-md transition">
                    <span class="w-11 h-11 rounded-2xl bg-[#FAF7F2] border border-[#EDE5D9] flex items-center justify-center text-[#5C4535]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 22v-5m-3-9V4m6 4V4m-7 4h8v4a4 4 0 01-8 0V8z"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-xs font-bold text-[#1F140E]">Colokan Meja</h3>
                        <p class="text-[11px] text-[#786E65] mt-0.5">Hampir di setiap kursi</p>
                    </div>
                </div>

                <!-- 3: Musholla Nyaman -->
                <div class="bg-white rounded-2xl border border-[#EDE5D9] p-5 text-center flex flex-col items-center space-y-3 shadow-sm hover:shadow-md transition">
                    <span class="w-11 h-11 rounded-2xl bg-[#FAF7F2] border border-[#EDE5D9] flex items-center justify-center text-[#5C4535]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-xs font-bold text-[#1F140E]">Musholla Nyaman</h3>
                        <p class="text-[11px] text-[#786E65] mt-0.5">AC &amp; alat sholat bersih</p>
                    </div>
                </div>

                <!-- 4: Outdoor Smoking -->
                <div class="bg-white rounded-2xl border border-[#EDE5D9] p-5 text-center flex flex-col items-center space-y-3 shadow-sm hover:shadow-md transition">
                    <span class="w-11 h-11 rounded-2xl bg-[#FAF7F2] border border-[#EDE5D9] flex items-center justify-center text-[#5C4535]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-xs font-bold text-[#1F140E]">Outdoor Smoking</h3>
                        <p class="text-[11px] text-[#786E65] mt-0.5">Asri beratap kanopi</p>
                    </div>
                </div>

                <!-- 5: Parkir Luas -->
                <div class="col-span-2 sm:col-span-1 bg-white rounded-2xl border border-[#EDE5D9] p-5 text-center flex flex-col items-center space-y-3 shadow-sm hover:shadow-md transition">
                    <span class="w-11 h-11 rounded-2xl bg-[#FAF7F2] border border-[#EDE5D9] flex items-center justify-center text-[#5C4535]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <rect x="4" y="4" width="16" height="16" rx="3" stroke-width="1.8"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 16V8h3a2.5 2.5 0 010 5h-3"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-xs font-bold text-[#1F140E]">Parkir Luas</h3>
                        <p class="text-[11px] text-[#786E65] mt-0.5">Mobil, motor &amp; sepeda</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Interactive Map & 3-Step Route Guide -->
        <section id="panduan-rute" class="sembada-reveal grid grid-cols-1 lg:grid-cols-12 gap-7 items-stretch">
            <!-- Left Real Interactive Map Container (Google Maps & Satelit) -->
            <div
                x-data="{
                    modePeta: 'google_jalan', // 'google_jalan', 'google_satelit', 'google_embed'
                    petaLeaflet: null,
                    markerKedai: null,
                    activeTileLayer: null,
                    latKedai: -6.278550,
                    lngKedai: 106.862420,
                    initPeta() {
                        this.$nextTick(() => {
                            if (window.L && !this.petaLeaflet && this.$refs.mapContainer) {
                                this.petaLeaflet = L.map(this.$refs.mapContainer, {
                                    center: [this.latKedai, this.lngKedai],
                                    zoom: 16,
                                    zoomControl: false,
                                    scrollWheelZoom: true
                                });

                                // Default: Google Maps Jalan (Roadmap)
                                this.pasangTileLayer('google_jalan');

                                // Custom Sembada Coffee Pin Icon
                                const iconKopi = L.divIcon({
                                    className: 'custom-sembada-pin',
                                    html: `<div class='relative flex items-center justify-center cursor-pointer'>
                                        <div class='absolute w-12 h-12 rounded-full bg-[#8C5A3C]/25 animate-ping'></div>
                                        <div class='relative w-11 h-11 rounded-full bg-[#1F1510] border-2 border-[#EAE2D7] text-white flex items-center justify-center shadow-2xl'>
                                            <span class='text-base'>☕</span>
                                        </div>
                                    </div>`,
                                    iconSize: [44, 44],
                                    iconAnchor: [22, 22],
                                    popupAnchor: [0, -22]
                                });

                                this.markerKedai = L.marker([this.latKedai, this.lngKedai], { icon: iconKopi }).addTo(this.petaLeaflet);
                                
                                const isiPopup = `
                                    <div class='p-2 text-left font-sans min-w-[210px]'>
                                        <div class='flex items-center gap-1.5 mb-1'>
                                            <span class='w-2 h-2 rounded-full bg-emerald-500'></span>
                                            <span class='font-bold text-xs text-[#1F140E]'>SEMBADA Coffee &amp; Eatery</span>
                                        </div>
                                        <div class='text-[11px] text-[#6E6257] leading-snug'>Jl. Batu Ampar 3, RT.7/RW.3, Batu Ampar, Kec. Kramat jati, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13520</div>
                                        <div class='mt-2.5 pt-2 border-t border-stone-200 flex items-center justify-between gap-2 text-[10.5px]'>
                                            <span class='text-emerald-700 font-bold'>● Buka 13.00 - 23.00</span>
                                            <a href='<?php echo e($googleMapsUrl); ?>' target='_blank' class='text-[#8C5A3C] font-bold hover:underline'>Navigasi Google &rarr;</a>
                                        </div>
                                    </div>
                                `;
                                this.markerKedai.bindPopup(isiPopup).openPopup();

                                setTimeout(() => {
                                    if (this.petaLeaflet) this.petaLeaflet.invalidateSize();
                                }, 300);
                            }
                        });
                    },
                    pasangTileLayer(mode) {
                        if (!this.petaLeaflet) return;
                        if (this.activeTileLayer) {
                            this.petaLeaflet.removeLayer(this.activeTileLayer);
                        }

                        if (mode === 'google_satelit') {
                            // Google Maps Satelit Hybrid (Citra Satelit + Label Jalan)
                            this.activeTileLayer = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
                                attribution: '&copy; Google Maps Satellite',
                                maxZoom: 20,
                                subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
                            }).addTo(this.petaLeaflet);
                        } else {
                            // Google Maps Jalan Standar (Roadmap Resmi)
                            this.activeTileLayer = L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
                                attribution: '&copy; Google Maps',
                                maxZoom: 20,
                                subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
                            }).addTo(this.petaLeaflet);
                        }
                    },
                    fokusKedai() {
                        if (this.petaLeaflet) {
                            this.petaLeaflet.flyTo([this.latKedai, this.lngKedai], 16, { duration: 1 });
                            if (this.markerKedai) this.markerKedai.openPopup();
                        }
                    },
                    zoomIn() {
                        if (this.petaLeaflet) this.petaLeaflet.zoomIn();
                    },
                    zoomOut() {
                        if (this.petaLeaflet) this.petaLeaflet.zoomOut();
                    },
                    gantiMode(mode) {
                        this.modePeta = mode;
                        if (mode === 'google_jalan' || mode === 'google_satelit') {
                            this.pasangTileLayer(mode);
                            this.$nextTick(() => {
                                if (this.petaLeaflet) {
                                    this.petaLeaflet.invalidateSize();
                                } else {
                                    this.initPeta();
                                }
                            });
                        }
                    }
                }"
                x-init="initPeta()"
                class="lg:col-span-6 relative z-0 isolate rounded-[28px] overflow-hidden bg-[#EAE5DC] border border-[#DDD4C7] min-h-[440px] h-full shadow-[0_8px_30px_rgba(31,20,14,0.06)] flex flex-col justify-between"
            >
                <!-- Top Map Header Bar & Google Mode Switcher -->
                <div class="absolute top-4 left-4 right-4 z-[400] flex items-center justify-between gap-2 pointer-events-none">
                    <div class="pointer-events-auto flex items-center gap-1 p-1 rounded-full bg-white/95 backdrop-blur-md border border-[#EDE5D9] shadow-md text-xs font-bold">
                        <button
                            type="button"
                            @click="gantiMode('google_jalan')"
                            :class="modePeta === 'google_jalan' ? 'bg-[#221812] text-white shadow-sm' : 'text-[#6E6257] hover:text-[#1F140E]'"
                            class="px-3 py-1.5 rounded-full transition cursor-pointer flex items-center gap-1"
                        >
                            <span>🗺️</span>
                            <span>Google Maps</span>
                        </button>
                        <button
                            type="button"
                            @click="gantiMode('google_satelit')"
                            :class="modePeta === 'google_satelit' ? 'bg-[#221812] text-white shadow-sm' : 'text-[#6E6257] hover:text-[#1F140E]'"
                            class="px-3 py-1.5 rounded-full transition cursor-pointer flex items-center gap-1"
                        >
                            <span>🛰️</span>
                            <span>Satelit</span>
                        </button>
                        <button
                            type="button"
                            @click="gantiMode('google_embed')"
                            :class="modePeta === 'google_embed' ? 'bg-[#221812] text-white shadow-sm' : 'text-[#6E6257] hover:text-[#1F140E]'"
                            class="px-3 py-1.5 rounded-full transition cursor-pointer flex items-center gap-1"
                        >
                            <span>🧭</span>
                            <span>Embed Resmi</span>
                        </button>
                    </div>

                    <div class="pointer-events-auto flex items-center gap-1.5">
                        <button
                            type="button"
                            @click="fokusKedai()"
                            title="Fokus ke Kedai Sembada"
                            class="px-3 py-2 rounded-full bg-white/95 backdrop-blur-md border border-[#EDE5D9] text-[11px] font-bold text-[#1F140E] hover:bg-[#FAF7F2] shadow-md transition cursor-pointer flex items-center gap-1.5"
                        >
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span>Fokus Kedai</span>
                        </button>
                    </div>
                </div>

                <!-- Google Maps Interactive Canvas (Jalan & Satelit) -->
                <div x-show="modePeta === 'google_jalan' || modePeta === 'google_satelit'" class="w-full h-full min-h-[440px] relative z-0">
                    <div x-ref="mapContainer" class="w-full h-full min-h-[440px]"></div>
                </div>

                <!-- Google Maps Live Embed Iframe -->
                <div x-show="modePeta === 'google_embed'" style="display:none;" class="w-full h-full min-h-[440px] relative z-0 bg-stone-100">
                    <iframe
                        src="<?php echo e($googleMapsEmbedUrl); ?>"
                        class="w-full h-full min-h-[440px] border-0"
                        loading="lazy"
                        allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Google Maps Sembada Coffee & Eatery"
                    ></iframe>
                </div>

                <!-- Bottom Travel Time Pills & Direct Links -->
                <div class="absolute bottom-4 left-4 right-16 z-[400] flex flex-wrap gap-2 pointer-events-none">
                    <span class="pointer-events-auto px-3 py-1.5 rounded-full bg-white/95 backdrop-blur-md border border-[#EDE5D9] text-[10.5px] font-bold text-[#1F140E] shadow-sm inline-flex items-center gap-1.5">
                        <svg class="w-3 h-3 text-[#8C5A3C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" stroke-width="1.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 7v5l3 2"/></svg>
                        10 mnt dari PGC Cililitan
                    </span>
                    <span class="pointer-events-auto px-3 py-1.5 rounded-full bg-white/95 backdrop-blur-md border border-[#EDE5D9] text-[10.5px] font-bold text-[#1F140E] shadow-sm inline-flex items-center gap-1.5">
                        <svg class="w-3 h-3 text-[#8C5A3C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                        15 mnt dari St. Ps. Minggu
                    </span>
                    <a
                        href="<?php echo e($googleMapsUrl); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="pointer-events-auto px-3 py-1.5 rounded-full bg-[#1F140E] text-white border border-[#1F140E] text-[10.5px] font-bold shadow-md transition inline-flex items-center gap-1 hover:bg-[#8C5A3C]"
                    >
                        Buka di Google Maps &rarr;
                    </a>
                </div>

                <!-- Zoom Controls for Google Maps Interactive -->
                <div x-show="modePeta !== 'google_embed'" class="absolute bottom-4 right-4 z-[400] flex flex-col gap-1.5">
                    <button
                        type="button"
                        @click="zoomIn()"
                        aria-label="Perbesar Peta"
                        class="w-8 h-8 rounded-lg bg-white/95 backdrop-blur-md border border-[#E5DDD2] text-sm font-bold text-[#1F140E] hover:bg-[#FAF7F2] shadow-sm flex items-center justify-center cursor-pointer"
                    >+</button>
                    <button
                        type="button"
                        @click="zoomOut()"
                        aria-label="Perkecil Peta"
                        class="w-8 h-8 rounded-lg bg-white/95 backdrop-blur-md border border-[#E5DDD2] text-sm font-bold text-[#1F140E] hover:bg-[#FAF7F2] shadow-sm flex items-center justify-center cursor-pointer"
                    >-</button>
                </div>
            </div>

            <!-- Right Route Instructions Card -->
            <div class="lg:col-span-6 bg-white rounded-[28px] border border-[#EDE6DC] p-7 sm:p-9 shadow-[0_6px_28px_rgba(29,21,16,0.03)] flex flex-col justify-between space-y-6">
                <div class="space-y-6">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#8C5A3C] block">Panduan Rute</span>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-[#1F140E] tracking-tight mt-1">
                            Petunjuk Menuju Kedai
                        </h2>
                    </div>

                    <div class="space-y-5 text-xs">
                        <div class="flex items-start gap-3.5">
                            <span class="w-7 h-7 rounded-full bg-[#EFE7DB] text-[#6B4A35] flex items-center justify-center font-bold text-xs shrink-0">1</span>
                            <div>
                                <h3 class="font-bold text-[#1F140E]">Dari Arah PGC Cililitan / Cawang</h3>
                                <p class="text-[11.5px] text-[#6E6257] mt-1 leading-relaxed">
                                    Arahkan kendaraan menuju Jl. Raya Condet ke selatan, lalu belok kiri masuk ke Jl. Batu Ampar 3. Kedai berada 350m di sisi kanan jalan.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <span class="w-7 h-7 rounded-full bg-[#EFE7DB] text-[#6B4A35] flex items-center justify-center font-bold text-xs shrink-0">2</span>
                            <div>
                                <h3 class="font-bold text-[#1F140E]">Dari Arah TB Simatupang / Pasar Rebo</h3>
                                <p class="text-[11.5px] text-[#6E6257] mt-1 leading-relaxed">
                                    Lewati jalur keluar Jl. Raya Condet menuju arah utara, lalu ambil belokan ke Jl. Batu Ampar 3. Patokan kedai tepat di sisi jalan teduh Batu Ampar.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <span class="w-7 h-7 rounded-full bg-[#EFE7DB] text-[#6B4A35] flex items-center justify-center font-bold text-xs shrink-0">3</span>
                            <div>
                                <h3 class="font-bold text-[#1F140E]">Transportasi Publik</h3>
                                <p class="text-[11.5px] text-[#6E6257] mt-1 leading-relaxed">
                                    Turun di Halte TransJakarta PGC Cililitan atau Stasiun KRL Pasar Minggu, lanjutkan dengan ojek online sekitar 10&ndash;15 menit perjalanan santai.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <a
                    href="<?php echo e($googleMapsUrl); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="w-full inline-flex items-center justify-center gap-2 rounded-xl border border-[#DFD5C8] bg-white hover:bg-[#221812] hover:text-white hover:border-[#221812] text-[#1F140E] py-3 text-xs font-bold transition shadow-sm"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    <span>Mulai Navigasi Langsung</span>
                </a>
            </div>
        </section>

        <!-- Full-Width Warm Reservation Card -->
        <section id="reservasi-meja" class="sembada-reveal rounded-[32px] bg-[#EFE9DF] border border-[#E5DDD0] p-7 sm:p-11 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
            <div class="lg:col-span-5 space-y-5">
                <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#8C5A3C] block">Pemesanan Meja &amp; Pertemuan</span>
                <h2 class="text-3xl sm:text-[38px] font-extrabold text-[#1F140E] leading-[1.12] tracking-tight">
                    Rencanakan<br>
                    <span class="font-serif italic font-medium text-[#2A1E17]">Kunjungan</span> Anda
                </h2>
                <p class="text-xs text-[#5E544C] leading-relaxed">
                    Ingin mengadakan perayaan intim, gathering komunitas kopi, atau reservasi meja kerja kelompok? Beritahu kami kebutuhan Anda, barista dan tim kami siap menyambut.
                </p>

                <div class="flex flex-wrap items-center gap-5 pt-2 text-xs font-bold text-[#1F140E]">
                    <a href="https://wa.me/6282124940012" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 hover:text-[#8C5A3C] transition">
                        <svg class="w-4 h-4 text-[#8C5A3C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span>+62 821-2494-0012</span>
                    </a>
                    <a href="mailto:info@kopisembada.com" class="inline-flex items-center gap-2 hover:text-[#8C5A3C] transition">
                        <svg class="w-4 h-4 text-[#8C5A3C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span>info@kopisembada.com</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7 space-y-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                    <?php
                        $nowWib = now('Asia/Jakarta');
                        $currentHour = (int) $nowWib->format('H');
                        $currentMin = (int) $nowWib->format('i');
                        $todayStr = $nowWib->format('Y-m-d');
                        $tomorrowStr = $nowWib->copy()->addDay()->format('Y-m-d');
                        $todayClosed = ($currentHour >= 22);
                        $defaultDate = $todayClosed ? $tomorrowStr : $todayStr;
                        $minDate = $defaultDate;
                    ?>

                    <form
                    method="POST"
                    action="<?php echo e(route('pelanggan.reservasi.simpan')); ?>"
                    x-data="{
                        todayStr: '<?php echo e($todayStr); ?>',
                        tomorrowStr: '<?php echo e($tomorrowStr); ?>',
                        currentHour: <?php echo e($currentHour); ?>,
                        tanggal: '<?php echo e(old('tanggal', $defaultDate)); ?>',
                        jam_wib: '<?php echo e(old('jam_wib', '')); ?>',
                        jumlahOrang: <?php echo e((int) old('jumlah_orang', 2)); ?>,
                        allSlots: ['13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00', '21:00', '22:00'],
                        isSlotLewat(slot) {
                            if (this.tanggal !== this.todayStr) return false;
                            const slotHour = parseInt(slot.split(':')[0], 10);
                            return slotHour <= this.currentHour;
                        },
                        perbaruiValidasi() {
                            const validSlotsForToday = this.allSlots.filter(s => parseInt(s.split(':')[0], 10) > this.currentHour);
                            if (this.tanggal <= this.todayStr && validSlotsForToday.length === 0) {
                                this.tanggal = this.tomorrowStr;
                            }
                            const available = this.tanggal === this.todayStr ? validSlotsForToday : this.allSlots;
                            if (!this.jam_wib || !available.includes(this.jam_wib)) {
                                this.jam_wib = available.length > 0 ? available[0] : '13:00';
                            }
                        },
                        init() {
                            this.perbaruiValidasi();
                        }
                    }"
                    class="space-y-3.5 text-xs"
                >
                    <?php echo csrf_field(); ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="nama_tamu" class="block text-[10px] font-bold uppercase tracking-wider text-[#6E6257] mb-1.5">Nama Lengkap</label>
                            <input
                                id="nama_tamu"
                                type="text"
                                name="nama_tamu"
                                value="<?php echo e(old('nama_tamu', auth()->user()?->nama)); ?>"
                                required
                                placeholder="Contoh: Rian Pratama"
                                class="w-full rounded-xl border border-[#DFD5C8] bg-[#FAF8F5] focus:bg-white px-3.5 py-2.5 text-[#1F140E] placeholder-[#9B8D81] focus:border-[#8C5A3C] focus:outline-none transition"
                            >
                        </div>

                        <div>
                            <label for="telepon_tamu" class="block text-[10px] font-bold uppercase tracking-wider text-[#6E6257] mb-1.5">Nomor WhatsApp</label>
                            <input
                                id="telepon_tamu"
                                type="tel"
                                name="telepon_tamu"
                                value="<?php echo e(old('telepon_tamu', auth()->user()?->telepon)); ?>"
                                required
                                placeholder="08xxxxxxxxxx"
                                class="w-full rounded-xl border border-[#DFD5C8] bg-[#FAF8F5] focus:bg-white px-3.5 py-2.5 text-[#1F140E] placeholder-[#9B8D81] focus:border-[#8C5A3C] focus:outline-none transition"
                            >
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="tanggal" class="block text-[10px] font-bold uppercase tracking-wider text-[#6E6257]">Tanggal Kunjungan</label>
                                <span x-show="tanggal === tomorrowStr && currentHour >= 22" class="text-[9.5px] font-bold text-amber-800 bg-amber-100/80 px-2 py-0.5 rounded">Otomatis dialihkan ke Besok</span>
                            </div>
                            <input
                                id="tanggal"
                                type="date"
                                name="tanggal"
                                x-model="tanggal"
                                @change="perbaruiValidasi()"
                                min="<?php echo e($minDate); ?>"
                                required
                                class="w-full rounded-xl border border-[#DFD5C8] bg-[#FAF8F5] focus:bg-white px-3.5 py-2.5 text-[#1F140E] focus:border-[#8C5A3C] focus:outline-none transition"
                            >
                        </div>

                        <div>
                            <label for="jumlah_orang" class="block text-[10px] font-bold uppercase tracking-wider text-[#6E6257] mb-1.5">Jumlah Orang</label>
                            <select
                                id="jumlah_orang"
                                name="jumlah_orang"
                                x-model.number="jumlahOrang"
                                required
                                class="w-full rounded-xl border border-[#DFD5C8] bg-[#FAF8F5] focus:bg-white px-3.5 py-2.5 font-semibold text-[#1F140E] focus:border-[#8C5A3C] focus:outline-none transition"
                            >
                                <option value="2" <?php if(old('jumlah_orang', 2) == 2): echo 'selected'; endif; ?>>1 &ndash; 2 Orang</option>
                                <option value="4" <?php if(old('jumlah_orang') == 4): echo 'selected'; endif; ?>>3 &ndash; 4 Orang</option>
                                <option value="6" <?php if(old('jumlah_orang') == 6): echo 'selected'; endif; ?>>5 &ndash; 6 Orang</option>
                                <option value="10" <?php if(old('jumlah_orang') == 10): echo 'selected'; endif; ?>>7 &ndash; 10 Orang</option>
                                <option value="15" <?php if(old('jumlah_orang') == 15): echo 'selected'; endif; ?>>11 &ndash; 20 Orang (Gathering)</option>
                            </select>
                        </div>

                        <div>
                            <label for="jam_wib" class="block text-[10px] font-bold uppercase tracking-wider text-[#6E6257] mb-1.5">Jam Kedatangan (WIB)</label>
                            <select
                                id="jam_wib"
                                name="jam_wib"
                                x-model="jam_wib"
                                required
                                class="w-full rounded-xl border border-[#DFD5C8] bg-[#FAF8F5] focus:bg-white px-3.5 py-2.5 font-semibold text-[#1F140E] focus:border-[#8C5A3C] focus:outline-none transition"
                            >
                                <template x-for="slot in allSlots" :key="slot">
                                    <option :value="slot" :disabled="isSlotLewat(slot)" x-text="slot + ' WIB' + (isSlotLewat(slot) ? ' (Sudah Lewat)' : '')"></option>
                                </template>
                            </select>
                        </div>

                        <div>
                            <label for="area_pilihan" class="block text-[10px] font-bold uppercase tracking-wider text-[#6E6257] mb-1.5">Pilihan Area Kedai</label>
                            <select
                                id="area_pilihan"
                                name="area_pilihan"
                                required
                                class="w-full rounded-xl border border-[#DFD5C8] bg-[#FAF8F5] focus:bg-white px-3.5 py-2.5 font-semibold text-[#1F140E] focus:border-[#8C5A3C] focus:outline-none transition"
                            >
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['Indoor', 'Outdoor']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $area): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($area); ?>" <?php if(old('area_pilihan') === $area): echo 'selected'; endif; ?>><?php echo e($area); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="catatan" class="block text-[10px] font-bold uppercase tracking-wider text-[#6E6257] mb-1.5">Catatan Khusus <span class="normal-case font-normal">(Opsional)</span></label>
                        <input
                            id="catatan"
                            type="text"
                            name="catatan"
                            value="<?php echo e(old('catatan')); ?>"
                            placeholder="Contoh: Dekat stopkontak atau meja di area taman semi-terbuka"
                            class="w-full rounded-xl border border-[#DFD5C8] bg-[#FAF8F5] focus:bg-white px-3.5 py-2.5 text-[#1F140E] placeholder-[#9B8D81] focus:border-[#8C5A3C] focus:outline-none transition"
                        >
                    </div>

                    
                    <div x-cloak x-show="jumlahOrang >= 6" x-transition
                         class="rounded-xl border border-amber-300 bg-amber-50/90 p-4 space-y-3 text-[#1F140E]">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="text-xs font-extrabold text-amber-950">Wajib Uang Muka (DP) Rombongan &ge; 6 Orang</div>
                                <p class="text-[11px] text-amber-900 mt-0.5 leading-relaxed">
                                    Untuk menjamin ketersediaan meja rombongan, diperlukan DP minimal <strong>Rp 100.000</strong> (langsung memotong total tagihan saat datang).
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <div>
                                <label for="metode_dp" class="block text-[10px] font-bold uppercase tracking-wider text-amber-900 mb-1">Metode Pembayaran DP</label>
                                <select id="metode_dp"
                                        name="metode_dp"
                                        :required="jumlahOrang >= 6"
                                        class="w-full rounded-lg border border-amber-300 bg-white px-3 py-2 text-xs font-semibold text-[#1F140E] focus:border-[#8C5A3C] focus:outline-none">
                                    <option value="Transfer BCA" <?php if(old('metode_dp') === 'Transfer BCA'): echo 'selected'; endif; ?>>Transfer BCA (123-456-7890 a.n. Sembada)</option>
                                    <option value="QRIS" <?php if(old('metode_dp') === 'QRIS'): echo 'selected'; endif; ?>>QRIS Sembada (Konfirmasi WA)</option>
                                    <option value="Bayar DP di Kasir" <?php if(old('metode_dp') === 'Bayar DP di Kasir'): echo 'selected'; endif; ?>>Bayar DP Langsung di Kasir</option>
                                </select>
                            </div>
                            <div class="flex items-end">
                                <label class="flex items-start gap-2 text-[11px] text-amber-950 cursor-pointer bg-white/80 border border-amber-200 rounded-lg p-2.5 w-full">
                                    <input type="checkbox"
                                           name="setuju_dp"
                                           value="1"
                                           :required="jumlahOrang >= 6"
                                           <?php if(old('setuju_dp')): echo 'checked'; endif; ?>
                                           class="mt-0.5 rounded border-amber-400 text-[#78533B] focus:ring-[#78533B]">
                                    <span>Saya menyetujui DP <strong>Rp 100.000</strong> &amp; akan mengirim bukti ke WhatsApp kafe.</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-[#221812] hover:bg-[#3A281E] text-white py-3.5 text-xs font-bold transition shadow-md cursor-pointer"
                    >
                        Kirim Permintaan Reservasi
                    </button>
                    <p class="text-[10.5px] text-[#6E6257] text-center">
                        <span x-show="jumlahOrang < 6">Tanpa biaya uang muka untuk reservasi reguler di bawah 6 orang. Meja ditahan maksimal 20 menit.</span>
                        <span x-cloak x-show="jumlahOrang >= 6">Rombongan &ge; 6 orang wajib DP Rp 100.000. Meja ditahan maksimal 20 menit dari jam kedatangan.</span>
                    </p>
                </form>
                <?php else: ?>
                    <!-- Khusus Tamu (Guest): Wajib Login Terlebih Dahulu -->
                    <div class="rounded-2xl bg-[#FAF8F5] border border-[#E5DDD0] p-6 sm:p-8 text-center space-y-4 shadow-xs">
                        <div class="w-12 h-12 rounded-2xl bg-[#221812] text-[#C59A58] mx-auto flex items-center justify-center shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <div class="space-y-1.5 max-w-md mx-auto">
                            <h3 class="text-base font-extrabold text-[#1F140E]">Masuk untuk Reservasi Meja</h3>
                            <p class="text-xs text-[#6E6257] leading-relaxed">
                                Khusus Member Sembada. Silakan masuk terlebih dahulu agar reservasi meja dan jadwal kunjungan Anda tercatat di akun Anda.
                            </p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-1">
                            <a
                                href="<?php echo e(route('masuk')); ?>"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-[#221812] hover:bg-[#3A281E] text-white px-6 py-3 text-xs font-bold transition shadow-md"
                            >
                                <svg class="w-4 h-4 text-[#C5A880]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                <span>Masuk untuk Reservasi</span>
                            </a>
                            <a
                                href="<?php echo e(route('daftar')); ?>"
                                class="w-full sm:w-auto inline-flex items-center justify-center rounded-xl border border-[#DFD5C8] bg-white hover:bg-[#FAF7F2] text-[#1F140E] px-5 py-3 text-xs font-bold transition"
                            >
                                Daftar Member (+25 Poin)
                            </a>
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </section>

        <!-- Bottom Community Strip -->
        <section class="sembada-reveal text-center space-y-5 pt-2">
            <div class="space-y-1.5">
                <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#8C5A3C] block">Ruang Komunitas</span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#1F140E] tracking-tight">Terhubung di Media Sosial</h2>
                <p class="text-xs text-[#6E6257] max-w-md mx-auto leading-relaxed">
                    Ikuti resep seduh mingguan, cerita para petani mitra, dan kabar rilisan lot biji kopi edisi terbatas kami.
                </p>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-4">
                <a
                    href="https://www.instagram.com/kedaisembada?utm_source=ig_web_button_share_sheet&hvrq=ZDNlZDc0MzIxNw=="
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-3 rounded-2xl bg-white border border-[#EDE5D9] px-5 py-3 shadow-sm hover:border-[#8C5A3C] transition text-left"
                >
                    <span class="w-8 h-8 rounded-full bg-[#FAF7F2] border border-[#EDE5D9] flex items-center justify-center text-[#1F140E]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="18" height="18" rx="5" stroke-width="1.8"/>
                            <circle cx="12" cy="12" r="4" stroke-width="1.8"/>
                            <circle cx="17.5" cy="6.5" r="1" fill="currentColor"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-xs font-bold text-[#1F140E]">Instagram</p>
                        <p class="text-[10.5px] text-[#786E65]">@kedaisembada</p>
                    </div>
                </a>

                <a
                    href="https://www.tiktok.com/@kedaisembada"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-3 rounded-2xl bg-white border border-[#EDE5D9] px-5 py-3 shadow-sm hover:border-[#8C5A3C] transition text-left"
                >
                    <span class="w-8 h-8 rounded-full bg-[#221812] flex items-center justify-center text-white">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 00-.79-.05A6.34 6.34 0 003.15 15.2a6.34 6.34 0 0010.86 4.43v-7.15a8.16 8.16 0 004.77 1.52v-3.4a4.85 4.85 0 01-.81-.07z"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-xs font-bold text-[#1F140E]">TikTok</p>
                        <p class="text-[10.5px] text-[#786E65]">@kedaisembada</p>
                    </div>
                </a>

                <a
                    href="https://wa.me/6282124940012"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-3 rounded-2xl bg-white border border-[#EDE5D9] px-5 py-3 shadow-sm hover:border-emerald-600 transition text-left"
                >
                    <span class="w-8 h-8 rounded-full bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-700">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 2C6.496 2 2 6.505 2 12.052c0 1.97.57 3.816 1.564 5.385L2.094 22l4.734-1.437A9.97 9.97 0 0012.03 22c5.534 0 10.03-4.505 10.03-10.048C22.06 6.505 17.565 2 12.031 2zm5.836 14.237c-.244.686-1.427 1.319-1.97 1.378-.506.056-1.157.08-3.415-.853-2.71-1.12-4.44-3.864-4.576-4.045-.135-.181-1.096-1.458-1.096-2.78 0-1.323.693-1.974.94-2.24.246-.266.536-.333.715-.333.178 0 .356.002.511.01.166.008.388-.063.606.463.224.542.766 1.868.833 2.003.067.135.111.293.022.47-.089.178-.133.289-.267.444-.133.156-.28.349-.4.469-.133.133-.271.277-.117.542.155.265.688 1.134 1.474 1.834 1.013.901 1.868 1.18 2.134 1.313.267.133.422.111.578-.067.155-.178.666-.777.844-1.044.178-.266.356-.222.6-.133.244.089 1.554.733 1.821.866.267.133.444.2.511.311.066.111.066.644-.178 1.33z"/></svg>
                    </span>
                    <div>
                        <p class="text-xs font-bold text-[#1F140E]">WhatsApp</p>
                        <p class="text-[10.5px] text-[#786E65]">+62 821-2494-0012</p>
                    </div>
                </a>

                <a
                    href="https://youtube.com/@kopisembada"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-3 rounded-2xl bg-white border border-[#EDE5D9] px-5 py-3 shadow-sm hover:border-rose-600 transition text-left"
                >
                    <span class="w-8 h-8 rounded-full bg-rose-50 border border-rose-200 flex items-center justify-center text-rose-600">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </span>
                    <div>
                        <p class="text-xs font-bold text-[#1F140E]">YouTube</p>
                        <p class="text-[10.5px] text-[#786E65]">@kopisembada</p>
                    </div>
                </a>
            </div>
        </section>
    </div>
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
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/pelanggan/konten/lokasi.blade.php ENDPATH**/ ?>