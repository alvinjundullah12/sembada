<?php if (isset($component)) { $__componentOriginal6456917f2e99b31babc9bc47ac95cabb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6456917f2e99b31babc9bc47ac95cabb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.pos','data' => ['title' => 'Dashboard Kasir · Point of Sale Sembada','activeMenu' => 'dashboard']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.pos'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Dashboard Kasir · Point of Sale Sembada','activeMenu' => 'dashboard']); ?>

    <div x-data="{
        tipeGrafikJam: 'omzet', // omzet, jumlah
        formatK(val) {
            if (val >= 1000000) return (val / 1000000).toFixed(1) + 'jt';
            if (val >= 1000) return Math.round(val / 1000) + 'rb';
            return val;
        }
    }" 
    class="flex-1 overflow-y-auto pos-scroll p-6 lg:p-8 space-y-6 bg-[#FAF9F6]">

        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-zinc-900 tracking-tight">Dashboard</h1>
                <p class="text-xs text-zinc-500 mt-0.5">
                    Ringkasan pesanan hari ini · <?php echo e(now()->isoFormat('dddd, D MMM Y')); ?> · data per <?php echo e(now()->format('H.i')); ?>

                </p>
            </div>
        </div>

        
        <div x-cloak x-show="notifOnlineCount > 0"
             x-transition
             class="bg-rose-50 border border-rose-200 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm">
            <div class="flex items-start sm:items-center gap-3.5">
                <div class="relative w-11 h-11 rounded-xl bg-rose-500 text-white flex items-center justify-center shrink-0 shadow-sm">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span class="absolute -top-1.5 -right-1.5 min-w-[22px] h-[22px] px-1 rounded-full bg-zinc-900 text-white text-[11px] font-black flex items-center justify-center ring-2 ring-rose-50"
                          x-text="notifOnlineCount"></span>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-sm font-extrabold text-rose-950">Pesanan Online Masuk (Sudah Dibayar)</h2>
                        <span class="px-2 py-0.5 rounded-full bg-rose-500 text-white text-[11px] font-black"
                              x-text="notifOnlineCount"></span>
                    </div>
                    <p class="text-xs text-rose-700 mt-0.5">
                        Ada <span class="font-bold" x-text="notifOnlineCount"></span> pesanan online yang sudah lunas dan menunggu untuk diproses barista/dapur.
                    </p>
                </div>
            </div>

            <a href="<?php echo e(route('admin.pos.pesanan', ['status' => 'lunas'])); ?>"
               class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 active:scale-[0.98] text-white text-xs font-bold shadow-sm transition shrink-0">
                <span>Lihat &amp; Proses Pesanan</span>
                <span>→</span>
            </a>
        </div>

        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            
            <div class="bg-white p-5 rounded-2xl border border-zinc-200/90 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-zinc-500">Pendapatan hari ini</span>
                    <div class="text-2xl font-black text-zinc-900 mt-1.5 tracking-tight">
                        Rp<?php echo e(number_format($pendapatanHariIni, 0, ',', '.')); ?>

                    </div>
                </div>
                <span class="text-[11px] text-zinc-400 mt-2 block">Sudah termasuk pajak 10%</span>
            </div>

            
            <div class="bg-white p-5 rounded-2xl border border-zinc-200/90 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-zinc-500">Pesanan selesai</span>
                    <div class="text-2xl font-black text-zinc-900 mt-1.5 tracking-tight">
                        <?php echo e($pesananSelesaiCount); ?>

                    </div>
                </div>
                <span class="text-[11px] text-zinc-400 mt-2 block"><?php echo e($pesananBelumSelesaiCount); ?> pesanan lain belum selesai atau dibatalkan</span>
            </div>

            
            <div class="bg-white p-5 rounded-2xl border border-zinc-200/90 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-zinc-500">Rata-rata per pesanan</span>
                    <div class="text-2xl font-black text-zinc-900 mt-1.5 tracking-tight">
                        Rp<?php echo e(number_format($aov, 0, ',', '.')); ?>

                    </div>
                </div>
                <span class="text-[11px] text-zinc-400 mt-2 block">Dari pesanan selesai</span>
            </div>

            
            <div class="bg-white p-5 rounded-2xl border border-zinc-200/90 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-zinc-500">Item terjual</span>
                    <div class="text-2xl font-black text-zinc-900 mt-1.5 tracking-tight">
                        <?php echo e($itemTerjualHariIni); ?>

                    </div>
                </div>
                <span class="text-[11px] text-zinc-400 mt-2 block">Cup dan porsi</span>
            </div>
        </div>

        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            
            
            <div class="bg-white p-6 rounded-2xl border border-zinc-200/90 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <h3 class="font-bold text-sm text-zinc-900">Pesanan per layanan</h3>
                    </div>
                    <p class="text-xs text-zinc-400 mb-6">Dine-in, take away, dan delivery</p>

                    <div class="space-y-5">
                        
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <span class="font-bold text-zinc-800">Dine-in</span>
                                <span class="text-zinc-500"><?php echo e($statLayanan['dine_in']['jumlah']); ?> pesanan · <?php echo e($statLayanan['dine_in']['persen']); ?>%</span>
                            </div>
                            <div class="w-full bg-zinc-100 rounded-full h-2.5 overflow-hidden">
                                <div class="bg-[#78533B] h-2.5 rounded-full" style="width: <?php echo e(max(6, $statLayanan['dine_in']['persen'])); ?>%"></div>
                            </div>
                            <div class="text-xs font-bold text-zinc-900 mt-1">
                                Rp<?php echo e(number_format($statLayanan['dine_in']['omzet'], 0, ',', '.')); ?>

                            </div>
                        </div>

                        
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <span class="font-bold text-zinc-800">Take away</span>
                                <span class="text-zinc-500"><?php echo e($statLayanan['take_away']['jumlah']); ?> pesanan · <?php echo e($statLayanan['take_away']['persen']); ?>%</span>
                            </div>
                            <div class="w-full bg-zinc-100 rounded-full h-2.5 overflow-hidden">
                                <div class="bg-[#78533B]/80 h-2.5 rounded-full" style="width: <?php echo e(max(6, $statLayanan['take_away']['persen'])); ?>%"></div>
                            </div>
                            <div class="text-xs font-bold text-zinc-900 mt-1">
                                Rp<?php echo e(number_format($statLayanan['take_away']['omzet'], 0, ',', '.')); ?>

                            </div>
                        </div>

                        
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <span class="font-bold text-zinc-800">Delivery</span>
                                <span class="text-zinc-500"><?php echo e($statLayanan['delivery']['jumlah']); ?> pesanan · <?php echo e($statLayanan['delivery']['persen']); ?>%</span>
                            </div>
                            <div class="w-full bg-zinc-100 rounded-full h-2.5 overflow-hidden">
                                <div class="bg-[#78533B]/60 h-2.5 rounded-full" style="width: <?php echo e(max(6, $statLayanan['delivery']['persen'])); ?>%"></div>
                            </div>
                            <div class="text-xs font-bold text-zinc-900 mt-1">
                                Rp<?php echo e(number_format($statLayanan['delivery']['omzet'], 0, ',', '.')); ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="bg-white p-6 rounded-2xl border border-zinc-200/90 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <div>
                            <h3 class="font-bold text-sm text-zinc-900">Penjualan per jam</h3>
                            <p class="text-xs text-zinc-400">Jam yang belum berjalan dikosongkan</p>
                        </div>

                        
                        <div class="flex items-center gap-1 p-1 bg-zinc-100 rounded-lg text-xs font-bold">
                            <button type="button"
                                    @click="tipeGrafikJam = 'omzet'"
                                    :class="tipeGrafikJam === 'omzet' ? 'bg-[#78533B] text-white shadow-sm' : 'text-zinc-600 hover:text-zinc-900'"
                                    class="px-2.5 py-1 rounded-md transition">
                                Pendapatan
                            </button>
                            <button type="button"
                                    @click="tipeGrafikJam = 'jumlah'"
                                    :class="tipeGrafikJam === 'jumlah' ? 'bg-[#78533B] text-white shadow-sm' : 'text-zinc-600 hover:text-zinc-900'"
                                    class="px-2.5 py-1 rounded-md transition">
                                Jumlah pesanan
                            </button>
                        </div>
                    </div>

                    
                    <?php
                        $maxOmzet = max(1, collect($jamPenjualan)->max('omzet'));
                        $maxJumlah = max(1, collect($jamPenjualan)->max('jumlah'));
                    ?>
                    <div class="mt-8 flex items-end justify-between gap-2 h-44 border-b border-zinc-100 pb-2 px-1">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $jamPenjualan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $tinggiOmzet = ($jp['omzet'] > 0) ? max(15, round(($jp['omzet'] / $maxOmzet) * 100)) : 0;
                                $tinggiJumlah = ($jp['jumlah'] > 0) ? max(15, round(($jp['jumlah'] / $maxJumlah) * 100)) : 0;
                            ?>
                            <div class="flex-1 flex flex-col items-center justify-end h-full group">
                                
                                <div class="text-[10px] font-bold text-zinc-600 mb-1.5"
                                     x-text="tipeGrafikJam === 'omzet' ? (<?php echo e($jp['omzet']); ?> > 0 ? formatK(<?php echo e($jp['omzet']); ?>) : '-') : (<?php echo e($jp['jumlah']); ?> > 0 ? '<?php echo e($jp['jumlah']); ?>' : '-')">
                                </div>

                                
                                <div class="w-full max-w-[28px] rounded-t-lg transition-all duration-300 <?php echo e($jp['omzet'] > 0 ? 'bg-[#78533B] group-hover:bg-[#634430]' : 'bg-transparent'); ?>"
                                     :style="'height: ' + (tipeGrafikJam === 'omzet' ? '<?php echo e($tinggiOmzet); ?>%' : '<?php echo e($tinggiJumlah); ?>%')">
                                </div>

                                
                                <span class="text-[10px] text-zinc-400 mt-2 font-mono"><?php echo e($jp['jam']); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>

        </div>

        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            
            
            <div class="bg-white p-5 rounded-2xl border border-zinc-200/90 shadow-sm flex flex-col justify-between">
                <div>
                    <h3 class="font-bold text-sm text-zinc-900 mb-4">Menu terlaris</h3>
                    <div class="space-y-3.5">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $menuTerlaris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg overflow-hidden bg-zinc-100 shrink-0 border border-zinc-200/80">
                                    <img src="<?php echo e($mt->gambar_url); ?>" alt="<?php echo e($mt->nama_produk_snapshot); ?>" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='<?php echo e(asset('assets/images/kopi-arenian.jpg')); ?>';">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between text-xs mb-1">
                                        <span class="font-bold text-zinc-800 truncate pr-2"><?php echo e($mt->nama_produk_snapshot); ?></span>
                                        <span class="text-zinc-500 font-semibold shrink-0"><?php echo e($mt->total_qty); ?> terjual</span>
                                    </div>
                                    <div class="w-full bg-zinc-100 rounded-full h-1.5 overflow-hidden">
                                        <div class="bg-[#78533B] h-1.5 rounded-full" style="width: <?php echo e($mt->persen); ?>%"></div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="text-xs text-zinc-400 py-6 text-center">Belum ada transaksi menu hari ini.</div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>

            
            <div class="bg-white p-5 rounded-2xl border border-zinc-200/90 shadow-sm flex flex-col justify-between">
                <div>
                    <h3 class="font-bold text-sm text-zinc-900 mb-4">Metode pembayaran</h3>
                    <div class="space-y-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $statMetodeBayar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div>
                                <div class="flex items-center justify-between text-xs mb-1">
                                    <span class="font-bold text-zinc-800"><?php echo e($sm['nama']); ?></span>
                                    <span class="text-zinc-500 font-semibold">Rp<?php echo e(number_format($sm['nominal'], 0, ',', '.')); ?> · <?php echo e($sm['persen']); ?>%</span>
                                </div>
                                <div class="w-full bg-zinc-100 rounded-full h-1.5 overflow-hidden">
                                    <div class="bg-[#78533B] h-1.5 rounded-full" style="width: <?php echo e(max(4, $sm['persen'])); ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>

            
            <div class="bg-white p-5 rounded-2xl border border-zinc-200/90 shadow-sm flex flex-col justify-between">
                <div>
                    <h3 class="font-bold text-sm text-zinc-900 mb-4">Status pesanan</h3>
                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between p-2 rounded-xl bg-emerald-50 text-emerald-900 text-xs font-bold">
                            <span>Selesai</span>
                            <span class="text-sm font-black"><?php echo e($statStatus['selesai']); ?></span>
                        </div>
                        <div class="flex items-center justify-between p-2 rounded-xl bg-sky-50 text-sky-900 text-xs font-bold">
                            <span>Berjalan</span>
                            <span class="text-sm font-black"><?php echo e($statStatus['berjalan']); ?></span>
                        </div>
                        <div class="flex items-center justify-between p-2 rounded-xl bg-amber-50 text-amber-900 text-xs font-bold">
                            <span>Disimpan</span>
                            <span class="text-sm font-black"><?php echo e($statStatus['disimpan']); ?></span>
                        </div>
                        <div class="flex items-center justify-between p-2 rounded-xl bg-rose-50 text-rose-900 text-xs font-bold">
                            <span>Dibatalkan</span>
                            <span class="text-sm font-black"><?php echo e($statStatus['dibatalkan']); ?></span>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-zinc-100">
                    <a href="<?php echo e(route('admin.pos.pesanan')); ?>" 
                       class="w-full py-2 block text-center rounded-xl border border-zinc-300 hover:bg-zinc-50 text-xs font-bold text-zinc-700 transition">
                        Kelola pesanan
                    </a>
                </div>
            </div>

        </div>

        
        <div class="bg-white rounded-2xl border border-zinc-200/90 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-zinc-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-sm text-zinc-900">Pesanan terbaru</h3>
                </div>
                <a href="<?php echo e(route('admin.pos.pesanan')); ?>" class="text-xs font-bold text-[#78533B] hover:underline">
                    Lihat semua pesanan →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-zinc-100 text-zinc-400 font-bold uppercase tracking-wider bg-zinc-50/50">
                            <th class="py-3 px-5">No.</th>
                            <th class="py-3 px-5">Waktu</th>
                            <th class="py-3 px-5">Layanan</th>
                            <th class="py-3 px-5">Pelanggan</th>
                            <th class="py-3 px-5">Total</th>
                            <th class="py-3 px-5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $pesananTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $statusStr = $p->status instanceof \BackedEnum ? $p->status->value : (string) $p->status;
                                $layananStr = $p->jenis_layanan instanceof \BackedEnum ? $p->jenis_layanan->value : (string) $p->jenis_layanan;
                                $statusBadge = match ($statusStr) {
                                    'selesai' => ['label' => 'Selesai', 'class' => 'bg-emerald-100 text-emerald-800'],
                                    'diproses', 'siap_diambil' => ['label' => 'Berjalan', 'class' => 'bg-sky-100 text-sky-800'],
                                    'menunggu_pembayaran' => ['label' => 'Disimpan', 'class' => 'bg-amber-100 text-amber-800'],
                                    default => ['label' => ($p->status instanceof \App\Enums\StatusPesanan ? $p->status->label() : ucfirst($statusStr)), 'class' => 'bg-zinc-100 text-zinc-700']
                                };
                                $layananText = match ($layananStr) {
                                    'dine_in' => 'Dine-in',
                                    'pick_up' => 'Take away',
                                    'delivery' => 'Delivery',
                                    default => ucfirst($layananStr)
                                };
                            ?>
                            <tr class="hover:bg-zinc-50/70 transition">
                                <td class="py-3 px-5 font-bold text-zinc-900">#<?php echo e($p->kode); ?></td>
                                <td class="py-3 px-5 text-zinc-500"><?php echo e($p->created_at->format('H.i')); ?></td>
                                <td class="py-3 px-5 text-zinc-700 font-medium"><?php echo e($layananText); ?></td>
                                <td class="py-3 px-5 text-zinc-800"><?php echo e($p->nama_pemesan); ?></td>
                                <td class="py-3 px-5 font-bold text-zinc-900">Rp<?php echo e(number_format($p->total_akhir, 0, ',', '.')); ?></td>
                                <td class="py-3 px-5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold <?php echo e($statusBadge['class']); ?>">
                                        <?php echo e($statusBadge['label']); ?>

                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="py-8 text-center text-zinc-400">Belum ada pesanan terbaru hari ini.</td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6456917f2e99b31babc9bc47ac95cabb)): ?>
<?php $attributes = $__attributesOriginal6456917f2e99b31babc9bc47ac95cabb; ?>
<?php unset($__attributesOriginal6456917f2e99b31babc9bc47ac95cabb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6456917f2e99b31babc9bc47ac95cabb)): ?>
<?php $component = $__componentOriginal6456917f2e99b31babc9bc47ac95cabb; ?>
<?php unset($__componentOriginal6456917f2e99b31babc9bc47ac95cabb); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/admin/pos/dashboard.blade.php ENDPATH**/ ?>