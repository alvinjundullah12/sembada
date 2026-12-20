<?php if (isset($component)) { $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.admin','data' => ['title' => 'Laporan Keuangan P&L · Sembada ERP']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Laporan Keuangan P&L · Sembada ERP']); ?>
    <?php
        $maksTren = max(1, collect($tren7Hari)->max(fn ($t) => max($t['masuk'], $t['keluar'])));
    ?>

    <div x-data="{ modalCatatKas: false }" @keydown.escape.window="modalCatatKas = false" class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-zinc-900">Laporan Keuangan &amp; Laba-Rugi (P&amp;L)</h1>
                <p class="text-sm text-zinc-500 mt-1">Ringkasan arus kas masuk POS, pengeluaran operasional, HPP resep, dan piutang mitra B2B.</p>
            </div>
            <button type="button" @click="modalCatatKas = true" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white text-[13px] font-semibold transition shadow-sm self-start sm:self-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Catat Kas Masuk / Keluar</span>
            </button>
        </div>

        <!-- 4 P&L KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php if (isset($component)) { $__componentOriginala4ae059936bc185e758290466e2179c1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala4ae059936bc185e758290466e2179c1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi-card','data' => ['judul' => 'Total Pendapatan','nilai' => format_rupiah($totalPendapatanSemua),'aksen' => 'hijau','subteks' => 'POS: ' . format_rupiah($pendapatanKotor) . ' · Non-POS: ' . format_rupiah($pemasukanManual)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('kpi-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['judul' => 'Total Pendapatan','nilai' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(format_rupiah($totalPendapatanSemua)),'aksen' => 'hijau','subteks' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('POS: ' . format_rupiah($pendapatanKotor) . ' · Non-POS: ' . format_rupiah($pemasukanManual))]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi-card','data' => ['judul' => 'Total HPP / COGS','nilai' => format_rupiah($hppTerjual),'subteks' => 'Kalkulasi otomatis dari HPP produk terjual']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('kpi-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['judul' => 'Total HPP / COGS','nilai' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(format_rupiah($hppTerjual)),'subteks' => 'Kalkulasi otomatis dari HPP produk terjual']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi-card','data' => ['judul' => 'Biaya Operasional & Pajak','nilai' => format_rupiah($pengeluaranOperasional + $totalPajak),'subteks' => 'Operasional: ' . format_rupiah($pengeluaranOperasional) . ' · Pajak: ' . format_rupiah($totalPajak)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('kpi-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['judul' => 'Biaya Operasional & Pajak','nilai' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(format_rupiah($pengeluaranOperasional + $totalPajak)),'subteks' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Operasional: ' . format_rupiah($pengeluaranOperasional) . ' · Pajak: ' . format_rupiah($totalPajak))]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi-card','data' => ['judul' => 'Estimasi Laba Bersih','nilai' => format_rupiah($labaBersih),'aksen' => $labaBersih >= 0 ? 'hijau' : 'merah','subteks' => 'Margin bersih: ' . $marginLabaPersen . '%']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('kpi-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['judul' => 'Estimasi Laba Bersih','nilai' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(format_rupiah($labaBersih)),'aksen' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($labaBersih >= 0 ? 'hijau' : 'merah'),'subteks' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Margin bersih: ' . $marginLabaPersen . '%')]); ?>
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

        <!-- 7-Day Cashflow Chart & Cost Composition -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <div class="lg:col-span-8 bg-white rounded-xl border border-zinc-200/90 p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.03)] space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-semibold text-zinc-900">Arus Kas Harian (7 Hari Terakhir)</h2>
                        <p class="text-xs text-zinc-500 mt-0.5">Perbandingan pemasukan vs pengeluaran operasional</p>
                    </div>
                    <div class="flex items-center gap-4 text-xs font-medium">
                        <span class="flex items-center gap-1.5 text-zinc-800"><span class="w-2.5 h-2.5 rounded-sm bg-zinc-900"></span> Pemasukan</span>
                        <span class="flex items-center gap-1.5 text-zinc-600"><span class="w-2.5 h-2.5 rounded-sm bg-[#C5A880]"></span> Pengeluaran</span>
                    </div>
                </div>

                <div class="h-52 flex items-end justify-between gap-3 pt-6 px-2 pb-2 border-b border-zinc-100">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $tren7Hari; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $hMasuk = max(4, (int) round(($t['masuk'] / $maksTren) * 100));
                            $hKeluar = max(4, (int) round(($t['keluar'] / $maksTren) * 100));
                        ?>
                        <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                            <div class="w-full max-w-[42px] h-full flex items-end justify-center gap-1">
                                <div class="w-1/2 rounded-t-sm bg-zinc-900" style="height: <?php echo e($hMasuk); ?>%;" title="Masuk: <?php echo e(format_rupiah($t['masuk'])); ?>"></div>
                                <div class="w-1/2 rounded-t-sm bg-[#C5A880]" style="height: <?php echo e($hKeluar); ?>%;" title="Keluar: <?php echo e(format_rupiah($t['keluar'])); ?>"></div>
                            </div>
                            <span class="text-xs font-medium text-zinc-500 font-mono"><?php echo e($t['label']); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <div class="lg:col-span-4 bg-white rounded-xl border border-zinc-200/90 p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.03)] space-y-4">
                <h2 class="text-base font-semibold text-zinc-900">Alokasi Pengeluaran Kas</h2>
                <div class="space-y-3 text-[13px]">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $komposisiBiaya; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $persenBiaya = $pengeluaranOperasional > 0 ? round(($kb->total / $pengeluaranOperasional) * 100) : 0;
                        ?>
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="font-medium text-zinc-900"><?php echo e($kb->kategori); ?></span>
                                <span class="font-medium text-zinc-600 tabular-nums"><?php echo e(format_rupiah($kb->total)); ?> (<?php echo e($persenBiaya); ?>%)</span>
                            </div>
                            <div class="w-full h-1.5 rounded-full bg-zinc-100 overflow-hidden">
                                <div class="h-full bg-[#78533B] rounded-full" style="width: <?php echo e(max(5, $persenBiaya)); ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-zinc-500">Belum ada catatan pengeluaran tercatat.</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Bottom Grid: Ledger Table & Piutang B2B -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <div class="lg:col-span-7 bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
                <div class="px-5 py-4 border-b border-zinc-100">
                    <h2 class="text-base font-semibold text-zinc-900">Catatan Kas Non-POS &amp; Pengeluaran Terbaru</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[13px] border-collapse">
                        <thead>
                            <tr class="border-b border-zinc-200 bg-zinc-50/80 text-xs font-medium text-zinc-500">
                                <th class="py-3 px-4">Tanggal &amp; Keterangan</th>
                                <th class="py-3 px-4">Kategori</th>
                                <th class="py-3 px-4 text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $catatanKeuangan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ck): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-zinc-50/70 transition">
                                    <td class="p-4">
                                        <span class="font-medium text-zinc-900 block"><?php echo e($ck->keterangan); ?></span>
                                        <span class="text-xs text-zinc-500"><?php echo e(\Carbon\Carbon::parse($ck->tanggal)->translatedFormat('d M Y')); ?> &middot; <?php echo e($ck->pencatat?->nama ?? 'Admin'); ?></span>
                                    </td>
                                    <td class="p-4 text-zinc-600"><?php echo e($ck->kategori); ?></td>
                                    <td class="p-4 text-right font-semibold tabular-nums <?php echo e($ck->jenis === 'pemasukan' ? 'text-emerald-700' : 'text-rose-700'); ?>">
                                        <?php echo e($ck->jenis === 'pemasukan' ? '+' : '-'); ?> <?php echo e(format_rupiah($ck->nominal)); ?>

                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="3" class="p-8 text-center text-zinc-500">Belum ada catatan kas keuangan manual.</td>
                                </tr>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="lg:col-span-5 bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
                <div class="px-5 py-4 border-b border-zinc-100">
                    <h2 class="text-base font-semibold text-zinc-900">Piutang Mitra &amp; Catering B2B</h2>
                </div>
                <div class="divide-y divide-zinc-100 text-[13px]">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $daftarPiutangB2b; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="p-4 flex items-center justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-xs font-semibold text-zinc-900"><?php echo e($pb->nomor_invoice); ?></span>
                                    <span class="px-2 py-0.5 rounded-md text-xs font-medium capitalize <?php echo e($pb->status === 'lunas' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200'); ?>">
                                        <?php echo e(str_replace('_', ' ', (string) $pb->status)); ?>

                                    </span>
                                </div>
                                <p class="font-medium text-zinc-900 mt-1"><?php echo e($pb->nama_mitra); ?></p>
                                <p class="text-xs text-zinc-500">Jatuh tempo: <?php echo e(\Carbon\Carbon::parse($pb->jatuh_tempo)->translatedFormat('d M Y')); ?></p>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="font-semibold text-zinc-900 block tabular-nums"><?php echo e(format_rupiah($pb->nominal)); ?></span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pb->status !== 'lunas'): ?>
                                    <form method="POST" action="<?php echo e(route('admin.keuangan.piutang-lunas', $pb)); ?>" class="mt-1.5">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <button type="submit" class="px-3 py-1 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-medium">
                                            Tandai Lunas
                                        </button>
                                    </form>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="p-8 text-center text-zinc-500">Tidak ada tagihan piutang B2B terbuka.</div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Modal Catat Kas -->
        <div x-show="modalCatatKas" x-cloak @click.self="modalCatatKas = false" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/45 backdrop-blur-[2px] p-4">
            <div class="bg-white rounded-xl border border-zinc-200 w-full max-w-md shadow-2xl overflow-hidden text-sm">
                <div class="px-6 py-4 border-b border-zinc-200 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-zinc-900">Catat Arus Kas Keuangan</h3>
                    <button type="button" @click="modalCatatKas = false" class="p-1.5 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form method="POST" action="<?php echo e(route('admin.keuangan.catatan')); ?>" class="p-6 space-y-4">
                    <?php echo csrf_field(); ?>
                    <div class="grid grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Jenis Transaksi</label>
                            <select name="jenis" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-900">
                                <option value="pengeluaran">Pengeluaran Kas</option>
                                <option value="pemasukan">Pemasukan Non-POS</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Tanggal</label>
                            <input type="date" name="tanggal" value="<?php echo e(now()->toDateString()); ?>" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-900">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Kategori Biaya / Pemasukan</label>
                        <input type="text" name="kategori" required placeholder="Contoh: Bahan Baku, Utilitas Listrik, Gaji" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Nominal (Rp)</label>
                        <input type="number" name="nominal" min="1000" required placeholder="Contoh: 450000" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-semibold tabular-nums text-zinc-900">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Keterangan</label>
                        <input type="text" name="keterangan" required placeholder="Uraian singkat transaksi kas" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900">
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t border-zinc-100">
                        <button type="button" @click="modalCatatKas = false" class="px-4 py-2 rounded-lg border border-zinc-200 font-medium text-zinc-700 hover:bg-zinc-50">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white font-semibold">Simpan Catatan</button>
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
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/admin/keuangan.blade.php ENDPATH**/ ?>