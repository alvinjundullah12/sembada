<?php if (isset($component)) { $__componentOriginal6456917f2e99b31babc9bc47ac95cabb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6456917f2e99b31babc9bc47ac95cabb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.pos','data' => ['title' => 'Reservasi Meja · Point of Sale Sembada','activeMenu' => 'reservasi']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.pos'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Reservasi Meja · Point of Sale Sembada','activeMenu' => 'reservasi']); ?>
    <div class="flex-1 overflow-y-auto pos-scroll p-6 lg:p-8 space-y-6 bg-[#FAF9F6]">
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-zinc-900 tracking-tight">Reservasi Meja</h1>
                <p class="text-xs text-zinc-500 mt-0.5">
                    Pantau jadwal kedatangan tamu, konfirmasi WhatsApp, alokasikan meja, dan catat check-in langsung dari POS.
                </p>
            </div>
        </div>

        
        <div class="bg-[#78533B]/5 border border-[#78533B]/20 rounded-2xl px-4 py-3 text-xs text-zinc-700 flex flex-wrap items-center gap-x-6 gap-y-1.5">
            <span class="font-bold text-[#78533B]">SOP Tahan Meja:</span>
            <span><strong>1.</strong> Konfirmasi WhatsApp tamu 1–2 jam sebelum jam kedatangan.</span>
            <span><strong>2.</strong> Toleransi telat <strong>20 menit</strong>; lewat batas waktu otomatis dilepas untuk walk-in.</span>
        </div>

        
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="bg-white p-5 rounded-2xl border border-zinc-200 shadow-sm">
                <span class="text-xs font-semibold text-zinc-500">Reservasi Hari Ini</span>
                <div class="text-2xl font-black text-zinc-900 mt-1.5"><?php echo e($ringkasanReservasi['hari_ini']); ?></div>
                <span class="text-[11px] text-zinc-400 mt-1 block">Jadwal kedatangan hari ini</span>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-zinc-200 shadow-sm">
                <span class="text-xs font-semibold text-zinc-500">Menunggu Kedatangan</span>
                <div class="text-2xl font-black <?php echo e($ringkasanReservasi['menunggu'] > 0 ? 'text-amber-600' : 'text-zinc-900'); ?> mt-1.5"><?php echo e($ringkasanReservasi['menunggu']); ?></div>
                <span class="text-[11px] text-zinc-400 mt-1 block">Perlu konfirmasi / check-in</span>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-zinc-200 shadow-sm">
                <span class="text-xs font-semibold text-zinc-500">Sudah Check-in (Hadir)</span>
                <div class="text-2xl font-black text-emerald-700 mt-1.5"><?php echo e($ringkasanReservasi['hadir']); ?></div>
                <span class="text-[11px] text-zinc-400 mt-1 block">Sedang menempati meja</span>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-zinc-200 shadow-sm">
                <span class="text-xs font-semibold text-zinc-500">Tidak Hadir / Batal</span>
                <div class="text-2xl font-black text-zinc-900 mt-1.5"><?php echo e($ringkasanReservasi['batal']); ?></div>
                <span class="text-[11px] text-zinc-400 mt-1 block">Meja dilepas untuk walk-in</span>
            </div>
        </div>

        
        <form method="GET" action="<?php echo e(route('admin.pos.reservasi')); ?>" class="bg-white rounded-2xl border border-zinc-200 p-4 flex flex-col md:flex-row md:items-center justify-between gap-3 shadow-sm">
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <select name="tanggal" onchange="this.form.submit()" class="rounded-xl border border-zinc-200 px-3 py-2 font-semibold text-zinc-700 bg-zinc-50 focus:border-[#78533B] focus:outline-none">
                    <option value="semua" <?php echo e($filterTanggal === 'semua' ? 'selected' : ''); ?>>Semua Tanggal</option>
                    <option value="hari_ini" <?php echo e($filterTanggal === 'hari_ini' ? 'selected' : ''); ?>>Hari Ini</option>
                    <option value="mendatang" <?php echo e($filterTanggal === 'mendatang' ? 'selected' : ''); ?>>Hari Ini &amp; Mendatang</option>
                </select>

                <select name="status" onchange="this.form.submit()" class="rounded-xl border border-zinc-200 px-3 py-2 font-semibold text-zinc-700 bg-zinc-50 focus:border-[#78533B] focus:outline-none">
                    <option value="semua" <?php echo e($filterStatus === 'semua' ? 'selected' : ''); ?>>Semua Status</option>
                    <option value="terkonfirmasi" <?php echo e($filterStatus === 'terkonfirmasi' ? 'selected' : ''); ?>>Menunggu Datang</option>
                    <option value="hadir" <?php echo e($filterStatus === 'hadir' ? 'selected' : ''); ?>>Hadir (Check-in)</option>
                    <option value="selesai" <?php echo e($filterStatus === 'selesai' ? 'selected' : ''); ?>>Selesai</option>
                    <option value="tidak_hadir" <?php echo e($filterStatus === 'tidak_hadir' ? 'selected' : ''); ?>>Tidak Hadir</option>
                    <option value="dibatalkan" <?php echo e($filterStatus === 'dibatalkan' ? 'selected' : ''); ?>>Dibatalkan</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <input type="text"
                       name="q"
                       value="<?php echo e($cari); ?>"
                       placeholder="Cari kode RSV, nama tamu, atau WA..."
                       class="rounded-xl border border-zinc-200 px-3 py-2 text-xs w-full md:w-64 bg-zinc-50 focus:bg-white focus:border-[#78533B] focus:outline-none">
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#78533B] hover:bg-[#634430] text-white text-xs font-bold transition cursor-pointer">
                    Cari
                </button>
            </div>
        </form>

        
        <div class="bg-white rounded-2xl border border-zinc-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-zinc-100 flex items-center justify-between">
                <h2 class="text-sm font-bold text-zinc-900">Daftar Permintaan Reservasi</h2>
                <span class="text-xs text-zinc-400">Total <?php echo e($daftarReservasi->total()); ?> reservasi</span>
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
                    <div class="p-5 flex flex-col xl:flex-row xl:items-center justify-between gap-4 hover:bg-zinc-50/70 transition text-xs">
                        <div class="space-y-1.5 max-w-2xl">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-mono font-bold text-sm text-zinc-900"><?php echo e($rsv->kode_reservasi); ?></span>
                                <span class="px-2.5 py-0.5 rounded-md text-[11px] font-bold border <?php echo e($badgeStatus['class']); ?>">
                                    <?php echo e($badgeStatus['label']); ?>

                                </span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rsv->jumlah_orang >= 6): ?>
                                    <span class="px-2 py-0.5 rounded-md bg-purple-50 border border-purple-200 text-purple-800 text-[11px] font-bold">
                                        Rombongan · Wajib DP
                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sisaGraceMenit !== null): ?>
                                    <span class="px-2 py-0.5 rounded-md bg-rose-50 border border-rose-200 text-rose-700 text-[11px] font-bold">
                                        ⏳ Sisa tahan meja: <?php echo e($sisaGraceMenit); ?> mnt
                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <span class="px-2 py-0.5 rounded bg-zinc-100 text-zinc-700 text-[11px] font-semibold">
                                    <?php echo e($rsv->tanggal->locale('id')->translatedFormat('D, d M Y')); ?> · <?php echo e($rsv->jam_wib); ?>

                                </span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rsv->meja): ?>
                                    <span class="px-2 py-0.5 rounded bg-[#78533B]/10 text-[#78533B] text-[11px] font-bold">
                                        Meja <?php echo e($rsv->meja->nomor_meja); ?>

                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                <span class="font-bold text-zinc-900"><?php echo e($rsv->nama_tamu); ?></span>
                                <span class="text-zinc-500"><?php echo e($rsv->telepon_tamu); ?></span>
                                <a href="https://wa.me/<?php echo e($waDigits); ?>?text=<?php echo e($waPesan); ?>"
                                   target="_blank"
                                   class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-800 text-[11px] font-bold transition">
                                    <span>Konfirmasi WA</span>
                                </a>
                            </div>

                            <p class="text-zinc-600">
                                <strong><?php echo e($rsv->jumlah_orang); ?> Orang</strong> · Area: <strong><?php echo e($rsv->area_pilihan); ?></strong>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rsv->catatan): ?>
                                    · Catatan: <em>"<?php echo e($rsv->catatan); ?>"</em>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>
                        </div>

                        <form method="POST" action="<?php echo e(route('admin.pos.reservasi.status', $rsv)); ?>" class="flex flex-wrap items-end gap-2 shrink-0">
                            <?php echo csrf_field(); ?>
                            <div>
                                <label class="block text-[11px] font-bold text-zinc-500 mb-1">Alokasi Meja</label>
                                <select name="meja_id" class="rounded-xl border border-zinc-200 px-2.5 py-2 text-xs font-semibold bg-white focus:border-[#78533B] focus:outline-none">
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
                                        class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition cursor-pointer h-[36px]">
                                    ✓ Check-in (Hadir)
                                </button>
                                <button type="submit" name="status" value="tidak_hadir"
                                        class="px-3 py-2 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition cursor-pointer h-[36px]">
                                    Tidak Hadir
                                </button>
                                <button type="submit" name="status" value="dibatalkan"
                                        class="px-3 py-2 rounded-xl border border-zinc-200 bg-white hover:bg-zinc-100 text-zinc-700 text-xs font-bold transition cursor-pointer h-[36px]">
                                    Batalkan
                                </button>
                            <?php elseif($rsv->status === 'hadir'): ?>
                                <button type="submit" name="status" value="selesai"
                                        class="px-3.5 py-2 rounded-xl bg-[#78533B] hover:bg-[#634430] text-white text-xs font-bold transition cursor-pointer h-[36px]">
                                    Selesaikan Kunjungan
                                </button>
                            <?php else: ?>
                                <button type="submit" name="status" value="<?php echo e($rsv->status); ?>"
                                        class="px-3 py-2 rounded-xl border border-zinc-200 bg-white hover:bg-zinc-50 text-zinc-700 text-xs font-bold transition cursor-pointer h-[36px]">
                                    Simpan Meja
                                </button>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </form>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="p-10 text-center text-xs text-zinc-400">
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
<?php if (isset($__attributesOriginal6456917f2e99b31babc9bc47ac95cabb)): ?>
<?php $attributes = $__attributesOriginal6456917f2e99b31babc9bc47ac95cabb; ?>
<?php unset($__attributesOriginal6456917f2e99b31babc9bc47ac95cabb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6456917f2e99b31babc9bc47ac95cabb)): ?>
<?php $component = $__componentOriginal6456917f2e99b31babc9bc47ac95cabb; ?>
<?php unset($__componentOriginal6456917f2e99b31babc9bc47ac95cabb); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/admin/pos/reservasi.blade.php ENDPATH**/ ?>