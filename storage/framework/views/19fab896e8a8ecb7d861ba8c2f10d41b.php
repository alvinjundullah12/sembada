<div wire:poll.15s class="space-y-5">
    <!-- Clean KDS Toolbar -->
    <div class="flex flex-wrap items-center justify-between gap-4 bg-white p-5 rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-zinc-900">
                Antrean Barista &amp; Dapur
                <span class="ml-2 px-2 py-0.5 rounded-md bg-zinc-100 text-xs font-semibold text-zinc-700 tabular-nums"><?php echo e($antrean->count()); ?> aktif</span>
            </h2>
            <p class="text-xs text-zinc-500 mt-0.5">Pembaruan otomatis setiap 15 detik untuk layar produksi dapur dan bar.</p>
        </div>

        <div class="inline-flex rounded-lg bg-zinc-100 border border-zinc-200 p-0.5 text-xs font-medium">
            <button wire:click="$set('filterLayanan', '')" class="px-3 py-1.5 rounded-md transition <?php echo e($filterLayanan === '' ? 'bg-white text-zinc-900 font-semibold shadow-sm' : 'text-zinc-600 hover:text-zinc-900'); ?>">Semua</button>
            <button wire:click="$set('filterLayanan', 'dine_in')" class="px-3 py-1.5 rounded-md transition <?php echo e($filterLayanan === 'dine_in' ? 'bg-white text-zinc-900 font-semibold shadow-sm' : 'text-zinc-600 hover:text-zinc-900'); ?>">Dine-In</button>
            <button wire:click="$set('filterLayanan', 'pick_up')" class="px-3 py-1.5 rounded-md transition <?php echo e($filterLayanan === 'pick_up' ? 'bg-white text-zinc-900 font-semibold shadow-sm' : 'text-zinc-600 hover:text-zinc-900'); ?>">Pick Up</button>
            <button wire:click="$set('filterLayanan', 'delivery')" class="px-3 py-1.5 rounded-md transition <?php echo e($filterLayanan === 'delivery' ? 'bg-white text-zinc-900 font-semibold shadow-sm' : 'text-zinc-600 hover:text-zinc-900'); ?>">Delivery</button>
        </div>
    </div>

    <!-- Active Tickets Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $antrean; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tiket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $aksenAtas = match($tiket->status->value) {
                    'lunas' => 'border-t-amber-500',
                    'diproses' => 'border-t-[#78533B]',
                    default => 'border-t-emerald-600',
                };
            ?>
            <div class="bg-white rounded-xl border border-zinc-200/90 border-t-4 <?php echo e($aksenAtas); ?> p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                <div>
                    <!-- Ticket Meta Header -->
                    <div class="flex items-start justify-between border-b border-zinc-100 pb-3.5 mb-3.5">
                        <div>
                            <span class="font-mono font-semibold text-sm text-zinc-900 block"><?php echo e($tiket->kode); ?></span>
                            <p class="text-[13px] font-medium text-zinc-700 mt-0.5"><?php echo e($tiket->nama_pemesan); ?></p>
                        </div>
                        <div class="text-right">
                            <span class="px-2 py-0.5 rounded-md text-xs font-medium bg-zinc-100 text-zinc-800 inline-block">
                                <?php echo e($tiket->jenis_layanan->label()); ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tiket->meja): ?> &middot; Meja <?php echo e($tiket->meja->nomor_meja); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </span>
                            <p class="text-xs text-zinc-500 font-mono mt-1"><?php echo e(waktu_wib($tiket->dibuat_pada, 'H:i')); ?> WIB</p>
                        </div>
                    </div>

                    <!-- Items List -->
                    <ul class="space-y-2.5 mb-5">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $tiket->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="p-3 rounded-lg bg-zinc-50 border border-zinc-200/70">
                                <div class="flex items-start justify-between gap-2">
                                    <span class="font-semibold text-sm text-zinc-900">
                                        <span class="text-[#78533B] tabular-nums"><?php echo e($item->qty); ?>x</span> <?php echo e($item->nama_produk_snapshot); ?>

                                    </span>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->nama_varian_snapshot): ?>
                                        <span class="text-xs font-medium px-2 py-0.5 rounded bg-white border border-zinc-200 text-zinc-700 shrink-0"><?php echo e($item->nama_varian_snapshot); ?></span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($item->modifier_snapshot)): ?>
                                    <p class="text-xs text-zinc-600 mt-1">
                                        <?php echo e(collect($item->modifier_snapshot)->filter()->implode(' · ')); ?>

                                    </p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->catatan_item): ?>
                                    <div class="mt-2 p-2 rounded-md bg-amber-50 border border-amber-200 text-xs text-amber-900 font-medium">
                                        Catatan: "<?php echo e($item->catatan_item); ?>"
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </ul>
                </div>

                <!-- Operational Action Button -->
                <div class="pt-3.5 border-t border-zinc-100">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()?->adalahOwner()): ?>
                        <div class="w-full py-2 rounded-lg bg-zinc-100 text-zinc-500 text-center font-medium text-xs cursor-not-allowed">
                            Mode Lihat Saja (Owner)
                        </div>
                    <?php elseif($tiket->status->value === 'lunas'): ?>
                        <button wire:click="majukanStatus('<?php echo e($tiket->id); ?>', 'diproses')" class="w-full py-2.5 rounded-lg bg-zinc-900 hover:bg-zinc-800 text-white font-semibold text-[13px] transition cursor-pointer">
                            Konfirmasi: Pesanan Sedang Dibuat
                        </button>
                    <?php elseif($tiket->status->value === 'diproses'): ?>
                        <button wire:click="majukanStatus('<?php echo e($tiket->id); ?>', 'siap_diambil')" class="w-full py-2.5 rounded-lg bg-teal-700 hover:bg-teal-800 text-white font-semibold text-[13px] transition cursor-pointer">
                            <?php echo e($tiket->jenis_layanan->value === 'delivery' ? 'Konfirmasi: Pesanan Siap Diantar' : 'Konfirmasi: Pesanan Siap Saji'); ?>

                        </button>
                    <?php elseif($tiket->status->value === 'siap_diambil'): ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tiket->jenis_layanan->value === 'delivery'): ?>
                            <button wire:click="majukanStatus('<?php echo e($tiket->id); ?>', 'dikirim')" class="w-full py-2.5 rounded-lg bg-indigo-700 hover:bg-indigo-800 text-white font-semibold text-[13px] transition cursor-pointer">
                                Konfirmasi: Sedang Diperjalanan
                            </button>
                        <?php else: ?>
                            <button wire:click="majukanStatus('<?php echo e($tiket->id); ?>', 'selesai')" class="w-full py-2.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-[13px] transition cursor-pointer">
                                Selesaikan Tiket
                            </button>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php elseif($tiket->status->value === 'dikirim'): ?>
                        <button wire:click="majukanStatus('<?php echo e($tiket->id); ?>', 'selesai')" class="w-full py-2.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-[13px] transition cursor-pointer">
                            Selesaikan Tiket
                        </button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-full bg-white rounded-xl border border-zinc-200/90 p-10 text-center">
                <p class="text-sm font-semibold text-zinc-900">Semua Antrean Barista Telah Selesai</p>
                <p class="text-xs text-zinc-500 mt-1">Tidak ada pesanan aktif yang menunggu saat ini. Layar menyegarkan otomatis setiap 15 detik.</p>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/livewire/admin/antrean-barista.blade.php ENDPATH**/ ?>