<?php
    $zonaWib = config('sembada.zona_waktu_tampil', 'Asia/Jakarta');
    $sekarangWib = now($zonaWib);
    $koleksi = $daftarNotifikasi->getCollection();

    $grupOrder = ['HARI INI', 'KEMARIN', 'MINGGU INI', 'TERDAHULU'];
    $grupNotifikasi = $koleksi->groupBy(function ($notif) use ($zonaWib, $sekarangWib) {
        $w = \Carbon\Carbon::parse($notif->created_at)->timezone($zonaWib);
        if ($w->isToday()) {
            return 'HARI INI';
        }
        if ($w->isYesterday()) {
            return 'KEMARIN';
        }
        if ($w->greaterThanOrEqualTo($sekarangWib->copy()->subDays(7))) {
            return 'MINGGU INI';
        }
        return 'TERDAHULU';
    });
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
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs text-[#786E65] mb-6">
            <a href="<?php echo e(route('beranda')); ?>" class="hover:text-[#1F1A16] transition">Beranda</a>
            <span>&rsaquo;</span>
            <a href="<?php echo e(route('akun.profil')); ?>" class="hover:text-[#1F1A16] transition">Akun Saya</a>
            <span>&rsaquo;</span>
            <span class="text-[#1F1A16] font-semibold">Pengaturan &amp; Notifikasi</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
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

            <div class="lg:col-span-8">
                <div class="bg-white rounded-3xl border border-[#EFEAE2] p-6 sm:p-8 shadow-[0_4px_24px_rgba(29,21,16,0.03)] space-y-6">
                    <!-- Header -->
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                        <div>
                            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#1F1A16]">Pengaturan &amp; Notifikasi</h1>
                            <p class="text-xs text-[#786E65] mt-1">Kelola preferensi akun, riwayat notifikasi pesanan, promo eksklusif, dan aktivitas sistem.</p>
                        </div>

                        <form method="POST" action="<?php echo e(route('akun.notifikasi.baca-semua')); ?>" class="shrink-0">
                            <?php echo csrf_field(); ?>
                            <button
                                type="submit"
                                <?php if($jumlahBelumDibaca === 0): echo 'disabled'; endif; ?>
                                class="inline-flex items-center justify-center rounded-full border <?php echo e($jumlahBelumDibaca > 0 ? 'border-[#DCD4C8] bg-[#FAF7F2] hover:bg-[#221812] hover:text-white hover:border-[#221812] text-[#1F1A16] cursor-pointer' : 'border-[#EFEAE2] bg-[#FAF7F2]/60 text-[#9E9389] cursor-not-allowed'); ?> px-4 py-2 text-xs font-bold transition shadow-sm"
                            >
                                Tandai Semua Dibaca<?php echo e($jumlahBelumDibaca > 0 ? " ({$jumlahBelumDibaca})" : ''); ?>

                            </button>
                        </form>
                    </div>

                    <!-- Filter Kategori Pills -->
                    <div class="flex flex-wrap items-center gap-2 text-xs font-bold pb-1">
                        <a href="<?php echo e(route('akun.notifikasi')); ?>" class="px-4 py-2 rounded-full transition <?php echo e($kategoriFilter === '' ? 'bg-[#221812] text-white shadow-sm' : 'bg-[#F5F2EB] text-[#6B6158] hover:text-[#1F1A16]'); ?>">
                            Semua
                        </a>
                        <a href="<?php echo e(route('akun.notifikasi', ['kategori' => 'pesanan'])); ?>" class="px-4 py-2 rounded-full transition <?php echo e($kategoriFilter === 'pesanan' ? 'bg-[#221812] text-white shadow-sm' : 'bg-[#F5F2EB] text-[#6B6158] hover:text-[#1F1A16]'); ?>">
                            Pesanan
                        </a>
                        <a href="<?php echo e(route('akun.notifikasi', ['kategori' => 'promo'])); ?>" class="px-4 py-2 rounded-full transition <?php echo e($kategoriFilter === 'promo' ? 'bg-[#221812] text-white shadow-sm' : 'bg-[#F5F2EB] text-[#6B6158] hover:text-[#1F1A16]'); ?>">
                            Promo
                        </a>
                        <a href="<?php echo e(route('akun.notifikasi', ['kategori' => 'sistem'])); ?>" class="px-4 py-2 rounded-full transition <?php echo e($kategoriFilter === 'sistem' ? 'bg-[#221812] text-white shadow-sm' : 'bg-[#F5F2EB] text-[#6B6158] hover:text-[#1F1A16]'); ?>">
                            Sistem
                        </a>
                    </div>

                    <!-- Chronological Feed -->
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($koleksi->isEmpty()): ?>
                        <div class="rounded-2xl border border-dashed border-[#DCD5CC] bg-[#FAF7F2]/60 p-12 text-center space-y-2">
                            <h3 class="text-sm font-bold text-[#1F1A16]">Belum Ada Notifikasi</h3>
                            <p class="text-xs text-[#786E65]">Informasi status pesanan, klaim promo, dan aktivitas keamanan Sembada akan tampil di sini.</p>
                        </div>
                    <?php else: ?>
                        <div class="space-y-6">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $grupOrder; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $namaGrup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($grupNotifikasi->has($namaGrup)): ?>
                                    <div class="space-y-3">
                                        <p class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-[#9E9389]">
                                            <?php echo e($namaGrup); ?>

                                        </p>

                                        <div class="space-y-2.5">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $grupNotifikasi->get($namaGrup); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $belumDibaca = is_null($notif->dibaca_pada);
                                                    $waktuWib = \Carbon\Carbon::parse($notif->created_at)->timezone($zonaWib)->locale('id');
                                                    if ($waktuWib->isToday()) {
                                                        $labelWaktu = $waktuWib->format('H:i') . ' WIB';
                                                    } elseif ($waktuWib->isYesterday()) {
                                                        $labelWaktu = 'Kemarin, ' . $waktuWib->format('H:i') . ' WIB';
                                                    } else {
                                                        $labelWaktu = $waktuWib->translatedFormat('d M, H:i') . ' WIB';
                                                    }

                                                    $kat = strtolower((string) $notif->kategori);
                                                    $judulLower = strtolower((string) $notif->judul);
                                                    $pesanBersih = trim(preg_replace('/[\x{1F300}-\x{1FAFF}]/u', '', (string) $notif->pesan) ?? (string) $notif->pesan);
                                                    $judulBersih = trim(preg_replace('/[\x{1F300}-\x{1FAFF}]/u', '', (string) $notif->judul) ?? (string) $notif->judul);
                                                    [$katLabel, $katClass] = match(true) {
                                                        $kat === 'pesanan' => ['PESANAN', 'bg-orange-50 border-orange-200/70 text-orange-800'],
                                                        $kat === 'promo' => ['PROMO', 'bg-emerald-50 border-emerald-200/70 text-emerald-800'],
                                                        str_contains($judulLower, 'sandi') || str_contains($judulLower, 'keamanan') || str_contains($judulLower, 'sesi') => ['KEAMANAN', 'bg-rose-50 border-rose-200/70 text-rose-800'],
                                                        default => ['INFO', 'bg-[#FAF2E8] border-[#EADBC8] text-[#8C5A3C]'],
                                                    };
                                                ?>

                                                <div class="rounded-2xl border <?php echo e($belumDibaca ? 'border-[#E6D4BF] bg-[#FBF6EE]' : 'border-[#EFEAE2] bg-white'); ?> p-4 sm:p-5 space-y-1.5 transition hover:border-[#8C5A3C]/40">
                                                    <div class="flex items-start justify-between gap-3">
                                                        <div class="flex flex-wrap items-center gap-2 min-w-0">
                                                            <span class="px-2 py-0.5 rounded-md border text-[9px] font-extrabold tracking-wider <?php echo e($katClass); ?> shrink-0"><?php echo e($katLabel); ?></span>
                                                            <h3 class="font-bold text-sm text-[#1F1A16] leading-snug"><?php echo e($judulBersih); ?></h3>
                                                        </div>
                                                        <span class="text-[11px] font-medium text-[#9E9389] whitespace-nowrap shrink-0"><?php echo e($labelWaktu); ?></span>
                                                    </div>

                                                    <div class="flex items-center justify-between gap-3">
                                                        <p class="text-xs text-[#6B6158] leading-relaxed"><?php echo e($pesanBersih); ?></p>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($belumDibaca): ?>
                                                            <span class="w-2 h-2 rounded-full bg-[#78533B] shrink-0" title="Belum dibaca"></span>
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </div>

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notif->tautan || $belumDibaca): ?>
                                                        <div class="flex flex-wrap items-center gap-3 pt-1">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notif->tautan): ?>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($belumDibaca): ?>
                                                                    <form method="POST" action="<?php echo e(route('akun.notifikasi.baca', $notif)); ?>">
                                                                        <?php echo csrf_field(); ?>
                                                                        <input type="hidden" name="buka_tautan" value="1">
                                                                        <button type="submit" class="text-[11px] font-bold text-[#78533B] hover:underline">
                                                                            Lihat Detail &rarr;
                                                                        </button>
                                                                    </form>
                                                                <?php else: ?>
                                                                    <a href="<?php echo e($notif->tautan); ?>" class="text-[11px] font-bold text-[#78533B] hover:underline">
                                                                        Lihat Detail &rarr;
                                                                    </a>
                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($belumDibaca): ?>
                                                                <form method="POST" action="<?php echo e(route('akun.notifikasi.baca', $notif)); ?>">
                                                                    <?php echo csrf_field(); ?>
                                                                    <button type="submit" class="text-[11px] font-semibold text-[#786E65] hover:text-[#1F1A16]">
                                                                        Tandai Dibaca
                                                                    </button>
                                                                </form>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </div>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <!-- Archive / Pagination Button (Matches PDF Bottom Center Pill) -->
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($totalNotifikasi > 8 || $daftarNotifikasi->hasPages()): ?>
                        <div class="pt-4 flex flex-col items-center gap-3">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($daftarNotifikasi->hasPages()): ?>
                                <?php echo e($daftarNotifikasi->links()); ?>

                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <a
                                href="<?php echo e(route('akun.notifikasi', array_filter(['kategori' => $kategoriFilter ?: null, 'tampilkan' => $tampilkanSemua ? null : 'semua']))); ?>"
                                class="inline-flex items-center justify-center rounded-full bg-[#221812] hover:bg-[#78533B] text-white px-7 py-2.5 text-xs font-bold transition shadow-sm"
                            >
                                <?php echo e($tampilkanSemua ? 'Tampilkan Ringkas' : 'Lihat Notifikasi Terdahulu'); ?>

                            </a>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/pelanggan/akun/notifikasi.blade.php ENDPATH**/ ?>