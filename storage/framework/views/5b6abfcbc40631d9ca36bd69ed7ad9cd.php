<?php
    $daftarReservasi = $daftarReservasi ?? collect();
    $statReservasi = $daftarReservasi->count();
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
            modalDetail: null,
            modalQr: null,
            modalUlasan: null,
            ulasanRating: 5,
            ulasanProdukId: '',
            modalRma: null,
            bukaDetail(data) {
                this.modalDetail = data;
            },
            bukaQr(kode, mejaLabel, urlLacak, cells) {
                this.modalQr = { kode, mejaLabel, urlLacak, cells };
            },
            bukaUlasan(pesananId, actionUrl, kode, items) {
                this.ulasanRating = 5;
                this.ulasanProdukId = items.length ? items[0].produk_id : '';
                this.modalUlasan = { pesananId, actionUrl, kode, items };
            },
            bukaRma(actionUrl, kode) {
                this.modalRma = { actionUrl, kode };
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
            <span class="text-[#1F1A16] font-semibold">Riwayat Pesanan</span>
        </nav>

        <!-- Page Header (Full-Width Top Section matching PDF) -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <span class="inline-block px-2.5 py-1 rounded-md bg-[#EFE5D8] text-[#78533B] text-[10px] font-bold uppercase tracking-[0.14em]">
                    Privilese Kopi Sembada
                </span>
                <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#1F1A16] mt-2">Riwayat Pesanan &amp; Reservasi</h1>
                <p class="text-xs sm:text-sm text-[#786E65] mt-1.5 max-w-2xl">
                    Pantau status pesanan terkini, detail transaksi santap di kedai, take away, dan pembelian biji kopi sangrai.
                </p>
            </div>
            <a
                href="<?php echo e($statusFilter !== '' || $layananFilter !== '' || $cari !== '' ? route('akun.riwayat') : route('pelanggan.katalog')); ?>"
                class="inline-flex items-center gap-2 rounded-full bg-[#221812] hover:bg-[#78533B] text-white px-5 py-2.5 text-xs font-bold transition shadow-sm shrink-0 self-start md:self-auto"
            >
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($statusFilter === '' && $layananFilter === '' && $cari === ''): ?>
                    <span>+</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <span><?php echo e($statusFilter !== '' || $layananFilter !== '' || $cari !== '' ? 'Lihat Semua Pesanan' : 'Pesan Menu Baru'); ?></span>
            </a>
        </div>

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

            <div class="lg:col-span-8 space-y-6">
                <!-- Filter & Search Box Card -->
                <div class="bg-white rounded-3xl border border-[#EFEAE2] p-5 sm:p-6 shadow-[0_4px_24px_rgba(29,21,16,0.03)] space-y-4">
                    <div>
                        <h2 class="font-serif text-xl font-bold text-[#1F1A16]">Riwayat Pesanan &amp; Reservasi</h2>
                        <p class="text-xs text-[#786E65] mt-0.5">Pantau status pesanan terkini, detail transaksi santap di kedai, take away, dan pembelian biji kopi sangrai.</p>
                    </div>

                    <!-- Underline Status Tabs -->
                    <div class="flex flex-wrap items-center gap-1 sm:gap-2 border-b border-[#EFEAE2] pt-1 text-xs font-bold">
                        <a
                            href="<?php echo e(route('akun.riwayat', array_filter(['layanan' => $layananFilter, 'cari' => $cari]))); ?>"
                            class="inline-flex items-center gap-1.5 px-3 py-2.5 border-b-2 transition -mb-px <?php echo e($statusFilter === '' ? 'border-[#221812] text-[#1F1A16]' : 'border-transparent text-[#786E65] hover:text-[#1F1A16]'); ?>"
                        >
                            <span>Semua Pesanan</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] <?php echo e($statusFilter === '' ? 'bg-[#221812] text-white' : 'bg-[#F3EFE9] text-[#5E544C]'); ?>"><?php echo e($statSemua); ?></span>
                        </a>

                        <a
                            href="<?php echo e(route('akun.riwayat', array_filter(['status' => 'berjalan', 'layanan' => $layananFilter, 'cari' => $cari]))); ?>"
                            class="inline-flex items-center gap-1.5 px-3 py-2.5 border-b-2 transition -mb-px <?php echo e($statusFilter === 'berjalan' ? 'border-[#221812] text-[#1F1A16]' : 'border-transparent text-[#786E65] hover:text-[#1F1A16]'); ?>"
                        >
                            <span>Sedang Berjalan</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] <?php echo e($statBerjalan > 0 ? 'bg-amber-100 text-amber-800' : 'bg-[#F3EFE9] text-[#5E544C]'); ?>"><?php echo e($statBerjalan); ?></span>
                        </a>

                        <a
                            href="<?php echo e(route('akun.riwayat', array_filter(['status' => 'selesai', 'layanan' => $layananFilter, 'cari' => $cari]))); ?>"
                            class="inline-flex items-center gap-1.5 px-3 py-2.5 border-b-2 transition -mb-px <?php echo e($statusFilter === 'selesai' ? 'border-[#221812] text-[#1F1A16]' : 'border-transparent text-[#786E65] hover:text-[#1F1A16]'); ?>"
                        >
                            <span>Selesai</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] <?php echo e($statusFilter === 'selesai' ? 'bg-[#221812] text-white' : 'bg-[#F3EFE9] text-[#5E544C]'); ?>"><?php echo e($statSelesai); ?></span>
                        </a>

                        <a
                            href="<?php echo e(route('akun.riwayat', array_filter(['status' => 'dibatalkan', 'layanan' => $layananFilter, 'cari' => $cari]))); ?>"
                            class="inline-flex items-center gap-1.5 px-3 py-2.5 border-b-2 transition -mb-px <?php echo e($statusFilter === 'dibatalkan' ? 'border-[#221812] text-[#1F1A16]' : 'border-transparent text-[#786E65] hover:text-[#1F1A16]'); ?>"
                        >
                            <span>Dibatalkan</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] <?php echo e($statusFilter === 'dibatalkan' ? 'bg-[#221812] text-white' : 'bg-[#F3EFE9] text-[#5E544C]'); ?>"><?php echo e($statBatal); ?></span>
                        </a>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($statReservasi > 0): ?>
                            <a
                                href="<?php echo e(route('akun.riwayat', ['status' => 'reservasi'])); ?>"
                                class="inline-flex items-center gap-1.5 px-3 py-2.5 border-b-2 transition -mb-px <?php echo e($statusFilter === 'reservasi' ? 'border-[#221812] text-[#1F1A16]' : 'border-transparent text-[#786E65] hover:text-[#1F1A16]'); ?>"
                            >
                                <span>Reservasi</span>
                                <span class="px-1.5 py-0.5 rounded-full text-[10px] <?php echo e($statusFilter === 'reservasi' ? 'bg-[#221812] text-white' : 'bg-[#EFE4D6] text-[#78533B]'); ?>"><?php echo e($statReservasi); ?></span>
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($statusFilter !== 'reservasi'): ?>
                        <form method="GET" action="<?php echo e(route('akun.riwayat')); ?>" class="flex flex-col sm:flex-row gap-2.5 text-xs pt-1">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($statusFilter !== ''): ?>
                                <input type="hidden" name="status" value="<?php echo e($statusFilter); ?>">
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <select name="layanan" onchange="this.form.submit()" class="rounded-xl border border-[#EFEAE2] bg-[#FAF7F2] px-3.5 py-2.5 font-semibold text-[#1F1A16] focus:border-[#78533B] focus:outline-none">
                                <option value="">Semua Layanan (Dine-In, Take Away, Delivery)</option>
                                <option value="dine_in" <?php if($layananFilter === 'dine_in'): echo 'selected'; endif; ?>>Dine-In / Di Kedai</option>
                                <option value="pick_up" <?php if($layananFilter === 'pick_up' || $layananFilter === 'take_away'): echo 'selected'; endif; ?>>Take Away / Pick Up</option>
                                <option value="delivery" <?php if($layananFilter === 'delivery'): echo 'selected'; endif; ?>>Delivery / Pengiriman Beans</option>
                            </select>
                            <div class="relative flex-1 flex gap-2">
                                <div class="relative flex-1">
                                    <input
                                        type="text"
                                        name="cari"
                                        value="<?php echo e($cari); ?>"
                                        placeholder="Cari nomor invoice (#SMB-...) atau nama kopi..."
                                        class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2] focus:bg-white pl-9 pr-4 py-2.5 text-xs text-[#1F1A16] focus:border-[#78533B] focus:outline-none"
                                    >
                                    <svg class="w-4 h-4 text-[#9E9389] absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                </div>
                                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#78533B] hover:bg-[#5E3E2A] text-white font-bold transition shrink-0">
                                    Cari
                                </button>
                            </div>
                        </form>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($statusFilter === 'reservasi'): ?>
                    <!-- Reservation List -->
                    <div class="space-y-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $daftarReservasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rsv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $qrSize = 21;
                                $rsvSeed = hash('sha256', (string) $rsv->kode_reservasi);
                                $rsvCells = [];
                                for ($r = 0; $r < $qrSize; $r++) {
                                    for ($c = 0; $c < $qrSize; $c++) {
                                        $inTL = ($r < 7 && $c < 7);
                                        $inTR = ($r < 7 && $c >= $qrSize - 7);
                                        $inBL = ($r >= $qrSize - 7 && $c < 7);
                                        if ($inTL || $inTR || $inBL) {
                                            $lr = $r >= $qrSize - 7 ? $r - ($qrSize - 7) : $r;
                                            $lc = $c >= $qrSize - 7 ? $c - ($qrSize - 7) : $c;
                                            $filled = ($lr === 0 || $lr === 6 || $lc === 0 || $lc === 6) || ($lr >= 2 && $lr <= 4 && $lc >= 2 && $lc <= 4);
                                        } elseif (($r === 7 && ($c < 8 || $c >= $qrSize - 8)) || ($c === 7 && ($r < 8 || $r >= $qrSize - 8))) {
                                            $filled = false;
                                        } else {
                                            $bi = ($r * $qrSize + $c) % (strlen($rsvSeed) * 4);
                                            $filled = ((hexdec($rsvSeed[(int) floor($bi / 4)]) >> ($bi % 4)) & 1) === 1;
                                        }
                                        if ($filled) {
                                            $rsvCells[] = [$c, $r];
                                        }
                                    }
                                }
                            ?>
                            <div class="bg-white rounded-2xl border border-[#EFEAE2] p-5 sm:p-6 shadow-[0_4px_20px_rgba(29,21,16,0.03)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-start gap-4">
                                    <div class="w-14 h-14 rounded-xl bg-[#F5EFE6] border border-[#E8DEC8] flex items-center justify-center shrink-0 text-[#78533B] px-1 text-center">
                                        <span class="text-[11px] font-extrabold leading-tight"><?php echo e($rsv->meja ? 'Meja ' . $rsv->meja->nomor_meja : 'Slow Bar'); ?></span>
                                    </div>
                                    <div class="space-y-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="font-mono text-xs font-extrabold text-[#1F1A16]"><?php echo e($rsv->kode_reservasi); ?></span>
                                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] font-bold capitalize"><?php echo e($rsv->status); ?></span>
                                        </div>
                                        <h3 class="font-bold text-sm text-[#1F1A16]"><?php echo e($rsv->area_pilihan); ?> &bull; <?php echo e($rsv->jumlah_orang); ?> Tamu</h3>
                                        <p class="text-xs text-[#786E65]"><?php echo e(\Carbon\Carbon::parse($rsv->tanggal)->locale('id')->translatedFormat('l, d F Y')); ?> &bull; <?php echo e($rsv->jam_wib); ?> WIB</p>
                                    </div>
                                </div>

                                <button
                                    type="button"
                                    @click="bukaQr('<?php echo e($rsv->kode_reservasi); ?>', '<?php echo e($rsv->meja ? 'Meja ' . $rsv->meja->nomor_meja : $rsv->area_pilihan); ?>', '<?php echo e(route('pelanggan.lokasi')); ?>', <?php echo e(Illuminate\Support\Js::from($rsvCells)); ?>)"
                                    class="rounded-full bg-[#221812] hover:bg-[#78533B] text-white px-5 py-2.5 text-xs font-bold transition shrink-0"
                                >
                                    Tampilkan QR Reservasi
                                </button>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-10 text-center space-y-3">
                                <h3 class="text-sm font-bold text-[#1F1A16]">Belum Ada Reservasi Meja</h3>
                                <p class="text-xs text-[#786E65]">Pesan kursi Slow Bar atau Garden Patio favorit Anda sebelum berkunjung.</p>
                                <a href="<?php echo e(route('pelanggan.lokasi')); ?>" class="inline-block rounded-full bg-[#221812] text-white px-5 py-2.5 text-xs font-bold">Reservasi Sekarang</a>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php else: ?>
                    <!-- Order Cards List (Matches Riwayat_Pesanan PDF) -->
                    <div class="space-y-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $daftarPesanan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pesanan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $statusNilai = is_object($pesanan->status) ? $pesanan->status->value : (string) $pesanan->status;
                                $sedangBerjalan = in_array($statusNilai, ['menunggu_pembayaran', 'lunas', 'diproses', 'siap_diambil', 'dikirim'], true);
                                $sudahDibayar = !in_array($statusNilai, ['menunggu_pembayaran', 'dibatalkan', 'kedaluwarsa'], true);

                                $layananNilai = $pesanan->jenis_layanan instanceof \App\Enums\LayananPesanan ? $pesanan->jenis_layanan->value : (string) $pesanan->jenis_layanan;
                                $layananBadge = match($layananNilai) {
                                    'dine_in' => 'Dine-In' . ($pesanan->meja ? ' • Meja ' . $pesanan->meja->nomor_meja : ' • Slow Bar'),
                                    'pick_up', 'take_away' => 'Take Away / Pick Up',
                                    'delivery' => 'Pengiriman Beans / Delivery',
                                    default => strtoupper(str_replace('_', ' ', $layananNilai)),
                                };

                                $itemPertama = $pesanan->items->first();
                                $thumbUrl = $itemPertama?->produk?->urlGambar() ?? asset('assets/images/kopi-arenian.jpg');

                                $judulUtama = $pesanan->items->take(2)->map(fn ($it) => "{$it->nama_produk_snapshot} (x{$it->qty})")->join(', ');
                                $itemEkstra = $pesanan->items->count() > 2 ? '+ ' . ($pesanan->items->count() - 2) . ' item lainnya' : ($pesanan->catatan ?: null);

                                $detailPayload = [
                                    'kode' => $pesanan->kode,
                                    'layanan' => $layananBadge,
                                    'status' => $pesanan->status instanceof \App\Enums\StatusPesanan ? $pesanan->status->label() : ucfirst(str_replace('_', ' ', $statusNilai)),
                                    'waktu' => waktu_wib($pesanan->dibuat_pada),
                                    'metode' => strtoupper((string) ($pesanan->metode_bayar?->value ?? 'QRIS')),
                                    'subtotal' => format_rupiah($pesanan->subtotal),
                                    'diskon' => format_rupiah($pesanan->diskon),
                                    'pajak' => format_rupiah($pesanan->pajak),
                                    'biaya_layanan' => format_rupiah($pesanan->biaya_layanan),
                                    'ongkir' => format_rupiah($pesanan->biaya_pengiriman),
                                    'total' => format_rupiah($pesanan->total_akhir),
                                    'catatan' => $pesanan->catatan,
                                    'alamat' => $pesanan->alamat_pengiriman_snapshot,
                                    'resi' => $pesanan->pengiriman?->nomor_resi,
                                    'url_lacak' => route('pelanggan.lacak', ['kode' => $pesanan->kode]),
                                    'url_pdf' => route('pelanggan.struk.pdf', ['kode' => $pesanan->kode]),
                                    'items' => $pesanan->items->map(fn ($i) => [
                                        'nama' => $i->nama_produk_snapshot,
                                        'varian' => $i->nama_varian_snapshot,
                                        'qty' => $i->qty,
                                        'harga' => format_rupiah($i->subtotal ?: ($i->harga_satuan * $i->qty)),
                                    ])->values()->all(),
                                ];

                                $reviewItemsPayload = $pesanan->items
                                    ->filter(fn ($i) => !empty($i->produk_id))
                                    ->map(fn ($i) => [
                                        'produk_id' => (string) $i->produk_id,
                                        'nama' => $i->nama_produk_snapshot,
                                    ])->unique('produk_id')->values()->all();

                                $qrCells = [];
                                if ($layananNilai === 'dine_in') {
                                    $qrSize = 21;
                                    $seedStr = hash('sha256', (string) $pesanan->kode);
                                    for ($r = 0; $r < $qrSize; $r++) {
                                        for ($c = 0; $c < $qrSize; $c++) {
                                            $inTL = ($r < 7 && $c < 7);
                                            $inTR = ($r < 7 && $c >= $qrSize - 7);
                                            $inBL = ($r >= $qrSize - 7 && $c < 7);
                                            if ($inTL || $inTR || $inBL) {
                                                $lr = $r >= $qrSize - 7 ? $r - ($qrSize - 7) : $r;
                                                $lc = $c >= $qrSize - 7 ? $c - ($qrSize - 7) : $c;
                                                $filled = ($lr === 0 || $lr === 6 || $lc === 0 || $lc === 6) || ($lr >= 2 && $lr <= 4 && $lc >= 2 && $lc <= 4);
                                            } elseif (($r === 7 && ($c < 8 || $c >= $qrSize - 8)) || ($c === 7 && ($r < 8 || $r >= $qrSize - 8))) {
                                                $filled = false;
                                            } else {
                                                $bi = ($r * $qrSize + $c) % (strlen($seedStr) * 4);
                                                $filled = ((hexdec($seedStr[(int) floor($bi / 4)]) >> ($bi % 4)) & 1) === 1;
                                            }
                                            if ($filled) {
                                                $qrCells[] = [$c, $r];
                                            }
                                        }
                                    }
                                }
                            ?>

                            <div class="bg-white rounded-2xl border border-[#EFEAE2] p-5 sm:p-6 shadow-[0_4px_20px_rgba(29,21,16,0.03)] space-y-4 hover:border-[#8C5A3C]/40 transition">
                                <!-- Top Bar -->
                                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-[#F5F2EB]">
                                    <div class="flex items-center gap-2 flex-wrap text-xs">
                                        <span class="px-3 py-1 rounded-full <?php echo e($sedangBerjalan && $layananNilai === 'dine_in' ? 'bg-[#221812] text-white' : ($layananNilai === 'delivery' ? 'bg-orange-50 border border-orange-200/70 text-orange-800' : 'bg-[#FAF7F2] border border-[#EFEAE2] text-[#4A423B]')); ?> text-[11px] font-bold">
                                            <?php echo e($layananBadge); ?>

                                        </span>

                                        <?php if (isset($component)) { $__componentOriginal435aefee4aa6dd7f20df034696ae03b9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal435aefee4aa6dd7f20df034696ae03b9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge-status','data' => ['status' => $pesanan->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge-status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pesanan->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal435aefee4aa6dd7f20df034696ae03b9)): ?>
<?php $attributes = $__attributesOriginal435aefee4aa6dd7f20df034696ae03b9; ?>
<?php unset($__attributesOriginal435aefee4aa6dd7f20df034696ae03b9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal435aefee4aa6dd7f20df034696ae03b9)): ?>
<?php $component = $__componentOriginal435aefee4aa6dd7f20df034696ae03b9; ?>
<?php unset($__componentOriginal435aefee4aa6dd7f20df034696ae03b9); ?>
<?php endif; ?>
                                    </div>

                                    <span class="text-[11px] text-[#786E65]">
                                        <?php echo e(waktu_wib($pesanan->dibuat_pada)); ?>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($layananNilai === 'delivery' && $pesanan->pengiriman?->nomor_resi): ?>
                                            &bull; Resi <strong class="font-mono text-[#1F1A16]"><?php echo e($pesanan->pengiriman->nomor_resi); ?></strong>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </span>
                                </div>

                                <!-- Middle Item Summary + Price -->
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div class="flex items-start gap-3.5 min-w-0">
                                        <img src="<?php echo e($thumbUrl); ?>" onerror="this.onerror=null;this.src='<?php echo e(asset('assets/images/kopi-arenian.jpg')); ?>'" alt="<?php echo e($itemPertama?->nama_produk_snapshot ?? 'Menu Sembada'); ?>" class="w-16 h-16 rounded-xl object-cover border border-[#EFEAE2] shrink-0">
                                        <div class="min-w-0 space-y-1">
                                            <h3 class="text-sm font-extrabold text-[#1F1A16] leading-snug line-clamp-2"><?php echo e($judulUtama ?: 'Pesanan Sembada'); ?></h3>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($itemEkstra): ?>
                                                <p class="text-[11px] text-[#786E65] truncate"><?php echo e($itemEkstra); ?></p>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <p class="font-mono text-[11px] text-[#9E9389]">
                                                No. Pesanan: <span class="text-[#5E544C] font-semibold">#<?php echo e($pesanan->kode); ?></span>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="sm:text-right space-y-1 shrink-0">
                                        <span class="text-[11px] text-[#786E65] block">
                                            <?php echo e($sudahDibayar && $sedangBerjalan ? 'Total Tagihan (Lunas via ' . strtoupper((string) ($pesanan->metode_bayar?->value ?? 'QRIS')) . ')' : 'Total Transaksi'); ?>

                                        </span>
                                        <p class="font-extrabold text-lg text-[#1F1A16]"><?php echo e(format_rupiah($pesanan->total_akhir)); ?></p>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sedangBerjalan && $sudahDibayar): ?>
                                            <span class="inline-block text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200/70 px-2.5 py-0.5 rounded-full">
                                                Sudah Terbayar
                                            </span>
                                        <?php elseif($pesanan->poin_didapat > 0 && $statusNilai === 'selesai'): ?>
                                            <span class="inline-block text-[10px] font-bold text-[#78533B]">
                                                Poin Diperoleh: +<?php echo e(number_format((int) $pesanan->poin_didapat)); ?> pts
                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>

                                <!-- Bottom Action Footer -->
                                <div class="pt-3.5 border-t border-dashed border-[#EFEAE2] flex flex-wrap items-center justify-between gap-3">
                                    <div class="text-[11px] text-[#786E65]">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sedangBerjalan): ?>
                                            <span class="text-[#5E544C] font-medium">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php switch($statusNilai):
                                                    case ('menunggu_pembayaran'): ?>
                                                        Segera selesaikan pembayaran dalam batas waktu 15 menit
                                                        <?php break; ?>
                                                    <?php case ('lunas'): ?>
                                                        Pembayaran lunas, pesanan masuk antrean Barista
                                                        <?php break; ?>
                                                    <?php case ('diproses'): ?>
                                                        Pesanan sedang diracik oleh Barista / Kitchen kami
                                                        <?php break; ?>
                                                    <?php case ('siap_diambil'): ?>
                                                        Pesanan sudah siap diambil / disajikan ke meja
                                                        <?php break; ?>
                                                    <?php case ('dikirim'): ?>
                                                        Pesanan sedang dalam pengantaran kurir Sembada
                                                        <?php break; ?>
                                                    <?php default: ?>
                                                        Pesanan sedang diproses oleh tim Sembada
                                                <?php endswitch; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </span>
                                        <?php elseif($pesanan->tiketRetur): ?>
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 font-bold">
                                                RMA <?php echo e($pesanan->tiketRetur->nomor_rma); ?> &bull; <?php echo e(str_replace('_', ' ', $pesanan->tiketRetur->status)); ?>

                                            </span>
                                        <?php elseif($pesanan->masihBisaAjukanRetur()): ?>
                                            <button
                                                type="button"
                                                @click="bukaRma('<?php echo e(route('akun.retur.ajukan', $pesanan)); ?>', '<?php echo e($pesanan->kode); ?>')"
                                                class="font-bold text-rose-700 hover:underline"
                                            >
                                                Ajukan Komplain / Retur (Garansi 2 Jam)
                                            </button>
                                        <?php else: ?>
                                            <span>Metode: <strong class="text-[#1F1A16]"><?php echo e(strtoupper((string) ($pesanan->metode_bayar?->value ?? 'QRIS'))); ?></strong></span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2 text-xs">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sedangBerjalan): ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($layananNilai === 'dine_in'): ?>
                                                <button
                                                    type="button"
                                                    @click="bukaQr('<?php echo e($pesanan->kode); ?>', '<?php echo e($pesanan->meja ? 'Meja ' . $pesanan->meja->nomor_meja : 'Slow Bar Sembada'); ?>', '<?php echo e(route('pelanggan.lacak', ['kode' => $pesanan->kode])); ?>', <?php echo e(Illuminate\Support\Js::from($qrCells)); ?>)"
                                                    class="rounded-full border border-[#DCD4C8] bg-white hover:border-[#78533B] text-[#1F1A16] px-4 py-2 font-bold transition"
                                                >
                                                    Tampilkan QR Meja
                                                </button>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                            <a
                                                href="<?php echo e(route('pelanggan.lacak', ['kode' => $pesanan->kode])); ?>"
                                                class="rounded-full bg-[#221812] hover:bg-[#78533B] text-white px-4 py-2 font-bold transition"
                                            >
                                                <?php echo e($statusNilai === 'menunggu_pembayaran' ? 'Bayar / Lacak' : 'Lacak Pesanan'); ?>

                                            </a>

                                            <button
                                                type="button"
                                                @click="bukaDetail(<?php echo e(Illuminate\Support\Js::from($detailPayload)); ?>)"
                                                class="rounded-full border border-[#DCD4C8] bg-[#FAF7F2] hover:bg-[#EFEAE2] text-[#1F1A16] px-4 py-2 font-bold transition"
                                            >
                                                Detail Pesanan
                                            </button>
                                        <?php else: ?>
                                            <a
                                                href="<?php echo e(route('pelanggan.struk.pdf', ['kode' => $pesanan->kode])); ?>"
                                                class="rounded-full border border-[#DCD4C8] bg-white hover:border-[#78533B] text-[#1F1A16] px-4 py-2 font-bold transition"
                                            >
                                                Unduh Invoice
                                            </a>

                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($statusNilai === 'selesai' && count($reviewItemsPayload) > 0): ?>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan->ulasan->isNotEmpty()): ?>
                                                    <span class="rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 px-3.5 py-2 font-bold">
                                                        &#9733; Diulas (<?php echo e($pesanan->ulasan->first()->rating); ?>/5)
                                                    </span>
                                                <?php else: ?>
                                                    <button
                                                        type="button"
                                                        @click="bukaUlasan('<?php echo e($pesanan->id); ?>', '<?php echo e(route('akun.riwayat.ulasan', $pesanan)); ?>', '<?php echo e($pesanan->kode); ?>', <?php echo e(Illuminate\Support\Js::from($reviewItemsPayload)); ?>)"
                                                        class="rounded-full border border-[#DCD4C8] bg-white hover:border-[#78533B] text-[#1F1A16] px-4 py-2 font-bold transition"
                                                    >
                                                        Ulas Menu
                                                    </button>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php else: ?>
                                                <button
                                                    type="button"
                                                    @click="bukaDetail(<?php echo e(Illuminate\Support\Js::from($detailPayload)); ?>)"
                                                    class="rounded-full border border-[#DCD4C8] bg-white hover:border-[#78533B] text-[#1F1A16] px-4 py-2 font-bold transition"
                                                >
                                                    Detail Pesanan
                                                </button>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                            <form method="POST" action="<?php echo e(route('pelanggan.pesan-lagi', ['kode' => $pesanan->kode])); ?>">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="rounded-full bg-[#78533B] hover:bg-[#221812] text-white px-4 py-2 font-bold transition shadow-sm">
                                                    Beli Lagi (Reorder)
                                                </button>
                                            </form>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-10 text-center space-y-3">
                                <h3 class="text-sm font-bold text-[#1F1A16]">Belum Ada Riwayat Transaksi</h3>
                                <p class="text-xs text-[#786E65]">Pesanan yang cocok dengan filter pencarian tidak ditemukan, atau Anda belum melakukan pemesanan.</p>
                                <a href="<?php echo e(route('pelanggan.katalog')); ?>" class="inline-block rounded-full bg-[#221812] text-white px-5 py-2.5 text-xs font-bold hover:bg-[#78533B] transition">
                                    Pesan Kopi Sekarang
                                </a>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- Pagination Summary Footer -->
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($daftarPesanan->total() > 0): ?>
                        <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-[#786E65]">
                            <span>Menampilkan <?php echo e($daftarPesanan->firstItem()); ?>–<?php echo e($daftarPesanan->lastItem()); ?> dari <?php echo e($daftarPesanan->total()); ?> transaksi</span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($daftarPesanan->hasPages()): ?>
                                <div><?php echo e($daftarPesanan->links()); ?></div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- Modal Detail Pesanan -->
        <div x-show="modalDetail !== null" style="display:none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/55 backdrop-blur-sm" x-transition.opacity>
            <div @click.away="modalDetail = null" class="bg-white rounded-3xl border border-[#EFEAE2] max-w-lg w-full p-6 sm:p-7 shadow-2xl space-y-5">
                <template x-if="modalDetail">
                    <div class="space-y-4">
                        <div class="flex items-start justify-between border-b border-[#F5F2EB] pb-3.5">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#78533B]" x-text="modalDetail.layanan"></span>
                                <h2 class="font-serif text-xl font-bold text-[#1F1A16] mt-0.5" x-text="'Detail Pesanan #' + modalDetail.kode"></h2>
                                <p class="text-[11px] text-[#786E65]" x-text="modalDetail.waktu + ' • Status: ' + modalDetail.status"></p>
                            </div>
                            <button type="button" @click="modalDetail = null" class="w-8 h-8 rounded-full bg-[#FAF7F2] hover:bg-[#EFEAE2] flex items-center justify-center font-bold">&times;</button>
                        </div>

                        <div class="space-y-2.5 max-h-56 overflow-y-auto pr-1 text-xs">
                            <template x-for="(it, idx) in modalDetail.items" :key="idx">
                                <div class="flex items-center justify-between gap-3 py-2 border-b border-dashed border-[#EFEAE2]">
                                    <div>
                                        <p class="font-bold text-[#1F1A16]" x-text="it.qty + 'x ' + it.nama"></p>
                                        <p x-show="it.varian" class="text-[11px] text-[#786E65]" x-text="it.varian"></p>
                                    </div>
                                    <span class="font-bold text-[#1F1A16] shrink-0" x-text="it.harga"></span>
                                </div>
                            </template>
                        </div>

                        <div class="rounded-2xl bg-[#FAF7F2] border border-[#EFEAE2] p-4 space-y-1.5 text-xs">
                            <div class="flex justify-between text-[#6B6158]"><span>Subtotal</span><span x-text="modalDetail.subtotal"></span></div>
                            <div class="flex justify-between text-[#6B6158]"><span>Pajak &amp; Layanan</span><span x-text="modalDetail.pajak + ' + ' + modalDetail.biaya_layanan"></span></div>
                            <div class="flex justify-between text-emerald-700"><span>Diskon Voucher</span><span x-text="'-' + modalDetail.diskon"></span></div>
                            <div class="flex justify-between font-extrabold text-sm text-[#1F1A16] pt-2 border-t border-[#EAE2D6]">
                                <span>Total (<span x-text="modalDetail.metode"></span>)</span>
                                <span x-text="modalDetail.total"></span>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2.5 pt-2">
                            <a :href="modalDetail.url_pdf" class="px-4 py-2 rounded-full border border-[#DCD4C8] text-xs font-bold text-[#1F1A16] hover:border-[#78533B]">Unduh Invoice</a>
                            <a :href="modalDetail.url_lacak" class="px-5 py-2 rounded-full bg-[#221812] hover:bg-[#78533B] text-white text-xs font-bold">Lacak Pesanan &rarr;</a>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Modal QR Meja / Reservasi -->
        <div x-show="modalQr !== null" style="display:none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/55 backdrop-blur-sm" x-transition.opacity>
            <div @click.away="modalQr = null" class="bg-white rounded-3xl border border-[#EFEAE2] max-w-sm w-full p-6 text-center space-y-4 shadow-2xl">
                <template x-if="modalQr">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between border-b border-[#F5F2EB] pb-3">
                            <span class="text-xs font-bold uppercase tracking-wider text-[#78533B]" x-text="modalQr.mejaLabel"></span>
                            <button type="button" @click="modalQr = null" class="w-7 h-7 rounded-full bg-[#FAF7F2] hover:bg-[#EFEAE2] flex items-center justify-center font-bold">&times;</button>
                        </div>

                        <div class="inline-block p-3 bg-white rounded-2xl border border-[#EFEAE2] shadow-inner">
                            <svg viewBox="0 0 21 21" class="w-40 h-40 text-[#1F1A16]" shape-rendering="crispEdges">
                                <rect width="21" height="21" fill="#FFFFFF"/>
                                <template x-for="(cell, i) in modalQr.cells" :key="i">
                                    <rect :x="cell[0]" :y="cell[1]" width="1" height="1" fill="currentColor"/>
                                </template>
                            </svg>
                        </div>

                        <div class="bg-[#FAF7F2] rounded-2xl border border-[#EFEAE2] p-3.5">
                            <p class="font-mono text-base font-extrabold text-[#1F1A16]" x-text="'#' + modalQr.kode"></p>
                            <p class="text-[11px] text-[#786E65] mt-1">Pindai atau tunjukkan QR ini kepada Barista Sembada untuk verifikasi meja &amp; pengambilan.</p>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Modal Beri Ulasan Menu -->
        <div x-show="modalUlasan !== null" style="display:none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/55 backdrop-blur-sm" x-transition.opacity>
            <div @click.away="modalUlasan = null" class="bg-white rounded-3xl border border-[#EFEAE2] max-w-md w-full p-6 sm:p-7 shadow-2xl space-y-5">
                <template x-if="modalUlasan">
                    <form method="POST" :action="modalUlasan.actionUrl" class="space-y-4 text-xs">
                        <?php echo csrf_field(); ?>
                        <div class="flex items-center justify-between border-b border-[#F5F2EB] pb-3.5">
                            <div>
                                <h2 class="font-serif text-xl font-bold text-[#1F1A16]">Ulas Sajian Sembada</h2>
                                <p class="text-[11px] text-[#786E65]" x-text="'Transaksi #' + modalUlasan.kode"></p>
                            </div>
                            <button type="button" @click="modalUlasan = null" class="w-8 h-8 rounded-full bg-[#FAF7F2] hover:bg-[#EFEAE2] flex items-center justify-center font-bold">&times;</button>
                        </div>

                        <div>
                            <label class="block font-bold text-[#1F1A16] mb-1.5">Menu yang Diulas</label>
                            <select name="produk_id" x-model="ulasanProdukId" required class="w-full rounded-xl border border-[#EFEAE2] bg-white px-3.5 py-2.5 font-semibold text-[#1F1A16] focus:border-[#78533B] focus:outline-none">
                                <template x-for="item in modalUlasan.items" :key="item.produk_id">
                                    <option :value="item.produk_id" x-text="item.nama"></option>
                                </template>
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-[#1F1A16] mb-1.5">Peringkat Rasa &amp; Penyajian</label>
                            <input type="hidden" name="rating" :value="ulasanRating">
                            <div class="flex items-center gap-2">
                                <template x-for="star in [1, 2, 3, 4, 5]" :key="star">
                                    <button type="button" @click="ulasanRating = star" class="p-1.5 rounded-lg hover:bg-[#FAF7F2] transition">
                                        <svg class="w-6 h-6 transition" :class="star <= ulasanRating ? 'text-[#EAB308]' : 'text-[#DCD4C8]'" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-[#1F1A16] mb-1.5">Catatan Ulasan Anda</label>
                            <textarea name="komentar" rows="3" required placeholder="Ceritakan pengalaman rasa kopi, tingkat kematangan beans, atau kehangatan hidangan..." class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/60 focus:bg-white px-3.5 py-2.5 focus:border-[#78533B] focus:outline-none"></textarea>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#F5F2EB]">
                            <button type="button" @click="modalUlasan = null" class="px-4 py-2 rounded-full font-semibold text-[#786E65]">Batal</button>
                            <button type="submit" class="px-6 py-2.5 rounded-full bg-[#78533B] hover:bg-[#221812] text-white font-bold transition shadow-sm">Kirim Ulasan</button>
                        </div>
                    </form>
                </template>
            </div>
        </div>

        <!-- Modal Retur RMA -->
        <div x-show="modalRma !== null" style="display:none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/55 backdrop-blur-sm" x-transition.opacity>
            <div @click.away="modalRma = null" class="bg-white rounded-3xl border border-[#EFEAE2] max-w-md w-full p-6 sm:p-7 shadow-2xl space-y-5">
                <template x-if="modalRma">
                    <form method="POST" :action="modalRma.actionUrl" class="space-y-4 text-xs">
                        <?php echo csrf_field(); ?>
                        <div class="flex items-center justify-between border-b border-[#F5F2EB] pb-3.5">
                            <div>
                                <h2 class="font-serif text-xl font-bold text-[#1F1A16]">Ajukan Komplain / Retur RMA</h2>
                                <p class="text-[11px] text-[#786E65]" x-text="'Garansi 2 Jam • #' + modalRma.kode"></p>
                            </div>
                            <button type="button" @click="modalRma = null" class="w-8 h-8 rounded-full bg-[#FAF7F2] hover:bg-[#EFEAE2] flex items-center justify-center font-bold">&times;</button>
                        </div>

                        <div>
                            <label class="block font-bold text-[#1F1A16] mb-1.5">Alasan Kendala</label>
                            <input type="text" name="alasan" required placeholder="Contoh: Minuman tumpah / salah ukuran gilingan" class="w-full rounded-xl border border-[#EFEAE2] bg-white px-3.5 py-2.5 focus:border-[#78533B] focus:outline-none">
                        </div>

                        <div>
                            <label class="block font-bold text-[#1F1A16] mb-1.5">Kronologi Singkat</label>
                            <textarea name="deskripsi_kendala" rows="3" required placeholder="Jelaskan kendala pesanan Anda..." class="w-full rounded-xl border border-[#EFEAE2] bg-white px-3.5 py-2.5 focus:border-[#78533B] focus:outline-none"></textarea>
                        </div>

                        <div>
                            <label class="block font-bold text-[#1F1A16] mb-1.5">Solusi yang Diinginkan</label>
                            <select name="opsi_penyelesaian" class="w-full rounded-xl border border-[#EFEAE2] bg-white px-3.5 py-2.5 font-semibold focus:border-[#78533B] focus:outline-none">
                                <option value="pengembalian_dana">Pengembalian Dana (Refund)</option>
                                <option value="tukar_menu_baru">Penggantian Menu / Beans Baru</option>
                            </select>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#F5F2EB]">
                            <button type="button" @click="modalRma = null" class="px-4 py-2 rounded-full font-semibold text-[#786E65]">Batal</button>
                            <button type="submit" class="px-6 py-2.5 rounded-full bg-rose-700 hover:bg-rose-800 text-white font-bold transition shadow-sm">Kirim Tiket RMA</button>
                        </div>
                    </form>
                </template>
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
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/pelanggan/akun/riwayat.blade.php ENDPATH**/ ?>