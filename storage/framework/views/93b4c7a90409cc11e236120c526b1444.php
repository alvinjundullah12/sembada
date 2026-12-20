<div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($terbuka && $produk): ?>
        <?php
            $galeriFoto = $this->galeriFoto;
            $fotoUtamaUrl = $galeriFoto[$galeriIndex] ?? $galeriFoto[0];
        ?>
        <div
            wire:key="modal-produk-<?php echo e($produk->id); ?>"
            class="animate-backdrop-enter fixed inset-0 z-50 bg-[#18100B]/60 backdrop-blur-md flex items-center justify-center p-3 sm:p-5 overflow-y-auto"
            x-data="{}"
            x-on:keydown.escape.window="$wire.tutupModal()"
        >
            <div
                class="animate-modal-enter rounded-[24px] sm:rounded-[28px] overflow-hidden max-w-4xl w-full max-h-[92dvh] overflow-y-auto shadow-[0_32px_80px_rgba(20,13,8,0.28)] relative my-4 sm:my-6 bg-white border border-[#EAE1D5]"
                @click.outside="$wire.tutupModal()"
            >
                <!-- Floating Close Button -->
                <button
                    type="button"
                    wire:click="tutupModal"
                    class="absolute top-4 right-4 z-20 w-9 h-9 rounded-full bg-[#F5EFE6]/90 hover:bg-[#1F140E] text-[#1F140E] hover:text-white backdrop-blur-sm flex items-center justify-center transition-all duration-200 cursor-pointer shadow-sm"
                    aria-label="Tutup Modal"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

                <!-- Modern Split-Pane Layout -->
                <div class="grid grid-cols-1 md:grid-cols-12">
                    <!-- Left Pane: Warm Sand Gallery Stage -->
                    <div class="md:col-span-5 bg-[#F5EFE6] p-5 sm:p-6 flex flex-col justify-between gap-3.5 border-b md:border-b-0 md:border-r border-[#EAE1D5]">
                        <div class="relative rounded-2xl overflow-hidden bg-[#EAE1D5] aspect-[4/4.3] shadow-[0_14px_34px_rgba(31,20,14,0.12)] group">
                            <img
                                src="<?php echo e($fotoUtamaUrl); ?>"
                                alt="<?php echo e($produk->nama); ?>"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                            >
                            <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-black/45 to-transparent pointer-events-none"></div>

                            <!-- Floating Glass Rating Pill -->
                            <div class="absolute bottom-3 left-3 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/90 backdrop-blur-md text-[#1F140E] text-xs font-bold shadow-md">
                                <svg class="w-3.5 h-3.5 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <span><?php echo e(number_format((float) ($produk->rating_rata ?: 4.9), 1)); ?></span>
                                <span class="text-[#9E9185] font-medium">&middot; <?php echo e($produk->jumlah_ulasan ?: 120); ?> ulasan</span>
                            </div>
                        </div>

                        <!-- 4 Clickable Gallery Thumbnails -->
                        <div class="grid grid-cols-4 gap-2.5">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $galeriFoto; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $thumbUrl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <button
                                    type="button"
                                    wire:click="pilihFoto(<?php echo e($idx); ?>)"
                                    aria-label="Pilih foto produk <?php echo e($idx + 1); ?>"
                                    class="rounded-xl overflow-hidden bg-[#EAE1D5] aspect-square transition-all duration-200 focus:outline-none cursor-pointer <?php echo e($galeriIndex === $idx ? 'ring-2 ring-[#1F140E] ring-offset-2 ring-offset-[#F5EFE6] opacity-100 scale-[1.03] shadow-sm' : 'opacity-65 hover:opacity-100'); ?>"
                                >
                                    <img src="<?php echo e($thumbUrl); ?>" alt="Galeri <?php echo e($idx + 1); ?>" class="w-full h-full object-cover">
                                </button>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    <!-- Right Pane: Crisp White Product Customizer -->
                    <div class="md:col-span-7 p-6 sm:p-8 flex flex-col justify-between gap-5">
                        <div class="space-y-4">
                            <!-- Header Info -->
                            <div class="pr-10 space-y-1.5">
                                <span class="inline-block text-[10px] font-bold uppercase tracking-[0.2em] text-[#8C5A3C]">
                                    <?php echo e(strtoupper($produk->origin ?: ($produk->kategori?->nama ?? 'SINGLE ORIGIN'))); ?>

                                </span>

                                <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                                    <h2 class="text-2xl sm:text-[28px] font-extrabold text-[#1F140E] tracking-tight leading-tight">
                                        <?php echo e($produk->nama); ?>

                                    </h2>
                                    <span class="text-xl sm:text-2xl font-extrabold text-[#78533B] tabular-nums">
                                        <?php echo e(format_rupiah($this->hargaSatuanAktif)); ?>

                                    </span>
                                </div>

                                <p class="text-xs sm:text-[13px] text-[#6B5F55] leading-relaxed pt-1">
                                    <?php echo e($produk->deskripsi ?: 'Diracik dari bahan pilihan terbaik dengan sentuhan khas Sembada Caffe & Eatery. Memiliki aroma yang kuat, body seimbang, dan cita rasa hangat di akhir sesapan.'); ?>

                                </p>
                            </div>

                            <div class="h-px bg-[#F0E9DF]"></div>

                            <!-- 1-Click Tactile Customizer Controls -->
                            <div class="space-y-4 text-[#1F1A16]">
                                <!-- Grind Size (when applicable) -->
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($produk->bisa_gilingan): ?>
                                    <div class="space-y-2">
                                        <label class="block text-[11px] font-bold uppercase tracking-wider text-[#786B5E]">
                                            Ukuran Gilingan
                                        </label>
                                        <div class="flex flex-wrap gap-1.5 text-xs">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['Biji Utuh (Whole Bean)', 'Kasar (Coarse)', 'Sedang (Medium)', 'Halus (Fine)']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <button
                                                    type="button"
                                                    wire:click="$set('gilingan', '<?php echo e($g); ?>')"
                                                    class="px-3.5 py-1.5 rounded-full font-semibold transition-all duration-150 cursor-pointer <?php echo e($gilingan === $g ? 'bg-[#1F140E] text-white shadow-sm' : 'bg-[#F5EFE6] text-[#5C5147] hover:bg-[#EAE1D5]'); ?>"
                                                >
                                                    <?php echo e($g); ?>

                                                </button>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <!-- Kustom Minuman (1-click Segmented Pills) -->
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($produk->bisa_kustom_minuman): ?>
                                    <div class="space-y-2">
                                        <label class="block text-[11px] font-bold uppercase tracking-wider text-[#786B5E]">Pilihan Susu</label>
                                        <div class="grid grid-cols-2 gap-2 text-xs">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['Fresh Milk Full Cream' => 'Fresh Milk', 'Oat Milk Premium' => 'Oat Milk (+Rp 6.000)']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <button
                                                    type="button"
                                                    wire:click="$set('jenisSusu', '<?php echo e($val); ?>')"
                                                    class="px-3.5 py-2 rounded-xl font-semibold text-center transition-all duration-150 cursor-pointer border <?php echo e($jenisSusu === $val ? 'bg-[#1F140E] text-white border-[#1F140E] shadow-sm' : 'bg-[#F8F5F0] text-[#4A423B] border-[#EAE1D5] hover:border-[#C5A880]'); ?>"
                                                >
                                                    <?php echo e($label); ?>

                                                </button>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                        <div class="space-y-1.5">
                                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[#786B5E]">Takaran Es</label>
                                            <div class="flex flex-wrap gap-1.5 text-[11px]">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['Normal Ice' => 'Normal', 'Less Ice' => 'Less Ice', 'No Ice / Hot' => 'Hot']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <button
                                                        type="button"
                                                        wire:click="$set('takaranEs', '<?php echo e($val); ?>')"
                                                        class="px-3 py-1.5 rounded-lg font-semibold transition-all duration-150 cursor-pointer <?php echo e($takaranEs === $val ? 'bg-[#78533B] text-white shadow-sm' : 'bg-[#F5EFE6] text-[#5C5147] hover:bg-[#EAE1D5]'); ?>"
                                                    >
                                                        <?php echo e($label); ?>

                                                    </button>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[#786B5E]">Takaran Gula</label>
                                            <div class="flex flex-wrap gap-1.5 text-[11px]">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['Normal Aren' => 'Normal', 'Less Sugar' => 'Less Sugar']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <button
                                                        type="button"
                                                        wire:click="$set('takaranGula', '<?php echo e($val); ?>')"
                                                        class="px-3 py-1.5 rounded-lg font-semibold transition-all duration-150 cursor-pointer <?php echo e($takaranGula === $val ? 'bg-[#78533B] text-white shadow-sm' : 'bg-[#F5EFE6] text-[#5C5147] hover:bg-[#EAE1D5]'); ?>"
                                                    >
                                                        <?php echo e($label); ?>

                                                    </button>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <!-- Ukuran Kemasan / Varian -->
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($produk->varian->isNotEmpty()): ?>
                                    <div class="space-y-2">
                                        <label class="block text-[11px] font-bold uppercase tracking-wider text-[#786B5E]">
                                            Ukuran Kemasan
                                        </label>
                                        <div class="flex flex-wrap gap-2 text-xs">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $produk->varian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <button
                                                    type="button"
                                                    wire:click="$set('varianId', '<?php echo e($v->id); ?>')"
                                                    class="px-4 py-2 rounded-xl border font-semibold transition-all duration-150 cursor-pointer <?php echo e($varianId === $v->id ? 'bg-[#1F140E] text-white border-[#1F140E] shadow-sm' : 'bg-[#F8F5F0] text-[#4A423B] border-[#EAE1D5] hover:border-[#C5A880]'); ?>"
                                                >
                                                    <?php echo e($v->nama); ?>

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($v->selisih_harga > 0): ?>
                                                        <span class="opacity-75 text-[10px]">(+<?php echo e(format_rupiah($v->selisih_harga)); ?>)</span>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </button>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <!-- Catatan Item -->
                                <div>
                                    <input
                                        type="text"
                                        wire:model="catatanItem"
                                        placeholder="Catatan tambahan (opsional, misal: pisah sambal / extra shot)..."
                                        class="w-full rounded-xl border border-transparent bg-[#F7F3ED] focus:bg-white focus:border-[#8C5A3C]/50 px-4 py-2.5 text-xs text-[#1F1A16] placeholder-[#9E9389] focus:outline-none transition"
                                    >
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Counter & Modern Espresso CTA -->
                        <div class="flex items-center gap-3 pt-4 border-t border-[#F0E9DF]">
                            <div class="flex items-center rounded-full bg-[#F5EFE6] px-1.5 py-1 shrink-0">
                                <button type="button" wire:click="kurangQty" class="w-8 h-8 rounded-full text-sm font-bold text-[#1F140E] hover:bg-white flex items-center justify-center transition cursor-pointer">
                                    &minus;
                                </button>
                                <span class="w-8 text-center text-xs font-extrabold text-[#1F140E] tabular-nums"><?php echo e($qty); ?></span>
                                <button type="button" wire:click="tambahQty" class="w-8 h-8 rounded-full text-sm font-bold text-[#1F140E] hover:bg-white flex items-center justify-center transition cursor-pointer">
                                    +
                                </button>
                            </div>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($produk && ($produk->apakahHabis() || !$produk->stokResepMencukupi($qty))): ?>
                                <button
                                    type="button"
                                    disabled
                                    class="flex-1 rounded-full bg-zinc-200 text-zinc-500 py-3.5 px-6 text-xs font-bold tracking-wide transition flex items-center justify-center gap-2 cursor-not-allowed"
                                >
                                    <span>Stok Habis</span>
                                </button>
                            <?php else: ?>
                                <button
                                    type="button"
                                    wire:click="masukkanKeKeranjang"
                                    wire:loading.attr="disabled"
                                    class="flex-1 rounded-full bg-[#1F140E] hover:bg-[#78533B] text-white py-3.5 px-6 text-xs font-bold tracking-wide transition-all duration-200 shadow-[0_10px_24px_rgba(31,20,14,0.18)] hover:shadow-[0_12px_28px_rgba(120,83,59,0.28)] hover:-translate-y-0.5 active:translate-y-0 flex items-center justify-center gap-2 disabled:opacity-60 cursor-pointer"
                                >
                                    <span wire:loading.remove wire:target="masukkanKeKeranjang">Tambah ke Keranjang &bull; <?php echo e(format_rupiah($this->hargaSatuanAktif * $qty)); ?></span>
                                    <span wire:loading wire:target="masukkanKeKeranjang">Menambahkan...</span>
                                </button>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div><?php /**PATH C:\xampp\htdocs\sembada\resources\views/livewire/pelanggan/modal-detail-produk.blade.php ENDPATH**/ ?>