<?php if (isset($component)) { $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.admin','data' => ['title' => 'Ringkasan Eksekutif & Profitabilitas · Sembada ERP']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Ringkasan Eksekutif & Profitabilitas · Sembada ERP']); ?>
    <div
        x-data="{
            tabMenu: 'terlaris',
            modalCustomTgl: false,
            modalTambahStaf: false,
            modalApproval: false,
            approvalPilihan: null,
            modalResetPass: false,
            stafResetPilihan: null,
            chartHoverIndex: null,
            bukaApproval(app) {
                this.approvalPilihan = app;
                this.modalApproval = true;
            },
            bukaResetPass(staf) {
                this.stafResetPilihan = staf;
                this.modalResetPass = true;
            }
        }"
        class="space-y-6"
    >
        <!-- Top Hero Banner -->
        <div class="rounded-2xl bg-[#161311] text-white p-6 sm:p-8 border border-white/10 shadow-xl relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-80 h-80 rounded-full bg-[#D5B588]/10 blur-3xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#D5B588]/15 border border-[#D5B588]/30 text-[#D5B588] text-xs font-semibold tracking-wide mb-2">
                        <span>☕</span>
                        <span>EKSEKUTIF &amp; DIREKSI OUTLET</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white font-serif">
                        Kinerja Penjualan &amp; Margin Keuntungan
                    </h1>
                    <p class="text-sm text-zinc-400 max-w-2xl leading-relaxed mt-1">
                        Konsolidasi pendapatan kotor, efisiensi HPP resep bahan baku, margin laba bersih aktual, serta pengawasan integritas operasional outlet secara terpusat.
                    </p>
                </div>

                <!-- Executive Quick Nav & Status -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <div class="bg-white/5 border border-white/10 rounded-xl px-4 py-3 backdrop-blur-sm text-xs space-y-1">
                        <div class="text-zinc-400 text-[11px] font-medium">Periode Aktif:</div>
                        <div class="font-bold text-[#D5B588] font-mono text-sm flex items-center gap-1.5">
                            <span>📅</span>
                            <span><?php echo e($labelPeriode); ?></span>
                        </div>
                    </div>
                    <div class="bg-white/5 border border-white/10 rounded-xl px-4 py-3 backdrop-blur-sm text-xs space-y-1 text-right sm:text-left">
                        <div class="text-zinc-400 text-[11px] font-medium">Status Outlet:</div>
                        <div class="font-bold text-emerald-400 font-mono text-sm flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span><?php echo e($outletAktif ? $outletAktif->nama : 'Semua Cabang (Konsolidasi)'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sticky Global Filter Bar -->
        <div class="sticky top-16 z-20 bg-white/95 backdrop-blur-md rounded-xl border border-zinc-200/90 p-3 sm:p-4 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-3">
            <!-- Filter Options Form -->
            <form method="GET" action="<?php echo e(route('admin.owner.dashboard')); ?>" id="formFilterOwner" class="flex flex-wrap items-center gap-2 text-xs">
                <!-- Dropdown Rentang Waktu -->
                <div class="flex items-center gap-1.5 bg-zinc-50 border border-zinc-200 rounded-lg px-2.5 py-1.5">
                    <span class="text-zinc-400 font-semibold">Rentang:</span>
                    <select
                        name="rentang"
                        onchange="if(this.value === 'custom') { $dispatch('buka-custom-modal'); } else { this.form.submit(); }"
                        class="bg-transparent border-0 text-xs font-semibold text-zinc-900 focus:ring-0 cursor-pointer p-0 pr-6"
                    >
                        <option value="hari_ini" <?php echo e($rentang === 'hari_ini' ? 'selected' : ''); ?>>Hari Ini</option>
                        <option value="7_hari" <?php echo e($rentang === '7_hari' ? 'selected' : ''); ?>>7 Hari Terakhir</option>
                        <option value="bulan_ini" <?php echo e($rentang === 'bulan_ini' ? 'selected' : ''); ?>>Bulan Ini</option>
                        <option value="bulan_lalu" <?php echo e($rentang === 'bulan_lalu' ? 'selected' : ''); ?>>Bulan Lalu</option>
                        <option value="custom" <?php echo e($rentang === 'custom' ? 'selected' : ''); ?>>Custom Date Range...</option>
                    </select>
                </div>

                <!-- Dropdown Cabang / Outlet -->
                <div class="flex items-center gap-1.5 bg-zinc-50 border border-zinc-200 rounded-lg px-2.5 py-1.5">
                    <span class="text-zinc-400 font-semibold">Cabang:</span>
                    <select
                        name="outlet_id"
                        onchange="this.form.submit()"
                        class="bg-transparent border-0 text-xs font-semibold text-zinc-900 focus:ring-0 cursor-pointer p-0 pr-6"
                    >
                        <option value="semua" <?php echo e($outletId === 'semua' ? 'selected' : ''); ?>>Semua Cabang (Global)</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $daftarOutlet; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($ot->id); ?>" <?php echo e($outletId === $ot->id ? 'selected' : ''); ?>>
                                <?php echo e($ot->nama); ?> <?php echo e($ot->utama ? '★' : ''); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rentang === 'custom' && $customMulai && $customSelesai): ?>
                    <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-[#D5B588]/20 text-[#78533B] font-mono text-[11px] font-bold border border-[#D5B588]/40">
                        <span><?php echo e(\Carbon\Carbon::parse($customMulai)->format('d/m/y')); ?> - <?php echo e(\Carbon\Carbon::parse($customSelesai)->format('d/m/y')); ?></span>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </form>

            <!-- Action Buttons: Export Options -->
            <div class="flex items-center gap-2 self-end md:self-auto shrink-0">
                <a
                    href="<?php echo e(route('admin.owner.export', ['format' => 'excel', 'rentang' => $rentang, 'outlet_id' => $outletId, 'tgl_mulai' => $customMulai, 'tgl_selesai' => $customSelesai])); ?>"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-50 font-semibold text-xs transition shadow-sm"
                    title="Unduh Data Transaksi format CSV / Excel"
                >
                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Export Excel</span>
                </a>

                <a
                    href="<?php echo e(route('admin.owner.export', ['format' => 'print', 'rentang' => $rentang, 'outlet_id' => $outletId, 'tgl_mulai' => $customMulai, 'tgl_selesai' => $customSelesai])); ?>"
                    target="_blank"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#161311] text-white hover:bg-[#2b241e] font-semibold text-xs transition shadow-sm"
                    title="Buka Dokumen Laporan Siap Cetak atau PDF"
                >
                    <svg class="w-3.5 h-3.5 text-[#D5B588]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Cetak / PDF</span>
                </a>
            </div>
        </div>

        <!-- 6 KPI Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
            <!-- KPI 1: Omzet Kotor -->
            <div class="bg-white rounded-xl border border-zinc-200/90 p-4 shadow-sm flex flex-col justify-between hover:border-zinc-300 transition">
                <div>
                    <div class="flex items-center justify-between text-xs text-zinc-500 mb-1">
                        <span class="font-semibold uppercase tracking-wider text-[10px]">Omzet Kotor</span>
                        <span class="text-sm">💵</span>
                    </div>
                    <div class="text-lg font-bold text-zinc-900 font-mono">
                        Rp <?php echo e(number_format($omzetKotor, 0, ',', '.')); ?>

                    </div>
                </div>
                <div class="mt-2 pt-2 border-t border-zinc-100 flex items-center justify-between text-[11px]">
                    <span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded font-bold <?php echo e($pertumbuhanOmzetKotor['warna'] === 'emerald' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'); ?>">
                        <?php echo e($pertumbuhanOmzetKotor['teks']); ?>

                    </span>
                    <span class="text-zinc-400">vs <?php echo e($labelLalu); ?></span>
                </div>
            </div>

            <!-- KPI 2: Pendapatan Bersih -->
            <div class="bg-white rounded-xl border border-zinc-200/90 p-4 shadow-sm flex flex-col justify-between hover:border-zinc-300 transition">
                <div>
                    <div class="flex items-center justify-between text-xs text-zinc-500 mb-1">
                        <span class="font-semibold uppercase tracking-wider text-[10px]">Pendapatan Bersih</span>
                        <span class="text-sm">📈</span>
                    </div>
                    <div class="text-lg font-bold text-emerald-700 font-mono">
                        Rp <?php echo e(number_format($pendapatanBersih, 0, ',', '.')); ?>

                    </div>
                </div>
                <div class="mt-2 pt-2 border-t border-zinc-100 flex items-center justify-between text-[11px]">
                    <span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded font-bold <?php echo e($pertumbuhanPendapatanBersih['warna'] === 'emerald' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'); ?>">
                        <?php echo e($pertumbuhanPendapatanBersih['teks']); ?>

                    </span>
                    <span class="text-zinc-400">vs <?php echo e($labelLalu); ?></span>
                </div>
            </div>

            <!-- KPI 3: Estimasi Laba Kotor & Margin % -->
            <div class="bg-white rounded-xl border border-zinc-200/90 p-4 shadow-sm flex flex-col justify-between hover:border-zinc-300 transition">
                <div>
                    <div class="flex items-center justify-between text-xs text-zinc-500 mb-1">
                        <span class="font-semibold uppercase tracking-wider text-[10px]">Laba Kotor (COGS)</span>
                        <span class="text-sm">🪙</span>
                    </div>
                    <div class="text-lg font-bold text-[#78533B] font-mono">
                        Rp <?php echo e(number_format($labaKotor, 0, ',', '.')); ?>

                    </div>
                </div>
                <div class="mt-2 pt-2 border-t border-zinc-100 flex items-center justify-between text-[11px]">
                    <span class="inline-flex items-center gap-1 font-bold text-zinc-800">
                        <span>Margin:</span>
                        <span class="text-[#78533B]"><?php echo e($marginKotorPersen); ?>%</span>
                    </span>
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded font-bold <?php echo e($pertumbuhanLabaKotor['warna'] === 'emerald' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'); ?>">
                        <?php echo e($pertumbuhanLabaKotor['teks']); ?>

                    </span>
                </div>
            </div>

            <!-- KPI 4: Total Transaksi & AOV -->
            <div class="bg-white rounded-xl border border-zinc-200/90 p-4 shadow-sm flex flex-col justify-between hover:border-zinc-300 transition">
                <div>
                    <div class="flex items-center justify-between text-xs text-zinc-500 mb-1">
                        <span class="font-semibold uppercase tracking-wider text-[10px]">Transaksi &amp; AOV</span>
                        <span class="text-sm">🛍️</span>
                    </div>
                    <div class="text-lg font-bold text-zinc-900 font-mono">
                        <?php echo e($totalTransaksi); ?> <span class="text-xs font-normal text-zinc-500">Order</span>
                    </div>
                </div>
                <div class="mt-2 pt-2 border-t border-zinc-100 flex items-center justify-between text-[11px]">
                    <span class="text-zinc-500 font-mono">AOV: Rp <?php echo e(number_format($aov, 0, ',', '.')); ?></span>
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded font-bold <?php echo e($pertumbuhanTransaksi['warna'] === 'emerald' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'); ?>">
                        <?php echo e($pertumbuhanTransaksi['teks']); ?>

                    </span>
                </div>
            </div>

            <!-- KPI 5: Belanja Restock / Procurement -->
            <div class="bg-white rounded-xl border border-zinc-200/90 p-4 shadow-sm flex flex-col justify-between hover:border-zinc-300 transition">
                <div>
                    <div class="flex items-center justify-between text-xs text-zinc-500 mb-1">
                        <span class="font-semibold uppercase tracking-wider text-[10px]">Belanja Restock</span>
                        <span class="text-sm">📦</span>
                    </div>
                    <div class="text-lg font-bold text-indigo-700 font-mono">
                        Rp <?php echo e(number_format($totalBelanjaPo, 0, ',', '.')); ?>

                    </div>
                </div>
                <div class="mt-2 pt-2 border-t border-zinc-100 flex items-center justify-between text-[11px]">
                    <span class="text-zinc-500">PO Disetujui</span>
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded font-bold <?php echo e($pertumbuhanBelanjaPo['warna'] === 'emerald' ? 'bg-indigo-50 text-indigo-700' : 'bg-zinc-100 text-zinc-700'); ?>">
                        <?php echo e($pertumbuhanBelanjaPo['teks']); ?>

                    </span>
                </div>
            </div>

            <!-- KPI 6: Kerugian Waste & Selisih Stok -->
            <div class="bg-white rounded-xl border border-zinc-200/90 p-4 shadow-sm flex flex-col justify-between hover:border-zinc-300 transition">
                <div>
                    <div class="flex items-center justify-between text-xs text-zinc-500 mb-1">
                        <span class="font-semibold uppercase tracking-wider text-[10px]">Waste &amp; Selisih</span>
                        <span class="text-sm">⚠️</span>
                    </div>
                    <div class="text-lg font-bold text-rose-600 font-mono">
                        Rp <?php echo e(number_format($totalKerugianWaste, 0, ',', '.')); ?>

                    </div>
                </div>
                <div class="mt-2 pt-2 border-t border-zinc-100 flex items-center justify-between text-[11px]">
                    <span class="text-zinc-400"><?php echo e(count($daftarWaste)); ?> Insiden</span>
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded font-bold <?php echo e($pertumbuhanKerugianWaste['arah'] === 'turun' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'); ?>">
                        <?php echo e($pertumbuhanKerugianWaste['teks']); ?>

                    </span>
                </div>
            </div>
        </div>

        <!-- Section 3: Visualisasi Data & Analitik Bisnis (Charts) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Chart 1: Grafik Tren Multi-Line / Area (Net vs HPP vs Laba Kotor) -->
            <div class="lg:col-span-2 bg-white rounded-xl border border-zinc-200/90 p-5 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                        <div>
                            <h2 class="text-base font-bold text-zinc-900">Tren Finansial: Pendapatan Bersih vs HPP vs Laba Kotor</h2>
                            <p class="text-xs text-zinc-500">Pergerakan efisiensi biaya bahan baku berbanding pertumbuhan pendapatan harian.</p>
                        </div>
                        <div class="flex items-center gap-3 text-xs font-medium">
                            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-emerald-500 inline-block"></span> Pendapatan</span>
                            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-[#D5B588] inline-block"></span> Laba Kotor</span>
                            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-rose-400 inline-block"></span> HPP (COGS)</span>
                        </div>
                    </div>

                    <!-- Interactive Bar/Area Chart Grid -->
                    <div class="relative pt-4 pb-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(empty($dataTren['titik'])): ?>
                            <div class="h-56 flex items-center justify-center text-xs text-zinc-400">
                                Belum ada transaksi tercatat pada rentang periode ini.
                            </div>
                        <?php else: ?>
                            <div class="h-60 flex items-end gap-2 sm:gap-4 px-2 border-b border-zinc-200">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $dataTren['titik']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div
                                        class="flex-1 flex flex-col items-center h-full justify-end group cursor-pointer relative"
                                        @mouseenter="chartHoverIndex = <?php echo e($idx); ?>"
                                        @mouseleave="chartHoverIndex = null"
                                    >
                                        <!-- Tooltip Popup -->
                                        <div
                                            x-show="chartHoverIndex === <?php echo e($idx); ?>"
                                            x-cloak
                                            x-transition.opacity
                                            class="absolute -top-24 z-30 bg-zinc-900 text-white rounded-lg p-2.5 shadow-xl text-[11px] font-mono whitespace-nowrap pointer-events-none border border-zinc-700 min-w-[150px]"
                                        >
                                            <div class="font-sans font-bold text-[#D5B588] mb-1"><?php echo e($t['tanggal']); ?></div>
                                            <div class="flex justify-between gap-3 text-emerald-300">
                                                <span>Net:</span> <span>Rp <?php echo e(number_format($t['net_revenue'], 0, ',', '.')); ?></span>
                                            </div>
                                            <div class="flex justify-between gap-3 text-[#D5B588]">
                                                <span>Laba:</span> <span>Rp <?php echo e(number_format($t['laba_kotor'], 0, ',', '.')); ?></span>
                                            </div>
                                            <div class="flex justify-between gap-3 text-rose-300">
                                                <span>HPP:</span> <span>Rp <?php echo e(number_format($t['hpp'], 0, ',', '.')); ?></span>
                                            </div>
                                        </div>

                                        <!-- Bars Cluster -->
                                        <div class="w-full flex items-end justify-center gap-1 h-[85%]">
                                            <!-- Net Revenue Bar -->
                                            <div
                                                style="height: <?php echo e(max(4, $t['pct_net'])); ?>%;"
                                                class="w-2 sm:w-3 bg-emerald-500 rounded-t group-hover:brightness-110 transition-all"
                                            ></div>
                                            <!-- Gross Profit Bar -->
                                            <div
                                                style="height: <?php echo e(max(4, $t['pct_gross'])); ?>%;"
                                                class="w-2 sm:w-3 bg-[#D5B588] rounded-t group-hover:brightness-110 transition-all"
                                            ></div>
                                            <!-- HPP Bar -->
                                            <div
                                                style="height: <?php echo e(max(4, $t['pct_hpp'])); ?>%;"
                                                class="w-1.5 sm:w-2 bg-rose-400 rounded-t group-hover:brightness-110 transition-all"
                                            ></div>
                                        </div>

                                        <!-- X Axis Label -->
                                        <span class="text-[10px] text-zinc-500 font-mono mt-2 truncate w-full text-center">
                                            <?php echo e($t['tanggal']); ?>

                                        </span>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-zinc-100 flex items-center justify-between text-xs text-zinc-500">
                    <span>💡 <strong>Rekomendasi Owner:</strong> Laba kotor stabil di kisaran rata-rata <strong><?php echo e($marginKotorPersen); ?>%</strong>. Pastikan fluktuasi HPP tidak melampaui toleransi 40%.</span>
                    <a href="<?php echo e(route('admin.owner.menu-engineering')); ?>" class="text-[#78533B] font-bold hover:underline shrink-0">Buka Menu Matrix →</a>
                </div>
            </div>

            <!-- Chart 2: Komposisi Channel Penjualan & Pembayaran -->
            <div class="space-y-6">
                <!-- Channel Penjualan (Donut / Progress Style) -->
                <div class="bg-white rounded-xl border border-zinc-200/90 p-5 shadow-sm">
                    <h3 class="text-sm font-bold text-zinc-900 mb-1">Komposisi Channel Penjualan</h3>
                    <p class="text-xs text-zinc-500 mb-3">Distribusi transaksi POS Kasir vs Pesanan Online.</p>

                    <div class="space-y-3">
                        <?php
                            $totalChannelOmzet = max(1, array_sum(array_column($distribusiLayanan, 'omzet')));
                        ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $distribusiLayanan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $dl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $pct = round(($dl['omzet'] / $totalChannelOmzet) * 100, 1);
                            ?>
                            <div>
                                <div class="flex items-center justify-between text-xs mb-1">
                                    <span class="font-medium text-zinc-800"><?php echo e($dl['label']); ?></span>
                                    <span class="font-mono text-zinc-600 font-semibold"><?php echo e($pct); ?>% · <?php echo e($dl['jumlah']); ?> order</span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-zinc-100 overflow-hidden">
                                    <div style="width: <?php echo e($pct); ?>%; background-color: <?php echo e($dl['warna']); ?>;" class="h-full rounded-full transition-all"></div>
                                </div>
                                <div class="text-[11px] text-zinc-400 font-mono text-right mt-0.5">
                                    Rp <?php echo e(number_format($dl['omzet'], 0, ',', '.')); ?>

                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <!-- Metode Pembayaran Breakdown -->
                <div class="bg-white rounded-xl border border-zinc-200/90 p-5 shadow-sm">
                    <h3 class="text-sm font-bold text-zinc-900 mb-1">Komposisi Metode Pembayaran</h3>
                    <p class="text-xs text-zinc-500 mb-3">Cashless vs Tunai Kasir.</p>

                    <div class="space-y-2.5">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $metodeBayarStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mbKey => $mbData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex items-center justify-between text-xs">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full <?php echo e($mbKey === 'qris' ? 'bg-emerald-500' : ($mbKey === 'tunai' ? 'bg-amber-500' : 'bg-indigo-500')); ?>"></span>
                                    <span class="text-zinc-700 font-medium"><?php echo e($mbData['label']); ?></span>
                                </div>
                                <div class="text-right font-mono">
                                    <span class="font-bold text-zinc-900"><?php echo e($mbData['persen']); ?>%</span>
                                    <span class="text-zinc-400 text-[10px] ml-1">(Rp <?php echo e(number_format($mbData['nominal'] / 1000, 0)); ?>k)</span>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3.4: Analisis Jam Sibuk (Peak Hours 13:00 - 23:00) -->
        <div class="bg-white rounded-xl border border-zinc-200/90 p-5 sm:p-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-base font-bold text-zinc-900">Analisis Kepadatan Jam Sibuk (Peak Hours Heatmap)</h2>
                    <p class="text-xs text-zinc-500">Distribusi beban order sepanjang jam operasional (13:00 – 23:00 WIB) untuk optimasi alokasi barista &amp; kasir.</p>
                </div>
                <div class="text-xs text-zinc-400 font-mono">
                    Format: Slot Waktu · Total Transaksi · Omzet Terkumpul
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $slotJam; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jamData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="p-3.5 rounded-xl border border-zinc-100 bg-zinc-50/70 hover:bg-white hover:border-[#D5B588]/40 transition text-xs space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-zinc-800 font-mono"><?php echo e($jamData['jam']); ?></span>
                            <span class="px-2 py-0.5 rounded text-[11px] font-bold <?php echo e($jamData['pesanan'] >= 5 ? 'bg-rose-100 text-rose-800' : ($jamData['pesanan'] >= 2 ? 'bg-amber-100 text-amber-800' : 'bg-zinc-200/70 text-zinc-600')); ?>">
                                <?php echo e($jamData['pesanan'] >= 5 ? '🔥 Peak Hour' : ($jamData['pesanan'] >= 2 ? '⚡ Sibuk' : 'Normal')); ?>

                            </span>
                        </div>

                        <!-- Heat Bar Indicator -->
                        <div class="w-full h-2 rounded-full bg-zinc-200 overflow-hidden">
                            <div style="width: <?php echo e($jamData['persen_pesanan']); ?>%;" class="h-full rounded-full bg-gradient-to-r from-[#D5B588] to-[#78533B]"></div>
                        </div>

                        <div class="flex items-center justify-between text-zinc-600 font-mono text-[11px]">
                            <span><?php echo e($jamData['pesanan']); ?> Order</span>
                            <span class="font-bold text-zinc-900">Rp <?php echo e(number_format($jamData['omzet'], 0, ',', '.')); ?></span>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- Section 4: Analisis Profitabilitas Menu (Menu Engineering Tabs) -->
        <div class="bg-white rounded-xl border border-zinc-200/90 shadow-sm overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-zinc-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-zinc-900">Analisis Profitabilitas Menu (Menu Engineering)</h2>
                    <p class="text-xs text-zinc-500">Evaluasi volume penjualan berbanding margin laba porsi berbasis Bill of Materials (BOM).</p>
                </div>

                <!-- Tab Navigation Buttons -->
                <div class="flex items-center p-1 rounded-lg bg-zinc-100 text-xs font-semibold">
                    <button
                        type="button"
                        @click="tabMenu = 'terlaris'"
                        :class="tabMenu === 'terlaris' ? 'bg-white text-zinc-900 shadow-sm' : 'text-zinc-600 hover:text-zinc-900'"
                        class="px-3 py-1.5 rounded-md transition"
                    >
                        ⭐ Top 10 Terlaris
                    </button>
                    <button
                        type="button"
                        @click="tabMenu = 'margin'"
                        :class="tabMenu === 'margin' ? 'bg-white text-zinc-900 shadow-sm' : 'text-zinc-600 hover:text-zinc-900'"
                        class="px-3 py-1.5 rounded-md transition"
                    >
                        💰 Margin Tinggi vs Rendah
                    </button>
                    <button
                        type="button"
                        @click="tabMenu = 'slow'"
                        :class="tabMenu === 'slow' ? 'bg-white text-zinc-900 shadow-sm' : 'text-zinc-600 hover:text-zinc-900'"
                        class="px-3 py-1.5 rounded-md transition"
                    >
                        🐢 Slow-Moving Items
                    </button>
                </div>
            </div>

            <!-- Tab 1: Top 10 Best Sellers -->
            <div x-show="tabMenu === 'terlaris'" class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-zinc-50 text-[11px] font-semibold text-zinc-500 uppercase tracking-wider border-b border-zinc-200">
                        <tr>
                            <th class="py-3 px-4">Menu &amp; Kategori</th>
                            <th class="py-3 px-3 text-right">Harga Jual</th>
                            <th class="py-3 px-3 text-right">HPP / Porsi</th>
                            <th class="py-3 px-3 text-right">Margin %</th>
                            <th class="py-3 px-3 text-center">Terjual</th>
                            <th class="py-3 px-3 text-right">Total Omzet</th>
                            <th class="py-3 px-4 text-right">Kontribusi Laba</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 text-zinc-700">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $top10Menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-zinc-50/70 transition">
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        <img src="<?php echo e($m['gambar']); ?>" alt="<?php echo e($m['nama']); ?>" class="w-8 h-8 rounded-lg object-cover shrink-0 bg-zinc-100">
                                        <div>
                                            <div class="font-bold text-zinc-900"><?php echo e($m['nama']); ?></div>
                                            <div class="text-[11px] text-zinc-400"><?php echo e($m['kategori']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-3 text-right font-mono">Rp <?php echo e(number_format($m['harga'], 0, ',', '.')); ?></td>
                                <td class="py-3 px-3 text-right font-mono text-zinc-500">Rp <?php echo e(number_format($m['hpp'], 0, ',', '.')); ?></td>
                                <td class="py-3 px-3 text-right font-mono font-bold text-emerald-700"><?php echo e($m['margin_persen']); ?>%</td>
                                <td class="py-3 px-3 text-center font-mono font-bold text-zinc-900"><?php echo e($m['terjual']); ?> porsi</td>
                                <td class="py-3 px-3 text-right font-mono">Rp <?php echo e(number_format($m['omzet_total'], 0, ',', '.')); ?></td>
                                <td class="py-3 px-4 text-right font-mono font-bold text-[#78533B]">+Rp <?php echo e(number_format($m['profit_total'], 0, ',', '.')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Tab 2: Margin Tertinggi vs Terendah -->
            <div x-show="tabMenu === 'margin'" x-cloak class="p-5 sm:p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Margin Tertinggi -->
                <div class="border border-emerald-200 rounded-xl p-4 bg-emerald-50/30">
                    <div class="flex items-center justify-between mb-3">
                        <span class="font-bold text-emerald-900 text-sm">🟢 Top 5 Margin Tertinggi</span>
                        <span class="text-xs text-emerald-700 font-semibold">Prioritas Promosi &amp; Upselling</span>
                    </div>
                    <div class="space-y-2.5 text-xs">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $topMarginTertinggi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="p-2.5 rounded-lg bg-white border border-emerald-100 flex items-center justify-between shadow-2xs">
                                <div>
                                    <div class="font-bold text-zinc-900"><?php echo e($tm['nama']); ?></div>
                                    <div class="text-[11px] text-zinc-500">Harga: Rp <?php echo e(number_format($tm['harga'], 0, ',', '.')); ?> · HPP: Rp <?php echo e(number_format($tm['hpp'], 0, ',', '.')); ?></div>
                                </div>
                                <div class="text-right font-mono">
                                    <div class="font-bold text-emerald-700 text-sm"><?php echo e($tm['margin_persen']); ?>%</div>
                                    <div class="text-[10px] text-zinc-400">+Rp <?php echo e(number_format($tm['margin_rp'], 0, ',', '.')); ?>/porsi</div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <!-- Margin Terendah -->
                <div class="border border-amber-200 rounded-xl p-4 bg-amber-50/30">
                    <div class="flex items-center justify-between mb-3">
                        <span class="font-bold text-amber-900 text-sm">🟡 Top 5 Margin Terendah</span>
                        <span class="text-xs text-amber-700 font-semibold">Perlu Evaluasi Resep / Harga</span>
                    </div>
                    <div class="space-y-2.5 text-xs">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $topMarginTerendah; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="p-2.5 rounded-lg bg-white border border-amber-100 flex items-center justify-between shadow-2xs">
                                <div>
                                    <div class="font-bold text-zinc-900"><?php echo e($tm['nama']); ?></div>
                                    <div class="text-[11px] text-zinc-500">Harga: Rp <?php echo e(number_format($tm['harga'], 0, ',', '.')); ?> · HPP: Rp <?php echo e(number_format($tm['hpp'], 0, ',', '.')); ?></div>
                                </div>
                                <div class="text-right font-mono">
                                    <div class="font-bold text-amber-700 text-sm"><?php echo e($tm['margin_persen']); ?>%</div>
                                    <div class="text-[10px] text-zinc-400">+Rp <?php echo e(number_format($tm['margin_rp'], 0, ',', '.')); ?>/porsi</div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Tab 3: Slow-Moving Items -->
            <div x-show="tabMenu === 'slow'" x-cloak class="p-5 sm:p-6">
                <div class="mb-3 flex items-center justify-between">
                    <div>
                        <h4 class="text-sm font-bold text-zinc-900">Daftar Menu Penjualan Terendah (Slow-Moving)</h4>
                        <p class="text-xs text-zinc-500">Menu dengan perputaran stok rendah. Pertimbangkan paket promo bundling atau diskon happy hours.</p>
                    </div>
                    <span class="px-2.5 py-1 rounded bg-rose-50 text-rose-700 text-xs font-bold border border-rose-200">
                        Perlu Tindakan
                    </span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $slowMovingMenu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="p-3 rounded-xl border border-zinc-200 bg-zinc-50/60 hover:bg-white transition space-y-1.5">
                            <div class="flex items-center gap-2">
                                <img src="<?php echo e($sm['gambar']); ?>" alt="<?php echo e($sm['nama']); ?>" class="w-8 h-8 rounded-lg object-cover bg-zinc-200 shrink-0">
                                <div class="min-w-0 flex-1">
                                    <div class="font-bold text-zinc-900 truncate"><?php echo e($sm['nama']); ?></div>
                                    <div class="text-[10px] text-zinc-400"><?php echo e($sm['kategori']); ?></div>
                                </div>
                            </div>
                            <div class="pt-2 border-t border-zinc-200/60 flex items-center justify-between font-mono">
                                <span class="text-zinc-500">Terjual:</span>
                                <span class="font-bold text-rose-600"><?php echo e($sm['terjual']); ?> Unit</span>
                            </div>
                            <div class="flex items-center justify-between font-mono text-[11px]">
                                <span class="text-zinc-500">Harga:</span>
                                <span class="text-zinc-800">Rp <?php echo e(number_format($sm['harga'], 0, ',', '.')); ?></span>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Section 5: Pusat Audit, Pengawasan Aset & Fraud Prevention -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- 5.1: Valuasi Aset Inventaris Gudang -->
            <div class="bg-white rounded-xl border border-zinc-200/90 p-5 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-zinc-900">Valuasi Persediaan Gudang</h3>
                        <p class="text-xs text-zinc-500">Total nilai modal persediaan bahan baku.</p>
                    </div>
                    <a href="<?php echo e(route('admin.owner.valuasi-aset')); ?>" class="text-xs text-[#78533B] font-bold hover:underline">Detail →</a>
                </div>

                <div class="p-4 rounded-xl bg-[#161311] text-white">
                    <span class="text-[10px] uppercase font-semibold text-zinc-400 block tracking-wider">Total Nilai Bahan Baku</span>
                    <div class="text-2xl font-bold text-[#D5B588] font-mono mt-0.5">
                        Rp <?php echo e(number_format($totalValuasiGudang, 0, ',', '.')); ?>

                    </div>
                    <div class="text-[11px] text-zinc-400 mt-2 flex items-center justify-between">
                        <span>Peringatan Bahan Kritis:</span>
                        <span class="font-bold <?php echo e($bahanKritisCount > 0 ? 'text-rose-400' : 'text-emerald-400'); ?>">
                            <?php echo e($bahanKritisCount); ?> Bahan Perlu Reorder
                        </span>
                    </div>
                </div>

                <!-- Top 5 Nilai Tertinggi -->
                <div class="space-y-2 text-xs">
                    <span class="text-[11px] font-semibold text-zinc-500 uppercase tracking-wider block">Top 5 Bahan Bernilai Tinggi:</span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $top5BahanValuasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center justify-between p-2 rounded-lg bg-zinc-50 border border-zinc-100">
                            <div>
                                <div class="font-bold text-zinc-800"><?php echo e($tb->nama); ?></div>
                                <div class="text-[10px] text-zinc-400 font-mono"><?php echo e(number_format($tb->stok_saat_ini)); ?> <?php echo e($tb->satuan); ?></div>
                            </div>
                            <div class="font-mono font-bold text-zinc-900">
                                Rp <?php echo e(number_format($tb->nilai_total, 0, ',', '.')); ?>

                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <!-- 5.2: Log Audit Shift & Selisih Kas (Shift Reconciliation) -->
            <div class="bg-white rounded-xl border border-zinc-200/90 p-5 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-zinc-900">Rekonsiliasi Shift Kasir</h3>
                        <p class="text-xs text-zinc-500">Pemeriksaan selisih fisik setoran kasir.</p>
                    </div>
                    <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-amber-50 text-[#78533B] border border-amber-200">
                        Anti-Fraud
                    </span>
                </div>

                <div class="space-y-2.5 text-xs max-h-[380px] overflow-y-auto pr-1">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $riwayatShiftKasir; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shift): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="p-3 rounded-xl border <?php echo e($shift->apakahSelisihMinus() ? 'border-rose-300 bg-rose-50/50' : 'border-zinc-200 bg-zinc-50/70'); ?> space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-zinc-900"><?php echo e($shift->kasir?->nama ?? 'Kasir Shift'); ?></span>
                                <span class="font-mono text-[11px] text-zinc-500"><?php echo e($shift->waktu_buka?->format('d/m H:i')); ?></span>
                            </div>
                            <div class="text-[11px] text-zinc-600"><?php echo e($shift->nama_shift); ?></div>

                            <div class="pt-2 border-t border-zinc-200/60 grid grid-cols-2 gap-2 font-mono text-[11px]">
                                <div>
                                    <span class="text-zinc-400 block text-[10px]">Sistem Tunai:</span>
                                    <span class="font-semibold text-zinc-800">Rp <?php echo e(number_format($shift->total_tunai_sistem, 0, ',', '.')); ?></span>
                                </div>
                                <div>
                                    <span class="text-zinc-400 block text-[10px]">Fisik Disetor:</span>
                                    <span class="font-semibold text-zinc-800">Rp <?php echo e(number_format($shift->uang_fisik_disetor, 0, ',', '.')); ?></span>
                                </div>
                            </div>

                            <div class="pt-1 flex items-center justify-between font-mono">
                                <span class="text-[11px] font-semibold text-zinc-600">Selisih Kas:</span>
                                <span class="px-2 py-0.5 rounded text-[11px] font-bold <?php echo e($shift->apakahSelisihMinus() ? 'bg-rose-600 text-white animate-pulse' : 'bg-emerald-100 text-emerald-800'); ?>">
                                    <?php echo e($shift->selisih < 0 ? '-Rp ' . number_format(abs($shift->selisih), 0, ',', '.') : 'Rp 0 (Klop)'); ?>

                                </span>
                            </div>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($shift->catatan): ?>
                                <p class="text-[10px] text-zinc-500 italic mt-1 bg-white/70 p-1.5 rounded border border-zinc-200/60">
                                    Catatan: <?php echo e($shift->catatan); ?>

                                </p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-center py-8 text-zinc-400 text-xs">Belum ada riwayat penutupan shift kasir.</div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <!-- 5.3: Log Void Transaksi & Kerugian Waste -->
            <div class="bg-white rounded-xl border border-zinc-200/90 p-5 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-zinc-900">Log Void / Refund &amp; Waste</h3>
                        <p class="text-xs text-zinc-500">Pencegahan manipulasi pesanan dibatalkan.</p>
                    </div>
                    <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                        Audit Kehilangan
                    </span>
                </div>

                <div class="space-y-3 text-xs max-h-[380px] overflow-y-auto pr-1">
                    <!-- Void Section -->
                    <div>
                        <span class="text-[10px] uppercase font-bold text-zinc-400 tracking-wider block mb-1.5">Transaksi Dibatalkan (Void):</span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $daftarVoid; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="p-2.5 rounded-lg border border-zinc-200 bg-zinc-50 mb-2 space-y-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-mono font-bold text-zinc-900"><?php echo e($v->kode); ?></span>
                                    <span class="font-mono font-bold text-rose-600">Rp <?php echo e(number_format($v->total_akhir, 0, ',', '.')); ?></span>
                                </div>
                                <div class="text-[11px] text-zinc-500 flex items-center justify-between">
                                    <span>Kasir: <?php echo e($v->kasir?->nama ?? 'Sistem'); ?></span>
                                    <span><?php echo e($v->dibatalkan_pada?->format('d/m H:i')); ?></span>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($v->catatan): ?>
                                    <div class="text-[10px] text-zinc-600 bg-white p-1 rounded border border-zinc-200/60">
                                        Alasan: <?php echo e($v->catatan); ?>

                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="text-xs text-zinc-400 italic py-1">Tidak ada transaksi dibatalkan.</div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- Waste Section -->
                    <div class="pt-2 border-t border-zinc-100">
                        <span class="text-[10px] uppercase font-bold text-zinc-400 tracking-wider block mb-1.5">Bahan Baku Rusak / Waste:</span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $daftarWaste; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="p-2.5 rounded-lg border border-zinc-200 bg-zinc-50 mb-2 space-y-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-zinc-800"><?php echo e($w->bahanBaku?->nama ?? 'Bahan'); ?></span>
                                    <span class="font-mono font-bold text-rose-600"><?php echo e(number_format(abs($w->jumlah))); ?> <?php echo e($w->bahanBaku?->satuan); ?></span>
                                </div>
                                <div class="text-[10px] text-zinc-500 flex items-center justify-between">
                                    <span>Dicatat: <?php echo e($w->user?->nama ?? 'Staf'); ?></span>
                                    <span><?php echo e($w->waktu?->format('d/m H:i')); ?></span>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($w->keterangan): ?>
                                    <div class="text-[10px] text-zinc-600 bg-white p-1 rounded border border-zinc-200/60">
                                        <?php echo e($w->keterangan); ?>

                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="text-xs text-zinc-400 italic py-1">Tidak ada insiden waste tercatat.</div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 6: Manajemen Strategis & Actionable Controls -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- 6.1: Pusat Persetujuan (Pending Approvals Widget) -->
            <div class="bg-white rounded-xl border border-zinc-200/90 p-5 sm:p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-zinc-900">Pusat Persetujuan Strategis (Approval Center)</h3>
                        <p class="text-xs text-zinc-500">Otorisasi purchase order supplier dan penyesuaian harga menu.</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold <?php echo e($pendingApprovals->count() > 0 ? 'bg-[#D5B588]/20 text-[#78533B] border border-[#D5B588]/40 animate-pulse' : 'bg-zinc-100 text-zinc-600'); ?>">
                        <?php echo e($pendingApprovals->count()); ?> Menunggu
                    </span>
                </div>

                <div class="space-y-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $pendingApprovals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="p-4 rounded-xl border border-amber-200 bg-amber-50/30 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded font-mono font-bold text-[10px] bg-amber-200/70 text-amber-900"><?php echo e($pa->nomor_pengajuan); ?></span>
                                    <span class="font-bold text-zinc-900"><?php echo e($pa->judul); ?></span>
                                </div>
                                <p class="text-zinc-600 text-[11px]"><?php echo e($pa->alasan); ?></p>
                                <div class="text-[11px] text-zinc-500 flex items-center gap-2">
                                    <span>Diajukan oleh: <strong><?php echo e($pa->pemohon?->nama ?? 'Admin'); ?></strong></span>
                                    <span>·</span>
                                    <span class="font-mono font-bold text-[#78533B]">Rp <?php echo e(number_format($pa->nominal, 0, ',', '.')); ?></span>
                                </div>
                            </div>

                            <!-- Tombol Eksekusi Approval -->
                            <div class="flex items-center gap-2 shrink-0 self-end sm:self-auto">
                                <form method="POST" action="<?php echo e(route('admin.owner.approval.putuskan', $pa)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="keputusan" value="disetujui">
                                    <button
                                        type="submit"
                                        onclick="return confirm('Apakah Anda yakin ingin MENYETUJUI pengajuan ini?')"
                                        class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs shadow-xs transition"
                                    >
                                        ✓ Setujui
                                    </button>
                                </form>

                                <form method="POST" action="<?php echo e(route('admin.owner.approval.putuskan', $pa)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="keputusan" value="ditolak">
                                    <button
                                        type="submit"
                                        onclick="return confirm('Apakah Anda yakin ingin MENOLAK pengajuan ini?')"
                                        class="px-3 py-1.5 rounded-lg border border-rose-300 text-rose-700 hover:bg-rose-50 font-semibold text-xs transition"
                                    >
                                        ✗ Tolak
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-center py-8 text-zinc-400 text-xs">
                            ✓ Semua pengajuan telah diproses. Tidak ada permohonan tertunda.
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <!-- 6.2: Manajemen Akses Staf Operasional (User & Role Control) -->
            <div class="bg-white rounded-xl border border-zinc-200/90 p-5 sm:p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-zinc-900">Manajemen Staf &amp; Hak Akses (RBAC)</h3>
                        <p class="text-xs text-zinc-500">Kontrol penuh akun Admin ERP dan Barista Kasir.</p>
                    </div>
                    <button
                        type="button"
                        @click="modalTambahStaf = true"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#78533B] hover:bg-[#5f412e] text-white font-semibold text-xs transition shadow-sm"
                    >
                        <span>+</span>
                        <span>Tambah Staf</span>
                    </button>
                </div>

                <div class="overflow-x-auto max-h-[300px]">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-zinc-50 text-[10px] font-semibold text-zinc-500 uppercase tracking-wider border-b border-zinc-200">
                            <tr>
                                <th class="py-2.5 px-3">Nama &amp; Kontak</th>
                                <th class="py-2.5 px-2">Peran</th>
                                <th class="py-2.5 px-2 text-center">Status</th>
                                <th class="py-2.5 px-3 text-right">Aksi Owner</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 text-zinc-700">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $daftarStaf; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-zinc-50/60">
                                    <td class="py-2.5 px-3">
                                        <div class="font-bold text-zinc-900 flex items-center gap-1.5">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($staf->adalahOwner()): ?> <span>👑</span> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <span><?php echo e($staf->nama); ?></span>
                                        </div>
                                        <div class="text-[11px] text-zinc-400 font-mono"><?php echo e($staf->email); ?></div>
                                    </td>
                                    <td class="py-2.5 px-2">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($staf->adalahOwner()): ?>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#D5B588]/20 text-[#78533B] border border-[#D5B588]/40">
                                                Owner Utama
                                            </span>
                                        <?php else: ?>
                                            <form method="POST" action="<?php echo e(route('admin.owner.staf.peran', $staf)); ?>" class="inline">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PUT'); ?>
                                                <select
                                                    name="peran"
                                                    onchange="this.form.submit()"
                                                    class="text-[11px] rounded border-zinc-200 py-1 pl-2 pr-6 font-semibold cursor-pointer <?php echo e($staf->adalahAdmin() ? 'bg-indigo-50 text-indigo-700' : 'bg-emerald-50 text-emerald-700'); ?>"
                                                >
                                                    <option value="kasir" <?php echo e($staf->peran->value === 'kasir' ? 'selected' : ''); ?>>Kasir &amp; Barista</option>
                                                    <option value="admin" <?php echo e($staf->peran->value === 'admin' ? 'selected' : ''); ?>>Admin ERP</option>
                                                </select>
                                            </form>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </td>
                                    <td class="py-2.5 px-2 text-center">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($staf->adalahOwner()): ?>
                                            <span class="text-emerald-600 font-bold text-[11px]">Aktif</span>
                                        <?php else: ?>
                                            <form method="POST" action="<?php echo e(route('admin.owner.staf.status', $staf)); ?>">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PUT'); ?>
                                                <button
                                                    type="submit"
                                                    class="px-2 py-0.5 rounded text-[10px] font-bold transition <?php echo e($staf->aktif ? 'bg-emerald-100 text-emerald-800 hover:bg-rose-100 hover:text-rose-800' : 'bg-rose-100 text-rose-800 hover:bg-emerald-100 hover:text-emerald-800'); ?>"
                                                    title="Klik untuk beralih status"
                                                >
                                                    <?php echo e($staf->aktif ? 'Aktif' : 'Nonaktif'); ?>

                                                </button>
                                            </form>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </td>
                                    <td class="py-2.5 px-3 text-right">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$staf->adalahOwner()): ?>
                                            <button
                                                type="button"
                                                @click="bukaResetPass({ id: '<?php echo e($staf->id); ?>', nama: '<?php echo e($staf->nama); ?>' })"
                                                class="text-[#78533B] hover:underline font-semibold text-[11px]"
                                            >
                                                Reset Password
                                            </button>
                                        <?php else: ?>
                                            <span class="text-zinc-400 font-mono text-[11px]">-</span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Section 6.3: Generator Laporan Keuangan Laba Rugi Sederhana (P&L Statement) -->
        <div class="bg-white rounded-xl border border-zinc-200/90 p-5 sm:p-6 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-bold text-zinc-900">Ringkasan Laporan Laba Rugi Sederhana (P&amp;L Statement)</h3>
                    <p class="text-xs text-zinc-500">Perhitungan laba bersih operasional sesuai standar akuntansi F&amp;B.</p>
                </div>
                <div class="flex items-center gap-2">
                    <a
                        href="<?php echo e(route('admin.owner.export', ['format' => 'print', 'rentang' => $rentang, 'outlet_id' => $outletId, 'tgl_mulai' => $customMulai, 'tgl_selesai' => $customSelesai])); ?>"
                        target="_blank"
                        class="px-3 py-1.5 rounded-lg border border-zinc-200 text-zinc-700 hover:bg-zinc-50 font-semibold text-xs shadow-xs transition"
                    >
                        🖨️ Cetak Rekap P&amp;L
                    </a>
                </div>
            </div>

            <div class="border border-zinc-200 rounded-xl overflow-hidden text-xs">
                <table class="w-full text-left">
                    <thead class="bg-zinc-50 text-[11px] font-semibold text-zinc-600 uppercase tracking-wider border-b border-zinc-200">
                        <tr>
                            <th class="py-3 px-4">Komponen Laba Rugi</th>
                            <th class="py-3 px-4 text-right">Nominal (Rp)</th>
                            <th class="py-3 px-4 text-right">Persentase</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 text-zinc-700">
                        <!-- Gross Sales -->
                        <tr class="bg-zinc-50/30">
                            <td class="py-2.5 px-4 font-bold text-zinc-900">Pendapatan Kotor Transaksi (Gross Sales)</td>
                            <td class="py-2.5 px-4 text-right font-mono font-bold text-zinc-900">Rp <?php echo e(number_format($pnl['gross_sales'], 0, ',', '.')); ?></td>
                            <td class="py-2.5 px-4 text-right font-mono">100.0%</td>
                        </tr>
                        <!-- Diskon -->
                        <tr>
                            <td class="py-2.5 px-4 text-zinc-500 pl-8">(-) Potongan Voucher Diskon &amp; Promo Member</td>
                            <td class="py-2.5 px-4 text-right font-mono text-rose-600">-Rp <?php echo e(number_format($pnl['diskon'], 0, ',', '.')); ?></td>
                            <td class="py-2.5 px-4 text-right font-mono text-zinc-400">
                                <?php echo e($pnl['gross_sales'] > 0 ? round(($pnl['diskon'] / $pnl['gross_sales']) * 100, 1) : 0); ?>%
                            </td>
                        </tr>
                        <!-- Net Revenue -->
                        <tr class="bg-emerald-50/30 font-semibold">
                            <td class="py-2.5 px-4 text-emerald-900">(=) Pendapatan Bersih (Net Revenue)</td>
                            <td class="py-2.5 px-4 text-right font-mono text-emerald-700 font-bold">Rp <?php echo e(number_format($pnl['net_revenue'], 0, ',', '.')); ?></td>
                            <td class="py-2.5 px-4 text-right font-mono text-emerald-700">
                                <?php echo e($pnl['gross_sales'] > 0 ? round(($pnl['net_revenue'] / $pnl['gross_sales']) * 100, 1) : 0); ?>%
                            </td>
                        </tr>
                        <!-- COGS HPP -->
                        <tr>
                            <td class="py-2.5 px-4 text-zinc-500 pl-8">(-) Harga Pokok Penjualan (HPP Resep Bahan Baku)</td>
                            <td class="py-2.5 px-4 text-right font-mono text-rose-600">-Rp <?php echo e(number_format($pnl['cogs_hpp'], 0, ',', '.')); ?></td>
                            <td class="py-2.5 px-4 text-right font-mono text-zinc-400">
                                <?php echo e($pnl['net_revenue'] > 0 ? round(($pnl['cogs_hpp'] / $pnl['net_revenue']) * 100, 1) : 0); ?>%
                            </td>
                        </tr>
                        <!-- Gross Profit -->
                        <tr class="bg-amber-50/30 font-semibold">
                            <td class="py-2.5 px-4 text-[#78533B]">(=) Laba Kotor Operasional (Gross Profit)</td>
                            <td class="py-2.5 px-4 text-right font-mono text-[#78533B] font-bold">Rp <?php echo e(number_format($pnl['gross_profit'], 0, ',', '.')); ?></td>
                            <td class="py-2.5 px-4 text-right font-mono text-[#78533B] font-bold"><?php echo e($pnl['gross_margin_pct']); ?>%</td>
                        </tr>
                        <!-- Waste & Selisih -->
                        <tr>
                            <td class="py-2.5 px-4 text-zinc-500 pl-8">(-) Kerugian Bahan Baku (Waste, Rusak &amp; Selisih Stok)</td>
                            <td class="py-2.5 px-4 text-right font-mono text-rose-600">-Rp <?php echo e(number_format($pnl['kerugian_waste'], 0, ',', '.')); ?></td>
                            <td class="py-2.5 px-4 text-right font-mono text-zinc-400">
                                <?php echo e($pnl['net_revenue'] > 0 ? round(($pnl['kerugian_waste'] / $pnl['net_revenue']) * 100, 1) : 0); ?>%
                            </td>
                        </tr>
                        <!-- Overhead Estimasi -->
                        <tr>
                            <td class="py-2.5 px-4 text-zinc-500 pl-8">(-) Estimasi Beban Utilitas &amp; Operasional Toko (12%)</td>
                            <td class="py-2.5 px-4 text-right font-mono text-zinc-600">-Rp <?php echo e(number_format($pnl['biaya_operasional'], 0, ',', '.')); ?></td>
                            <td class="py-2.5 px-4 text-right font-mono text-zinc-400">12.0%</td>
                        </tr>
                        <!-- Net Profit -->
                        <tr class="bg-zinc-900 text-white font-bold">
                            <td class="py-3 px-4 font-serif text-sm">(=) Estimasi Laba Bersih Operasional (Net Operating Profit)</td>
                            <td class="py-3 px-4 text-right font-mono text-sm text-[#D5B588]">Rp <?php echo e(number_format($pnl['operating_net_profit'], 0, ',', '.')); ?></td>
                            <td class="py-3 px-4 text-right font-mono text-[#D5B588]">
                                <?php echo e($pnl['net_revenue'] > 0 ? round(($pnl['operating_net_profit'] / $pnl['net_revenue']) * 100, 1) : 0); ?>%
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MODAL 1: Custom Date Range Picker -->
        <div
            x-show="modalCustomTgl"
            x-cloak
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/50 backdrop-blur-[2px] p-4"
        >
            <div @click.away="modalCustomTgl = false" class="bg-white rounded-2xl border border-zinc-200 w-full max-w-md p-6 shadow-2xl space-y-4 text-xs">
                <div class="flex items-center justify-between pb-3 border-b border-zinc-100">
                    <h4 class="font-bold text-zinc-900 text-sm">Pilih Rentang Tanggal Kustom</h4>
                    <button type="button" @click="modalCustomTgl = false" class="text-zinc-400 hover:text-zinc-700">✕</button>
                </div>

                <form method="GET" action="<?php echo e(route('admin.owner.dashboard')); ?>" class="space-y-4">
                    <input type="hidden" name="rentang" value="custom">
                    <input type="hidden" name="outlet_id" value="<?php echo e($outletId); ?>">

                    <div>
                        <label class="block font-semibold text-zinc-700 mb-1">Tanggal Mulai:</label>
                        <input type="date" name="tgl_mulai" value="<?php echo e($customMulai ?? now()->startOfMonth()->format('Y-m-d')); ?>" required class="w-full rounded-lg border-zinc-300 text-xs">
                    </div>

                    <div>
                        <label class="block font-semibold text-zinc-700 mb-1">Tanggal Selesai:</label>
                        <input type="date" name="tgl_selesai" value="<?php echo e($customSelesai ?? now()->format('Y-m-d')); ?>" required class="w-full rounded-lg border-zinc-300 text-xs">
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="modalCustomTgl = false" class="px-3 py-1.5 rounded-lg border border-zinc-200 text-zinc-600 font-semibold">Batal</button>
                        <button type="submit" class="px-4 py-1.5 rounded-lg bg-[#78533B] text-white font-semibold shadow-xs">Terapkan Filter</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL 2: Tambah Akun Staf Baru -->
        <div
            x-show="modalTambahStaf"
            x-cloak
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/50 backdrop-blur-[2px] p-4"
        >
            <div @click.away="modalTambahStaf = false" class="bg-white rounded-2xl border border-zinc-200 w-full max-w-md p-6 shadow-2xl space-y-4 text-xs">
                <div class="flex items-center justify-between pb-3 border-b border-zinc-100">
                    <h4 class="font-bold text-zinc-900 text-sm">Tambah Akun Staf Operasional</h4>
                    <button type="button" @click="modalTambahStaf = false" class="text-zinc-400 hover:text-zinc-700">✕</button>
                </div>

                <form method="POST" action="<?php echo e(route('admin.owner.staf.tambah')); ?>" class="space-y-3">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label class="block font-semibold text-zinc-700 mb-1">Nama Lengkap:</label>
                        <input type="text" name="nama" required placeholder="Contoh: Dimas Pratama" class="w-full rounded-lg border-zinc-300 text-xs">
                    </div>

                    <div>
                        <label class="block font-semibold text-zinc-700 mb-1">Alamat Email:</label>
                        <input type="email" name="email" required placeholder="staf@sembadacaffe.id" class="w-full rounded-lg border-zinc-300 text-xs">
                    </div>

                    <div>
                        <label class="block font-semibold text-zinc-700 mb-1">Nomor Telepon / WhatsApp:</label>
                        <input type="text" name="telepon" placeholder="08xxxxxxxxxx" class="w-full rounded-lg border-zinc-300 text-xs">
                    </div>

                    <div>
                        <label class="block font-semibold text-zinc-700 mb-1">Peran / Wewenang Akses:</label>
                        <select name="peran" required class="w-full rounded-lg border-zinc-300 text-xs">
                            <option value="kasir">Kasir &amp; Barista (POS &amp; Antrean Pesanan)</option>
                            <option value="admin">Administrator ERP (Inventaris, Menu &amp; Stok)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-zinc-700 mb-1">Kata Sandi (Password):</label>
                        <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter" class="w-full rounded-lg border-zinc-300 text-xs">
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-zinc-100">
                        <button type="button" @click="modalTambahStaf = false" class="px-3 py-1.5 rounded-lg border border-zinc-200 text-zinc-600 font-semibold">Batal</button>
                        <button type="submit" class="px-4 py-1.5 rounded-lg bg-[#78533B] text-white font-semibold shadow-xs">Simpan Akun Staf</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL 3: Reset Password Staf -->
        <div
            x-show="modalResetPass"
            x-cloak
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/50 backdrop-blur-[2px] p-4"
        >
            <div @click.away="modalResetPass = false" class="bg-white rounded-2xl border border-zinc-200 w-full max-w-sm p-6 shadow-2xl space-y-4 text-xs">
                <div class="flex items-center justify-between pb-3 border-b border-zinc-100">
                    <h4 class="font-bold text-zinc-900 text-sm">Reset Password Staf</h4>
                    <button type="button" @click="modalResetPass = false" class="text-zinc-400 hover:text-zinc-700">✕</button>
                </div>

                <p class="text-zinc-600">
                    Menyetel ulang kata sandi untuk <strong x-text="stafResetPilihan?.nama"></strong>.
                </p>

                <form :action="'<?php echo e(url('admin/eksekutif-owner/staf')); ?>/' + stafResetPilihan?.id + '/reset-password'" method="POST" class="space-y-3">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label class="block font-semibold text-zinc-700 mb-1">Password Baru:</label>
                        <input type="password" name="password_baru" required minlength="6" placeholder="Password baru staf" class="w-full rounded-lg border-zinc-300 text-xs">
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-zinc-100">
                        <button type="button" @click="modalResetPass = false" class="px-3 py-1.5 rounded-lg border border-zinc-200 text-zinc-600 font-semibold">Batal</button>
                        <button type="submit" class="px-4 py-1.5 rounded-lg bg-[#78533B] text-white font-semibold shadow-xs">Perbarui Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Event Listener untuk Custom Date Modal -->
    <script>
        window.addEventListener('buka-custom-modal', () => {
            const root = document.querySelector('[x-data]');
            if (root && root.__x) {
                root.__x.$data.modalCustomTgl = true;
            }
        });
    </script>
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
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/admin/owner/dashboard.blade.php ENDPATH**/ ?>