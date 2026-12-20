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
        $kategoriTerpilih = $kategoriSlugList ?? [];
        $totalSemuaProduk = $kategoriList->sum('produk_count') ?: $produkList->total();
        $hargaAktif = (string) request('harga', '');
        $ratingAktif = (string) request('rating_min', '');
    ?>

    <script>
        function gofoodLiveSearch(semuaMenuData, initialKata) {
            return {
                query: initialKata || '',
                terbuka: false,
                selectedIndex: -1,
                semuaMenu: semuaMenuData || [],
                populerList: [
                    { label: 'Arenian', query: 'Arenian', icon: '☕' },
                    { label: 'Nasi Kulit Crispy', query: 'Nasi Kulit', icon: '🍗' },
                    { label: 'Matcha-Lah', query: 'Matcha', icon: '🍵' },
                    { label: 'Taichan', query: 'Taichan', icon: '🍢' },
                    { label: 'Churros', query: 'Churros', icon: '🥨' },
                    { label: 'Spaghetti', query: 'Spag', icon: '🍝' },
                    { label: 'V60 Manual Brew', query: 'V60', icon: '☕' }
                ],

                get hasilFilter() {
                    const q = (this.query || '').trim().toLowerCase();
                    let list = this.semuaMenu;
                    if (q) {
                        list = this.semuaMenu.filter(item => {
                            const nama = (item.nama || '').toLowerCase();
                            const desk = (item.deskripsi || '').toLowerCase();
                            const kat = (item.kategori || '').toLowerCase();
                            const tag = (item.tag || '').toLowerCase();
                            return nama.includes(q) || desk.includes(q) || kat.includes(q) || tag.includes(q);
                        });
                    } else {
                        list = this.semuaMenu.slice(0, 4);
                    }
                    // Urutkan produk yang habis ke urutan paling bawah
                    return list.slice().sort((a, b) => {
                        const aHabis = (a.stock === 0 || a.habis || !a.tersedia) ? 1 : 0;
                        const bHabis = (b.stock === 0 || b.habis || !b.tersedia) ? 1 : 0;
                        return aHabis - bHabis;
                    });
                },

                highlight(text) {
                    const q = (this.query || '').trim();
                    if (!q || !text) return text;
                    const escaped = q.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                    const regex = new RegExp(`(${escaped})`, 'gi');
                    return text.replace(regex, '<span class="bg-[#F8E7D1] text-[#734327] font-black rounded-sm px-1 py-0.5">$1</span>');
                },

                buka() {
                    this.terbuka = true;
                },

                tutup() {
                    this.terbuka = false;
                    this.selectedIndex = -1;
                },

                hapusQuery() {
                    this.query = '';
                    this.selectedIndex = -1;
                    this.$refs.searchInput.focus();
                },

                pilihPopuler(kata) {
                    this.query = kata;
                    this.terbuka = true;
                    this.selectedIndex = -1;
                    this.$nextTick(() => this.$refs.searchInput.focus());
                },

                navigasiBawah() {
                    const total = this.hasilFilter.length;
                    if (total === 0) return;
                    this.selectedIndex = (this.selectedIndex + 1) % total;
                    this.scrollKeSelected();
                },

                navigasiAtas() {
                    const total = this.hasilFilter.length;
                    if (total === 0) return;
                    this.selectedIndex = (this.selectedIndex - 1 + total) % total;
                    this.scrollKeSelected();
                },

                scrollKeSelected() {
                    this.$nextTick(() => {
                        const el = this.$refs.hasilList?.querySelector(`[data-index="${this.selectedIndex}"]`);
                        if (el) {
                            el.scrollIntoView({ block: 'nearest' });
                        }
                    });
                },

                tekanEnter(e) {
                    if (this.selectedIndex >= 0 && this.hasilFilter[this.selectedIndex]) {
                        e.preventDefault();
                        this.pilihMenu(this.hasilFilter[this.selectedIndex]);
                    } else {
                        this.$refs.searchForm.submit();
                    }
                },

                pilihMenu(item) {
                    this.tutup();
                    if (window.Livewire) {
                        window.Livewire.dispatch('buka-detail-produk', { produkId: item.id });
                    } else {
                        window.location.href = '<?php echo e(route("pelanggan.katalog")); ?>?cari=' + encodeURIComponent(item.nama);
                    }
                },

                tambahCepat(item, e) {
                    e.stopPropagation();
                    this.tutup();
                    if (window.Livewire) {
                        window.Livewire.dispatch('buka-detail-produk', { produkId: item.id });
                    }
                }
            };
        }

        if (window.Alpine) {
            window.Alpine.data('gofoodLiveSearch', gofoodLiveSearch);
        } else {
            document.addEventListener('alpine:init', () => {
                if (window.Alpine) {
                    window.Alpine.data('gofoodLiveSearch', gofoodLiveSearch);
                }
            });
        }
    </script>

    <div class="mx-auto max-w-[1320px] px-4 sm:px-6 lg:px-8 py-6 sm:py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-8 items-start">
            <!-- Left Filter Sidebar (Collapsible on Mobile/Tablet, Always Open on Desktop) -->
            <aside
                class="sembada-hero-enter lg:col-span-3 bg-white rounded-2xl border border-[#EFEAE2] p-4 sm:p-6 shadow-[0_4px_20px_rgba(0,0,0,0.03)]"
                x-data="{
                    filterTerbukaMobile: false,
                    hargaAktif: <?php echo \Illuminate\Support\Js::from($hargaAktif)->toHtml() ?>,
                    ratingAktif: <?php echo \Illuminate\Support\Js::from($ratingAktif)->toHtml() ?>,
                    submitFilter() {
                        this.$nextTick(() => this.$refs.filterForm.submit());
                    },
                    resetSemuaKategori() {
                        const boxes = this.$refs.filterForm.querySelectorAll('input[name=\'kategori_list[]\']');
                        boxes.forEach(el => { el.checked = false; });
                        this.submitFilter();
                    },
                    toggleHarga(nilai) {
                        this.hargaAktif = (this.hargaAktif === nilai) ? '' : nilai;
                        this.submitFilter();
                    },
                    toggleRating(nilai) {
                        this.ratingAktif = (this.ratingAktif === nilai) ? '' : nilai;
                        this.submitFilter();
                    }
                }"
            >
                <div class="flex items-center justify-between lg:mb-6">
                    <button
                        type="button"
                        @click="filterTerbukaMobile = !filterTerbukaMobile"
                        class="flex items-center gap-2 text-left lg:pointer-events-none cursor-pointer lg:cursor-default focus:outline-none"
                    >
                        <svg class="w-4 h-4 text-[#8C5A3C] lg:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                        <h2 class="text-sm sm:text-base font-extrabold text-[#1F1A16] tracking-tight">Filter Menu</h2>
                        <svg class="w-4 h-4 text-[#786E65] transition-transform duration-200 lg:hidden" :class="filterTerbukaMobile ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request()->anyFilled(['kategori', 'kategori_list', 'harga', 'rating_min', 'cari', 'urut'])): ?>
                        <a href="<?php echo e(route('pelanggan.katalog')); ?>" class="text-[11px] font-bold text-[#8C5A3C] hover:text-[#6E442B] hover:underline transition">
                            Reset
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <form id="filter-form" x-ref="filterForm" method="GET" action="<?php echo e(route('pelanggan.katalog')); ?>" class="mt-4 lg:mt-0 lg:block" :class="filterTerbukaMobile ? 'block' : 'hidden lg:block'">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request('cari')): ?>
                        <input type="hidden" name="cari" value="<?php echo e(request('cari')); ?>">
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <input type="hidden" name="harga" x-bind:value="hargaAktif">
                    <input type="hidden" name="rating_min" x-bind:value="ratingAktif">

                    <!-- Kategori (Checkbox Persegi Membulat Persis PDF) -->
                    <div class="space-y-3 pb-6 border-b border-[#F3EFE8]">
                        <h3 class="text-xs font-bold text-[#1F1A16]">Kategori</h3>
                        <div class="space-y-2.5">
                            <button
                                type="button"
                                @click="resetSemuaKategori()"
                                class="w-full flex items-center justify-between text-xs text-left cursor-pointer group focus:outline-none"
                            >
                                <span class="flex items-center gap-2.5">
                                    <span class="w-4 h-4 rounded-[4px] flex items-center justify-center transition <?php echo e(empty($kategoriTerpilih) ? 'bg-[#8C5A3C] text-white' : 'border border-[#D5CCC1] bg-white group-hover:border-[#8C5A3C]'); ?>">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(empty($kategoriTerpilih)): ?>
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </span>
                                    <span class="<?php echo e(empty($kategoriTerpilih) ? 'font-bold text-[#1F1A16]' : 'text-[#5C534B] group-hover:text-[#1F1A16]'); ?>">Semua Menu</span>
                                </span>
                                <span class="text-[11px] font-medium text-[#A68F80] tabular-nums"><?php echo e($totalSemuaProduk); ?></span>
                            </button>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $kategoriList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $isChecked = in_array($kat->slug, $kategoriTerpilih, true); ?>
                                <label class="flex items-center justify-between text-xs text-[#4A423B] cursor-pointer group hover:text-[#1F1A16]">
                                    <div class="flex items-center gap-2.5 min-w-0 pr-2">
                                        <input
                                            type="checkbox"
                                            name="kategori_list[]"
                                            value="<?php echo e($kat->slug); ?>"
                                            <?php if($isChecked): echo 'checked'; endif; ?>
                                            @change="submitFilter()"
                                            class="w-4 h-4 rounded-[4px] border-[#D5CCC1] text-[#8C5A3C] focus:ring-[#8C5A3C] focus:ring-offset-0 cursor-pointer accent-[#8C5A3C] shrink-0"
                                        >
                                        <span class="truncate <?php echo e($isChecked ? 'font-bold text-[#1F1A16]' : 'text-[#5C534B] group-hover:text-[#1F1A16]'); ?>">
                                            <?php echo e($kat->nama); ?>

                                        </span>
                                    </div>
                                    <span class="text-[11px] font-medium text-[#A68F80] tabular-nums shrink-0"><?php echo e($kat->produk_count ?? 0); ?></span>
                                </label>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    <!-- Rentang Harga (Radio Toggleable Persis PDF) -->
                    <div class="space-y-3 py-6 border-b border-[#F3EFE8]">
                        <h3 class="text-xs font-bold text-[#1F1A16]">Rentang Harga</h3>
                        <div class="space-y-2.5 text-xs">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                                'bawah-30' => 'Di bawah Rp 30.000',
                                '30-45' => 'Rp 30.000 - Rp 45.000',
                                'atas-45' => 'Di atas Rp 45.000',
                            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $valHarga => $labelHarga): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <button
                                    type="button"
                                    @click="toggleHarga('<?php echo e($valHarga); ?>')"
                                    class="w-full flex items-center gap-2.5 text-left cursor-pointer group focus:outline-none"
                                >
                                    <span
                                        class="w-4 h-4 rounded-full border flex items-center justify-center transition shrink-0"
                                        :class="hargaAktif === '<?php echo e($valHarga); ?>' ? 'border-[#8C5A3C] bg-[#8C5A3C]' : 'border-[#D5CCC1] bg-white group-hover:border-[#8C5A3C]'"
                                    >
                                        <span
                                            class="w-1.5 h-1.5 rounded-full bg-white transition-transform"
                                            :class="hargaAktif === '<?php echo e($valHarga); ?>' ? 'scale-100' : 'scale-0'"
                                        ></span>
                                    </span>
                                    <span
                                        class="transition"
                                        :class="hargaAktif === '<?php echo e($valHarga); ?>' ? 'font-bold text-[#1F1A16]' : 'text-[#5C534B] group-hover:text-[#1F1A16]'"
                                    >
                                        <?php echo e($labelHarga); ?>

                                    </span>
                                </button>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    <!-- Rating Minimal (Pills Toggleable Aktif/Nonaktif Persis PDF) -->
                    <div class="space-y-3 pt-6">
                        <h3 class="text-xs font-bold text-[#1F1A16]">Rating Minimal</h3>
                        <div class="flex flex-wrap items-center gap-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['4.5', '4.7', '4.9']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <button
                                    type="button"
                                    @click="toggleRating('<?php echo e($rate); ?>')"
                                    class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-full border text-xs font-bold transition cursor-pointer focus:outline-none"
                                    :class="ratingAktif === '<?php echo e($rate); ?>' ? 'bg-[#8C5A3C] text-white border-[#8C5A3C] shadow-sm' : 'bg-white text-[#786E65] border-[#EFEAE2] hover:border-[#8C5A3C] hover:text-[#1F1A16]'"
                                >
                                    <?php echo e($rate); ?>+
                                </button>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </form>
            </aside>

            <!-- Right Products Grid -->
            <main class="lg:col-span-9 space-y-6">
                <!-- Header & Sorting & Search -->
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h1 class="text-2xl sm:text-[26px] font-extrabold text-[#1F1A16] tracking-tight">
                            Daftar Menu
                        </h1>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request('cari')): ?>
                            <div class="flex items-center gap-2 mt-1.5">
                                <p class="text-xs text-[#786E65]">
                                    Hasil pencarian: <span class="font-bold text-[#8C5A3C]">"<?php echo e(request('cari')); ?>"</span>
                                </p>
                                <a href="<?php echo e(route('pelanggan.katalog', request()->except('cari', 'page'))); ?>" class="text-[11px] font-bold text-[#8C5A3C] hover:underline">
                                    Hapus
                                </a>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <!-- Dedicated GoFood-Style Live Search Bar -->
                        <div
                            x-data="gofoodLiveSearch(<?php echo \Illuminate\Support\Js::from($semuaProdukList ?? [])->toHtml() ?>, <?php echo \Illuminate\Support\Js::from(request('cari', ''))->toHtml() ?>)"
                            class="relative w-full sm:w-80 lg:w-[380px]"
                            @click.outside="tutup()"
                            @keydown.escape.window="tutup()"
                        >
                            <!-- Search Form -->
                            <form x-ref="searchForm" method="GET" action="<?php echo e(route('pelanggan.katalog')); ?>" class="relative w-full">
                                <svg class="w-4 h-4 text-[#8C7A6B] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <input
                                    x-ref="searchInput"
                                    type="text"
                                    name="cari"
                                    x-model="query"
                                    @focus="buka()"
                                    @input="terbuka = true; selectedIndex = -1"
                                    @keydown.down.prevent="navigasiBawah()"
                                    @keydown.up.prevent="navigasiAtas()"
                                    @keydown.enter="tekanEnter($event)"
                                    autocomplete="off"
                                    placeholder="Cari menu favoritmu (misal: aren, kulit)..."
                                    class="w-full pl-9 pr-9 py-2 rounded-full border border-[#EFEAE2] bg-white text-xs font-semibold text-[#1F1A16] placeholder-[#9B8D81] focus:border-[#8C5A3C] focus:ring-2 focus:ring-[#8C5A3C]/15 focus:outline-none shadow-sm transition"
                                >
                                <button
                                    type="button"
                                    x-show="query && query.length > 0"
                                    x-cloak
                                    @click="hapusQuery()"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 rounded-full bg-[#E8E1D5] hover:bg-[#D7CEBF] text-[#4A3B32] flex items-center justify-center text-xs font-bold transition cursor-pointer"
                                    title="Hapus pencarian"
                                >
                                    &times;
                                </button>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = request()->except(['cari', 'page']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(is_array($v)): ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $v; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subV): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <input type="hidden" name="<?php echo e($k); ?>[]" value="<?php echo e($subV); ?>">
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php else: ?>
                                        <input type="hidden" name="<?php echo e($k); ?>" value="<?php echo e($v); ?>">
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </form>

                            <!-- Clean Editorial Search Popover -->
                            <div
                                x-show="terbuka"
                                x-cloak
                                x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 translate-y-1.5"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-100"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 translate-y-1.5"
                                class="absolute left-0 sm:right-0 sm:left-auto w-full sm:w-[410px] mt-2 bg-white rounded-2xl border border-[#E6DDD1] shadow-[0_18px_45px_rgba(25,18,12,0.14)] z-30 overflow-hidden text-left"
                            >
                                <!-- Popular Quick Chips (Clean Text-Only, Zero Emojis) -->
                                <div class="px-4 pt-3.5 pb-3 border-b border-[#F2ECE3]">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-[11px] font-semibold text-[#786B5E]">
                                            <span x-show="query.trim().length === 0">Pencarian populer</span>
                                            <span x-show="query.trim().length > 0" x-cloak>Hasil pencarian</span>
                                        </span>
                                        <span
                                            x-show="query.trim().length > 0"
                                            x-cloak
                                            class="text-[11px] font-medium tabular-nums"
                                            :class="hasilFilter.length > 0 ? 'text-[#8C7A6B]' : 'text-rose-600'"
                                            x-text="hasilFilter.length + ' menu'"
                                        ></span>
                                    </div>
                                    <div class="flex flex-wrap gap-1.5" x-show="query.trim().length === 0">
                                        <template x-for="p in populerList" :key="p.query">
                                            <button
                                                type="button"
                                                @click="pilihPopuler(p.query)"
                                                class="px-3 py-1 rounded-full text-[11px] font-medium transition border cursor-pointer"
                                                :class="query.toLowerCase() === p.query.toLowerCase() ? 'bg-[#1F140E] text-white border-[#1F140E]' : 'bg-[#F8F5F0] text-[#4A3C33] border-[#EAE1D5] hover:border-[#8C5A3C] hover:text-[#1F140E]'"
                                                x-text="p.label"
                                            ></button>
                                        </template>
                                    </div>
                                </div>

                                <!-- Scrollable Results List -->
                                <div x-ref="hasilList" class="max-h-[320px] overflow-y-auto p-1.5 space-y-0.5">
                                    <template x-if="query.trim().length === 0 && hasilFilter.length > 0">
                                        <div class="px-2.5 pt-1.5 pb-1 text-[10px] font-semibold uppercase tracking-wider text-[#9E9185]">
                                            Pilihan favorit
                                        </div>
                                    </template>

                                    <template x-for="(item, index) in hasilFilter" :key="item.id">
                                        <div
                                            :data-index="index"
                                            @click="!(item.stock === 0 || item.habis || !item.tersedia) && pilihMenu(item)"
                                            :class="[
                                                selectedIndex === index ? 'bg-[#F5EFE6]' : 'hover:bg-[#FAF7F2]',
                                                (item.stock === 0 || item.habis || !item.tersedia) ? 'opacity-55 cursor-not-allowed' : 'cursor-pointer'
                                            ]"
                                            class="px-2.5 py-2 rounded-xl flex items-center justify-between gap-3 transition group"
                                        >
                                            <!-- Left: Clean Thumbnail & 2-Line Info -->
                                            <div class="flex items-center gap-3 min-w-0 flex-1">
                                                <div class="relative w-11 h-11 rounded-xl overflow-hidden bg-[#F3EFE8] shrink-0 border border-[#EAE3D9]">
                                                    <img
                                                        :src="item.gambar"
                                                        :alt="item.nama"
                                                        class="w-full h-full object-cover transition duration-300"
                                                        :class="(item.stock === 0 || item.habis || !item.tersedia) ? 'grayscale' : 'group-hover:scale-105'"
                                                        loading="lazy"
                                                    >
                                                    <template x-if="item.stock === 0 || item.habis || !item.tersedia">
                                                        <div class="absolute inset-0 bg-black/45 flex items-center justify-center">
                                                            <span class="text-[8px] font-bold text-white uppercase tracking-wider">Habis</span>
                                                        </div>
                                                    </template>
                                                </div>

                                                <div class="min-w-0 flex-1">
                                                    <h4
                                                        class="font-semibold text-[13px] text-[#1F1A16] group-hover:text-[#78533B] transition truncate leading-snug"
                                                        x-html="highlight(item.nama)"
                                                    ></h4>
                                                    <p class="text-[11px] text-[#8C7A6B] truncate mt-0.5">
                                                        <span x-text="item.kategori || item.tag"></span>
                                                        <span class="mx-1 text-[#D4C7B8]">&middot;</span>
                                                        <span class="text-[#6B5F55] font-medium" x-text="'★ ' + item.rating"></span>
                                                    </p>
                                                </div>
                                            </div>

                                            <!-- Right: Price & Discreet Quick-Add -->
                                            <div class="flex items-center gap-2.5 shrink-0">
                                                <span class="text-xs font-bold text-[#1F1A16] tabular-nums" x-text="item.harga_format"></span>

                                                <template x-if="!(item.stock === 0 || item.habis || !item.tersedia)">
                                                    <button
                                                        type="button"
                                                        @click="tambahCepat(item, $event)"
                                                        class="w-7 h-7 rounded-full border border-[#E2D8CA] bg-white text-[#78533B] hover:bg-[#1F140E] hover:text-white hover:border-[#1F140E] transition flex items-center justify-center active:scale-95 cursor-pointer"
                                                        title="Tambah ke keranjang"
                                                    >
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/></svg>
                                                    </button>
                                                </template>
                                            </div>
                                        </div>
                                    </template>

                                    <!-- Empty Search State -->
                                    <template x-if="query.trim().length > 0 && hasilFilter.length === 0">
                                        <div class="py-8 px-4 text-center">
                                            <div class="w-10 h-10 rounded-full bg-[#F5EFE6] text-[#8C5A3C] flex items-center justify-center mx-auto mb-2.5">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                            </div>
                                            <p class="text-xs font-semibold text-[#1F1A16]">Menu tidak ditemukan</p>
                                            <p class="text-[11px] text-[#8C7A6B] mt-1">
                                                Tidak ada hasil untuk "<span class="font-semibold text-[#1F1A16]" x-text="query"></span>".
                                            </p>
                                        </div>
                                    </template>
                                </div>

                                <!-- Minimal Footer -->
                                <div class="px-4 py-2.5 bg-[#FAF7F2] border-t border-[#EFEAE2] flex items-center justify-between text-[11px]">
                                    <span class="text-[#8C7A6B]">Tekan Enter untuk filter katalog</span>
                                    <button
                                        type="button"
                                        @click="$refs.searchForm.submit()"
                                        class="font-semibold text-[#78533B] hover:text-[#1F140E] flex items-center gap-1 transition cursor-pointer"
                                    >
                                        <span>Terapkan</span>
                                        <span>&rarr;</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <?php
                            $opsiUrut = [
                                'populer' => 'Terpopuler',
                                'harga_rendah' => 'Harga: Rendah ke Tinggi',
                                'harga_tinggi' => 'Harga: Tinggi ke Rendah',
                                'rating' => 'Rating Tertinggi',
                            ];
                            $urutAktif = request('urut', 'populer');
                            if (!array_key_exists($urutAktif, $opsiUrut)) {
                                $urutAktif = 'populer';
                            }
                        ?>

                        <!-- Dropdown Urutkan Kustom (DOM-based agar muncul penuh saat Share Application / Share Window) -->
                        <div
                            x-data="{
                                open: false,
                                selected: '<?php echo e($urutAktif); ?>',
                                options: {
                                    'populer': 'Terpopuler',
                                    'harga_rendah': 'Harga: Rendah ke Tinggi',
                                    'harga_tinggi': 'Harga: Tinggi ke Rendah',
                                    'rating': 'Rating Tertinggi'
                                },
                                pilih(val) {
                                    this.selected = val;
                                    this.open = false;
                                    const input = document.getElementById('input-filter-urut');
                                    if (input) {
                                        input.value = val;
                                    }
                                    document.getElementById('filter-form').submit();
                                }
                            }"
                            class="relative flex items-center gap-2 text-xs"
                        >
                            <input type="hidden" name="urut" id="input-filter-urut" form="filter-form" value="<?php echo e($urutAktif); ?>">
                            <span class="text-[#786E65] font-medium hidden sm:inline">Urutkan:</span>

                            <div class="relative" @click.outside="open = false">
                                <button
                                    type="button"
                                    @click="open = !open"
                                    class="inline-flex items-center justify-between gap-2.5 rounded-full border border-[#EFEAE2] bg-white px-4 py-2 text-xs font-bold text-[#1F1A16] hover:border-[#8C5A3C]/40 focus:border-[#8C5A3C] focus:outline-none transition cursor-pointer shadow-xs min-w-[155px]"
                                    :aria-expanded="open"
                                >
                                    <span x-text="options[selected]"></span>
                                    <svg
                                        class="w-3.5 h-3.5 text-[#887B70] transition-transform duration-200"
                                        :class="open ? 'rotate-180 text-[#8C5A3C]' : ''"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>

                                <!-- Dropdown Menu DOM (Bukan native window OS, selalu tertangkap saat share screen / application) -->
                                <div
                                    x-show="open"
                                    x-cloak
                                    x-transition:enter="transition ease-out duration-150"
                                    x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                    x-transition:leave="transition ease-in duration-100"
                                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                    x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                                    class="absolute right-0 top-full mt-1.5 z-30 w-56 rounded-2xl bg-white border border-[#EFEAE2] p-1.5 shadow-[0_12px_32px_rgba(31,26,22,0.14)] space-y-0.5"
                                >
                                    <template x-for="(label, key) in options" :key="key">
                                        <button
                                            type="button"
                                            @click="pilih(key)"
                                            class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium transition cursor-pointer text-left"
                                            :class="selected === key ? 'bg-[#8C5A3C]/10 text-[#8C5A3C] font-bold' : 'text-[#2C221B] hover:bg-[#FAF7F2] hover:text-[#1F1A16]'"
                                        >
                                            <span x-text="label"></span>
                                            <svg
                                                x-show="selected === key"
                                                class="w-3.5 h-3.5 text-[#8C5A3C]"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Responsive Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-6">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $produkList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php if (isset($component)) { $__componentOriginald18e3842edab56819b3ba4966f0edddd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald18e3842edab56819b3ba4966f0edddd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kartu-produk','data' => ['produk' => $produk]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('kartu-produk'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['produk' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($produk)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald18e3842edab56819b3ba4966f0edddd)): ?>
<?php $attributes = $__attributesOriginald18e3842edab56819b3ba4966f0edddd; ?>
<?php unset($__attributesOriginald18e3842edab56819b3ba4966f0edddd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald18e3842edab56819b3ba4966f0edddd)): ?>
<?php $component = $__componentOriginald18e3842edab56819b3ba4966f0edddd; ?>
<?php unset($__componentOriginald18e3842edab56819b3ba4966f0edddd); ?>
<?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="col-span-full bg-white rounded-2xl border border-[#EFEAE2] p-14 text-center shadow-sm">
                            <h3 class="font-bold text-base text-[#1F1A16]">Menu Tidak Ditemukan</h3>
                            <p class="text-xs text-[#786E65] mt-1.5 max-w-sm mx-auto leading-relaxed">
                                Coba ubah kata kunci pencarian atau reset filter untuk melihat keseluruhan katalog racikan Sembada.
                            </p>
                            <a href="<?php echo e(route('pelanggan.katalog')); ?>" class="inline-block mt-5 rounded-full bg-[#8C5A3C] hover:bg-[#734327] text-white px-6 py-2.5 text-xs font-bold transition shadow">
                                Tampilkan Semua Menu
                            </a>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <!-- Pagination (Circular Buttons Persis katalog-desktop.pdf) -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($produkList->hasPages()): ?>
                    <div class="pt-6 flex justify-center">
                        <nav aria-label="Navigasi Halaman Katalog" class="flex items-center gap-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($produkList->onFirstPage()): ?>
                                <span class="w-9 h-9 rounded-full border border-[#EFEAE2] bg-white text-[#A68F80] flex items-center justify-center text-xs opacity-50 cursor-not-allowed">&lsaquo;</span>
                            <?php else: ?>
                                <a href="<?php echo e($produkList->previousPageUrl()); ?>" class="w-9 h-9 rounded-full border border-[#EFEAE2] bg-white hover:bg-[#F5F2EB] text-[#1F1A16] flex items-center justify-center text-xs transition shadow-sm" aria-label="Halaman Sebelumnya">&lsaquo;</a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $produkList->getUrlRange(1, $produkList->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($page == $produkList->currentPage()): ?>
                                    <span class="w-9 h-9 rounded-full bg-[#8C5A3C] text-white flex items-center justify-center text-xs font-bold shadow"><?php echo e($page); ?></span>
                                <?php else: ?>
                                    <a href="<?php echo e($url); ?>" class="w-9 h-9 rounded-full border border-[#EFEAE2] bg-white hover:bg-[#F5F2EB] text-[#1F1A16] flex items-center justify-center text-xs font-semibold transition"><?php echo e($page); ?></a>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($produkList->hasMorePages()): ?>
                                <a href="<?php echo e($produkList->nextPageUrl()); ?>" class="w-9 h-9 rounded-full border border-[#EFEAE2] bg-white hover:bg-[#F5F2EB] text-[#1F1A16] flex items-center justify-center text-xs transition shadow-sm" aria-label="Halaman Berikutnya">&rsaquo;</a>
                            <?php else: ?>
                                <span class="w-9 h-9 rounded-full border border-[#EFEAE2] bg-white text-[#A68F80] flex items-center justify-center text-xs opacity-50 cursor-not-allowed">&rsaquo;</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </nav>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </main>
        </div>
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
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/pelanggan/katalog.blade.php ENDPATH**/ ?>