<div class="mx-auto max-w-[1320px] px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-[#786E65] mb-3">
        <a href="<?php echo e(route('beranda')); ?>" class="hover:text-[#1F1510] transition">Beranda</a>
        <span>&rsaquo;</span>
        <a href="<?php echo e(route('pelanggan.keranjang')); ?>" class="hover:text-[#1F1510] transition">Keranjang</a>
        <span>&rsaquo;</span>
        <span class="text-[#1F1510] font-semibold">Checkout</span>
    </nav>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1F1510] tracking-tight">
            Checkout
        </h1>

        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-[#EFEAE2] text-[11px] font-semibold text-[#8C5A3C] shadow-sm w-fit">
            <span>WiFi: <strong class="text-[#1F1510]">Sembada-Guest</strong> <span class="text-[#8C7A6B]">(Pass: <strong class="text-[#1F1510]">kopisembada</strong>)</span></span>
        </div>
    </div>

    <!-- 5-Step Progress Bar (Matches Checkout PDFs) -->
    <div class="bg-white rounded-2xl border border-[#EFEAE2] px-5 py-4 mb-7 shadow-[0_2px_12px_rgba(0,0,0,0.02)] overflow-x-auto">
        <div class="flex items-center justify-between min-w-[660px] text-xs font-semibold">
            <div class="flex items-center gap-2 text-[#1F1510] shrink-0">
                <span class="w-6 h-6 rounded-full bg-[#78533B] text-white flex items-center justify-center text-[10px] font-bold">1</span>
                <span><?php echo e($jenis_layanan === 'dine_in' ? 'Meja & Santap' : ($jenis_layanan === 'pick_up' ? 'Opsi Layanan & Estimasi Ambil' : 'Alamat Pengiriman')); ?></span>
            </div>
            <div class="h-[1px] flex-1 bg-[#E5DDD2] mx-3"></div>

            <div class="flex items-center gap-2 text-[#8C7D73] shrink-0">
                <span class="w-6 h-6 rounded-full border border-[#E5DDD2] bg-[#FAF7F2] flex items-center justify-center text-[10px] font-bold">2</span>
                <span>Pembayaran</span>
            </div>
            <div class="h-[1px] flex-1 bg-[#E5DDD2] mx-3"></div>

            <div class="flex items-center gap-2 text-[#8C7D73] shrink-0">
                <span class="w-6 h-6 rounded-full border border-[#E5DDD2] bg-[#FAF7F2] flex items-center justify-center text-[10px] font-bold">3</span>
                <span>Konfirmasi</span>
            </div>
            <div class="h-[1px] flex-1 bg-[#E5DDD2] mx-3"></div>

            <div class="flex items-center gap-2 text-[#8C7D73] shrink-0">
                <span class="w-6 h-6 rounded-full border border-[#E5DDD2] bg-[#FAF7F2] flex items-center justify-center text-[10px] font-bold">4</span>
                <span>Persiapan</span>
            </div>
            <div class="h-[1px] flex-1 bg-[#E5DDD2] mx-3"></div>

            <div class="flex items-center gap-2 text-[#8C7D73] shrink-0">
                <span class="w-6 h-6 rounded-full border border-[#E5DDD2] bg-[#FAF7F2] flex items-center justify-center text-[10px] font-bold">5</span>
                <span><?php echo e($jenis_layanan === 'delivery' ? 'Pengiriman' : 'Siap Disajikan'); ?></span>
            </div>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
        <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-200 p-4 text-xs text-rose-800 space-y-1">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p class="font-semibold">&bull; <?php echo e($err); ?></p>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <form wire:submit="buatPesananSekarang" class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
        <!-- Left Main Column -->
        <div class="lg:col-span-8 space-y-6">
            <!-- White Primary Container matching Checkout PDFs -->
            <div class="bg-white rounded-3xl border border-[#EAE2D7] p-6 sm:p-7 shadow-[0_4px_20px_rgba(31,20,14,0.03)] space-y-7">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                    <!-- Status Keanggotaan Member -->
                    <div class="rounded-2xl bg-gradient-to-r from-[#FAF7F2] to-[#F5EFE6] border border-[#E8DEC8] p-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-[#221812] border-2 border-[#C5A880]/40 flex items-center justify-center text-[#FAF7F2] font-serif font-bold text-sm shrink-0 shadow-sm">
                                <?php echo e(strtoupper(substr(auth()->user()->nama, 0, 1))); ?>

                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-xs text-[#1F1510]"><?php echo e(auth()->user()->nama); ?></span>
                                    <span class="px-2 py-0.5 rounded-full <?php echo e(auth()->user()->member?->tier?->value === 'gold' ? 'bg-amber-100 text-amber-800 border border-amber-200/70' : 'bg-[#F5EBE1] text-[#8C5A3C] border border-[#E6D5C5]'); ?> text-[9px] font-extrabold uppercase tracking-wider">
                                        <?php echo e(auth()->user()->member?->tier?->label() ?? 'Member'); ?>

                                    </span>
                                </div>
                                <p class="text-[11px] text-[#786E65] mt-0.5">Saldo: <strong class="text-[#78533B]"><?php echo e(auth()->user()->member?->poin_aktif ?? 0); ?> Beans Poin</strong> &bull; Akun Terhubung</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-bold shrink-0">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Member Terverifikasi
                        </span>
                    </div>
                <?php else: ?>
                    <!-- Notifikasi Status Pengunjung Tamu (Guest) -->
                    <div class="rounded-2xl bg-gradient-to-r from-[#FAF7F2] via-[#F8F3EC] to-[#F5EFE6] border border-[#E8DEC8] p-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shadow-xs">
                        <div class="flex items-start sm:items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-amber-100 border border-amber-200 flex items-center justify-center text-amber-800 shrink-0">
                                <svg class="w-5 h-5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-xs text-[#1F1510]">Pemesanan Cepat Tamu (Guest Checkout)</span>
                                    <span class="px-2 py-0.5 rounded-full bg-white border border-[#DFD3C2] text-[#8C5A3C] text-[9.5px] font-bold uppercase">Mode Tamu</span>
                                </div>
                                <p class="text-[11px] text-[#786E65] mt-0.5">Pesan instan tanpa wajib registrasi. Mau simpan alamat & kumpulkan poin?</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <a href="<?php echo e(route('masuk')); ?>" class="px-3.5 py-1.5 rounded-full bg-white hover:bg-[#FAF7F2] border border-[#D5C6B1] text-[#78533B] text-[11px] font-bold transition shadow-2xs">
                                Masuk Akun
                            </a>
                            <a href="<?php echo e(route('daftar')); ?>" class="px-3.5 py-1.5 rounded-full bg-[#78533B] hover:bg-[#5E3E2A] text-white text-[11px] font-bold transition shadow-xs">
                                Daftar (+25 Poin)
                            </a>
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <!-- 1. Layanan Selector -->
                <section class="space-y-4">
                    <div>
                        <h2 class="text-base font-extrabold text-[#1F1510]">Layanan</h2>
                        <p class="text-xs text-[#786E65] mt-0.5">Pilih bagaimana Anda ingin menikmati sajian kami hari ini.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <!-- Dine-In -->
                        <button
                            type="button"
                            wire:click="$set('jenis_layanan', 'dine_in')"
                            class="p-4 rounded-2xl border text-left transition duration-200 flex flex-col justify-between cursor-pointer <?php echo e($jenis_layanan === 'dine_in' ? 'border-[#78533B] bg-[#FAF7F2] ring-1 ring-[#78533B]' : 'border-[#EAE2D7] bg-white hover:border-[#8C5A3C]'); ?>"
                        >
                            <div class="flex items-center justify-between mb-2.5">
                                <h3 class="font-bold text-xs text-[#1F1510]">Dine-In</h3>
                                <span class="w-4 h-4 rounded-full border flex items-center justify-center <?php echo e($jenis_layanan === 'dine_in' ? 'border-[#78533B] bg-[#78533B]' : 'border-[#D1C7BA]'); ?>">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jenis_layanan === 'dine_in'): ?>
                                        <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </span>
                            </div>
                            <p class="text-[11px] text-[#786E65] leading-relaxed">Pesan dari meja, barista mengantar langsung ke hadapan Anda.</p>
                        </button>

                        <!-- Pick Up -->
                        <button
                            type="button"
                            wire:click="$set('jenis_layanan', 'pick_up')"
                            class="p-4 rounded-2xl border text-left transition duration-200 flex flex-col justify-between cursor-pointer <?php echo e($jenis_layanan === 'pick_up' ? 'border-[#78533B] bg-[#FAF7F2] ring-1 ring-[#78533B]' : 'border-[#EAE2D7] bg-white hover:border-[#8C5A3C]'); ?>"
                        >
                            <div class="flex items-center justify-between mb-2.5">
                                <h3 class="font-bold text-xs text-[#1F1510]">Pick Up</h3>
                                <span class="w-4 h-4 rounded-full border flex items-center justify-center <?php echo e($jenis_layanan === 'pick_up' ? 'border-[#78533B] bg-[#78533B]' : 'border-[#D1C7BA]'); ?>">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jenis_layanan === 'pick_up'): ?>
                                        <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </span>
                            </div>
                            <p class="text-[11px] text-[#786E65] leading-relaxed">Ambil di pick-up counter roastery tanpa antri kasir.</p>
                        </button>

                        <!-- Delivery -->
                        <button
                            type="button"
                            wire:click="$set('jenis_layanan', 'delivery')"
                            class="p-4 rounded-2xl border text-left transition duration-200 flex flex-col justify-between cursor-pointer <?php echo e($jenis_layanan === 'delivery' ? 'border-[#78533B] bg-[#FAF7F2] ring-1 ring-[#78533B]' : 'border-[#EAE2D7] bg-white hover:border-[#8C5A3C]'); ?>"
                        >
                            <div class="flex items-center justify-between mb-2.5">
                                <h3 class="font-bold text-xs text-[#1F1510]">Delivery</h3>
                                <span class="w-4 h-4 rounded-full border flex items-center justify-center <?php echo e($jenis_layanan === 'delivery' ? 'border-[#78533B] bg-[#78533B]' : 'border-[#D1C7BA]'); ?>">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jenis_layanan === 'delivery'): ?>
                                        <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </span>
                            </div>
                            <p class="text-[11px] text-[#786E65] leading-relaxed">Pengantaran aman instan langsung ke alamat rumah Anda.</p>
                        </button>
                    </div>
                </section>

                <!-- 2. Conditional Service Details matching Checkout PDFs -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jenis_layanan === 'dine_in'): ?>
                    <section class="rounded-2xl border border-[#EAE2D7] bg-[#FFFDFA] p-5 sm:p-6 space-y-5">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-[#F2ECE3]">
                            <h2 class="text-sm font-extrabold text-[#1F1510]">Detail Meja &amp; Pelanggan</h2>
                            <span class="text-[11px] font-bold text-[#78533B]">
                                Terverifikasi via QR Meja
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div>
                                <label class="block font-bold text-[#1F1510] mb-1.5">Area Santap *</label>
                                <select wire:model.live="meja_id" class="w-full rounded-xl border border-[#E5DDD2] bg-[#FAF7F2]/60 focus:bg-white px-3.5 py-2.5 text-xs font-medium text-[#1F1510] focus:border-[#78533B] focus:outline-none">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $opsiAreaSantap; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opsi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($opsi['id']); ?>"><?php echo e($opsi['label']); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </select>
                            </div>

                            <div>
                                <label class="block font-bold text-[#1F1510] mb-1.5">Nama Pemesan *</label>
                                <input type="text" wire:model="nama_pemesan" required placeholder="Contoh: Rian Pratama" class="w-full rounded-xl border border-[#E5DDD2] bg-[#FAF7F2]/60 focus:bg-white px-3.5 py-2.5 text-xs text-[#1F1510] focus:border-[#78533B] focus:outline-none">
                            </div>

                            <div x-data="{ ubahNomor: false }">
                                <label class="block font-bold text-[#1F1510] mb-1.5">Nomor WhatsApp Aktif *</label>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($telepon_pemesan)): ?>
                                    <div x-show="!ubahNomor" class="flex items-center justify-between p-2.5 rounded-xl border border-[#E5DDD2] bg-[#FAF7F2]/60">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                            <span class="font-mono font-bold text-xs text-[#1F1510]"><?php echo e($telepon_pemesan); ?></span>
                                        </div>
                                        <button type="button" @click="ubahNomor = true" class="text-[11px] font-bold text-[#78533B] hover:underline cursor-pointer">Ubah</button>
                                    </div>
                                    <div x-show="ubahNomor" class="space-y-1">
                                        <input type="tel" wire:model.live="telepon_pemesan" placeholder="081234567890" class="w-full rounded-xl border border-[#E5DDD2] bg-[#FAF7F2]/60 focus:bg-white px-3.5 py-2.5 text-xs text-[#1F1510] focus:border-[#78533B] focus:outline-none">
                                    </div>
                                <?php else: ?>
                                    <input type="tel" wire:model.live="telepon_pemesan" required placeholder="081234567890" class="w-full rounded-xl border border-[#E5DDD2] bg-[#FAF7F2]/60 focus:bg-white px-3.5 py-2.5 text-xs text-[#1F1510] focus:border-[#78533B] focus:outline-none">
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div>
                                <label class="block font-bold text-[#1F1510] mb-1.5">Waktu Penyajian Sajian</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <button type="button" wire:click="$set('waktu_saji', 'sajikan_langsung')" class="px-3 py-2.5 rounded-xl border text-left text-[11px] font-semibold flex items-center gap-2 transition cursor-pointer <?php echo e($waktu_saji === 'sajikan_langsung' ? 'border-[#78533B] bg-[#FAF7F2] text-[#1F1510]' : 'border-[#E5DDD2] bg-white text-[#786E65]'); ?>">
                                        <span class="w-3.5 h-3.5 rounded-full border flex items-center justify-center shrink-0 <?php echo e($waktu_saji === 'sajikan_langsung' ? 'border-[#78533B] bg-[#78533B]' : 'border-[#D1C7BA]'); ?>">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($waktu_saji === 'sajikan_langsung'): ?> <span class="w-1 h-1 rounded-full bg-white"></span> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </span>
                                        <span class="truncate">Sajikan Langsung</span>
                                    </button>
                                    <button type="button" wire:click="$set('waktu_saji', 'pastry_bersamaan')" class="px-3 py-2.5 rounded-xl border text-left text-[11px] font-semibold flex items-center gap-2 transition cursor-pointer <?php echo e($waktu_saji === 'pastry_bersamaan' ? 'border-[#78533B] bg-[#FAF7F2] text-[#1F1510]' : 'border-[#E5DDD2] bg-white text-[#786E65]'); ?>">
                                        <span class="w-3.5 h-3.5 rounded-full border flex items-center justify-center shrink-0 <?php echo e($waktu_saji === 'pastry_bersamaan' ? 'border-[#78533B] bg-[#78533B]' : 'border-[#D1C7BA]'); ?>">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($waktu_saji === 'pastry_bersamaan'): ?> <span class="w-1 h-1 rounded-full bg-white"></span> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </span>
                                        <span class="truncate">Pastry Bersamaan</span>
                                    </button>
                                </div>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block font-bold text-[#1F1510] mb-1.5">Catatan Khusus untuk Barista &amp; Dapur</label>
                                <textarea wire:model="catatan" rows="2" placeholder="Gelas kaca keramik untuk kopi dine-in, gula aren cair dipisah, sajikan pastry selagi hangat..." class="w-full rounded-xl border border-[#E5DDD2] bg-[#FAF7F2]/60 focus:bg-white px-3.5 py-2.5 text-xs text-[#1F1510] focus:border-[#78533B] focus:outline-none"></textarea>
                                <p class="text-[10.5px] text-[#8C7A6B] mt-1">Barista kami akan membaca preferensi Anda sebelum proses seduhan dimulai.</p>
                            </div>
                        </div>
                    </section>
                <?php elseif($jenis_layanan === 'pick_up'): ?>
                    <section class="rounded-2xl border border-[#EAE2D7] bg-[#FFFDFA] p-5 sm:p-6 space-y-5">
                        <div class="pb-3 border-b border-[#F2ECE3]">
                            <h2 class="text-sm font-extrabold text-[#1F1510]">Detail Pengambilan di Kedai</h2>
                            <p class="text-[11px] text-[#786E65] mt-0.5">Pilih kedai tempat barista kami akan menyiapkan kopi Anda dengan cermat.</p>
                        </div>

                        <div class="space-y-4 text-xs">
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label class="font-bold text-[#1F1510]">Alamat Kedai</label>
                                    <span class="text-[11px] font-semibold text-[#78533B]">Buka 13.00 - 23.00 WIB</span>
                                </div>
                                <select wire:model="outlet_id" class="w-full rounded-xl border border-[#E5DDD2] bg-[#FAF7F2]/60 px-3.5 py-2.5 text-xs font-medium text-[#1F1510] focus:border-[#78533B] focus:outline-none">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $daftarOutlet; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $out): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($out->id); ?>"><?php echo e($out->nama); ?> — <?php echo e($out->alamat); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </select>
                            </div>

                            <!-- Real Mini Map Outlet Pick-Up (Maps Beneran) -->
                            <div
                                wire:ignore
                                x-data="{
                                    petaPickup: null,
                                    initPetaPickup() {
                                        if (!window.L || !this.$refs.petaPickupEl || this.petaPickup) return;
                                        this.petaPickup = L.map(this.$refs.petaPickupEl, {
                                            center: [-6.278550, 106.862420],
                                            zoom: 16,
                                            zoomControl: false,
                                            scrollWheelZoom: false
                                        });
                                        L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
                                            attribution: '&copy; Google Maps',
                                            maxZoom: 20,
                                            subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
                                        }).addTo(this.petaPickup);

                                        const iconPickup = L.divIcon({
                                            className: 'pin-pickup',
                                            html: `<div class='relative flex items-center justify-center'>
                                                <div class='absolute w-10 h-10 rounded-full bg-[#8C5A3C]/20 animate-ping'></div>
                                                <div class='w-9 h-9 rounded-full bg-[#1F1510] text-amber-300 border-2 border-white flex items-center justify-center shadow-lg font-bold text-xs'>☕</div>
                                            </div>`,
                                            iconSize: [36, 36],
                                            iconAnchor: [18, 18]
                                        });

                                        L.marker([-6.278550, 106.862420], { icon: iconPickup })
                                            .addTo(this.petaPickup)
                                            .bindPopup('<b>SEMBADA Coffee &amp; Eatery</b><br><span class=\'text-[11px]\'>Konter Pengambilan Pesanan (Barista Slow Bar)</span>')
                                            .openPopup();

                                        setTimeout(() => { if (this.petaPickup) this.petaPickup.invalidateSize(); }, 350);
                                    }
                                }"
                                x-init="$nextTick(() => initPetaPickup())"
                                class="rounded-xl overflow-hidden border border-[#EAE2D7] bg-[#FAF7F2] p-3 space-y-2"
                            >
                                <div class="flex items-center justify-between text-[11px]">
                                    <span class="font-bold text-[#1F1510] flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                        Lokasi Pengambilan di Kedai (Maps Beneran)
                                    </span>
                                    <a href="https://www.google.com/maps/search/?api=1&query=<?php echo e(urlencode('Jl. Batu Ampar 3, RT.7/RW.3, Batu Ampar, Kec. Kramat jati, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13520')); ?>" target="_blank" class="font-bold text-[#8C5A3C] hover:underline flex items-center gap-1">
                                        Petunjuk Arah &rarr;
                                    </a>
                                </div>
                                <div class="relative z-0 isolate rounded-lg overflow-hidden border border-[#E5DDD2] h-44 bg-[#EBE7DE]">
                                    <div x-ref="petaPickupEl" class="w-full h-full"></div>
                                </div>
                            </div>

                            <!-- Estimasi Waktu Pengambilan -->
                            <div>
                                <label class="block font-bold text-[#1F1510] mb-1.5">Estimasi Waktu Pengambilan</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <button type="button" wire:click="$set('mode_waktu_ambil', 'segera')" class="p-3.5 rounded-xl border text-left transition cursor-pointer <?php echo e($mode_waktu_ambil === 'segera' ? 'border-[#78533B] bg-[#FAF7F2] ring-1 ring-[#78533B]' : 'border-[#E5DDD2] bg-white hover:border-[#C5A880]'); ?>">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-2">
                                                <span class="w-3.5 h-3.5 rounded-full border flex items-center justify-center <?php echo e($mode_waktu_ambil === 'segera' ? 'border-[#78533B] bg-[#78533B]' : 'border-[#D1C7BA]'); ?>">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($mode_waktu_ambil === 'segera'): ?> <span class="w-1 h-1 rounded-full bg-white"></span> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </span>
                                                <span class="font-bold text-[#1F1510]">Ambil Segera</span>
                                                <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[9.5px] font-bold">Tercepat</span>
                                            </div>
                                        </div>
                                        <p class="text-[11px] text-[#786E65] mt-1 pl-5">Estimasi siap diseruput: 15 - 20 Menit</p>
                                    </button>

                                    <div
                                        x-data="{ openJadwal: false }"
                                        @click.outside="openJadwal = false"
                                        class="relative p-3.5 rounded-xl border text-left transition cursor-pointer <?php echo e($mode_waktu_ambil === 'jadwal' ? 'border-[#78533B] bg-[#FAF7F2] ring-1 ring-[#78533B]' : 'border-[#E5DDD2] bg-white hover:border-[#C5A880]'); ?>"
                                        wire:click="$set('mode_waktu_ambil', 'jadwal')"
                                        @click="openJadwal = !openJadwal"
                                    >
                                        <div class="flex items-center justify-between gap-2">
                                            <div class="flex items-center gap-2">
                                                <span class="w-3.5 h-3.5 rounded-full border flex items-center justify-center <?php echo e($mode_waktu_ambil === 'jadwal' ? 'border-[#78533B] bg-[#78533B]' : 'border-[#D1C7BA]'); ?>">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($mode_waktu_ambil === 'jadwal'): ?> <span class="w-1 h-1 rounded-full bg-white"></span> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </span>
                                                <span class="font-bold text-[#1F1510]">Jadwalkan Waktu Ambil</span>
                                            </div>
                                            <span class="text-[10px] font-semibold text-[#8C7A6B]">13.30 &ndash; 22.45</span>
                                        </div>

                                        <div class="flex items-center justify-between gap-2 mt-2 pl-5">
                                            <button
                                                type="button"
                                                @click.stop="openJadwal = !openJadwal; $wire.set('mode_waktu_ambil', 'jadwal')"
                                                class="inline-flex items-center gap-2 rounded-lg border border-[#DFD5C8] bg-white hover:border-[#78533B] px-3 py-1.5 text-xs font-bold text-[#1F1510] shadow-2xs transition cursor-pointer"
                                            >
                                                <svg class="w-3.5 h-3.5 text-[#78533B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                <span class="tabular-nums"><?php echo e($jam_ambil); ?> WIB</span>
                                                <svg class="w-3 h-3 text-[#8C7A6B] transition-transform duration-200" :class="openJadwal ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                                            </button>
                                            <span class="text-[11px] text-[#786E65]">Hari Ini</span>
                                        </div>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['jam_ambil'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <p class="text-[11px] text-rose-600 font-semibold mt-1 pl-5"><?php echo e($message); ?></p>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                        <!-- Modern 4-Column Time Slot Grid Popover -->
                                        <div
                                            x-show="openJadwal"
                                            x-cloak
                                            @click.stop
                                            x-transition:enter="transition ease-out duration-150"
                                            x-transition:enter-start="opacity-0 translate-y-1.5 scale-95"
                                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                            x-transition:leave="transition ease-in duration-100"
                                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                            x-transition:leave-end="opacity-0 translate-y-1.5 scale-95"
                                            class="absolute right-0 left-0 sm:left-auto sm:w-[330px] top-full mt-2 z-30 rounded-2xl bg-white border border-[#E6DDD1] shadow-[0_18px_45px_rgba(25,18,12,0.16)] p-3.5 space-y-2.5"
                                        >
                                            <div class="flex items-center justify-between pb-2 border-b border-[#F2ECE3]">
                                                <span class="text-[11px] font-bold text-[#1F1510]">Pilih Jam Pengambilan</span>
                                                <span class="text-[10px] font-semibold text-[#8C5A3C]">13.30 &ndash; 22.45 WIB</span>
                                            </div>
                                            <div class="grid grid-cols-4 gap-1.5 max-h-56 overflow-y-auto pr-0.5">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $opsiJamAmbil; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <button
                                                        type="button"
                                                        wire:click="$set('jam_ambil', '<?php echo e($slot); ?>')"
                                                        @click="$wire.set('mode_waktu_ambil', 'jadwal'); openJadwal = false"
                                                        class="py-1.5 px-1 rounded-lg text-[11px] font-bold tabular-nums transition cursor-pointer <?php echo e($jam_ambil === $slot ? 'bg-[#1F140E] text-white shadow-sm' : 'bg-[#F7F3ED] text-[#3B2E26] hover:bg-[#EFE6D8] hover:text-[#1F140E]'); ?>"
                                                    >
                                                        <?php echo e($slot); ?>

                                                    </button>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Informasi Kontak & Pengambil -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                                <div>
                                    <label class="block font-bold text-[#1F1510] mb-1.5">Nama Pengambil *</label>
                                    <input type="text" wire:model="nama_pemesan" required placeholder="Rian Pratama" class="w-full rounded-xl border border-[#E5DDD2] bg-[#FAF7F2]/60 focus:bg-white px-3.5 py-2.5 text-xs text-[#1F1510] focus:border-[#78533B] focus:outline-none">
                                </div>
                                <div x-data="{ ubahNomor: false }">
                                    <label class="block font-bold text-[#1F1510] mb-1.5">Nomor WhatsApp / HP *</label>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($telepon_pemesan)): ?>
                                        <div x-show="!ubahNomor" class="flex items-center justify-between p-2.5 rounded-xl border border-[#E5DDD2] bg-[#FAF7F2]/60">
                                            <div class="flex items-center gap-2">
                                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                                <span class="font-mono font-bold text-xs text-[#1F1510]"><?php echo e($telepon_pemesan); ?></span>
                                            </div>
                                            <button type="button" @click="ubahNomor = true" class="text-[11px] font-bold text-[#78533B] hover:underline cursor-pointer">Ubah</button>
                                        </div>
                                        <div x-show="ubahNomor" class="space-y-1">
                                            <input type="tel" wire:model.live="telepon_pemesan" placeholder="0812-3456-7890" class="w-full rounded-xl border border-[#E5DDD2] bg-[#FAF7F2]/60 focus:bg-white px-3.5 py-2.5 text-xs text-[#1F1510] focus:border-[#78533B] focus:outline-none">
                                        </div>
                                    <?php else: ?>
                                        <input type="tel" wire:model.live="telepon_pemesan" required placeholder="0812-3456-7890" class="w-full rounded-xl border border-[#E5DDD2] bg-[#FAF7F2]/60 focus:bg-white px-3.5 py-2.5 text-xs text-[#1F1510] focus:border-[#78533B] focus:outline-none">
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>

                            <!-- Metode Pengambilan di Kedai -->
                            <div>
                                <label class="block font-bold text-[#1F1510] mb-1.5">Metode Pengambilan di Kedai</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <button type="button" wire:click="$set('metode_ambil', 'counter')" class="p-3.5 rounded-xl border text-left flex items-center gap-2.5 transition cursor-pointer <?php echo e($metode_ambil === 'counter' ? 'border-[#78533B] bg-[#FAF7F2] ring-1 ring-[#78533B]' : 'border-[#E5DDD2] bg-white'); ?>">
                                        <span class="w-3.5 h-3.5 rounded-full border flex items-center justify-center shrink-0 <?php echo e($metode_ambil === 'counter' ? 'border-[#78533B] bg-[#78533B]' : 'border-[#D1C7BA]'); ?>">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($metode_ambil === 'counter'): ?> <span class="w-1 h-1 rounded-full bg-white"></span> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </span>
                                        <div>
                                            <p class="font-bold text-[#1F1510]">Ambil di Counter Pick-Up</p>
                                            <p class="text-[11px] text-[#786E65]">Sebut nomor pesanan pada barista</p>
                                        </div>
                                    </button>
                                    <button type="button" wire:click="$set('metode_ambil', 'curbside')" class="p-3.5 rounded-xl border text-left flex items-center gap-2.5 transition cursor-pointer <?php echo e($metode_ambil === 'curbside' ? 'border-[#78533B] bg-[#FAF7F2] ring-1 ring-[#78533B]' : 'border-[#E5DDD2] bg-white'); ?>">
                                        <span class="w-3.5 h-3.5 rounded-full border flex items-center justify-center shrink-0 <?php echo e($metode_ambil === 'curbside' ? 'border-[#78533B] bg-[#78533B]' : 'border-[#D1C7BA]'); ?>">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($metode_ambil === 'curbside'): ?> <span class="w-1 h-1 rounded-full bg-white"></span> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </span>
                                        <div>
                                            <p class="font-bold text-[#1F1510]">Curbside Pick-Up</p>
                                            <p class="text-[11px] text-[#786E65]">Diantar barista ke pelataran/kendaraan</p>
                                        </div>
                                    </button>
                                </div>
                            </div>

                            <!-- Inisiatif Slow Living & Ramah Lingkungan (Matches Checkout Pick-Up PDF) -->
                            <div class="rounded-2xl bg-[#FAF6F0] border border-[#EAE2D7] p-4 space-y-3">
                                <p class="font-bold text-xs text-[#1F1510]">Inisiatif Slow Living &amp; Ramah Lingkungan</p>
                                <label class="flex items-start gap-2.5 cursor-pointer">
                                    <input type="checkbox" wire:model="bawa_tumbler" class="mt-0.5 rounded border-[#D1C7BA] text-[#78533B] focus:ring-[#78533B]">
                                    <div>
                                        <span class="font-bold text-[#1F1510]">Bawa Tumbler Sendiri</span>
                                        <span class="ml-1.5 text-[10px] font-bold text-[#78533B] bg-white px-2 py-0.5 rounded-full border border-[#EAE2D7]">+50 Poin Sembada</span>
                                        <p class="text-[11px] text-[#786E65]">Serahkan tumbler bersih Anda kepada barista saat tiba di pick-up counter.</p>
                                    </div>
                                </label>
                                <label class="flex items-start gap-2.5 cursor-pointer">
                                    <input type="checkbox" wire:model="perlu_paper_bag" class="mt-0.5 rounded border-[#D1C7BA] text-[#78533B] focus:ring-[#78533B]">
                                    <div>
                                        <span class="font-bold text-[#1F1510]">Perlu Paper Bag Daur Ulang</span>
                                        <p class="text-[11px] text-[#786E65]">Dibuat dari 100% serat daur ulang unbleached kraft.</p>
                                    </div>
                                </label>
                                <label class="flex items-start gap-2.5 cursor-pointer">
                                    <input type="checkbox" wire:model="tanpa_sedotan" class="mt-0.5 rounded border-[#D1C7BA] text-[#78533B] focus:ring-[#78533B]">
                                    <div>
                                        <span class="font-bold text-[#1F1510]">Tanpa Sedotan Plastik / Cutlery Sekali Pakai</span>
                                        <p class="text-[11px] text-[#786E65]">Dukung gerakan minim sampah harian kedai Sembada.</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </section>
                <?php else: ?>
                    <!-- Delivery Section (Compact & Clean; New Address opens in Pop-up Modal) -->
                    <section class="space-y-4">
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-base font-extrabold text-[#1F1510]">Alamat Pengiriman</h2>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($daftarAlamat->isNotEmpty()): ?>
                                    <button type="button" wire:click="bukaModalAlamatBaru" class="text-[11px] font-bold text-[#78533B] hover:underline cursor-pointer">
                                        + Gunakan Alamat Baru
                                    </button>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php else: ?>
                                <a href="<?php echo e(route('masuk')); ?>" class="text-[11px] font-bold text-[#78533B] hover:underline flex items-center gap-1">
                                    <span>Punya akun? Pilih dari Alamat Tersimpan</span>
                                    <span>&rarr;</span>
                                </a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($daftarAlamat->isNotEmpty()): ?>
                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-[#1F1510]">Pilih Alamat Tersimpan</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $daftarAlamat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $al): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <button
                                            type="button"
                                            wire:click="pilihAlamat('<?php echo e($al->id); ?>')"
                                            class="p-3.5 rounded-xl border text-left transition cursor-pointer <?php echo e($alamat_id === $al->id ? 'border-[#78533B] bg-[#FAF7F2] ring-1 ring-[#78533B]' : 'border-[#EAE2D7] hover:border-[#8C5A3C]'); ?>"
                                        >
                                            <div class="flex items-center justify-between mb-1">
                                                <span class="font-bold text-[#1F1510]"><?php echo e($al->label); ?></span>
                                                <span class="text-[10px] text-[#78533B] font-semibold"><?php echo e($al->estimasi_jarak_km); ?> km</span>
                                            </div>
                                            <p class="text-[11px] text-[#786E65] line-clamp-2"><?php echo e($al->alamat_lengkap); ?></p>
                                        </button>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($alamat_id === null): ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(trim($alamat_manual) !== ''): ?>
                                <div class="rounded-2xl border border-[#78533B] bg-[#FAF7F2] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                                    <div class="space-y-1 min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="px-2.5 py-0.5 rounded-full bg-[#221812] text-white text-[10px] font-bold uppercase tracking-wider">
                                                <?php echo e($label_alamat_baru ?: 'Alamat Baru'); ?>

                                            </span>
                                            <span class="text-[11px] font-bold text-[#78533B]"><?php echo e($jarak_km); ?> km</span>
                                        </div>
                                        <p class="font-semibold text-[#1F1510] leading-snug"><?php echo e($alamat_manual); ?></p>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kecamatan || $kota_kabupaten || $kode_pos): ?>
                                            <p class="text-[11px] text-[#786E65]">
                                                <?php echo e(collect([$kecamatan ? 'Kec. ' . $kecamatan : null, $kota_kabupaten, $kode_pos])->filter()->implode(', ')); ?>

                                            </p>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($patokan): ?>
                                            <p class="text-[11px] text-[#786E65] italic">Patokan: <?php echo e($patokan); ?></p>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <button
                                        type="button"
                                        wire:click="bukaModalAlamatBaru(false)"
                                        class="shrink-0 px-3.5 py-2 rounded-xl bg-white border border-[#DFD5C8] hover:border-[#78533B] text-[11px] font-bold text-[#1F1510] transition cursor-pointer"
                                    >
                                        Ubah Lokasi / Peta
                                    </button>
                                </div>
                            <?php else: ?>
                                <div class="rounded-2xl border border-dashed border-[#D6CDC2] bg-[#FAF7F2]/60 p-5 text-center space-y-2.5">
                                    <p class="text-xs text-[#6E6257]">Tentukan titik antar di Google Maps dan lengkapi detail alamat pengiriman Anda.</p>
                                    <button
                                        type="button"
                                        wire:click="bukaModalAlamatBaru"
                                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#221812] hover:bg-[#78533B] text-white text-xs font-bold transition shadow-sm cursor-pointer"
                                    >
                                        <span>📍 Pilih Lokasi di Google Maps &amp; Isi Alamat</span>
                                    </button>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['alamat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-[11px] text-rose-600 font-semibold"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <!-- Real Interactive Map for Delivery Pinpoint (Google Maps) -->
                        <div
                            wire:ignore
                            x-data="{
                                petaAntar: null,
                                markerKedai: null,
                                markerTujuan: null,
                                garisRute: null,
                                activeTileLayer: null,
                                modeLayer: 'google_jalan',
                                latKedai: -6.278550,
                                lngKedai: 106.862420,
                                latTujuan: <?php echo \Illuminate\Support\Js::from($titik_lat ?? -6.278550)->toHtml() ?>,
                                lngTujuan: <?php echo \Illuminate\Support\Js::from($titik_lng ?? 106.862420)->toHtml() ?>,
                                jarakKm: <?php echo \Illuminate\Support\Js::from($jarak_km ?? 2.5)->toHtml() ?>,
                                sedangGps: false,
                                statusPeta: 'Geser pin atau klik peta Google untuk menentukan titik antar presisi.',

                                hitungJarak(lat1, lon1, lat2, lon2) {
                                    const R = 6371;
                                    const dLat = (lat2 - lat1) * Math.PI / 180;
                                    const dLon = (lon2 - lon1) * Math.PI / 180;
                                    const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                                              Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                                              Math.sin(dLon/2) * Math.sin(dLon/2);
                                    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
                                    const jarakGarisLurus = R * c;
                                    return Math.max(0.5, Number((jarakGarisLurus * 1.25).toFixed(1)));
                                },

                                initPeta() {
                                    if (!window.L || !this.$refs.petaEl || this.petaAntar) return;

                                    this.petaAntar = L.map(this.$refs.petaEl, {
                                        center: [this.latTujuan, this.lngTujuan],
                                        zoom: 14,
                                        zoomControl: false,
                                        scrollWheelZoom: true
                                    });

                                    this.pasangTile(this.modeLayer);

                                    const iconKedai = L.divIcon({
                                        className: 'pin-kedai',
                                        html: `<div class='relative flex items-center justify-center' title='Kedai SEMBADA (Titik Berangkat)'>
                                            <div class='w-8 h-8 rounded-full bg-[#1F1510] text-amber-300 border-2 border-white flex items-center justify-center shadow-lg font-bold text-xs'>☕</div>
                                        </div>`,
                                        iconSize: [32, 32],
                                        iconAnchor: [16, 16]
                                    });
                                    this.markerKedai = L.marker([this.latKedai, this.lngKedai], { icon: iconKedai })
                                        .addTo(this.petaAntar)
                                        .bindPopup('<b>Kedai SEMBADA (Kramat Jati)</b><br><span class=\'text-[11px]\'>Titik awal pengantaran pesanan</span>');

                                    const iconTujuan = L.divIcon({
                                        className: 'pin-tujuan',
                                        html: `<div class='relative flex items-center justify-center cursor-grab active:cursor-grabbing' title='Geser pin untuk sesuaikan'>
                                            <div class='absolute w-9 h-9 rounded-full bg-emerald-500/25 animate-ping'></div>
                                            <div class='w-9 h-9 rounded-full bg-[#78533B] text-white border-2 border-white flex items-center justify-center shadow-2xl font-bold text-xs'>📍</div>
                                        </div>`,
                                        iconSize: [36, 36],
                                        iconAnchor: [18, 18]
                                    });

                                    this.markerTujuan = L.marker([this.latTujuan, this.lngTujuan], {
                                        icon: iconTujuan,
                                        draggable: true
                                    }).addTo(this.petaAntar);

                                    this.gambarRute();

                                    this.petaAntar.on('click', (e) => {
                                        this.ubahTitik(e.latlng.lat, e.latlng.lng);
                                    });

                                    this.markerTujuan.on('dragend', (e) => {
                                        const pos = e.target.getLatLng();
                                        this.ubahTitik(pos.lat, pos.lng);
                                    });

                                    setTimeout(() => {
                                        if (this.petaAntar) this.petaAntar.invalidateSize();
                                    }, 350);
                                },

                                pasangTile(mode) {
                                    if (!this.petaAntar) return;
                                    if (this.activeTileLayer) {
                                        this.petaAntar.removeLayer(this.activeTileLayer);
                                    }

                                    if (mode === 'google_satelit') {
                                        this.activeTileLayer = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
                                            attribution: '&copy; Google Maps Satelit',
                                            maxZoom: 20,
                                            subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
                                        }).addTo(this.petaAntar);
                                    } else {
                                        this.activeTileLayer = L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
                                            attribution: '&copy; Google Maps',
                                            maxZoom: 20,
                                            subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
                                        }).addTo(this.petaAntar);
                                    }
                                },

                                gantiLayer(mode) {
                                    this.modeLayer = mode;
                                    this.pasangTile(mode);
                                },

                                sinkronkanPin(lat, lng, jarak) {
                                    if (!this.petaAntar || !this.markerTujuan) return;
                                    this.latTujuan = lat;
                                    this.lngTujuan = lng;
                                    this.jarakKm = jarak;
                                    this.markerTujuan.setLatLng([lat, lng]);
                                    this.gambarRute();
                                    this.petaAntar.flyTo([lat, lng], 15, { duration: 0.8 });
                                    this.statusPeta = `📍 Titik antar terpilih (~${this.jarakKm} km dari Kedai).`;
                                },

                                ubahTitik(lat, lng) {
                                    this.latTujuan = lat;
                                    this.lngTujuan = lng;
                                    this.markerTujuan.setLatLng([lat, lng]);
                                    this.jarakKm = this.hitungJarak(this.latKedai, this.lngKedai, lat, lng);
                                    this.gambarRute();
                                    this.statusPeta = `📍 Titik antar dipilih (${this.jarakKm} km dari Kedai). Memperbarui alamat...`;

                                    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`)
                                        .then(res => res.json())
                                        .then(data => {
                                            const addr = data.address || {};
                                            const jalan = [addr.road, addr.house_number].filter(Boolean).join(' ') || data.display_name || '';
                                            const kecamatan = addr.suburb || addr.city_district || addr.village || addr.town || '';
                                            const kota = addr.city || addr.county || addr.state_district || addr.state || '';
                                            const kodePos = addr.postcode || '';
                                            this.statusPeta = `📍 Lokasi: ${data.name || addr.road || 'Terpilih'} (~${this.jarakKm} km dari Kedai).`;
                                            $wire.updateTitikLokasi(lat, lng, this.jarakKm, jalan || data.display_name || '', kecamatan, kota, kodePos);
                                        })
                                        .catch(() => {
                                            this.statusPeta = `📍 Titik antar disematkan (~${this.jarakKm} km dari Kedai).`;
                                            $wire.updateTitikLokasi(lat, lng, this.jarakKm, '', '', '', '');
                                        });
                                },

                                gambarRute() {
                                    if (this.garisRute) {
                                        this.petaAntar.removeLayer(this.garisRute);
                                    }
                                    this.garisRute = L.polyline([
                                        [this.latKedai, this.lngKedai],
                                        [this.latTujuan, this.lngTujuan]
                                    ], {
                                        color: '#78533B',
                                        weight: 3.5,
                                        dashArray: '6, 8',
                                        opacity: 0.9
                                    }).addTo(this.petaAntar);
                                },

                                deteksiGps() {
                                    if (!navigator.geolocation) {
                                        alert('Perangkat atau peramban Anda tidak mendukung deteksi lokasi GPS.');
                                        return;
                                    }
                                    this.sedangGps = true;
                                    this.statusPeta = 'Mencari sinyal GPS perangkat Anda...';

                                    navigator.geolocation.getCurrentPosition(
                                        (pos) => {
                                            this.sedangGps = false;
                                            const lat = pos.coords.latitude;
                                            const lng = pos.coords.longitude;
                                            this.ubahTitik(lat, lng);
                                            if (this.petaAntar) {
                                                this.petaAntar.flyTo([lat, lng], 16, { duration: 1.2 });
                                            }
                                        },
                                        () => {
                                            this.sedangGps = false;
                                            this.statusPeta = 'Tidak dapat mengakses GPS. Silakan geser atau klik langsung pada peta.';
                                        },
                                        { enableHighAccuracy: true, timeout: 8000 }
                                    );
                                }
                            }"
                            @sync-peta-checkout.window="sinkronkanPin($event.detail.lat, $event.detail.lng, $event.detail.jarak)"
                            x-init="$nextTick(() => initPeta())"
                            class="rounded-2xl border border-[#EAE2D7] bg-[#FFFDFA] p-4 sm:p-5 space-y-3.5 shadow-sm"
                        >
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        <h3 class="font-bold text-xs text-[#1F1510]">Titik Antar Google Maps Presisi</h3>
                                    </div>
                                    <p class="text-[11px] text-[#786E65] mt-0.5" x-text="statusPeta"></p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="flex items-center gap-1 bg-[#FAF7F2] p-0.5 rounded-xl border border-[#EAE2D7] text-[10px] font-bold">
                                        <button
                                            type="button"
                                            @click="gantiLayer('google_jalan')"
                                            :class="modeLayer === 'google_jalan' ? 'bg-[#78533B] text-white shadow-xs' : 'text-[#786E65] hover:text-[#1F1510]'"
                                            class="px-2.5 py-1 rounded-lg transition cursor-pointer"
                                        >
                                            🗺️ Jalan
                                        </button>
                                        <button
                                            type="button"
                                            @click="gantiLayer('google_satelit')"
                                            :class="modeLayer === 'google_satelit' ? 'bg-[#78533B] text-white shadow-xs' : 'text-[#786E65] hover:text-[#1F1510]'"
                                            class="px-2.5 py-1 rounded-lg transition cursor-pointer"
                                        >
                                            🛰️ Satelit
                                        </button>
                                    </div>

                                    <button
                                        type="button"
                                        @click="deteksiGps()"
                                        :disabled="sedangGps"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white hover:bg-[#FAF7F2] border border-[#E5DDD2] text-[11px] font-bold text-[#1F1510] shadow-sm transition cursor-pointer"
                                    >
                                        <svg class="w-3.5 h-3.5 text-[#8C5A3C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        <span x-text="sedangGps ? 'Mencari GPS...' : '📍 Lokasi Saya (GPS)'"></span>
                                    </button>
                                </div>
                            </div>

                            <!-- Peta Element Container -->
                            <div class="relative z-0 isolate rounded-xl overflow-hidden border border-[#EAE2D7] h-64 sm:h-72 bg-[#EBE7DE]">
                                <div x-ref="petaEl" class="w-full h-full"></div>

                                <div class="absolute bottom-3 left-3 z-[400] bg-white/95 backdrop-blur-sm px-3 py-1.5 rounded-xl border border-[#EAE2D7] shadow-md flex items-center gap-2 text-[11px]">
                                    <span class="font-bold text-[#1F1510]">Jarak Antar:</span>
                                    <span class="font-mono font-bold text-[#8C5A3C]" x-text="jarakKm + ' km'"></span>
                                    <span class="text-[#A09383]">|</span>
                                    <span class="text-[#786E65]">Estimasi: <strong class="text-[#1F1510]" x-text="Math.round(jarakKm * 4 + 10) + ' menit'"></strong></span>
                                </div>

                                <div class="absolute bottom-3 right-3 z-[400] flex flex-col gap-1">
                                    <button type="button" @click="petaAntar && petaAntar.zoomIn()" aria-label="Zoom In" class="w-7 h-7 bg-white hover:bg-[#FAF7F2] rounded-lg border border-[#EAE2D7] text-xs font-bold text-[#1F140E] shadow-sm flex items-center justify-center cursor-pointer">+</button>
                                    <button type="button" @click="petaAntar && petaAntar.zoomOut()" aria-label="Zoom Out" class="w-7 h-7 bg-white hover:bg-[#FAF7F2] rounded-lg border border-[#EAE2D7] text-xs font-bold text-[#1F140E] shadow-sm flex items-center justify-center cursor-pointer">-</button>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div class="sm:col-span-2">
                                <label class="block font-bold text-[#1F1510] mb-1.5">Nama Lengkap *</label>
                                <input type="text" wire:model="nama_pemesan" required placeholder="Contoh: Rian Anggoro" class="w-full rounded-xl border border-[#E5DDD2] bg-[#FAF7F2]/60 focus:bg-white px-3.5 py-2.5 text-xs text-[#1F1510] focus:border-[#78533B] focus:outline-none">
                            </div>

                            <div class="sm:col-span-2" x-data="{ ubahNomor: false }">
                                <label class="block font-bold text-[#1F1510] mb-1.5">Nomor Telepon / WhatsApp *</label>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($telepon_pemesan)): ?>
                                    <div x-show="!ubahNomor" class="flex items-center justify-between p-2.5 rounded-xl border border-[#E5DDD2] bg-[#FAF7F2]/60">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                            <span class="font-mono font-bold text-xs text-[#1F1510]"><?php echo e($telepon_pemesan); ?></span>
                                        </div>
                                        <button type="button" @click="ubahNomor = true" class="text-[11px] font-bold text-[#78533B] hover:underline cursor-pointer">Ubah</button>
                                    </div>
                                    <div x-show="ubahNomor" class="space-y-1">
                                        <input type="tel" wire:model.live="telepon_pemesan" placeholder="Contoh: 081234567890" class="w-full rounded-xl border border-[#E5DDD2] bg-[#FAF7F2]/60 focus:bg-white px-3.5 py-2.5 text-xs text-[#1F1510] focus:border-[#78533B] focus:outline-none">
                                    </div>
                                <?php else: ?>
                                    <input type="tel" wire:model.live="telepon_pemesan" required placeholder="Contoh: 081234567890" class="w-full rounded-xl border border-[#E5DDD2] bg-[#FAF7F2]/60 focus:bg-white px-3.5 py-2.5 text-xs text-[#1F1510] focus:border-[#78533B] focus:outline-none">
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                    </section>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <!-- 3. Metode Pembayaran Cepat (Matches All 3 Checkout PDFs) -->
                <section class="rounded-2xl border border-[#EAE2D7] bg-white p-5 sm:p-6 space-y-4">
                    <div>
                        <h2 class="text-base font-extrabold text-[#1F1510]">Metode Pembayaran Cepat</h2>
                        <p class="text-xs text-[#786E65] mt-0.5">Pilih pembayaran tanpa sentuh atau selesaikan di kasir bar.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <!-- QRIS -->
                        <div
                            role="button"
                            tabindex="0"
                            wire:click="$set('metode_bayar', 'qris')"
                            class="p-4 rounded-xl border text-left transition flex flex-col justify-between cursor-pointer <?php echo e($metode_bayar === 'qris' ? 'border-[#78533B] bg-[#FAF7F2] ring-1 ring-[#78533B]' : 'border-[#EAE2D7] bg-white hover:border-[#8C5A3C]'); ?>"
                        >
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="font-bold text-xs text-[#1F1510]">QRIS / E-Wallet</span>
                                    <span class="w-4 h-4 rounded-full border flex items-center justify-center <?php echo e($metode_bayar === 'qris' ? 'border-[#78533B] bg-[#78533B]' : 'border-[#D1C7BA]'); ?>">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($metode_bayar === 'qris'): ?> <span class="w-1.5 h-1.5 rounded-full bg-white"></span> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </span>
                                </div>
                                <p class="text-[11px] text-[#786E65] leading-relaxed">GoPay, OVO, ShopeePay, AstraPay, BCA QR.</p>
                            </div>
                            <div class="pt-3 mt-3 border-t border-[#F2ECE3] flex items-center gap-1.5">
                                <span class="px-1.5 py-0.5 rounded bg-[#EAE2D7] text-[#1F1510] text-[9px] font-extrabold uppercase">Instan</span>
                                <span class="text-[10px] font-semibold text-[#786E65]">Bebas Biaya Admin</span>
                            </div>
                        </div>

                        <!-- Transfer Bank VA -->
                        <div
                            role="button"
                            tabindex="0"
                            wire:click="$set('metode_bayar', 'va_bca')"
                            class="p-4 rounded-xl border text-left transition flex flex-col justify-between cursor-pointer <?php echo e(str_starts_with($metode_bayar, 'va_') ? 'border-[#78533B] bg-[#FAF7F2] ring-1 ring-[#78533B]' : 'border-[#EAE2D7] bg-white hover:border-[#8C5A3C]'); ?>"
                        >
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="font-bold text-xs text-[#1F1510]">Transfer Bank</span>
                                    <span class="w-4 h-4 rounded-full border flex items-center justify-center <?php echo e(str_starts_with($metode_bayar, 'va_') ? 'border-[#78533B] bg-[#78533B]' : 'border-[#D1C7BA]'); ?>">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(str_starts_with($metode_bayar, 'va_')): ?> <span class="w-1.5 h-1.5 rounded-full bg-white"></span> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </span>
                                </div>
                                <p class="text-[11px] text-[#786E65] leading-relaxed">BCA, Mandiri, BNI, BRI (Virtual Account Otomatis).</p>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(str_starts_with($metode_bayar, 'va_')): ?>
                                <div class="pt-3 mt-2 flex flex-wrap gap-1.5" onclick="event.stopPropagation()">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['va_bca' => 'BCA', 'va_mandiri' => 'Mandiri', 'va_bni' => 'BNI', 'va_bri' => 'BRI']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vaKey => $vaLbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <button type="button" wire:click.stop="$set('metode_bayar', '<?php echo e($vaKey); ?>')" class="px-2 py-0.5 rounded text-[10px] font-bold border cursor-pointer <?php echo e($metode_bayar === $vaKey ? 'bg-[#78533B] text-white border-[#78533B]' : 'bg-white text-[#4A423B] border-[#EAE2D7]'); ?>"><?php echo e($vaLbl); ?></button>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <!-- Bayar di Kasir -->
                        <div
                            role="button"
                            tabindex="0"
                            <?php if($jenis_layanan !== 'delivery'): ?> wire:click="$set('metode_bayar', 'bayar_di_kasir')" <?php endif; ?>
                            class="p-4 rounded-xl border text-left transition flex flex-col justify-between <?php echo e($jenis_layanan === 'delivery' ? 'opacity-45 cursor-not-allowed border-[#EAE2D7] bg-stone-50' : 'cursor-pointer ' . ($metode_bayar === 'bayar_di_kasir' ? 'border-[#78533B] bg-[#FAF7F2] ring-1 ring-[#78533B]' : 'border-[#EAE2D7] bg-white hover:border-[#8C5A3C]')); ?>"
                        >
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="font-bold text-xs text-[#1F1510]">Bayar di Kasir</span>
                                    <span class="w-4 h-4 rounded-full border flex items-center justify-center <?php echo e($metode_bayar === 'bayar_di_kasir' ? 'border-[#78533B] bg-[#78533B]' : 'border-[#D1C7BA]'); ?>">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($metode_bayar === 'bayar_di_kasir'): ?> <span class="w-1.5 h-1.5 rounded-full bg-white"></span> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </span>
                                </div>
                                <p class="text-[11px] text-[#786E65] leading-relaxed">Tunai atau Kartu Debit / Kredit saat selesai santap.</p>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jenis_layanan === 'delivery'): ?>
                                <span class="text-[10px] text-rose-600 font-semibold mt-2">Tidak tersedia untuk Delivery</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        <!-- Right Order Summary Sidebar -->
        <aside class="lg:col-span-4 bg-white rounded-3xl border border-[#EAE2D7] p-6 shadow-[0_4px_20px_rgba(31,20,14,0.03)] space-y-5 sticky top-24">
            <div class="flex items-start justify-between pb-3.5 border-b border-[#F2ECE3]">
                <div>
                    <h2 class="text-base font-extrabold text-[#1F1510]">Ringkasan Pesanan</h2>
                    <span class="text-[10px] uppercase font-bold tracking-wider text-[#8C5A3C] block mt-0.5">
                        <?php echo e($jenis_layanan === 'dine_in' ? 'SANTAP DI MEJA (DINE-IN)' : ($jenis_layanan === 'pick_up' ? 'AMBIL DI KEDAI (PICK UP)' : 'DIANTAR KURIR (DELIVERY)')); ?>

                    </span>
                </div>
                <span class="text-xs font-semibold text-[#786E65]"><?php echo e($keranjang->items->sum('qty')); ?> Menu</span>
            </div>

            <!-- Items List with Product Thumbnails -->
            <div class="space-y-3 divide-y divide-[#F5F2EB] max-h-64 overflow-y-auto pr-1 text-xs">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $keranjang->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="pt-3 first:pt-0 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <img src="<?php echo e($it->produk?->urlGambar() ?? asset('assets/images/kopi-arenian.jpg')); ?>" alt="<?php echo e($it->produk?->nama); ?>" class="w-11 h-11 rounded-xl object-cover shrink-0 border border-[#EAE2D7]">
                            <div class="min-w-0">
                                <h4 class="font-bold text-[#1F1510] truncate"><?php echo e($it->produk?->nama); ?></h4>
                                <p class="text-[11px] text-[#8C7A6B]">Qty: <?php echo e($it->qty); ?></p>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($it->opsi_kustom)): ?>
                                    <p class="text-[10px] text-[#786E65] truncate"><?php echo e(collect($it->opsi_kustom)->filter()->implode(' • ')); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                        <span class="font-bold text-[#1F1510] whitespace-nowrap"><?php echo e(format_rupiah($it->subtotal())); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Voucher Input + Gunakan Button -->
            <div class="pt-3 border-t border-[#F2ECE3] space-y-2">
                <label class="block text-[11px] font-bold text-[#1F1510]">Kode Voucher / Kartu Member</label>
                <div class="flex items-center gap-2">
                    <input type="text" wire:model="kode_voucher" placeholder="NGOPIBARENG20" class="flex-1 rounded-xl border border-[#E5DDD2] bg-[#FAF7F2]/60 px-3 py-2 text-xs uppercase font-mono font-bold text-[#1F1510] focus:border-[#78533B] focus:outline-none">
                    <button type="button" wire:click="terapkanVoucher" class="px-4 py-2 rounded-xl bg-[#78533B] hover:bg-[#5E3E2A] text-white text-xs font-bold transition shrink-0 cursor-pointer">
                        Gunakan
                    </button>
                </div>
                <div class="flex items-center flex-wrap gap-1.5 pt-0.5 text-[10px]">
                    <span class="text-[#8C7A6B]">Promo aktif:</span>
                    <button type="button" wire:click="pakaiKodeCepat('NGOPIBARENG20')" class="px-2 py-0.5 rounded-full bg-[#FAF7F2] hover:bg-[#EFE7DB] border border-[#E5DDD2] font-mono font-bold text-[#78533B] transition cursor-pointer">NGOPIBARENG20</button>
                    <button type="button" wire:click="pakaiKodeCepat('SEMBADAHEMAT')" class="px-2 py-0.5 rounded-full bg-[#FAF7F2] hover:bg-[#EFE7DB] border border-[#E5DDD2] font-mono font-bold text-[#78533B] transition cursor-pointer">SEMBADAHEMAT</button>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesan_voucher): ?>
                    <p class="text-[11px] font-semibold <?php echo e($voucher_sukses ? 'text-emerald-700' : 'text-rose-600'); ?>">
                        <?php echo e($pesan_voucher); ?>

                    </p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Breakdown Ledger -->
            <div class="space-y-2 text-xs pt-3 border-t border-[#F2ECE3]">
                <div class="flex items-center justify-between text-[#786E65]">
                    <span>Subtotal</span>
                    <span class="font-semibold text-[#1F1510]"><?php echo e(format_rupiah($rincian['subtotal'] ?? 0)); ?></span>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($rincian['biaya_layanan'] ?? 0) > 0): ?>
                    <div class="flex items-center justify-between text-[#786E65]">
                        <span>Biaya Layanan</span>
                        <span class="font-semibold text-[#1F1510]"><?php echo e(format_rupiah($rincian['biaya_layanan'])); ?></span>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="flex items-center justify-between text-[#786E65]">
                    <span>Pajak Restoran</span>
                    <span class="font-semibold text-[#1F1510]"><?php echo e(format_rupiah($rincian['pajak'] ?? 0)); ?></span>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($rincian['biaya_pengiriman'] ?? 0) > 0): ?>
                    <div class="flex items-center justify-between text-[#786E65]">
                        <span>Ongkos Kirim</span>
                        <span class="font-semibold text-[#1F1510]"><?php echo e(format_rupiah($rincian['biaya_pengiriman'])); ?></span>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($rincian['diskon'] ?? 0) > 0): ?>
                    <div class="flex items-center justify-between text-emerald-700 font-semibold">
                        <span>Diskon Voucher</span>
                        <span>-<?php echo e(format_rupiah($rincian['diskon'])); ?></span>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="pt-3 border-t border-[#F2ECE3] flex items-center justify-between font-extrabold text-sm text-[#1F1510]">
                    <span>Total Pembayaran</span>
                    <span class="text-lg text-[#78533B]"><?php echo e(format_rupiah($rincian['total_akhir'] ?? 0)); ?></span>
                </div>
            </div>

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="w-full text-center rounded-full bg-[#78533B] hover:bg-[#5E3E2A] text-white py-3.5 text-xs font-bold tracking-wide transition shadow-md flex items-center justify-center gap-2 disabled:opacity-60 cursor-pointer"
            >
                <span wire:loading.remove wire:target="buatPesananSekarang">Lanjut ke Pembayaran &rarr;</span>
                <span wire:loading wire:target="buatPesananSekarang">Memproses Pesanan...</span>
            </button>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                <div class="rounded-xl bg-[#FAF6F0] border border-[#EAE2D7] p-3 text-center">
                    <p class="text-[11px] text-[#786E65]">
                        🎁 Estimasi reward transaksi ini: <strong class="text-[#78533B]">+<?php echo e(max(10, (int) round(($rincian['subtotal'] ?? 0) / 10000) * 5)); ?> Poin Member</strong>
                    </p>
                </div>
            <?php else: ?>
                <div class="rounded-xl bg-amber-50/70 border border-amber-200/60 p-3 text-center space-y-1">
                    <p class="text-[11px] text-[#8C5A3C]">
                        💡 <strong>Mode Tamu Aktif:</strong> Poin pesanan dapat disimpan jika Anda membuat akun dengan nomor HP yang sama.
                    </p>
                    <div class="flex items-center justify-center gap-2 pt-0.5 text-[10px]">
                        <a href="<?php echo e(route('masuk')); ?>" class="font-bold underline text-[#78533B]">Masuk</a>
                        <span>&bull;</span>
                        <a href="<?php echo e(route('daftar')); ?>" class="font-bold underline text-[#78533B]">Daftar Member</a>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </aside>
    </form>

    <!-- POP-UP MODAL: GOJEK-STYLE ALAMAT BARU & GOOGLE MAPS -->
    <div
        x-data="{ modalTerbuka: <?php if ((object) ('modal_alamat_baru') instanceof \Livewire\WireDirective) : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('modal_alamat_baru'->value()); ?>')<?php echo e('modal_alamat_baru'->hasModifier('live') ? '.live' : ''); ?><?php else : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('modal_alamat_baru'); ?>')<?php endif; ?> }"
        x-show="modalTerbuka"
        x-cloak
        @keydown.escape.window="if (modalTerbuka) $wire.tutupModalAlamatBaru()"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-[120] flex items-center justify-center p-3 sm:p-6 bg-[#140D08]/70 backdrop-blur-sm"
    >
        <!-- Backdrop -->
        <div class="absolute inset-0" @click="$wire.tutupModalAlamatBaru()"></div>

        <!-- Modal Card -->
        <div
            x-show="modalTerbuka"
            x-transition:enter="transition ease-out duration-200 transform"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150 transform"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-2"
            class="relative z-10 w-full max-w-2xl bg-white rounded-3xl border border-[#EAE2D7] shadow-2xl max-h-[92vh] flex flex-col overflow-hidden"
        >
            <!-- Sticky Header -->
            <div class="px-5 sm:px-7 py-4 border-b border-[#EFEAE2] bg-[#FAF7F2] flex items-center justify-between gap-3 shrink-0">
                <div>
                    <h3 class="font-serif text-lg sm:text-xl font-bold text-[#1F1510]">Tambah Alamat Pengiriman Baru</h3>
                    <p class="text-[11px] text-[#786E65] mt-0.5">Cari titik di Google Maps lalu lengkapi detail alamat satu per satu.</p>
                </div>
                <button
                    type="button"
                    wire:click="tutupModalAlamatBaru"
                    class="w-8 h-8 rounded-full bg-white border border-[#E5DDD2] hover:bg-[#EFEAE2] text-[#1F1510] flex items-center justify-center font-bold transition cursor-pointer shrink-0"
                    title="Tutup [Esc]"
                >
                    &times;
                </button>
            </div>

            <!-- Scrollable Body -->
            <div class="p-5 sm:p-6 overflow-y-auto space-y-5 text-xs">
                <!-- Interactive Google Maps + Search Bar -->
                <div
                    wire:ignore
                    x-data="{
                        petaAntar: null,
                        markerKedai: null,
                        markerTujuan: null,
                        garisRute: null,
                        activeTileLayer: null,
                        modeLayer: 'google_jalan',
                        latKedai: -6.278550,
                        lngKedai: 106.862420,
                        latTujuan: <?php echo \Illuminate\Support\Js::from($titik_lat ?? -6.278550)->toHtml() ?>,
                        lngTujuan: <?php echo \Illuminate\Support\Js::from($titik_lng ?? 106.862420)->toHtml() ?>,
                        jarakKm: <?php echo \Illuminate\Support\Js::from($jarak_km ?? 2.5)->toHtml() ?>,
                        sedangGps: false,
                        kataCariLokasi: '',
                        sedangCariLokasi: false,
                        hasilCariLokasi: [],
                        statusPeta: 'Cari alamat, geser pin, atau klik peta Google untuk menentukan titik antar.',

                        cariAlamatPeta() {
                            const q = this.kataCariLokasi.trim();
                            if (q.length < 3) {
                                this.hasilCariLokasi = [];
                                return;
                            }
                            this.sedangCariLokasi = true;
                            fetch(`https://nominatim.openstreetmap.org/search?format=json&countrycodes=id&addressdetails=1&limit=5&q=${encodeURIComponent(q)}`)
                                .then(res => res.json())
                                .then(list => {
                                    this.hasilCariLokasi = Array.isArray(list) ? list : [];
                                })
                                .catch(() => {
                                    this.hasilCariLokasi = [];
                                })
                                .finally(() => {
                                    this.sedangCariLokasi = false;
                                });
                        },

                        pilihHasilCari(item) {
                            const lat = parseFloat(item.lat);
                            const lng = parseFloat(item.lon);
                            this.hasilCariLokasi = [];
                            this.kataCariLokasi = item.display_name || '';
                            if (!isNaN(lat) && !isNaN(lng)) {
                                this.ubahTitik(lat, lng);
                                if (this.petaAntar) {
                                    this.petaAntar.flyTo([lat, lng], 16, { duration: 0.9 });
                                }
                            }
                        },

                        hitungJarak(lat1, lon1, lat2, lon2) {
                            const R = 6371;
                            const dLat = (lat2 - lat1) * Math.PI / 180;
                            const dLon = (lon2 - lon1) * Math.PI / 180;
                            const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                                      Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                                      Math.sin(dLon/2) * Math.sin(dLon/2);
                            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
                            const jarakGarisLurus = R * c;
                            return Math.max(0.5, Number((jarakGarisLurus * 1.25).toFixed(1)));
                        },

                        initPeta() {
                            if (!window.L || !this.$refs.petaModalEl) return;
                            if (this.petaAntar) {
                                setTimeout(() => {
                                    this.petaAntar.invalidateSize();
                                }, 180);
                                return;
                            }

                            this.petaAntar = L.map(this.$refs.petaModalEl, {
                                center: [this.latTujuan, this.lngTujuan],
                                zoom: 14,
                                zoomControl: false,
                                scrollWheelZoom: true
                            });

                            this.pasangTile(this.modeLayer);

                            const iconKedai = L.divIcon({
                                className: 'pin-kedai',
                                html: `<div class='relative flex items-center justify-center' title='Kedai SEMBADA (Titik Berangkat)'>
                                    <div class='w-8 h-8 rounded-full bg-[#1F1510] text-amber-300 border-2 border-white flex items-center justify-center shadow-lg font-bold text-xs'>☕</div>
                                </div>`,
                                iconSize: [32, 32],
                                iconAnchor: [16, 16]
                            });
                            this.markerKedai = L.marker([this.latKedai, this.lngKedai], { icon: iconKedai })
                                .addTo(this.petaAntar)
                                .bindPopup('<b>Kedai SEMBADA (Kramat Jati)</b><br><span class=\'text-[11px]\'>Titik awal pengantaran</span>');

                            const iconTujuan = L.divIcon({
                                className: 'pin-tujuan',
                                html: `<div class='relative flex items-center justify-center cursor-grab active:cursor-grabbing' title='Geser pin untuk sesuaikan'>
                                    <div class='absolute w-9 h-9 rounded-full bg-emerald-500/25 animate-ping'></div>
                                    <div class='w-9 h-9 rounded-full bg-[#78533B] text-white border-2 border-white flex items-center justify-center shadow-2xl font-bold text-xs'>📍</div>
                                </div>`,
                                iconSize: [36, 36],
                                iconAnchor: [18, 18]
                            });

                            this.markerTujuan = L.marker([this.latTujuan, this.lngTujuan], {
                                icon: iconTujuan,
                                draggable: true
                            }).addTo(this.petaAntar);

                            this.gambarRute();

                            this.petaAntar.on('click', (e) => {
                                this.ubahTitik(e.latlng.lat, e.latlng.lng);
                            });

                            this.markerTujuan.on('dragend', (e) => {
                                const pos = e.target.getLatLng();
                                this.ubahTitik(pos.lat, pos.lng);
                            });

                            setTimeout(() => {
                                if (this.petaAntar) this.petaAntar.invalidateSize();
                            }, 250);
                        },

                        pasangTile(mode) {
                            if (!this.petaAntar) return;
                            if (this.activeTileLayer) {
                                this.petaAntar.removeLayer(this.activeTileLayer);
                            }

                            if (mode === 'google_satelit') {
                                this.activeTileLayer = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
                                    attribution: '&copy; Google Maps Satelit',
                                    maxZoom: 20,
                                    subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
                                }).addTo(this.petaAntar);
                            } else {
                                this.activeTileLayer = L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
                                    attribution: '&copy; Google Maps',
                                    maxZoom: 20,
                                    subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
                                }).addTo(this.petaAntar);
                            }
                        },

                        gantiLayer(mode) {
                            this.modeLayer = mode;
                            this.pasangTile(mode);
                        },

                        ubahTitik(lat, lng) {
                            this.latTujuan = lat;
                            this.lngTujuan = lng;
                            if (this.markerTujuan) {
                                this.markerTujuan.setLatLng([lat, lng]);
                            }
                            this.jarakKm = this.hitungJarak(this.latKedai, this.lngKedai, lat, lng);
                            this.gambarRute();
                            this.statusPeta = `📍 Titik antar dipilih (${this.jarakKm} km dari Kedai). Mengambil alamat...`;

                            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`)
                                .then(res => res.json())
                                .then(data => {
                                    const addr = data.address || {};
                                    const jalan = [addr.road, addr.house_number].filter(Boolean).join(' ') || data.display_name || '';
                                    const kecamatan = addr.suburb || addr.city_district || addr.village || addr.town || '';
                                    const kota = addr.city || addr.county || addr.state_district || addr.state || '';
                                    const kodePos = addr.postcode || '';
                                    this.statusPeta = `📍 Lokasi: ${data.name || addr.road || 'Terpilih'} (~${this.jarakKm} km dari Kedai).`;
                                    $wire.updateTitikLokasi(lat, lng, this.jarakKm, jalan || data.display_name || '', kecamatan, kota, kodePos);
                                })
                                .catch(() => {
                                    this.statusPeta = `📍 Titik antar disematkan (~${this.jarakKm} km dari Kedai).`;
                                    $wire.updateTitikLokasi(lat, lng, this.jarakKm, '', '', '', '');
                                });
                        },

                        gambarRute() {
                            if (!this.petaAntar) return;
                            if (this.garisRute) {
                                this.petaAntar.removeLayer(this.garisRute);
                            }
                            this.garisRute = L.polyline([
                                [this.latKedai, this.lngKedai],
                                [this.latTujuan, this.lngTujuan]
                            ], {
                                color: '#78533B',
                                weight: 3.5,
                                dashArray: '6, 8',
                                opacity: 0.9
                            }).addTo(this.petaAntar);
                        },

                        deteksiGps() {
                            if (!navigator.geolocation) {
                                alert('Perangkat atau peramban Anda tidak mendukung deteksi lokasi GPS.');
                                return;
                            }
                            this.sedangGps = true;
                            this.statusPeta = 'Mencari sinyal GPS perangkat Anda...';

                            navigator.geolocation.getCurrentPosition(
                                (pos) => {
                                    this.sedangGps = false;
                                    const lat = pos.coords.latitude;
                                    const lng = pos.coords.longitude;
                                    this.ubahTitik(lat, lng);
                                    if (this.petaAntar) {
                                        this.petaAntar.flyTo([lat, lng], 16, { duration: 1.0 });
                                    }
                                },
                                () => {
                                    this.sedangGps = false;
                                    this.statusPeta = 'Tidak dapat mengakses GPS. Silakan cari atau klik langsung pada peta.';
                                },
                                { enableHighAccuracy: true, timeout: 8000 }
                            );
                        }
                    }"
                    @buka-peta-modal.window="setTimeout(() => { initPeta(); if ($refs.inputCariPetaModal) $refs.inputCariPetaModal.focus(); }, 180)"
                    x-effect="if (modalTerbuka) { setTimeout(() => initPeta(), 180); }"
                    class="rounded-2xl border border-[#EAE2D7] bg-[#FFFDFA] p-4 space-y-3 shadow-xs"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                <h4 class="font-bold text-xs text-[#1F1510]">Titik Lokasi Google Maps *</h4>
                            </div>
                            <p class="text-[11px] text-[#786E65] mt-0.5" x-text="statusPeta"></p>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="flex items-center gap-1 bg-[#FAF7F2] p-0.5 rounded-xl border border-[#EAE2D7] text-[10px] font-bold">
                                <button
                                    type="button"
                                    @click="gantiLayer('google_jalan')"
                                    :class="modeLayer === 'google_jalan' ? 'bg-[#78533B] text-white shadow-xs' : 'text-[#786E65] hover:text-[#1F1510]'"
                                    class="px-2.5 py-1 rounded-lg transition cursor-pointer"
                                >
                                    🗺️ Jalan
                                </button>
                                <button
                                    type="button"
                                    @click="gantiLayer('google_satelit')"
                                    :class="modeLayer === 'google_satelit' ? 'bg-[#78533B] text-white shadow-xs' : 'text-[#786E65] hover:text-[#1F1510]'"
                                    class="px-2.5 py-1 rounded-lg transition cursor-pointer"
                                >
                                    🛰️ Satelit
                                </button>
                            </div>

                            <button
                                type="button"
                                @click="deteksiGps()"
                                :disabled="sedangGps"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white hover:bg-[#FAF7F2] border border-[#E5DDD2] text-[11px] font-bold text-[#1F1510] shadow-xs transition cursor-pointer"
                            >
                                <span x-text="sedangGps ? 'Mencari GPS...' : '📍 Lokasi Saya (GPS)'"></span>
                            </button>
                        </div>
                    </div>

                    <!-- Gojek-Style Location Search Bar -->
                    <div class="relative" @click.outside="hasilCariLokasi = []">
                        <div class="relative">
                            <svg class="w-4 h-4 text-[#8C5A3C] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input
                                type="text"
                                x-ref="inputCariPetaModal"
                                x-model="kataCariLokasi"
                                @input.debounce.400ms="cariAlamatPeta()"
                                placeholder="Cari nama jalan, komplek, gedung, atau area di Google Maps..."
                                class="w-full rounded-xl border border-[#DFD5C8] bg-white pl-10 pr-20 py-2.5 text-xs text-[#1F1510] placeholder-[#9B8D81] focus:border-[#78533B] focus:outline-none shadow-2xs"
                            >
                            <span x-show="sedangCariLokasi" class="absolute right-3 top-1/2 -translate-y-1/2 text-[10px] font-bold text-[#8C5A3C]">Mencari...</span>
                            <button
                                type="button"
                                x-show="!sedangCariLokasi && kataCariLokasi.length > 0"
                                @click="kataCariLokasi = ''; hasilCariLokasi = []"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-[11px] font-bold text-[#9B8D81] hover:text-[#1F1510] cursor-pointer"
                            >
                                Hapus
                            </button>
                        </div>

                        <!-- Search Results Dropdown -->
                        <div
                            x-show="hasilCariLokasi.length > 0"
                            x-cloak
                            class="absolute left-0 right-0 top-full mt-1.5 z-50 rounded-2xl bg-white border border-[#EAE2D7] shadow-[0_14px_34px_rgba(31,26,22,0.14)] overflow-hidden divide-y divide-[#F5EFE6]"
                        >
                            <template x-for="(item, idx) in hasilCariLokasi" :key="idx">
                                <button
                                    type="button"
                                    @click="pilihHasilCari(item)"
                                    class="w-full px-3.5 py-2.5 text-left hover:bg-[#FAF7F2] transition flex items-start gap-2.5 cursor-pointer"
                                >
                                    <svg class="w-4 h-4 text-[#8C5A3C] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-[#1F1510] truncate" x-text="item.name || item.address?.road || item.display_name?.split(',')[0]"></p>
                                        <p class="text-[11px] text-[#786E65] line-clamp-1" x-text="item.display_name"></p>
                                    </div>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Map Canvas -->
                    <div class="relative z-0 isolate rounded-xl overflow-hidden border border-[#EAE2D7] h-56 sm:h-64 bg-[#EBE7DE]">
                        <div x-ref="petaModalEl" class="w-full h-full"></div>

                        <div class="absolute bottom-3 left-3 z-[400] bg-white/95 backdrop-blur-sm px-3 py-1.5 rounded-xl border border-[#EAE2D7] shadow-md flex items-center gap-2 text-[11px]">
                            <span class="font-bold text-[#1F1510]">Jarak Antar:</span>
                            <span class="font-mono font-bold text-[#8C5A3C]" x-text="jarakKm + ' km'"></span>
                            <span class="text-[#A09383]">|</span>
                            <span class="text-[#786E65]">Estimasi: <strong class="text-[#1F1510]" x-text="Math.round(jarakKm * 4 + 10) + ' menit'"></strong></span>
                        </div>

                        <div class="absolute bottom-3 right-3 z-[400] flex flex-col gap-1">
                            <button type="button" @click="petaAntar && petaAntar.zoomIn()" aria-label="Zoom In" class="w-7 h-7 bg-white hover:bg-[#FAF7F2] rounded-lg border border-[#EAE2D7] text-xs font-bold text-[#1F140E] shadow-sm flex items-center justify-center cursor-pointer">+</button>
                            <button type="button" @click="petaAntar && petaAntar.zoomOut()" aria-label="Zoom Out" class="w-7 h-7 bg-white hover:bg-[#FAF7F2] rounded-lg border border-[#EAE2D7] text-xs font-bold text-[#1F140E] shadow-sm flex items-center justify-center cursor-pointer">-</button>
                        </div>
                    </div>
                </div>

                <!-- Step-by-Step Address Fields -->
                <div class="space-y-4">
                    <!-- 1. Label Alamat -->
                    <div class="space-y-2">
                        <label class="block font-bold text-[#1F1510]">1. Label Lokasi *</label>
                        <div class="flex flex-wrap items-center gap-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['Rumah', 'Kantor', 'Kos', 'Apartemen']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $presetLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <button
                                    type="button"
                                    wire:click="$set('label_alamat_baru', '<?php echo e($presetLabel); ?>')"
                                    class="px-3 py-1.5 rounded-full text-[11px] font-bold border transition cursor-pointer <?php echo e($label_alamat_baru === $presetLabel ? 'bg-[#221812] text-white border-[#221812]' : 'bg-white text-[#5E544C] border-[#DFD5C8] hover:border-[#78533B]'); ?>"
                                >
                                    <?php echo e($presetLabel); ?>

                                </button>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <input
                                type="text"
                                wire:model.live.debounce.300ms="label_alamat_baru"
                                placeholder="Label lain..."
                                class="w-32 rounded-full border border-[#DFD5C8] bg-white px-3 py-1.5 text-[11px] font-semibold text-[#1F1510] focus:border-[#78533B] focus:outline-none"
                            >
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['label_alamat_baru'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-[11px] text-rose-600 font-semibold"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- 2. Alamat Lengkap -->
                    <div>
                        <label class="block font-bold text-[#1F1510] mb-1.5">2. Alamat Lengkap (Nama Jalan, No. Rumah, RT/RW, Gedung) *</label>
                        <textarea
                            rows="2"
                            wire:model.live.debounce.300ms="alamat_manual"
                            placeholder="Contoh: Jl. Batu Ampar 3 No. 14, RT 07/RW 03, sebelah minimarket..."
                            class="w-full rounded-xl border border-[#DFD5C8] bg-[#FAF7F2]/50 focus:bg-white px-3.5 py-2.5 text-xs text-[#1F1510] placeholder-[#9B8D81] focus:border-[#78533B] focus:outline-none"
                        ></textarea>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['alamat_manual'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-[11px] text-rose-600 font-semibold mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- 3. Kecamatan, Kota & Kode Pos -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block font-bold text-[#1F1510] mb-1.5">3. Kecamatan *</label>
                            <input
                                type="text"
                                wire:model.live.debounce.300ms="kecamatan"
                                placeholder="Contoh: Kramat Jati"
                                class="w-full rounded-xl border border-[#DFD5C8] bg-[#FAF7F2]/50 focus:bg-white px-3.5 py-2.5 text-xs text-[#1F1510] placeholder-[#9B8D81] focus:border-[#78533B] focus:outline-none"
                            >
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['kecamatan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-[11px] text-rose-600 font-semibold mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div>
                            <label class="block font-bold text-[#1F1510] mb-1.5">Kota / Kabupaten</label>
                            <input
                                type="text"
                                wire:model.live.debounce.300ms="kota_kabupaten"
                                placeholder="Contoh: Jakarta Timur"
                                class="w-full rounded-xl border border-[#DFD5C8] bg-[#FAF7F2]/50 focus:bg-white px-3.5 py-2.5 text-xs text-[#1F1510] placeholder-[#9B8D81] focus:border-[#78533B] focus:outline-none"
                            >
                        </div>
                        <div>
                            <label class="block font-bold text-[#1F1510] mb-1.5">Kode Pos</label>
                            <input
                                type="text"
                                wire:model.live.debounce.300ms="kode_pos"
                                placeholder="Contoh: 13520"
                                class="w-full rounded-xl border border-[#DFD5C8] bg-[#FAF7F2]/50 focus:bg-white px-3.5 py-2.5 text-xs text-[#1F1510] placeholder-[#9B8D81] focus:border-[#78533B] focus:outline-none"
                            >
                        </div>
                    </div>

                    <!-- 4. Patokan -->
                    <div>
                        <label class="block font-bold text-[#1F1510] mb-1.5">4. Patokan / Catatan Kurir <span class="font-normal text-[#786E65]">(Opsional)</span></label>
                        <input
                            type="text"
                            wire:model.live.debounce.300ms="patokan"
                            placeholder="Contoh: Pagar hitam, bel rumah kanan, titip ke satpam jika keluar"
                            class="w-full rounded-xl border border-[#DFD5C8] bg-[#FAF7F2]/50 focus:bg-white px-3.5 py-2.5 text-xs text-[#1F1510] placeholder-[#9B8D81] focus:border-[#78533B] focus:outline-none"
                        >
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                        <label class="inline-flex items-center gap-2 font-semibold text-[#1F1510] cursor-pointer pt-1">
                            <input type="checkbox" wire:model="simpan_alamat_baru" class="rounded border-[#D5CCC1] text-[#78533B] focus:ring-[#78533B]">
                            <span>Simpan ke Daftar Alamat Tersimpan akun saya</span>
                        </label>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <!-- Sticky Footer -->
            <div class="px-5 sm:px-7 py-4 border-t border-[#EFEAE2] bg-[#FAF7F2] flex items-center justify-end gap-3 shrink-0">
                <button
                    type="button"
                    wire:click="tutupModalAlamatBaru"
                    class="px-4 py-2.5 rounded-xl border border-[#DFD5C8] bg-white hover:bg-[#FAF7F2] text-xs font-bold text-[#5E544C] transition cursor-pointer"
                >
                    Batal
                </button>
                <button
                    type="button"
                    wire:click="terapkanAlamatBaru"
                    class="px-6 py-2.5 rounded-xl bg-[#221812] hover:bg-[#78533B] text-white text-xs font-bold transition shadow-md cursor-pointer"
                >
                    Simpan &amp; Gunakan Alamat Ini
                </button>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/livewire/pelanggan/checkout-wizard.blade.php ENDPATH**/ ?>