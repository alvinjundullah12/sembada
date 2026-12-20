<?php if (isset($component)) { $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.admin','data' => ['title' => 'Valuasi Persediaan Gudang & Supply Chain · Sembada ERP']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Valuasi Persediaan Gudang & Supply Chain · Sembada ERP']); ?>
    <div class="space-y-6">
        <!-- Header Banner -->
        <div class="rounded-2xl bg-[#161311] text-white p-6 sm:p-8 border border-white/10 shadow-xl relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-72 h-72 rounded-full bg-[#D5B588]/10 blur-3xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#D5B588]/15 border border-[#D5B588]/30 text-[#D5B588] text-xs font-semibold tracking-wide mb-2">
                        <span>📦</span>
                        <span>INVENTARIS GUDANG &amp; PENGADAAN BAHAN</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white font-serif">
                        Valuasi Persediaan Bahan Baku &amp; Rantai Pasok
                    </h1>
                    <p class="text-sm text-zinc-400 max-w-2xl leading-relaxed mt-1">
                        Kalkulasi nilai uang modal yang tersimpan dalam bentuk persediaan bahan baku kafe, deteksi dini risiko dead stock atau kekurangan bahan kritis, serta monitoring belanja supplier (Purchase Order).
                    </p>
                </div>

                <!-- Total Valuasi Hero Box -->
                <div class="bg-white/5 border border-white/10 rounded-xl p-5 backdrop-blur-sm text-right shrink-0">
                    <span class="text-xs uppercase tracking-wider text-zinc-400 font-semibold block">Total Valuasi Persediaan Gudang</span>
                    <div class="text-3xl font-bold text-[#D5B588] font-mono mt-1">
                        Rp <?php echo e(number_format($totalValuasiGudang, 0, ',', '.')); ?>

                    </div>
                    <div class="text-[11px] text-zinc-400 mt-1 flex items-center justify-end gap-2">
                        <span><?php echo e($daftarBahan->count()); ?> Jenis Bahan Baku</span>
                        <span>·</span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($totalItemKritis > 0): ?>
                            <span class="text-rose-400 font-semibold"><?php echo e($totalItemKritis); ?> Menipis</span>
                        <?php else: ?>
                            <span class="text-emerald-400 font-semibold">Semua Stok Aman</span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Breakdown Aset Berdasarkan Kategori Bahan Baku -->
        <div class="bg-white rounded-xl border border-zinc-200/90 p-6 shadow-sm">
            <h2 class="text-base font-bold text-zinc-900 mb-1">Alokasi Nilai Modal per Kategori Bahan</h2>
            <p class="text-xs text-zinc-500 mb-4">Proporsi nilai uang terserap di gudang untuk menjaga likuiditas operasional kafe.</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $kategoriAset; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="p-3.5 rounded-xl border border-zinc-200/80 bg-zinc-50/50 hover:bg-zinc-50 transition">
                        <div class="flex items-center justify-between text-xs mb-1.5">
                            <span class="font-bold text-zinc-800 truncate" title="<?php echo e($kat['label']); ?>"><?php echo e($kat['label']); ?></span>
                        </div>
                        <div class="text-base font-bold text-zinc-900 font-mono">
                            Rp <?php echo e(number_format($kat['total_nilai'], 0, ',', '.')); ?>

                        </div>
                        <div class="mt-2 flex items-center justify-between text-[11px] text-zinc-500">
                            <span><?php echo e($kat['persen']); ?>% dari total</span>
                            <span class="font-semibold text-zinc-700"><?php echo e($kat['items']->count()); ?> SKU</span>
                        </div>
                        <div class="w-full bg-zinc-200 rounded-full h-1.5 mt-2 overflow-hidden">
                            <div class="h-full rounded-full" style="width: <?php echo e($kat['persen']); ?>%; background-color: <?php echo e($kat['warna']); ?>;"></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- Tabel Rincian Valuasi per Bahan Baku -->
        <div class="bg-white rounded-xl border border-zinc-200/90 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-zinc-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-zinc-900">Rincian Fisik &amp; Nilai Aset per Bahan Baku</h3>
                    <p class="text-xs text-zinc-500">Hitungan riil: Stok Saat Ini &times; Harga Beli Terakhir ke Supplier.</p>
                </div>
                <div class="flex items-center gap-2">
                    <a
                        href="<?php echo e(route('admin.stok', ['tab' => 'po'])); ?>"
                        class="px-3 py-1.5 rounded-lg bg-[#78533B] hover:bg-[#5c3e2c] text-white text-xs font-semibold transition inline-flex items-center gap-1.5"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Buat Purchase Order Baru</span>
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-zinc-50/80 border-b border-zinc-200/80 text-[11px] font-semibold text-zinc-500 uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4">Bahan Baku &amp; SKU</th>
                            <th class="py-3 px-3 text-center">Satuan</th>
                            <th class="py-3 px-3 text-right">Stok Aktual</th>
                            <th class="py-3 px-3 text-right">Safety Stock</th>
                            <th class="py-3 px-3 text-right">Harga Beli / Unit</th>
                            <th class="py-3 px-3 text-right">Total Nilai Modal (Rp)</th>
                            <th class="py-3 px-3 text-center">Status Stok</th>
                            <th class="py-3 px-4">Status &amp; Tindakan Stok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $daftarBahan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $kritis = $b->apakahKritis();
                                $hampirKritis = !$kritis && (float) $b->stok_saat_ini <= ((float) $b->stok_minimum * 1.5);
                            ?>
                            <tr class="hover:bg-zinc-50/70 transition">
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-zinc-900"><?php echo e($b->nama); ?></div>
                                    <span class="font-mono text-[10px] text-zinc-400"><?php echo e($b->sku); ?></span>
                                </td>
                                <td class="py-3 px-3 text-center text-zinc-600 font-medium">
                                    <?php echo e($b->satuan); ?>

                                </td>
                                <td class="py-3 px-3 text-right font-mono font-bold text-zinc-900">
                                    <?php echo e(number_format((float) $b->stok_saat_ini, 0, ',', '.')); ?>

                                </td>
                                <td class="py-3 px-3 text-right font-mono text-zinc-500">
                                    <?php echo e(number_format((float) $b->stok_minimum, 0, ',', '.')); ?>

                                </td>
                                <td class="py-3 px-3 text-right font-mono text-zinc-600">
                                    Rp <?php echo e(number_format($b->harga_beli_per_satuan, 0, ',', '.')); ?>

                                </td>
                                <td class="py-3 px-3 text-right font-mono font-bold text-[#78533B]">
                                    Rp <?php echo e(number_format($b->nilai_rupiah, 0, ',', '.')); ?>

                                </td>
                                <td class="py-3 px-3 text-center">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kritis): ?>
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            <span>⚠️</span> Kritis
                                        </span>
                                    <?php elseif($hampirKritis): ?>
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            <span>⚡</span> Menipis
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span>✓</span> Aman
                                        </span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="py-3 px-4 text-[11px] text-zinc-600">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kritis): ?>
                                        <span class="text-rose-700 font-medium">Segera order PO supplier sebelum racikan menu terganggu.</span>
                                    <?php elseif($hampirKritis): ?>
                                        <span class="text-amber-700 font-medium">Jadwalkan pembelian ulang dalam 2–3 hari ke depan.</span>
                                    <?php else: ?>
                                        <span class="text-zinc-500">Stok mencukupi untuk kelancaran operasional kafe.</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bagian Supplier & Purchase Order -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Mitra Supplier (1 Kolom) -->
            <div class="bg-white rounded-xl border border-zinc-200/90 p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-zinc-900">Mitra Supplier Resmi</h3>
                    <span class="text-xs text-zinc-500"><?php echo e($daftarSupplier->count()); ?> Terdaftar</span>
                </div>

                <div class="space-y-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $daftarSupplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="p-3 rounded-lg border border-zinc-100 bg-zinc-50/60 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-zinc-900"><?php echo e($sup->nama); ?></span>
                                <span class="font-mono text-[10px] text-zinc-400"><?php echo e($sup->kode); ?></span>
                            </div>
                            <p class="text-zinc-500 mt-1">PIC: <?php echo e($sup->kontak_person); ?> (<?php echo e($sup->telepon); ?>)</p>
                            <p class="text-zinc-400 text-[11px] mt-0.5 truncate"><?php echo e($sup->alamat); ?></p>
                            <div class="mt-2 pt-2 border-t border-zinc-200/60 flex items-center justify-between text-[11px] text-zinc-500">
                                <span>Total PO Diproses:</span>
                                <strong class="text-zinc-800"><?php echo e($sup->purchase_order_count); ?> PO</strong>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-xs text-zinc-400 py-3 text-center">Belum ada data supplier terdaftar.</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <!-- Riwayat Purchase Order Terakhir (2 Kolom) -->
            <div class="lg:col-span-2 bg-white rounded-xl border border-zinc-200/90 p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-zinc-900">Riwayat Pengadaan Bahan (Purchase Orders)</h3>
                        <p class="text-xs text-zinc-500">Daftar belanja inventaris resmi dari supplier.</p>
                    </div>
                    <div class="text-right text-xs">
                        <span class="text-zinc-500">Total Belanja Diterima:</span>
                        <span class="font-mono font-bold text-zinc-900 block">Rp <?php echo e(number_format($totalBelanjaPo, 0, ',', '.')); ?></span>
                    </div>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($daftarPo->isEmpty()): ?>
                    <div class="text-center py-8 text-zinc-400 text-xs bg-zinc-50 rounded-xl border border-dashed border-zinc-200">
                        <p>Belum ada riwayat Purchase Order yang tercatat.</p>
                        <p class="mt-1 text-zinc-500">Tim Admin dapat membuat PO bahan baku di tab Operasional Stok.</p>
                        <a href="<?php echo e(route('admin.stok', ['tab' => 'po'])); ?>" class="mt-3 inline-block px-3 py-1.5 rounded-lg bg-zinc-900 text-white text-xs font-semibold hover:bg-zinc-800 transition">
                            Buka Modul PO
                        </a>
                    </div>
                <?php else: ?>
                    <div class="divide-y divide-zinc-100">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $daftarPo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $po): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="py-3 flex items-center justify-between text-xs">
                                <div>
                                    <span class="font-mono font-bold text-zinc-900"><?php echo e($po->nomor_po); ?></span>
                                    <span class="text-zinc-500 ml-2">Supplier: <?php echo e($po->supplier?->nama ?? '-'); ?></span>
                                    <span class="block text-[11px] text-zinc-400">Dibuat oleh: <?php echo e($po->pembuat?->nama ?? 'Admin Toko'); ?></span>
                                </div>
                                <div class="text-right">
                                    <span class="font-mono font-bold text-zinc-900">Rp <?php echo e(number_format($po->total_biaya, 0, ',', '.')); ?></span>
                                    <span class="block text-[11px] font-semibold <?php echo e($po->status === 'diterima' ? 'text-emerald-600' : 'text-amber-600'); ?>">
                                        <?php echo e(ucfirst($po->status)); ?>

                                    </span>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/admin/owner/valuasi-aset.blade.php ENDPATH**/ ?>