<?php if (isset($component)) { $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.admin','data' => ['title' => 'Pengiriman Kurir Delivery · Sembada ERP']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Pengiriman Kurir Delivery · Sembada ERP']); ?>
    <div class="space-y-6">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-zinc-900">Manajemen Pengiriman Delivery</h1>
                <p class="text-sm text-zinc-500 mt-1">
                    Kelola tarif ongkir per kilometer, tugaskan kurir untuk pesanan Delivery, dan pantau status pengantaran.
                </p>
            </div>
        </div>

        
        <div class="bg-[#78533B]/5 border border-[#78533B]/20 rounded-xl px-4 py-3 text-xs text-zinc-700 flex flex-wrap items-center gap-x-6 gap-y-2">
            <span class="font-bold text-[#78533B]">Alur Pengiriman:</span>
            <span><strong class="text-zinc-900">1.</strong> Pesanan Delivery masuk antrean</span>
            <span class="text-zinc-400">→</span>
            <span><strong class="text-zinc-900">2.</strong> Isi Nama &amp; No. HP Kurir lalu klik <strong>Tugaskan Kurir</strong></span>
            <span class="text-zinc-400">→</span>
            <span><strong class="text-zinc-900">3.</strong> Klik <strong>Tandai Tiba</strong> setelah paket sampai di pelanggan</span>
        </div>

        
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <?php if (isset($component)) { $__componentOriginala4ae059936bc185e758290466e2179c1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala4ae059936bc185e758290466e2179c1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi-card','data' => ['judul' => 'Menunggu Penugasan','nilai' => $ringkasanPengiriman['menunggu'] . ' Paket','aksen' => $ringkasanPengiriman['menunggu'] > 0 ? 'merah' : 'hijau','subteks' => 'Belum ada kurir · Siap diserahkan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('kpi-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['judul' => 'Menunggu Penugasan','nilai' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ringkasanPengiriman['menunggu'] . ' Paket'),'aksen' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ringkasanPengiriman['menunggu'] > 0 ? 'merah' : 'hijau'),'subteks' => 'Belum ada kurir · Siap diserahkan']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi-card','data' => ['judul' => 'Dalam Perjalanan','nilai' => $ringkasanPengiriman['perjalanan'] . ' Paket','subteks' => 'Sedang diantar kurir ke pelanggan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('kpi-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['judul' => 'Dalam Perjalanan','nilai' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ringkasanPengiriman['perjalanan'] . ' Paket'),'subteks' => 'Sedang diantar kurir ke pelanggan']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi-card','data' => ['judul' => 'Terkirim Tiba','nilai' => $ringkasanPengiriman['tiba'] . ' Paket','aksen' => 'hijau','subteks' => 'Pesanan sudah sampai di tujuan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('kpi-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['judul' => 'Terkirim Tiba','nilai' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ringkasanPengiriman['tiba'] . ' Paket'),'aksen' => 'hijau','subteks' => 'Pesanan sudah sampai di tujuan']); ?>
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

        
        <div x-data="{
            batasKm: <?php echo e($ongkirBatasKm); ?>,
            tarifDasar: <?php echo e($ongkirDasar); ?>,
            tarifPerKm: <?php echo e($ongkirPerKm); ?>,
            hitungSimulasi(jarak) {
                const b = Number(this.batasKm || 0);
                const d = Number(this.tarifDasar || 0);
                const k = Number(this.tarifPerKm || 0);
                if (jarak <= b) return d;
                return d + (Math.ceil(jarak - b) * k);
            },
            formatRp(val) {
                return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
            }
        }"
        class="bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
            <div class="px-5 py-4 border-b border-zinc-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-semibold text-zinc-900">Pengaturan Tarif Ongkir per Kilometer</h2>
                    <p class="text-xs text-zinc-500 mt-0.5">
                        Menentukan ongkos kirim otomatis saat pelanggan checkout Delivery berdasarkan jarak ke outlet.
                    </p>
                </div>
                <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-semibold shrink-0">
                    Aktif di Checkout Pelanggan
                </span>
            </div>

            <form method="POST" action="<?php echo e(route('admin.pengiriman.tarif')); ?>" class="p-5 space-y-4">
                <?php echo csrf_field(); ?>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Batas Jarak Awal (km)</label>
                        <input type="number"
                               name="ongkir_batas_dasar_km"
                               x-model.number="batasKm"
                               step="0.5"
                               min="0"
                               max="50"
                               required
                               class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-semibold text-zinc-900 focus:border-[#78533B] focus:outline-none">
                        <span class="text-[11px] text-zinc-400 mt-1 block">Misal: 3 km pertama pakai tarif dasar.</span>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Tarif Dasar Jarak Awal (Rp)</label>
                        <input type="number"
                               name="ongkir_dasar_3km"
                               x-model.number="tarifDasar"
                               step="500"
                               min="0"
                               required
                               class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-semibold text-zinc-900 focus:border-[#78533B] focus:outline-none">
                        <span class="text-[11px] text-zinc-400 mt-1 block">Ongkir flat untuk 0 – <span x-text="batasKm"></span> km.</span>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Tambahan per KM Berikutnya (Rp)</label>
                        <input type="number"
                               name="ongkir_per_km"
                               x-model.number="tarifPerKm"
                               step="500"
                               min="0"
                               required
                               class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-semibold text-zinc-900 focus:border-[#78533B] focus:outline-none">
                        <span class="text-[11px] text-zinc-400 mt-1 block">Dikenakan tiap 1 km di atas <span x-text="batasKm"></span> km.</span>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 border-t border-zinc-100">
                    <div class="text-xs text-zinc-600 flex flex-wrap items-center gap-x-4 gap-y-1">
                        <span class="font-semibold text-zinc-800">Simulasi Ongkir:</span>
                        <span>2 km = <strong class="text-zinc-900" x-text="formatRp(hitungSimulasi(2))"></strong></span>
                        <span>5 km = <strong class="text-zinc-900" x-text="formatRp(hitungSimulasi(5))"></strong></span>
                        <span>8 km = <strong class="text-zinc-900" x-text="formatRp(hitungSimulasi(8))"></strong></span>
                    </div>

                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white text-xs font-semibold transition shadow-sm shrink-0">
                        Simpan Tarif per KM
                    </button>
                </div>
            </form>
        </div>

        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $zonaPengiriman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $z): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div x-data="{ editZona: false }"
                     class="bg-white rounded-xl border border-zinc-200/90 p-4 shadow-[0_1px_2px_rgba(0,0,0,0.03)] space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#78533B] block">Zona Pengiriman</span>
                            <h3 class="font-semibold text-sm text-zinc-900 mt-0.5"><?php echo e($z->nama_zona); ?></h3>
                            <p class="text-xs text-zinc-500 mt-0.5">Radius <?php echo e($z->jarak_min_km); ?> &ndash; <?php echo e($z->jarak_maks_km); ?> km &middot; ~<?php echo e($z->estimasi_menit); ?> menit</p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="font-semibold text-base text-zinc-900 tabular-nums block"><?php echo e(format_rupiah($z->tarif_ongkir)); ?></span>
                            <span class="text-[11px] font-medium <?php echo e($z->aktif ? 'text-emerald-700' : 'text-zinc-400'); ?>">
                                <?php echo e($z->aktif ? 'Aktif' : 'Non-Aktif'); ?>

                            </span>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="button"
                                @click="editZona = !editZona"
                                class="text-xs font-semibold text-[#78533B] hover:underline"
                                x-text="editZona ? 'Tutup Edit' : 'Ubah Tarif Zona'"></button>
                    </div>

                    <form x-cloak x-show="editZona" method="POST" action="<?php echo e(route('admin.pengiriman.zona', $z)); ?>" class="pt-3 border-t border-zinc-100 space-y-2.5 text-xs">
                        <?php echo csrf_field(); ?>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[11px] font-medium text-zinc-600 mb-1">Tarif Zona (Rp)</label>
                                <input type="number" name="tarif_ongkir" value="<?php echo e($z->tarif_ongkir); ?>" min="0" step="500" required class="w-full rounded-lg border border-zinc-200 px-2.5 py-1.5 text-xs font-semibold">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-zinc-600 mb-1">Estimasi (menit)</label>
                                <input type="number" name="estimasi_menit" value="<?php echo e($z->estimasi_menit); ?>" min="1" max="300" required class="w-full rounded-lg border border-zinc-200 px-2.5 py-1.5 text-xs font-semibold">
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-1">
                            <label class="inline-flex items-center gap-1.5 text-xs text-zinc-700 cursor-pointer">
                                <input type="checkbox" name="aktif" value="1" <?php echo e($z->aktif ? 'checked' : ''); ?> class="rounded border-zinc-300 text-[#78533B] focus:ring-[#78533B]">
                                <span>Zona Aktif</span>
                            </label>
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-zinc-900 hover:bg-[#78533B] text-white text-xs font-semibold transition">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <div class="bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
            <div class="px-5 py-4 border-b border-zinc-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-zinc-900">Antrean &amp; Riwayat Pengiriman Delivery</h2>
                    <p class="text-xs text-zinc-500 mt-0.5">Isi data kurir di sebelah kanan untuk mengirim pesanan, lalu tandai tiba saat sudah sampai.</p>
                </div>
                <span class="text-xs text-zinc-500 shrink-0">Total <?php echo e($daftarPengiriman->total()); ?> pengiriman</span>
            </div>

            <div class="divide-y divide-zinc-100">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $daftarPengiriman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kirim): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $statusLabel = match ((string) $kirim->status) {
                            'menunggu_kurir' => 'Menunggu Kurir',
                            'dalam_perjalanan' => 'Dalam Perjalanan',
                            'tiba' => 'Terkirim Tiba',
                            default => ucfirst(str_replace('_', ' ', (string) $kirim->status)),
                        };
                        $statusBadge = match ((string) $kirim->status) {
                            'tiba' => 'bg-emerald-50 border-emerald-200 text-emerald-800',
                            'dalam_perjalanan' => 'bg-indigo-50 border-indigo-200 text-indigo-800',
                            default => 'bg-amber-50 border-amber-200 text-amber-800',
                        };
                    ?>
                    <div class="p-5 flex flex-col xl:flex-row xl:items-center justify-between gap-5 hover:bg-zinc-50/70 transition text-[13px]">
                        
                        <div class="space-y-1.5 max-w-xl">
                            <div class="flex items-center gap-2.5 flex-wrap">
                                <span class="font-mono font-semibold text-sm text-zinc-900"><?php echo e($kirim->pesanan?->kode ?? '-'); ?></span>
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold border <?php echo e($statusBadge); ?>">
                                    <?php echo e($statusLabel); ?>

                                </span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kirim->nomor_resi): ?>
                                    <span class="px-2 py-0.5 rounded bg-zinc-100 font-mono text-xs text-[#78533B] font-semibold">
                                        Resi: <?php echo e($kirim->nomor_resi); ?>

                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <p class="font-medium text-zinc-900">
                                Penerima: <?php echo e($kirim->pesanan?->nama_pemesan ?? '-'); ?>

                                <span class="text-zinc-500 font-normal">(<?php echo e($kirim->pesanan?->telepon_pemesan ?? '-'); ?>)</span>
                            </p>
                            <p class="text-xs text-zinc-600 leading-relaxed">
                                <span class="font-semibold text-zinc-700">Alamat:</span>
                                <?php echo e($kirim->pesanan?->alamat_pengiriman_snapshot ?? 'Alamat pengiriman tidak tercatat'); ?>

                            </p>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kirim->nama_kurir): ?>
                                <p class="text-xs text-indigo-700 font-medium">
                                    Kurir saat ini: <strong><?php echo e($kirim->nama_kurir); ?></strong> (<?php echo e($kirim->telepon_kurir ?? '-'); ?>)
                                </p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        
                        <div class="flex flex-wrap items-end gap-2.5 shrink-0">
                            <form method="POST" action="<?php echo e(route('admin.pengiriman.kurir', $kirim)); ?>" class="flex flex-wrap items-end gap-2">
                                <?php echo csrf_field(); ?>
                                <div>
                                    <label class="block text-[11px] font-semibold text-zinc-500 mb-1">Nama Kurir</label>
                                    <input type="text"
                                           name="nama_kurir"
                                           value="<?php echo e($kirim->nama_kurir); ?>"
                                           required
                                           placeholder="Contoh: Budi"
                                           class="rounded-lg border border-zinc-200 px-3 py-2 text-[13px] w-36 bg-white focus:border-[#78533B] focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-zinc-500 mb-1">No. HP Kurir</label>
                                    <input type="text"
                                           name="telepon_kurir"
                                           value="<?php echo e($kirim->telepon_kurir); ?>"
                                           required
                                           placeholder="0812xxxx"
                                           class="rounded-lg border border-zinc-200 px-3 py-2 text-[13px] w-32 bg-white focus:border-[#78533B] focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-zinc-500 mb-1">No. Resi (opsional)</label>
                                    <input type="text"
                                           name="nomor_resi"
                                           value="<?php echo e($kirim->nomor_resi); ?>"
                                           placeholder="Auto jika kosong"
                                           class="rounded-lg border border-zinc-200 px-3 py-2 text-[13px] w-32 font-mono bg-white focus:border-[#78533B] focus:outline-none">
                                </div>
                                <button type="submit"
                                        class="px-4 py-2 rounded-lg bg-zinc-900 hover:bg-[#78533B] text-white text-[13px] font-medium transition h-[38px]">
                                    <?php echo e($kirim->nama_kurir ? 'Perbarui Kurir' : 'Tugaskan Kurir'); ?>

                                </button>
                            </form>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kirim->status === 'dalam_perjalanan'): ?>
                                <form method="POST" action="<?php echo e(route('admin.pengiriman.tiba', $kirim)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit"
                                            class="px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[13px] font-semibold transition h-[38px]">
                                        Tandai Tiba
                                    </button>
                                </form>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="p-10 text-center text-sm text-zinc-500">Belum ada antrean pengiriman Delivery saat ini.</div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($daftarPengiriman->hasPages()): ?>
                <div class="p-4 border-t border-zinc-100"><?php echo e($daftarPengiriman->links()); ?></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/admin/pengiriman.blade.php ENDPATH**/ ?>