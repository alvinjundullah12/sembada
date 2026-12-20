<?php if (isset($component)) { $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.admin','data' => ['title' => 'Dashboard ERP · Sembada Coffee & Eatery']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Dashboard ERP · Sembada Coffee & Eatery']); ?>
    <?php
        $labelPeriode = match($rentang) {
            'minggu_ini' => 'minggu ini',
            'bulan_ini' => 'bulan ini',
            default => 'hari ini',
        };
        $labelPeriodeKapital = match($rentang) {
            'minggu_ini' => 'Minggu Ini',
            'bulan_ini' => 'Bulan Ini',
            default => 'Hari Ini',
        };
        $labelSebelumnya = match($rentang) {
            'minggu_ini' => 'minggu lalu',
            'bulan_ini' => 'bulan lalu',
            default => 'kemarin',
        };
        $judulDistribusi = match($rentang) {
            'minggu_ini' => 'Distribusi Penjualan Harian (Minggu Ini)',
            'bulan_ini' => 'Distribusi Penjualan Periode Bulanan',
            default => 'Distribusi Penjualan Jam Operasional (Hari Ini)',
        };
        $subteksDistribusi = match($rentang) {
            'minggu_ini' => 'Data transaksi lunas per hari selama 7 hari terakhir (WIB)',
            'bulan_ini' => 'Data transaksi lunas per periode mingguan dalam bulan ini (WIB)',
            default => 'Data transaksi lunas per jam operasional hari ini (WIB)',
        };
        $adalahAdmin = auth()->user()?->adalahAdmin() ?? false;
        $totalItemGrafik = (int) array_sum(array_column($slotJam, 'item'));
        $totalOmzetGrafik = (int) array_sum(array_column($slotJam, 'omzet'));
    ?>

    <div class="space-y-6" x-data="{ modeGrafik: 'item' }">
        <!-- Header & Date Range Segmented Control -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-zinc-900">
                    Dashboard
                </h1>
                <p class="text-sm text-zinc-500 mt-1">
                    <?php echo e(now()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y')); ?> &middot; Data transaksi langsung tersinkron
                </p>
            </div>

            <div class="flex items-center gap-2.5 flex-wrap">
                <div class="inline-flex rounded-lg bg-zinc-200/70 border border-zinc-200/90 p-0.5 text-xs font-medium">
                    <a href="<?php echo e(route('admin.dashboard', ['rentang' => 'hari_ini'])); ?>" class="px-3 py-1.5 rounded-md transition <?php echo e($rentang === 'hari_ini' ? 'bg-white text-zinc-900 font-semibold shadow-sm' : 'text-zinc-600 hover:text-zinc-900'); ?>">
                        Hari Ini
                    </a>
                    <a href="<?php echo e(route('admin.dashboard', ['rentang' => 'minggu_ini'])); ?>" class="px-3 py-1.5 rounded-md transition <?php echo e($rentang === 'minggu_ini' ? 'bg-white text-zinc-900 font-semibold shadow-sm' : 'text-zinc-600 hover:text-zinc-900'); ?>">
                        Minggu Ini
                    </a>
                    <a href="<?php echo e(route('admin.dashboard', ['rentang' => 'bulan_ini'])); ?>" class="px-3 py-1.5 rounded-md transition <?php echo e($rentang === 'bulan_ini' ? 'bg-white text-zinc-900 font-semibold shadow-sm' : 'text-zinc-600 hover:text-zinc-900'); ?>">
                        Bulan Ini
                    </a>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($adalahAdmin): ?>
                    <a href="<?php echo e(route('admin.keuangan')); ?>" class="inline-flex items-center gap-2 rounded-lg bg-white hover:bg-zinc-50 border border-zinc-200 px-3.5 py-2 text-xs font-semibold text-zinc-800 transition shadow-sm">
                        <svg class="w-4 h-4 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Laporan Keuangan</span>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- Stock Warning Alert Banner -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($stokKritis->isNotEmpty()): ?>
            <div class="bg-amber-50/90 border border-amber-200 rounded-xl px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-[13px] text-amber-950">
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>
                        <strong class="font-semibold"><?php echo e($stokKritis->count()); ?> bahan baku di bawah batas minimum:</strong>
                        <?php echo e($stokKritis->take(3)->pluck('nama')->implode(', ')); ?><?php echo e($stokKritis->count() > 3 ? ', dan lainnya' : ''); ?>.
                    </span>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($adalahAdmin): ?>
                    <a href="<?php echo e(route('admin.stok')); ?>" class="font-semibold text-amber-900 hover:underline shrink-0">
                        Tinjau stok &rarr;
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- 4 Real KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-zinc-200/90 p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                <span class="text-[13px] text-zinc-500 font-medium block">Penjualan <?php echo e($labelPeriode); ?></span>
                <span class="text-2xl font-semibold text-zinc-900 tracking-tight block tabular-nums mt-1.5"><?php echo e(format_rupiah($pendapatanHariIni)); ?></span>
                <span class="inline-block text-xs font-medium mt-2 <?php echo e($persenDeltaPendapatan >= 0 ? 'text-emerald-700' : 'text-rose-600'); ?>">
                    <?php echo e($persenDeltaPendapatan >= 0 ? '+' : ''); ?><?php echo e($persenDeltaPendapatan); ?>% dibanding <?php echo e($labelSebelumnya); ?>

                </span>
            </div>

            <div class="bg-white rounded-xl border border-zinc-200/90 p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                <span class="text-[13px] text-zinc-500 font-medium block">Pesanan Masuk <?php echo e($labelPeriode); ?></span>
                <span class="text-2xl font-semibold text-zinc-900 tracking-tight block tabular-nums mt-1.5"><?php echo e($pesananMasukPeriode); ?></span>
                <span class="inline-block text-xs font-medium text-amber-700 mt-2">
                    <?php echo e($pesananMenunggu); ?> menunggu bayar / antre
                </span>
            </div>

            <div class="bg-white rounded-xl border border-zinc-200/90 p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                <span class="text-[13px] text-zinc-500 font-medium block">Member &amp; Pelanggan Aktif</span>
                <span class="text-2xl font-semibold text-zinc-900 tracking-tight block tabular-nums mt-1.5"><?php echo e(number_format($pelangganAktif, 0, ',', '.')); ?></span>
                <span class="inline-block text-xs font-medium text-zinc-600 mt-2">
                    +<?php echo e($memberBaruBulanIni); ?> member baru bulan ini
                </span>
            </div>

            <div class="bg-white rounded-xl border border-zinc-200/90 p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                <span class="text-[13px] text-zinc-500 font-medium block">Pengiriman Berjalan</span>
                <span class="text-2xl font-semibold text-zinc-900 tracking-tight block tabular-nums mt-1.5"><?php echo e($pengirimanBerjalan); ?></span>
                <span class="inline-block text-xs font-medium mt-2 <?php echo e($pengirimanBerjalan > 0 ? 'text-indigo-700' : 'text-zinc-500'); ?>">
                    <?php echo e($pengirimanBerjalan > 0 ? 'Kurir aktif di jalan' : 'Semua delivery tuntas'); ?>

                </span>
            </div>
        </div>

        <!-- Middle Row: Hourly Chart + Status Pesanan -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            <div class="lg:col-span-8 bg-white rounded-xl border border-zinc-200/90 p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.03)] space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-semibold text-zinc-900"><?php echo e($judulDistribusi); ?></h2>
                        <p class="text-xs text-zinc-500 mt-0.5"><?php echo e($subteksDistribusi); ?></p>
                    </div>
                    <div class="inline-flex rounded-lg bg-zinc-100 border border-zinc-200 p-0.5 text-xs font-medium">
                        <button type="button" @click="modeGrafik = 'item'" :class="modeGrafik === 'item' ? 'bg-white text-zinc-900 font-semibold shadow-sm' : 'text-zinc-600 hover:text-zinc-900'" class="px-3 py-1 rounded-md transition">Item Terjual</button>
                        <button type="button" @click="modeGrafik = 'omzet'" :class="modeGrafik === 'omzet' ? 'bg-white text-zinc-900 font-semibold shadow-sm' : 'text-zinc-600 hover:text-zinc-900'" class="px-3 py-1 rounded-md transition">Omzet (Rp)</button>
                    </div>
                </div>

                <!-- Real Data Bar Chart -->
                <div class="h-56 flex items-end justify-between gap-3 sm:gap-5 pt-6 px-2 pb-2 border-b border-zinc-100">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $slotJam; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group">
                            <span x-show="modeGrafik === 'item'" class="text-xs font-medium text-zinc-700 tabular-nums"><?php echo e($slot['item']); ?></span>
                            <span x-show="modeGrafik === 'omzet'" x-cloak class="text-xs font-medium text-zinc-700 tabular-nums"><?php echo e($slot['omzet'] > 0 ? number_format($slot['omzet'] / 1000, 0) . 'rb' : '0'); ?></span>

                            <div class="w-full max-w-[40px] h-full flex items-end justify-center bg-zinc-100/80 rounded-t-md overflow-hidden">
                                <div
                                    x-show="modeGrafik === 'item'"
                                    class="w-full rounded-t-md bg-[#78533B] group-hover:bg-[#5E402D] transition-all duration-200"
                                    style="height: <?php echo e(max(4, $slot['persen_item'])); ?>%;"
                                ></div>
                                <div
                                    x-show="modeGrafik === 'omzet'"
                                    x-cloak
                                    class="w-full rounded-t-md bg-[#78533B] group-hover:bg-[#5E402D] transition-all duration-200"
                                    style="height: <?php echo e(max(4, $slot['persen_omzet'])); ?>%;"
                                ></div>
                            </div>
                            <span class="text-xs font-medium text-zinc-500 font-mono"><?php echo e($slot['label']); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="p-3.5 rounded-lg bg-zinc-50 border border-zinc-200/80 text-[13px] text-zinc-700 flex flex-wrap items-center justify-between gap-2">
                    <span>
                        <strong class="font-semibold text-zinc-900">Puncak pesanan:</strong> <?php echo e($rentang === 'hari_ini' ? 'pukul ' . ($slotPuncak['label'] ?? '19:00') . ' WIB' : ($slotPuncak['label'] ?? '-')); ?>

                        (<?php echo e($slotPuncak['pesanan'] ?? 0); ?> transaksi &middot; layanan <?php echo e($layananDominan); ?>)
                    </span>
                    <span class="font-semibold text-[#78533B] tabular-nums">
                        <span x-show="modeGrafik === 'item'" x-transition.opacity.duration.200ms class="inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-[#78533B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            <span>Total <?php echo e($labelPeriodeKapital); ?>: <?php echo e(number_format($totalItemGrafik, 0, ',', '.')); ?> Item</span>
                        </span>
                        <span x-show="modeGrafik === 'omzet'" x-cloak x-transition.opacity.duration.200ms class="inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-[#78533B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Total <?php echo e($labelPeriodeKapital); ?>: <?php echo e(format_rupiah($totalOmzetGrafik)); ?></span>
                        </span>
                    </span>
                </div>
            </div>

            <!-- Right Status Breakdown -->
            <div class="lg:col-span-4 bg-white rounded-xl border border-zinc-200/90 p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.03)] space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold text-zinc-900">Status Pesanan</h2>
                    <span class="text-xs font-medium text-zinc-500 capitalize"><?php echo e($labelPeriode); ?></span>
                </div>

                <div class="divide-y divide-zinc-100 text-[13px]">
                    <div class="flex items-center justify-between py-2.5">
                        <span class="inline-flex items-center gap-2 font-medium text-zinc-700">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            Lunas &amp; Selesai
                        </span>
                        <span class="text-sm font-semibold text-zinc-900 tabular-nums"><?php echo e($statusBreakdown['selesai']); ?></span>
                    </div>

                    <div class="flex items-center justify-between py-2.5">
                        <span class="inline-flex items-center gap-2 font-medium text-zinc-700">
                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                            Menunggu Bayar
                        </span>
                        <span class="text-sm font-semibold text-zinc-900 tabular-nums"><?php echo e($statusBreakdown['menunggu']); ?></span>
                    </div>

                    <div class="flex items-center justify-between py-2.5">
                        <span class="inline-flex items-center gap-2 font-medium text-zinc-700">
                            <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                            Diproses / Siap
                        </span>
                        <span class="text-sm font-semibold text-zinc-900 tabular-nums"><?php echo e($statusBreakdown['diproses']); ?></span>
                    </div>

                    <div class="flex items-center justify-between py-2.5">
                        <span class="inline-flex items-center gap-2 font-medium text-zinc-700">
                            <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                            Dalam Pengiriman
                        </span>
                        <span class="text-sm font-semibold text-zinc-900 tabular-nums"><?php echo e($statusBreakdown['dikirim']); ?></span>
                    </div>

                    <div class="flex items-center justify-between py-2.5">
                        <span class="inline-flex items-center gap-2 font-medium text-zinc-700">
                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                            Batal / Kedaluwarsa
                        </span>
                        <span class="text-sm font-semibold text-zinc-900 tabular-nums"><?php echo e($statusBreakdown['dibatalkan']); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Row: Recent Orders Table + Critical Stock -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            <div class="lg:col-span-8 bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
                <div class="px-5 py-4 border-b border-zinc-100 flex items-center justify-between">
                    <h2 class="text-base font-semibold text-zinc-900">Pesanan Terbaru</h2>
                    <a href="<?php echo e(route('admin.pesanan')); ?>" class="text-xs font-semibold text-[#78533B] hover:underline">
                        Lihat Semua Pesanan &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[13px] border-collapse">
                        <thead>
                            <tr class="border-b border-zinc-200 bg-zinc-50/80 text-xs font-medium text-zinc-500">
                                <th class="py-3 px-5">Pesanan</th>
                                <th class="py-3 px-4">Pelanggan</th>
                                <th class="py-3 px-4">Layanan</th>
                                <th class="py-3 px-4">Total</th>
                                <th class="py-3 px-5">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $pesananTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-zinc-50/80 transition">
                                    <td class="py-3 px-5 font-mono text-xs font-semibold text-zinc-900"><?php echo e($p->kode); ?></td>
                                    <td class="py-3 px-4 font-medium text-zinc-900"><?php echo e($p->nama_pemesan); ?></td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-0.5 rounded-md bg-zinc-100 text-xs font-medium text-zinc-700">
                                            <?php echo e($p->jenis_layanan?->label() ?? '-'); ?>

                                        </span>
                                    </td>
                                    <td class="py-3 px-4 font-semibold text-zinc-900 tabular-nums"><?php echo e(format_rupiah($p->total_akhir)); ?></td>
                                    <td class="py-3 px-5">
                                        <?php if (isset($component)) { $__componentOriginal435aefee4aa6dd7f20df034696ae03b9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal435aefee4aa6dd7f20df034696ae03b9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge-status','data' => ['status' => $p->status,'erp' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge-status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($p->status),'erp' => true]); ?>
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
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-zinc-500">Belum ada transaksi pesanan.</td>
                                </tr>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Critical Stock Widget -->
            <div class="lg:col-span-4 bg-white rounded-xl border border-zinc-200/90 p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.03)] space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold text-zinc-900">Pantauan Stok Kritis</h2>
                    <span class="px-2 py-0.5 rounded-md text-xs font-medium <?php echo e($stokKritis->isNotEmpty() ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200'); ?>">
                        <?php echo e($stokKritis->isNotEmpty() ? $stokKritis->count() . ' Perlu PO' : 'Semua Aman'); ?>

                    </span>
                </div>

                <div class="space-y-3.5 text-[13px]">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $stokKritis->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bKritis): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $persenStok = $bKritis->stok_minimum > 0
                                ? min(100, max(5, (int) round(($bKritis->stok_saat_ini / ($bKritis->stok_minimum * 2)) * 100)))
                                : 15;
                        ?>
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-zinc-900">
                                <span class="font-medium truncate pr-2"><?php echo e($bKritis->nama); ?></span>
                                <span class="text-xs font-mono text-zinc-500 shrink-0"><?php echo e($bKritis->stok_saat_ini); ?> / <?php echo e($bKritis->stok_minimum); ?> <?php echo e($bKritis->satuan); ?></span>
                            </div>
                            <div class="w-full h-1.5 rounded-full bg-zinc-100 overflow-hidden">
                                <div class="h-full <?php echo e($bKritis->stok_saat_ini <= ($bKritis->stok_minimum * 0.5) ? 'bg-rose-600' : 'bg-amber-500'); ?> rounded-full" style="width: <?php echo e($persenStok); ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="p-3.5 rounded-lg bg-emerald-50/70 border border-emerald-200 text-emerald-900 text-[13px]">
                            Seluruh bahan baku berada di atas batas minimum safety stock.
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($adalahAdmin): ?>
                    <div class="pt-3 border-t border-zinc-100">
                        <a href="<?php echo e(route('admin.stok')); ?>" class="block text-center text-xs font-semibold text-[#78533B] hover:underline">
                            Kelola Stok &amp; Bill of Materials &rarr;
                        </a>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>