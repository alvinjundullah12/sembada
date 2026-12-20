<div wire:poll.15s class="space-y-6">
    <!-- Top Header & Actions -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-zinc-900">Manajemen Pesanan &amp; Penjualan</h1>
            <p class="text-sm text-zinc-500 mt-1">
                Periode <?php echo e(now()->timezone('Asia/Jakarta')->startOfMonth()->translatedFormat('d M Y')); ?> &ndash; <?php echo e(now()->timezone('Asia/Jakarta')->translatedFormat('d M Y')); ?> &middot; Sinkronisasi otomatis tiap 15 detik
            </p>
        </div>

        <div class="flex items-center gap-2.5 flex-wrap">
            <button type="button" wire:click="eksporCsv" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-50 text-[13px] font-medium text-zinc-700 transition shadow-sm">
                <svg class="w-4 h-4 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Ekspor CSV</span>
            </button>
        </div>
    </div>

    <!-- 6 Real Live Metric Counters -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        <div class="bg-white rounded-xl border border-zinc-200/90 p-4 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
            <span class="text-xs font-medium text-zinc-500 block">Total Masuk</span>
            <div class="flex items-baseline gap-1.5 mt-1">
                <span class="text-xl font-semibold text-zinc-900 tabular-nums"><?php echo e($ringkasanStatus['total']); ?></span>
                <span class="text-xs text-zinc-500">Tiket</span>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-zinc-200/90 p-4 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
            <span class="text-xs font-medium text-zinc-500 block">Menunggu Bayar</span>
            <div class="flex items-baseline gap-1.5 mt-1">
                <span class="text-xl font-semibold text-amber-600 tabular-nums"><?php echo e($ringkasanStatus['konfirmasi']); ?></span>
                <span class="text-xs text-amber-700 font-medium">Konfirmasi</span>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-zinc-200/90 p-4 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
            <span class="text-xs font-medium text-zinc-500 block">Antrean Barista</span>
            <div class="flex items-baseline gap-1.5 mt-1">
                <span class="text-xl font-semibold text-blue-600 tabular-nums"><?php echo e($ringkasanStatus['diproses']); ?></span>
                <span class="text-xs text-blue-700 font-medium">Racik</span>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-zinc-200/90 p-4 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
            <span class="text-xs font-medium text-zinc-500 block">Pengiriman</span>
            <div class="flex items-baseline gap-1.5 mt-1">
                <span class="text-xl font-semibold text-indigo-600 tabular-nums"><?php echo e($ringkasanStatus['dikirim']); ?></span>
                <span class="text-xs text-zinc-500">Kurir</span>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-zinc-200/90 p-4 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
            <span class="text-xs font-medium text-zinc-500 block">Selesai</span>
            <div class="flex items-baseline gap-1.5 mt-1">
                <span class="text-xl font-semibold text-emerald-700 tabular-nums"><?php echo e($ringkasanStatus['selesai']); ?></span>
                <span class="text-xs text-emerald-700 font-medium">Tuntas</span>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-zinc-200/90 p-4 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
            <span class="text-xs font-medium text-zinc-500 block">Dibatalkan</span>
            <div class="flex items-baseline gap-1.5 mt-1">
                <span class="text-xl font-semibold text-rose-600 tabular-nums"><?php echo e($ringkasanStatus['dibatalkan']); ?></span>
                <span class="text-xs text-rose-700">Void</span>
            </div>
        </div>
    </div>

    <!-- Filter Tabs & Search -->
    <div class="bg-white rounded-xl border border-zinc-200/90 p-4 shadow-[0_1px_2px_rgba(0,0,0,0.03)] space-y-3.5">
        <div class="flex items-center gap-5 border-b border-zinc-200 pb-3 text-[13px] font-medium overflow-x-auto whitespace-nowrap">
            <button type="button" wire:click="$set('filterStatus', '')" class="pb-3 -mb-3.5 transition <?php echo e(empty($filterStatus) ? 'border-b-2 border-[#78533B] text-zinc-900 font-semibold' : 'text-zinc-500 hover:text-zinc-900'); ?>">
                Semua (<?php echo e($ringkasanStatus['total']); ?>)
            </button>
            <button type="button" wire:click="$set('filterStatus', 'perlu_diproses')" class="pb-3 -mb-3.5 transition <?php echo e($filterStatus === 'perlu_diproses' ? 'border-b-2 border-[#78533B] text-zinc-900 font-semibold' : 'text-zinc-500 hover:text-zinc-900'); ?>">
                Perlu Diproses (<?php echo e($ringkasanStatus['konfirmasi'] + $ringkasanStatus['diproses']); ?>)
            </button>
            <button type="button" wire:click="$set('filterStatus', 'dikirim')" class="pb-3 -mb-3.5 transition <?php echo e($filterStatus === 'dikirim' ? 'border-b-2 border-[#78533B] text-zinc-900 font-semibold' : 'text-zinc-500 hover:text-zinc-900'); ?>">
                Dalam Pengiriman (<?php echo e($ringkasanStatus['dikirim']); ?>)
            </button>
            <button type="button" wire:click="$set('filterStatus', 'selesai')" class="pb-3 -mb-3.5 transition <?php echo e($filterStatus === 'selesai' ? 'border-b-2 border-[#78533B] text-zinc-900 font-semibold' : 'text-zinc-500 hover:text-zinc-900'); ?>">
                Selesai (<?php echo e($ringkasanStatus['selesai']); ?>)
            </button>
            <button type="button" wire:click="$set('filterStatus', 'dibatalkan')" class="pb-3 -mb-3.5 transition <?php echo e($filterStatus === 'dibatalkan' ? 'border-b-2 border-[#78533B] text-zinc-900 font-semibold' : 'text-zinc-500 hover:text-zinc-900'); ?>">
                Dibatalkan (<?php echo e($ringkasanStatus['dibatalkan']); ?>)
            </button>
            <a href="<?php echo e(route('admin.penjualan')); ?>" class="pb-3 -mb-3.5 text-[#78533B] hover:underline transition">
                Void &amp; Transaksi (<?php echo e($ringkasanStatus['retur']); ?>) &rarr;
            </a>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="relative w-full sm:max-w-md">
                <input
                    type="text"
                    wire:model.live.debounce.300ms="cari"
                    placeholder="Cari ID pesanan (#SMB-), nama pelanggan, atau WhatsApp..."
                    class="w-full pl-9 pr-4 py-2 rounded-lg border border-zinc-200 bg-zinc-50 text-[13px] text-zinc-900 placeholder-zinc-400 focus:border-[#78533B] focus:bg-white focus:ring-1 focus:ring-[#78533B] focus:outline-none transition"
                >
                <svg class="w-4 h-4 text-zinc-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            <div class="flex items-center gap-2 self-stretch sm:self-auto">
                <select wire:model.live="filterLayanan" class="rounded-lg border border-zinc-200 bg-white px-3 py-2 text-[13px] font-medium text-zinc-800 focus:border-[#78533B] focus:outline-none">
                    <option value="">Semua Layanan</option>
                    <option value="dine_in">Dine-In</option>
                    <option value="pick_up">Pick Up</option>
                    <option value="delivery">Delivery</option>
                </select>
                <button type="button" wire:click="$toggle('modeAntreanBarista')" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border text-[13px] font-medium transition <?php echo e($modeAntreanBarista ? 'bg-zinc-900 text-white border-zinc-900' : 'bg-white border-zinc-200 text-zinc-700 hover:bg-zinc-50'); ?>">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span><?php echo e($modeAntreanBarista ? 'Semua Riwayat' : 'Fokus Antrean Aktif'); ?></span>
                </button>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-x-auto">
        <table class="w-full text-left text-[13px] border-collapse min-w-[880px]">
            <thead>
                <tr class="border-b border-zinc-200 text-xs font-medium text-zinc-500 bg-zinc-50/80">
                    <th class="py-3 px-4">ID Pesanan &amp; Waktu</th>
                    <th class="py-3 px-4">Pelanggan</th>
                    <th class="py-3 px-4 text-center">Layanan</th>
                    <th class="py-3 px-4">Item Dipesan</th>
                    <th class="py-3 px-4">Total Tagihan</th>
                    <th class="py-3 px-4">Pembayaran</th>
                    <th class="py-3 px-4 text-center">Status</th>
                    <th class="py-3 px-4 text-right">Aksi Cepat</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $daftarPesanan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-zinc-50/70 transition">
                        <td class="p-4">
                            <span class="font-mono font-semibold text-xs text-zinc-900 block"><?php echo e($p->kode); ?></span>
                            <span class="text-xs text-zinc-500"><?php echo e(waktu_wib($p->dibuat_pada)); ?></span>
                        </td>
                        <td class="p-4">
                            <span class="font-medium text-zinc-900 block"><?php echo e($p->nama_pemesan); ?></span>
                            <span class="text-xs text-zinc-500 font-mono"><?php echo e($p->telepon_pemesan); ?></span>
                        </td>
                        <td class="p-4 text-center">
                            <span class="px-2.5 py-0.5 rounded-md bg-zinc-100 text-xs font-medium text-zinc-700">
                                <?php echo e($p->jenis_layanan?->label() ?? '-'); ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($p->meja): ?> &middot; <?php echo e($p->meja->nomor_meja); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </span>
                        </td>
                        <td class="p-4">
                            <div class="space-y-0.5 max-w-xs">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $p->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <p class="text-zinc-800">
                                        <span class="font-semibold text-[#78533B] tabular-nums"><?php echo e($it->qty); ?>x</span> <?php echo e($it->nama_produk_snapshot); ?>

                                    </p>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </td>
                        <td class="p-4 font-semibold text-zinc-900 whitespace-nowrap tabular-nums">
                            <?php echo e(format_rupiah($p->total_akhir)); ?>

                            <span class="block text-xs text-zinc-500 font-normal"><?php echo e($p->items->sum('qty')); ?> item</span>
                        </td>
                        <td class="p-4">
                            <span class="px-2 py-0.5 rounded-md bg-zinc-100 text-zinc-700 text-xs font-medium inline-block">
                                <?php echo e(strtoupper(str_replace('_', ' ', (string) ($p->metode_bayar?->value ?? 'QRIS')))); ?>

                            </span>
                        </td>
                        <td class="p-4 text-center">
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
                        <td class="p-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!(auth()->user()?->adalahOwner())): ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($p->status->value === 'menunggu_pembayaran'): ?>
                                        <button type="button" wire:click="ubahStatusCepat('<?php echo e($p->id); ?>', 'lunas')" wire:loading.attr="disabled" class="px-3 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-medium transition">
                                            Terima Bayar
                                        </button>
                                    <?php elseif($p->status->value === 'lunas'): ?>
                                        <button type="button" wire:click="ubahStatusCepat('<?php echo e($p->id); ?>', 'diproses')" wire:loading.attr="disabled" class="px-3 py-1.5 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white text-xs font-medium transition cursor-pointer">
                                            Pesanan Dibuat
                                        </button>
                                    <?php elseif($p->status->value === 'diproses'): ?>
                                        <button type="button" wire:click="ubahStatusCepat('<?php echo e($p->id); ?>', 'siap_diambil')" wire:loading.attr="disabled" class="px-3 py-1.5 rounded-lg bg-teal-700 hover:bg-teal-800 text-white text-xs font-medium transition cursor-pointer">
                                            <?php echo e($p->jenis_layanan->value === 'delivery' ? 'Siap Diantar' : 'Siap Saji'); ?>

                                        </button>
                                    <?php elseif($p->status->value === 'siap_diambil'): ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($p->jenis_layanan->value === 'delivery'): ?>
                                            <button type="button" wire:click="ubahStatusCepat('<?php echo e($p->id); ?>', 'dikirim')" wire:loading.attr="disabled" class="px-3 py-1.5 rounded-lg bg-indigo-700 hover:bg-indigo-800 text-white text-xs font-medium transition cursor-pointer">
                                                Sedang Diperjalanan
                                            </button>
                                        <?php else: ?>
                                            <button type="button" wire:click="ubahStatusCepat('<?php echo e($p->id); ?>', 'selesai')" wire:loading.attr="disabled" class="px-3 py-1.5 rounded-lg bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-medium transition cursor-pointer">
                                                Selesaikan
                                            </button>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php elseif($p->status->value === 'dikirim'): ?>
                                        <button type="button" wire:click="ubahStatusCepat('<?php echo e($p->id); ?>', 'selesai')" wire:loading.attr="disabled" class="px-3 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-medium transition cursor-pointer">
                                            Selesaikan
                                        </button>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <button type="button" wire:click="bukaPreviewStruk('<?php echo e($p->kode); ?>')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-zinc-200 hover:bg-zinc-100 hover:border-zinc-300 text-xs font-medium text-zinc-700 transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span>Struk</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="p-10 text-center text-zinc-500">Tidak ada transaksi pesanan ditemukan untuk filter ini.</td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>

        <div class="px-4 py-3.5 border-t border-zinc-100 flex flex-col sm:flex-row items-center justify-between text-xs text-zinc-500 gap-4">
            <span>Menampilkan <?php echo e($daftarPesanan->firstItem() ?? 0); ?> &ndash; <?php echo e($daftarPesanan->lastItem() ?? 0); ?> dari <?php echo e($daftarPesanan->total()); ?> transaksi</span>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($daftarPesanan->hasPages()): ?>
                <div><?php echo e($daftarPesanan->links()); ?></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <!-- Modal Buat Tiket Kasir POS Manual -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($modalPosManualTerbuka): ?>
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/50 backdrop-blur-[2px] p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl border border-zinc-200 w-full max-w-xl shadow-2xl overflow-hidden my-auto flex flex-col max-h-[92vh]">
                <div class="px-6 py-4 border-b border-zinc-200 flex items-center justify-between shrink-0 bg-white">
                    <div>
                        <h3 class="text-base font-semibold text-zinc-900">Buat Tiket Pesanan Kasir</h3>
                        <p class="text-xs text-zinc-500 mt-0.5">Input transaksi kasir POS langsung &bull; Otomatis cetak struk &amp; masuk antrean</p>
                    </div>
                    <button type="button" wire:click="$set('modalPosManualTerbuka', false)" class="p-1.5 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-100 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit="simpanPesananManualPos" class="p-6 space-y-4 text-sm overflow-y-auto">
                    <!-- Option Member vs Non Member & Tombol Tambah Member -->
                    <div class="p-3 rounded-xl bg-zinc-50 border border-zinc-200/90 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <span class="text-xs font-semibold text-zinc-800 block">Kategori Pelanggan:</span>
                                <div class="inline-flex rounded-lg bg-zinc-200/70 p-0.5 text-xs font-semibold mt-1">
                                    <button type="button" wire:click="setTipePelanggan('non_member')"
                                        class="px-3 py-1.5 rounded-md transition <?php echo e($posTipePelanggan === 'non_member' ? 'bg-white text-zinc-900 shadow-xs' : 'text-zinc-600 hover:text-zinc-900'); ?>">
                                        Tamu Non-Member (Walk-In)
                                    </button>
                                    <button type="button" wire:click="setTipePelanggan('member')"
                                        class="px-3 py-1.5 rounded-md transition <?php echo e($posTipePelanggan === 'member' ? 'bg-white text-[#78533B] font-bold shadow-xs' : 'text-zinc-600 hover:text-zinc-900'); ?>">
                                        ⭐ Member Terdaftar
                                    </button>
                                </div>
                            </div>

                            <button type="button" wire:click="togglePanelTambahMember"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#78533B]/40 hover:border-[#78533B] bg-[#78533B]/5 hover:bg-[#78533B]/10 text-[#78533B] text-xs font-semibold transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                                <span>+ Tambah Member</span>
                            </button>
                        </div>

                        <!-- Panel Quick Register Member Baru -->
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($panelTambahMemberTerbuka): ?>
                            <div class="p-3.5 rounded-xl bg-amber-50/80 border border-amber-200 space-y-3 pt-3">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-1.5 text-xs font-bold text-amber-900">
                                        <svg class="w-4 h-4 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                                        <span>Registrasi Member Baru di Kasir</span>
                                    </div>
                                    <button type="button" wire:click="togglePanelTambahMember" class="text-xs text-zinc-400 hover:text-zinc-600">✕ Batal</button>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                                    <div>
                                        <label class="block font-medium text-zinc-700 mb-1">Nama Lengkap *</label>
                                        <input type="text" wire:model="baruMemberNama" placeholder="Nama member..." class="w-full rounded-lg border border-amber-200 bg-white px-3 py-1.5 text-xs text-zinc-900 focus:border-[#78533B] focus:outline-none">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['baruMemberNama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-[11px] text-red-600"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <div>
                                        <label class="block font-medium text-zinc-700 mb-1">No. HP / WhatsApp *</label>
                                        <input type="text" wire:model="baruMemberTelepon" placeholder="08xxxxxxxxxx" class="w-full rounded-lg border border-amber-200 bg-white px-3 py-1.5 text-xs text-zinc-900 focus:border-[#78533B] focus:outline-none">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['baruMemberTelepon'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-[11px] text-red-600"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <div>
                                        <label class="block font-medium text-zinc-700 mb-1">Email <span class="text-zinc-400 font-normal">(opsional)</span></label>
                                        <input type="email" wire:model="baruMemberEmail" placeholder="email@contoh.com" class="w-full rounded-lg border border-amber-200 bg-white px-3 py-1.5 text-xs text-zinc-900 focus:border-[#78533B] focus:outline-none">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['baruMemberEmail'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-[11px] text-red-600"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <div>
                                        <label class="block font-medium text-zinc-700 mb-1">Tier Member</label>
                                        <select wire:model="baruMemberTier" class="w-full rounded-lg border border-amber-200 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#78533B] focus:outline-none">
                                            <option value="bronze">🥉 Bronze (Standar)</option>
                                            <option value="silver">🥈 Silver (Diskon 5%)</option>
                                            <option value="gold">🥇 Gold (Diskon 10%)</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="flex items-center justify-end gap-2 pt-1">
                                    <button type="button" wire:click="togglePanelTambahMember" class="px-3 py-1 rounded-lg border border-zinc-200 bg-white text-xs font-medium text-zinc-600 hover:bg-zinc-50">Tutup</button>
                                    <button type="button" wire:click="simpanMemberBaruDariKasir" class="px-3.5 py-1 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white text-xs font-semibold shadow-xs">
                                        Simpan &amp; Pilih Member Ini
                                    </button>
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <!-- Input Sesuai Kategori Pelanggan -->
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($posTipePelanggan === 'member'): ?>
                            <div class="space-y-2.5 pt-1">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->memberTerpilih && !$modeCariMemberAktif): ?>
                                    <!-- Kartu Member Terpilih -->
                                    <div class="space-y-1.5">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-semibold text-zinc-800 flex items-center gap-1.5">
                                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                <span>Member Terpilih:</span>
                                            </span>
                                            <button type="button" wire:click="bukaPencarianMember" class="text-xs text-[#78533B] hover:text-[#5E402D] font-semibold inline-flex items-center gap-1 transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                                <span>Cari / Ganti Member</span>
                                            </button>
                                        </div>

                                        <div class="p-3 rounded-xl bg-white border border-[#78533B]/40 shadow-xs flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="w-9 h-9 rounded-full bg-[#78533B] text-white font-bold flex items-center justify-center text-sm shadow-xs shrink-0">
                                                    <?php echo e(substr($this->memberTerpilih->user?->nama ?? 'M', 0, 1)); ?>

                                                </div>
                                                <div>
                                                    <div class="flex items-center gap-2">
                                                        <span class="font-bold text-zinc-900 text-xs sm:text-sm"><?php echo e($this->memberTerpilih->user?->nama); ?></span>
                                                        <span class="font-mono text-[10px] px-1.5 py-0.5 rounded bg-zinc-100 text-zinc-600 font-semibold"><?php echo e($this->memberTerpilih->kode_member); ?></span>
                                                    </div>
                                                    <div class="text-[11px] text-zinc-500 mt-0.5 flex flex-wrap items-center gap-x-2">
                                                        <span>📱 <?php echo e($this->memberTerpilih->user?->telepon); ?></span>
                                                        <span>&bull;</span>
                                                        <span class="text-amber-700 font-semibold">🪙 <?php echo e($this->memberTerpilih->poin); ?> Poin</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-2">
                                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                                                    <?php echo e($this->memberTerpilih->tier === \App\Enums\TierMember::Gold ? 'bg-amber-100 text-amber-800 border border-amber-300' :
                                                       ($this->memberTerpilih->tier === \App\Enums\TierMember::Silver ? 'bg-zinc-200 text-zinc-800 border border-zinc-300' : 'bg-orange-100 text-orange-800 border border-orange-200')); ?>">
                                                    <?php echo e($this->memberTerpilih->tier?->label() ?? 'Bronze'); ?>

                                                </span>
                                                <button type="button" wire:click="batalPilihMember" class="p-1 rounded-md text-zinc-400 hover:text-red-600 hover:bg-red-50 transition" title="Hapus pilihan member">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <!-- Form Pencarian Member Live (Cari Nama, No HP, Kode Member) -->
                                    <div class="space-y-1.5">
                                        <div class="flex items-center justify-between">
                                            <label class="block text-xs font-semibold text-zinc-800">Cari Member Terdaftar</label>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->memberTerpilih): ?>
                                                <button type="button" wire:click="$set('modeCariMemberAktif', false)" class="text-xs text-zinc-500 hover:text-zinc-700">
                                                    &larr; Tetap gunakan <?php echo e($this->memberTerpilih->user?->nama); ?>

                                                </button>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>

                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-zinc-400">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                            </div>
                                            <input type="text"
                                                   wire:model.live.debounce.150ms="cariMember"
                                                   placeholder="Ketik nama, no. HP / WhatsApp (misal: 0812), atau kode member..."
                                                   autofocus
                                                   class="w-full rounded-xl border border-zinc-300 bg-white pl-9 pr-9 py-2 text-xs font-medium text-zinc-900 placeholder:text-zinc-400 focus:border-[#78533B] focus:ring-1 focus:ring-[#78533B] focus:outline-none shadow-2xs">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cariMember !== ''): ?>
                                                <button type="button" wire:click="$set('cariMember', '')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-zinc-400 hover:text-zinc-700">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>

                                        <!-- Hasil Pencarian Cepat -->
                                        <div class="border border-zinc-200 rounded-xl bg-white shadow-xs max-h-48 overflow-y-auto divide-y divide-zinc-100">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $this->hasilPencarianMember; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mbr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                <button type="button"
                                                        wire:click="pilihMember('<?php echo e($mbr->user_id); ?>')"
                                                        class="w-full p-2.5 text-left flex items-center justify-between hover:bg-amber-50/70 transition group cursor-pointer">
                                                    <div class="flex items-center gap-2.5 min-w-0">
                                                        <div class="w-7 h-7 rounded-full bg-[#78533B]/10 group-hover:bg-[#78533B] text-[#78533B] group-hover:text-white font-bold flex items-center justify-center text-xs shrink-0 transition">
                                                            <?php echo e(substr($mbr->user?->nama ?? 'M', 0, 1)); ?>

                                                        </div>
                                                        <div class="min-w-0">
                                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                                <span class="font-semibold text-xs text-zinc-900 group-hover:text-[#78533B] transition truncate"><?php echo e($mbr->user?->nama ?? 'Tanpa Nama'); ?></span>
                                                                <span class="font-mono text-[10px] text-zinc-500 bg-zinc-100 px-1 py-0.5 rounded"><?php echo e($mbr->kode_member); ?></span>
                                                            </div>
                                                            <div class="text-[11px] text-zinc-500 mt-0.5">
                                                                <?php echo e($mbr->user?->telepon ?? '-'); ?> &bull; <?php echo e($mbr->poin); ?> Poin
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="flex items-center gap-2 shrink-0 ml-2">
                                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                                                            <?php echo e($mbr->tier === \App\Enums\TierMember::Gold ? 'bg-amber-100 text-amber-800' :
                                                               ($mbr->tier === \App\Enums\TierMember::Silver ? 'bg-zinc-100 text-zinc-800' : 'bg-orange-100 text-orange-800')); ?>">
                                                            <?php echo e($mbr->tier?->label() ?? 'Bronze'); ?>

                                                        </span>
                                                        <span class="text-xs font-semibold text-[#78533B] opacity-0 group-hover:opacity-100 transition">Pilih &rarr;</span>
                                                    </div>
                                                </button>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                <div class="p-4 text-center">
                                                    <p class="text-xs text-zinc-500">
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(trim($cariMember) !== ''): ?>
                                                            Tidak ada member cocok dengan "<span class="font-semibold text-zinc-800"><?php echo e($cariMember); ?></span>".
                                                        <?php else: ?>
                                                            Ketik untuk mencari member di sistem...
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </p>
                                                    <button type="button" wire:click="togglePanelTambahMember" class="mt-2 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white text-xs font-semibold transition shadow-2xs">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                                                        <span>+ Daftarkan Member Baru</span>
                                                    </button>
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['posMemberTerpilihId'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-600 block"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                                <div>
                                    <label class="block text-xs font-medium text-zinc-700 mb-1">Nama Pelanggan (Walk-In)</label>
                                    <input type="text" wire:model="posNamaPemesan" required class="w-full rounded-lg border border-zinc-200 bg-white px-3 py-1.5 text-xs text-zinc-900 focus:border-[#78533B] focus:ring-1 focus:ring-[#78533B] focus:outline-none">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['posNamaPemesan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-[11px] text-red-600"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-zinc-700 mb-1">No. HP / WhatsApp</label>
                                    <input type="text" wire:model="posTeleponPemesan" required class="w-full rounded-lg border border-zinc-200 bg-white px-3 py-1.5 text-xs text-zinc-900 focus:border-[#78533B] focus:ring-1 focus:ring-[#78533B] focus:outline-none">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['posTeleponPemesan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-[11px] text-red-600"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- Jenis Layanan & Meja -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Jenis Layanan</label>
                            <select wire:model.live="posJenisLayanan" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#78533B] focus:outline-none">
                                <option value="dine_in">Dine-In (Makan di Tempat)</option>
                                <option value="pick_up">Pick Up (Ambil di Konter)</option>
                                <option value="delivery">Delivery (Pesan Antar)</option>
                            </select>
                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($posJenisLayanan === 'dine_in'): ?>
                            <div>
                                <label class="block text-xs font-medium text-zinc-700 mb-1.5">Pilih Meja</label>
                                <select wire:model="posMejaId" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#78533B] focus:outline-none">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $semuaMeja; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($m->id); ?>">Meja <?php echo e($m->nomor_meja); ?> (<?php echo e($m->area); ?>)</option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </select>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- Pilihan Menu Dinamis & Tombol Tambah Menu Lain -->
                    <div class="space-y-3 pt-2 border-t border-zinc-100">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-semibold text-zinc-800">Daftar Pilihan Menu</label>
                            <span class="text-[11px] text-zinc-500 font-medium"><?php echo e(count($posItems)); ?> item dipilih</span>
                        </div>

                        <div class="space-y-2.5">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $posItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="p-3 rounded-xl bg-zinc-50/80 border border-zinc-200/90 space-y-2 relative" wire:key="pos-item-<?php echo e($index); ?>">
                                    <div class="flex items-center gap-2">
                                        <div class="flex-1">
                                            <label class="block text-[11px] font-medium text-zinc-600 mb-1">Pilih Menu #<?php echo e($index + 1); ?></label>
                                            <select wire:model.live="posItems.<?php echo e($index); ?>.produk_id" required class="w-full rounded-lg border border-zinc-200 bg-white px-3 py-1.5 text-xs font-medium text-zinc-900 focus:border-[#78533B] focus:outline-none">
                                                <optgroup label="Daftar Menu Katalog">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $semuaProduk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <option value="<?php echo e($pr->id); ?>"><?php echo e($pr->nama); ?> &mdash; <?php echo e(format_rupiah($pr->harga_dasar)); ?></option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </optgroup>
                                                <optgroup label="Menu Tambahan / Khusus">
                                                    <option value="lainnya">+ Menu Lainnya (Input Nama &amp; Harga Manual)...</option>
                                                </optgroup>
                                            </select>
                                        </div>

                                        <div class="w-20">
                                            <label class="block text-[11px] font-medium text-zinc-600 mb-1 text-center">Jumlah</label>
                                            <input type="number" wire:model.live="posItems.<?php echo e($index); ?>.qty" min="1" max="100" required class="w-full rounded-lg border border-zinc-200 bg-white px-2 py-1.5 text-xs font-semibold tabular-nums text-center text-zinc-900 focus:border-[#78533B] focus:outline-none">
                                        </div>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($posItems) > 1): ?>
                                            <div class="pt-5">
                                                <button type="button" wire:click="hapusItemMenu(<?php echo e($index); ?>)" title="Hapus menu ini" class="p-1.5 rounded-lg text-red-500 hover:text-red-700 hover:bg-red-50 transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($item['produk_id'] ?? '') === 'lainnya'): ?>
                                        <div class="p-2.5 rounded-lg bg-amber-50/90 border border-amber-200 grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                                            <div>
                                                <label class="block text-[11px] font-semibold text-amber-900 mb-1">Nama Menu Lainnya *</label>
                                                <input type="text" wire:model.live="posItems.<?php echo e($index); ?>.nama_lainnya" required placeholder="Contoh: Es Teh Manis Jumbo" class="w-full rounded-md border border-amber-300 bg-white px-2.5 py-1 text-xs text-zinc-900 focus:border-[#78533B] focus:outline-none">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ["posItems.{$index}.nama_lainnya"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-[11px] text-red-600"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-semibold text-amber-900 mb-1">Harga Satuan (Rp) *</label>
                                                <input type="number" wire:model.live="posItems.<?php echo e($index); ?>.harga_lainnya" min="500" step="500" required placeholder="Contoh: 15000" class="w-full rounded-md border border-amber-300 bg-white px-2.5 py-1 text-xs font-mono font-bold text-zinc-900 focus:border-[#78533B] focus:outline-none">
                                            </div>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <!-- Tombol Tambah Menu Lain di bawah pilihan menu -->
                        <div>
                            <button type="button" wire:click="tambahItemMenu" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-dashed border-[#78533B]/50 hover:border-[#78533B] bg-white hover:bg-[#78533B]/5 text-[#78533B] text-xs font-semibold transition shadow-2xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span>+ Tambah Menu Lain</span>
                            </button>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['posItems'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-600 block"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- Ringkasan Perhitungan Real-Time -->
                    <div class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-200/80 space-y-1.5 text-xs">
                        <div class="flex items-center justify-between text-zinc-600">
                            <span>Subtotal Menu</span>
                            <span class="font-semibold text-zinc-900"><?php echo e(format_rupiah($this->totalEstimasi['subtotal'])); ?></span>
                        </div>
                        <div class="flex items-center justify-between text-zinc-600">
                            <span>Pajak Restoran (11%)</span>
                            <span class="text-zinc-700"><?php echo e(format_rupiah($this->totalEstimasi['pajak'])); ?></span>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->totalEstimasi['biaya_layanan'] > 0): ?>
                            <div class="flex items-center justify-between text-zinc-600">
                                <span>Biaya Pengiriman</span>
                                <span class="text-zinc-700"><?php echo e(format_rupiah($this->totalEstimasi['biaya_layanan'])); ?></span>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <div class="flex items-center justify-between pt-1.5 border-t border-zinc-200 text-sm font-bold text-zinc-900">
                            <span>Total Tagihan POS</span>
                            <span class="text-[#78533B]"><?php echo e(format_rupiah($this->totalEstimasi['total_akhir'])); ?></span>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-zinc-100 flex items-center justify-end gap-2 shrink-0">
                        <button type="button" wire:click="$set('modalPosManualTerbuka', false)" class="px-4 py-2 rounded-lg border border-zinc-200 text-xs font-medium text-zinc-700 hover:bg-zinc-50 transition">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white text-xs font-semibold shadow-sm transition">
                            <span wire:loading.remove wire:target="simpanPesananManualPos">Cetak &amp; Tandai Lunas</span>
                            <span wire:loading wire:target="simpanPesananManualPos">Memproses...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Modal Pop-Up Preview Struk PDF -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($previewStrukKode): ?>
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/60 backdrop-blur-xs p-3 sm:p-6"
             x-data="{
                 cetakIframe() {
                     const f = document.getElementById('frame-struk-pdf');
                     if (f && f.contentWindow) {
                         f.contentWindow.focus();
                         f.contentWindow.print();
                     } else {
                         window.open('<?php echo e(route('admin.pesanan.struk-pdf', ['kode' => $previewStrukKode])); ?>', '_blank').print();
                     }
                 },
                 bukaPopup() {
                     window.open('<?php echo e(route('admin.pesanan.struk-pdf', ['kode' => $previewStrukKode])); ?>', 'struk_pdf_popup', 'width=750,height=900,scrollbars=yes,resizable=yes');
                 }
             }"
             @keydown.escape.window="$wire.tutupPreviewStruk()">
            <div class="bg-white rounded-2xl border border-zinc-200 w-full max-w-4xl shadow-2xl flex flex-col h-[92vh] max-h-[900px] overflow-hidden">
                <!-- Header Preview -->
                <div class="px-5 py-3.5 border-b border-zinc-200 flex items-center justify-between bg-zinc-50 shrink-0">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-red-100 text-red-700 flex items-center justify-center font-bold text-xs tracking-wider">
                            PDF
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-sm font-semibold text-zinc-900">Preview Struk Transaksi Resmi</h3>
                                <span class="font-mono text-xs px-2 py-0.5 rounded bg-zinc-200 text-zinc-800 font-bold">#<?php echo e($previewStrukKode); ?></span>
                            </div>
                            <p class="text-[11px] text-zinc-500 mt-0.5">Format dokumen PDF struk &bull; Siap dicetak langsung atau diunduh</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <!-- Tombol Buka Jendela Popup Terpisah -->
                        <button type="button" @click="bukaPopup()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-100 text-zinc-700 text-xs font-medium transition shadow-2xs cursor-pointer" title="Buka di jendela popup terpisah">
                            <svg class="w-3.5 h-3.5 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            <span class="hidden sm:inline">Jendela Pop-Up</span>
                        </button>

                        <!-- Tombol Unduh PDF -->
                        <a href="<?php echo e(route('admin.pesanan.struk-pdf', ['kode' => $previewStrukKode, 'download' => 1])); ?>" download class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-100 text-zinc-700 text-xs font-semibold transition shadow-2xs">
                            <svg class="w-3.5 h-3.5 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Unduh PDF</span>
                        </a>

                        <!-- Tombol Cetak Langsung -->
                        <button type="button" @click="cetakIframe()" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white text-xs font-semibold shadow-xs transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            <span>Cetak Struk</span>
                        </button>

                        <!-- Tombol Tutup -->
                        <button type="button" wire:click="tutupPreviewStruk" class="p-1.5 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-200/60 transition ml-1 cursor-pointer" title="Tutup preview">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>

                <!-- PDF Embedded Preview Frame -->
                <div class="flex-1 bg-zinc-200/70 relative p-2 sm:p-4 flex items-center justify-center overflow-hidden">
                    <iframe id="frame-struk-pdf"
                            src="<?php echo e(route('admin.pesanan.struk-pdf', ['kode' => $previewStrukKode])); ?>"
                            class="w-full h-full max-w-2xl bg-white shadow-lg rounded-xl border border-zinc-300"
                            title="Preview PDF Struk Transaksi"></iframe>
                </div>

                <!-- Footer Modal -->
                <div class="px-5 py-2.5 bg-white border-t border-zinc-200 flex items-center justify-between text-xs text-zinc-500 shrink-0">
                    <span class="text-[11px]">&bull; Dokumen PDF struk resmi dikeluarkan oleh Sistem Kasir POS Sembada</span>
                    <button type="button" wire:click="tutupPreviewStruk" class="px-3 py-1 rounded-md text-zinc-600 hover:bg-zinc-100 font-medium cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/livewire/admin/tabel-pesanan.blade.php ENDPATH**/ ?>