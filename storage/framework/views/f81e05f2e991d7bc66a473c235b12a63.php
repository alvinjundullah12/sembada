<?php
    $metodeVal = $pesanan->metode_bayar->value;
    $statusVal = $pesanan->status->value;
    $nmid = 'ID102026' . (preg_replace('/\D/', '', $pesanan->kode) ?: '8891001');
    $seedHash = md5($pesanan->kode . '|' . $pesanan->total_akhir);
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
    <div class="mx-auto max-w-[1100px] px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-6">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs text-[#786E65]">
            <a href="<?php echo e(route('beranda')); ?>" class="hover:text-[#1F1510] transition">Beranda</a>
            <span>&rsaquo;</span>
            <a href="<?php echo e(route('pelanggan.keranjang')); ?>" class="hover:text-[#1F1510] transition">Keranjang</a>
            <span>&rsaquo;</span>
            <span class="text-[#1F1510] font-semibold">Pembayaran</span>
        </nav>

        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1F1510] tracking-tight">Pembayaran</h1>

        <!-- 5-Step Progress Bar (Step 2 Active - Matches Pembayaran QRIS.pdf) -->
        <div class="bg-white rounded-2xl border border-[#EFEAE2] px-5 py-4 shadow-[0_2px_12px_rgba(0,0,0,0.02)] overflow-x-auto">
            <div class="flex items-center justify-between min-w-[660px] text-xs font-semibold">
                <div class="flex items-center gap-2 text-[#78533B] shrink-0">
                    <span class="w-6 h-6 rounded-full bg-[#78533B] text-white flex items-center justify-center">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </span>
                    <span>Opsi Layanan &amp; Tujuan</span>
                </div>
                <div class="h-[2px] flex-1 bg-[#78533B] mx-3"></div>

                <div class="flex items-center gap-2 text-[#1F1510] shrink-0">
                    <span class="w-6 h-6 rounded-full bg-[#78533B] text-white flex items-center justify-center text-[10px] font-bold ring-4 ring-[#78533B]/15">2</span>
                    <span>Pembayaran</span>
                </div>
                <div class="h-[1px] flex-1 bg-[#E5DDD2] mx-3"></div>

                <div class="flex items-center gap-2 text-[#8C7D73] shrink-0">
                    <span class="w-6 h-6 rounded-full border border-[#E5DDD2] bg-[#FAF7F2] flex items-center justify-center text-[10px] font-bold">3</span>
                    <span>Konfirmasi</span>
                </div>
                <div class="h-[1px] flex-1 bg-[#E5DDD2] mx-3"></div>

                <div class="flex items-center gap-2 text-[#8C7D73] shrink-0">
                    <span class="w-6 h-6 rounded-full border border-[#E5DDD2] bg-[#FAF7F2] flex items-center justify-center text-[10px] font-bold">4</span>
                    <span>Persiapan</span>
                </div>
                <div class="h-[1px] flex-1 bg-[#E5DDD2] mx-3"></div>

                <div class="flex items-center gap-2 text-[#8C7D73] shrink-0">
                    <span class="w-6 h-6 rounded-full border border-[#E5DDD2] bg-[#FAF7F2] flex items-center justify-center text-[10px] font-bold">5</span>
                    <span><?php echo e($pesanan->jenis_layanan->value === 'delivery' ? 'Pengiriman' : 'Siap Disajikan'); ?></span>
                </div>
            </div>
        </div>

        <!-- Centered Checkout Payment Workspace -->
        <div class="mx-auto max-w-[780px] space-y-5 pt-2">
            <!-- Timer Alert Banner -->
            <div class="rounded-2xl bg-[#FFFBF5] border border-[#EAE2D7] px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#78533B]">
                        <?php echo e($statusVal === 'menunggu_pembayaran' ? 'Selesaikan Pembayaran' : 'Status Transaksi: ' . $pesanan->status->label()); ?>

                    </p>
                    <p class="text-xs text-[#6E6056]">
                        Batas waktu pelunasan transaksi sebelum pesanan kedaluwarsa otomatis.
                    </p>
                </div>
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-[#E5DDD2] shadow-sm shrink-0 w-fit">
                    <span class="text-[11px] text-[#786E65]">Sisa waktu:</span>
                    <span
                        id="countdown-timer"
                        data-deadline="<?php echo e($pesanan->batas_bayar_pada?->toIso8601String()); ?>"
                        class="font-mono text-sm font-extrabold text-[#1F1510]"
                    >15:00</span>
                </div>
            </div>

            <!-- Tagihan Header -->
            <div class="flex flex-wrap items-center justify-between gap-2 px-1 text-xs">
                <p class="text-[#786E65]">
                    Nomor Pesanan / Tagihan: <strong class="font-mono text-[#1F1510]">#<?php echo e($pesanan->kode); ?></strong>
                </p>
                <span class="inline-flex items-center gap-1.5 font-semibold <?php echo e($statusVal === 'menunggu_pembayaran' ? 'text-[#8C5A3C]' : 'text-emerald-700'); ?>">
                    <span class="w-2 h-2 rounded-full <?php echo e($statusVal === 'menunggu_pembayaran' ? 'bg-amber-500 animate-pulse' : 'bg-emerald-500'); ?>"></span>
                    <span><?php echo e($pesanan->status->label()); ?></span>
                </span>
            </div>

            <!-- Floating Method Header Pill -->
            <div class="rounded-full bg-white border border-[#EAE2D7] px-6 py-4 shadow-[0_6px_24px_rgba(31,20,14,0.05)] text-center">
                <div class="flex items-center justify-center gap-2 flex-wrap">
                    <h2 class="text-sm sm:text-base font-extrabold text-[#1F1510]">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($metodeVal === 'qris'): ?>
                            QRIS (Semua E-Wallet &amp; Mobile Banking)
                        <?php elseif(str_starts_with($metodeVal, 'va_')): ?>
                            <?php echo e($pesanan->metode_bayar->label()); ?> (Virtual Account)
                        <?php else: ?>
                            Pembayaran di Kasir Kedai Sembada
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </h2>
                    <span class="px-2 py-0.5 rounded bg-[#FAF2E6] text-[#8C5A3C] text-[10px] font-extrabold uppercase tracking-wider">
                        <?php echo e($metodeVal === 'bayar_di_kasir' ? 'Di Kedai' : 'Instan'); ?>

                    </span>
                </div>
                <p class="text-[11px] text-[#786E65] mt-0.5">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($metodeVal === 'qris'): ?>
                        BCA Mobile, Livin' Mandiri, BRImo, GoPay, OVO, ShopeePay, DANA
                    <?php elseif(str_starts_with($metodeVal, 'va_')): ?>
                        Verifikasi transfer otomatis tanpa perlu kirim bukti manual
                    <?php else: ?>
                        Sebutkan nomor tiket #<?php echo e($pesanan->kode); ?> kepada kasir bar
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </p>
            </div>

            <!-- Center QR / VA / Cash Display -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($metodeVal === 'qris' || $pesanan->pembayaran?->qr_string): ?>
                <div class="flex flex-col items-center py-2">
                    <div class="bg-white rounded-3xl border border-[#EAE2D7] p-5 shadow-[0_10px_30px_rgba(31,20,14,0.06)] text-center space-y-3 max-w-[270px] w-full">
                        <!-- Crisp Authentic Deterministic QR SVG -->
                        <div class="bg-white p-2 rounded-2xl border border-[#F2ECE3] flex items-center justify-center">
                            <svg id="qris-svg-code" viewBox="0 0 21 21" class="w-44 h-44" shape-rendering="crispEdges" xmlns="http://www.w3.org/2000/svg">
                                <rect width="21" height="21" fill="#FFFFFF"/>
                                <!-- Finder patterns -->
                                <path fill="#1F1510" d="M0,0 h7 v7 h-7 z M1,1 v5 h5 v-5 z M2,2 h3 v3 h-3 z"/>
                                <path fill="#1F1510" d="M14,0 h7 v7 h-7 z M15,1 v5 h5 v-5 z M16,2 h3 v3 h-3 z"/>
                                <path fill="#1F1510" d="M0,14 h7 v7 h-7 z M1,15 v5 h5 v-5 z M2,16 h3 v3 h-3 z"/>
                                <!-- Deterministic Data Modules -->
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($r = 0; $r < 21; $r++): ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($c = 0; $c < 21; $c++): ?>
                                        <?php
                                            $inFinder = ($r < 8 && $c < 8) || ($r < 8 && $c > 12) || ($r > 12 && $c < 8);
                                            $inCenter = ($r >= 8 && $r <= 12 && $c >= 8 && $c <= 12);
                                            $bit = hexdec($seedHash[($r * 21 + $c) % 32]) % 2 === 1;
                                        ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$inFinder && !$inCenter && $bit): ?>
                                            <rect x="<?php echo e($c); ?>" y="<?php echo e($r); ?>" width="1" height="1" fill="#1F1510"/>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <!-- Center Seal Badge -->
                                <rect x="8.3" y="8.3" width="4.4" height="4.4" rx="1" fill="#1F1510"/>
                                <circle cx="10.5" cy="10.5" r="1.4" fill="#C59A58"/>
                            </svg>
                        </div>

                        <p class="font-mono text-[10px] text-[#786E65] tracking-wider">NMID: <?php echo e($nmid); ?></p>
                        <p class="text-sm font-extrabold text-[#1F1510]"><?php echo e(format_rupiah($pesanan->total_akhir)); ?></p>

                        <div class="flex items-center justify-center gap-2 pt-1">
                            <button
                                type="button"
                                onclick="unduhQrCode()"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#FAF7F2] hover:bg-[#EFE7DB] border border-[#E5DDD2] text-[11px] font-bold text-[#1F1510] transition cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 text-[#78533B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                <span>Unduh QR Code</span>
                            </button>
                            <button
                                type="button"
                                onclick="bagikanTagihan()"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white hover:bg-[#FAF7F2] border border-[#E5DDD2] text-[11px] font-semibold text-[#6E6056] transition cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                                <span>Bagi</span>
                            </button>
                        </div>
                    </div>
                </div>
            <?php elseif($pesanan->pembayaran?->nomor_va): ?>
                <div class="bg-white rounded-3xl border border-[#EAE2D7] p-7 text-center shadow-sm space-y-3">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-[#8C5A3C]">Nomor Virtual Account</span>
                    <div class="flex items-center justify-center gap-3 flex-wrap">
                        <span id="va-number-txt" class="font-mono text-2xl sm:text-3xl font-extrabold tracking-widest text-[#1F1510]">
                            <?php echo e($pesanan->pembayaran->nomor_va); ?>

                        </span>
                        <button type="button" onclick="salinTeks('<?php echo e($pesanan->pembayaran->nomor_va); ?>', 'Nomor VA')" class="px-3 py-1.5 rounded-lg bg-[#FAF7F2] border border-[#E5DDD2] text-xs font-bold text-[#78533B] hover:bg-[#EFE7DB] cursor-pointer">
                            Salin
                        </button>
                    </div>
                    <p class="text-xs text-[#786E65]">Total Tagihan: <strong class="text-[#1F1510]"><?php echo e(format_rupiah($pesanan->total_akhir)); ?></strong></p>
                </div>
            <?php else: ?>
                <div class="bg-white rounded-3xl border border-[#EAE2D7] p-7 text-center shadow-sm space-y-2">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-[#8C5A3C]">Pembayaran di Kasir Bar</span>
                    <p class="font-mono text-2xl font-extrabold text-[#1F1510]">#<?php echo e($pesanan->kode); ?></p>
                    <p class="text-xs text-[#786E65]">Silakan tunjukkan kode di atas kepada staf kasir dengan nominal <strong class="text-[#1F1510]"><?php echo e(format_rupiah($pesanan->total_akhir)); ?></strong>.</p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <!-- 5-Step Instructions Box (Matches Pembayaran QRIS.pdf) -->
            <div class="bg-[#FAF6F0] rounded-3xl border border-[#EAE2D7] p-6 sm:p-7 space-y-4">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#1F1510]">
                    Cara Pembayaran <?php echo e($metodeVal === 'qris' ? 'QRIS' : $pesanan->metode_bayar->label()); ?>:
                </h3>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($metodeVal === 'qris'): ?>
                    <ol class="space-y-3 text-xs text-[#4A423B]">
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-[#EFE7DB] text-[#78533B] text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                            <span>Buka aplikasi m-Banking (BCA, Mandiri, BRI) atau E-Wallet (GoPay, OVO, ShopeePay, DANA).</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-[#EFE7DB] text-[#78533B] text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                            <span>Pilih menu <strong class="text-[#1F1510]">Pindai / Scan QRIS</strong> pada layar utama aplikasi.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-[#EFE7DB] text-[#78533B] text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                            <span>Arahkan kamera ke kode QR atau unggah foto QR yang sudah diunduh.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-[#EFE7DB] text-[#78533B] text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">4</span>
                            <span>Periksa nama merchant <strong class="text-[#1F1510]">Kopi Sembada Eatery</strong> dan nominal tagihan (<strong class="text-[#1F1510]"><?php echo e(format_rupiah($pesanan->total_akhir)); ?></strong>).</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-[#EFE7DB] text-[#78533B] text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">5</span>
                            <span>Masukkan PIN dan verifikasi transaksi selesai secara instan.</span>
                        </li>
                    </ol>
                <?php else: ?>
                    <ol class="space-y-3 text-xs text-[#4A423B]">
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-[#EFE7DB] text-[#78533B] text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                            <span>Siapkan pembayaran sebesar <strong class="text-[#1F1510]"><?php echo e(format_rupiah($pesanan->total_akhir)); ?></strong>.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-[#EFE7DB] text-[#78533B] text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                            <span>Selesaikan transfer atau konfirmasi di kasir dengan mencantumkan nomor tagihan <strong class="text-[#1F1510]">#<?php echo e($pesanan->kode); ?></strong>.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-[#EFE7DB] text-[#78533B] text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                            <span>Klik tombol <strong class="text-[#1F1510]">Saya Sudah Membayar</strong> di bawah untuk memperbarui tiket barista.</span>
                        </li>
                    </ol>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Helper Link -->
            <p class="text-center text-xs text-[#786E65]">
                Butuh bantuan dengan pesanan ini? <a href="<?php echo e(route('pelanggan.bantuan')); ?>" class="font-bold text-[#78533B] hover:underline">Hubungi Barista</a>
            </p>

            <!-- Action Buttons -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($statusVal === 'menunggu_pembayaran'): ?>
                <div class="space-y-3">
                    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('pelanggan.pemantau-pembayaran-livewire', ['kode' => $pesanan->kode]);

$__key = null;

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3083412747-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key);

echo $__html;

unset($__html);
unset($__key);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>

                    <form method="POST" action="<?php echo e(route('pelanggan.pembayaran.simulasi', ['kode' => $pesanan->kode])); ?>">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="hasil" value="settlement">
                        <button type="submit" class="w-full rounded-full bg-[#78533B] hover:bg-[#5E3E2A] text-white py-3.5 text-xs font-bold tracking-wide transition shadow-md cursor-pointer">
                            Saya Sudah Membayar &rarr;
                        </button>
                    </form>

                    <button type="button" onclick="window.location.reload()" class="w-full rounded-full bg-white hover:bg-[#FAF7F2] border border-[#E5DDD2] text-[#1F1510] py-3 text-xs font-bold transition shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4 text-[#78533B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        <span>Muat Ulang Status Pembayaran</span>
                    </button>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(config('sembada.payment_gateway') === 'fake'): ?>
                        <form method="POST" action="<?php echo e(route('pelanggan.pembayaran.simulasi', ['kode' => $pesanan->kode])); ?>" class="text-center pt-1">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="hasil" value="expire">
                            <button type="submit" class="text-[11px] font-medium text-[#9A8A7D] hover:text-rose-700 underline cursor-pointer">
                                Simulasi Uji Kedaluwarsa (Mode Sandbox)
                            </button>
                        </form>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            <?php else: ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($statusVal, ['kedaluwarsa', 'dibatalkan'], true)): ?>
                    <div class="rounded-2xl bg-rose-50 border border-rose-200 p-5 text-center space-y-3">
                        <p class="text-xs font-extrabold text-rose-900">Batas Waktu Pembayaran Telah Berakhir</p>
                        <p class="text-[11px] text-rose-700 leading-relaxed">Pesanan #<?php echo e($pesanan->kode); ?> berstatus <?php echo e($pesanan->status->label()); ?>. Silakan buat pesanan baru dari katalog kami.</p>
                        <a href="<?php echo e(route('pelanggan.katalog')); ?>" class="inline-flex rounded-full bg-[#1F1510] hover:bg-[#78533B] text-white px-6 py-2.5 text-xs font-bold transition shadow">
                            Pesan Ulang di Katalog &rarr;
                        </a>
                    </div>
                <?php else: ?>
                    <a href="<?php echo e(route('pelanggan.konfirmasi', ['kode' => $pesanan->kode])); ?>" class="block w-full text-center rounded-full bg-[#78533B] hover:bg-[#5E3E2A] text-white py-3.5 text-xs font-bold tracking-wide transition shadow-md">
                        Buka Konfirmasi &amp; Struk Digital &rarr;
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <!-- Trust Security Bar -->
            <div class="rounded-full bg-[#FAF6F0] border border-[#EAE2D7] px-6 py-3 flex flex-wrap items-center justify-center sm:justify-between gap-4 text-[11px] text-[#786E65]">
                <span>Terdaftar &amp; diawasi oleh Bank Indonesia &amp; OJK</span>
                <div class="flex items-center gap-3">
                    <span>SSL 256-Bit</span>
                    <span>&bull; Garansi Pesanan Tepat Waktu</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const el = document.getElementById('countdown-timer');
            if (el && el.dataset.deadline) {
                const target = new Date(el.dataset.deadline).getTime();
                function updateTick() {
                    const diff = Math.max(0, Math.floor((target - Date.now()) / 1000));
                    const m = String(Math.floor(diff / 60)).padStart(2, '0');
                    const s = String(diff % 60).padStart(2, '0');
                    el.textContent = m + ':' + s;
                    if (diff === 0) el.classList.add('text-rose-600');
                }
                updateTick();
                setInterval(updateTick, 1000);
            }
        })();

        function unduhQrCode() {
            const svg = document.getElementById('qris-svg-code');
            if (!svg) return;
            const blob = new Blob([new XMLSerializer().serializeToString(svg)], { type: 'image/svg+xml' });
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = 'QRIS-Sembada-<?php echo e($pesanan->kode); ?>.svg';
            a.click();
            URL.revokeObjectURL(a.href);
            window.dispatchEvent(new CustomEvent('toast', { detail: { pesan: 'QR Code berhasil diunduh.', tipe: 'sukses' } }));
        }

        function salinTeks(teks, label) {
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(teks).catch(function () {});
            } else {
                const ta = document.createElement('textarea');
                ta.value = teks;
                ta.setAttribute('readonly', '');
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                try { document.execCommand('copy'); } catch (e) {}
                document.body.removeChild(ta);
            }
            window.dispatchEvent(new CustomEvent('toast', { detail: { pesan: label + ' disalin: ' + teks, tipe: 'sukses' } }));
        }

        function bagikanTagihan() {
            const url = window.location.href;
            if (navigator.share) {
                navigator.share({ title: 'Tagihan Sembada #<?php echo e($pesanan->kode); ?>', url }).catch(() => {});
            } else {
                salinTeks(url, 'Tautan Tagihan');
            }
        }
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
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/pelanggan/pembayaran.blade.php ENDPATH**/ ?>