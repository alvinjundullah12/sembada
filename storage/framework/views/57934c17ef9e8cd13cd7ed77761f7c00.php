<?php
    $stepAktif = 1;
    $dibatalkan = false;
    $selesai = false;
    $statusVal = '';
    if ($pesanan) {
        $statusVal = $pesanan->status?->value ?? '';
        $dibatalkan = in_array($statusVal, ['dibatalkan', 'kedaluwarsa'], true);
        $selesai = $statusVal === 'selesai';
        $stepAktif = match($statusVal) {
            'menunggu_pembayaran' => 2,
            'lunas' => 3,
            'diproses' => 4,
            'siap_diambil', 'dikirim' => 5,
            'selesai' => 6,
            default => 3,
        };
    }

    $sudahFinal = $selesai || $dibatalkan;

    $isDelivery = $pesanan?->jenis_layanan?->value === 'delivery';
    $isDineIn = $pesanan?->jenis_layanan?->value === 'dine_in';

    $persenProgress = match ($statusVal) {
        'menunggu_pembayaran' => 15,
        'lunas' => 35,
        'diproses' => 60,
        'siap_diambil', 'dikirim' => 84,
        'selesai' => 100,
        default => 10,
    };

    $liveHeadline = match ($statusVal) {
        'menunggu_pembayaran' => 'Menunggu Pembayaran Diselesaikan',
        'lunas' => 'Dapur & Barista Mengonfirmasi Pesanan',
        'diproses' => 'Barista Sedang Meracik Pesanan Anda',
        'siap_diambil' => $isDineIn ? 'Pesanan Siap Diantar ke Meja Anda!' : 'Pesanan Siap Diambil di Counter!',
        'dikirim' => 'Kurir Sedang Menuju Lokasi Anda!',
        'selesai' => 'Pesanan Telah Tiba & Diserahkan!',
        'dibatalkan', 'kedaluwarsa' => 'Pesanan ' . ($pesanan?->status?->label() ?? 'Dibatalkan'),
        default => 'Lacak Pesanan Real-Time',
    };

    $liveEta = match ($statusVal) {
        'menunggu_pembayaran' => 'Batas bayar 15 menit',
        'lunas' => $isDelivery ? 'Estimasi 25–35 menit' : 'Estimasi 10–15 menit',
        'diproses' => $isDelivery ? 'Estimasi 20–25 menit' : 'Estimasi 5–10 menit',
        'siap_diambil' => 'Siap sekarang',
        'dikirim' => 'Estimasi tiba 8–15 menit',
        'selesai' => 'Selesai',
        default => '-',
    };

    $latKedai = -6.278550;
    $lngKedai = 106.862420;
    $latTujuan = (float) ($pesanan?->alamat?->latitude ?? -6.271200);
    $lngTujuan = (float) ($pesanan?->alamat?->longitude ?? 106.868500);
    if ($latTujuan === $latKedai && $lngTujuan === $lngKedai) {
        $latTujuan = -6.271200;
        $lngTujuan = 106.868500;
    }

    $pinCoords = match($statusVal) {
        'menunggu_pembayaran' => ['cx' => 115, 'cy' => 115, 'label' => 'Kedai Sembada (Menunggu Pembayaran)'],
        'lunas' => ['cx' => 210, 'cy' => 165, 'label' => 'Dapur / Slow Bar Mengonfirmasi'],
        'diproses' => ['cx' => 410, 'cy' => 145, 'label' => 'Sedang Disiapkan Barista / Kitchen'],
        'siap_diambil' => ['cx' => 680, 'cy' => 195, 'label' => 'Pesanan Siap Disajikan / Diambil'],
        'dikirim' => ['cx' => 560, 'cy' => 172, 'label' => 'Kurir Dalam Perjalanan'],
        'selesai' => ['cx' => 680, 'cy' => 195, 'label' => 'Pesanan Telah Diserahkan · Selesai'],
        'dibatalkan', 'kedaluwarsa' => ['cx' => 115, 'cy' => 115, 'label' => 'Pesanan ' . ($pesanan?->status?->label() ?? 'Dibatalkan')],
        default => ['cx' => 115, 'cy' => 115, 'label' => 'Kedai Sembada Kramat Jati'],
    };
?>

<div <?php if($pesanan && !$sudahFinal): ?> wire:poll.3s="muatPesanan" <?php endif; ?> class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-6">
    <!-- Breadcrumb & Title -->
    <nav class="flex items-center gap-2 text-xs text-[#786E65] mb-2">
        <a href="<?php echo e(route('beranda')); ?>" class="hover:text-[#1F1A16] transition">Beranda</a>
        <span>&rsaquo;</span>
        <a href="<?php echo e(route('pelanggan.keranjang')); ?>" class="hover:text-[#1F1A16] transition">Keranjang</a>
        <span>&rsaquo;</span>
        <span class="text-[#1F1A16] font-semibold">Lacak Pesanan</span>
    </nav>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1F1A16] tracking-tight">
            Status &amp; Lacak Pesanan
        </h1>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan): ?>
            <div class="flex items-center gap-2 flex-wrap">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full <?php echo e($dibatalkan ? 'bg-rose-50 border-rose-200 text-rose-700' : ($selesai ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-[#FAF7F2] border-[#EFEAE2] text-[#8C5A3C]')); ?> border text-xs font-bold">
                    <span class="w-2 h-2 rounded-full <?php echo e($dibatalkan ? 'bg-rose-500' : ($selesai ? 'bg-emerald-600' : 'bg-emerald-500 animate-pulse')); ?>"></span>
                    <?php echo e($pesanan->status?->label() ?? 'Diproses'); ?>

                </span>
                <a href="<?php echo e(route('pelanggan.konfirmasi', ['kode' => $pesanan->kode])); ?>" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white hover:bg-[#FAF7F2] border border-[#EFEAE2] text-xs font-bold text-[#1F1A16] transition">
                    Lihat Tiket &amp; Struk &rarr;
                </a>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <?php
        $isPickUp = $pesanan?->jenis_layanan?->value === 'pick_up';
        $stepperSteps = $isDelivery
            ? [
                1 => 'Layanan & Alamat',
                2 => 'Pembayaran',
                3 => 'Konfirmasi',
                4 => 'Diracik & Dikemas',
                5 => 'Pengantaran Kurir',
            ]
            : ($isDineIn
                ? [
                    1 => 'Pilih Area Meja',
                    2 => 'Pembayaran',
                    3 => 'Konfirmasi',
                    4 => 'Diracik Barista',
                    5 => 'Saji di Meja',
                ]
                : [
                    1 => 'Opsi Pick-Up',
                    2 => 'Pembayaran',
                    3 => 'Konfirmasi',
                    4 => 'Diracik & Dikemas',
                    5 => 'Ambil di Counter',
                ]);
    ?>
    <!-- 5-Step Dynamic Stepper -->
    <div class="bg-white rounded-2xl border border-[#EFEAE2] p-4 shadow-[0_2px_12px_rgba(0,0,0,0.02)] overflow-x-auto">
        <div class="flex items-center justify-between min-w-[680px] text-xs font-semibold">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $stepperSteps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $no => $lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $isDone = !$dibatalkan && $stepAktif > $no;
                    $isCurrent = !$dibatalkan && $stepAktif === $no;
                ?>
                <div class="flex items-center gap-2 <?php echo e($dibatalkan && $no === 2 ? 'text-rose-700' : ($isDone || $isCurrent ? ($selesai ? 'text-emerald-800' : 'text-[#8C5A3C]') : 'text-[#A68F80]')); ?>">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dibatalkan && $no === 2): ?>
                        <span class="w-6 h-6 rounded-full flex items-center justify-center bg-rose-600 text-white">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        </span>
                    <?php elseif($isDone): ?>
                        <span class="w-6 h-6 rounded-full flex items-center justify-center <?php echo e($selesai ? 'bg-emerald-600' : 'bg-[#78533B]'); ?> text-white">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </span>
                    <?php elseif($isCurrent): ?>
                        <span class="w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold bg-[#78533B] text-white ring-4 ring-[#78533B]/15">
                            <?php echo e($no); ?>

                        </span>
                    <?php else: ?>
                        <span class="w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold border border-[#EFEAE2] bg-[#FAF7F2]">
                            <?php echo e($no); ?>

                        </span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <span class="whitespace-nowrap"><?php echo e($lbl); ?></span>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($no < 5): ?>
                    <div class="<?php echo e($isDone ? 'h-[2px] ' . ($selesai ? 'bg-emerald-600' : 'bg-[#78533B]') : 'h-[1.5px] bg-[#EFEAE2]'); ?> flex-1 mx-2.5"></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <!-- Tracking Search Bar -->
    <div class="bg-white rounded-2xl border border-[#EFEAE2] p-5 shadow-[0_2px_12px_rgba(0,0,0,0.02)]">
        <form wire:submit="cariPesanan" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
            <div class="flex-1">
                <label class="block text-[11px] font-bold text-[#1F1A16] mb-1">No. Pesanan</label>
                <input
                    type="text"
                    wire:model="kodeCari"
                    placeholder="#SMB-2026-8891"
                    class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/60 focus:bg-white px-4 py-2.5 text-xs font-mono font-bold uppercase text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none"
                >
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!auth()->check()): ?>
                <div class="sm:w-56">
                    <label class="block text-[11px] font-bold text-[#1F1A16] mb-1">4 Digit Akhir No. HP (Opsional)</label>
                    <input
                        type="text"
                        wire:model="teleponVerifikasi"
                        maxlength="4"
                        placeholder="Contoh: 7890"
                        class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/60 focus:bg-white px-4 py-2.5 text-xs font-mono text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none"
                    >
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <button type="submit" class="rounded-xl bg-[#78533B] hover:bg-[#5E3E2A] text-white px-8 py-2.5 text-xs font-bold transition shadow-sm h-[42px] cursor-pointer">
                Lacak
            </button>
        </form>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanGalat): ?>
            <p class="mt-2.5 text-xs font-semibold text-rose-600"><?php echo e($pesanGalat); ?></p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <!-- Gojek-Style Real-Time Animated Order Status Tracker -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan): ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isDelivery && $statusVal === 'dikirim'): ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan->pengiriman?->status === 'tiba'): ?>
                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="text-xs font-extrabold text-emerald-900">✓ Pesanan Telah Anda Konfirmasi Diterima</div>
                        <p class="text-[11px] text-emerald-700 mt-0.5">
                            Dikonfirmasi pada <?php echo e($pesanan->pengiriman->tiba_pada?->format('H.i') ?? now()->format('H.i')); ?> WIB. Menunggu kasir menyelesaikan pesanan.
                        </p>
                    </div>
                </div>
            <?php else: ?>
                <div class="rounded-2xl bg-indigo-50 border border-indigo-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="text-xs font-extrabold text-indigo-950">Pesanan Sedang Dalam Pengantaran Kurir</div>
                        <p class="text-[11px] text-indigo-700 mt-0.5">
                            Sudah menerima pesanan? Tekan tombol di samping untuk mengonfirmasi agar kasir dapat menyelesaikan pesanan.
                        </p>
                    </div>
                    <button type="button"
                            wire:click="konfirmasiPesananDiterima"
                            wire:loading.attr="disabled"
                            class="shrink-0 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition cursor-pointer">
                        <span>✓ Pesanan Sudah Diterima</span>
                    </button>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php
            // Pemetaan tahap yang akurat per jenis layanan agar tidak ada step hantu / bug status
            if ($isDelivery) {
                $tahapAktif = match ($statusVal) {
                    'menunggu_pembayaran' => 0,
                    'lunas' => 1,
                    'diproses' => 2,
                    'siap_diambil' => 3,
                    'dikirim' => 4,
                    'selesai' => 5,
                    default => 1,
                };
                $checkpointPositions = [10, 32, 54, 76, 96];
                $persenGojek = match ($tahapAktif) {
                    0 => 4,
                    1 => 10,
                    2 => 32,
                    3 => 54,
                    4 => 76,
                    5 => 100,
                    default => 10,
                };
                $layananBadge = 'Pemesanan Online · Delivery';
                $layananIcon = 'two_wheeler';
                $trackStartIcon = 'storefront';
                $trackStartLabel = 'Kedai Sembada';
                $trackEndIcon = 'location_on';
                $trackEndLabel = 'Alamat Tujuan';
                $markerIcon = match ($statusVal) {
                    'lunas' => 'receipt_long',
                    'diproses' => 'coffee_maker',
                    'siap_diambil' => 'inventory_2',
                    'dikirim' => 'two_wheeler',
                    'selesai' => 'check',
                    default => 'local_cafe',
                };
                $tahapanGojek = [
                    [
                        'no' => 1,
                        'judul' => 'Pesanan Diterima',
                        'icon' => 'receipt_long',
                        'ket' => $tahapAktif > 1 ? 'Dikonfirmasi kasir' : ($tahapAktif === 1 ? 'Masuk antrean kasir...' : 'Menunggu bayar'),
                        'waktu' => $pesanan->dibayar_pada ? waktu_wib($pesanan->dibayar_pada, 'H.i') : null,
                        'done' => $tahapAktif > 1,
                        'active' => $tahapAktif === 1,
                        'anim' => 'animate-sembada-float',
                    ],
                    [
                        'no' => 2,
                        'judul' => 'Diracik & Dikemas',
                        'icon' => 'coffee_maker',
                        'ket' => $tahapAktif > 2 ? 'Selesai diracik & disegel' : ($tahapAktif === 2 ? 'Barista sedang meracik...' : 'Menunggu antrean'),
                        'waktu' => $pesanan->diproses_pada ? waktu_wib($pesanan->diproses_pada, 'H.i') : null,
                        'done' => $tahapAktif > 2,
                        'active' => $tahapAktif === 2,
                        'anim' => 'animate-sembada-float',
                    ],
                    [
                        'no' => 3,
                        'judul' => 'Siap Diantar',
                        'icon' => 'inventory_2',
                        'ket' => $tahapAktif > 3 ? 'Diserahkan ke kurir' : ($tahapAktif === 3 ? 'Menunggu kurir menjemput...' : 'Menunggu racikan'),
                        'waktu' => $pesanan->siap_pada ? waktu_wib($pesanan->siap_pada, 'H.i') : null,
                        'done' => $tahapAktif > 3,
                        'active' => $tahapAktif === 3,
                        'anim' => 'animate-sembada-bag-swing',
                    ],
                    [
                        'no' => 4,
                        'judul' => 'Dalam Perjalanan',
                        'icon' => 'two_wheeler',
                        'ket' => $tahapAktif > 4 ? 'Kurir tiba di tujuan' : ($tahapAktif === 4 ? 'Kurir meluncur ke lokasi...' : 'Menunggu pengantaran'),
                        'waktu' => $pesanan->dikirim_pada ? waktu_wib($pesanan->dikirim_pada, 'H.i') : null,
                        'done' => $tahapAktif > 4,
                        'active' => $tahapAktif === 4,
                        'anim' => 'animate-sembada-scooter',
                    ],
                    [
                        'no' => 5,
                        'judul' => 'Sampai & Diterima',
                        'icon' => 'verified',
                        'ket' => $tahapAktif >= 5 ? 'Pesanan telah diterima!' : 'Menunggu penyelesaian',
                        'waktu' => $pesanan->selesai_pada ? waktu_wib($pesanan->selesai_pada, 'H.i') : null,
                        'done' => $tahapAktif >= 5,
                        'active' => false,
                        'anim' => '',
                    ],
                ];
            } elseif ($isDineIn) {
                $tahapAktif = match ($statusVal) {
                    'menunggu_pembayaran' => 0,
                    'lunas' => 1,
                    'diproses' => 2,
                    'siap_diambil' => 3,
                    'selesai' => 4,
                    default => 1,
                };
                $checkpointPositions = [12, 40, 68, 96];
                $persenGojek = match ($tahapAktif) {
                    0 => 4,
                    1 => 12,
                    2 => 40,
                    3 => 68,
                    4 => 100,
                    default => 12,
                };
                $layananBadge = 'Makan di Tempat · Dine-In';
                $layananIcon = 'table_restaurant';
                $trackStartIcon = 'storefront';
                $trackStartLabel = 'Bar & Dapur Sembada';
                $trackEndIcon = 'table_restaurant';
                $trackEndLabel = 'Meja Anda (' . ($pesanan->meja?->area ?? 'Indoor') . ')';
                $markerIcon = match ($statusVal) {
                    'lunas' => 'receipt_long',
                    'diproses' => 'coffee_maker',
                    'siap_diambil' => 'room_service',
                    'selesai' => 'check',
                    default => 'restaurant',
                };
                $tahapanGojek = [
                    [
                        'no' => 1,
                        'judul' => 'Pesanan Diterima',
                        'icon' => 'receipt_long',
                        'ket' => $tahapAktif > 1 ? 'Dikonfirmasi kasir' : ($tahapAktif === 1 ? 'Masuk antrean bar...' : 'Menunggu bayar'),
                        'waktu' => $pesanan->dibayar_pada ? waktu_wib($pesanan->dibayar_pada, 'H.i') : null,
                        'done' => $tahapAktif > 1,
                        'active' => $tahapAktif === 1,
                        'anim' => 'animate-sembada-float',
                    ],
                    [
                        'no' => 2,
                        'judul' => 'Sedang Diracik',
                        'icon' => 'coffee_maker',
                        'ket' => $tahapAktif > 2 ? 'Selesai disiapkan barista' : ($tahapAktif === 2 ? 'Barista & dapur meracik...' : 'Menunggu antrean'),
                        'waktu' => $pesanan->diproses_pada ? waktu_wib($pesanan->diproses_pada, 'H.i') : null,
                        'done' => $tahapAktif > 2,
                        'active' => $tahapAktif === 2,
                        'anim' => 'animate-sembada-float',
                    ],
                    [
                        'no' => 3,
                        'judul' => 'Diantar ke Meja',
                        'icon' => 'room_service',
                        'ket' => $tahapAktif > 3 ? 'Sudah diantarkan ke meja' : ($tahapAktif === 3 ? 'Pramusaji menuju meja Anda...' : 'Menunggu racikan'),
                        'waktu' => $pesanan->siap_pada ? waktu_wib($pesanan->siap_pada, 'H.i') : null,
                        'done' => $tahapAktif > 3,
                        'active' => $tahapAktif === 3,
                        'anim' => 'animate-sembada-tray-glide',
                    ],
                    [
                        'no' => 4,
                        'judul' => 'Tersaji di Meja',
                        'icon' => 'restaurant',
                        'ket' => $tahapAktif >= 4 ? 'Selamat menikmati hidangan!' : 'Menunggu penyajian',
                        'waktu' => $pesanan->selesai_pada ? waktu_wib($pesanan->selesai_pada, 'H.i') : null,
                        'done' => $tahapAktif >= 4,
                        'active' => false,
                        'anim' => '',
                    ],
                ];
            } else {
                // Pick Up / Take Away
                $tahapAktif = match ($statusVal) {
                    'menunggu_pembayaran' => 0,
                    'lunas' => 1,
                    'diproses' => 2,
                    'siap_diambil' => 3,
                    'selesai' => 4,
                    default => 1,
                };
                $checkpointPositions = [12, 40, 68, 96];
                $persenGojek = match ($tahapAktif) {
                    0 => 4,
                    1 => 12,
                    2 => 40,
                    3 => 68,
                    4 => 100,
                    default => 12,
                };
                $layananBadge = 'Dibawa Pulang · Take Away';
                $layananIcon = 'shopping_bag';
                $trackStartIcon = 'storefront';
                $trackStartLabel = 'Dapur Sembada';
                $trackEndIcon = 'shopping_bag';
                $trackEndLabel = 'Counter Pick-Up';
                $markerIcon = match ($statusVal) {
                    'lunas' => 'receipt_long',
                    'diproses' => 'takeout_dining',
                    'siap_diambil' => 'shopping_bag',
                    'selesai' => 'check',
                    default => 'shopping_bag',
                };
                $tahapanGojek = [
                    [
                        'no' => 1,
                        'judul' => 'Pesanan Diterima',
                        'icon' => 'receipt_long',
                        'ket' => $tahapAktif > 1 ? 'Dikonfirmasi kasir' : ($tahapAktif === 1 ? 'Masuk antrean kasir...' : 'Menunggu bayar'),
                        'waktu' => $pesanan->dibayar_pada ? waktu_wib($pesanan->dibayar_pada, 'H.i') : null,
                        'done' => $tahapAktif > 1,
                        'active' => $tahapAktif === 1,
                        'anim' => 'animate-sembada-float',
                    ],
                    [
                        'no' => 2,
                        'judul' => 'Diracik & Dikemas',
                        'icon' => 'takeout_dining',
                        'ket' => $tahapAktif > 2 ? 'Selesai dikemas rapi' : ($tahapAktif === 2 ? 'Barista meracik & mengemas...' : 'Menunggu antrean'),
                        'waktu' => $pesanan->diproses_pada ? waktu_wib($pesanan->diproses_pada, 'H.i') : null,
                        'done' => $tahapAktif > 2,
                        'active' => $tahapAktif === 2,
                        'anim' => 'animate-sembada-float',
                    ],
                    [
                        'no' => 3,
                        'judul' => 'Siap di Counter',
                        'icon' => 'shopping_bag',
                        'ket' => $tahapAktif > 3 ? 'Telah diambil di counter' : ($tahapAktif === 3 ? 'Silakan ambil di Pick-Up Counter!' : 'Menunggu kemasan'),
                        'waktu' => $pesanan->siap_pada ? waktu_wib($pesanan->siap_pada, 'H.i') : null,
                        'done' => $tahapAktif > 3,
                        'active' => $tahapAktif === 3,
                        'anim' => 'animate-sembada-bag-swing',
                    ],
                    [
                        'no' => 4,
                        'judul' => 'Sudah Diambil',
                        'icon' => 'verified',
                        'ket' => $tahapAktif >= 4 ? 'Terima kasih telah mampir!' : 'Menunggu pengambilan',
                        'waktu' => $pesanan->selesai_pada ? waktu_wib($pesanan->selesai_pada, 'H.i') : null,
                        'done' => $tahapAktif >= 4,
                        'active' => false,
                        'anim' => '',
                    ],
                ];
            }

            $judulGojek = match ($statusVal) {
                'menunggu_pembayaran' => 'Menunggu Pembayaran Diselesaikan',
                'lunas' => 'Pesanan Diterima!',
                'diproses' => $isDineIn ? 'Barista & Dapur Sedang Meracik' : 'Pesanan Sedang Diracik & Dikemas',
                'siap_diambil' => $isDelivery
                    ? 'Pesanan Siap Diantar Kurir'
                    : ($isDineIn ? 'Pesanan Sedang Diantar ke Meja Anda!' : 'Pesanan Siap Diambil di Counter!'),
                'dikirim' => 'Kurir Sedang Menuju Lokasi Anda',
                'selesai' => $isDineIn
                    ? 'Pesanan Tersaji di Meja Anda!'
                    : ($isDelivery ? 'Pesanan Telah Sampai & Diterima!' : 'Pesanan Telah Diambil!'),
                'dibatalkan', 'kedaluwarsa' => 'Pesanan ' . ($pesanan->status?->label() ?? 'Dibatalkan'),
                default => 'Memantau Status Pesanan',
            };

            $subJudulGojek = match ($statusVal) {
                'menunggu_pembayaran' => 'Selesaikan pembayaran agar pesanan segera diterima oleh kasir & barista.',
                'lunas' => 'Pembayaran terkonfirmasi! Pesanan Anda telah diterima dan masuk antrean barista.',
                'diproses' => $isDineIn
                    ? 'Barista & Kitchen kami sedang meracik sajian hangat untuk meja Anda.'
                    : 'Barista & Kitchen kami sedang meracik dan mengemas pesanan Anda dengan rapi.',
                'siap_diambil' => $isDelivery
                    ? 'Pesanan sudah tersegel aman dan menunggu kurir Sembada Express.'
                    : ($isDineIn ? 'Sajian Anda sudah siap dan sedang dibawa pramusaji ke area meja Anda.' : 'Kantong pesanan Anda sudah siap di Pick-Up Counter. Tunjukkan kode pesanan saat mengambil.'),
                'dikirim' => 'Kurir Sembada Express sedang meluncur menuju alamat tujuan Anda.',
                'selesai' => $isDineIn
                    ? 'Selamat menikmati sajian Sembada! Terima kasih telah berkunjung.'
                    : 'Pesanan selesai dengan baik. Terima kasih telah memesan di Sembada!',
                default => 'Status diperbarui otomatis setiap 3 detik.',
            };
        ?>

        <style>
            .material-symbols-rounded {
                font-variation-settings: 'FILL' 1, 'wght' 500, 'GRAD' 0, 'opsz' 24;
                line-height: 1;
            }
            @keyframes sembadaShimmer {
                0% { transform: translateX(-100%); }
                100% { transform: translateX(250%); }
            }
            @keyframes sembadaScooterRide {
                0%, 100% { transform: translateY(0px) rotate(0deg); }
                25% { transform: translateY(-3px) rotate(-2deg); }
                75% { transform: translateY(1px) rotate(1.5deg); }
            }
            @keyframes sembadaTrayGlide {
                0%, 100% { transform: translateX(0px) translateY(0px); }
                50% { transform: translateX(4px) translateY(-3px); }
            }
            @keyframes sembadaBagSwing {
                0%, 100% { transform: rotate(0deg) translateY(0px); }
                25% { transform: rotate(-6deg) translateY(-2px); }
                75% { transform: rotate(6deg) translateY(-2px); }
            }
            @keyframes sembadaRoadMove {
                0% { background-position: 0 0; }
                100% { background-position: -48px 0; }
            }
            @keyframes sembadaSteam {
                0% { transform: translateY(4px) scaleX(0.9); opacity: 0; }
                40% { opacity: 0.85; }
                100% { transform: translateY(-10px) scaleX(1.15); opacity: 0; }
            }
            @keyframes sembadaFloat {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-5px); }
            }
            @keyframes sembadaWind {
                0% { transform: translateX(12px); opacity: 0; }
                40% { opacity: 0.9; }
                100% { transform: translateX(-18px); opacity: 0; }
            }
            @keyframes sembadaConfetti {
                0% { transform: translateY(4px) scale(0.6); opacity: 0; }
                30% { opacity: 1; }
                100% { transform: translateY(-12px) scale(1.1); opacity: 0; }
            }
            .animate-sembada-shimmer { animation: sembadaShimmer 1.6s infinite ease-in-out; }
            .animate-sembada-scooter { animation: sembadaScooterRide 0.65s infinite ease-in-out; }
            .animate-sembada-tray-glide { animation: sembadaTrayGlide 1.6s infinite ease-in-out; }
            .animate-sembada-bag-swing { animation: sembadaBagSwing 1.8s infinite ease-in-out; transform-origin: top center; }
            .animate-sembada-float { animation: sembadaFloat 2.2s infinite ease-in-out; }
            .animate-sembada-steam-1 { animation: sembadaSteam 1.8s infinite ease-out; }
            .animate-sembada-steam-2 { animation: sembadaSteam 1.8s 0.6s infinite ease-out; }
            .animate-sembada-steam-3 { animation: sembadaSteam 1.8s 1.2s infinite ease-out; }
            .animate-sembada-wind-1 { animation: sembadaWind 0.8s infinite linear; }
            .animate-sembada-wind-2 { animation: sembadaWind 0.8s 0.4s infinite linear; }
            .animate-sembada-confetti { animation: sembadaConfetti 2s infinite ease-out; }
            .animate-sembada-road {
                background-image: repeating-linear-gradient(90deg, #C59A58 0, #C59A58 16px, transparent 16px, transparent 32px);
                background-size: 48px 3px;
                animation: sembadaRoadMove 0.65s linear infinite;
            }
        </style>

        <div class="bg-white rounded-3xl border border-[#EFEAE2] overflow-hidden shadow-[0_12px_36px_rgba(31,21,16,0.07)]">
            <!-- Top Dark Espresso Live Banner with Service-Specific Animated Stage Scene -->
            <div style="background: linear-gradient(135deg, #221812 0%, #3A271D 100%);" class="p-5 sm:p-7 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-5 relative overflow-hidden">
                <div class="space-y-1.5 relative z-10">
                    <div class="flex flex-wrap items-center gap-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$sudahFinal): ?>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-500/20 border border-emerald-400/40 text-emerald-300 text-[10px] font-extrabold uppercase tracking-wider">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                                Live Real-Time
                            </span>
                        <?php elseif($dibatalkan): ?>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-500/20 border border-rose-400/40 text-rose-300 text-[10px] font-extrabold uppercase tracking-wider">
                                <?php echo e($pesanan->status?->label() ?? 'Dibatalkan'); ?>

                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-500/20 border border-emerald-400/40 text-emerald-300 text-[10px] font-extrabold uppercase tracking-wider">
                                ✓ Selesai
                            </span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#C59A58]/20 border border-[#C59A58]/35 text-[#F3D9B1] text-[10px] font-bold">
                            <span class="material-symbols-rounded text-[13px]"><?php echo e($layananIcon); ?></span>
                            <span><?php echo e($layananBadge); ?></span>
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full bg-white/10 border border-white/15 text-[#E2CAA6] text-[10px] font-bold">
                            <?php echo e($liveEta); ?>

                        </span>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white"><?php echo e($judulGojek); ?></h2>
                    <p class="text-xs text-[#D8CFC6] leading-relaxed max-w-xl"><?php echo e($subJudulGojek); ?></p>
                </div>

                <!-- Animated Stage Hero SVG (Distinct per Service Type & Stage) -->
                <div class="shrink-0 flex items-center justify-center relative z-10">
                    <div class="relative w-20 h-20 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center shadow-inner backdrop-blur-sm">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$sudahFinal && !$dibatalkan): ?>
                            <span class="absolute inset-0 rounded-2xl border border-[#C59A58]/40 animate-ping opacity-40"></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($statusVal === 'lunas'): ?>
                            
                            <svg class="w-11 h-11 animate-sembada-float" viewBox="0 0 48 48" fill="none">
                                <rect x="11" y="7" width="26" height="34" rx="4" fill="#FAF7F2" stroke="#C59A58" stroke-width="2"/>
                                <path d="M17 17h14M17 23h10" stroke="#78533B" stroke-width="2.2" stroke-linecap="round"/>
                                <circle cx="33" cy="33" r="8" fill="#10B981" stroke="#221812" stroke-width="2"/>
                                <path d="M29.5 33l2.2 2.2 4.3-4.4" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        <?php elseif($statusVal === 'diproses'): ?>
                            
                            <svg class="w-12 h-12" viewBox="0 0 48 48" fill="none">
                                <path class="animate-sembada-steam-1" d="M18 15c0-2.5 2-3.5 2-6" stroke="#E2CAA6" stroke-width="2" stroke-linecap="round"/>
                                <path class="animate-sembada-steam-2" d="M24 14c0-2.5 2-3.5 2-6" stroke="#E2CAA6" stroke-width="2" stroke-linecap="round"/>
                                <path class="animate-sembada-steam-3" d="M30 15c0-2.5 2-3.5 2-6" stroke="#E2CAA6" stroke-width="2" stroke-linecap="round"/>
                                <path d="M12 20h20v11a8 8 0 01-8 8h-4a8 8 0 01-8-8V20z" fill="#FAF7F2" stroke="#C59A58" stroke-width="2"/>
                                <path d="M32 22h3.5a3.5 3.5 0 010 7H32" stroke="#C59A58" stroke-width="2" stroke-linecap="round"/>
                                <path d="M15 24h14v4a5 5 0 01-5 5h-4a5 5 0 01-5-5v-4z" fill="#78533B"/>
                            </svg>
                        <?php elseif($statusVal === 'siap_diambil' && $isDineIn): ?>
                            
                            <svg class="w-12 h-12 animate-sembada-tray-glide" viewBox="0 0 48 48" fill="none">
                                <circle cx="24" cy="14" r="2.5" fill="#E2CAA6"/>
                                <path d="M10 31a14 14 0 0128 0H10z" fill="#C59A58" stroke="#FAF7F2" stroke-width="2"/>
                                <rect x="7" y="32" width="34" height="4" rx="2" fill="#FAF7F2"/>
                                <path class="animate-sembada-steam-2" d="M24 11V7" stroke="#E2CAA6" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        <?php elseif($statusVal === 'siap_diambil'): ?>
                            
                            <svg class="w-11 h-11 animate-sembada-bag-swing" viewBox="0 0 48 48" fill="none">
                                <path d="M18 17v-3a6 6 0 0112 0v3" stroke="#E2CAA6" stroke-width="2.2" stroke-linecap="round"/>
                                <rect x="11" y="17" width="26" height="24" rx="4" fill="#C59A58" stroke="#FAF7F2" stroke-width="2"/>
                                <circle cx="24" cy="29" r="5.5" fill="#221812"/>
                                <path d="M21.8 29l1.5 1.5 3-3" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        <?php elseif($statusVal === 'dikirim'): ?>
                            
                            <svg class="w-12 h-12 animate-sembada-scooter" viewBox="0 0 48 48" fill="none">
                                <line class="animate-sembada-wind-1" x1="4" y1="18" x2="12" y2="18" stroke="#E2CAA6" stroke-width="2" stroke-linecap="round"/>
                                <line class="animate-sembada-wind-2" x1="2" y1="24" x2="10" y2="24" stroke="#C59A58" stroke-width="2" stroke-linecap="round"/>
                                <circle cx="15" cy="34" r="5" fill="#161311" stroke="#E2CAA6" stroke-width="2"/>
                                <circle cx="35" cy="34" r="5" fill="#161311" stroke="#E2CAA6" stroke-width="2"/>
                                <path d="M12 31h14l4-10h5l3 10" stroke="#10B981" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <rect x="11" y="19" width="10" height="8" rx="2" fill="#C59A58" stroke="#FAF7F2" stroke-width="1.5"/>
                                <circle cx="29" cy="15" r="3" fill="#FAF7F2"/>
                            </svg>
                        <?php elseif($statusVal === 'selesai'): ?>
                            
                            <svg class="w-12 h-12" viewBox="0 0 48 48" fill="none">
                                <circle cx="24" cy="25" r="13" fill="#10B981" stroke="#FAF7F2" stroke-width="2.2"/>
                                <path d="M18.5 25.2l3.8 3.8 7.5-7.8" stroke="white" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle class="animate-sembada-confetti" cx="11" cy="12" r="2" fill="#FBBF24"/>
                                <circle class="animate-sembada-confetti" cx="37" cy="11" r="2" fill="#34D399"/>
                                <circle class="animate-sembada-confetti" cx="39" cy="35" r="1.8" fill="#E2CAA6"/>
                            </svg>
                        <?php else: ?>
                            <span class="material-symbols-rounded text-3xl text-[#E2CAA6]"><?php echo e($layananIcon); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Gojek-Style Animated Route Track (Tailored per Service Type) -->
            <div class="p-5 sm:p-7 space-y-6 bg-[#FFFDFA]">
                <div class="rounded-2xl bg-[#FAF7F2] border border-[#EAE2D7] p-4 sm:p-6 space-y-5">
                    <div class="flex items-center justify-between text-[11px] font-bold">
                        <span class="inline-flex items-center gap-1.5 text-[#1F1510]">
                            <span class="material-symbols-rounded text-[16px] text-[#78533B]"><?php echo e($trackStartIcon); ?></span>
                            <span><?php echo e($trackStartLabel); ?></span>
                        </span>
                        <span class="text-[#78533B] font-extrabold text-center hidden sm:inline">
                            <?php echo e($judulGojek); ?>

                        </span>
                        <span class="inline-flex items-center gap-1.5 text-[#1F1510]">
                            <span class="material-symbols-rounded text-[16px] text-[#78533B]"><?php echo e($trackEndIcon); ?></span>
                            <span><?php echo e($trackEndLabel); ?></span>
                        </span>
                    </div>

                    <!-- Track Bar + Dynamic Checkpoints + Moving Animated Marker -->
                    <div class="relative pt-5 pb-3">
                        <div class="h-3 rounded-full bg-[#E8DFD3] overflow-hidden relative">
                            <div
                                class="h-full rounded-full transition-all duration-1000 ease-out relative overflow-hidden"
                                style="width: <?php echo e($persenGojek); ?>%; background: <?php echo e($selesai ? 'linear-gradient(90deg, #059669, #10B981)' : 'linear-gradient(90deg, #78533B, #C59A58, #10B981)'); ?>;"
                            >
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$sudahFinal && !$dibatalkan): ?>
                                    <div class="absolute inset-y-0 w-1/2 bg-white/40 blur-[2px] animate-sembada-shimmer"></div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <!-- Exact Checkpoints Matching Service Stage Count -->
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $checkpointPositions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $pos): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $stepNum = $idx + 1; ?>
                            <div class="absolute top-[22px] -translate-x-1/2 w-2.5 h-2.5 rounded-full border-2 <?php echo e($tahapAktif >= $stepNum ? 'bg-emerald-500 border-white' : 'bg-[#D6C9B8] border-[#FAF7F2]'); ?>"
                                 style="left: <?php echo e($pos); ?>%;"></div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <!-- Moving Animated Marker on Track (Google Material Symbols) -->
                        <div
                            class="absolute top-0 -translate-x-1/2 transition-all duration-1000 ease-out"
                            style="left: <?php echo e(max(6, min(96, $persenGojek))); ?>%;"
                        >
                            <div class="relative flex items-center justify-center">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$sudahFinal && !$dibatalkan): ?>
                                    <span class="absolute w-11 h-11 rounded-full bg-emerald-400/30 animate-ping"></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php
                                    $markerAnim = match (true) {
                                        $statusVal === 'dikirim' => 'animate-sembada-scooter',
                                        $statusVal === 'siap_diambil' && $isDineIn => 'animate-sembada-tray-glide',
                                        $statusVal === 'siap_diambil' => 'animate-sembada-bag-swing',
                                        $statusVal === 'diproses' => 'animate-sembada-float',
                                        default => '',
                                    };
                                ?>
                                <span class="w-10 h-10 rounded-full <?php echo e($selesai ? 'bg-emerald-600' : 'bg-[#221812]'); ?> text-white border-2 border-white shadow-lg flex items-center justify-center">
                                    <span class="material-symbols-rounded text-[20px] <?php echo e($markerAnim); ?>"><?php echo e($markerIcon); ?></span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isDelivery && $statusVal === 'dikirim'): ?>
                        <div class="h-[3px] w-full rounded-full animate-sembada-road opacity-75"></div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <!-- Distinct Stage Cards Grid (4 Cards for Dine-In/Take-Away, 5 Cards for Delivery) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 <?php echo e($isDelivery ? 'lg:grid-cols-5' : 'lg:grid-cols-4'); ?> gap-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $tahapanGojek; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="rounded-2xl border p-3.5 transition-all duration-300 <?php echo e($t['active'] ? 'border-[#78533B] bg-[#FAF7F2] ring-2 ring-[#78533B]/15 shadow-md -translate-y-0.5' : ($t['done'] ? 'border-emerald-200 bg-emerald-50/40' : 'border-[#EFEAE2] bg-white opacity-60')); ?>">
                            <div class="flex items-center justify-between gap-2 mb-2.5">
                                <span class="w-8 h-8 rounded-xl flex items-center justify-center <?php echo e($t['done'] ? 'bg-emerald-600 text-white' : ($t['active'] ? 'bg-[#221812] text-white' : 'bg-[#FAF7F2] border border-[#E5DDD2] text-[#786E65]')); ?>">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($t['done']): ?>
                                        <span class="material-symbols-rounded text-[18px]">check</span>
                                    <?php else: ?>
                                        <span class="material-symbols-rounded text-[18px] <?php echo e($t['active'] ? ($t['anim'] ?: 'animate-pulse') : ''); ?>"><?php echo e($t['icon']); ?></span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </span>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($t['active']): ?>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[#78533B]/10 text-[#78533B] text-[9px] font-extrabold uppercase tracking-wider">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#78533B] animate-ping"></span>
                                        Aktif
                                    </span>
                                <?php elseif($t['done']): ?>
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[9px] font-extrabold uppercase tracking-wider">
                                        <?php echo e($t['waktu'] ? $t['waktu'] : 'Selesai'); ?>

                                    </span>
                                <?php else: ?>
                                    <span class="px-2 py-0.5 rounded-full bg-zinc-100 text-zinc-500 text-[9px] font-bold uppercase tracking-wider">
                                        Menunggu
                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <h3 class="font-extrabold text-xs text-[#1F1510]"><?php echo e($t['judul']); ?></h3>
                            <p class="text-[11px] text-[#6E6257] mt-1 leading-snug"><?php echo e($t['ket']); ?></p>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($t['active']): ?>
                                <div class="mt-3 h-1.5 w-full rounded-full bg-[#E8DFD3] overflow-hidden relative">
                                    <div class="absolute inset-y-0 w-1/2 rounded-full bg-[#78533B] animate-sembada-shimmer"></div>
                                </div>
                            <?php elseif($t['done']): ?>
                                <div class="mt-3 h-1.5 w-full rounded-full bg-emerald-500"></div>
                            <?php else: ?>
                                <div class="mt-3 h-1.5 w-full rounded-full bg-[#EFEAE2]"></div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Empty State -->
        <div class="rounded-2xl border border-dashed border-[#DFD5C8] bg-[#FAF7F2] p-6 sm:p-10 text-center space-y-2">
            <p class="text-sm font-bold text-[#1F1A16]">Masukkan Nomor Pesanan untuk Memulai Pelacakan Real-Time</p>
            <p class="text-xs text-[#786E65]">Status &amp; animasi progres pesanan akan tampil otomatis begitu pesanan ditemukan.</p>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan && $selesai): ?>
        <!-- Rating & Ulasan Pelanggan (Muncul Otomatis Setelah Pesanan Diterima / Selesai) -->
        <section class="bg-white rounded-3xl border border-[#EAE2D7] p-6 sm:p-7 shadow-[0_8px_28px_rgba(31,21,16,0.05)] space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-[#F2ECE3]">
                <div>
                    <span class="inline-block text-[10px] font-bold uppercase tracking-[0.2em] text-[#8C5A3C]">Penilaian &amp; Ulasan</span>
                    <h3 class="text-lg sm:text-xl font-extrabold text-[#1F1510] mt-0.5">Bagaimana Sajian Sembada Kali Ini?</h3>
                    <p class="text-xs text-[#786E65] mt-0.5">Bantu barista &amp; dapur kami berkembang dengan memberi rating dan ulasan singkat untuk menu yang Anda nikmati.</p>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanUlasanSukses): ?>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold shrink-0">
                        <span class="material-symbols-rounded text-[16px]">check_circle</span>
                        <span><?php echo e($pesanUlasanSukses); ?></span>
                    </span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->check() && $pesanan->user_id === auth()->id()): ?>
                <?php
                    $ulasanMap = $pesanan->ulasan->keyBy('produk_id');
                    $produkUnik = $pesanan->items->unique('produk_id');
                ?>

                <div class="grid grid-cols-1 <?php echo e($produkUnik->count() > 1 ? 'md:grid-cols-2' : ''); ?> gap-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $produkUnik; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $pid = (string) $it->produk_id;
                            $ulasanAda = $ulasanMap->get($pid);
                            $ratingAwal = (int) ($ratingInput[$pid] ?? ($ulasanAda?->rating ?? 5));
                            $komentarAwal = (string) ($komentarInput[$pid] ?? ($ulasanAda?->komentar ?? ''));
                        ?>
                        <div
                            wire:key="ulasan-card-<?php echo e($pid); ?>"
                            x-data="{
                                rating: <?php echo e($ratingAwal); ?>,
                                hoverRating: 0,
                                komentar: <?php echo \Illuminate\Support\Js::from($komentarAwal)->toHtml() ?>,
                                labelRating(r) {
                                    return {1: 'Kurang', 2: 'Cukup', 3: 'Enak', 4: 'Mantap', 5: 'Luar Biasa!'}[r] || '';
                                },
                                tambahTag(tag) {
                                    const t = this.komentar.trim();
                                    if (t.toLowerCase().includes(tag.toLowerCase())) return;
                                    this.komentar = t ? (t + ', ' + tag) : tag;
                                }
                            }"
                            class="rounded-2xl border <?php echo e($ulasanAda ? 'border-emerald-200 bg-emerald-50/30' : 'border-[#EAE2D7] bg-[#FAF7F2]/60'); ?> p-5 space-y-4 transition-colors"
                        >
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="w-12 h-12 rounded-xl bg-[#241710] overflow-hidden shrink-0 border border-[#EAE2D7] shadow-2xs">
                                        <img src="<?php echo e($it->produk?->urlGambar() ?? asset('assets/images/kopi-arenian.jpg')); ?>" alt="<?php echo e($it->nama_produk_snapshot); ?>" class="w-full h-full object-cover">
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="font-bold text-sm text-[#1F1510] truncate"><?php echo e($it->nama_produk_snapshot ?? $it->produk?->nama); ?></h4>
                                        <span class="text-[11px] text-[#786E65]"><?php echo e($it->qty); ?>x dipesan</span>
                                    </div>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ulasanAda): ?>
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold shrink-0">
                                        Sudah Diulas
                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <!-- Zero-Lag 5-Star Interactive Selector (Client-Side Alpine) -->
                            <div class="flex flex-wrap items-center justify-between gap-2 bg-white rounded-xl border border-[#EAE2D7] px-3.5 py-2.5">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-semibold text-[#5E5248]">Rating:</span>
                                    <span class="text-xs font-bold text-[#8C5A3C]" x-text="labelRating(hoverRating || rating)"></span>
                                </div>
                                <div class="flex items-center gap-1" @mouseleave="hoverRating = 0">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($b = 1; $b <= 5; $b++): ?>
                                        <button
                                            type="button"
                                            @mouseenter="hoverRating = <?php echo e($b); ?>"
                                            @click="rating = <?php echo e($b); ?>"
                                            aria-label="Rating <?php echo e($b); ?> bintang"
                                            class="p-0.5 transition-transform duration-100 hover:scale-115 active:scale-95 cursor-pointer focus:outline-none"
                                        >
                                            <svg
                                                class="w-6 h-6 transition-colors duration-100"
                                                :style="(hoverRating || rating) >= <?php echo e($b); ?> ? 'color: #F59E0B' : 'color: #DFD7CC'"
                                                fill="currentColor"
                                                viewBox="0 0 20 20"
                                            >
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        </button>
                                    <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>

                            <!-- 1-Click Quick Feedback Chips -->
                            <div class="flex flex-wrap gap-1.5">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['Rasa pas', 'Aroma mantap', 'Suhu pas', 'Pelayanan ramah']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <button
                                        type="button"
                                        @click="tambahTag('<?php echo e($chip); ?>')"
                                        class="px-2.5 py-1 rounded-full bg-white border border-[#E5DDD2] hover:border-[#8C5A3C] text-[11px] font-medium text-[#5E5248] hover:text-[#1F1510] transition cursor-pointer"
                                    >
                                        + <?php echo e($chip); ?>

                                    </button>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <!-- Comment & Single-Submit Button -->
                            <div class="space-y-2.5">
                                <textarea
                                    rows="2"
                                    x-model="komentar"
                                    placeholder="Ceritakan cita rasa, suhu sajian, atau pelayanan kami (min. 5 karakter)..."
                                    class="w-full rounded-xl border border-[#E5DDD2] bg-white px-3.5 py-2.5 text-xs text-[#1F1510] placeholder-[#9E9389] focus:border-[#78533B] focus:outline-none"
                                ></textarea>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ["komentarInput.$pid"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <p class="text-[11px] text-rose-600 font-semibold"><?php echo e($message); ?></p>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <div class="flex justify-end">
                                    <button
                                        type="button"
                                        @click="$wire.kirimUlasan('<?php echo e($pid); ?>', rating, komentar)"
                                        wire:loading.attr="disabled"
                                        wire:target="kirimUlasan('<?php echo e($pid); ?>')"
                                        class="px-5 py-2.5 rounded-full <?php echo e($ulasanAda ? 'bg-[#78533B] hover:bg-[#5E402D]' : 'bg-[#1F140E] hover:bg-[#78533B]'); ?> text-white text-xs font-bold transition shadow-xs cursor-pointer disabled:opacity-60"
                                    >
                                        <span wire:loading.remove wire:target="kirimUlasan('<?php echo e($pid); ?>')">
                                            <?php echo e($ulasanAda ? 'Perbarui Ulasan' : 'Kirim Ulasan'); ?>

                                        </span>
                                        <span wire:loading wire:target="kirimUlasan('<?php echo e($pid); ?>')">Menyimpan...</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            <?php else: ?>
                <div class="rounded-2xl bg-[#FAF7F2] border border-[#EAE2D7] p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <p class="text-[#5E5248]">Masuk ke akun Member Sembada pemilik pesanan ini untuk memberikan rating dan ulasan menu.</p>
                    <a href="<?php echo e(route('masuk')); ?>" class="px-4 py-2 rounded-full bg-[#1F140E] hover:bg-[#78533B] text-white font-bold text-center transition shrink-0">
                        Masuk Akun Member
                    </a>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- 2 Detail Cards Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Left: Item yang Dipesan -->
        <div class="bg-white rounded-2xl border border-[#EFEAE2] p-6 shadow-[0_2px_12px_rgba(0,0,0,0.02)] space-y-4">
            <h3 class="font-extrabold text-sm text-[#1F1A16]">Item yang Dipesan</h3>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan && $pesanan->items->isNotEmpty()): ?>
                <div class="space-y-3 divide-y divide-[#F5F2EB] text-xs">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $pesanan->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="pt-3 first:pt-0 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-11 rounded-xl bg-[#241710] overflow-hidden shrink-0 border border-[#EFEAE2]">
                                    <img src="<?php echo e($it->produk?->urlGambar() ?? asset('assets/images/kopi-arenian.jpg')); ?>" alt="<?php echo e($it->nama_produk_snapshot); ?>" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <h4 class="font-bold text-[#1F1A16]"><?php echo e($it->nama_produk_snapshot ?? $it->produk?->nama); ?></h4>
                                    <p class="text-[11px] text-[#786E65]">Jumlah: <?php echo e($it->qty); ?></p>
                                </div>
                            </div>
                            <span class="font-bold text-[#1F1A16]"><?php echo e(format_rupiah($it->subtotal)); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="pt-3 border-t border-[#F5F2EB] space-y-1.5 text-xs">
                    <div class="flex items-center justify-between text-[#786E65]">
                        <span>Subtotal</span>
                        <span class="font-semibold text-[#1F1A16]"><?php echo e(format_rupiah($pesanan->subtotal)); ?></span>
                    </div>
                    <div class="flex items-center justify-between text-[#786E65]">
                        <span>Ongkos Kirim</span>
                        <span class="font-semibold text-[#1F1A16]"><?php echo e(format_rupiah($pesanan->biaya_pengiriman)); ?></span>
                    </div>
                    <div class="pt-2 border-t border-[#F5F2EB] flex items-center justify-between font-extrabold text-sm text-[#1F1A16]">
                        <span>Total Pesanan</span>
                        <span class="text-[#8C5A3C]"><?php echo e(format_rupiah($pesanan->total_akhir)); ?></span>
                    </div>
                </div>
            <?php else: ?>
                <div class="py-8 text-center text-xs text-[#786E65]">
                    Masukkan kode pesanan di atas untuk melihat rincian menu &amp; tagihan secara real-time.
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <!-- Right: Informasi Pengiriman -->
        <div class="bg-white rounded-2xl border border-[#EFEAE2] p-6 shadow-[0_2px_12px_rgba(0,0,0,0.02)] space-y-4">
            <h3 class="font-extrabold text-sm text-[#1F1A16]">Informasi Pengiriman</h3>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan): ?>
                <div class="space-y-4 text-xs">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#786E65] block mb-0.5">Kurir / Layanan</span>
                        <p class="font-semibold text-[#1F1A16]">
                            <?php echo e($pesanan->pengiriman?->nama_kurir ?: ($pesanan->jenis_layanan?->value === 'delivery' ? 'Sembada Express (Sameday)' : ($pesanan->jenis_layanan?->label() ?? 'Sembada Express'))); ?>

                        </p>
                    </div>

                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#786E65] block mb-0.5">No. Resi / Kode Pesanan</span>
                        <?php $resiTeks = $pesanan->pengiriman?->nomor_resi ?: $pesanan->kode; ?>
                        <div class="flex items-center gap-2">
                            <span class="font-mono font-bold text-sm text-[#1F1A16]"><?php echo e($resiTeks); ?></span>
                            <button
                                type="button"
                                @click="if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText('<?php echo e($resiTeks); ?>').catch(() => {}); } else { const ta = document.createElement('textarea'); ta.value = '<?php echo e($resiTeks); ?>'; ta.style.position = 'fixed'; ta.style.opacity = '0'; document.body.appendChild(ta); ta.select(); try { document.execCommand('copy'); } catch (e) {} document.body.removeChild(ta); } $dispatch('toast', { pesan: 'Kode / Resi berhasil disalin.', tipe: 'info' })"
                                class="px-2 py-0.5 rounded bg-[#FAF7F2] border border-[#EFEAE2] text-[10px] font-bold text-[#8C5A3C] hover:bg-[#F5F2EB] transition cursor-pointer"
                            >
                                SALIN
                            </button>
                        </div>
                    </div>

                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#786E65] block mb-0.5">Penerima &amp; Alamat</span>
                        <p class="font-bold text-[#1F1A16]"><?php echo e($pesanan->nama_pemesan); ?></p>
                        <p class="text-[11px] text-[#786E65] mt-0.5 leading-relaxed">
                            <?php echo e($pesanan->alamat_pengiriman_snapshot ?: ($pesanan->meja ? 'Meja ' . $pesanan->meja->nomor_meja . ' (' . $pesanan->meja->area . ')' : 'Ambil di Pick-Up Counter Kedai Sembada')); ?>

                        </p>
                    </div>
                </div>
            <?php else: ?>
                <div class="py-8 text-center text-xs text-[#786E65]">
                    Status pengiriman &amp; resi pesanan Anda akan muncul di sini.
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <!-- Dashed Concierge Banner Strip (Matches lacak-pesanan-desktop.pdf) -->
    <div class="rounded-2xl border border-dashed border-[#DFD5C8] bg-[#F5F0E8]/70 px-6 py-4 flex flex-wrap items-center justify-center gap-2 text-center text-xs text-[#5E544C]">
        <span>Butuh bantuan dengan pesanan Anda? Hubungi Barista Meja melalui</span>
        <a href="https://wa.me/6282124940012" target="_blank" rel="noopener" class="font-bold text-[#8C5A3C] hover:underline">
            WhatsApp Concierge (+62 821-2494-0012)
        </a>
    </div>
</div><?php /**PATH C:\xampp\htdocs\sembada\resources\views/livewire/pelanggan/lacak-pesanan.blade.php ENDPATH**/ ?>