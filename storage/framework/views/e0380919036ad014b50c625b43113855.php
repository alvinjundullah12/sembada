<?php
    $semuaTerpilih = $keranjang->items->isNotEmpty() && count($itemDipilih ?? []) === $keranjang->items->count();
    $adaTidakTerpilih = $keranjang->items->isNotEmpty() && count($itemDipilih ?? []) < $keranjang->items->count();
?>

<div class="mx-auto max-w-[1320px] px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    <!-- Breadcrumb (Matches keranjang-desktop.pdf) -->
    <nav class="flex items-center gap-2 text-xs text-[#786E65] mb-3">
        <a href="<?php echo e(route('beranda')); ?>" class="hover:text-[#1F1A16] transition">Beranda</a>
        <span>&rsaquo;</span>
        <span class="text-[#1F1A16] font-semibold">Keranjang</span>
    </nav>

    <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1F1A16] mb-8 tracking-tight">
        Keranjang Belanja
    </h1>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($keranjang->items->isEmpty()): ?>
        <div class="bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-14 text-center shadow-[0_4px_20px_rgba(0,0,0,0.03)] max-w-lg mx-auto">
            <span class="block text-[10px] font-bold uppercase tracking-[0.2em] text-[#8C5A3C] mb-2">Tas Belanja</span>
            <h2 class="text-lg font-extrabold text-[#1F1A16] mb-2">Keranjang Belanja Masih Kosong</h2>
            <p class="text-xs text-[#786E65] mb-6 leading-relaxed">
                Pilih menu kopi nusantara, ceremonial matcha, atau nasi kulit crispy favoritmu dari katalog kami.
            </p>
            <a href="<?php echo e(route('pelanggan.katalog')); ?>" class="inline-flex rounded-full bg-[#8C5A3C] text-white px-7 py-3 text-xs font-bold uppercase tracking-wider transition hover:bg-[#734327] shadow-md">
                Jelajahi Menu
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left Table Column (Matches keranjang-desktop.pdf) -->
            <div class="lg:col-span-8 space-y-5">
                <div class="bg-white rounded-2xl border border-[#EFEAE2] p-6 shadow-[0_4px_20px_rgba(0,0,0,0.03)] overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[580px]">
                        <thead>
                            <tr class="border-b border-[#F5F2EB] text-[11px] font-bold uppercase tracking-wider text-[#786E65]">
                                <th class="pb-4 w-9">
                                    <button
                                        type="button"
                                        wire:click="togglePilihSemua"
                                        aria-label="Pilih Semua Produk"
                                        class="w-4 h-4 rounded flex items-center justify-center border transition <?php echo e($semuaTerpilih ? 'bg-[#78533B] border-[#78533B] text-white' : 'bg-white border-[#C5B8AA] text-transparent hover:border-[#78533B]'); ?>"
                                    >
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                </th>
                                <th class="pb-4">Produk</th>
                                <th class="pb-4 text-center">Harga</th>
                                <th class="pb-4 text-center">Jumlah</th>
                                <th class="pb-4 text-right">Subtotal</th>
                                <th class="pb-4 text-right w-10"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F5F2EB]">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $keranjang->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $fotoUrl = $item->produk ? $item->produk->urlGambar() : asset('assets/images/kopi-arenian.jpg');
                                    $tercentang = in_array((string) $item->id, $itemDipilih ?? [], true);
                                ?>
                                <tr class="group transition <?php echo e($tercentang ? '' : 'opacity-60'); ?>" wire:key="item-<?php echo e($item->id); ?>">
                                    <td class="py-5 pr-2">
                                        <button
                                            type="button"
                                            wire:click="togglePilihItem('<?php echo e($item->id); ?>')"
                                            aria-label="Pilih <?php echo e($item->produk?->nama); ?>"
                                            class="w-4 h-4 rounded flex items-center justify-center border transition <?php echo e($tercentang ? 'bg-[#78533B] border-[#78533B] text-white' : 'bg-white border-[#C5B8AA] text-transparent hover:border-[#78533B]'); ?>"
                                        >
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                        </button>
                                    </td>
                                    <td class="py-5 pr-4">
                                        <div class="flex items-center gap-4">
                                            <div class="w-16 h-16 rounded-xl bg-[#241710] overflow-hidden shrink-0 shadow-sm border border-[#EFEAE2]">
                                                <img src="<?php echo e($fotoUrl); ?>" alt="<?php echo e($item->produk?->nama); ?>" class="w-full h-full object-cover">
                                            </div>
                                            <div>
                                                <h3 class="font-bold text-sm text-[#1F1A16] group-hover:text-[#8C5A3C] transition">
                                                    <?php echo e($item->produk?->nama ?? 'Menu Sembada'); ?>

                                                </h3>
                                                <p class="text-[11px] text-[#786E65] mt-0.5">
                                                    <?php echo e($item->varian?->nama ?? 'Reguler'); ?>

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($item->opsi_kustom)): ?>
                                                        &bull; <?php echo e(collect($item->opsi_kustom)->filter()->implode(' • ')); ?>

                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </p>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->catatan_item): ?>
                                                    <p class="text-[10px] text-[#8C5A3C] italic mt-0.5">Catatan: "<?php echo e($item->catatan_item); ?>"</p>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="py-5 text-center text-xs font-semibold text-[#4A423B] whitespace-nowrap">
                                        <?php echo e(format_rupiah($item->harga_satuan)); ?>

                                    </td>

                                    <td class="py-5 text-center whitespace-nowrap">
                                        <div class="inline-flex items-center rounded-full border border-[#EFEAE2] bg-[#FAF7F2] px-1.5 py-0.5">
                                            <button type="button" wire:click="ubahQty('<?php echo e($item->id); ?>', -1)" class="w-6 h-6 rounded-full hover:bg-white text-xs font-bold text-[#786E65] hover:text-[#1F1A16] transition">-</button>
                                            <span class="w-7 text-center text-xs font-extrabold text-[#1F1A16]"><?php echo e($item->qty); ?></span>
                                            <button type="button" wire:click="ubahQty('<?php echo e($item->id); ?>', 1)" class="w-6 h-6 rounded-full hover:bg-white text-xs font-bold text-[#786E65] hover:text-[#1F1A16] transition">+</button>
                                        </div>
                                    </td>

                                    <td class="py-5 text-right text-xs font-extrabold text-[#1F1A16] whitespace-nowrap">
                                        <?php echo e(format_rupiah($item->subtotal())); ?>

                                    </td>

                                    <td class="py-5 text-right pl-3">
                                        <button type="button" wire:click="hapusItem('<?php echo e($item->id); ?>')" title="Hapus Item" class="text-[#A68F80] hover:text-rose-600 transition p-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($itemDipilih)): ?>
                        <div class="pt-4 mt-2 border-t border-[#F5F2EB] flex items-center justify-between text-[11px] text-[#786E65]">
                            <span><?php echo e(count($itemDipilih)); ?> dari <?php echo e($keranjang->items->count()); ?> item dipilih</span>
                            <button type="button" wire:click="hapusItemTerpilih" class="font-bold text-rose-600 hover:underline">
                                Hapus Item Terpilih
                            </button>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <!-- Right Ringkasan Belanja Sidebar (Matches keranjang-desktop.pdf) -->
            <aside class="lg:col-span-4 bg-white rounded-2xl border border-[#EFEAE2] p-6 shadow-[0_4px_20px_rgba(0,0,0,0.03)] space-y-5 lg:sticky lg:top-24">
                <h2 class="text-base font-extrabold text-[#1F1A16]">
                    Ringkasan Belanja
                </h2>

                <!-- Voucher Form -->
                <form wire:submit="terapkanVoucher" class="space-y-2 pb-4 border-b border-[#F5F2EB]">
                    <label class="block text-[11px] font-bold text-[#1F1A16]">Punya Kode Voucher?</label>
                    <div class="flex gap-2">
                        <input
                            type="text"
                            wire:model="kodeVoucher"
                            placeholder="NGOPIBARENG20"
                            class="flex-1 rounded-xl border border-[#EFEAE2] px-3 py-2 text-xs uppercase font-mono font-bold text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none"
                        >
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#1F1A16] hover:bg-[#8C5A3C] text-white text-xs font-bold transition">
                            Pakai
                        </button>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['kodeVoucher'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-[11px] text-rose-600 font-semibold"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanVoucher): ?>
                        <p class="text-[11px] text-emerald-700 font-semibold"><?php echo e($pesanVoucher); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </form>

                <div class="space-y-3 text-xs">
                    <div class="flex items-center justify-between text-[#786E65]">
                        <span>Total Harga (<?php echo e($jumlahBarangTerpilih); ?> barang)</span>
                        <span class="font-semibold text-[#1F1A16]"><?php echo e(format_rupiah($rincian['subtotal'] ?? 0)); ?></span>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($rincian['diskon'] ?? 0) > 0): ?>
                        <div class="flex items-center justify-between text-emerald-700 font-semibold">
                            <span>Potongan Voucher</span>
                            <span>-<?php echo e(format_rupiah($rincian['diskon'])); ?></span>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <div class="flex items-center justify-between text-[#786E65]">
                        <span>Pajak &amp; Biaya Layanan</span>
                        <span class="font-semibold text-[#1F1A16]"><?php echo e(format_rupiah(($rincian['pajak'] ?? 0) + ($rincian['biaya_layanan'] ?? 0))); ?></span>
                    </div>

                    <div class="pt-3 border-t border-[#F5F2EB] flex items-center justify-between text-sm font-extrabold text-[#1F1A16]">
                        <span>Total Belanja</span>
                        <span class="text-base text-[#8C5A3C]"><?php echo e(format_rupiah($rincian['total_akhir'] ?? 0)); ?></span>
                    </div>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($adaTidakTerpilih): ?>
                    <p class="text-[11px] text-amber-700 bg-amber-50 border border-amber-200 rounded-xl px-3 py-2 font-medium leading-relaxed">
                        Centang semua produk atau hapus item yang tidak dipesan sebelum lanjut ke Checkout.
                    </p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <button
                    type="button"
                    wire:click="lanjutCheckout"
                    class="block w-full text-center rounded-full bg-[#8C5A3C] hover:bg-[#734327] text-white py-3.5 text-xs font-bold uppercase tracking-wider transition shadow-md cursor-pointer"
                >
                    Lanjut ke Checkout
                </button>
            </aside>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div><?php /**PATH C:\xampp\htdocs\sembada\resources\views/livewire/pelanggan/keranjang-belanja.blade.php ENDPATH**/ ?>