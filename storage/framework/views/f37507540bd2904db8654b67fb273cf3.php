<?php
    $seedHash = md5($pesanan->kode . '|tiket');
    $totalQty = (int) $pesanan->items->sum('qty');
    $stVal = $pesanan->status->value;
    $layananVal = $pesanan->jenis_layanan->value;
    $isDelivery = $layananVal === 'delivery';
    $isDineIn = $layananVal === 'dine_in';

    $isTerminalError = in_array($stVal, ['dibatalkan', 'kedaluwarsa'], true);
    $isSelesai = $stVal === 'selesai';
    $isSiap = $stVal === 'siap_diambil';
    $isDikirim = $stVal === 'dikirim';
    $isDiproses = $stVal === 'diproses';
    $isMenungguBayar = $stVal === 'menunggu_pembayaran';

    $stepAktif = match ($stVal) {
        'menunggu_pembayaran' => 2,
        'lunas' => 3,
        'diproses' => 4,
        'siap_diambil', 'dikirim' => 5,
        'selesai' => 6,
        default => 2,
    };

    $langkahList = [
        1 => 'Opsi Layanan & Tujuan',
        2 => 'Pembayaran',
        3 => 'Konfirmasi',
        4 => 'Persiapan',
        5 => $isDelivery ? 'Pengiriman' : ($isDineIn ? 'Siap Disajikan' : 'Siap Diambil'),
    ];

    $namaPemesanEsc = e($pesanan->nama_pemesan);

    $heroTitle = match ($stVal) {
        'menunggu_pembayaran' => 'Menunggu Konfirmasi Pembayaran',
        'lunas' => 'Pesanan Berhasil Dikonfirmasi!',
        'diproses' => 'Pesanan Sedang Disiapkan!',
        'siap_diambil' => $isDineIn ? 'Pesanan Siap Disajikan!' : 'Pesanan Siap Diambil!',
        'dikirim' => 'Pesanan Dalam Pengiriman!',
        'selesai' => 'Pesanan Telah Selesai Diserahkan!',
        'kedaluwarsa' => 'Waktu Pembayaran Kedaluwarsa',
        'dibatalkan' => 'Pesanan Dibatalkan',
        default => 'Status Pesanan Diperbarui',
    };

    $heroSubtitle = match ($stVal) {
        'menunggu_pembayaran' => "Terima kasih, <strong class=\"text-[#1F1510]\">{$namaPemesanEsc}</strong>. Selesaikan pembayaran terlebih dahulu agar pesanan Anda langsung masuk ke antrean Barista.",
        'lunas' => "Terima kasih, <strong class=\"text-[#1F1510]\">{$namaPemesanEsc}</strong>. Pembayaran telah terverifikasi dan tiket Anda telah masuk ke antrean Barista kami.",
        'diproses' => "Terima kasih, <strong class=\"text-[#1F1510]\">{$namaPemesanEsc}</strong>. Barista &amp; Kitchen kami sedang meracik hidangan Anda dengan sepenuh hati.",
        'siap_diambil' => $isDineIn
            ? "Terima kasih, <strong class=\"text-[#1F1510]\">{$namaPemesanEsc}</strong>. Sajian Anda sudah siap dan sedang diantarkan ke " . ($pesanan->meja ? 'Meja ' . e($pesanan->meja->nomor_meja) : 'meja Anda') . '.'
            : "Terima kasih, <strong class=\"text-[#1F1510]\">{$namaPemesanEsc}</strong>. Sajian Anda telah selesai diracik dan siap diambil di Counter Pick-Up Sembada.",
        'dikirim' => "Terima kasih, <strong class=\"text-[#1F1510]\">{$namaPemesanEsc}</strong>. Kurir kami sedang mengantar pesanan menuju alamat tujuan Anda.",
        'selesai' => "Terima kasih, <strong class=\"text-[#1F1510]\">{$namaPemesanEsc}</strong>. Pesanan telah selesai diserahkan" . ($pesanan->selesai_pada ? ' pada ' . e(waktu_wib($pesanan->selesai_pada)) : '') . ". Selamat menikmati racikan Sembada!",
        'kedaluwarsa' => "Mohon maaf, <strong class=\"text-[#1F1510]\">{$namaPemesanEsc}</strong>. Batas waktu pelunasan untuk pesanan ini telah berakhir secara otomatis.",
        'dibatalkan' => "Mohon maaf, <strong class=\"text-[#1F1510]\">{$namaPemesanEsc}</strong>. Pesanan ini telah dibatalkan" . ($pesanan->riwayatStatus->last()?->catatan ? ' (' . e($pesanan->riwayatStatus->last()->catatan) . ').' : '.'),
        default => "Terima kasih, <strong class=\"text-[#1F1510]\">{$namaPemesanEsc}</strong>.",
    };

    $badgeClass = match (true) {
        $isSelesai || $isSiap => 'bg-emerald-50 border-emerald-200 text-emerald-800',
        $isDikirim => 'bg-indigo-50 border-indigo-200 text-indigo-800',
        $isTerminalError => 'bg-rose-50 border-rose-200 text-rose-800',
        $isMenungguBayar => 'bg-amber-50 border-amber-200 text-amber-800',
        default => 'bg-[#EFE7DB]/80 border-[#DFD5C8] text-[#78533B]',
    };

    $dotClass = match (true) {
        $isSelesai => 'bg-emerald-600',
        $isSiap => 'bg-emerald-600 animate-pulse',
        $isDikirim => 'bg-indigo-600 animate-pulse',
        $isTerminalError => 'bg-rose-600',
        $isMenungguBayar => 'bg-amber-500 animate-pulse',
        default => 'bg-amber-600 animate-pulse',
    };

    $badgeText = match ($stVal) {
        'menunggu_pembayaran' => 'MENUNGGU PEMBAYARAN • BATAS WAKTU 15 MENIT',
        'lunas' => 'LUNAS • ANTREAN BARISTA (' . ($isDelivery ? '25–35 MENIT' : '10–15 MENIT') . ')',
        'diproses' => 'SEDANG DIPROSES • ESTIMASI ' . ($isDelivery ? '20–30 MENIT' : '5–10 MENIT'),
        'siap_diambil' => $isDineIn ? 'SIAP DISAJIKAN • SEGERA DIANTAR KE MEJA' : 'SIAP DIAMBIL • SILAKAN KE COUNTER PICK-UP',
        'dikirim' => 'SEDANG DIKIRIM • MENUJU LOKASI ANDA',
        'selesai' => 'SELESAI • PESANAN TELAH DISERAHKAN',
        'dibatalkan' => 'DIBATALKAN',
        'kedaluwarsa' => 'KEDALUWARSA',
        default => strtoupper($pesanan->status->label()),
    };

    $tiketLabel = match (true) {
        $isSelesai => 'Arsip Tiket & Meja',
        $isTerminalError => 'Tiket Tidak Aktif',
        default => 'Tiket Antrean & Meja',
    };

    $tiketJudul = match ($stVal) {
        'menunggu_pembayaran' => 'Selesaikan pembayaran untuk mengaktifkan tiket',
        'lunas' => 'Tunjukkan QR jika Barista memerlukan verifikasi',
        'diproses' => 'Tunjukkan QR jika Barista memerlukan verifikasi',
        'siap_diambil' => $isDineIn ? 'Pesanan siap diantar ke meja Anda' : 'Tunjukkan QR saat mengambil pesanan di counter',
        'dikirim' => 'Kode verifikasi serah terima kurir Sembada',
        'selesai' => 'Pesanan telah selesai & diserahkan ke pelanggan',
        'dibatalkan', 'kedaluwarsa' => 'Tiket antrean dibatalkan / kedaluwarsa',
        default => 'Tunjukkan QR jika Barista memerlukan verifikasi',
    };

    $tiketSub = match ($stVal) {
        'menunggu_pembayaran' => 'Pesanan akan otomatis masuk antrean dapur begitu pembayaran diterima.',
        'lunas' => $pesanan->meja
            ? 'Terjadwal untuk Meja ' . $pesanan->meja->nomor_meja . ' — menunggu Barista mulai meracik.'
            : 'Antrean Anda sudah tercatat dan segera diracik Barista.',
        'diproses' => $pesanan->meja
            ? 'Sedang diracik untuk Meja ' . $pesanan->meja->nomor_meja . '.'
            : 'Sedang diracik sesuai urutan antrean Barista.',
        'siap_diambil' => $pesanan->meja
            ? 'Hidangan telah selesai diracik untuk Meja ' . $pesanan->meja->nomor_meja . '.'
            : 'Hidangan Anda sudah menunggu di Counter Pick-Up Kedai Sembada.',
        'dikirim' => $pesanan->pengiriman?->nama_kurir
            ? 'Kurir: ' . $pesanan->pengiriman->nama_kurir . ($pesanan->pengiriman->nomor_resi ? ' • Resi ' . $pesanan->pengiriman->nomor_resi : '')
            : 'Pesanan sedang dibawa kurir menuju alamat Anda.',
        'selesai' => ($pesanan->meja ? 'Telah disajikan ke Meja ' . $pesanan->meja->nomor_meja : 'Telah diserahkan kepada ' . $pesanan->nama_pemesan) . ($pesanan->selesai_pada ? ' pada ' . waktu_wib($pesanan->selesai_pada) . '.' : '.'),
        'dibatalkan', 'kedaluwarsa' => 'Silakan buat pesanan baru melalui Katalog Menu Sembada.',
        default => 'Pesanan Anda ditangani sesuai urutan antrean.',
    };
?>

<div <?php if(!$sudahFinal): ?> wire:poll.3s="segarkan" <?php endif; ?> class="mx-auto max-w-[1100px] px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-6">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-[#786E65]">
        <a href="<?php echo e(route('beranda')); ?>" class="hover:text-[#1F1510] transition">Beranda</a>
        <span>&rsaquo;</span>
        <a href="<?php echo e(route('pelanggan.keranjang')); ?>" class="hover:text-[#1F1510] transition">Keranjang</a>
        <span>&rsaquo;</span>
        <span class="text-[#1F1510] font-semibold">Konfirmasi</span>
    </nav>

    <!-- Header Bar -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1F1510] tracking-tight">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isMenungguBayar && !$isTerminalError): ?>
                Struk Pesanan Berhasil
            <?php else: ?>
                Konfirmasi Pesanan
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </h1>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$sudahFinal): ?>
            <button
                type="button"
                wire:click="segarkan"
                wire:loading.attr="disabled"
                class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-[#E5DDD2] hover:bg-[#FAF7F2] text-[11px] font-semibold text-[#78533B] transition cursor-pointer"
            >
                <svg class="w-3.5 h-3.5" wire:loading.class="animate-spin" wire:target="segarkan" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                <span>Perbarui Status</span>
            </button>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isMenungguBayar && !$isTerminalError): ?>
        <?php
            $persenProgress = match ($stVal) {
                'lunas' => 35,
                'diproses' => 62,
                'siap_diambil', 'dikirim' => 86,
                'selesai' => 100,
                default => 20,
            };
            $labelPinLive = match ($stVal) {
                'lunas' => 'Dapur / Barista Mengonfirmasi',
                'diproses' => 'Barista Sedang Meracik Pesanan',
                'siap_diambil' => $isDineIn ? 'Siap Diantar ke Meja Anda' : 'Siap Diambil di Counter',
                'dikirim' => 'Kurir Sedang Menuju Lokasi Anda',
                'selesai' => 'Pesanan Telah Tiba / Diserahkan',
                default => 'Memantau Status Pesanan',
            };
        ?>

        
        <div class="bg-white rounded-3xl border border-[#EAE2D7] p-5 sm:p-7 shadow-[0_10px_34px_rgba(31,21,16,0.06)] space-y-6">
            <!-- Top Live Status Banner -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-[#F3ECE3]">
                <div class="flex items-start gap-3.5">
                    <span class="w-11 h-11 rounded-2xl <?php echo e($isSelesai ? 'bg-emerald-100 text-emerald-700' : ($isDikirim ? 'bg-indigo-100 text-indigo-700' : 'bg-[#FAF7F2] border border-[#E5DDD2] text-[#78533B]')); ?> flex items-center justify-center shrink-0">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isSelesai): ?>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <?php elseif($isDikirim): ?>
                            <svg class="w-5 h-5 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                        <?php else: ?>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </span>
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$sudahFinal): ?>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] font-extrabold uppercase tracking-wider">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span>
                                    Live Tracking
                                </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full border text-[10px] font-bold uppercase tracking-wider <?php echo e($badgeClass); ?>">
                                <span class="w-1.5 h-1.5 rounded-full <?php echo e($dotClass); ?>"></span>
                                <?php echo e($badgeText); ?>

                            </span>
                        </div>
                        <h2 class="text-lg sm:text-xl font-extrabold text-[#1F1510]"><?php echo e($heroTitle); ?></h2>
                        <p class="text-xs text-[#6E6257] leading-relaxed"><?php echo $heroSubtitle; ?></p>
                    </div>
                </div>

                <a
                    href="<?php echo e(route('pelanggan.lacak', ['kode' => $pesanan->kode])); ?>"
                    class="shrink-0 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#221812] hover:bg-[#78533B] text-white text-xs font-bold transition shadow-sm"
                >
                    <span>Lacak Peta Penuh</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isDelivery && $isDikirim): ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan->pengiriman?->status === 'tiba'): ?>
                    <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <div class="text-xs font-extrabold text-emerald-900">✓ Pesanan Telah Anda Konfirmasi Diterima</div>
                            <p class="text-[11px] text-emerald-700 mt-0.5">
                                Dikonfirmasi pada <?php echo e($pesanan->pengiriman->tiba_pada?->format('H.i') ?? now()->format('H.i')); ?> WIB. Kasir akan segera menyelesaikan pesanan ini.
                            </p>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="rounded-2xl bg-indigo-50 border border-indigo-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <div class="text-xs font-extrabold text-indigo-950">Pesanan Sedang Diantar Kurir</div>
                            <p class="text-[11px] text-indigo-700 mt-0.5">
                                Jika paket sudah Anda terima dengan baik, silakan tekan tombol konfirmasi agar kasir dapat menyelesaikan pesanan.
                            </p>
                        </div>
                        <button type="button"
                                wire:click="konfirmasiPesananDiterima"
                                wire:loading.attr="disabled"
                                class="shrink-0 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition cursor-pointer">
                            <span>✓ Konfirmasi Pesanan Sudah Diterima</span>
                        </button>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <!-- 5-Step Real-Time Progress Stepper -->
            <div class="overflow-x-auto pb-1">
                <div class="flex items-center justify-between min-w-[600px] text-xs font-semibold">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $langkahList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $no => $lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $isDone = $stepAktif > $no || $isSelesai;
                            $isCurrent = !$isSelesai && $stepAktif === $no;
                        ?>
                        <div class="flex items-center gap-2 <?php echo e($isDone || $isCurrent ? ($isSelesai ? 'text-emerald-800' : 'text-[#78533B]') : 'text-[#A68F80]'); ?>">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isDone): ?>
                                <span class="w-7 h-7 rounded-full flex items-center justify-center <?php echo e($isSelesai ? 'bg-emerald-600' : 'bg-[#78533B]'); ?> text-white shadow-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                </span>
                            <?php elseif($isCurrent): ?>
                                <span class="w-7 h-7 rounded-full flex items-center justify-center text-[11px] font-bold bg-[#78533B] text-white ring-4 ring-[#78533B]/20 animate-pulse">
                                    <?php echo e($no); ?>

                                </span>
                            <?php else: ?>
                                <span class="w-7 h-7 rounded-full flex items-center justify-center text-[11px] font-bold border border-[#EFEAE2] bg-[#FAF7F2]">
                                    <?php echo e($no); ?>

                                </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <span class="whitespace-nowrap <?php echo e($isCurrent ? 'font-extrabold text-[#1F1510]' : ''); ?>"><?php echo e($lbl); ?></span>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($no < 5): ?>
                            <div class="<?php echo e($isDone ? 'h-[2.5px] ' . ($isSelesai ? 'bg-emerald-600' : 'bg-[#78533B]') : 'h-[1.5px] bg-[#EFEAE2]'); ?> flex-1 mx-3 rounded-full transition-all duration-500"></div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <!-- Live Route Progress Bar (Gojek-Style Visual Track) -->
            <div class="rounded-2xl bg-[#FAF7F2] border border-[#EFEAE2] p-4 sm:p-5 space-y-3">
                <div class="flex items-center justify-between gap-2 text-[11px] font-bold">
                    <span class="text-[#1F1510]">☕ Kedai Sembada Kramat Jati</span>
                    <span class="px-3 py-1 rounded-full bg-[#221812] text-white text-[10.5px]"><?php echo e($labelPinLive); ?></span>
                    <span class="text-[#78533B]">
                        <?php echo e($isDelivery ? '📍 Alamat Tujuan Anda' : ($isDineIn ? ($pesanan->meja ? '🪑 Meja ' . $pesanan->meja->nomor_meja : '🪑 Meja Anda') : '🛍️ Counter Pick-Up')); ?>

                    </span>
                </div>
                <div class="relative h-2.5 rounded-full bg-[#E8DFD3] overflow-hidden">
                    <div
                        class="h-full rounded-full transition-all duration-700 <?php echo e($isSelesai ? 'bg-emerald-600' : 'bg-gradient-to-r from-[#78533B] to-[#C59A58]'); ?>"
                        style="width: <?php echo e($persenProgress); ?>%"
                    ></div>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isDelivery && $pesanan->pengiriman): ?>
                    <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-[#6E6257] pt-1">
                        <span>
                            Tujuan: <strong class="text-[#1F1510]"><?php echo e(Str::limit($pesanan->pengiriman->alamat_tujuan, 85)); ?></strong>
                        </span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan->pengiriman->nama_kurir): ?>
                            <span>
                                Kurir: <strong class="text-[#1F1510]"><?php echo e($pesanan->pengiriman->nama_kurir); ?></strong>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan->pengiriman->nomor_resi): ?>
                                    (<?php echo e($pesanan->pengiriman->nomor_resi); ?>)
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        
        <div class="space-y-4">
            <!-- Action Bar Struk: Tombol Unduh PDF & Cetak -->
            <div class="flex flex-wrap items-center justify-between gap-3 bg-white rounded-2xl border border-[#EAE2D7] p-4 sm:p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </span>
                    <div>
                        <h2 class="text-sm sm:text-base font-extrabold text-[#1F1510]"><?php echo e($heroTitle); ?></h2>
                        <p class="text-[11px] text-[#786E65]">Struk Transaksi Resmi &bull; No. Struk <strong class="font-mono text-[#1F1510]">#<?php echo e($pesanan->kode); ?></strong> &bull; <span class="font-bold text-[#78533B] uppercase"><?php echo e($badgeText); ?></span></p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <a
                        href="<?php echo e(route('pelanggan.struk.pdf', ['kode' => $pesanan->kode])); ?>"
                        target="_blank"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#78533B] hover:bg-[#5E3E2A] text-white text-xs font-bold transition shadow-sm cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        <span>Unduh Struk Resmi (PDF)</span>
                    </a>
                    <button
                        type="button"
                        onclick="window.print()"
                        class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-white border border-[#E5DDD2] hover:bg-[#FAF7F2] text-xs font-semibold text-[#1F1510] transition shadow-sm cursor-pointer"
                    >
                        <svg class="w-4 h-4 text-[#786E65]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        <span>Cetak Struk</span>
                    </button>
                </div>
            </div>

            <!-- Struk Digital Card (Tampilan Struk Kasir) -->
            <div class="max-w-2xl mx-auto bg-white rounded-3xl border border-[#EAE2D7] p-6 sm:p-10 shadow-lg space-y-6">
                <!-- Header Struk -->
                <div class="text-center pb-5 border-b border-dashed border-[#C5B7A8] space-y-2">
                    <img src="<?php echo e(asset('assets/images/logo-sembada.png')); ?>" alt="Logo Sembada" class="w-14 h-14 rounded-full mx-auto shadow-sm object-cover border border-[#E5DDD2]">
                    <div>
                        <h3 class="text-lg font-extrabold tracking-wider text-[#1F1510] uppercase">SEMBADA COFFEE &amp; EATERY</h3>
                        <p class="text-[11px] text-[#786E65]"><?php echo e(pengaturan_situs('alamat_toko')); ?></p>
                        <p class="text-[11px] text-[#786E65]">WhatsApp / Concierge: <?php echo e(pengaturan_situs('telepon_toko', '+62 822-9919-8848')); ?></p>
                    </div>
                    <div class="inline-block px-3.5 py-1 rounded-full bg-[#FAF6F0] border border-[#EAE2D7] text-[10px] font-bold uppercase tracking-widest text-[#78533B]">
                        STRUK TRANSAKSI RESMI
                    </div>
                </div>

                <!-- Metadata Transaksi -->
                <div class="grid grid-cols-2 gap-y-2.5 text-xs">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-[#8C7A6B] block">No. Transaksi</span>
                        <div class="flex items-center gap-1.5 mt-0.5">
                            <span class="font-mono font-bold text-sm text-[#1F1510]">#<?php echo e($pesanan->kode); ?></span>
                            <button
                                type="button"
                                onclick="salinTeks('<?php echo e($pesanan->kode); ?>', 'Kode Pesanan')"
                                class="p-1 rounded-md hover:bg-stone-100 text-stone-500 hover:text-stone-800 transition cursor-pointer"
                                title="Salin Kode Pesanan"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] uppercase font-bold text-[#8C7A6B] block">Waktu Transaksi</span>
                        <span class="font-medium text-[#1F1510]"><?php echo e(waktu_wib($pesanan->dibuat_pada)); ?></span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-[#8C7A6B] block">Nama Pelanggan</span>
                        <span class="font-bold text-[#1F1510]"><?php echo e($pesanan->nama_pemesan); ?></span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan->telepon_pemesan): ?>
                            <span class="text-[11px] text-[#786E65] block font-mono"><?php echo e($pesanan->telepon_pemesan); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] uppercase font-bold text-[#8C7A6B] block">Opsi Layanan</span>
                        <span class="font-bold text-[#1F1510]">
                            <?php echo e($pesanan->jenis_layanan->label()); ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan->meja): ?>
                                (Meja <?php echo e($pesanan->meja->nomor_meja); ?>)
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-[#8C7A6B] block">Metode Pembayaran</span>
                        <span class="font-semibold text-[#1F1510]"><?php echo e($pesanan->metode_bayar->label()); ?></span>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] uppercase font-bold text-[#8C7A6B] block">Status Verifikasi</span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[10px] font-bold uppercase <?php echo e($badgeClass); ?>">
                            <span class="w-1.5 h-1.5 rounded-full <?php echo e($dotClass); ?>"></span>
                            <span><?php echo e($badgeText); ?></span>
                        </span>
                    </div>
                </div>

                <!-- Tabel Item Menu -->
                <div class="pt-4 border-t border-dashed border-[#C5B7A8]">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-[#EAE2D7] text-[10px] uppercase font-bold text-[#8C7A6B]">
                                <th class="py-2">Item Menu</th>
                                <th class="py-2 text-center">Qty</th>
                                <th class="py-2 text-right">Harga</th>
                                <th class="py-2 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F5F1EB]">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $pesanan->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="py-2.5">
                                    <td class="py-2.5 pr-2">
                                        <div class="font-bold text-[#1F1510]"><?php echo e($item->nama_produk_snapshot); ?></div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->nama_varian_snapshot || !empty($item->modifier_snapshot)): ?>
                                            <div class="text-[11px] text-[#786E65]">
                                                <?php echo e($item->nama_varian_snapshot); ?>

                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($item->modifier_snapshot)): ?>
                                                    &bull; <?php echo e(collect($item->modifier_snapshot)->filter()->implode(', ')); ?>

                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </td>
                                    <td class="py-2.5 text-center font-bold text-[#1F1510]"><?php echo e($item->qty); ?></td>
                                    <td class="py-2.5 text-right text-[#6E6056]"><?php echo e(format_rupiah($item->harga_satuan)); ?></td>
                                    <td class="py-2.5 text-right font-extrabold text-[#1F1510]"><?php echo e(format_rupiah($item->subtotal)); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Rincian Total -->
                <div class="pt-4 border-t border-dashed border-[#C5B7A8] space-y-2 text-xs">
                    <div class="flex justify-between text-[#6E6056]">
                        <span>Subtotal Hidangan</span>
                        <span class="font-semibold text-[#1F1510]"><?php echo e(format_rupiah($pesanan->subtotal)); ?></span>
                    </div>
                    <div class="flex justify-between text-[#6E6056]">
                        <span>Pajak Resto (PB1 10%) &amp; Layanan</span>
                        <span class="font-semibold text-[#1F1510]"><?php echo e(format_rupiah($pesanan->pajak + $pesanan->biaya_layanan)); ?></span>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan->biaya_pengiriman > 0): ?>
                        <div class="flex justify-between text-[#6E6056]">
                            <span>Biaya Pengiriman</span>
                            <span class="font-semibold text-[#1F1510]"><?php echo e(format_rupiah($pesanan->biaya_pengiriman)); ?></span>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan->diskon > 0): ?>
                        <div class="flex justify-between text-emerald-700 font-bold">
                            <span>Diskon Voucher <?php echo e($pesanan->voucher ? '(' . $pesanan->voucher->kode . ')' : ''); ?></span>
                            <span>-<?php echo e(format_rupiah($pesanan->diskon)); ?></span>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="pt-3 border-t-2 border-[#1F1510] flex items-baseline justify-between text-sm sm:text-base">
                        <span class="font-extrabold text-[#1F1510] uppercase tracking-wide">TOTAL PEMBAYARAN</span>
                        <span class="font-extrabold text-xl sm:text-2xl text-[#1F1510]"><?php echo e(format_rupiah($pesanan->total_akhir)); ?></span>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if((int) $pesanan->poin_didapat > 0): ?>
                        <div class="mt-3 p-3 rounded-2xl bg-[#FAF6F0] border border-[#EAE2D7] flex items-center justify-between gap-3 text-xs">
                            <div class="space-y-0.5">
                                <span class="font-bold text-[#1F1510]">+<?php echo e(number_format((int) $pesanan->poin_didapat)); ?> Sembada Points</span>
                                <p class="text-[11px] text-[#786E65]">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isSelesai): ?>
                                        Telah dikreditkan ke dompet loyalitas member Anda.
                                    <?php else: ?>
                                        Dicatat untuk dompet loyalitas member Anda saat pesanan selesai.
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-[10px] font-bold uppercase tracking-wider">Sembada Club</span>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <!-- Footer Struk -->
                <div class="pt-5 border-t border-dashed border-[#C5B7A8] text-center space-y-2">
                    <p class="text-xs font-bold text-[#1F1510]">TERIMA KASIH ATAS KUNJUNGAN ANDA</p>
                    <p class="text-[11px] text-[#786E65]">Simpan struk ini sebagai bukti pembayaran yang sah dari Kedai Sembada.</p>
                    <div class="pt-2 flex justify-center">
                        <div class="bg-white p-2 rounded-xl border border-[#EAE2D7] inline-block">
                            <svg viewBox="0 0 15 15" class="w-16 h-16" shape-rendering="crispEdges">
                                <rect width="15" height="15" fill="#FFFFFF"/>
                                <path fill="#1F1510" d="M0,0 h5 v5 h-5 z M1,1 v3 h3 v-3 z M2,2 h1 v1 h-1 z"/>
                                <path fill="#1F1510" d="M10,0 h5 v5 h-5 z M11,1 v3 h3 v-3 z M12,2 h1 v1 h-1 z"/>
                                <path fill="#1F1510" d="M0,10 h5 v5 h-5 z M1,11 v3 h3 v-3 z M2,12 h1 v1 h-1 z"/>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($r = 0; $r < 15; $r++): ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($c = 0; $c < 15; $c++): ?>
                                        <?php $inF = ($r < 6 && $c < 6) || ($r < 6 && $c > 8) || ($r > 8 && $c < 6); ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$inF && (hexdec($seedHash[($r * 15 + $c) % 32]) % 2 === 1)): ?>
                                            <rect x="<?php echo e($c); ?>" y="<?php echo e($r); ?>" width="1" height="1" fill="#1F1510"/>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </svg>
                        </div>
                    </div>
                    <p class="font-mono text-[9px] text-[#A69B8F]">REF: <?php echo e(md5($pesanan->kode . '|sembada')); ?></p>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- 5-Step Dynamic Progress Bar -->
        <div class="bg-white rounded-2xl border border-[#EFEAE2] px-5 py-4 shadow-[0_2px_12px_rgba(0,0,0,0.02)] overflow-x-auto">
            <div class="flex items-center justify-between min-w-[660px] text-xs font-semibold">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $langkahList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $no => $labelLangkah): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $isDone = !$isTerminalError && ($stepAktif > $no);
                        $isCurrent = !$isTerminalError && ($stepAktif === $no);
                        $isStopPoint = $isTerminalError && $no === 2;
                    ?>
                    <div class="flex items-center gap-2 shrink-0 <?php echo e($isStopPoint ? 'text-rose-700' : ($isDone ? 'text-[#78533B]' : ($isCurrent ? 'text-[#1F1510]' : 'text-[#8C7D73]'))); ?>">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isStopPoint): ?>
                            <span class="w-6 h-6 rounded-full bg-rose-600 text-white flex items-center justify-center ring-4 ring-rose-600/15">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                            </span>
                        <?php elseif($isDone): ?>
                            <span class="w-6 h-6 rounded-full <?php echo e($isSelesai ? 'bg-emerald-600' : 'bg-[#78533B]'); ?> text-white flex items-center justify-center">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                        <?php elseif($isCurrent): ?>
                            <span class="w-6 h-6 rounded-full <?php echo e($isSiap ? 'bg-emerald-600 ring-4 ring-emerald-600/15' : 'bg-[#78533B] ring-4 ring-[#78533B]/15'); ?> text-white flex items-center justify-center text-[10px] font-bold">
                                <?php echo e($no); ?>

                            </span>
                        <?php else: ?>
                            <span class="w-6 h-6 rounded-full border border-[#E5DDD2] bg-[#FAF7F2] flex items-center justify-center text-[10px] font-bold">
                                <?php echo e($no); ?>

                            </span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <span><?php echo e($labelLangkah); ?></span>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($no < 5): ?>
                        <div class="<?php echo e((!$isTerminalError && $stepAktif > $no) ? 'h-[2px] ' . ($isSelesai ? 'bg-emerald-600' : 'bg-[#78533B]') : 'h-[1px] bg-[#E5DDD2]'); ?> flex-1 mx-3"></div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- Dynamic Status Confirmation Hero Header -->
        <div class="text-center py-4 space-y-3">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isTerminalError): ?>
                <div class="w-16 h-16 rounded-full bg-rose-100 p-2 mx-auto flex items-center justify-center">
                    <div class="w-full h-full rounded-full bg-rose-600 text-white flex items-center justify-center shadow-md">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </div>
                </div>
            <?php elseif($isMenungguBayar): ?>
                <div class="w-16 h-16 rounded-full bg-amber-100 p-2 mx-auto flex items-center justify-center">
                    <div class="w-full h-full rounded-full bg-amber-600 text-white flex items-center justify-center shadow-md">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <h2 class="text-2xl sm:text-4xl font-extrabold text-[#1F1510] tracking-tight"><?php echo e($heroTitle); ?></h2>
            <p class="text-xs sm:text-sm text-[#6E6056] max-w-lg mx-auto leading-relaxed">
                <?php echo $heroSubtitle; ?>

            </p>
            <div class="pt-1 flex flex-wrap items-center justify-center gap-2.5">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border text-[10.5px] font-bold uppercase tracking-wider <?php echo e($badgeClass); ?>">
                    <span class="w-2 h-2 rounded-full <?php echo e($dotClass); ?>"></span>
                    <span><?php echo e($badgeText); ?></span>
                </span>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isMenungguBayar): ?>
                    <a href="<?php echo e(route('pelanggan.pembayaran', ['kode' => $pesanan->kode])); ?>" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-[#78533B] hover:bg-[#5E3E2A] text-white text-[10.5px] font-bold uppercase tracking-wider transition shadow-sm">
                        <span>Selesaikan Pembayaran</span>
                        <span>&rarr;</span>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isMenungguBayar || $isTerminalError): ?>
    <!-- 2-Column Split Grid (Ticket + WiFi Lounge/Points) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Order Ticket Card -->
        <div class="lg:col-span-7 bg-[#FAF6F0] rounded-3xl border border-[#EAE2D7] p-6 space-y-5 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-[#8C7A6B] block">Kode Pesanan</span>
                    <div class="flex items-center gap-2 mt-0.5">
                        <span class="font-mono text-xl sm:text-2xl font-extrabold text-[#1F1510]">#<?php echo e($pesanan->kode); ?></span>
                        <button type="button" onclick="salinTeks('#<?php echo e($pesanan->kode); ?>', 'Kode Pesanan')" title="Salin Kode Pesanan" class="p-1.5 rounded-lg bg-white border border-[#E5DDD2] text-[#78533B] hover:bg-[#EFE7DB] transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        </button>
                    </div>
                </div>
                <div class="sm:text-right">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-[#8C7A6B] block">Waktu Transaksi</span>
                    <span class="text-xs font-bold text-[#1F1510] mt-1 block"><?php echo e(waktu_wib($pesanan->dibuat_pada)); ?></span>
                </div>
            </div>

            <!-- Service & Payment Sub-cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div class="bg-white rounded-2xl border border-[#EAE2D7] p-4">
                    <div class="text-xs">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#8C7A6B] block">Opsi Layanan</span>
                        <p class="font-bold text-[#1F1510] mt-0.5"><?php echo e($pesanan->jenis_layanan->label()); ?></p>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan->meja): ?>
                            <p class="text-[11px] text-[#6E6056]">Santap di <?php echo e($pesanan->meja->nomor_meja); ?> (<?php echo e($pesanan->meja->area); ?>)</p>
                        <?php elseif($pesanan->alamat_pengiriman_snapshot): ?>
                            <p class="text-[11px] text-[#6E6056] line-clamp-2"><?php echo e($pesanan->alamat_pengiriman_snapshot); ?></p>
                        <?php else: ?>
                            <p class="text-[11px] text-[#6E6056]"><?php echo e($pesanan->waktu_ambil ?? 'Counter Pick-Up Sembada'); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#EAE2D7] p-4">
                    <div class="text-xs">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#8C7A6B] block">Metode Pembayaran</span>
                        <p class="font-bold text-[#1F1510] mt-0.5"><?php echo e($pesanan->metode_bayar->label()); ?></p>
                        <p class="text-[11px] font-semibold mt-0.5 <?php echo e($isMenungguBayar ? 'text-amber-700' : ($isTerminalError ? 'text-rose-700' : 'text-emerald-700')); ?>">
                            &bull; <?php echo e($isMenungguBayar ? 'Menunggu Konfirmasi' : ($isTerminalError ? $pesanan->status->label() : 'Lunas Terverifikasi')); ?>

                        </p>
                    </div>
                </div>
            </div>

            <!-- Dark Espresso Queue & Table QR Ticket Box -->
            <div class="bg-[#2D1F17] text-white rounded-2xl p-5 flex items-center justify-between gap-4 shadow-md">
                <div class="space-y-1">
                    <span class="text-[9.5px] font-bold uppercase tracking-[0.2em] text-[#C5A880] block"><?php echo e($tiketLabel); ?></span>
                    <h3 class="text-sm sm:text-base font-extrabold leading-snug"><?php echo e($tiketJudul); ?></h3>
                    <p class="text-[11px] text-[#C8BCAE]"><?php echo e($tiketSub); ?></p>
                </div>
                <div class="bg-white p-2 rounded-xl shrink-0">
                    <svg viewBox="0 0 15 15" class="w-14 h-14" shape-rendering="crispEdges">
                        <rect width="15" height="15" fill="#FFFFFF"/>
                        <path fill="#1F1510" d="M0,0 h5 v5 h-5 z M1,1 v3 h3 v-3 z M2,2 h1 v1 h-1 z"/>
                        <path fill="#1F1510" d="M10,0 h5 v5 h-5 z M11,1 v3 h3 v-3 z M12,2 h1 v1 h-1 z"/>
                        <path fill="#1F1510" d="M0,10 h5 v5 h-5 z M1,11 v3 h3 v-3 z M2,12 h1 v1 h-1 z"/>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($r = 0; $r < 15; $r++): ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($c = 0; $c < 15; $c++): ?>
                                <?php $inF = ($r < 6 && $c < 6) || ($r < 6 && $c > 8) || ($r > 8 && $c < 6); ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$inF && (hexdec($seedHash[($r * 15 + $c) % 32]) % 2 === 1)): ?>
                                    <rect x="<?php echo e($c); ?>" y="<?php echo e($r); ?>" width="1" height="1" fill="#1F1510"/>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </svg>
                </div>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan->riwayatStatus->isNotEmpty()): ?>
                <div class="bg-white rounded-2xl border border-[#EAE2D7] p-4 space-y-2.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#8C7A6B] block">Jejak Progres Pesanan</span>
                    <div class="space-y-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $pesanan->riwayatStatus->sortByDesc('waktu')->values(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $riw): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $riwEnum = \App\Enums\StatusPesanan::tryFrom((string) $riw->status_baru);
                            ?>
                            <div class="flex items-start justify-between gap-3 text-[11px] <?php echo e(!$loop->last ? 'pb-2 border-b border-[#F2ECE3]' : ''); ?>">
                                <div class="flex items-start gap-2 min-w-0">
                                    <span class="w-1.5 h-1.5 rounded-full mt-1.5 shrink-0 <?php echo e($loop->first && $isSelesai ? 'bg-emerald-600' : ($loop->first ? 'bg-[#78533B]' : 'bg-[#D6CBBF]')); ?>"></span>
                                    <div class="min-w-0">
                                        <span class="font-bold text-[#1F1510]"><?php echo e($riwEnum?->label() ?? ucfirst(str_replace('_', ' ', (string) $riw->status_baru))); ?></span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($riw->catatan): ?>
                                            <span class="text-[#6E6056]"> &mdash; <?php echo e($riw->catatan); ?></span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>
                                <span class="font-mono text-[10px] text-[#8C7A6B] shrink-0"><?php echo e(waktu_wib($riw->waktu, 'H:i')); ?> WIB</span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <!-- Right Stack: WiFi Guest Lounge + Loyalty Beans Points -->
        <div class="lg:col-span-5 space-y-5">
            <!-- Sembada Guest Lounge WiFi Card -->
            <div class="bg-white rounded-3xl border border-[#EAE2D7] p-6 space-y-4 shadow-sm">
                <div>
                    <h3 class="text-sm font-extrabold text-[#1F1510]">Sembada Guest Lounge</h3>
                    <p class="text-[11px] text-[#786E65]">Koneksi berkecepatan tinggi gratis</p>
                </div>

                <p class="text-xs text-[#6E6056] leading-relaxed">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isSelesai): ?>
                        Nikmati kenyamanan bekerja santai atau alunan musik akustik kami selama bersantap di kedai.
                    <?php else: ?>
                        Nikmati kenyamanan bekerja santai atau alunan musik akustik kami sambil menunggu hidangan.
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </p>

                <div class="bg-[#FAF7F2] rounded-2xl border border-[#EAE2D7] p-4 space-y-2.5 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-[#786E65]">Nama SSID:</span>
                        <span class="font-bold text-[#1F1510]">Sembada-Guest</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[#786E65]">Kata Sandi:</span>
                        <div class="flex items-center gap-2">
                            <span class="font-mono font-bold text-[#1F1510]">kopisembada</span>
                            <button type="button" onclick="salinTeks('kopisembada', 'Kata Sandi WiFi')" class="text-[#78533B] hover:text-[#1F1510] cursor-pointer" title="Salin Kata Sandi">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Loyalty Sembada Points Earned Card -->
            <div class="bg-[#FDF8F1] rounded-3xl border border-[#EAE2D7] p-5 shadow-sm space-y-1.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[9.5px] font-bold uppercase tracking-[0.18em] text-[#8C5A3C]">Sembada Club</span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isSelesai && (int) $pesanan->poin_didapat > 0 && $pesanan->user?->member): ?>
                        <span class="px-2 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-[9.5px] font-bold">Aktif</span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <p class="text-xs font-extrabold text-[#1F1510]">+<?php echo e(number_format((int) $pesanan->poin_didapat)); ?> Sembada Points</p>
                <p class="text-[11px] text-[#786E65]">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isSelesai): ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan->user?->member): ?>
                            Telah dikreditkan ke dompet loyalitas member Anda.
                        <?php else: ?>
                            Transaksi selesai (poin loyalitas berlaku khusus akun Member Sembada).
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php elseif($isTerminalError): ?>
                        Poin tertahan dibatalkan karena transaksi tidak diselesaikan.
                    <?php else: ?>
                        Dicatat untuk dompet loyalitas member Anda saat pesanan selesai.
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Rincian Menu Dipesan Card -->
    <div class="bg-white rounded-3xl border border-[#EAE2D7] p-6 sm:p-8 shadow-sm space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-[#F2ECE3]">
            <div>
                <h3 class="text-base font-extrabold text-[#1F1510]">Rincian Menu Dipesan</h3>
                <p class="text-xs text-[#786E65]"><?php echo e($pesanan->items->count()); ?> Macam Hidangan &amp; Minuman Racikan</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-[#FAF6F0] border border-[#EAE2D7] text-[10px] font-bold uppercase tracking-wider text-[#78533B]">
                Total <?php echo e($totalQty); ?> Items
            </span>
        </div>

        <div class="divide-y divide-[#F2ECE3]">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $pesanan->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="py-4 first:pt-0 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-4 min-w-0">
                        <img src="<?php echo e($item->produk?->urlGambar() ?? asset('assets/images/kopi-arenian.jpg')); ?>" alt="<?php echo e($item->nama_produk_snapshot); ?>" class="w-12 h-12 rounded-xl object-cover shrink-0 border border-[#EAE2D7]">
                        <div class="min-w-0 space-y-1">
                            <p class="text-sm font-bold text-[#1F1510] truncate">
                                <?php echo e($item->nama_produk_snapshot); ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->nama_varian_snapshot): ?>
                                    <span class="font-semibold text-xs text-[#78533B]">(<?php echo e($item->nama_varian_snapshot); ?>)</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>
                            <div class="flex flex-wrap items-center gap-2 text-[11px] text-[#786E65]">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($item->modifier_snapshot)): ?>
                                    <span class="px-2 py-0.5 rounded bg-[#FAF7F2] border border-[#EAE2D7] text-[#5A4B40] font-medium">
                                        <?php echo e(collect($item->modifier_snapshot)->filter()->implode(' • ')); ?>

                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <span>Qty: <strong class="text-[#1F1510]"><?php echo e($item->qty); ?></strong></span>
                            </div>
                        </div>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-sm font-extrabold text-[#1F1510]"><?php echo e(format_rupiah($item->subtotal)); ?></p>
                        <p class="text-[11px] text-[#8C7A6B]">@ <?php echo e(format_rupiah($item->harga_satuan)); ?></p>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <!-- Barista Note + Financial Breakdown -->
        <div class="pt-5 border-t border-[#F2ECE3] grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
            <div class="md:col-span-6 bg-[#FAF6F0] rounded-2xl border border-[#EAE2D7] p-4 space-y-1.5">
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#8C7A6B] block">Catatan Barista</span>
                <p class="text-xs italic text-[#5A4B40] leading-relaxed">
                    "<?php echo e($pesanan->catatan ?: 'Semua sajian disiapkan berurutan dengan standar racikan segar kedai Sembada.'); ?>"
                </p>
            </div>

            <div class="md:col-span-6 space-y-2 text-xs">
                <div class="flex justify-between text-[#786E65]">
                    <span>Subtotal Hidangan</span>
                    <span class="font-semibold text-[#1F1510]"><?php echo e(format_rupiah($pesanan->subtotal)); ?></span>
                </div>
                <div class="flex justify-between text-[#786E65]">
                    <span>Pajak Resto (PB1 10%) &amp; Layanan</span>
                    <span class="font-semibold text-[#1F1510]"><?php echo e(format_rupiah($pesanan->biaya_layanan + $pesanan->pajak)); ?></span>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan->biaya_pengiriman > 0): ?>
                    <div class="flex justify-between text-[#786E65]">
                        <span>Biaya Pengiriman</span>
                        <span class="font-semibold text-[#1F1510]"><?php echo e(format_rupiah($pesanan->biaya_pengiriman)); ?></span>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan->diskon > 0): ?>
                    <div class="flex justify-between text-emerald-700 font-semibold">
                        <span>Diskon Voucher <?php echo e($pesanan->voucher ? '(' . $pesanan->voucher->kode . ')' : ''); ?></span>
                        <span>-<?php echo e(format_rupiah($pesanan->diskon)); ?></span>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="pt-3 border-t border-[#F2ECE3] flex items-baseline justify-between">
                    <span class="font-extrabold text-sm text-[#1F1510]">Total Pembayaran</span>
                    <div class="text-right">
                        <span class="text-xl font-extrabold text-[#1F1510]"><?php echo e(format_rupiah($pesanan->total_akhir)); ?></span>
                        <p class="text-[10px] text-[#786E65]">Status: <?php echo e($pesanan->status->label()); ?> melalui <?php echo e($pesanan->metode_bayar->label()); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Bottom Action Buttons -->
    <?php
        $pesanWaStruk = urlencode("Halo Sembada Coffee, ini struk pesanan saya:\nNo. Transaksi: #{$pesanan->kode}\nPemesan: {$pesanan->nama_pemesan}\nTotal: " . format_rupiah($pesanan->total_akhir) . "\nLihat struk: " . route('pelanggan.konfirmasi', ['kode' => $pesanan->kode]));
    ?>
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-3">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isMenungguBayar): ?>
                <a href="<?php echo e(route('pelanggan.pembayaran', ['kode' => $pesanan->kode])); ?>" class="inline-flex items-center justify-center rounded-full bg-[#78533B] hover:bg-[#5E3E2A] text-white px-5 py-3 text-xs font-bold transition shadow-md">
                    Lanjutkan Pembayaran &rarr;
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <a href="<?php echo e(route('pelanggan.struk.pdf', ['kode' => $pesanan->kode])); ?>" class="inline-flex items-center justify-center gap-2 rounded-full border border-[#E5DDD2] bg-white hover:bg-[#FAF7F2] px-5 py-3 text-xs font-bold text-[#1F1510] transition shadow-sm">
                <svg class="w-3.5 h-3.5 text-[#8C5A3C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Unduh Struk Resmi (PDF)</span>
            </a>
            <a href="https://wa.me/?text=<?php echo e($pesanWaStruk); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#25D366] hover:bg-[#20BA5A] text-white px-5 py-3 text-xs font-bold transition shadow-sm">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 2C6.496 2 2 6.505 2 12.052c0 1.97.57 3.816 1.564 5.385L2.094 22l4.734-1.437A9.97 9.97 0 0012.03 22c5.534 0 10.03-4.505 10.03-10.048C22.06 6.505 17.565 2 12.031 2zm5.836 14.237c-.244.686-1.427 1.319-1.97 1.378-.506.056-1.157.08-3.415-.853-2.71-1.12-4.44-3.864-4.576-4.045-.135-.181-1.096-1.458-1.096-2.78 0-1.323.693-1.974.94-2.24.246-.266.536-.333.715-.333.178 0 .356.002.511.01.166.008.388-.063.606.463.224.542.766 1.868.833 2.003.067.135.111.293.022.47-.089.178-.133.289-.267.444-.133.156-.28.349-.4.469-.133.133-.271.277-.117.542.155.265.688 1.134 1.474 1.834 1.013.901 1.868 1.18 2.134 1.313.267.133.422.111.578-.067.155-.178.666-.777.844-1.044.178-.266.356-.222.6-.133.244.089 1.554.733 1.821.866.267.133.444.2.511.311.066.111.066.644-.178 1.33z"/></svg>
                <span>Bagikan ke WhatsApp</span>
            </a>
            <a href="<?php echo e(auth()->check() ? route('akun.riwayat') : route('pelanggan.lacak', ['kode' => $pesanan->kode])); ?>" class="inline-flex items-center justify-center rounded-full border border-[#E5DDD2] bg-white hover:bg-[#FAF7F2] px-5 py-3 text-xs font-bold text-[#1F1510] transition shadow-sm">
                <?php echo e(auth()->check() ? 'Riwayat Pesanan' : 'Lacak Progres Barista'); ?>

            </a>
        </div>

        <a href="<?php echo e(route('pelanggan.katalog')); ?>" class="inline-flex items-center justify-center rounded-full bg-[#2B1F18] hover:bg-[#78533B] text-white px-6 py-3 text-xs font-bold transition shadow-md">
            Pesan Menu Tambahan &rarr;
        </a>
    </div>

    <!-- WhatsApp Concierge Bar -->
    <div class="rounded-full bg-[#FAF6F0] border border-[#EAE2D7] px-6 py-3 text-center text-xs text-[#6E6056]">
        Butuh bantuan dengan pesanan Anda? Hubungi Barista Meja melalui
        <a href="<?php echo e(route('pelanggan.bantuan')); ?>" class="font-bold text-[#78533B] hover:underline">WhatsApp Concierge (+62 822-9919-8848)</a>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/livewire/pelanggan/panel-konfirmasi-livewire.blade.php ENDPATH**/ ?>