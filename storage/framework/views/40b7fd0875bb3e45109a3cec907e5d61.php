<?php if (isset($component)) { $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.admin','data' => ['title' => 'Penjualan & Riwayat Transaksi · Sembada ERP']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Penjualan & Riwayat Transaksi · Sembada ERP']); ?>
    <div
        x-data="{
            filterMetode: 'semua',
            cari: '',
            modalVoid: false,
            pesananVoid: null,
            jenisTindakan: 'void'
        }"
        @keydown.escape.window="modalVoid = false"
        class="space-y-6"
    >
        <!-- Header Halaman -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-zinc-900">Penjualan &amp; Rekapitulasi Transaksi</h1>
                <p class="text-sm text-zinc-500 mt-1">Riwayat seluruh transaksi harian, filter metode pembayaran kasir, cetak ulang struk, serta audit Void &amp; Refund.</p>
            </div>
            <div class="flex items-center gap-2 self-start sm:self-auto">
                <a href="<?php echo e(route('admin.pos.kasir')); ?>" class="inline-flex items-center gap-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 px-3.5 py-2 text-[13px] font-semibold text-white transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5"/></svg>
                    <span>Buka POS Kasir</span>
                </a>
                <a href="<?php echo e(route('admin.pesanan')); ?>" class="inline-flex items-center gap-2 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-50 px-3.5 py-2 text-[13px] font-medium text-zinc-700 transition shadow-sm">
                    Antrean Barista &rarr;
                </a>
            </div>
        </div>

        <!-- 4 Real Sales KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php if (isset($component)) { $__componentOriginala4ae059936bc185e758290466e2179c1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala4ae059936bc185e758290466e2179c1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi-card','data' => ['judul' => 'Total Penjualan Bersih','nilai' => format_rupiah($totalPenjualanBersih),'aksen' => 'hijau','subteks' => 'Akumulasi transaksi lunas &amp; selesai']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('kpi-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['judul' => 'Total Penjualan Bersih','nilai' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(format_rupiah($totalPenjualanBersih)),'aksen' => 'hijau','subteks' => 'Akumulasi transaksi lunas &amp; selesai']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala4ae059936bc185e758290466e2179c1)): ?>
<?php $attributes = $__attributesOriginala4ae059936bc185e758290466e2179c1; ?>
<?php unset($__attributesOriginala4ae059936bc185e758290466e2179c1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala4ae059936bc185e758290466e2179c1)): ?>
<?php $component = $__componentOriginala4ae059936bc185e758290466e2179c1; ?>
<?php unset($__componentOriginala4ae059936bc185e758290466e2179c1); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginala4ae059936bc185e758290466e2179c1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala4ae059936bc185e758290466e2179c1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi-card','data' => ['judul' => 'Transaksi Sah','nilai' => number_format($totalPesananSah) . ' Pesanan','subteks' => 'Tidak termasuk pesanan batal/kedaluwarsa']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('kpi-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['judul' => 'Transaksi Sah','nilai' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(number_format($totalPesananSah) . ' Pesanan'),'subteks' => 'Tidak termasuk pesanan batal/kedaluwarsa']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala4ae059936bc185e758290466e2179c1)): ?>
<?php $attributes = $__attributesOriginala4ae059936bc185e758290466e2179c1; ?>
<?php unset($__attributesOriginala4ae059936bc185e758290466e2179c1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala4ae059936bc185e758290466e2179c1)): ?>
<?php $component = $__componentOriginala4ae059936bc185e758290466e2179c1; ?>
<?php unset($__componentOriginala4ae059936bc185e758290466e2179c1); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginala4ae059936bc185e758290466e2179c1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala4ae059936bc185e758290466e2179c1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi-card','data' => ['judul' => 'Rata-rata Keranjang (AOV)','nilai' => format_rupiah($rataRataKeranjang),'subteks' => 'Nilai rata-rata per transaksi kasir']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('kpi-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['judul' => 'Rata-rata Keranjang (AOV)','nilai' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(format_rupiah($rataRataKeranjang)),'subteks' => 'Nilai rata-rata per transaksi kasir']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala4ae059936bc185e758290466e2179c1)): ?>
<?php $attributes = $__attributesOriginala4ae059936bc185e758290466e2179c1; ?>
<?php unset($__attributesOriginala4ae059936bc185e758290466e2179c1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala4ae059936bc185e758290466e2179c1)): ?>
<?php $component = $__componentOriginala4ae059936bc185e758290466e2179c1; ?>
<?php unset($__componentOriginala4ae059936bc185e758290466e2179c1); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginala4ae059936bc185e758290466e2179c1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala4ae059936bc185e758290466e2179c1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi-card','data' => ['judul' => 'Total Produk Terjual','nilai' => number_format($totalItemTerjual) . ' Porsi','subteks' => 'Cup kopi, makanan &amp; pastry']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('kpi-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['judul' => 'Total Produk Terjual','nilai' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(number_format($totalItemTerjual) . ' Porsi'),'subteks' => 'Cup kopi, makanan &amp; pastry']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala4ae059936bc185e758290466e2179c1)): ?>
<?php $attributes = $__attributesOriginala4ae059936bc185e758290466e2179c1; ?>
<?php unset($__attributesOriginala4ae059936bc185e758290466e2179c1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala4ae059936bc185e758290466e2179c1)): ?>
<?php $component = $__componentOriginala4ae059936bc185e758290466e2179c1; ?>
<?php unset($__componentOriginala4ae059936bc185e758290466e2179c1); ?>
<?php endif; ?>
        </div>

        <!-- Channel Breakdown Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $perLayanan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $labelLayanan = $row->jenis_layanan instanceof \App\Enums\LayananPesanan
                        ? $row->jenis_layanan->label()
                        : strtoupper(str_replace('_', ' ', (string) $row->jenis_layanan));
                    $porsiPersen = $totalPenjualanBersih > 0 ? round(($row->omzet / $totalPenjualanBersih) * 100) : 0;
                ?>
                <div class="bg-white rounded-xl border border-zinc-200/90 p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[13px] font-medium text-zinc-600"><?php echo e($labelLayanan); ?></span>
                        <span class="px-2 py-0.5 rounded-md bg-zinc-100 text-xs font-semibold text-zinc-700 tabular-nums"><?php echo e($porsiPersen); ?>% omzet</span>
                    </div>
                    <p class="text-2xl font-bold tracking-tight text-zinc-900 tabular-nums"><?php echo e(format_rupiah($row->omzet)); ?></p>
                    <p class="text-xs text-zinc-500"><?php echo e($row->jumlah_pesanan); ?> transaksi berhasil</p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <!-- Top Menu + Payment Methods -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <div class="lg:col-span-7 bg-white rounded-xl border border-zinc-200/90 p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.03)] space-y-4">
                <h2 class="text-base font-semibold text-zinc-900">Peringkat Penjualan Menu Terlaris</h2>
                <div class="space-y-3.5 text-[13px]">
                    <?php $maksQty = max(1, (int) ($produkTerlaris->max('total_qty') ?? 1)); ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $produkTerlaris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php $pct = max(6, (int) round(($item->total_qty / $maksQty) * 100)); ?>
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-medium text-zinc-900">
                                    <span class="text-[#78533B] font-mono text-xs mr-1.5">#<?php echo e($idx + 1); ?></span>
                                    <?php echo e($item->nama_produk_snapshot); ?>

                                    <span class="font-mono text-xs text-zinc-400 ml-1"><?php echo e($item->sku_snapshot); ?></span>
                                </span>
                                <span class="font-semibold text-zinc-900 tabular-nums shrink-0"><?php echo e($item->total_qty); ?> porsi &middot; <?php echo e(format_rupiah($item->total_omzet)); ?></span>
                            </div>
                            <div class="w-full h-1.5 rounded-full bg-zinc-100 overflow-hidden">
                                <div class="h-full bg-[#78533B] rounded-full" style="width: <?php echo e($pct); ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-zinc-500">Belum ada data penjualan menu.</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <div class="lg:col-span-5 bg-white rounded-xl border border-zinc-200/90 p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.03)] space-y-4">
                <h2 class="text-base font-semibold text-zinc-900">Rekapitulasi Kanal Pembayaran</h2>
                <div class="space-y-2.5 text-[13px]">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $perMetodeBayar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $metodeStr = strtolower((string) ($pm->metode_bayar->value ?? $pm->metode_bayar));
                            $labelMetode = $pm->metode_bayar instanceof \App\Enums\MetodeBayar
                                ? $pm->metode_bayar->label()
                                : strtoupper(str_replace('_', ' ', (string) $pm->metode_bayar));
                        ?>
                        <div class="p-3.5 rounded-lg bg-zinc-50 border border-zinc-200/80 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5">
                                <span class="text-base">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(str_contains($metodeStr, 'tunai') || str_contains($metodeStr, 'cash')): ?> 💵
                                    <?php elseif(str_contains($metodeStr, 'qris')): ?> 📱
                                    <?php elseif(str_contains($metodeStr, 'bank') || str_contains($metodeStr, 'transfer')): ?> 🏦
                                    <?php else: ?> 💳 <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </span>
                                <div>
                                    <p class="font-medium text-zinc-900"><?php echo e($labelMetode); ?></p>
                                    <p class="text-xs text-zinc-500"><?php echo e($pm->jumlah_pesanan); ?> transaksi lunas</p>
                                </div>
                            </div>
                            <span class="font-semibold text-zinc-900 tabular-nums"><?php echo e(format_rupiah($pm->omzet)); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Filter Bar Metode Pembayaran & Pencarian -->
        <div class="bg-white rounded-xl border border-zinc-200/90 p-4 flex flex-col sm:flex-row items-center justify-between gap-3 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
            <div class="flex items-center gap-1.5 text-xs font-medium flex-wrap">
                <span class="text-zinc-500 mr-1 hidden sm:inline">Filter Pembayaran:</span>
                <button type="button" @click="filterMetode = 'semua'" :class="filterMetode === 'semua' ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition cursor-pointer">Semua</button>
                <button type="button" @click="filterMetode = 'tunai'" :class="filterMetode === 'tunai' ? 'bg-emerald-700 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition cursor-pointer">💵 Tunai (Cash)</button>
                <button type="button" @click="filterMetode = 'qris'" :class="filterMetode === 'qris' ? 'bg-amber-600 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition cursor-pointer">📱 QRIS</button>
                <button type="button" @click="filterMetode = 'transfer'" :class="filterMetode === 'transfer' ? 'bg-blue-700 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition cursor-pointer">🏦 Transfer Bank</button>
            </div>
            <div class="relative w-full sm:w-72">
                <input type="text" x-model="cari" placeholder="Cari kode pesanan atau nama..." class="w-full pl-9 pr-4 py-2 rounded-lg border border-zinc-200 bg-zinc-50 text-[13px] text-zinc-900 placeholder-zinc-400 focus:border-[#78533B] focus:bg-white focus:outline-none">
                <svg class="w-4 h-4 text-zinc-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
        </div>

        <!-- Tabel Riwayat Transaksi Penjualan Lengkap -->
        <div class="bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-x-auto">
            <div class="px-5 py-4 border-b border-zinc-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-zinc-900">Riwayat Transaksi Penjualan Kasir</h2>
                    <p class="text-xs text-zinc-500 mt-0.5">Daftar transaksi harian, status pembayaran, cetak ulang struk, dan opsi void transaksi</p>
                </div>
                <span class="text-xs text-zinc-500 tabular-nums">Menampilkan <?php echo e($daftarTransaksiPenjualan->count()); ?> transaksi terakhir</span>
            </div>
            <table class="w-full text-left text-[13px] border-collapse min-w-[840px]">
                <thead>
                    <tr class="border-b border-zinc-200 bg-zinc-50/80 text-xs font-medium text-zinc-500">
                        <th class="py-3 px-4">Kode &amp; Waktu</th>
                        <th class="py-3 px-4">Pelanggan &amp; Layanan</th>
                        <th class="py-3 px-4">Metode Bayar</th>
                        <th class="py-3 px-4 text-right">Subtotal</th>
                        <th class="py-3 px-4 text-right">Diskon</th>
                        <th class="py-3 px-4 text-right">Penjualan Bersih</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-center">Aksi Transaksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $daftarTransaksiPenjualan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $metodeVal = strtolower((string) ($trx->metode_bayar->value ?? $trx->metode_bayar ?? 'tunai'));
                            $kategoriMetode = str_contains($metodeVal, 'qris') ? 'qris' : (str_contains($metodeVal, 'transfer') || str_contains($metodeVal, 'bank') ? 'transfer' : 'tunai');
                            $bisaVoid = $trx->status->value !== 'dibatalkan' && $trx->status->value !== 'kedaluwarsa';
                        ?>
                        <tr
                            x-show="(filterMetode === 'semua' || filterMetode === '<?php echo e($kategoriMetode); ?>') && (!cari || '<?php echo e(strtolower($trx->kode . ' ' . $trx->nama_pemesan)); ?>'.includes(cari.toLowerCase()))"
                            class="hover:bg-zinc-50/70 transition"
                        >
                            <td class="p-4">
                                <span class="font-mono text-xs font-bold text-zinc-900 block"><?php echo e($trx->kode); ?></span>
                                <span class="text-xs text-zinc-500"><?php echo e(waktu_wib($trx->dibuat_pada)); ?></span>
                            </td>
                            <td class="p-4">
                                <span class="font-medium text-zinc-900 block"><?php echo e($trx->nama_pemesan); ?></span>
                                <span class="text-xs text-zinc-500"><?php echo e($trx->jenis_layanan?->label()); ?> (<?php echo e($trx->items->sum('qty')); ?> item)</span>
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-md text-xs font-semibold inline-flex items-center gap-1 <?php echo e($kategoriMetode === 'tunai' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : ($kategoriMetode === 'qris' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-blue-50 text-blue-800 border border-blue-200')); ?>">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kategoriMetode === 'tunai'): ?> 💵 <?php elseif($kategoriMetode === 'qris'): ?> 📱 <?php else: ?> 🏦 <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php echo e($trx->metode_bayar?->label() ?? strtoupper($metodeVal)); ?>

                                </span>
                            </td>
                            <td class="p-4 text-right tabular-nums text-zinc-700"><?php echo e(format_rupiah($trx->subtotal)); ?></td>
                            <td class="p-4 text-right tabular-nums text-rose-600"><?php echo e($trx->diskon > 0 ? '-' . format_rupiah($trx->diskon) : 'Rp 0'); ?></td>
                            <td class="p-4 text-right font-bold text-zinc-900 tabular-nums"><?php echo e(format_rupiah($trx->total_akhir)); ?></td>
                            <td class="p-4 text-center"><?php if (isset($component)) { $__componentOriginal435aefee4aa6dd7f20df034696ae03b9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal435aefee4aa6dd7f20df034696ae03b9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge-status','data' => ['status' => $trx->status,'erp' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge-status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($trx->status),'erp' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal435aefee4aa6dd7f20df034696ae03b9)): ?>
<?php $attributes = $__attributesOriginal435aefee4aa6dd7f20df034696ae03b9; ?>
<?php unset($__attributesOriginal435aefee4aa6dd7f20df034696ae03b9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal435aefee4aa6dd7f20df034696ae03b9)): ?>
<?php $component = $__componentOriginal435aefee4aa6dd7f20df034696ae03b9; ?>
<?php unset($__componentOriginal435aefee4aa6dd7f20df034696ae03b9); ?>
<?php endif; ?></td>
                            <td class="p-4 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <!-- Tombol Cetak Struk -->
                                    <a
                                        href="<?php echo e(route('admin.pesanan.struk-pdf', $trx->kode)); ?>"
                                        target="_blank"
                                        title="Cetak Ulang Struk"
                                        class="p-1.5 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-50 text-zinc-700 hover:text-zinc-900 transition shadow-sm cursor-pointer"
                                    >
                                        <svg class="w-4 h-4 text-[#78533B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                    </a>

                                    <!-- Tombol Void / Refund -->
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bisaVoid): ?>
                                        <button
                                            type="button"
                                            @click="pesananVoid = {
                                                id: '<?php echo e($trx->id); ?>',
                                                kode: '<?php echo e($trx->kode); ?>',
                                                nama_pemesan: '<?php echo e(addslashes($trx->nama_pemesan)); ?>',
                                                total_akhir: '<?php echo e(format_rupiah($trx->total_akhir)); ?>',
                                                metode: '<?php echo e($trx->metode_bayar?->label() ?? 'Tunai'); ?>'
                                            }; modalVoid = true"
                                            title="Void / Refund Transaksi"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold transition cursor-pointer shadow-sm"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                            <span>Void</span>
                                        </button>
                                    <?php else: ?>
                                        <span class="text-xs text-zinc-400 italic">Dibatalkan</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="p-8 text-center text-zinc-500">Belum ada transaksi penjualan tercatat.</td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Tabel Log Transaksi Dibatalkan / Void / Refund -->
        <div class="bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-x-auto">
            <div class="px-5 py-4 border-b border-zinc-100 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-rose-100 text-rose-800 flex items-center justify-center font-bold text-sm">
                        ⚠️
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-zinc-900">Log Transaksi Dibatalkan, Void &amp; Refund</h2>
                        <p class="text-xs text-zinc-500 mt-0.5">Pencatatan ketat pembatalan transaksi kasir untuk transparansi audit dan pencegahan kecurangan (fraud)</p>
                    </div>
                </div>
                <span class="text-xs px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 font-semibold border border-rose-200">
                    <?php echo e($daftarTransaksiVoid->count()); ?> Transaksi Void
                </span>
            </div>
            <table class="w-full text-left text-[13px] border-collapse min-w-[700px]">
                <thead>
                    <tr class="border-b border-zinc-200 bg-zinc-50/80 text-xs font-medium text-zinc-500">
                        <th class="py-3 px-4">Kode Transaksi</th>
                        <th class="py-3 px-4">Pelanggan</th>
                        <th class="py-3 px-4 text-right">Nominal Refund</th>
                        <th class="py-3 px-4">Waktu Pembatalan</th>
                        <th class="py-3 px-4">Alasan Audit / Catatan Void</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $daftarTransaksiVoid; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vTrx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $catatanVoid = $vTrx->riwayatStatus->where('status_baru', 'dibatalkan')->last()?->catatan ?? 'Pembatalan transaksi oleh staf';
                        ?>
                        <tr class="hover:bg-zinc-50/70 transition">
                            <td class="p-4 font-mono font-bold text-xs text-rose-700"><?php echo e($vTrx->kode); ?></td>
                            <td class="p-4 font-medium text-zinc-900"><?php echo e($vTrx->nama_pemesan); ?></td>
                            <td class="p-4 text-right font-bold text-rose-600 tabular-nums"><?php echo e(format_rupiah($vTrx->total_akhir)); ?></td>
                            <td class="p-4 text-xs text-zinc-500"><?php echo e(waktu_wib($vTrx->dibatalkan_pada ?? $vTrx->updated_at)); ?></td>
                            <td class="p-4 text-zinc-700 text-xs">
                                <span class="px-2 py-0.5 rounded bg-zinc-100 border border-zinc-200 font-mono text-zinc-800"><?php echo e($catatanVoid); ?></span>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="p-8 text-center text-xs text-zinc-400">
                                Tidak ada transaksi yang dibatalkan atau di-void pada periode ini.
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Modal Konfirmasi Void / Refund Transaksi -->
        <div x-show="modalVoid" x-cloak @click.self="modalVoid = false" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/45 backdrop-blur-[2px] p-4">
            <div class="bg-white rounded-xl border border-zinc-200 w-full max-w-lg shadow-2xl overflow-hidden text-sm" x-show="pesananVoid">
                <div class="px-6 py-4 border-b border-zinc-200 flex items-center justify-between bg-rose-50/60">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-full bg-rose-600 text-white flex items-center justify-center text-xs font-bold">!</span>
                        <div>
                            <h3 class="text-base font-semibold text-rose-950">Konfirmasi Void / Refund Transaksi</h3>
                            <p class="text-xs text-rose-700 mt-0.5" x-text="'Pesanan: ' + pesananVoid?.kode + ' &middot; ' + pesananVoid?.nama_pemesan"></p>
                        </div>
                    </div>
                    <button type="button" @click="modalVoid = false" class="p-1.5 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-100 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" :action="'/admin/penjualan/' + pesananVoid?.id + '/void'" class="p-6 space-y-4">
                    <?php echo csrf_field(); ?>

                    <!-- Ringkasan Nilai Transaksi -->
                    <div class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-200/80 flex items-center justify-between text-xs">
                        <div>
                            <span class="text-zinc-500 block">Metode Pembayaran:</span>
                            <span class="font-medium text-zinc-900" x-text="pesananVoid?.metode"></span>
                        </div>
                        <div class="text-right">
                            <span class="text-zinc-500 block">Nilai Transaksi:</span>
                            <span class="font-bold text-base text-rose-600" x-text="pesananVoid?.total_akhir"></span>
                        </div>
                    </div>

                    <!-- Pilihan Tindakan -->
                    <div>
                        <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Jenis Tindakan Pembatalan</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="flex items-center gap-2 p-3 rounded-lg border cursor-pointer transition" :class="jenisTindakan === 'void' ? 'border-[#78533B] bg-orange-50/40 text-zinc-900 font-semibold' : 'border-zinc-200 bg-white text-zinc-600'">
                                <input type="radio" name="jenis_tindakan" value="void" x-model="jenisTindakan" class="text-[#78533B]">
                                <div>
                                    <span class="block text-xs font-bold">Void Transaksi</span>
                                    <span class="block text-[11px] text-zinc-500 font-normal">Salah input / belum bayar</span>
                                </div>
                            </label>
                            <label class="flex items-center gap-2 p-3 rounded-lg border cursor-pointer transition" :class="jenisTindakan === 'refund' ? 'border-rose-600 bg-rose-50/40 text-zinc-900 font-semibold' : 'border-zinc-200 bg-white text-zinc-600'">
                                <input type="radio" name="jenis_tindakan" value="refund" x-model="jenisTindakan" class="text-rose-600">
                                <div>
                                    <span class="block text-xs font-bold">Refund Dana</span>
                                    <span class="block text-[11px] text-zinc-500 font-normal">Retur produk rusak / gagal</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Alasan Wajib Audit Log -->
                    <div>
                        <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Alasan Pembatalan / Void (Wajib untuk Jejak Audit)</label>
                        <textarea
                            name="alasan_void"
                            rows="3"
                            required
                            minlength="5"
                            placeholder="Contoh: Pelanggan salah memilih varian minuman, transaksi dibatalkan sebelum racikan dibuat kasir."
                            class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900 focus:border-[#78533B] focus:outline-none"
                        ></textarea>
                        <p class="text-[11px] text-zinc-500 mt-1">Catatan ini akan tersimpan permanen di Log Audit Sistem Sembada.</p>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-zinc-100">
                        <button type="button" @click="modalVoid = false" class="px-4 py-2 rounded-lg border border-zinc-200 font-medium text-zinc-700 hover:bg-zinc-50 cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-rose-700 hover:bg-rose-800 text-white font-semibold shadow-sm cursor-pointer">
                            Eksekusi Void Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3)): ?>
<?php $attributes = $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3; ?>
<?php unset($__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc8c9fd5d7827a77a31381de67195f0c3)): ?>
<?php $component = $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3; ?>
<?php unset($__componentOriginalc8c9fd5d7827a77a31381de67195f0c3); ?>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\sembada\resources\views/admin/penjualan.blade.php ENDPATH**/ ?>