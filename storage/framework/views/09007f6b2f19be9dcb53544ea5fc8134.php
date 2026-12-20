<?php
    $user = $user ?? auth()->user()->load('member');
    $kartuTersimpan = $daftarMetode->where('jenis', 'kartu_tersimpan');
    $ewalletTersimpan = $daftarMetode->where('jenis', 'ewallet_tersimpan');
    $batasHarianEwallet = $batasHarianEwallet ?? [];

    $slotDompetBaku = [
        [
            'key' => 'gopay',
            'label' => 'GoPay / GoPay Coins',
            'defaultProvider' => 'GoPay',
            'keywords' => ['gopay'],
            'sub_connected' => 'Saldo Terhubung • Siap untuk Dine-in QR & Kasir Bar',
            'badge_type' => 'gopay',
        ],
        [
            'key' => 'shopeepay',
            'label' => 'ShopeePay',
            'defaultProvider' => 'ShopeePay',
            'keywords' => ['shopee'],
            'sub_connected' => 'Autodebit Siap • Pembayaran Instan',
            'badge_type' => 'shopeepay',
        ],
        [
            'key' => 'ovo',
            'label' => 'OVO ID',
            'defaultProvider' => 'OVO ID',
            'keywords' => ['ovo'],
            'sub_connected' => 'OVO Cash & Points Terhubung',
            'badge_type' => 'ovo',
        ],
    ];

    $matchedWalletIds = [];
    foreach ($slotDompetBaku as $idx => $slot) {
        $match = $ewalletTersimpan->first(function ($item) use ($slot) {
            $prov = strtolower((string) $item->provider);
            foreach ($slot['keywords'] as $kw) {
                if (str_contains($prov, $kw)) {
                    return true;
                }
            }
            return false;
        });
        $slotDompetBaku[$idx]['record'] = $match;
        if ($match) {
            $matchedWalletIds[] = $match->id;
        }
    }

    $ewalletTambahan = $ewalletTersimpan->reject(fn ($item) => in_array($item->id, $matchedWalletIds, true));

    $teleponBersih = preg_replace('/\D+/', '', (string) ($user->telepon ?? ''));
    if ($teleponBersih === '') {
        $teleponBersih = '081234567890';
    } elseif (str_starts_with($teleponBersih, '62')) {
        $teleponBersih = '0' . substr($teleponBersih, 2);
    }
    $kodeVaOtomatis = '80777-' . $teleponBersih;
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
            modalTambah: false,
            jenisBaru: 'kartu_tersimpan',
            providerBaru: '',
            nomorBaru: '',
            modalEdit: false,
            editAction: '',
            editProvider: '',
            editNama: '',
            editBulan: '',
            editTahun: '',
            modalBatas: false,
            batasKey: 'gopay',
            batasLabel: 'GoPay / GoPay Coins',
            batasNominal: 500000,
            bukaHubungkan(providerDefault) {
                this.jenisBaru = 'ewallet_tersimpan';
                this.providerBaru = providerDefault;
                this.nomorBaru = '';
                this.modalTambah = true;
            },
            bukaTambahBaru() {
                this.jenisBaru = 'kartu_tersimpan';
                this.providerBaru = '';
                this.nomorBaru = '';
                this.modalTambah = true;
            },
            bukaEditKartu(url, provider, nama, bulan, tahun) {
                this.editAction = url;
                this.editProvider = provider;
                this.editNama = nama;
                this.editBulan = bulan;
                this.editTahun = tahun;
                this.modalEdit = true;
            },
            bukaBatasHarian(key, label, nominalSekarang) {
                this.batasKey = key;
                this.batasLabel = label;
                this.batasNominal = nominalSekarang ?? 500000;
                this.modalBatas = true;
            }
        }"
        class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 sm:py-10"
    >
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs text-[#786E65] mb-5">
            <a href="<?php echo e(route('beranda')); ?>" class="hover:text-[#1F1A16] transition">Beranda</a>
            <span>&rsaquo;</span>
            <a href="<?php echo e(route('akun.profil')); ?>" class="hover:text-[#1F1A16] transition">Akun Saya</a>
            <span>&rsaquo;</span>
            <span class="text-[#1F1A16] font-semibold">Metode Pembayaran</span>
        </nav>

        <!-- Page Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <span class="inline-block px-2.5 py-1 rounded-md bg-[#EFE5D8] text-[#78533B] text-[10px] font-bold uppercase tracking-[0.14em]">
                    Privilese Kopi Sembada
                </span>
                <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#1F1A16] mt-2">Metode Pembayaran Tersimpan</h1>
                <p class="text-xs sm:text-sm text-[#786E65] mt-1.5 max-w-2xl">
                    Kelola dompet instan, kartu, dan akun perbankan untuk transaksi cepat di kasir kedai, dine-in QR, maupun pemesanan biji kopi online.
                </p>
            </div>
            <button
                type="button"
                @click="bukaTambahBaru()"
                class="inline-flex items-center gap-2 rounded-full bg-[#221812] hover:bg-[#78533B] text-white px-5 py-2.5 text-xs font-bold transition shadow-sm shrink-0 self-start md:self-auto"
            >
                <span>+</span>
                <span>Tambah Metode Baru</span>
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Sidebar -->
            <div class="lg:col-span-4">
                <?php if (isset($component)) { $__componentOriginala898a2a4205a77e80d1fc6cc85ee5338 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala898a2a4205a77e80d1fc6cc85ee5338 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sidebar-akun','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sidebar-akun'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala898a2a4205a77e80d1fc6cc85ee5338)): ?>
<?php $attributes = $__attributesOriginala898a2a4205a77e80d1fc6cc85ee5338; ?>
<?php unset($__attributesOriginala898a2a4205a77e80d1fc6cc85ee5338); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala898a2a4205a77e80d1fc6cc85ee5338)): ?>
<?php $component = $__componentOriginala898a2a4205a77e80d1fc6cc85ee5338; ?>
<?php unset($__componentOriginala898a2a4205a77e80d1fc6cc85ee5338); ?>
<?php endif; ?>
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-8 space-y-6">
                <!-- 1. Dompet Digital & QRIS Terhubung -->
                <div class="bg-white rounded-2xl border border-[#EFEAE2] p-6 space-y-4 shadow-[0_4px_24px_rgba(29,21,16,0.03)]">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-base font-bold text-[#1F1A16]">Dompet Digital &amp; QRIS Terhubung</h2>
                        <span class="text-[11px] font-semibold text-[#786E65]"><?php echo e(count($slotDompetBaku) + $ewalletTambahan->count()); ?> Penyedia Tersedia</span>
                    </div>

                    <div class="space-y-3">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $slotDompetBaku; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $rec = $slot['record'];
                                $batas = (int) ($batasHarianEwallet[$slot['key']] ?? 500000);
                            ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rec): ?>
                                <div class="rounded-xl border <?php echo e($rec->utama ? 'border-[#E6D6C3] bg-[#FDF9F3]' : 'border-[#EFEAE2] bg-white'); ?> p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition">
                                    <div class="flex items-start gap-3.5">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($slot['badge_type'] === 'gopay'): ?>
                                            <div class="w-11 h-11 rounded-xl bg-[#00AED6] flex flex-col items-center justify-center shrink-0 text-white shadow-sm">
                                                <span class="font-extrabold text-xs tracking-wider leading-none">GP</span>
                                                <span class="text-[7px] font-semibold opacity-90 mt-0.5">Pay</span>
                                            </div>
                                        <?php elseif($slot['badge_type'] === 'shopeepay'): ?>
                                            <div class="w-11 h-11 rounded-xl bg-[#EE4D2D] flex flex-col items-center justify-center shrink-0 text-white shadow-sm">
                                                <span class="font-extrabold text-sm leading-none">S</span>
                                                <span class="text-[7px] font-semibold tracking-tight opacity-90 mt-0.5">Pay</span>
                                            </div>
                                        <?php else: ?>
                                            <div class="w-11 h-11 rounded-xl bg-[#4C3494] flex items-center justify-center shrink-0 text-white font-extrabold text-xs tracking-wider shadow-sm">
                                                OVO
                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                        <div class="space-y-1">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <h3 class="font-bold text-sm text-[#1F1A16]"><?php echo e($slot['label']); ?></h3>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rec->utama): ?>
                                                    <span class="px-2.5 py-0.5 rounded-full bg-[#EFE4D6] text-[#78533B] text-[10px] font-bold">
                                                        One-Click Utama
                                                    </span>
                                                <?php else: ?>
                                                    <span class="px-2.5 py-0.5 rounded-full bg-[#F3EFE9] text-[#5E544C] text-[10px] font-bold">
                                                        Terhubung
                                                    </span>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>

                                            <p class="text-xs text-[#786E65]">
                                                <span class="font-mono"><?php echo e($rec->masked_number); ?></span>
                                                &bull;
                                                <strong class="text-[#1F1A16]">
                                                    Batas Harian: <?php echo e($batas > 0 ? format_rupiah($batas) : 'Tanpa Batas'); ?>

                                                </strong>
                                            </p>

                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rec->utama): ?>
                                                <p class="text-[11px] text-emerald-700 font-medium">
                                                    Siap digunakan untuk Dine-in QR &amp; Kasir Bar
                                                </p>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2 text-xs shrink-0">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$rec->utama): ?>
                                            <form method="POST" action="<?php echo e(route('akun.pembayaran.utama', $rec)); ?>">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PATCH'); ?>
                                                <button type="submit" class="px-3.5 py-2 rounded-full border border-[#DCD4C8] bg-white hover:border-[#78533B] text-[#1F1A16] font-semibold transition">
                                                    Jadikan Utama
                                                </button>
                                            </form>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                        <button
                                            type="button"
                                            @click="bukaBatasHarian('<?php echo e($slot['key']); ?>', '<?php echo e($slot['label']); ?>', <?php echo e($batas); ?>)"
                                            class="px-3.5 py-2 rounded-full border border-[#DCD4C8] bg-white hover:border-[#78533B] text-[#1F1A16] font-semibold transition"
                                        >
                                            Atur Batas Harian
                                        </button>

                                        <form method="POST" action="<?php echo e(route('akun.pembayaran.hapus', $rec)); ?>" onsubmit="return confirm('Putuskan koneksi <?php echo e($slot['label']); ?> dari akun Sembada Anda?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="px-3 py-2 text-rose-600 hover:text-rose-800 font-semibold transition">
                                                Putuskan
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            <?php else: ?>
                                <!-- Unlinked Wallet Row -->
                                <div class="rounded-xl border border-dashed border-[#DCD4C8] bg-[#FAF7F2]/60 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div class="flex items-center gap-3.5">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($slot['badge_type'] === 'gopay'): ?>
                                            <div class="w-11 h-11 rounded-xl bg-[#00AED6]/90 flex flex-col items-center justify-center shrink-0 text-white">
                                                <span class="font-extrabold text-xs tracking-wider leading-none">GP</span>
                                                <span class="text-[7px] font-semibold opacity-90 mt-0.5">Pay</span>
                                            </div>
                                        <?php elseif($slot['badge_type'] === 'shopeepay'): ?>
                                            <div class="w-11 h-11 rounded-xl bg-[#EE4D2D]/90 flex flex-col items-center justify-center shrink-0 text-white">
                                                <span class="font-extrabold text-sm leading-none">S</span>
                                                <span class="text-[7px] font-semibold tracking-tight opacity-90 mt-0.5">Pay</span>
                                            </div>
                                        <?php else: ?>
                                            <div class="w-11 h-11 rounded-xl bg-[#4C3494] flex items-center justify-center shrink-0 text-white font-extrabold text-xs tracking-wider">
                                                OVO
                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                        <div>
                                            <h3 class="font-bold text-sm text-[#1F1A16]"><?php echo e($slot['label']); ?></h3>
                                            <p class="text-xs text-[#786E65] mt-0.5">Belum terhubung ke akun Sembada Anda</p>
                                        </div>
                                    </div>

                                    <button
                                        type="button"
                                        @click="bukaHubungkan('<?php echo e($slot['defaultProvider']); ?>')"
                                        class="px-4 py-2 rounded-full border border-[#DCD4C8] bg-white hover:border-[#78533B] text-xs font-bold text-[#1F1A16] transition shadow-sm shrink-0"
                                    >
                                        Hubungkan
                                    </button>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $ewalletTambahan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ew): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $customKey = Str::slug((string) $ew->provider);
                                $customBatas = (int) ($batasHarianEwallet[$customKey] ?? 500000);
                            ?>
                            <div class="rounded-xl border <?php echo e($ew->utama ? 'border-[#E6D6C3] bg-[#FDF9F3]' : 'border-[#EFEAE2] bg-white'); ?> p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-start gap-3.5">
                                    <div class="w-11 h-11 rounded-xl bg-[#221812] flex items-center justify-center shrink-0 text-[#FAF7F2] font-bold text-xs uppercase">
                                        <?php echo e(strtoupper(substr((string) $ew->provider, 0, 3))); ?>

                                    </div>
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2">
                                            <h3 class="font-bold text-sm text-[#1F1A16]"><?php echo e($ew->provider); ?></h3>
                                            <span class="px-2.5 py-0.5 rounded-full <?php echo e($ew->utama ? 'bg-[#EFE4D6] text-[#78533B]' : 'bg-[#F3EFE9] text-[#5E544C]'); ?> text-[10px] font-bold">
                                                <?php echo e($ew->utama ? 'One-Click Utama' : 'Terhubung'); ?>

                                            </span>
                                        </div>
                                        <p class="text-xs text-[#786E65] font-mono"><?php echo e($ew->masked_number); ?> &bull; <?php echo e($ew->nama_pemegang); ?></p>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$ew->utama): ?>
                                        <form method="POST" action="<?php echo e(route('akun.pembayaran.utama', $ew)); ?>">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <button type="submit" class="px-3.5 py-2 rounded-full border border-[#DCD4C8] bg-white hover:border-[#78533B] text-[#1F1A16] font-semibold transition">
                                                Jadikan Utama
                                            </button>
                                        </form>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <button type="button" @click="bukaBatasHarian('<?php echo e($customKey); ?>', '<?php echo e($ew->provider); ?>', <?php echo e($customBatas); ?>)" class="px-3.5 py-2 rounded-full border border-[#DCD4C8] bg-white hover:border-[#78533B] text-[#1F1A16] font-semibold transition">
                                        Atur Batas Harian
                                    </button>
                                    <form method="POST" action="<?php echo e(route('akun.pembayaran.hapus', $ew)); ?>" onsubmit="return confirm('Putuskan token <?php echo e($ew->provider); ?>?');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="px-3 py-2 text-rose-600 hover:text-rose-800 font-semibold transition">Putuskan</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <!-- 2. Kartu Debit & Kredit -->
                <div class="bg-white rounded-2xl border border-[#EFEAE2] p-6 space-y-4 shadow-[0_4px_24px_rgba(29,21,16,0.03)]">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-base font-bold text-[#1F1A16]">Kartu Debit &amp; Kredit</h2>
                        <span class="text-[11px] font-semibold text-[#786E65]">3D Secure Terenkripsi</span>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kartuTersimpan->isEmpty()): ?>
                        <div class="rounded-xl border border-dashed border-[#DCD5CC] bg-[#FAF7F2]/60 p-6 text-center text-xs text-[#786E65]">
                            Belum ada token kartu tersimpan. Klik <strong>+ Tambah Metode Baru</strong> untuk mendaftarkan token kartu Debit/Kredit Anda.
                        </div>
                    <?php else: ?>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $kartuTersimpan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $isVisa = str_contains(strtolower((string) $k->provider), 'visa');
                                ?>
                                <div class="rounded-2xl <?php echo e($k->utama ? 'bg-gradient-to-br from-[#2B1D14] via-[#1C140F] to-[#110C09] text-[#FAF7F2] shadow-lg' : 'bg-[#FCFAF7] border border-[#E6DFD5] text-[#1F1A16]'); ?> p-5 flex flex-col justify-between space-y-5 relative overflow-hidden">
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-2.5">
                                            <!-- EMV Chip Vector -->
                                            <span class="w-8 h-6 rounded-md <?php echo e($k->utama ? 'bg-white/15 border border-white/20 text-[#D5B588]' : 'bg-[#EFEAE2] border border-[#DCD4C8] text-[#8C5A3C]'); ?> flex items-center justify-center">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2" stroke-width="1.6"/><path d="M9 5v14M15 5v14M3 12h6M15 12h6" stroke-width="1.2"/></svg>
                                            </span>
                                            <span class="text-[10px] font-bold uppercase tracking-widest <?php echo e($k->utama ? 'text-[#D5B588]' : 'text-[#8C5A3C]'); ?>">
                                                <?php echo e($k->utama ? 'PLATINUM DEBIT' : 'SIGNATURE CARD'); ?>

                                            </span>
                                        </div>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($k->utama): ?>
                                            <span class="px-2.5 py-0.5 rounded-full bg-white/15 text-[#FAF7F2] text-[10px] font-bold">
                                                Kartu Utama
                                            </span>
                                        <?php else: ?>
                                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#9E9389]">
                                                <?php echo e($isVisa ? 'VISA' : 'CARD'); ?>

                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>

                                    <div>
                                        <p class="font-mono text-lg font-extrabold tracking-[0.14em]"><?php echo e($k->masked_number); ?></p>
                                        <div class="flex items-center justify-between text-[11px] mt-1.5 <?php echo e($k->utama ? 'text-[#D8CFC6]' : 'text-[#786E65]'); ?>">
                                            <span class="truncate pr-2"><?php echo e($k->provider); ?></span>
                                            <span class="font-mono shrink-0">EXP: <?php echo e($k->bulan_kedaluwarsa); ?>/<?php echo e(substr((string) $k->tahun_kedaluwarsa, -2)); ?></span>
                                        </div>
                                    </div>

                                    <div class="pt-3 border-t <?php echo e($k->utama ? 'border-white/10' : 'border-[#EFEAE2]'); ?> flex items-center justify-between gap-2 text-xs">
                                        <span class="font-bold uppercase tracking-wide text-[11px] truncate"><?php echo e($k->nama_pemegang); ?></span>

                                        <div class="flex items-center gap-2 shrink-0 text-[11px]">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$k->utama): ?>
                                                <form method="POST" action="<?php echo e(route('akun.pembayaran.utama', $k)); ?>">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('PATCH'); ?>
                                                    <button type="submit" class="font-bold text-[#78533B] hover:underline">Jadikan Utama</button>
                                                </form>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                            <button
                                                type="button"
                                                @click="bukaEditKartu('<?php echo e(route('akun.pembayaran.perbarui', $k)); ?>', '<?php echo e(addslashes($k->provider)); ?>', '<?php echo e(addslashes($k->nama_pemegang)); ?>', '<?php echo e($k->bulan_kedaluwarsa); ?>', '<?php echo e($k->tahun_kedaluwarsa); ?>')"
                                                class="font-semibold <?php echo e($k->utama ? 'text-white/90 hover:text-white' : 'text-[#4A423B] hover:text-[#1F1A16]'); ?> hover:underline"
                                            >
                                                Ubah
                                            </button>

                                            <span class="opacity-30">&bull;</span>

                                            <form method="POST" action="<?php echo e(route('akun.pembayaran.hapus', $k)); ?>" onsubmit="return confirm('Hapus token kartu <?php echo e($k->provider); ?>?');">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="font-semibold <?php echo e($k->utama ? 'text-rose-300 hover:text-rose-200' : 'text-rose-600 hover:text-rose-800'); ?>">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <!-- 3. Rekening Bank & Virtual Account Favorit -->
                <div class="bg-white rounded-2xl border border-[#EFEAE2] p-6 space-y-4 shadow-[0_4px_24px_rgba(29,21,16,0.03)]">
                    <h2 class="text-base font-bold text-[#1F1A16]">Rekening Bank &amp; Virtual Account Favorit</h2>

                    <div class="rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/60 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-xl bg-[#10539B] flex flex-col items-center justify-center shrink-0 text-white shadow-sm">
                                <span class="font-extrabold text-[11px] tracking-wider leading-none">BCA</span>
                                <span class="text-[8px] font-medium opacity-85 mt-0.5">mobile</span>
                            </div>
                            <div>
                                <h3 class="font-bold text-sm text-[#1F1A16]">BCA Virtual Account Otomatis</h3>
                                <p class="text-xs text-[#786E65] mt-0.5">
                                    Kode Instan Pembelian Beans &amp; Catering:
                                    <button
                                        type="button"
                                        @click="navigator.clipboard?.writeText('<?php echo e($kodeVaOtomatis); ?>'); $dispatch('toast', { pesan: 'Nomor VA <?php echo e($kodeVaOtomatis); ?> disalin!', tipe: 'sukses' })"
                                        class="font-mono font-bold text-[#1F1A16] hover:text-[#78533B] underline decoration-dotted underline-offset-2"
                                        title="Klik untuk menyalin kode VA"
                                    >
                                        <?php echo e($kodeVaOtomatis); ?>

                                    </button>
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <span class="px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold">
                                Terverifikasi
                            </span>
                            <button
                                type="button"
                                @click="navigator.clipboard?.writeText('<?php echo e($kodeVaOtomatis); ?>'); $dispatch('toast', { pesan: 'Nomor VA <?php echo e($kodeVaOtomatis); ?> disalin!', tipe: 'sukses' })"
                                class="px-3 py-1 rounded-full border border-[#DCD4C8] bg-white hover:border-[#78533B] text-[11px] font-bold text-[#1F1A16] transition"
                            >
                                Salin
                            </button>
                        </div>
                    </div>
                </div>

                <!-- 4. Jaminan Transaksi Aman & Terenkripsi -->
                <div class="rounded-2xl bg-[#F5F0E8] border border-[#E6DDD0] p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-0.5">
                        <h4 class="font-bold text-xs text-[#1F1A16]">Jaminan Transaksi Aman &amp; Terenkripsi</h4>
                        <p class="text-[11px] text-[#786E65] leading-relaxed">
                            Seluruh saluran pembayaran Sembada dilindungi enkripsi 256-bit SSL, berlisensi resmi Bank Indonesia &amp; terdaftar di OJK.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5 shrink-0 text-[9.5px] font-bold text-[#5E544C]">
                        <span class="px-2.5 py-1 rounded-lg bg-white border border-[#E2D9CB]">BANK INDONESIA</span>
                        <span class="px-2.5 py-1 rounded-lg bg-white border border-[#E2D9CB]">OJK</span>
                        <span class="px-2.5 py-1 rounded-lg bg-white border border-[#E2D9CB]">256-BIT SSL</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Tambah / Hubungkan Metode Pembayaran -->
        <div x-show="modalTambah" style="display:none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/55 backdrop-blur-sm" x-transition.opacity>
            <div @click.away="modalTambah = false" class="bg-white rounded-3xl border border-[#EFEAE2] max-w-md w-full p-6 sm:p-7 shadow-2xl space-y-5">
                <div class="flex items-center justify-between border-b border-[#F5F2EB] pb-3.5">
                    <div>
                        <h2 class="font-serif text-xl font-bold text-[#1F1A16]" x-text="jenisBaru === 'ewallet_tersimpan' ? 'Hubungkan Dompet Digital' : 'Simpan Token Pembayaran'"></h2>
                        <p class="text-[11px] text-[#786E65]">Kami hanya menyimpan token terenkripsi dan 4 digit akhir.</p>
                    </div>
                    <button type="button" @click="modalTambah = false" class="w-8 h-8 rounded-full bg-[#FAF7F2] hover:bg-[#EFEAE2] flex items-center justify-center font-bold">&times;</button>
                </div>

                <form method="POST" action="<?php echo e(route('akun.pembayaran.simpan')); ?>" class="space-y-4 text-xs">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label class="block font-bold text-[#1F1A16] mb-1.5">Jenis Saluran Pembayaran</label>
                        <select name="jenis" x-model="jenisBaru" class="w-full rounded-xl border border-[#EFEAE2] px-3.5 py-2.5 font-semibold bg-white focus:border-[#8C5A3C] focus:outline-none">
                            <option value="kartu_tersimpan">Kartu Debit / Kredit (Tokenisasi)</option>
                            <option value="ewallet_tersimpan">Dompet Digital (GoPay / ShopeePay / OVO ID)</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-[#1F1A16] mb-1.5">Bank / Provider</label>
                            <input
                                type="text"
                                name="provider"
                                x-model="providerBaru"
                                required
                                :placeholder="jenisBaru === 'kartu_tersimpan' ? 'BCA Mastercard / Mandiri Visa' : 'GoPay / OVO ID / ShopeePay'"
                                class="w-full rounded-xl border border-[#EFEAE2] px-3.5 py-2.5 focus:border-[#8C5A3C] focus:outline-none"
                            >
                        </div>
                        <div x-show="jenisBaru === 'kartu_tersimpan'">
                            <label class="block font-bold text-[#1F1A16] mb-1.5">4 Digit Terakhir Kartu</label>
                            <input
                                type="text"
                                name="empat_digit_terakhir"
                                x-model="nomorBaru"
                                :required="jenisBaru === 'kartu_tersimpan'"
                                maxlength="4"
                                placeholder="4289"
                                class="w-full rounded-xl border border-[#EFEAE2] px-3.5 py-2.5 font-mono focus:border-[#8C5A3C] focus:outline-none"
                            >
                        </div>
                        <div x-show="jenisBaru === 'ewallet_tersimpan'">
                            <label class="block font-bold text-[#1F1A16] mb-1.5">Nomor HP / 4 Digit Akhir</label>
                            <input
                                type="text"
                                name="nomor_ewallet"
                                x-model="nomorBaru"
                                :required="jenisBaru === 'ewallet_tersimpan'"
                                maxlength="20"
                                placeholder="081234567890"
                                class="w-full rounded-xl border border-[#EFEAE2] px-3.5 py-2.5 font-mono focus:border-[#8C5A3C] focus:outline-none"
                            >
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-[#1F1A16] mb-1.5">Nama Pemegang Akun / Kartu</label>
                        <input type="text" name="nama_pemegang" required value="<?php echo e(strtoupper($user->nama)); ?>" class="w-full rounded-xl border border-[#EFEAE2] px-3.5 py-2.5 uppercase focus:border-[#8C5A3C] focus:outline-none">
                    </div>

                    <div x-show="jenisBaru === 'kartu_tersimpan'" class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-[#1F1A16] mb-1.5">Bulan Kedaluwarsa</label>
                            <input type="text" name="bulan_kedaluwarsa" maxlength="2" placeholder="08" class="w-full rounded-xl border border-[#EFEAE2] px-3.5 py-2.5 font-mono focus:border-[#8C5A3C] focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-[#1F1A16] mb-1.5">Tahun Kedaluwarsa</label>
                            <input type="text" name="tahun_kedaluwarsa" maxlength="4" placeholder="2028" class="w-full rounded-xl border border-[#EFEAE2] px-3.5 py-2.5 font-mono focus:border-[#8C5A3C] focus:outline-none">
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-[#F5F2EB]">
                        <button type="button" @click="modalTambah = false" class="px-4 py-2 rounded-full text-xs font-semibold text-[#786E65] hover:bg-[#FAF7F2]">Batal</button>
                        <button type="submit" class="px-6 py-2.5 rounded-full bg-[#221812] hover:bg-[#78533B] text-white text-xs font-bold transition shadow-sm">Simpan Token</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Ubah Detail Kartu -->
        <div x-show="modalEdit" style="display:none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/55 backdrop-blur-sm" x-transition.opacity>
            <div @click.away="modalEdit = false" class="bg-white rounded-3xl border border-[#EFEAE2] max-w-md w-full p-6 sm:p-7 shadow-2xl space-y-5">
                <div class="flex items-center justify-between border-b border-[#F5F2EB] pb-3.5">
                    <div>
                        <h2 class="font-serif text-xl font-bold text-[#1F1A16]">Perbarui Detail Kartu</h2>
                        <p class="text-[11px] text-[#786E65]">Ubah nama pemegang atau masa berlaku kartu tersimpan.</p>
                    </div>
                    <button type="button" @click="modalEdit = false" class="w-8 h-8 rounded-full bg-[#FAF7F2] hover:bg-[#EFEAE2] flex items-center justify-center font-bold">&times;</button>
                </div>

                <form method="POST" :action="editAction" class="space-y-4 text-xs">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div>
                        <label class="block font-bold text-[#1F1A16] mb-1.5">Bank / Penerbit Kartu</label>
                        <input type="text" name="provider" x-model="editProvider" required class="w-full rounded-xl border border-[#EFEAE2] px-3.5 py-2.5 focus:border-[#8C5A3C] focus:outline-none">
                    </div>

                    <div>
                        <label class="block font-bold text-[#1F1A16] mb-1.5">Nama Pemegang Kartu</label>
                        <input type="text" name="nama_pemegang" x-model="editNama" required class="w-full rounded-xl border border-[#EFEAE2] px-3.5 py-2.5 uppercase focus:border-[#8C5A3C] focus:outline-none">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-[#1F1A16] mb-1.5">Bulan Kedaluwarsa</label>
                            <input type="text" name="bulan_kedaluwarsa" x-model="editBulan" maxlength="2" required class="w-full rounded-xl border border-[#EFEAE2] px-3.5 py-2.5 font-mono focus:border-[#8C5A3C] focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-[#1F1A16] mb-1.5">Tahun Kedaluwarsa</label>
                            <input type="text" name="tahun_kedaluwarsa" x-model="editTahun" maxlength="4" required class="w-full rounded-xl border border-[#EFEAE2] px-3.5 py-2.5 font-mono focus:border-[#8C5A3C] focus:outline-none">
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-[#F5F2EB]">
                        <button type="button" @click="modalEdit = false" class="px-4 py-2 rounded-full text-xs font-semibold text-[#786E65] hover:bg-[#FAF7F2]">Batal</button>
                        <button type="submit" class="px-6 py-2.5 rounded-full bg-[#221812] hover:bg-[#78533B] text-white text-xs font-bold transition shadow-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Atur Batas Harian Dompet Digital -->
        <div x-show="modalBatas" style="display:none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/55 backdrop-blur-sm" x-transition.opacity>
            <div @click.away="modalBatas = false" class="bg-white rounded-3xl border border-[#EFEAE2] max-w-md w-full p-6 sm:p-7 shadow-2xl space-y-5">
                <div class="flex items-center justify-between border-b border-[#F5F2EB] pb-3.5">
                    <div>
                        <h2 class="font-serif text-xl font-bold text-[#1F1A16]">Atur Batas Transaksi Harian</h2>
                        <p class="text-[11px] text-[#786E65]" x-text="'Dompet digital: ' + batasLabel"></p>
                    </div>
                    <button type="button" @click="modalBatas = false" class="w-8 h-8 rounded-full bg-[#FAF7F2] hover:bg-[#EFEAE2] flex items-center justify-center font-bold">&times;</button>
                </div>

                <form method="POST" action="<?php echo e(route('akun.pembayaran.batas')); ?>" class="space-y-4 text-xs">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="provider_key" :value="batasKey">

                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="batasNominal = 250000" :class="Number(batasNominal) === 250000 ? 'bg-[#221812] text-white' : 'bg-[#FAF7F2] text-[#4A423B] border border-[#EFEAE2]'" class="px-3.5 py-2 rounded-full font-bold transition">Rp 250.000</button>
                        <button type="button" @click="batasNominal = 500000" :class="Number(batasNominal) === 500000 ? 'bg-[#221812] text-white' : 'bg-[#FAF7F2] text-[#4A423B] border border-[#EFEAE2]'" class="px-3.5 py-2 rounded-full font-bold transition">Rp 500.000</button>
                        <button type="button" @click="batasNominal = 1000000" :class="Number(batasNominal) === 1000000 ? 'bg-[#221812] text-white' : 'bg-[#FAF7F2] text-[#4A423B] border border-[#EFEAE2]'" class="px-3.5 py-2 rounded-full font-bold transition">Rp 1.000.000</button>
                        <button type="button" @click="batasNominal = 0" :class="Number(batasNominal) === 0 ? 'bg-[#221812] text-white' : 'bg-[#FAF7F2] text-[#4A423B] border border-[#EFEAE2]'" class="px-3.5 py-2 rounded-full font-bold transition">Tanpa Batas</button>
                    </div>

                    <div>
                        <label class="block font-bold text-[#1F1A16] mb-1.5">Nominal Batas Harian (Rp, isi 0 untuk tanpa batas)</label>
                        <input type="number" name="batas_harian" x-model="batasNominal" min="0" max="50000000" step="50000" required class="w-full rounded-xl border border-[#EFEAE2] px-3.5 py-2.5 font-mono font-bold focus:border-[#8C5A3C] focus:outline-none">
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-[#F5F2EB]">
                        <button type="button" @click="modalBatas = false" class="px-4 py-2 rounded-full text-xs font-semibold text-[#786E65] hover:bg-[#FAF7F2]">Batal</button>
                        <button type="submit" class="px-6 py-2.5 rounded-full bg-[#221812] hover:bg-[#78533B] text-white text-xs font-bold transition shadow-sm">Simpan Batas</button>
                    </div>
                </form>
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
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/pelanggan/akun/pembayaran.blade.php ENDPATH**/ ?>