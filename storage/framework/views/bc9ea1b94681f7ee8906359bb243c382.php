<?php if (isset($component)) { $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.admin','data' => ['title' => 'Menu Engineering Matrix · Sembada ERP']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Menu Engineering Matrix · Sembada ERP']); ?>
    <div class="space-y-6">
        <!-- Header Banner -->
        <div class="rounded-2xl bg-[#161311] text-white p-6 sm:p-8 border border-white/10 shadow-xl relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-72 h-72 rounded-full bg-[#D5B588]/10 blur-3xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#D5B588]/15 border border-[#D5B588]/30 text-[#D5B588] text-xs font-semibold tracking-wide mb-2">
                        <span>📊</span>
                        <span>ANALISIS PORTOFOLIO MENU &amp; MARGIN</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white font-serif">
                        Menu Engineering Matrix (Kasavana &amp; Smith)
                    </h1>
                    <p class="text-sm text-zinc-400 max-w-2xl leading-relaxed mt-1">
                        Matriks evaluasi portofolio F&amp;B yang memetakan setiap hidangan ke dalam 4 kuadran strategis berdasarkan <strong>Margin Kontribusi (Profit per Porsi)</strong> dan <strong>Volume Penjualan (Popularitas)</strong> untuk memaksimalkan laba bersih kafe.
                    </p>
                </div>

                <!-- Benchmarks Badge -->
                <div class="bg-white/5 border border-white/10 rounded-xl p-4 backdrop-blur-sm text-xs space-y-1.5 shrink-0">
                    <div class="text-zinc-400 font-semibold uppercase tracking-wider text-[10px]">Titik Tolak Ukur (Benchmark)</div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-zinc-300">Rata-rata Margin:</span>
                        <span class="font-mono font-bold text-[#D5B588]">Rp <?php echo e(number_format($benchmarkMargin, 0, ',', '.')); ?></span>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-zinc-300">Rata-rata Penjualan:</span>
                        <span class="font-mono font-bold text-[#D5B588]"><?php echo e(round($benchmarkVolume, 1)); ?> porsi</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4 Quadrants Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Stars -->
            <div class="bg-white rounded-xl border border-emerald-200 p-5 shadow-sm relative overflow-hidden">
                <div class="flex items-center justify-between mb-3">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                        <span>⭐</span>
                        <span>STARS (Bintang)</span>
                    </span>
                    <span class="text-xs font-semibold text-zinc-500"><?php echo e($stars->count()); ?> Menu</span>
                </div>
                <div class="text-xs text-zinc-600 mb-2 font-medium">Margin Tinggi + Sangat Laris</div>
                <div class="text-xl font-bold text-zinc-900 font-mono">
                    Rp <?php echo e(number_format($stars->sum('profit_total'), 0, ',', '.')); ?>

                </div>
                <div class="text-[11px] text-zinc-500 mt-1">Total kontribusi laba kotor</div>
                <p class="mt-3 text-[11px] text-emerald-700 bg-emerald-50/60 p-2 rounded border border-emerald-100 leading-snug">
                    <strong>Tindakan:</strong> Pertahankan konsistensi kualitas, jangan ubah resep, pastikan stok bahan baku selalu aman.
                </p>
            </div>

            <!-- Workhorses -->
            <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm relative overflow-hidden">
                <div class="flex items-center justify-between mb-3">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                        <span>🐎</span>
                        <span>WORKHORSES (Plowhorse)</span>
                    </span>
                    <span class="text-xs font-semibold text-zinc-500"><?php echo e($workhorses->count()); ?> Menu</span>
                </div>
                <div class="text-xs text-zinc-600 mb-2 font-medium">Margin Tipis + Sangat Laris</div>
                <div class="text-xl font-bold text-zinc-900 font-mono">
                    Rp <?php echo e(number_format($workhorses->sum('profit_total'), 0, ',', '.')); ?>

                </div>
                <div class="text-[11px] text-zinc-500 mt-1">Total kontribusi laba kotor</div>
                <p class="mt-3 text-[11px] text-amber-700 bg-amber-50/60 p-2 rounded border border-amber-100 leading-snug">
                    <strong>Tindakan:</strong> Naikkan harga jual bertahap Rp 1.000–2.000 atau kurangi HPP melalui negosiasi volume bahan ke supplier.
                </p>
            </div>

            <!-- Puzzles -->
            <div class="bg-white rounded-xl border border-indigo-200 p-5 shadow-sm relative overflow-hidden">
                <div class="flex items-center justify-between mb-3">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-indigo-50 text-indigo-800 border border-indigo-200">
                        <span>🧩</span>
                        <span>PUZZLES (Peluang Laba)</span>
                    </span>
                    <span class="text-xs font-semibold text-zinc-500"><?php echo e($puzzles->count()); ?> Menu</span>
                </div>
                <div class="text-xs text-zinc-600 mb-2 font-medium">Margin Tinggi + Kurang Laku</div>
                <div class="text-xl font-bold text-zinc-900 font-mono">
                    Rp <?php echo e(number_format($puzzles->sum('profit_total'), 0, ',', '.')); ?>

                </div>
                <div class="text-[11px] text-zinc-500 mt-1">Total kontribusi laba kotor</div>
                <p class="mt-3 text-[11px] text-indigo-700 bg-indigo-50/60 p-2 rounded border border-indigo-100 leading-snug">
                    <strong>Tindakan:</strong> Promosikan aktif di media sosial, buat bundle hemat dengan menu kopi lain, rekomendasikan di kasir.
                </p>
            </div>

            <!-- Dogs -->
            <div class="bg-white rounded-xl border border-rose-200 p-5 shadow-sm relative overflow-hidden">
                <div class="flex items-center justify-between mb-3">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-rose-50 text-rose-800 border border-rose-200">
                        <span>🐕</span>
                        <span>DOGS (Beban Menu)</span>
                    </span>
                    <span class="text-xs font-semibold text-zinc-500"><?php echo e($dogs->count()); ?> Menu</span>
                </div>
                <div class="text-xs text-zinc-600 mb-2 font-medium">Margin Tipis + Kurang Laku</div>
                <div class="text-xl font-bold text-zinc-900 font-mono">
                    Rp <?php echo e(number_format($dogs->sum('profit_total'), 0, ',', '.')); ?>

                </div>
                <div class="text-[11px] text-zinc-500 mt-1">Total kontribusi laba kotor</div>
                <p class="mt-3 text-[11px] text-rose-700 bg-rose-50/60 p-2 rounded border border-rose-100 leading-snug">
                    <strong>Tindakan:</strong> Evaluasi penyebab (resep/penyajian), reformulasi atau delist dari katalog agar stok tidak kedaluwarsa.
                </p>
            </div>
        </div>

        <!-- Visual 2x2 Matrix Grid Representation -->
        <div class="bg-white rounded-xl border border-zinc-200/90 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-bold text-zinc-900">Peta Kuadran Portofolio Sembada</h2>
                    <p class="text-xs text-zinc-500">Visualisasi 2D persebaran seluruh menu kafe berdasarkan perbandingan terhadap rata-rata margin dan volume.</p>
                </div>
                <!-- Filter Kategori Menu -->
                <form method="GET" action="<?php echo e(route('admin.owner.menu-engineering')); ?>" class="flex items-center gap-2">
                    <label for="kategori-select" class="text-xs font-medium text-zinc-500">Filter:</label>
                    <select
                        id="kategori-select"
                        name="kategori"
                        onchange="this.form.submit()"
                        class="text-xs rounded-lg border-zinc-300 py-1.5 pl-3 pr-8 focus:ring-[#78533B] focus:border-[#78533B]"
                    >
                        <option value="semua" <?php echo e($kategoriTerpilih === 'semua' ? 'selected' : ''); ?>>Semua Kategori (<?php echo e($matrixData->count()); ?> Menu)</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $kategoriList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($kat->id); ?>" <?php echo e($kategoriTerpilih === (string) $kat->id ? 'selected' : ''); ?>>
                                <?php echo e($kat->nama); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </form>
            </div>

            <!-- 2x2 Bento Interactive Visual -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                <!-- Top-Left: PUZZLES (Margin Tinggi, Volume Rendah) -->
                <div class="rounded-xl border-2 border-dashed border-indigo-200 bg-indigo-50/20 p-4 relative">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-2">
                            <span class="text-lg">🧩</span>
                            <span class="text-xs font-bold text-indigo-900 uppercase tracking-wider">Kuadran 2: Puzzles (Peluang)</span>
                        </div>
                        <span class="text-[11px] font-semibold text-indigo-600 bg-indigo-100/80 px-2 py-0.5 rounded">Margin &ge; Tolak Ukur · Vol &lt; Tolak Ukur</span>
                    </div>
                    <div class="space-y-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $puzzles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pz): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="flex items-center justify-between p-2 rounded-lg bg-white border border-indigo-100 text-xs shadow-xs">
                                <div class="flex items-center gap-2 min-w-0">
                                    <img src="<?php echo e($pz['gambar']); ?>" class="w-8 h-8 rounded object-cover shrink-0">
                                    <div class="truncate">
                                        <p class="font-semibold text-zinc-900 truncate"><?php echo e($pz['nama']); ?></p>
                                        <span class="text-[11px] text-zinc-500">Margin: Rp <?php echo e(number_format($pz['margin_rp'], 0, ',', '.')); ?> (<?php echo e($pz['margin_persen']); ?>%)</span>
                                    </div>
                                </div>
                                <span class="font-mono font-semibold text-indigo-700 shrink-0"><?php echo e($pz['volume']); ?> order</span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-xs text-zinc-400 py-3 text-center">Tidak ada item di kuadran ini</p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <!-- Top-Right: STARS (Margin Tinggi, Volume Tinggi) -->
                <div class="rounded-xl border-2 border-dashed border-emerald-300 bg-emerald-50/30 p-4 relative">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-2">
                            <span class="text-lg">⭐</span>
                            <span class="text-xs font-bold text-emerald-900 uppercase tracking-wider">Kuadran 1: Stars (Bintang)</span>
                        </div>
                        <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded">Margin &ge; Tolak Ukur · Vol &ge; Tolak Ukur</span>
                    </div>
                    <div class="space-y-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $stars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="flex items-center justify-between p-2 rounded-lg bg-white border border-emerald-200 text-xs shadow-xs">
                                <div class="flex items-center gap-2 min-w-0">
                                    <img src="<?php echo e($st['gambar']); ?>" class="w-8 h-8 rounded object-cover shrink-0">
                                    <div class="truncate">
                                        <p class="font-semibold text-zinc-900 truncate"><?php echo e($st['nama']); ?></p>
                                        <span class="text-[11px] text-zinc-500">Margin: Rp <?php echo e(number_format($st['margin_rp'], 0, ',', '.')); ?> (<?php echo e($st['margin_persen']); ?>%)</span>
                                    </div>
                                </div>
                                <span class="font-mono font-bold text-emerald-700 shrink-0"><?php echo e($st['volume']); ?> order</span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-xs text-zinc-400 py-3 text-center">Tidak ada item di kuadran ini</p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <!-- Bottom-Left: DOGS (Margin Rendah, Volume Rendah) -->
                <div class="rounded-xl border-2 border-dashed border-rose-200 bg-rose-50/20 p-4 relative">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-2">
                            <span class="text-lg">🐕</span>
                            <span class="text-xs font-bold text-rose-900 uppercase tracking-wider">Kuadran 4: Dogs (Beban)</span>
                        </div>
                        <span class="text-[11px] font-semibold text-rose-600 bg-rose-100/80 px-2 py-0.5 rounded">Margin &lt; Tolak Ukur · Vol &lt; Tolak Ukur</span>
                    </div>
                    <div class="space-y-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $dogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="flex items-center justify-between p-2 rounded-lg bg-white border border-rose-100 text-xs shadow-xs">
                                <div class="flex items-center gap-2 min-w-0">
                                    <img src="<?php echo e($dg['gambar']); ?>" class="w-8 h-8 rounded object-cover shrink-0">
                                    <div class="truncate">
                                        <p class="font-semibold text-zinc-900 truncate"><?php echo e($dg['nama']); ?></p>
                                        <span class="text-[11px] text-zinc-500">Margin: Rp <?php echo e(number_format($dg['margin_rp'], 0, ',', '.')); ?> (<?php echo e($dg['margin_persen']); ?>%)</span>
                                    </div>
                                </div>
                                <span class="font-mono font-semibold text-rose-600 shrink-0"><?php echo e($dg['volume']); ?> order</span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-xs text-zinc-400 py-3 text-center">Tidak ada item di kuadran ini</p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <!-- Bottom-Right: WORKHORSES (Margin Rendah, Volume Tinggi) -->
                <div class="rounded-xl border-2 border-dashed border-amber-300 bg-amber-50/30 p-4 relative">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-2">
                            <span class="text-lg">🐎</span>
                            <span class="text-xs font-bold text-amber-900 uppercase tracking-wider">Kuadran 3: Workhorses (Favorit)</span>
                        </div>
                        <span class="text-[11px] font-semibold text-amber-700 bg-amber-100 px-2 py-0.5 rounded">Margin &lt; Tolak Ukur · Vol &ge; Tolak Ukur</span>
                    </div>
                    <div class="space-y-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $workhorses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wh): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="flex items-center justify-between p-2 rounded-lg bg-white border border-amber-200 text-xs shadow-xs">
                                <div class="flex items-center gap-2 min-w-0">
                                    <img src="<?php echo e($wh['gambar']); ?>" class="w-8 h-8 rounded object-cover shrink-0">
                                    <div class="truncate">
                                        <p class="font-semibold text-zinc-900 truncate"><?php echo e($wh['nama']); ?></p>
                                        <span class="text-[11px] text-zinc-500">Margin: Rp <?php echo e(number_format($wh['margin_rp'], 0, ',', '.')); ?> (<?php echo e($wh['margin_persen']); ?>%)</span>
                                    </div>
                                </div>
                                <span class="font-mono font-bold text-amber-800 shrink-0"><?php echo e($wh['volume']); ?> order</span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-xs text-zinc-400 py-3 text-center">Tidak ada item di kuadran ini</p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Comprehensive Detail Table with Strategic Recommendations -->
        <div class="bg-white rounded-xl border border-zinc-200/90 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-zinc-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-zinc-900">Daftar Lengkap Profitabilitas per Menu</h3>
                    <p class="text-xs text-zinc-500">Hitungan riil laba kotor, HPP Bill of Materials, volume penjualan dan instruksi perbaikan harga/resep.</p>
                </div>
                <div class="text-xs font-mono text-zinc-500">
                    Total Menu: <strong class="text-zinc-900"><?php echo e($matrixData->count()); ?></strong>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-zinc-50/80 border-b border-zinc-200/80 text-[11px] font-semibold text-zinc-500 uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4">Menu &amp; SKU</th>
                            <th class="py-3 px-3">Kategori</th>
                            <th class="py-3 px-3 text-right">Harga Jual</th>
                            <th class="py-3 px-3 text-right">HPP (COGS)</th>
                            <th class="py-3 px-3 text-right">Margin / Porsi</th>
                            <th class="py-3 px-3 text-center">Volume</th>
                            <th class="py-3 px-3 text-right">Total Profit</th>
                            <th class="py-3 px-3 text-center">Kuadran</th>
                            <th class="py-3 px-4">Rekomendasi Tindakan Operasional</th>
                            <th class="py-3 px-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $matrixData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-zinc-50/70 transition">
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-2.5">
                                        <img src="<?php echo e($m['gambar']); ?>" alt="<?php echo e($m['nama']); ?>" class="w-9 h-9 rounded-lg object-cover shrink-0 border border-zinc-200/60">
                                        <div>
                                            <p class="font-semibold text-zinc-900"><?php echo e($m['nama']); ?></p>
                                            <span class="font-mono text-[10px] text-zinc-400"><?php echo e($m['sku']); ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-3 text-zinc-600">
                                    <span class="px-2 py-0.5 rounded bg-zinc-100 text-zinc-700 font-medium text-[11px]"><?php echo e($m['kategori']); ?></span>
                                </td>
                                <td class="py-3 px-3 text-right font-mono font-medium text-zinc-900">
                                    Rp <?php echo e(number_format($m['harga'], 0, ',', '.')); ?>

                                </td>
                                <td class="py-3 px-3 text-right font-mono text-zinc-600">
                                    Rp <?php echo e(number_format($m['hpp'], 0, ',', '.')); ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($m['resep_count'] > 0): ?>
                                        <span class="block text-[10px] text-emerald-600 font-sans">BOM Aktif</span>
                                    <?php else: ?>
                                        <span class="block text-[10px] text-amber-600 font-sans">Estimasi</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="py-3 px-3 text-right font-mono">
                                    <span class="font-semibold text-zinc-900">Rp <?php echo e(number_format($m['margin_rp'], 0, ',', '.')); ?></span>
                                    <span class="block text-[10px] text-zinc-500 font-sans"><?php echo e($m['margin_persen']); ?>%</span>
                                </td>
                                <td class="py-3 px-3 text-center font-mono font-bold text-zinc-800">
                                    <?php echo e($m['volume']); ?>

                                </td>
                                <td class="py-3 px-3 text-right font-mono font-bold text-emerald-700">
                                    Rp <?php echo e(number_format($m['profit_total'], 0, ',', '.')); ?>

                                </td>
                                <td class="py-3 px-3 text-center">
                                    <?php
                                        $badgeClass = match($m['kuadran']) {
                                            'star' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'workhorse' => 'bg-amber-50 text-amber-700 border-amber-200',
                                            'puzzle' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                            default => 'bg-rose-50 text-rose-700 border-rose-200',
                                        };
                                    ?>
                                    <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold border <?php echo e($badgeClass); ?>">
                                        <?php echo e($m['badge']); ?>

                                    </span>
                                </td>
                                <td class="py-3 px-4 max-w-xs text-zinc-600 text-[11px] leading-relaxed">
                                    <?php echo e($m['rekomendasi']); ?>

                                </td>
                                <td class="py-3 px-3 text-center">
                                    <a
                                        href="<?php echo e(route('admin.produk', ['cari' => $m['sku']])); ?>"
                                        title="Ubah Resep atau Harga Menu Ini"
                                        class="p-1.5 rounded-lg text-zinc-400 hover:text-[#78533B] hover:bg-zinc-100 transition inline-block"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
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
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/admin/owner/menu-engineering.blade.php ENDPATH**/ ?>