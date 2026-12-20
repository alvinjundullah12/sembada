<?php if (isset($component)) { $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.admin','data' => ['title' => 'Manajemen Reservasi Meja · Sembada ERP']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Manajemen Reservasi Meja · Sembada ERP']); ?>
    <div class="space-y-6">
        
        <div>
            <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-zinc-900">Manajemen Reservasi Meja</h1>
            <p class="text-sm text-zinc-500 mt-1">
                Pantau permintaan reservasi tamu, konfirmasi kehadiran via WhatsApp, alokasikan meja, dan catat check-in kedatangan.
            </p>
        </div>

        
        <div class="bg-[#78533B]/5 border border-[#78533B]/20 rounded-xl px-4 py-3 text-xs text-zinc-700 flex flex-wrap items-center gap-x-6 gap-y-1.5">
            <span class="font-bold text-[#78533B]">SOP Kehadiran Tamu:</span>
            <span><strong>1.</strong> Hubungi WhatsApp tamu 1–2 jam sebelum jam kedatangan.</span>
            <span><strong>2.</strong> Toleransi keterlambatan (grace period) <strong>20 menit</strong>; jika tidak hadir, tandai <em>Tidak Hadir</em> agar meja bisa dipakai walk-in.</span>
        </div>

        
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <?php if (isset($component)) { $__componentOriginala4ae059936bc185e758290466e2179c1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala4ae059936bc185e758290466e2179c1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi-card','data' => ['judul' => 'Reservasi Hari Ini','nilai' => $ringkasanReservasi['hari_ini'] . ' Tamu','subteks' => 'Jadwal kedatangan hari ini']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('kpi-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['judul' => 'Reservasi Hari Ini','nilai' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ringkasanReservasi['hari_ini'] . ' Tamu'),'subteks' => 'Jadwal kedatangan hari ini']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi-card','data' => ['judul' => 'Menunggu Kedatangan','nilai' => $ringkasanReservasi['menunggu'] . ' Reservasi','aksen' => $ringkasanReservasi['menunggu'] > 0 ? 'merah' : 'hijau','subteks' => 'Perlu konfirmasi / check-in']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('kpi-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['judul' => 'Menunggu Kedatangan','nilai' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ringkasanReservasi['menunggu'] . ' Reservasi'),'aksen' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ringkasanReservasi['menunggu'] > 0 ? 'merah' : 'hijau'),'subteks' => 'Perlu konfirmasi / check-in']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi-card','data' => ['judul' => 'Sudah Check-in (Hadir)','nilai' => $ringkasanReservasi['hadir'] . ' Tamu','aksen' => 'hijau','subteks' => 'Sedang menempati meja']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('kpi-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['judul' => 'Sudah Check-in (Hadir)','nilai' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ringkasanReservasi['hadir'] . ' Tamu'),'aksen' => 'hijau','subteks' => 'Sedang menempati meja']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi-card','data' => ['judul' => 'Tidak Hadir / Batal','nilai' => $ringkasanReservasi['batal'] . ' Reservasi','subteks' => 'Meja dilepas untuk walk-in']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('kpi-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['judul' => 'Tidak Hadir / Batal','nilai' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ringkasanReservasi['batal'] . ' Reservasi'),'subteks' => 'Meja dilepas untuk walk-in']); ?>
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

        
        <form method="GET" action="<?php echo e(route('admin.reservasi')); ?>" class="bg-white rounded-xl border border-zinc-200/90 p-4 flex flex-col md:flex-row md:items-center justify-between gap-3 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <select name="tanggal" onchange="this.form.submit()" class="rounded-lg border border-zinc-200 px-3 py-2 font-medium text-zinc-700 bg-white focus:border-[#78533B] focus:outline-none">
                    <option value="semua" <?php echo e($filterTanggal === 'semua' ? 'selected' : ''); ?>>Semua Tanggal</option>
                    <option value="hari_ini" <?php echo e($filterTanggal === 'hari_ini' ? 'selected' : ''); ?>>Hari Ini</option>
                    <option value="mendatang" <?php echo e($filterTanggal === 'mendatang' ? 'selected' : ''); ?>>Hari Ini &amp; Mendatang</option>
                </select>

                <select name="status" onchange="this.form.submit()" class="rounded-lg border border-zinc-200 px-3 py-2 font-medium text-zinc-700 bg-white focus:border-[#78533B] focus:outline-none">
                    <option value="semua" <?php echo e($filterStatus === 'semua' ? 'selected' : ''); ?>>Semua Status</option>
                    <option value="terkonfirmasi" <?php echo e($filterStatus === 'terkonfirmasi' ? 'selected' : ''); ?>>Menunggu Datang (Terkonfirmasi)</option>
                    <option value="hadir" <?php echo e($filterStatus === 'hadir' ? 'selected' : ''); ?>>Hadir (Check-in)</option>
                    <option value="selesai" <?php echo e($filterStatus === 'selesai' ? 'selected' : ''); ?>>Selesai</option>
                    <option value="tidak_hadir" <?php echo e($filterStatus === 'tidak_hadir' ? 'selected' : ''); ?>>Tidak Hadir (No-Show)</option>
                    <option value="dibatalkan" <?php echo e($filterStatus === 'dibatalkan' ? 'selected' : ''); ?>>Dibatalkan</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <input type="text"
                       name="q"
                       value="<?php echo e($cari); ?>"
                       placeholder="Cari kode RSV, nama tamu, atau WA..."
                       class="rounded-lg border border-zinc-200 px-3 py-2 text-xs w-full md:w-64 focus:border-[#78533B] focus:outline-none">
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-zinc-900 hover:bg-[#78533B] text-white text-xs font-semibold transition cursor-pointer">
                    Cari
                </button>
            </div>
        </form>

        
        <div class="bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
            <div class="px-5 py-4 border-b border-zinc-100 flex items-center justify-between">
                <h2 class="text-base font-semibold text-zinc-900">Daftar Permintaan Reservasi</h2>
                <span class="text-xs text-zinc-500">Total <?php echo e($daftarReservasi->total()); ?> reservasi</span>
            </div>

            <div class="divide-y divide-zinc-100">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $daftarReservasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rsv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $badgeStatus = match ($rsv->status) {
                            'hadir' => ['label' => 'Hadir (Check-in)', 'class' => 'bg-emerald-50 border-emerald-200 text-emerald-800'],
                            'selesai' => ['label' => 'Selesai', 'class' => 'bg-zinc-100 border-zinc-200 text-zinc-700'],
                            'tidak_hadir' => ['label' => 'Tidak Hadir', 'class' => 'bg-rose-50 border-rose-200 text-rose-800'],
                            'dibatalkan' => ['label' => 'Dibatalkan', 'class' => 'bg-rose-50 border-rose-200 text-rose-800'],
                            default => ['label' => 'Menunggu Datang', 'class' => 'bg-amber-50 border-amber-200 text-amber-800'],
                        };
                        $waDigits = preg_replace('/\D/', '', (string) $rsv->telepon_tamu);
                        if (str_starts_with($waDigits, '0')) {
                            $waDigits = '62' . substr($waDigits, 1);
                        }
                        $waPesan = urlencode("Halo {$rsv->nama_tamu}, kami dari Sembada Coffee & Eatery mengonfirmasi reservasi meja #{$rsv->kode_reservasi} untuk tanggal " . $rsv->tanggal->locale('id')->translatedFormat('d M Y') . " pukul {$rsv->jam_wib} ({$rsv->jumlah_orang} orang, area {$rsv->area_pilihan}). Apakah Anda tetap hadir sesuai jadwal?");
                        $sisaGraceMenit = null;
                        if ($rsv->status === 'terkonfirmasi') {
                            try {
                                $jadwalWib = \Illuminate\Support\Carbon::parse($rsv->tanggal->format('Y-m-d') . ' ' . trim((string) $rsv->jam_wib), 'Asia/Jakarta');
                                $batasWib = $jadwalWib->copy()->addMinutes(20);
                                $sekarangWib = now('Asia/Jakarta');
                                if ($sekarangWib->gte($jadwalWib) && $sekarangWib->lte($batasWib)) {
                                    $sisaGraceMenit = (int) $sekarangWib->diffInMinutes($batasWib);
                                }
                            } catch (\Throwable) {
                            }
                        }
                    ?>
                    <div class="p-5 flex flex-col xl:flex-row xl:items-center justify-between gap-4 hover:bg-zinc-50/70 transition text-[13px]">
                        
                        <div class="space-y-1.5 max-w-2xl">
                            <div class="flex items-center gap-2.5 flex-wrap">
                                <span class="font-mono font-semibold text-sm text-zinc-900"><?php echo e($rsv->kode_reservasi); ?></span>
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold border <?php echo e($badgeStatus['class']); ?>">
                                    <?php echo e($badgeStatus['label']); ?>

                                </span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rsv->jumlah_orang >= 6): ?>
                                    <span class="px-2 py-0.5 rounded-md bg-purple-50 border border-purple-200 text-purple-800 text-xs font-semibold">
                                        Rombongan · Wajib DP
                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sisaGraceMenit !== null): ?>
                                    <span class="px-2 py-0.5 rounded-md bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                                        ⏳ Sisa tahan meja: <?php echo e($sisaGraceMenit); ?> mnt
                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <span class="px-2 py-0.5 rounded bg-zinc-100 text-zinc-700 text-xs font-semibold">
                                    <?php echo e($rsv->tanggal->locale('id')->translatedFormat('D, d M Y')); ?> &middot; <?php echo e($rsv->jam_wib); ?>

                                </span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rsv->meja): ?>
                                    <span class="px-2 py-0.5 rounded bg-[#78533B]/10 text-[#78533B] text-xs font-bold">
                                        Meja <?php echo e($rsv->meja->nomor_meja); ?>

                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                <span class="font-semibold text-zinc-900"><?php echo e($rsv->nama_tamu); ?></span>
                                <span class="text-zinc-500"><?php echo e($rsv->telepon_tamu); ?></span>
                                <a href="https://wa.me/<?php echo e($waDigits); ?>?text=<?php echo e($waPesan); ?>"
                                   target="_blank"
                                   class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-800 text-[11px] font-semibold transition">
                                    <span>Konfirmasi WA</span>
                                </a>
                            </div>

                            <p class="text-xs text-zinc-600">
                                <strong><?php echo e($rsv->jumlah_orang); ?> Orang</strong> &middot; Area: <strong><?php echo e($rsv->area_pilihan); ?></strong>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rsv->catatan): ?>
                                    &middot; Catatan: <em>"<?php echo e($rsv->catatan); ?>"</em>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>
                        </div>

                        
                        <form method="POST" action="<?php echo e(route('admin.reservasi.status', $rsv)); ?>" class="flex flex-wrap items-end gap-2 shrink-0">
                            <?php echo csrf_field(); ?>
                            <div>
                                <label class="block text-[11px] font-semibold text-zinc-500 mb-1">Alokasi Meja</label>
                                <select name="meja_id" class="rounded-lg border border-zinc-200 px-2.5 py-2 text-xs font-medium bg-white focus:border-[#78533B] focus:outline-none">
                                    <option value="">-- Pilih Meja --</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $daftarMeja; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $meja): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($meja->id); ?>" <?php echo e($rsv->meja_id === $meja->id ? 'selected' : ''); ?>>
                                            Meja <?php echo e($meja->nomor_meja); ?> (<?php echo e($meja->area); ?> · <?php echo e($meja->kapasitas); ?> org)
                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </select>
                            </div>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rsv->status === 'terkonfirmasi'): ?>
                                <button type="submit" name="status" value="hadir"
                                        class="px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition cursor-pointer h-[34px]">
                                    ✓ Check-in (Hadir)
                                </button>
                                <button type="submit" name="status" value="tidak_hadir"
                                        class="px-3 py-2 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold transition cursor-pointer h-[34px]">
                                    Tidak Hadir
                                </button>
                                <button type="submit" name="status" value="dibatalkan"
                                        class="px-3 py-2 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-100 text-zinc-700 text-xs font-semibold transition cursor-pointer h-[34px]">
                                    Batalkan
                                </button>
                            <?php elseif($rsv->status === 'hadir'): ?>
                                <button type="submit" name="status" value="selesai"
                                        class="px-3.5 py-2 rounded-lg bg-zinc-900 hover:bg-[#78533B] text-white text-xs font-semibold transition cursor-pointer h-[34px]">
                                    Selesaikan Kunjungan
                                </button>
                            <?php else: ?>
                                <button type="submit" name="status" value="<?php echo e($rsv->status); ?>"
                                        class="px-3 py-2 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-50 text-zinc-700 text-xs font-semibold transition cursor-pointer h-[34px]">
                                    Simpan Meja
                                </button>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </form>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="p-10 text-center text-sm text-zinc-500">
                        Belum ada permintaan reservasi yang sesuai dengan filter saat ini.
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($daftarReservasi->hasPages()): ?>
                <div class="p-4 border-t border-zinc-100"><?php echo e($daftarReservasi->links()); ?></div>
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
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/admin/reservasi.blade.php ENDPATH**/ ?>