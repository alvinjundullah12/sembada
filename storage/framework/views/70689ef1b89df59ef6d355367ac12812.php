<?php if (isset($component)) { $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.admin','data' => ['title' => 'Audit Trail & Kontrol Akses Sistem · Sembada ERP']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Audit Trail & Kontrol Akses Sistem · Sembada ERP']); ?>
    <div x-data="{ modalRbac: false }" class="space-y-6">
        <!-- Header Banner -->
        <div class="rounded-2xl bg-[#161311] text-white p-6 sm:p-8 border border-white/10 shadow-xl relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-72 h-72 rounded-full bg-[#D5B588]/10 blur-3xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#D5B588]/15 border border-[#D5B588]/30 text-[#D5B588] text-xs font-semibold tracking-wide mb-2">
                        <span>🛡️</span>
                        <span>PENGAWASAN OPERASIONAL &amp; AUDIT LOG</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white font-serif">
                        Pengawasan Operasional &amp; Jejak Audit Staf
                    </h1>
                    <p class="text-sm text-zinc-400 max-w-2xl leading-relaxed mt-1">
                        Pemantauan transparansi tindakan staf, perubahan harga dan resep menu, rekonsiliasi kas kasir, serta verifikasi kontrol akses berbasis peran (RBAC).
                    </p>
                </div>

                <!-- Right Side Actions & User Count -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                    <!-- Total Users & Role Count -->
                    <div class="bg-white/5 border border-white/10 rounded-xl p-4 backdrop-blur-sm text-xs space-y-2">
                        <div class="text-zinc-400 font-semibold uppercase tracking-wider text-[10px]">Populasi Pengguna Sistem</div>
                        <div class="grid grid-cols-2 gap-x-4 gap-y-1 font-mono">
                            <div class="flex items-center justify-between">
                                <span class="text-zinc-300">👑 Owner:</span>
                                <span class="text-[#D5B588] font-bold"><?php echo e($penggunaPerPeran['owner']); ?></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-zinc-300">⚙️ Admin:</span>
                                <span class="text-indigo-300 font-bold"><?php echo e($penggunaPerPeran['admin']); ?></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-zinc-300">☕ Kasir:</span>
                                <span class="text-emerald-300 font-bold"><?php echo e($penggunaPerPeran['kasir']); ?></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-zinc-300">👥 Member:</span>
                                <span class="text-zinc-200 font-bold"><?php echo e($penggunaPerPeran['pelanggan']); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Modal Standar RBAC -->
                    <button
                        type="button"
                        @click="modalRbac = true"
                        class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-[#D5B588] font-semibold text-xs border border-[#D5B588]/30 transition backdrop-blur-sm shadow-sm"
                        title="Buka Matriks Standar Pembagian Wewenang Hak Akses Sistem"
                    >
                        <span>📋</span>
                        <div class="text-left">
                            <div class="font-bold">Standar RBAC</div>
                            <div class="text-[10px] text-zinc-300 font-normal">Lihat Matriks Akses</div>
                        </div>
                    </button>
                </div>
            </div>
        </div>

        <!-- 4 KPI Summary Cards for Audit -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- KPI 1: Total Log -->
            <div class="bg-white rounded-xl border border-zinc-200/90 p-4 shadow-sm flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-semibold uppercase text-zinc-400 tracking-wider block">Total Log Tercatat</span>
                    <div class="text-xl font-bold text-zinc-900 font-mono mt-0.5">
                        <?php echo e(number_format($totalLog)); ?>

                    </div>
                    <span class="text-[11px] text-zinc-500">Perekaman otomatis audit</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-zinc-100 flex items-center justify-center text-lg text-zinc-700">
                    📜
                </div>
            </div>

            <!-- KPI 2: Log Hari Ini -->
            <div class="bg-white rounded-xl border border-zinc-200/90 p-4 shadow-sm flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-semibold uppercase text-zinc-400 tracking-wider block">Aktivitas Hari Ini</span>
                    <div class="text-xl font-bold text-emerald-700 font-mono mt-0.5">
                        <?php echo e(number_format($logHariIni)); ?>

                    </div>
                    <span class="text-[11px] text-emerald-600 font-medium">Log baru tercatat</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-lg text-emerald-700">
                    ⚡
                </div>
            </div>

            <!-- KPI 3: Tindakan Kritis / Sensitif -->
            <div class="bg-white rounded-xl border border-zinc-200/90 p-4 shadow-sm flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-semibold uppercase text-zinc-400 tracking-wider block">Tindakan Kritis &amp; Wewenang</span>
                    <div class="text-xl font-bold text-[#78533B] font-mono mt-0.5">
                        <?php echo e(number_format($tindakanKritisCount)); ?>

                    </div>
                    <span class="text-[11px] text-zinc-500">Approval, peran &amp; password</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-lg text-[#78533B]">
                    🛡️
                </div>
            </div>

            <!-- KPI 4: Staf Operasional Aktif -->
            <div class="bg-white rounded-xl border border-zinc-200/90 p-4 shadow-sm flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-semibold uppercase text-zinc-400 tracking-wider block">Staf Operasional</span>
                    <div class="text-xl font-bold text-indigo-700 font-mono mt-0.5">
                        <?php echo e($totalStafAktif); ?> <span class="text-xs font-normal text-zinc-500">Staf</span>
                    </div>
                    <span class="text-[11px] text-indigo-600 font-medium">Kasir &amp; Administrator aktif</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-lg text-indigo-700">
                    👥
                </div>
            </div>
        </div>

        <!-- Performa Tim Kasir & Admin Operasional -->
        <div class="bg-white rounded-xl border border-zinc-200/90 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-zinc-900">Performa Staf Operasional &amp; Kasir</h3>
                    <p class="text-xs text-zinc-500">Volume transaksi dan rekonsiliasi yang telah diproses oleh setiap kasir untuk pengawasan shift.</p>
                </div>
                <span class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-zinc-100 text-zinc-700 border border-zinc-200">
                    Shift Integritas
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $performaKasir; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="p-4 rounded-xl border border-zinc-200 bg-zinc-50/60 hover:bg-white hover:border-[#D5B588]/40 transition text-xs">
                        <div class="flex items-center justify-between mb-2">
                            <span class="font-bold text-zinc-900 text-sm"><?php echo e($pk['nama']); ?></span>
                            <span class="px-2 py-0.5 rounded bg-zinc-200/80 text-zinc-700 font-semibold text-[11px]"><?php echo e($pk['peran']); ?></span>
                        </div>
                        <p class="text-zinc-500 font-mono text-[11px]"><?php echo e($pk['email']); ?></p>

                        <div class="mt-3 pt-3 border-t border-zinc-200/60 space-y-1.5 font-mono">
                            <div class="flex items-center justify-between">
                                <span class="text-zinc-500 font-sans">Pesanan Ditangani:</span>
                                <span class="font-bold text-zinc-900"><?php echo e($pk['total_transaksi']); ?> Order</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-zinc-500 font-sans">Nominal Terproses:</span>
                                <span class="font-bold text-emerald-700">Rp <?php echo e(number_format($pk['total_nominal'], 0, ',', '.')); ?></span>
                            </div>
                            <div class="flex items-center justify-between text-[11px]">
                                <span class="text-zinc-500 font-sans">Login Terakhir:</span>
                                <span class="text-zinc-600"><?php echo e($pk['login_terakhir'] ? $pk['login_terakhir']->format('d M Y, H:i') : 'Aktif'); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- Tabel Log Jejak Audit (Audit Trail Table) -->
        <div class="bg-white rounded-xl border border-zinc-200/90 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-zinc-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm font-bold text-zinc-900">Jejak Audit Aktivitas Staf (System Audit Trail)</h3>
                    <p class="text-xs text-zinc-500">Perekaman otomatis setiap manipulasi data sensitif, verifikasi kasir, dan keputusan owner.</p>
                </div>

                <!-- Filter Aksi -->
                <form method="GET" action="<?php echo e(route('admin.owner.audit')); ?>" class="flex items-center gap-2">
                    <label for="filter-aksi" class="text-xs text-zinc-500 font-medium">Filter Aksi:</label>
                    <select
                        id="filter-aksi"
                        name="aksi"
                        onchange="this.form.submit()"
                        class="text-xs rounded-lg border-zinc-300 py-1.5 pl-3 pr-8 focus:ring-[#78533B] focus:border-[#78533B] font-medium"
                    >
                        <option value="semua" <?php echo e($filterAksi === 'semua' ? 'selected' : ''); ?>>Semua Aktivitas</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $opsiAksi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $oa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($oa); ?>" <?php echo e($filterAksi === $oa ? 'selected' : ''); ?>>
                                <?php echo e(str_replace('_', ' ', ucwords($oa, '_'))); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-zinc-50/80 border-b border-zinc-200/80 text-[11px] font-semibold text-zinc-500 uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4">Waktu (WIB)</th>
                            <th class="py-3 px-3">Aktor / Pengguna</th>
                            <th class="py-3 px-3">Jenis Aktivitas</th>
                            <th class="py-3 px-3">Objek / Modul</th>
                            <th class="py-3 px-4">Keterangan &amp; Perubahan Nilai</th>
                            <th class="py-3 px-3 text-right">IP Address</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $daftarAudit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $aud): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $aksiColor = match(true) {
                                    str_contains($aud->aksi, 'login') => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    str_contains($aud->aksi, 'approval') => 'bg-[#D5B588]/20 text-[#78533B] border-[#D5B588]/40',
                                    str_contains($aud->aksi, 'verifikasi') => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                    str_contains($aud->aksi, 'staf') || str_contains($aud->aksi, 'peran') => 'bg-purple-50 text-purple-700 border-purple-200',
                                    str_contains($aud->aksi, 'batal') || str_contains($aud->aksi, 'void') => 'bg-rose-50 text-rose-700 border-rose-200',
                                    default => 'bg-zinc-100 text-zinc-800 border-zinc-200',
                                };
                            ?>
                            <tr class="hover:bg-zinc-50/70 transition">
                                <td class="py-3 px-4 font-mono text-[11px] text-zinc-500 whitespace-nowrap">
                                    <?php echo e($aud->waktu ? $aud->waktu->format('d/m/Y H:i:s') : '-'); ?>

                                </td>
                                <td class="py-3 px-3">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($aud->user): ?>
                                        <div class="font-semibold text-zinc-900 flex items-center gap-1">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($aud->user->adalahOwner()): ?> <span>👑</span> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <span><?php echo e($aud->user->nama); ?></span>
                                        </div>
                                        <span class="text-[10px] text-zinc-500"><?php echo e($aud->user->peran->label()); ?></span>
                                    <?php else: ?>
                                        <span class="text-zinc-400 font-mono italic">Sistem / Tamu</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="inline-block px-2 py-0.5 rounded font-mono text-[11px] font-semibold border <?php echo e($aksiColor); ?>">
                                        <?php echo e($aud->aksi); ?>

                                    </span>
                                </td>
                                <td class="py-3 px-3 font-mono text-zinc-600">
                                    <span class="font-semibold text-zinc-800"><?php echo e($aud->objek_tipe); ?></span>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($aud->objek_id): ?>
                                        <span class="block text-[10px] text-zinc-400 truncate max-w-[120px]"><?php echo e($aud->objek_id); ?></span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="py-3 px-4 max-w-sm text-zinc-600 text-[11px] leading-relaxed">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($aud->alasan): ?>
                                        <p class="font-medium text-zinc-900 mb-0.5"><?php echo e($aud->alasan); ?></p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($aud->nilai_sesudah): ?>
                                        <div class="font-mono text-[10px] text-zinc-500 bg-zinc-50 p-1.5 rounded border border-zinc-200/60 truncate" title="<?php echo e(json_encode($aud->nilai_sesudah)); ?>">
                                            Perubahan: <?php echo e(json_encode($aud->nilai_sesudah)); ?>

                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="py-3 px-3 text-right font-mono text-[11px] text-zinc-400 whitespace-nowrap">
                                    <?php echo e($aud->ip_address ?? '127.0.0.1'); ?>

                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center py-8 text-zinc-400 text-xs">
                                    Belum ada catatan log audit yang sesuai dengan filter.
                                </td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($daftarAudit->hasPages()): ?>
                <div class="p-4 border-t border-zinc-100">
                    <?php echo e($daftarAudit->links()); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <!-- MODAL: Matriks Kontrol Akses & Pemisahan Wewenang (RBAC) -->
        <div
            x-show="modalRbac"
            x-cloak
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/60 backdrop-blur-sm p-4 overflow-y-auto"
        >
            <div @click.away="modalRbac = false" class="bg-white rounded-2xl border border-zinc-200 w-full max-w-4xl p-6 shadow-2xl space-y-4 text-xs my-8 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-3 border-b border-zinc-100">
                    <div>
                        <h2 class="text-base font-bold text-zinc-900">Matriks Kontrol Akses &amp; Pemisahan Wewenang (RBAC)</h2>
                        <p class="text-xs text-zinc-500">Standar tata kelola hak akses dan pembagian wewenang operasional untuk keamanan data dan integritas kasir.</p>
                    </div>
                    <button type="button" @click="modalRbac = false" class="text-zinc-400 hover:text-zinc-700 text-lg font-bold p-1">✕</button>
                </div>

                <div class="overflow-x-auto pt-2">
                    <table class="w-full text-left text-xs border border-zinc-200 rounded-lg overflow-hidden">
                        <thead class="bg-zinc-50 text-[11px] font-semibold text-zinc-600 uppercase tracking-wider border-b border-zinc-200">
                            <tr>
                                <th class="py-2.5 px-4">Fitur / Modul Sistem</th>
                                <th class="py-2.5 px-3 text-center">Pelanggan</th>
                                <th class="py-2.5 px-3 text-center">Kasir &amp; Barista</th>
                                <th class="py-2.5 px-3 text-center">Store Manager (Admin)</th>
                                <th class="py-2.5 px-3 text-center bg-amber-50/50 text-[#78533B]">Pemilik Usaha (Owner)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 text-zinc-700">
                            <tr class="hover:bg-zinc-50/50">
                                <td class="py-2 px-4 font-medium text-zinc-900">Katalog, Pemesanan &amp; Checkout Online</td>
                                <td class="py-2 px-3 text-center text-emerald-600 font-bold">✓ Akses Penuh</td>
                                <td class="py-2 px-3 text-center text-zinc-400 font-mono">-</td>
                                <td class="py-2 px-3 text-center text-zinc-400 font-mono">-</td>
                                <td class="py-2 px-3 text-center bg-amber-50/30 text-emerald-600 font-bold">✓ Akses Etalase</td>
                            </tr>
                            <tr class="hover:bg-zinc-50/50">
                                <td class="py-2 px-4 font-medium text-zinc-900">Program Loyalitas, Poin &amp; Klaim Promo</td>
                                <td class="py-2 px-3 text-center text-emerald-600 font-bold">✓ Wajib Login</td>
                                <td class="py-2 px-3 text-center text-zinc-400 font-mono">-</td>
                                <td class="py-2 px-3 text-center text-emerald-600 font-bold">✓ Terbitkan Kode</td>
                                <td class="py-2 px-3 text-center bg-amber-50/30 text-emerald-600 font-bold">✓ Review Efektivitas</td>
                            </tr>
                            <tr class="hover:bg-zinc-50/50">
                                <td class="py-2 px-4 font-medium text-zinc-900">Antrean Pesanan Barista &amp; Cetak Struk POS</td>
                                <td class="py-2 px-3 text-center text-rose-500 font-bold">✗ Dibatasi</td>
                                <td class="py-2 px-3 text-center text-emerald-600 font-bold">✓ Akses Utama</td>
                                <td class="py-2 px-3 text-center text-emerald-600 font-bold">✓ Supervisi</td>
                                <td class="py-2 px-3 text-center bg-amber-50/30 text-emerald-600 font-bold">✓ Supervisi Realtime</td>
                            </tr>
                            <tr class="hover:bg-zinc-50/50">
                                <td class="py-2 px-4 font-medium text-zinc-900">Verifikasi Pembayaran &amp; Pengiriman Kurir</td>
                                <td class="py-2 px-3 text-center text-rose-500 font-bold">✗ Dibatasi</td>
                                <td class="py-2 px-3 text-center text-emerald-600 font-bold">✓ Validasi Kasir</td>
                                <td class="py-2 px-3 text-center text-emerald-600 font-bold">✓ Validasi Admin</td>
                                <td class="py-2 px-3 text-center bg-amber-50/30 text-emerald-600 font-bold">✓ Audit Rekonsiliasi</td>
                            </tr>
                            <tr class="hover:bg-zinc-50/50">
                                <td class="py-2 px-4 font-medium text-zinc-900">CRUD Menu, Varian &amp; Racikan Resep (BOM)</td>
                                <td class="py-2 px-3 text-center text-rose-500 font-bold">✗ Dibatasi</td>
                                <td class="py-2 px-3 text-center text-rose-500 font-bold">✗ Dibatasi</td>
                                <td class="py-2 px-3 text-center text-emerald-600 font-bold">✓ Akses Penuh</td>
                                <td class="py-2 px-3 text-center bg-amber-50/30 text-emerald-600 font-bold">✓ Akses Penuh</td>
                            </tr>
                            <tr class="hover:bg-zinc-50/50">
                                <td class="py-2 px-4 font-medium text-zinc-900">Stok Opname, Mutasi &amp; PO Supplier</td>
                                <td class="py-2 px-3 text-center text-rose-500 font-bold">✗ Dibatasi</td>
                                <td class="py-2 px-3 text-center text-rose-500 font-bold">✗ Dibatasi</td>
                                <td class="py-2 px-3 text-center text-emerald-600 font-bold">✓ Input &amp; Terima PO</td>
                                <td class="py-2 px-3 text-center bg-amber-50/30 text-emerald-600 font-bold">✓ Valuasi &amp; Otorisasi</td>
                            </tr>
                            <tr class="hover:bg-zinc-50/50">
                                <td class="py-2 px-4 font-medium text-zinc-900">Laporan Keuangan Harian &amp; Piutang B2B</td>
                                <td class="py-2 px-3 text-center text-rose-500 font-bold">✗ Dibatasi</td>
                                <td class="py-2 px-3 text-center text-rose-500 font-bold">✗ Dibatasi</td>
                                <td class="py-2 px-3 text-center text-emerald-600 font-bold">✓ Input Kas Masuk/Keluar</td>
                                <td class="py-2 px-3 text-center bg-amber-50/30 text-emerald-600 font-bold">✓ Audit Arus Kas</td>
                            </tr>
                            <tr class="hover:bg-zinc-50/50 bg-amber-50/20">
                                <td class="py-2 px-4 font-bold text-zinc-900">Executive Summary &amp; Profit Margin PnL</td>
                                <td class="py-2 px-3 text-center text-rose-500 font-bold">✗ Dibatasi</td>
                                <td class="py-2 px-3 text-center text-rose-500 font-bold">✗ Dibatasi</td>
                                <td class="py-2 px-3 text-center text-zinc-500 font-medium">Supervisi</td>
                                <td class="py-2 px-3 text-center bg-amber-50/40 text-amber-900 font-bold">👑 Akses Utama</td>
                            </tr>
                            <tr class="hover:bg-zinc-50/50 bg-amber-50/20">
                                <td class="py-2 px-4 font-bold text-zinc-900">Menu Engineering Matrix (Kasavana Portofolio)</td>
                                <td class="py-2 px-3 text-center text-rose-500 font-bold">✗ Dibatasi</td>
                                <td class="py-2 px-3 text-center text-rose-500 font-bold">✗ Dibatasi</td>
                                <td class="py-2 px-3 text-center text-zinc-500 font-medium">Supervisi</td>
                                <td class="py-2 px-3 text-center bg-amber-50/40 text-amber-900 font-bold">👑 Akses Utama</td>
                            </tr>
                            <tr class="hover:bg-zinc-50/50 bg-amber-50/20">
                                <td class="py-2 px-4 font-bold text-zinc-900">Valuasi Total Aset Inventori Gudang (Rp)</td>
                                <td class="py-2 px-3 text-center text-rose-500 font-bold">✗ Dibatasi</td>
                                <td class="py-2 px-3 text-center text-rose-500 font-bold">✗ Dibatasi</td>
                                <td class="py-2 px-3 text-center text-zinc-500 font-medium">Supervisi</td>
                                <td class="py-2 px-3 text-center bg-amber-50/40 text-amber-900 font-bold">👑 Akses Utama</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="flex justify-end pt-3 border-t border-zinc-100">
                    <button type="button" @click="modalRbac = false" class="px-4 py-1.5 rounded-lg bg-zinc-800 text-white font-semibold text-xs">
                        Tutup Dokumen
                    </button>
                </div>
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
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/admin/owner/audit.blade.php ENDPATH**/ ?>