<?php if (isset($component)) { $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.admin','data' => ['title' => 'Tim & Pengaturan · Sembada ERP']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Tim & Pengaturan · Sembada ERP']); ?>
    <div
        x-data="{
            tab: '<?php echo e($tabAktif); ?>',
            cariPengguna: '',
            filterPeran: 'semua',
            cariTiket: '',
            filterTiket: 'semua'
        }"
        class="space-y-6"
    >
        <!-- Header Halaman -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-zinc-900">Tim &amp; Pengaturan Toko</h1>
                <p class="text-sm text-zinc-500 mt-1">Kelola akun staf operasional, konfigurasi saluran pembayaran aktif, identitas gerai Sembada, serta pusat bantuan.</p>
            </div>
        </div>

        <!-- Tab Bar Navigasi 3 Tab -->
        <div class="border-b border-zinc-200/80 -mx-4 sm:-mx-6 px-4 sm:px-6">
            <nav class="flex space-x-6 overflow-x-auto" aria-label="Tabs">
                <!-- Tab 1: Manajemen Tim -->
                <button
                    type="button"
                    @click="tab = 'tim'; window.history.replaceState(null, null, '?tab=tim')"
                    :class="tab === 'tim' ? 'border-[#78533B] text-[#78533B] font-semibold' : 'border-transparent text-zinc-500 hover:text-zinc-700 hover:border-zinc-300 font-medium'"
                    class="py-3 px-1 border-b-2 text-sm transition flex items-center gap-2 cursor-pointer whitespace-nowrap"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <span>Tab 1: Manajemen Tim</span>
                    <span class="ml-1 px-2 py-0.5 rounded-full text-xs bg-zinc-100 text-zinc-600 font-medium tabular-nums"><?php echo e($daftarPengguna->whereIn('peran.value', ['admin', 'kasir'])->count()); ?> Staf</span>
                </button>

                <!-- Tab 2: Metode Pembayaran -->
                <button
                    type="button"
                    @click="tab = 'pembayaran'; window.history.replaceState(null, null, '?tab=pembayaran')"
                    :class="tab === 'pembayaran' ? 'border-[#78533B] text-[#78533B] font-semibold' : 'border-transparent text-zinc-500 hover:text-zinc-700 hover:border-zinc-300 font-medium'"
                    class="py-3 px-1 border-b-2 text-sm transition flex items-center gap-2 cursor-pointer whitespace-nowrap"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    <span>Tab 2: Metode Pembayaran</span>
                    <span class="ml-1 px-2 py-0.5 rounded-full text-xs bg-emerald-50 text-emerald-700 border border-emerald-200/60 font-medium">Aktif</span>
                </button>

                <!-- Tab 3: Info Outlet & Bantuan -->
                <button
                    type="button"
                    @click="tab = 'outlet'; window.history.replaceState(null, null, '?tab=outlet')"
                    :class="tab === 'outlet' ? 'border-[#78533B] text-[#78533B] font-semibold' : 'border-transparent text-zinc-500 hover:text-zinc-700 hover:border-zinc-300 font-medium'"
                    class="py-3 px-1 border-b-2 text-sm transition flex items-center gap-2 cursor-pointer whitespace-nowrap"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <span>Tab 3: Info Outlet &amp; Bantuan</span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($daftarTiket->where('status', 'terbuka')->count() > 0): ?>
                        <span class="ml-1 px-2 py-0.5 rounded-full text-xs bg-amber-500 text-white font-semibold tabular-nums"><?php echo e($daftarTiket->where('status', 'terbuka')->count()); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </button>
            </nav>
        </div>

        <!-- ========================================== -->
        <!-- TAB 1: MANAJEMEN TIM & HAK AKSES           -->
        <!-- ========================================== -->
        <div x-show="tab === 'tim'" class="space-y-6">
            <!-- Catatan Autentikasi Sistem & Status Proteksi -->
            <div x-data="{ authAktif: <?php echo e(pengaturan_situs('fitur_autentikasi_2fa', true) ? 'true' : 'false'); ?> }" class="p-4 rounded-xl border transition-all duration-300" :class="authAktif ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-rose-50 border-rose-300 text-rose-700 font-semibold'">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full flex items-center justify-center shrink-0 mt-0.5" :class="authAktif ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white'">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-wider">Catatan Autentikasi Staf (Authentication &amp; Session Integrity)</h3>
                            <p class="text-xs mt-0.5" x-text="authAktif ? 'Status Autentikasi Sistem: AKTIF. Proteksi sesi dan token keamanan berjalan untuk seluruh operator kasir, barista, dan administrator.' : 'PERINGATAN: Fitur verifikasi tambahan dinonaktifkan! Pastikan password staf diganti berkala.'"></p>
                        </div>
                    </div>
                    <button type="button" @click="authAktif = !authAktif" class="px-3.5 py-1.5 rounded-lg border text-xs font-bold transition shrink-0 self-start sm:self-auto cursor-pointer" :class="authAktif ? 'bg-white border-emerald-300 text-emerald-800 hover:bg-emerald-100' : 'bg-rose-600 border-rose-700 text-white hover:bg-rose-700'">
                        <span x-text="authAktif ? 'Proteksi Aktif (Standard)' : 'Aktifkan Proteksi'"></span>
                    </button>
                </div>
            </div>

            <!-- Filter & Search Staff -->
            <div class="bg-white rounded-xl border border-zinc-200/90 p-4 flex flex-col sm:flex-row items-center justify-between gap-3 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                <div class="flex items-center gap-1.5 text-xs font-medium">
                    <button type="button" @click="filterPeran = 'semua'" :class="filterPeran === 'semua' ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition cursor-pointer">Semua (<?php echo e($daftarPengguna->count()); ?>)</button>
                    <button type="button" @click="filterPeran = 'admin'" :class="filterPeran === 'admin' ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition cursor-pointer">Administrator</button>
                    <button type="button" @click="filterPeran = 'kasir'" :class="filterPeran === 'kasir' ? 'bg-[#78533B] text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition cursor-pointer">Kasir &amp; Barista</button>
                    <button type="button" @click="filterPeran = 'pelanggan'" :class="filterPeran === 'pelanggan' ? 'bg-zinc-700 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition cursor-pointer">Pelanggan</button>
                </div>
                <div class="relative w-full sm:w-72">
                    <input type="text" x-model="cariPengguna" placeholder="Cari nama atau email akun..." class="w-full pl-9 pr-4 py-2 rounded-lg border border-zinc-200 bg-zinc-50 text-[13px] text-zinc-900 placeholder-zinc-400 focus:border-[#78533B] focus:bg-white focus:outline-none">
                    <svg class="w-4 h-4 text-zinc-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>

            <!-- Tabel Daftar Tim & Peran -->
            <div class="bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-x-auto">
                <table class="w-full text-left text-[13px] border-collapse">
                    <thead>
                        <tr class="border-b border-zinc-200 bg-zinc-50/80 text-xs font-medium text-zinc-500">
                            <th class="py-3 px-4">Nama &amp; Email Akun</th>
                            <th class="py-3 px-4">Peran Saat Ini</th>
                            <th class="py-3 px-4">Status Akun</th>
                            <th class="py-3 px-4 text-right">Ubah Hak Akses Peran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $daftarPengguna; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $usr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $pVal = $usr->peran->value; ?>
                            <tr
                                x-show="(filterPeran === 'semua' || filterPeran === '<?php echo e($pVal); ?>') && (!cariPengguna || '<?php echo e(strtolower($usr->nama . ' ' . $usr->email)); ?>'.includes(cariPengguna.toLowerCase()))"
                                class="hover:bg-zinc-50/70 transition"
                            >
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-[#78533B]/10 text-[#78533B] font-bold text-xs flex items-center justify-center shrink-0">
                                            <?php echo e(strtoupper(substr($usr->nama, 0, 2))); ?>

                                        </div>
                                        <div>
                                            <span class="font-medium text-zinc-900 block"><?php echo e($usr->nama); ?></span>
                                            <span class="text-xs text-zinc-500"><?php echo e($usr->email); ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 <?php echo e($pVal === 'owner' ? 'bg-amber-100 text-amber-900 border border-amber-300' : ($pVal === 'admin' ? 'bg-zinc-900 text-white' : ($pVal === 'kasir' ? 'bg-orange-50 border border-orange-200 text-[#78533B]' : 'bg-zinc-100 border border-zinc-200 text-zinc-700'))); ?>">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pVal === 'owner'): ?> 👑 <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php echo e($usr->peran->label()); ?>

                                    </span>
                                </td>
                                <td class="p-4">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                        <span>Aktif</span>
                                    </span>
                                </td>
                                <td class="p-4 text-right">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pVal === 'owner'): ?>
                                        <span class="text-xs text-zinc-400 italic">Hak Akses Owner Permanen</span>
                                    <?php else: ?>
                                        <form method="POST" action="<?php echo e(route('admin.pengaturan.peran', $usr)); ?>" class="inline-flex items-center gap-2">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PUT'); ?>
                                            <select name="peran" class="rounded-lg border border-zinc-200 px-3 py-1.5 text-[13px] font-medium text-zinc-900 bg-white focus:border-[#78533B] focus:outline-none">
                                                <option value="admin" <?php if($pVal === 'admin'): echo 'selected'; endif; ?>>Administrator Toko</option>
                                                <option value="kasir" <?php if($pVal === 'kasir'): echo 'selected'; endif; ?>>Kasir &amp; Barista</option>
                                                <option value="pelanggan" <?php if($pVal === 'pelanggan'): echo 'selected'; endif; ?>>Pelanggan Umum</option>
                                            </select>
                                            <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white text-xs font-semibold transition cursor-pointer shadow-sm">
                                                Simpan
                                            </button>
                                        </form>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Rekam Jejak Audit Keamanan Singkat -->
            <div class="bg-white rounded-xl border border-zinc-200/90 p-5 space-y-3 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                <div class="flex items-center justify-between border-b border-zinc-100 pb-3">
                    <div>
                        <h2 class="text-base font-semibold text-zinc-900">Rekam Jejak Keamanan &amp; Perubahan Peran Terakhir</h2>
                        <p class="text-xs text-zinc-500 mt-0.5">Catatan aktivitas perubahan data sensitif staf dan pengaturan sistem</p>
                    </div>
                </div>
                <div class="space-y-2 text-[13px]">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $auditLogs->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="p-3 rounded-lg bg-zinc-50 border border-zinc-200/80 flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <span class="font-mono text-xs font-semibold text-zinc-900"><?php echo e($log->aksi); ?></span>
                                <span class="text-zinc-500 text-xs ml-2">Oleh: <?php echo e($log->user?->nama ?? 'Sistem'); ?> (<?php echo e($log->objek_tipe); ?>)</span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($log->alasan): ?>
                                    <p class="text-xs text-[#78533B] mt-0.5">Catatan: <?php echo e($log->alasan); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <span class="text-xs text-zinc-500"><?php echo e(waktu_wib($log->waktu)); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-xs text-zinc-400 py-3 text-center">Belum ada catatan audit log tersimpan.</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- TAB 2: METODE PEMBAYARAN                   -->
        <!-- ========================================== -->
        <div x-show="tab === 'pembayaran'" x-cloak class="space-y-6">
            <form method="POST" action="<?php echo e(route('admin.pengaturan.pembayaran')); ?>" class="space-y-6">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="bg-white rounded-xl border border-zinc-200/90 p-6 space-y-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                    <div class="border-b border-zinc-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h2 class="text-base font-semibold text-zinc-900">Konfigurasi Kanal Pembayaran Kasir &amp; Toko</h2>
                            <p class="text-xs text-zinc-500 mt-0.5">Aktifkan atau nonaktifkan saluran pembayaran dan atur nomor rekening resmi penerimaan dana.</p>
                        </div>
                        <span class="text-xs font-medium px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-800 border border-emerald-200">
                            Terintegrasi POS &amp; Web Checkout
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- 1. Tunai / Cash di Kasir -->
                        <div class="p-4 rounded-xl border border-zinc-200/90 bg-zinc-50/50 space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-sm">
                                        💵
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-sm text-zinc-900">Pembayaran Tunai (Cash)</h3>
                                        <p class="text-xs text-zinc-500">Penerimaan uang kertas/koin langsung di meja kasir</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="metode_tunai_aktif" value="1" <?php if($pengaturan['metode_tunai_aktif'] ?? '1' === '1'): echo 'checked'; endif; ?> class="sr-only peer">
                                    <div class="w-11 h-6 bg-zinc-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-zinc-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                                </label>
                            </div>
                            <div class="text-xs text-zinc-600 bg-white p-3 rounded-lg border border-zinc-200">
                                <strong>Ketentuan Kasir:</strong> Setiap penerimaan tunai wajib dicatat pada shift kasir aktif dan dihitung dalam rekonsiliasi tutup shift (uang fisik di laci kas).
                            </div>
                        </div>

                        <!-- 2. QRIS Dinamis & Statis -->
                        <div class="p-4 rounded-xl border border-zinc-200/90 bg-zinc-50/50 space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-800 flex items-center justify-center font-bold text-sm">
                                        📱
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-sm text-zinc-900">QRIS (GoPay, OVO, Dana, ShopeePay, BCA QR)</h3>
                                        <p class="text-xs text-zinc-500">Standar QR Nasional Bank Indonesia untuk POS &amp; Web</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="metode_qris_aktif" value="1" <?php if($pengaturan['metode_qris_aktif'] ?? '1' === '1'): echo 'checked'; endif; ?> class="sr-only peer">
                                    <div class="w-11 h-6 bg-zinc-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-zinc-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                                </label>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-zinc-700 mb-1">National Merchant ID (NMID / QRIS Gateway ID)</label>
                                <input type="text" name="qris_nmid" value="<?php echo e($pengaturan['qris_nmid'] ?? 'ID1020030040050'); ?>" placeholder="ID1020030040050" class="w-full rounded-lg border border-zinc-200 px-3 py-1.5 text-xs font-mono font-medium text-zinc-900 bg-white focus:border-[#78533B] focus:outline-none">
                            </div>
                        </div>

                        <!-- 3. Transfer Bank BCA -->
                        <div class="p-4 rounded-xl border border-zinc-200/90 bg-zinc-50/50 space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-800 flex items-center justify-center font-bold text-sm">
                                        🏦
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-sm text-zinc-900">Bank Central Asia (BCA)</h3>
                                        <p class="text-xs text-zinc-500">Transfer manual &amp; Virtual Account pesanan pelanggan</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="metode_transfer_bca_aktif" value="1" <?php if($pengaturan['metode_transfer_bca_aktif'] ?? '1' === '1'): echo 'checked'; endif; ?> class="sr-only peer">
                                    <div class="w-11 h-6 bg-zinc-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-zinc-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                                </label>
                            </div>
                            <div class="grid grid-cols-2 gap-2 text-xs">
                                <div>
                                    <label class="block font-medium text-zinc-700 mb-1">Nomor Rekening</label>
                                    <input type="text" name="rekening_bca_nomor" value="<?php echo e($pengaturan['rekening_bca_nomor'] ?? '8830-128-999'); ?>" class="w-full rounded-lg border border-zinc-200 px-3 py-1.5 font-mono font-semibold text-zinc-900 bg-white">
                                </div>
                                <div>
                                    <label class="block font-medium text-zinc-700 mb-1">Atas Nama Rekening</label>
                                    <input type="text" name="rekening_bca_nama" value="<?php echo e($pengaturan['rekening_bca_nama'] ?? 'PT Sembada Kopi Sejahtera'); ?>" class="w-full rounded-lg border border-zinc-200 px-3 py-1.5 font-medium text-zinc-900 bg-white">
                                </div>
                            </div>
                        </div>

                        <!-- 4. Transfer Bank Mandiri -->
                        <div class="p-4 rounded-xl border border-zinc-200/90 bg-zinc-50/50 space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-indigo-100 text-indigo-800 flex items-center justify-center font-bold text-sm">
                                        🏦
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-sm text-zinc-900">Bank Mandiri</h3>
                                        <p class="text-xs text-zinc-500">Transfer corporate &amp; pesanan katering B2B</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="metode_transfer_mandiri_aktif" value="1" <?php if($pengaturan['metode_transfer_mandiri_aktif'] ?? '1' === '1'): echo 'checked'; endif; ?> class="sr-only peer">
                                    <div class="w-11 h-6 bg-zinc-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-zinc-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                                </label>
                            </div>
                            <div class="grid grid-cols-2 gap-2 text-xs">
                                <div>
                                    <label class="block font-medium text-zinc-700 mb-1">Nomor Rekening</label>
                                    <input type="text" name="rekening_mandiri_nomor" value="<?php echo e($pengaturan['rekening_mandiri_nomor'] ?? '137-00-9821-331'); ?>" class="w-full rounded-lg border border-zinc-200 px-3 py-1.5 font-mono font-semibold text-zinc-900 bg-white">
                                </div>
                                <div>
                                    <label class="block font-medium text-zinc-700 mb-1">Atas Nama Rekening</label>
                                    <input type="text" name="rekening_mandiri_nama" value="<?php echo e($pengaturan['rekening_mandiri_nama'] ?? 'PT Sembada Kopi Sejahtera'); ?>" class="w-full rounded-lg border border-zinc-200 px-3 py-1.5 font-medium text-zinc-900 bg-white">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4 border-t border-zinc-100">
                        <button type="submit" class="rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white px-5 py-2 text-sm font-semibold transition shadow-sm cursor-pointer">
                            Simpan Konfigurasi Pembayaran
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- ========================================== -->
        <!-- TAB 3: INFO OUTLET & BANTUAN TEKNIS        -->
        <!-- ========================================== -->
        <div x-show="tab === 'outlet'" x-cloak class="space-y-6">
            <!-- 1. Form Profil & Parameter Toko -->
            <form method="POST" action="<?php echo e(route('admin.pengaturan.simpan')); ?>" class="bg-white rounded-xl border border-zinc-200/90 p-6 space-y-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="border-b border-zinc-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-semibold text-zinc-900">Profil Cabang &amp; Parameter Operasional Toko</h2>
                        <p class="text-xs text-zinc-500 mt-0.5">Identitas cabang Sembada Caffe &amp; Eatery yang dicetak pada struk kasir dan faktur pesanan.</p>
                    </div>
                    <span class="text-xs px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 font-medium">Cabang Utama Aktif</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Nama Gerai / Toko</label>
                        <input type="text" name="nama_toko" value="<?php echo e($pengaturan['nama_toko'] ?? 'Sembada Caffe & Eatery'); ?>" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-900 focus:border-[#78533B] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Tagline Gerai</label>
                        <input type="text" name="tagline" value="<?php echo e($pengaturan['tagline'] ?? 'Seduhan Hangat, Rasa yang Membumi'); ?>" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900 focus:border-[#78533B] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Telepon &amp; WhatsApp Konter</label>
                        <input type="text" name="telepon_toko" value="<?php echo e($pengaturan['telepon_toko'] ?? '0812-3456-7890'); ?>" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900 focus:border-[#78533B] focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Jam Buka (WIB)</label>
                        <input type="text" name="jam_buka" value="<?php echo e($pengaturan['jam_buka'] ?? '13:00'); ?>" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-mono font-semibold text-zinc-900">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Jam Tutup (WIB)</label>
                        <input type="text" name="jam_tutup" value="<?php echo e($pengaturan['jam_tutup'] ?? '23:00'); ?>" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-mono font-semibold text-zinc-900">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Pajak PB1 (%)</label>
                        <input type="number" min="0" max="25" name="pajak_persen" value="<?php echo e($pengaturan['pajak_persen'] ?? '11'); ?>" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-semibold tabular-nums text-zinc-900">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Biaya Layanan (Rp)</label>
                        <input type="number" min="0" max="25000" name="biaya_layanan" value="<?php echo e($pengaturan['biaya_layanan'] ?? '2000'); ?>" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-semibold tabular-nums text-zinc-900">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Alamat Lengkap Gerai</label>
                        <input type="text" name="alamat_toko" value="<?php echo e($pengaturan['alamat_toko'] ?? 'Jl. Batu Ampar 3, RT.7/RW.3, Batu Ampar, Kec. Kramat jati, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13520'); ?>" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Radius Kirim Kurir (km)</label>
                        <input type="number" name="radius_maks_km" value="<?php echo e($pengaturan['radius_maks_km'] ?? '15'); ?>" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900">
                    </div>
                </div>

                <div class="flex justify-end pt-4 border-t border-zinc-100">
                    <button type="submit" class="rounded-lg bg-zinc-900 hover:bg-[#78533B] text-white px-5 py-2 text-sm font-semibold transition shadow-sm cursor-pointer">
                        Simpan Profil Gerai
                    </button>
                </div>
            </form>

            <!-- 2. Panduan & Kontak Bantuan Teknis IT -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-[13px]">
                <div class="bg-white rounded-xl border border-zinc-200/90 p-5 space-y-2 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                    <div class="w-8 h-8 rounded-lg bg-[#78533B]/10 text-[#78533B] flex items-center justify-center font-bold text-sm">
                        📞
                    </div>
                    <h3 class="font-semibold text-sm text-zinc-900">Kontak Bantuan IT &amp; Helpdesk</h3>
                    <p class="text-zinc-600 text-xs">Untuk kendala darurat jaringan POS, sinkronisasi printer thermal, atau bug database:</p>
                    <div class="space-y-1 text-xs pt-1">
                        <p class="font-medium text-zinc-900">WhatsApp: <span class="font-mono text-[#78533B]">0811-9876-5432</span></p>
                        <p class="font-medium text-zinc-900">Email: <span class="text-zinc-700">support@sembadacaffe.id</span></p>
                        <p class="text-zinc-500">Waktu Layanan: 13:00 &mdash; 23:00 WIB</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-zinc-200/90 p-5 space-y-2 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-800 flex items-center justify-center font-bold text-sm">
                        🔄
                    </div>
                    <h3 class="font-semibold text-sm text-zinc-900">Pemotongan Bahan Baku Otomatis</h3>
                    <p class="text-zinc-600 text-xs leading-relaxed">
                        Pengurangan stok gramasi/ml bahan baku berjalan otomatis saat pesanan kasir berstatus <strong>Diproses</strong> sesuai takaran pada <strong>Tab Resep &amp; Takaran (BOM)</strong>.
                    </p>
                </div>

                <div class="bg-white rounded-xl border border-zinc-200/90 p-5 space-y-2 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-800 flex items-center justify-center font-bold text-sm">
                        📋
                    </div>
                    <h3 class="font-semibold text-sm text-zinc-900">SOP Pembatalan Transaksi (Void)</h3>
                    <p class="text-zinc-600 text-xs leading-relaxed">
                        Setiap transaksi yang dibatalkan kasir atau retur pesanan wajib memiliki alasan tertulis pada menu <strong>Penjualan</strong> guna keperluan audit dan pencegahan fraud.
                    </p>
                </div>
            </div>

            <!-- 3. Tiket Bantuan Pelanggan Masuk & Balasan Resmi -->
            <div class="bg-white rounded-xl border border-zinc-200/90 p-5 sm:p-6 space-y-4 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-zinc-100 pb-3">
                    <div>
                        <h2 class="text-base font-semibold text-zinc-900">Pusat Tiket Bantuan &amp; Masukan Pelanggan</h2>
                        <p class="text-xs text-zinc-500 mt-0.5">Tinjau pertanyaan, reservasi khusus, atau kendala pelanggan dan kirimkan balasan resmi toko.</p>
                    </div>
                    <div class="flex items-center gap-1.5 text-xs font-medium">
                        <button type="button" @click="filterTiket = 'semua'" :class="filterTiket === 'semua' ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition cursor-pointer">Semua (<?php echo e($daftarTiket->count()); ?>)</button>
                        <button type="button" @click="filterTiket = 'terbuka'" :class="filterTiket === 'terbuka' ? 'bg-amber-600 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition cursor-pointer">Menunggu Balasan</button>
                        <button type="button" @click="filterTiket = 'selesai'" :class="filterTiket === 'selesai' ? 'bg-emerald-700 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition cursor-pointer">Selesai</button>
                    </div>
                </div>

                <div class="space-y-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $daftarTiket; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php $sudahSelesai = $t->status === 'selesai'; ?>
                        <div
                            x-show="(filterTiket === 'semua' || (filterTiket === 'selesai' ? <?php echo e($sudahSelesai ? 'true' : 'false'); ?> : <?php echo e(!$sudahSelesai ? 'true' : 'false'); ?>)) && (!cariTiket || '<?php echo e(strtolower($t->nomor_tiket . ' ' . $t->subjek . ' ' . ($t->nama_pengirim ?? ''))); ?>'.includes(cariTiket.toLowerCase()))"
                            class="p-4 rounded-xl border border-zinc-200/80 bg-zinc-50/50 space-y-3 text-[13px]"
                        >
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-zinc-200/60 pb-2.5">
                                <div>
                                    <span class="font-mono font-semibold text-xs text-zinc-900"><?php echo e($t->nomor_tiket); ?></span>
                                    <span class="mx-1.5 text-zinc-300">&middot;</span>
                                    <span class="font-semibold text-[#78533B]"><?php echo e($t->subjek); ?></span>
                                    <p class="text-xs text-zinc-500 mt-0.5">
                                        Pengirim: <?php echo e($t->nama_pengirim ?? $t->user?->nama ?? 'Tamu'); ?> (<?php echo e($t->email_pengirim ?? $t->user?->email ?? '-'); ?>)
                                        &middot; <?php echo e(waktu_wib($t->created_at)); ?>

                                    </p>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold border capitalize <?php echo e($sudahSelesai ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-amber-50 border-amber-200 text-amber-800'); ?>">
                                    <?php echo e($t->status); ?>

                                </span>
                            </div>

                            <p class="text-zinc-800 leading-relaxed"><?php echo e($t->pesan); ?></p>

                            <form method="POST" action="<?php echo e(route('admin.bantuan.balas', $t)); ?>" class="flex flex-col sm:flex-row gap-2 pt-1">
                                <?php echo csrf_field(); ?>
                                <input type="text" name="balasan_admin" value="<?php echo e($t->balasan_admin); ?>" required placeholder="Tulis balasan resmi admin Sembada..." class="flex-1 rounded-lg border border-zinc-200 px-3.5 py-2 text-[13px] bg-white focus:border-[#78533B] focus:outline-none">
                                <button type="submit" class="px-4 py-2 rounded-lg bg-zinc-900 hover:bg-[#78533B] text-white text-[13px] font-semibold transition whitespace-nowrap cursor-pointer shadow-sm">
                                    <?php echo e($t->balasan_admin ? 'Perbarui Balasan' : 'Kirim Balasan Resmi'); ?>

                                </button>
                            </form>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="p-8 text-center text-xs text-zinc-400">
                            Belum ada tiket bantuan pelanggan masuk saat ini.
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\sembada\resources\views/admin/pengaturan.blade.php ENDPATH**/ ?>