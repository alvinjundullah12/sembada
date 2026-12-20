<?php if (isset($component)) { $__componentOriginal6456917f2e99b31babc9bc47ac95cabb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6456917f2e99b31babc9bc47ac95cabb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.pos','data' => ['title' => 'Pesanan & Antrean · Point of Sale Sembada','activeMenu' => 'pesanan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.pos'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Pesanan & Antrean · Point of Sale Sembada','activeMenu' => 'pesanan']); ?>

    <?php
        $pesananMap = $daftarPesanan->mapWithKeys(function ($p) {
            $statusStr = $p->status instanceof \BackedEnum ? $p->status->value : (string) $p->status;
            $layananStr = $p->jenis_layanan instanceof \BackedEnum ? $p->jenis_layanan->value : (string) $p->jenis_layanan;
            
            $statusPill = match ($statusStr) {
                'menunggu_pembayaran' => ['label' => 'Belum bayar', 'class' => 'bg-amber-100 text-amber-800 border-amber-200'],
                'lunas' => ['label' => 'Lunas · Menunggu Dibuat', 'class' => 'bg-emerald-100 text-emerald-800 border-emerald-200'],
                'diproses' => ['label' => 'Pesanan Sedang Dibuat', 'class' => 'bg-sky-100 text-sky-800 border-sky-200'],
                'siap_diambil' => ['label' => $layananStr === 'delivery' ? 'Pesanan Siap Diantar' : 'Siap Disajikan', 'class' => 'bg-teal-100 text-teal-800 border-teal-200'],
                'dikirim' => ['label' => 'Sedang Diperjalanan', 'class' => 'bg-indigo-100 text-indigo-800 border-indigo-200'],
                'selesai' => ['label' => 'Selesai', 'class' => 'bg-emerald-100 text-emerald-800 border-emerald-200'],
                'dibatalkan' => ['label' => 'Dibatalkan', 'class' => 'bg-rose-100 text-rose-800 border-rose-200'],
                default => [
                    'label' => ($p->status instanceof \App\Enums\StatusPesanan ? $p->status->label() : ucfirst($statusStr)), 
                    'class' => 'bg-zinc-100 text-zinc-700 border-zinc-200'
                ]
            };

            $layananText = match ($layananStr) {
                'dine_in' => 'Dine-in · ' . ($p->meja ? 'Meja ' . $p->meja->nomor_meja : 'Meja 05'),
                'pick_up' => 'Take away',
                'delivery' => 'Delivery',
                default => ucfirst($layananStr)
            };

            $metodeBayarText = $p->metode_bayar instanceof \App\Enums\MetodeBayar 
                ? $p->metode_bayar->label() 
                : ($p->metode_bayar ? strtoupper(str_replace('_', ' ', (string) $p->metode_bayar)) : 'Bayar di Kasir (Tunai / EDC)');

            $items = $p->items->map(function ($it) {
                return [
                    'nama' => $it->nama_produk_snapshot,
                    'varian' => $it->nama_varian_snapshot ?? 'Regular',
                    'gambar' => $it->produk ? $it->produk->urlGambar() : asset('assets/images/kopi-arenian.jpg'),
                    'qty' => (int) $it->qty,
                    'harga' => (int) $it->harga_satuan,
                    'subtotal' => (int) $it->subtotal,
                ];
            });

            return [$p->id => [
                'id' => $p->id,
                'kode' => $p->kode,
                'waktu' => $p->created_at->isoFormat('dddd, D MMM Y · HH.mm'),
                'status' => $statusStr,
                'status_label' => $statusPill['label'],
                'status_class' => $statusPill['class'],
                'pelanggan' => $p->nama_pemesan,
                'telepon' => $p->telepon_pemesan,
                'member_tier' => $p->user?->member?->tier?->value,
                'layanan' => $layananText,
                'jenis_layanan' => $layananStr,
                'pengiriman_status' => $p->pengiriman?->status,
                'pengiriman_tiba_pada' => $p->pengiriman?->tiba_pada?->format('H.i'),
                'kasir' => $p->kasir->nama ?? 'Nadia Putri (Kasir & Barista)',
                'metode_bayar' => $metodeBayarText,
                'items' => $items,
                'items_count' => $items->count(),
                'catatan' => $p->catatan ?: 'Belum ada catatan tambahan.',
                'subtotal' => (int) $p->subtotal,
                'pajak' => (int) $p->pajak,
                'diskon' => (int) $p->diskon,
                'total_akhir' => (int) $p->total_akhir,
                'url_struk' => route('admin.pesanan.struk-pdf', $p->kode),
                'url_update_status' => route('admin.pos.pesanan.status', $p->id),
            ]];
        });
    ?>

    <div x-data="{
        modalDetailTerbuka: false,
        modeBayar: false,
        pesananMap: <?php echo \Illuminate\Support\Js::from($pesananMap)->toHtml() ?>,
        pesananAktif: null,
        uangDiterima: 0,
        formatRupiah(val) {
            return 'Rp' + Number(val || 0).toLocaleString('id-ID');
        },
        bukaDetail(id) {
            if (this.pesananMap[id]) {
                this.pesananAktif = this.pesananMap[id];
                this.uangDiterima = this.pesananAktif.total_akhir;
                this.modeBayar = false;
                this.modalDetailTerbuka = true;
            }
        },
        tutupDetail() {
            this.modalDetailTerbuka = false;
            this.modeBayar = false;
        },
        hitungKembalian() {
            if (!this.pesananAktif) return 0;
            return Math.max(0, Number(this.uangDiterima || 0) - this.pesananAktif.total_akhir);
        },
        setUangDiterima(nominal) {
            this.uangDiterima = Number(nominal);
        }
    }"
    x-init="
        const selId = '<?php echo e(request('selected_id', '')); ?>';
        if (selId && pesananMap[selId]) {
            bukaDetail(selId);
        }
    "
    class="flex-1 flex flex-col overflow-hidden w-full h-full bg-[#FAF9F6]">

        
        <div class="p-6 pb-4 border-b border-zinc-200/80 bg-[#FAF9F6] shrink-0">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h1 class="text-2xl font-bold text-zinc-900 tracking-tight">Pesanan</h1>
                    <p class="text-xs text-zinc-500 mt-0.5">Pantau antrean pesanan kafe dan klik pesanan untuk melihat rincian.</p>
                </div>

                <a href="<?php echo e(route('admin.pos.kasir')); ?>"
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#78533B] hover:bg-[#634430] active:scale-[0.98] text-white text-xs font-bold shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Pesanan baru</span>
                </a>
            </div>

            
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4">
                
                <div class="bg-white p-4 rounded-2xl border border-zinc-200 shadow-sm flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold text-zinc-500 block">Belum bayar</span>
                        <div class="text-2xl font-black text-amber-600 mt-1"><?php echo e($kpiBelumBayar); ?></div>
                        <span class="text-[11px] text-zinc-400 mt-0.5 block">Termasuk pesanan tersimpan</span>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-lg">
                        ⏳
                    </div>
                </div>

                
                <div class="bg-white p-4 rounded-2xl border border-zinc-200 shadow-sm flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold text-zinc-500 block">Sedang diproses</span>
                        <div class="text-2xl font-black text-sky-600 mt-1"><?php echo e($kpiDiproses); ?></div>
                        <span class="text-[11px] text-zinc-400 mt-0.5 block">Sudah dikirim ke barista/dapur</span>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center font-bold text-lg">
                        ☕
                    </div>
                </div>

                
                <div class="bg-white p-4 rounded-2xl border border-zinc-200 shadow-sm flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold text-zinc-500 block">Siap disajikan</span>
                        <div class="text-2xl font-black text-teal-600 mt-1"><?php echo e($kpiSiap); ?></div>
                        <span class="text-[11px] text-zinc-400 mt-0.5 block">Menunggu diambil pelanggan/kurir</span>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center font-bold text-lg">
                        🔔
                    </div>
                </div>
            </div>

            
            <form method="GET" action="<?php echo e(route('admin.pos.pesanan')); ?>" class="flex items-center gap-2 mb-3">
                <input type="hidden" name="status" value="<?php echo e($filterStatus); ?>">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-zinc-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" 
                           name="q" 
                           value="<?php echo e($cari); ?>"
                           placeholder="Cari nomor pesanan, nama pemesan, atau meja..."
                           class="w-full pl-10 pr-4 py-2.5 text-sm bg-white border border-zinc-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#78533B]/30 focus:border-[#78533B] shadow-sm transition placeholder:text-zinc-400">
                </div>

                <select name="tanggal" 
                        onchange="this.form.submit()"
                        class="px-3.5 py-2.5 text-xs font-semibold bg-white border border-zinc-300 rounded-xl text-zinc-700 focus:outline-none shadow-sm cursor-pointer">
                    <option value="hari_ini" <?php echo e($filterTanggal === 'hari_ini' ? 'selected' : ''); ?>>Hari ini</option>
                    <option value="kemarin" <?php echo e($filterTanggal === 'kemarin' ? 'selected' : ''); ?>>Kemarin</option>
                    <option value="7_hari" <?php echo e($filterTanggal === '7_hari' ? 'selected' : ''); ?>>7 Hari terakhir</option>
                    <option value="semua" <?php echo e($filterTanggal === 'semua' ? 'selected' : ''); ?>>Semua riwayat</option>
                </select>
            </form>

            
            <div class="flex items-center gap-2 overflow-x-auto pos-scroll pb-1 text-xs font-semibold">
                <a href="<?php echo e(route('admin.pos.pesanan', ['status' => 'semua', 'tanggal' => $filterTanggal, 'q' => $cari])); ?>"
                   class="px-4 py-2 rounded-xl transition shrink-0 <?php echo e($filterStatus === 'semua' ? 'bg-[#78533B] text-white shadow-sm font-bold' : 'bg-white text-zinc-600 hover:bg-zinc-100 border border-zinc-200'); ?>">
                    Semua · <?php echo e($totalSemua); ?>

                </a>
                <a href="<?php echo e(route('admin.pos.pesanan', ['status' => 'belum_bayar', 'tanggal' => $filterTanggal, 'q' => $cari])); ?>"
                   class="px-4 py-2 rounded-xl transition shrink-0 <?php echo e($filterStatus === 'belum_bayar' ? 'bg-[#78533B] text-white shadow-sm font-bold' : 'bg-white text-zinc-600 hover:bg-zinc-100 border border-zinc-200'); ?>">
                    Belum bayar · <?php echo e($kpiBelumBayar); ?>

                </a>
                <a href="<?php echo e(route('admin.pos.pesanan', ['status' => 'lunas', 'tanggal' => $filterTanggal, 'q' => $cari])); ?>"
                   class="px-4 py-2 rounded-xl transition shrink-0 <?php echo e($filterStatus === 'lunas' ? 'bg-[#78533B] text-white shadow-sm font-bold' : 'bg-white text-zinc-600 hover:bg-zinc-100 border border-zinc-200'); ?>">
                    Lunas · <?php echo e($kpiLunas ?? 0); ?>

                </a>
                <a href="<?php echo e(route('admin.pos.pesanan', ['status' => 'diproses', 'tanggal' => $filterTanggal, 'q' => $cari])); ?>"
                   class="px-4 py-2 rounded-xl transition shrink-0 <?php echo e($filterStatus === 'diproses' ? 'bg-[#78533B] text-white shadow-sm font-bold' : 'bg-white text-zinc-600 hover:bg-zinc-100 border border-zinc-200'); ?>">
                    Diproses · <?php echo e($kpiDiproses); ?>

                </a>
                <a href="<?php echo e(route('admin.pos.pesanan', ['status' => 'siap', 'tanggal' => $filterTanggal, 'q' => $cari])); ?>"
                   class="px-4 py-2 rounded-xl transition shrink-0 <?php echo e($filterStatus === 'siap' ? 'bg-[#78533B] text-white shadow-sm font-bold' : 'bg-white text-zinc-600 hover:bg-zinc-100 border border-zinc-200'); ?>">
                    Siap · <?php echo e($kpiSiap); ?>

                </a>
                <a href="<?php echo e(route('admin.pos.pesanan', ['status' => 'selesai', 'tanggal' => $filterTanggal, 'q' => $cari])); ?>"
                   class="px-4 py-2 rounded-xl transition shrink-0 <?php echo e($filterStatus === 'selesai' ? 'bg-[#78533B] text-white shadow-sm font-bold' : 'bg-white text-zinc-600 hover:bg-zinc-100 border border-zinc-200'); ?>">
                    Selesai · <?php echo e($kpiSelesai); ?>

                </a>
            </div>
        </div>

        
        <div class="flex-1 overflow-y-auto pos-scroll p-6 pt-4">
            <div class="bg-white rounded-2xl border border-zinc-200 shadow-sm overflow-hidden">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-zinc-200 text-zinc-400 font-bold uppercase tracking-wider bg-zinc-50/70">
                            <th class="py-3.5 px-5">PESANAN</th>
                            <th class="py-3.5 px-5">PELANGGAN / LAYANAN</th>
                            <th class="py-3.5 px-5 hidden md:table-cell">RINGKASAN ITEM</th>
                            <th class="py-3.5 px-5">TOTAL TAGIHAN</th>
                            <th class="py-3.5 px-5">STATUS</th>
                            <th class="py-3.5 px-5 text-right">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $daftarPesanan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pesanan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $statusStr = $pesanan->status instanceof \BackedEnum ? $pesanan->status->value : (string) $pesanan->status;
                                $layananStr = $pesanan->jenis_layanan instanceof \BackedEnum ? $pesanan->jenis_layanan->value : (string) $pesanan->jenis_layanan;
                                $statusPill = match ($statusStr) {
                                    'menunggu_pembayaran' => ['label' => 'Belum bayar', 'class' => 'bg-amber-100 text-amber-800 border-amber-200'],
                                    'lunas' => ['label' => 'Lunas · Perlu Diproses', 'class' => 'bg-emerald-100 text-emerald-800 border-emerald-200'],
                                    'diproses' => ['label' => 'Diproses', 'class' => 'bg-sky-100 text-sky-800 border-sky-200'],
                                    'siap_diambil' => ['label' => 'Siap', 'class' => 'bg-teal-100 text-teal-800 border-teal-200'],
                                    'selesai' => ['label' => 'Selesai', 'class' => 'bg-emerald-100 text-emerald-800 border-emerald-200'],
                                    'dibatalkan' => ['label' => 'Dibatalkan', 'class' => 'bg-rose-100 text-rose-800 border-rose-200'],
                                    default => ['label' => ($pesanan->status instanceof \App\Enums\StatusPesanan ? $pesanan->status->label() : ucfirst($statusStr)), 'class' => 'bg-zinc-100 text-zinc-700 border-zinc-200']
                                };
                                $layananText = match ($layananStr) {
                                    'dine_in' => 'Dine-in · ' . ($pesanan->meja ? 'Meja ' . $pesanan->meja->nomor_meja : 'Meja 05'),
                                    'pick_up' => 'Take away',
                                    'delivery' => 'Delivery',
                                    default => ucfirst($layananStr)
                                };
                                $ringkasanItem = $pesanan->items->map(fn($i) => "{$i->qty}x {$i->nama_produk_snapshot}")->take(2)->join(', ');
                                if ($pesanan->items->count() > 2) {
                                    $ringkasanItem .= ' +' . ($pesanan->items->count() - 2) . ' lainnya';
                                }
                            ?>
                            <tr @click="bukaDetail('<?php echo e($pesanan->id); ?>')"
                                class="cursor-pointer transition hover:bg-[#78533B]/5 group">
                                
                                
                                <td class="py-4 px-5 font-medium">
                                    <div class="font-black text-sm text-zinc-900 group-hover:text-[#78533B] transition flex items-center gap-1.5">
                                        <span>#<?php echo e($pesanan->kode); ?></span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan->kasir_id === null): ?>
                                            <span class="text-[10px] font-extrabold uppercase px-1.5 py-0.5 rounded bg-rose-100 text-rose-700 border border-rose-200">
                                                Online
                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <div class="text-[11px] text-zinc-400 mt-0.5">
                                        <?php echo e($pesanan->created_at->format('H.i')); ?> · <?php echo e($pesanan->items->count()); ?> item
                                    </div>
                                </td>

                                
                                <td class="py-4 px-5">
                                    <div class="font-bold text-zinc-900 text-xs flex items-center gap-1.5">
                                        <span><?php echo e($pesanan->nama_pemesan); ?></span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pesanan->user?->member): ?>
                                            <span class="text-[10px] font-extrabold uppercase px-1.5 py-0.2 rounded bg-amber-100 text-amber-800">
                                                <?php echo e($pesanan->user->member->tier->value); ?>

                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <div class="text-[11px] text-zinc-500 mt-0.5"><?php echo e($layananText); ?></div>
                                </td>

                                
                                <td class="py-4 px-5 hidden md:table-cell text-zinc-600 max-w-xs truncate text-[11.5px]">
                                    <?php echo e($ringkasanItem); ?>

                                </td>

                                
                                <td class="py-4 px-5 font-extrabold text-sm text-zinc-900">
                                    <div>Rp<?php echo e(number_format($pesanan->total_akhir, 0, ',', '.')); ?></div>
                                    <div class="text-[10.5px] font-medium text-zinc-400 mt-0.5">
                                        <?php echo e($pesanan->metode_bayar instanceof \App\Enums\MetodeBayar ? $pesanan->metode_bayar->label() : ($pesanan->metode_bayar ? strtoupper(str_replace('_', ' ', (string) $pesanan->metode_bayar)) : 'Bayar Kasir')); ?>

                                    </div>
                                </td>

                                
                                <td class="py-4 px-5">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-bold border <?php echo e($statusPill['class']); ?>">
                                        <?php echo e($statusPill['label']); ?>

                                    </span>
                                </td>

                                
                                <td class="py-4 px-5 text-right">
                                    <button type="button" 
                                            @click.stop="bukaDetail('<?php echo e($pesanan->id); ?>')"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-zinc-100 group-hover:bg-[#78533B] text-zinc-700 group-hover:text-white text-xs font-bold transition shadow-sm">
                                        <span>Rincian</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="py-16 text-center text-xs text-zinc-400">
                                    <div class="w-12 h-12 rounded-2xl bg-zinc-100 text-zinc-400 flex items-center justify-center mx-auto mb-2 text-xl font-bold">
                                        🔍
                                    </div>
                                    <p class="font-medium text-zinc-600">Tidak ada pesanan yang sesuai dengan filter.</p>
                                    <p class="text-[11px] text-zinc-400 mt-1">Coba ganti filter tanggal atau status di atas.</p>
                                </td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>

            
            <div class="mt-4 text-xs text-zinc-400 flex items-center justify-between">
                <span>Menampilkan <?php echo e($daftarPesanan->count()); ?> dari <?php echo e($totalSemua); ?> pesanan</span>
                <div class="flex items-center gap-1 text-[11px]">
                    <span class="px-2.5 py-1 rounded bg-zinc-200/80 text-zinc-700 font-bold">Hal 1</span>
                </div>
            </div>
        </div>

        
        
        
        <div x-cloak 
             x-show="modalDetailTerbuka"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-black/60 backdrop-blur-sm overflow-y-auto">
            
            <div @click.away="tutupDetail()"
                 @keydown.escape.window="tutupDetail()"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-3"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-3"
                 class="relative w-full max-w-xl bg-white rounded-3xl shadow-2xl border border-zinc-200 overflow-hidden flex flex-col max-h-[92vh] my-auto">

                <template x-if="pesananAktif">
                    <div class="flex-1 flex flex-col overflow-hidden">
                        
                        
                        <div class="p-6 pb-4 border-b border-zinc-100 shrink-0 bg-[#FAF9F6]">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h2 class="font-black text-xl text-zinc-900 tracking-tight" x-text="'Pesanan #' + pesananAktif.kode"></h2>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-bold border"
                                              :class="pesananAktif.status_class"
                                              x-text="pesananAktif.status_label">
                                        </span>
                                    </div>
                                    <span class="text-xs text-zinc-400 mt-1 block" x-text="pesananAktif.waktu"></span>
                                </div>

                                <button type="button" 
                                        @click="tutupDetail()" 
                                        class="w-8 h-8 rounded-full bg-zinc-200/80 hover:bg-zinc-300 text-zinc-600 hover:text-zinc-900 flex items-center justify-center font-bold text-sm transition">
                                    ✕
                                </button>
                            </div>

                            
                            <div class="grid grid-cols-2 gap-3 mt-4 pt-3.5 border-t border-zinc-200/70 text-xs">
                                <div class="bg-white p-2.5 rounded-xl border border-zinc-200/80 shadow-xs">
                                    <span class="text-zinc-400 block text-[11px]">Pelanggan</span>
                                    <div class="font-bold text-zinc-900 flex items-center gap-1 mt-0.5">
                                        <span x-text="pesananAktif.pelanggan"></span>
                                        <template x-if="pesananAktif.member_tier">
                                            <span class="text-[9.5px] font-extrabold uppercase px-1.5 py-0.2 rounded bg-amber-100 text-amber-800"
                                                  x-text="pesananAktif.member_tier"></span>
                                        </template>
                                    </div>
                                </div>
                                <div class="bg-white p-2.5 rounded-xl border border-zinc-200/80 shadow-xs">
                                    <span class="text-zinc-400 block text-[11px]">Layanan</span>
                                    <span class="font-bold text-zinc-900 block mt-0.5" x-text="pesananAktif.layanan"></span>
                                </div>
                                <div class="bg-white p-2.5 rounded-xl border border-zinc-200/80 shadow-xs">
                                    <span class="text-zinc-400 block text-[11px]">Kasir</span>
                                    <span class="font-medium text-zinc-800 block mt-0.5 truncate" x-text="pesananAktif.kasir"></span>
                                </div>
                                <div class="bg-white p-2.5 rounded-xl border border-zinc-200/80 shadow-xs">
                                    <span class="text-zinc-400 block text-[11px]">Metode Bayar</span>
                                    <span class="font-medium text-zinc-800 block mt-0.5 truncate" x-text="pesananAktif.metode_bayar"></span>
                                </div>
                            </div>
                        </div>

                        
                        <div class="flex-1 overflow-y-auto pos-scroll p-6 space-y-4">
                            
                            
                            <div x-show="!modeBayar" class="space-y-4">
                                <div class="flex items-center justify-between text-xs font-bold text-zinc-500 uppercase tracking-wider">
                                    <span>Detail pesanan · <span x-text="pesananAktif.items_count"></span> item</span>
                                    <span class="text-zinc-400 font-normal normal-case">Periksa item racikan</span>
                                </div>

                                
                                <div class="space-y-2.5">
                                    <template x-for="(item, idx) in pesananAktif.items" :key="idx">
                                        <div class="flex items-start gap-3 p-3 rounded-2xl border border-zinc-200 bg-white shadow-xs">
                                            <div class="w-12 h-12 rounded-xl bg-zinc-100 overflow-hidden shrink-0 border border-zinc-200/80">
                                                <img :src="item.gambar" 
                                                     :alt="item.nama" 
                                                     class="w-full h-full object-cover">
                                            </div>

                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-start justify-between gap-2">
                                                    <h4 class="font-bold text-xs text-zinc-900 truncate" x-text="item.nama"></h4>
                                                    <span class="font-extrabold text-xs text-zinc-900 shrink-0" x-text="formatRupiah(item.subtotal)"></span>
                                                </div>
                                                <div class="text-[11px] text-zinc-400 mt-0.5" x-text="item.varian"></div>
                                                <div class="text-[11px] text-zinc-500 mt-1 font-medium">
                                                    <span x-text="item.qty"></span> × <span x-text="formatRupiah(item.harga)"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>

                                
                                <div class="p-3.5 rounded-2xl bg-amber-50/60 border border-amber-200/70 text-xs text-amber-900">
                                    <span class="font-bold block mb-0.5">Catatan pesanan:</span>
                                    <span x-text="pesananAktif.catatan"></span>
                                </div>

                                
                                <div class="p-4 rounded-2xl bg-zinc-50 border border-zinc-200/80 space-y-2 text-xs">
                                    <div class="flex items-center justify-between text-zinc-500">
                                        <span>Subtotal</span>
                                        <span class="font-semibold text-zinc-800" x-text="formatRupiah(pesananAktif.subtotal)"></span>
                                    </div>
                                    <div class="flex items-center justify-between text-zinc-500">
                                        <span>Pajak restoran (10%)</span>
                                        <span class="font-semibold text-zinc-800" x-text="formatRupiah(pesananAktif.pajak)"></span>
                                    </div>
                                    <template x-if="pesananAktif.diskon > 0">
                                        <div class="flex items-center justify-between text-emerald-600 font-bold">
                                            <span>Diskon Promo</span>
                                            <span x-text="'- ' + formatRupiah(pesananAktif.diskon)"></span>
                                        </div>
                                    </template>
                                    <div class="pt-2 border-t border-zinc-200 flex items-baseline justify-between">
                                        <span class="font-black text-sm text-zinc-900">Total tagihan</span>
                                        <span class="font-black text-2xl text-zinc-900" x-text="formatRupiah(pesananAktif.total_akhir)"></span>
                                    </div>
                                </div>
                            </div>

                            
                            <div x-show="modeBayar" class="space-y-4">
                                <div class="p-4 bg-zinc-900 text-white rounded-2xl flex items-center justify-between shadow-md">
                                    <div>
                                        <span class="text-xs text-zinc-400 block">Total Tagihan Pesanan</span>
                                        <span class="text-2xl font-black text-white" x-text="formatRupiah(pesananAktif.total_akhir)"></span>
                                    </div>
                                    <button type="button" @click="modeBayar = false" class="text-xs text-amber-300 hover:text-white underline">
                                        ← Kembali ke rincian
                                    </button>
                                </div>

                                <form method="POST" :action="pesananAktif.url_update_status" class="space-y-3.5">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="status" value="lunas">
                                    <input type="hidden" name="uang_diterima" :value="uangDiterima">

                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 mb-1.5">
                                            Nominal Uang Tunai Diterima (Rp)
                                        </label>
                                        <input type="number" 
                                               x-model.number="uangDiterima"
                                               class="w-full text-lg font-black p-3 bg-zinc-50 border border-zinc-300 rounded-xl focus:ring-2 focus:ring-[#78533B]/30 focus:border-[#78533B] outline-none">
                                    </div>

                                    
                                    <div class="grid grid-cols-4 gap-2 text-xs font-bold">
                                        <button type="button" @click="setUangDiterima(pesananAktif.total_akhir)" class="py-2 px-1 rounded-xl bg-zinc-100 hover:bg-zinc-200 text-zinc-800 transition">
                                            Uang Pas
                                        </button>
                                        <button type="button" @click="setUangDiterima(50000)" class="py-2 px-1 rounded-xl bg-zinc-100 hover:bg-zinc-200 text-zinc-800 transition">
                                            50.000
                                        </button>
                                        <button type="button" @click="setUangDiterima(100000)" class="py-2 px-1 rounded-xl bg-zinc-100 hover:bg-zinc-200 text-zinc-800 transition">
                                            100.000
                                        </button>
                                        <button type="button" @click="setUangDiterima(200000)" class="py-2 px-1 rounded-xl bg-zinc-100 hover:bg-zinc-200 text-zinc-800 transition">
                                            200.000
                                        </button>
                                    </div>

                                    
                                    <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center justify-between text-emerald-900">
                                        <span class="text-xs font-bold">Kembalian:</span>
                                        <span class="text-xl font-black" x-text="formatRupiah(hitungKembalian())"></span>
                                    </div>

                                    <div class="pt-2 flex gap-2">
                                        <button type="button" 
                                                @click="modeBayar = false" 
                                                class="flex-1 py-3 rounded-xl border border-zinc-300 text-xs font-bold text-zinc-700 hover:bg-zinc-50 transition">
                                            Batal
                                        </button>
                                        <button type="submit" 
                                                :disabled="uangDiterima < pesananAktif.total_akhir"
                                                class="flex-1 py-3 rounded-xl bg-[#78533B] hover:bg-[#634430] text-white text-xs font-bold shadow-md transition disabled:opacity-50 disabled:cursor-not-allowed">
                                            Konfirmasi Pembayaran Selesai
                                        </button>
                                    </div>
                                </form>
                            </div>

                        </div>

                        
                        <div x-show="!modeBayar" class="p-6 pt-3 border-t border-zinc-200/80 bg-white shrink-0">
                            
                            
                            <div class="space-y-2">
                                
                                <template x-if="pesananAktif.status === 'menunggu_pembayaran'">
                                    <div class="space-y-2">
                                        <button type="button"
                                                @click="modeBayar = true; uangDiterima = pesananAktif.total_akhir;"
                                                class="w-full py-3.5 rounded-xl bg-[#78533B] hover:bg-[#634430] active:scale-[0.98] text-white text-xs font-bold transition shadow-md flex items-center justify-center gap-2">
                                            <span>💳 Lanjutkan Pembayaran</span>
                                            <span class="opacity-80" x-text="'(' + formatRupiah(pesananAktif.total_akhir) + ')'"></span>
                                        </button>

                                        <div class="flex gap-2">
                                            <a :href="'<?php echo e(route('admin.pos.kasir')); ?>?edit_pesanan_id=' + pesananAktif.id"
                                               class="flex-1 py-2.5 text-center rounded-xl border border-zinc-300 text-xs font-bold text-zinc-700 hover:bg-zinc-50 transition flex items-center justify-center gap-1.5 active:scale-95 shadow-sm">
                                                <svg class="w-3.5 h-3.5 text-[#78533B]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                <span>Ubah Pesanan di Kasir</span>
                                            </a>

                                            <form method="POST" :action="pesananAktif.url_update_status" class="flex-1">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="status" value="dibatalkan">
                                                <button type="submit" 
                                                        onclick="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')"
                                                        class="w-full py-2.5 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-bold transition">
                                                    Batalkan Pesanan
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </template>

                                
                                <template x-if="pesananAktif.status === 'lunas'">
                                    <div class="space-y-2">
                                        <form method="POST" :action="pesananAktif.url_update_status">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="status" value="diproses">
                                            <button type="submit"
                                                    style="background-color: #B45309; color: #FFFFFF;"
                                                    class="w-full py-3.5 rounded-xl hover:opacity-90 text-xs font-bold transition shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                                                <span>☕ Konfirmasi: Pesanan Sedang Dibuat</span>
                                            </button>
                                        </form>

                                        <a :href="pesananAktif.url_struk" target="_blank"
                                           class="w-full block text-center py-2.5 rounded-xl border border-zinc-300 text-xs font-bold text-zinc-700 hover:bg-zinc-50 transition">
                                            🖨️ Cetak Tiket Dapur / Struk
                                        </a>
                                    </div>
                                </template>

                                
                                <template x-if="pesananAktif.status === 'diproses'">
                                    <div class="space-y-2">
                                        <form method="POST" :action="pesananAktif.url_update_status">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="status" value="siap_diambil">
                                            <button type="submit"
                                                    style="background-color: #0D9488; color: #FFFFFF;"
                                                    class="w-full py-3.5 rounded-xl hover:opacity-90 text-xs font-bold transition shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                                                <span x-text="pesananAktif.jenis_layanan === 'delivery' ? '📦 Konfirmasi: Pesanan Siap Diantar' : '🔔 Konfirmasi: Pesanan Siap Disajikan'"></span>
                                            </button>
                                        </form>

                                        <a :href="pesananAktif.url_struk" target="_blank"
                                           class="w-full block text-center py-2.5 rounded-xl border border-zinc-300 text-xs font-bold text-zinc-700 hover:bg-zinc-50 transition">
                                            🖨️ Cetak Tiket Dapur / Struk
                                        </a>
                                    </div>
                                </template>

                                
                                <template x-if="pesananAktif.status === 'siap_diambil'">
                                    <div class="space-y-2">
                                        <template x-if="pesananAktif.jenis_layanan === 'delivery'">
                                            <form method="POST" :action="pesananAktif.url_update_status">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="status" value="dikirim">
                                                <button type="submit"
                                                        style="background-color: #4F46E5; color: #FFFFFF;"
                                                        class="w-full py-3.5 rounded-xl hover:opacity-90 text-xs font-bold transition shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                                                    <span>🛵 Konfirmasi: Pesanan Sedang Diperjalanan</span>
                                                </button>
                                            </form>
                                        </template>
                                        <template x-if="pesananAktif.jenis_layanan !== 'delivery'">
                                            <form method="POST" :action="pesananAktif.url_update_status">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="status" value="selesai">
                                                <button type="submit"
                                                        style="background-color: #059669; color: #FFFFFF;"
                                                        class="w-full py-3.5 rounded-xl hover:opacity-90 text-xs font-bold transition shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                                                    <span>✅ Selesaikan Pelayanan Pesanan</span>
                                                </button>
                                            </form>
                                        </template>

                                        <a :href="pesananAktif.url_struk" target="_blank"
                                           class="w-full block text-center py-2.5 rounded-xl border border-zinc-300 text-xs font-bold text-zinc-700 hover:bg-zinc-50 transition">
                                            🖨️ Cetak Struk Pelanggan
                                        </a>
                                    </div>
                                </template>

                                
                                <template x-if="pesananAktif.status === 'dikirim'">
                                    <div class="space-y-2">
                                        <template x-if="pesananAktif.jenis_layanan === 'delivery' && pesananAktif.pengiriman_status !== 'tiba'">
                                            <div class="space-y-2">
                                                <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-[11px] leading-relaxed">
                                                    <div class="font-bold">⏳ Menunggu Konfirmasi Pelanggan</div>
                                                    <div>Pelanggan harus menekan tombol <strong>"Pesanan Sudah Diterima"</strong> di halaman lacak/konfirmasi terlebih dahulu sebelum kasir menyelesaikan pesanan ini.</div>
                                                </div>
                                                <button type="button"
                                                        disabled
                                                        class="w-full py-3.5 rounded-xl bg-zinc-200 text-zinc-500 text-xs font-bold flex items-center justify-center gap-2 cursor-not-allowed">
                                                    <span>🔒 Menunggu Pelanggan Konfirmasi Diterima</span>
                                                </button>
                                            </div>
                                        </template>

                                        <template x-if="pesananAktif.jenis_layanan !== 'delivery' || pesananAktif.pengiriman_status === 'tiba'">
                                            <div class="space-y-2">
                                                <template x-if="pesananAktif.jenis_layanan === 'delivery' && pesananAktif.pengiriman_status === 'tiba'">
                                                    <div class="p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-semibold">
                                                        ✓ Pelanggan sudah mengonfirmasi pesanan diterima <span x-show="pesananAktif.pengiriman_tiba_pada" x-text="'(pukul ' + pesananAktif.pengiriman_tiba_pada + ' WIB)'"></span>.
                                                    </div>
                                                </template>
                                                <form method="POST" :action="pesananAktif.url_update_status">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="status" value="selesai">
                                                    <button type="submit"
                                                            style="background-color: #059669; color: #FFFFFF;"
                                                            class="w-full py-3.5 rounded-xl hover:opacity-90 text-xs font-bold transition shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                                                        <span>✅ Konfirmasi: Pesanan Diterima &amp; Selesai</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </template>

                                        <a :href="pesananAktif.url_struk" target="_blank"
                                           class="w-full block text-center py-2.5 rounded-xl border border-zinc-300 text-xs font-bold text-zinc-700 hover:bg-zinc-50 transition">
                                            🖨️ Cetak Struk Pelanggan
                                        </a>
                                    </div>
                                </template>

                                
                                <template x-if="pesananAktif.status === 'selesai' || pesananAktif.status === 'dibatalkan'">
                                    <div class="space-y-2">
                                        <a :href="pesananAktif.url_struk" target="_blank"
                                           class="w-full block text-center py-3 rounded-xl border border-zinc-300 text-xs font-bold text-zinc-700 hover:bg-zinc-50 transition">
                                            🖨️ Cetak Ulang Struk (PDF)
                                        </a>
                                    </div>
                                </template>
                            </div>

                            <div class="text-[11px] text-zinc-400 text-center mt-2.5">
                                Pesanan dikirim ke dapur setelah pembayaran dikonfirmasi.
                            </div>
                        </div>

                    </div>
                </template>

            </div>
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
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/admin/pos/pesanan.blade.php ENDPATH**/ ?>