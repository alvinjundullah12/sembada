<?php
    $unggulan = $daftarVoucher->first();
    $user = auth()->user()?->load('member');
    $stampSaatIni = $stampSaatIni ?? 0;
    $memberPoin = $memberPoin ?? 0;
    $voucherDiklaimIds = $voucherDiklaimIds ?? [];
    $voucherTerpakaiIds = $voucherTerpakaiIds ?? [];
    $tierDisplay = $user?->member?->tier?->label() ?? 'Pengunjung Tamu';

    $jumlahPersen = $daftarVoucher->filter(fn ($v) => $v->tipe_potongan === 'persen')->count();
    $jumlahNominal = $daftarVoucher->filter(fn ($v) => $v->tipe_potongan !== 'persen')->count();
    $jumlahPoin = $daftarVoucher->filter(fn ($v) => $v->harga_tukar_poin > 0)->count();

    $voucherJsonList = $daftarVoucher->values()->map(function ($v) use ($voucherDiklaimIds, $voucherTerpakaiIds) {
        $tipePotongan = $v->tipe_potongan === 'persen' ? 'persen' : 'nominal';
        $kategoriTipe = $v->harga_tukar_poin > 0
            ? 'poin'
            : $tipePotongan;

        $nilaiEfektif = $tipePotongan === 'persen'
            ? (int) ($v->maks_potongan ?: ($v->nilai_potongan * 1000))
            : (int) $v->nilai_potongan;

        $tagLabel = $tipePotongan === 'persen'
            ? 'DISKON · ' . $v->nilai_potongan . '%'
            : 'POTONGAN · ' . format_rupiah($v->nilai_potongan);

        $memberTagLabel = $v->harga_tukar_poin > 0
            ? 'MEMBER ' . strtoupper((string) ($v->khusus_tier ?: 'CLUB'))
            : null;

        $sisaKuota = max(0, (int) $v->kuota_total - (int) $v->kuota_terpakai);

        return [
            'id' => (string) $v->id,
            'kode' => (string) $v->kode,
            'nama' => (string) $v->nama,
            'deskripsi' => (string) $v->deskripsi,
            'tipe_potongan' => $tipePotongan,
            'kategori_tipe' => $kategoriTipe,
            'tag_label' => $tagLabel,
            'member_tag_label' => $memberTagLabel,
            'min_belanja' => (int) $v->min_belanja,
            'min_belanja_fmt' => $v->min_belanja > 0 ? 'Min. ' . format_rupiah($v->min_belanja) : 'Tanpa Min. Order',
            'nilai_efektif' => $nilaiEfektif,
            'harga_tukar_poin' => (int) $v->harga_tukar_poin,
            'berlaku_label' => $v->berlaku_sampai ? 'Hingga ' . $v->berlaku_sampai->locale('id')->translatedFormat('d M Y') : 'Berlaku Setiap Hari',
            'berlaku_ts' => $v->berlaku_sampai ? $v->berlaku_sampai->timestamp : PHP_INT_MAX,
            'sisa_kuota' => $sisaKuota,
            'sudah_diklaim' => in_array($v->id, $voucherDiklaimIds, true),
            'sudah_digunakan' => in_array($v->id, $voucherTerpakaiIds, true),
            'klaim_url' => route('pelanggan.promo.klaim', $v),
            'search_text' => strtolower("{$v->kode} {$v->nama} {$v->deskripsi} {$tagLabel} {$memberTagLabel}"),
        ];
    })->all();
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
            cari: '',
            tipe: 'semua',
            urut: 'menguntungkan',
            vouchers: <?php echo e(Illuminate\Support\Js::from($voucherJsonList)); ?>,
            targetBerakhirTs: <?php echo e($unggulan && $unggulan->berlaku_sampai ? $unggulan->berlaku_sampai->timestamp * 1000 : 'null'); ?>,
            hari: '00',
            jam: '04',
            menit: '32',
            detik: '14',
            init() {
                this.hitungMundur();
                setInterval(() => this.hitungMundur(), 1000);
            },
            hitungMundur() {
                const now = Date.now();
                let akhirMs = this.targetBerakhirTs;
                if (!akhirMs) {
                    const akhir = new Date();
                    akhir.setHours(23, 59, 59, 999);
                    akhirMs = akhir.getTime();
                }
                const diff = Math.max(0, Math.floor((akhirMs - now) / 1000));
                const d = Math.floor(diff / 86400);
                this.hari = d > 0 ? String(d) + 'h ' : '';
                this.jam = String(Math.floor((diff % 86400) / 3600)).padStart(2, '0');
                this.menit = String(Math.floor((diff % 3600) / 60)).padStart(2, '0');
                this.detik = String(diff % 60).padStart(2, '0');
            },
            get vouchersTersaring() {
                const kata = this.cari.trim().toLowerCase();
                const hasil = this.vouchers.filter(v => {
                    const cocokTipe = this.tipe === 'semua'
                        || (this.tipe === 'persen' && v.tipe_potongan === 'persen')
                        || (this.tipe === 'nominal' && v.tipe_potongan !== 'persen')
                        || (this.tipe === 'poin' && v.harga_tukar_poin > 0);
                    const cocokCari = kata === '' || v.search_text.includes(kata);
                    return cocokTipe && cocokCari;
                });

                if (this.urut === 'min_rendah') {
                    return hasil.slice().sort((a, b) => a.min_belanja - b.min_belanja);
                }
                if (this.urut === 'berakhir_cepat') {
                    return hasil.slice().sort((a, b) => a.berlaku_ts - b.berlaku_ts);
                }
                return hasil.slice().sort((a, b) => b.nilai_efektif - a.nilai_efektif);
            },
            salinKode(kode) {
                navigator.clipboard?.writeText(kode);
                this.$dispatch('toast', { pesan: 'Kode promo ' + kode + ' disalin ke papan klip!', tipe: 'sukses' });
            }
        }"
        class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10 sm:py-12 space-y-10"
    >
        <!-- Breadcrumb & Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="space-y-2">
                <nav class="sembada-hero-enter flex items-center gap-2 text-[11px] font-semibold uppercase tracking-wider text-[#9E9389]">
                    <a href="<?php echo e(route('beranda')); ?>" class="hover:text-[#1F1A16] transition">Beranda</a>
                    <span>/</span>
                    <span class="text-[#78533B]">Promo &amp; Voucher Kafe</span>
                </nav>
                <h1 class="sembada-hero-enter sembada-hero-delay-1 font-serif text-3xl sm:text-5xl font-bold text-[#1F1A16]">Promo &amp; Diskon Spesial</h1>
                <p class="sembada-hero-enter sembada-hero-delay-2 text-xs sm:text-sm text-[#786E65] max-w-xl">
                    Nikmati seduhan kopi artisan dan hidangan favorit dengan penawaran voucher terbaik minggu ini.
                </p>
            </div>

            <div class="sembada-hero-enter sembada-hero-delay-2 inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-[#EFEAE2] text-xs font-bold text-[#1F1A16] shadow-sm shrink-0 self-start md:self-auto">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Voucher Aktif: <?php echo e($daftarVoucher->count()); ?> Penawaran &bull; Diperbarui Hari Ini</span>
            </div>
        </div>

        <!-- Spotlight Hero Promo Banner (Warm Caramel Gradient matching PDF 5) -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unggulan): ?>
            <div class="sembada-reveal reveal-scale rounded-3xl bg-gradient-to-br from-[#5B3B28] via-[#7A543B] to-[#A47B58] text-[#FAF7F2] p-7 sm:p-10 shadow-xl relative overflow-hidden grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <div class="absolute -right-12 -bottom-16 w-72 h-72 rounded-full bg-white/5 pointer-events-none"></div>
                <div class="lg:col-span-8 space-y-3.5 relative z-10">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-block px-3 py-1 rounded-full bg-white/15 backdrop-blur-sm text-white text-[10px] font-bold uppercase tracking-wider">
                            Promo Paling Populer Pekan Ini
                        </span>
                        <span class="inline-block px-3 py-1 rounded-full bg-white text-[#5B3B28] text-[10px] font-extrabold uppercase tracking-wider shadow-sm">
                            <?php echo e($unggulan->tipe_potongan === 'persen' ? 'Diskon ' . $unggulan->nilai_potongan . '%' : 'Potongan ' . format_rupiah($unggulan->nilai_potongan)); ?>

                        </span>
                    </div>

                    <h2 class="font-serif text-2xl sm:text-4xl font-bold text-white leading-tight"><?php echo e($unggulan->nama); ?></h2>
                    <p class="text-xs sm:text-sm text-[#EFE6DC] max-w-2xl leading-relaxed"><?php echo e($unggulan->deskripsi); ?></p>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-black/25 border border-white/15 text-xs font-medium text-white">
                            <span>Berakhir dalam:</span>
                            <strong class="font-mono tracking-wider" x-text="hari + jam + ':' + menit + ':' + detik">04:32:14</strong>
                        </span>

                        <span class="px-3.5 py-1.5 rounded-xl bg-white/15 border border-white/25 font-mono text-xs font-bold tracking-wider text-white">
                            KODE: <?php echo e($unggulan->kode); ?>

                        </span>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unggulan->min_belanja > 0): ?>
                            <span class="px-3.5 py-1.5 rounded-xl bg-white/10 border border-white/15 text-xs font-semibold text-[#FAF7F2]">
                                Min. Belanja <?php echo e(format_rupiah($unggulan->min_belanja)); ?>

                            </span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-3 justify-end relative z-10">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($unggulan->id, $voucherTerpakaiIds, true)): ?>
                            <div class="w-full rounded-xl bg-zinc-700/90 border border-zinc-500/60 text-zinc-200 px-6 py-3.5 text-xs font-bold shadow-md text-center flex items-center justify-center gap-2 cursor-not-allowed">
                                <span>Voucher Telah Digunakan</span>
                            </div>
                        <?php elseif(in_array($unggulan->id, $voucherDiklaimIds, true)): ?>
                            <div class="w-full rounded-xl bg-emerald-600/95 border border-emerald-300 text-white px-6 py-3.5 text-xs font-bold transition shadow-md text-center flex items-center justify-center gap-2">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Sudah Diklaim</span>
                            </div>
                            <a href="<?php echo e(route('pelanggan.katalog')); ?>" class="rounded-xl bg-[#221812]/80 hover:bg-[#221812] border border-white/20 text-white px-6 py-3 text-xs font-bold transition text-center shadow-sm">
                                Gunakan di Pesanan &rarr;
                            </a>
                        <?php else: ?>
                            <form method="POST" action="<?php echo e(route('pelanggan.promo.klaim', $unggulan)); ?>" @submit="salinKode('<?php echo e($unggulan->kode); ?>')">
                                <?php echo csrf_field(); ?>
                                <button
                                    type="submit"
                                    class="w-full rounded-xl bg-white text-[#221812] hover:bg-[#FAF7F2] px-6 py-3.5 text-xs font-bold transition shadow-md text-center cursor-pointer flex items-center justify-center gap-2"
                                >
                                    <span>Klaim Ke Akun</span>
                                </button>
                            </form>
                            <a href="<?php echo e(route('pelanggan.katalog')); ?>" class="rounded-xl bg-[#221812]/65 hover:bg-[#221812] border border-white/20 text-white px-6 py-3 text-xs font-bold transition text-center">
                                Lihat Menu &rarr;
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php else: ?>
                        <!-- Khusus Tamu (Guest): Wajib Login Dulu -->
                        <div class="space-y-2">
                            <a
                                href="<?php echo e(route('masuk')); ?>"
                                class="w-full rounded-xl bg-white text-[#221812] hover:bg-[#FAF7F2] px-6 py-3.5 text-xs font-bold transition shadow-md text-center flex items-center justify-center gap-2"
                            >
                                <svg class="w-4 h-4 text-[#78533B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                <span>Masuk untuk Klaim Promo</span>
                            </a>
                            <p class="text-[11px] text-[#EFE6DC]/90 text-center">
                                Khusus Member Sembada. Belum punya akun? <a href="<?php echo e(route('daftar')); ?>" class="font-bold underline text-white hover:text-amber-200">Daftar (+25 Poin)</a>
                            </p>
                        </div>
                        <a href="<?php echo e(route('pelanggan.katalog')); ?>" class="rounded-xl bg-[#221812]/65 hover:bg-[#221812] border border-white/20 text-white px-6 py-3 text-xs font-bold transition text-center">
                            Lihat Menu Kopi &rarr;
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Filter Tabs, Search & Working Live Sort Bar -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
                <button type="button" @click="tipe = 'semua'" :class="tipe === 'semua' ? 'bg-[#221812] text-white shadow-sm' : 'bg-white border border-[#EFEAE2] text-[#6B6158] hover:text-[#1F1A16]'" class="px-4 py-2 rounded-full transition">
                    Semua Promo (<?php echo e($daftarVoucher->count()); ?>)
                </button>
                <button type="button" @click="tipe = 'persen'" :class="tipe === 'persen' ? 'bg-[#221812] text-white shadow-sm' : 'bg-white border border-[#EFEAE2] text-[#6B6158] hover:text-[#1F1A16]'" class="px-4 py-2 rounded-full transition">
                    Diskon Persen (<?php echo e($jumlahPersen); ?>)
                </button>
                <button type="button" @click="tipe = 'nominal'" :class="tipe === 'nominal' ? 'bg-[#221812] text-white shadow-sm' : 'bg-white border border-[#EFEAE2] text-[#6B6158] hover:text-[#1F1A16]'" class="px-4 py-2 rounded-full transition">
                    Potongan Rupiah (<?php echo e($jumlahNominal); ?>)
                </button>
                <button type="button" @click="tipe = 'poin'" :class="tipe === 'poin' ? 'bg-[#221812] text-white shadow-sm' : 'bg-white border border-[#EFEAE2] text-[#6B6158] hover:text-[#1F1A16]'" class="px-4 py-2 rounded-full transition">
                    Member Sembada Club (<?php echo e($jumlahPoin); ?>)
                </button>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                <div class="relative sm:w-56">
                    <input
                        type="text"
                        x-model="cari"
                        placeholder="Cari nama atau kode promo..."
                        class="w-full rounded-xl border border-[#EFEAE2] bg-white pl-9 pr-4 py-2.5 text-xs text-[#1F1A16] focus:border-[#78533B] focus:outline-none shadow-sm"
                    >
                    <svg class="w-4 h-4 text-[#9E9389] absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>

                <div class="relative" x-data="{ openUrut: false }" @click.outside="openUrut = false">
                    <button
                        type="button"
                        @click="openUrut = !openUrut"
                        aria-label="Urutkan voucher promo"
                        class="inline-flex items-center justify-between gap-2.5 rounded-xl border border-[#EFEAE2] bg-white px-3.5 py-2.5 text-xs font-semibold text-[#1F1A16] hover:border-[#78533B]/40 focus:border-[#78533B] focus:outline-none transition cursor-pointer shadow-sm min-w-[175px]"
                    >
                        <span x-text="{
                            'menguntungkan': 'Paling Menguntungkan',
                            'min_rendah': 'Minimum Belanja Terendah',
                            'berakhir_cepat': 'Masa Berlaku Tercepat'
                        }[urut] || 'Paling Menguntungkan'"></span>
                        <svg
                            class="w-3.5 h-3.5 text-[#9E9389] transition-transform duration-200"
                            :class="openUrut ? 'rotate-180 text-[#78533B]' : ''"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div
                        x-show="openUrut"
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                        x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                        class="absolute right-0 top-full mt-1.5 z-50 w-56 rounded-2xl bg-white border border-[#EFEAE2] p-1.5 shadow-[0_12px_32px_rgba(31,26,22,0.14)] space-y-0.5"
                    >
                        <template x-for="(label, key) in {
                            'menguntungkan': 'Paling Menguntungkan',
                            'min_rendah': 'Minimum Belanja Terendah',
                            'berakhir_cepat': 'Masa Berlaku Tercepat'
                        }" :key="key">
                            <button
                                type="button"
                                @click="urut = key; openUrut = false"
                                class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium transition cursor-pointer text-left"
                                :class="urut === key ? 'bg-[#78533B]/10 text-[#78533B] font-bold' : 'text-[#2C221B] hover:bg-[#FAF7F2] hover:text-[#1F1A16]'"
                            >
                                <span x-text="label"></span>
                                <svg
                                    x-show="urut === key"
                                    class="w-3.5 h-3.5 text-[#78533B]"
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

        <!-- Promo Cards Grid (3-Column Clean Crafted Voucher Cards) -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($daftarVoucher->isEmpty()): ?>
            <div class="bg-white rounded-3xl border border-[#EFEAE2] p-6 sm:p-12 text-center text-xs text-[#786E65]">
                Saat ini belum ada promo aktif tersedia. Pantau halaman ini atau cek akun Member Sembada Anda.
            </div>
        <?php else: ?>
            <div class="sembada-reveal grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                <template x-for="v in vouchersTersaring" :key="v.id">
                    <div class="bg-white rounded-2xl border border-[#EFEAE2] p-6 shadow-[0_4px_20px_rgba(29,21,16,0.03)] flex flex-col justify-between space-y-5 hover:border-[#8C5A3C]/50 transition">
                        <div class="space-y-4">
                            <!-- Card Top Header: Tag Pill & Quota -->
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span
                                        class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider"
                                        :class="v.tipe_potongan === 'persen' ? 'bg-rose-50 text-rose-700' : 'bg-[#F5F2EB] text-[#6B6158]'"
                                        x-text="v.tag_label"
                                    ></span>
                                    <template x-if="v.member_tag_label">
                                        <span
                                            class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-amber-50 text-amber-800"
                                            x-text="v.member_tag_label"
                                        ></span>
                                    </template>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                                        <template x-if="v.sudah_digunakan">
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-zinc-100 border border-zinc-300 text-zinc-600 flex items-center gap-1">
                                                <span>Voucher Telah Digunakan</span>
                                            </span>
                                        </template>
                                        <template x-if="!v.sudah_digunakan && v.sudah_diklaim">
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-emerald-100 border border-emerald-300 text-emerald-800 flex items-center gap-1">
                                                <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                <span>Sudah Diklaim</span>
                                            </span>
                                        </template>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <span class="text-[10px] font-mono font-bold tracking-wider text-[#B4A79B]" x-text="'KUOTA ' + v.sisa_kuota"></span>
                            </div>

                            <!-- Title & Description -->
                            <div>
                                <h3 class="font-bold text-lg text-[#1F1A16] leading-snug" x-text="v.nama"></h3>
                                <p class="text-xs text-[#786E65] leading-relaxed mt-1.5" x-text="v.deskripsi"></p>
                            </div>
                        </div>

                        <!-- Card Bottom Metadata & Actions -->
                        <div class="space-y-4">
                            <div class="pt-3 border-t border-dashed border-[#EFEAE2] flex items-center justify-between text-[11px] text-[#786E65]">
                                <span x-text="v.berlaku_label"></span>

                                <span class="font-bold text-[#1F1A16]" x-text="v.harga_tukar_poin > 0 ? ('Biaya: ' + v.harga_tukar_poin + ' Poin') : v.min_belanja_fmt"></span>
                            </div>

                            <div class="flex items-center gap-2">
                                <div class="flex-1 rounded-xl border border-dashed border-[#DCD4C8] bg-[#FAF7F2] px-3 py-2 flex items-center justify-between gap-2 min-w-0">
                                    <span class="font-mono text-xs font-extrabold text-[#1F1A16] truncate" x-text="v.kode"></span>
                                    <button
                                        type="button"
                                        @click="salinKode(v.kode)"
                                        class="inline-flex items-center gap-1 text-[11px] font-bold text-[#78533B] hover:text-[#221812] shrink-0 cursor-pointer"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        <span>Salin</span>
                                    </button>
                                </div>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                                    <template x-if="v.sudah_digunakan">
                                        <div class="px-3.5 py-2 rounded-xl bg-zinc-100 border border-zinc-300 text-zinc-500 text-xs font-bold flex items-center gap-1.5 shrink-0 cursor-not-allowed">
                                            <span>Voucher Telah Digunakan</span>
                                        </div>
                                    </template>

                                    <template x-if="!v.sudah_digunakan && v.sudah_diklaim">
                                        <div class="px-3.5 py-2 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-800 text-xs font-bold flex items-center gap-1.5 shrink-0 shadow-sm">
                                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                            <span>Sudah Diklaim</span>
                                        </div>
                                    </template>

                                    <template x-if="!v.sudah_digunakan && !v.sudah_diklaim">
                                        <div class="shrink-0">
                                            <template x-if="v.harga_tukar_poin > 0">
                                                <a href="<?php echo e(route('akun.voucher')); ?>" class="px-4 py-2.5 rounded-xl bg-[#221812] hover:bg-[#78533B] text-white text-xs font-bold transition shrink-0 block">
                                                    Tukar Poin
                                                </a>
                                            </template>

                                            <template x-if="v.harga_tukar_poin === 0">
                                                <form method="POST" :action="v.klaim_url">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#78533B] hover:bg-[#5E3E2A] text-white text-xs font-bold transition shrink-0 cursor-pointer shadow-sm">
                                                        <span>Klaim Voucher</span>
                                                    </button>
                                                </form>
                                            </template>
                                        </div>
                                    </template>
                                <?php else: ?>
                                    <div class="shrink-0">
                                        <a href="<?php echo e(route('masuk')); ?>" class="px-3.5 py-2.5 rounded-xl bg-[#221812] hover:bg-[#78533B] text-white text-xs font-bold transition shrink-0 flex items-center gap-1.5 shadow-sm">
                                            <svg class="w-3.5 h-3.5 text-[#C5A880]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                            <span>Masuk untuk Klaim</span>
                                        </a>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <div x-show="vouchersTersaring.length === 0" style="display:none;" class="bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-10 text-center text-xs text-[#786E65]">
                Tidak ada voucher promo yang cocok dengan filter atau kata pencarian Anda.
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- 2-Column Utility Section: Secret Voucher Form + Stamp Loyalty Card (Matches PDF 5) -->
        <div class="sembada-reveal grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <!-- Left: Secret Voucher Input Form -->
            <div class="lg:col-span-6 bg-white rounded-3xl border border-[#EFEAE2] p-6 sm:p-8 shadow-[0_4px_20px_rgba(29,21,16,0.03)] flex flex-col justify-between space-y-5">
                <div class="space-y-2.5">
                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#8C5A3C] block">Kupon &amp; Hadiah</span>
                    <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#1F1A16]">Punya Kode Voucher Rahasia?</h2>
                    <p class="text-xs text-[#786E65] leading-relaxed">
                        Masukkan kupon event kemitraan, kartu hadiah roastery, atau voucher fisik kasir di sini.
                    </p>
                </div>

                <form method="POST" action="<?php echo e(route('pelanggan.promo.terapkan')); ?>" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <?php echo csrf_field(); ?>
                    <input
                        type="text"
                        name="kode_voucher"
                        value="<?php echo e(old('kode_voucher')); ?>"
                        required
                        placeholder="CONTOH: ROASTERY2026..."
                        class="flex-1 rounded-xl border border-[#E5DDD2] bg-[#FAF7F2]/60 focus:bg-white px-4 py-3 text-xs font-mono uppercase text-[#1F1A16] placeholder-[#A69B91] focus:border-[#78533B] focus:outline-none"
                    >
                    <button type="submit" class="rounded-xl bg-[#78533B] hover:bg-[#5E3E2A] text-white px-6 py-3 text-xs font-bold transition shadow-sm shrink-0">
                        Terapkan Voucher
                    </button>
                </form>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->guest()): ?>
                    <p class="text-[11px] text-[#8C7A6B] flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Khusus Member Sembada. Tamu silakan <a href="<?php echo e(route('masuk')); ?>" class="font-bold underline text-[#78533B]">Masuk</a> atau <a href="<?php echo e(route('daftar')); ?>" class="font-bold underline text-[#78533B]">Daftar Member</a> untuk klaim kupon.</span>
                    </p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Right: Stamp Loyalty Progress Card -->
            <div class="lg:col-span-6 bg-[#F5EFE6] rounded-3xl border border-[#E6DDD0] p-6 sm:p-8 flex flex-col justify-between space-y-5">
                <div class="space-y-2.5">
                    <div class="flex items-center justify-between gap-2 text-xs">
                        <span class="px-2.5 py-1 rounded-md bg-white border border-[#E6DDD0] text-[#78533B] text-[10px] font-extrabold uppercase tracking-wider">
                            Loyalty Program
                        </span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                            <span class="text-[#786E65]">Level: <strong class="text-[#1F1A16]"><?php echo e($tierDisplay); ?></strong></span>
                        <?php else: ?>
                            <span class="text-amber-800 font-semibold bg-amber-100/70 px-2.5 py-0.5 rounded-full text-[10px]">Belum Masuk Akun</span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#1F1A16]">Kumpulkan 10 Stamp untuk Kopi Gratis!</h2>
                    <p class="text-xs text-[#6B6158] leading-relaxed">
                        Setiap pembelian manual brew atau signature drinks bernilai 1 stamp. Tukarkan stamp dengan voucher diskon eksklusif.
                    </p>
                </div>

                <div class="space-y-4">
                    <div class="bg-white rounded-2xl border border-[#E8DFD3] p-4 space-y-2.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-semibold text-[#5E544C]">Progres Stamp Kopi Anda</span>
                            <span class="font-extrabold text-[#1F1A16]"><?php echo e($stampSaatIni); ?> / 10 Stamp</span>
                        </div>
                        <div class="w-full h-2.5 rounded-full bg-[#EFEAE2] overflow-hidden">
                            <div class="h-full bg-[#78533B] rounded-full transition-all duration-500" style="width: <?php echo e(min(100, $stampSaatIni * 10)); ?>%"></div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3 text-xs">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                            <span class="text-[#6B6158]">
                                <?php echo e($stampSaatIni < 10 ? (10 - $stampSaatIni) . ' stamp lagi untuk 1 Japanese Drip gratis' : '10 stamp terkumpul! Siap ditukar di gerai Sembada'); ?>

                            </span>
                            <a href="<?php echo e(route('akun.voucher')); ?>" class="px-4 py-2 rounded-full bg-white border border-[#E2D9CB] hover:border-[#78533B] text-[#1F1A16] font-bold transition shrink-0 shadow-sm">
                                Buka Kartu Poin &rsaquo;
                            </a>
                        <?php else: ?>
                            <span class="text-[#6B6158]">
                                Daftar akun Member untuk mulai kumpulkan stamp kopi.
                            </span>
                            <a href="<?php echo e(route('daftar')); ?>" class="px-4 py-2 rounded-full bg-[#78533B] hover:bg-[#5E3E2A] text-white font-bold transition shrink-0 shadow-sm">
                                Daftar Member (+25 Poin) &rarr;
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Terms Card (2x2 Sub-Cards Matching PDF 5) -->
        <div class="bg-white rounded-3xl border border-[#EFEAE2] p-6 sm:p-8 shadow-[0_4px_20px_rgba(29,21,16,0.03)] space-y-5">
            <div>
                <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#1F1A16]">Syarat &amp; Ketentuan Penggunaan Voucher</h2>
                <p class="text-xs text-[#786E65] mt-1">Harap baca ketentuan berikut sebelum menggunakan voucher pada transaksi kasir atau pesanan aplikasi.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div class="rounded-2xl bg-[#FBF8F3] border border-[#EFEAE2] p-5 space-y-1.5">
                    <h3 class="font-bold text-[#1F1A16]">1. Kebijakan Penggabungan Promo</h3>
                    <p class="text-[#6B6158] leading-relaxed">Setiap transaksi hanya dapat menggunakan 1 (satu) kode voucher kupon, kecuali jika dinyatakan dapat digabung dengan promo Gratis Ongkir.</p>
                </div>

                <div class="rounded-2xl bg-[#FBF8F3] border border-[#EFEAE2] p-5 space-y-1.5">
                    <h3 class="font-bold text-[#1F1A16]">2. Masa Berlaku &amp; Kuota Harian</h3>
                    <p class="text-[#6B6158] leading-relaxed">Setiap kupon memiliki masa kedaluwarsa dan kuota harian. Kupon yang habis kuota akan otomatis dinonaktifkan pada pukul 24.00 WIB.</p>
                </div>

                <div class="rounded-2xl bg-[#FBF8F3] border border-[#EFEAE2] p-5 space-y-1.5">
                    <h3 class="font-bold text-[#1F1A16]">3. Pembatalan &amp; Pengembalian Dana</h3>
                    <p class="text-[#6B6158] leading-relaxed">Jika transaksi dibatalkan oleh pihak kafe karena persediaan biji kopi habis, voucher akan dikembalikan ke dompet akun Anda dalam waktu 15 menit.</p>
                </div>

                <div class="rounded-2xl bg-[#FBF8F3] border border-[#EFEAE2] p-5 space-y-1.5">
                    <h3 class="font-bold text-[#1F1A16]">4. Bantuan &amp; Layanan Pengaduan</h3>
                    <p class="text-[#6B6158] leading-relaxed">
                        Mengalami kendala saat menerapkan voucher? Hubungi Tim Barista kami via <a href="<?php echo e(route('pelanggan.bantuan')); ?>" class="font-bold text-[#78533B] hover:underline">Pusat Bantuan</a> atau WhatsApp Kedai pada jam operasional 13.00 - 23.00 WIB.
                    </p>
                </div>
            </div>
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
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/pelanggan/konten/promo.blade.php ENDPATH**/ ?>