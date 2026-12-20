<?php if (isset($component)) { $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.admin','data' => ['title' => 'Inventori, Stok & Bill of Materials · Sembada ERP']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Inventori, Stok & Bill of Materials · Sembada ERP']); ?>
    <?php
        $bomProdukJson = $daftarProdukBom->map(function ($p) {
            $hppResep = (int) round($p->resep->sum(fn ($r) => (float) $r->takaran * (int) ($r->bahanBaku?->harga_beli_per_satuan ?? 0)));
            $hppTampil = $p->resep->isNotEmpty() && $hppResep > 0 ? $hppResep : (int) $p->hpp;
            $marginPersen = $p->harga_dasar > 0 ? (int) round((($p->harga_dasar - $hppTampil) / $p->harga_dasar) * 100) : 0;

            return [
                'id' => $p->id,
                'sku' => $p->sku,
                'nama' => $p->nama,
                'kategori_id' => $p->kategori_id,
                'kategori_nama' => $p->kategori?->nama ?? 'Umum',
                'harga_dasar' => (int) $p->harga_dasar,
                'hpp_hitung' => $hppTampil,
                'margin_persen' => $marginPersen,
                'jumlah_bahan' => $p->resep->count(),
                'action_url' => route('admin.produk.resep-batch', $p),
                'bahan_teks' => $p->resep->map(fn ($r) => $r->bahanBaku?->nama)->filter()->implode(', '),
                'items' => $p->resep->map(fn ($r) => [
                    'bahan_baku_id' => $r->bahan_baku_id,
                    'takaran' => (float) $r->takaran,
                ])->values()->all(),
            ];
        })->values();

        $bahanJson = $daftarBahan->map(fn ($b) => [
            'id' => $b->id,
            'sku' => $b->sku,
            'nama' => $b->nama,
            'satuan' => $b->satuan,
            'harga_beli' => (int) $b->harga_beli_per_satuan,
            'stok' => (float) $b->stok_saat_ini,
        ])->values();

        $bahanKritisCount = $daftarBahan->filter(fn ($b) => $b->apakahKritis())->count();
        $estimasiHppRataRata = $bomProdukJson->count() > 0 ? (int) round($bomProdukJson->avg('hpp_hitung')) : 0;

        $daftarWaste = $riwayatMutasi->filter(fn ($m) =>
            in_array($m->jenis, ['keluar_rusak', 'keluar', 'penyesuaian_negatif', 'waste']) ||
            str_contains(strtolower($m->keterangan ?? ''), 'waste') ||
            str_contains(strtolower($m->keterangan ?? ''), 'rusak') ||
            str_contains(strtolower($m->keterangan ?? ''), 'basi') ||
            str_contains(strtolower($m->keterangan ?? ''), 'tumpah') ||
            str_contains(strtolower($m->keterangan ?? ''), 'gagal')
        );
        $totalKerugianWaste = (int) round($daftarWaste->sum(fn ($w) => ((float) $w->jumlah) * ((int) ($w->bahanBaku?->harga_beli_per_satuan ?? 0))));
    ?>

    <div
        x-data="{
            tab: '<?php echo e($tabAktif); ?>',
            cariBahan: '',
            filterStatusBahan: 'semua',
            cariBom: '',
            kategoriBom: 'semua',
            modalStokMasuk: false,
            modalOpname: false,
            modalPoBaru: false,
            modalWaste: false,
            bahanTerpilihId: '<?php echo e($daftarBahan->first()?->id ?? ''); ?>',
            drawerBomTerbuka: false,
            produkBomAktif: null,
            barisResep: [],
            daftarProdukBom: <?php echo \Illuminate\Support\Js::from($bomProdukJson)->toHtml() ?>,
            katalogBahan: <?php echo \Illuminate\Support\Js::from($bahanJson)->toHtml() ?>,

            cariDetailBahan(id) {
                return this.katalogBahan.find(b => b.id === id) || { satuan: 'unit', harga_beli: 0, nama: '' };
            },
            bukaDrawerBom(produk) {
                this.produkBomAktif = produk;
                if (produk.items && produk.items.length > 0) {
                    this.barisResep = produk.items.map(i => ({ bahan_baku_id: i.bahan_baku_id, takaran: i.takaran }));
                } else {
                    const defaultBahanId = this.katalogBahan.length ? this.katalogBahan[0].id : '';
                    this.barisResep = defaultBahanId ? [{ bahan_baku_id: defaultBahanId, takaran: 10 }] : [];
                }
                this.drawerBomTerbuka = true;
            },
            tambahBarisResep() {
                const usedIds = this.barisResep.map(r => r.bahan_baku_id);
                const next = this.katalogBahan.find(b => !usedIds.includes(b.id)) || this.katalogBahan[0];
                if (!next) return;
                this.barisResep.push({ bahan_baku_id: next.id, takaran: 10 });
            },
            hapusBarisResep(idx) {
                this.barisResep.splice(idx, 1);
            },
            biayaBaris(row) {
                const detail = this.cariDetailBahan(row.bahan_baku_id);
                return Math.round((parseFloat(row.takaran) || 0) * (parseInt(detail.harga_beli) || 0));
            },
            totalHppDrawer() {
                return this.barisResep.reduce((acc, r) => acc + this.biayaBaris(r), 0);
            },
            marginDrawerPersen() {
                if (!this.produkBomAktif || !this.produkBomAktif.harga_dasar) return 0;
                const hpp = this.totalHppDrawer();
                return Math.round(((this.produkBomAktif.harga_dasar - hpp) / this.produkBomAktif.harga_dasar) * 100);
            },
            formatRupiah(angka) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(angka || 0));
            },
            bukaModalRestock(idBahan) {
                this.bahanTerpilihId = idBahan;
                this.modalStokMasuk = true;
            },
            bukaModalOpname(idBahan) {
                this.bahanTerpilihId = idBahan;
                this.modalOpname = true;
            },
            get bomTersaring() {
                return this.daftarProdukBom.filter(p => {
                    const cocokKategori = this.kategoriBom === 'semua' || p.kategori_id === this.kategoriBom;
                    const q = this.cariBom.toLowerCase().trim();
                    const cocokCari = !q
                        || p.nama.toLowerCase().includes(q)
                        || p.sku.toLowerCase().includes(q)
                        || (p.bahan_teks && p.bahan_teks.toLowerCase().includes(q));
                    return cocokKategori && cocokCari;
                });
            }
        }"
        @keydown.escape.window="drawerBomTerbuka = false; modalStokMasuk = false; modalOpname = false; modalPoBaru = false"
        class="space-y-6"
    >
        <!-- Header & Actions -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-zinc-900">
                    <span x-show="tab !== 'bom'">Inventori Bahan Baku &amp; Logistik Dapur</span>
                    <span x-show="tab === 'bom'" x-cloak>Bill of Materials &amp; Formulasi Menu</span>
                </h1>
                <p class="text-sm text-zinc-500 mt-1">
                    <span x-show="tab !== 'bom'">Pantau saldo bahan baku langsung, penerimaan PO supplier, dan penyesuaian stok opname.</span>
                    <span x-show="tab === 'bom'" x-cloak>Kelola takaran bahan baku per menu untuk pemotongan stok otomatis saat pesanan diracik.</span>
                </p>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <button type="button" @click="modalStokMasuk = true" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white hover:bg-zinc-50 border border-zinc-200 text-[13px] font-medium text-zinc-700 transition shadow-sm">
                    <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 4v16m8-8H4"/></svg>
                    <span>Catat Stok Masuk</span>
                </button>
                <button type="button" @click="modalOpname = true" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white hover:bg-zinc-50 border border-zinc-200 text-[13px] font-medium text-zinc-700 transition shadow-sm">
                    <svg class="w-4 h-4 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span>Stock Opname</span>
                </button>
                <button type="button" @click="modalPoBaru = true" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white text-[13px] font-semibold transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Buat PO Supplier</span>
                </button>
            </div>
        </div>

        <!-- 4 Real Inventory & BOM KPIs -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php if (isset($component)) { $__componentOriginala4ae059936bc185e758290466e2179c1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala4ae059936bc185e758290466e2179c1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi-card','data' => ['judul' => 'Total Bahan Baku','nilai' => $daftarBahan->count() . ' SKU','subteks' => 'Bahan aktif terdaftar di dapur']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('kpi-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['judul' => 'Total Bahan Baku','nilai' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($daftarBahan->count() . ' SKU'),'subteks' => 'Bahan aktif terdaftar di dapur']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi-card','data' => ['judul' => 'Stok Kritis / Re-Order','nilai' => $bahanKritisCount . ' Bahan','aksen' => $bahanKritisCount > 0 ? 'merah' : 'hijau','subteks' => 'Di bawah batas safety stock']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('kpi-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['judul' => 'Stok Kritis / Re-Order','nilai' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($bahanKritisCount . ' Bahan'),'aksen' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($bahanKritisCount > 0 ? 'merah' : 'hijau'),'subteks' => 'Di bawah batas safety stock']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi-card','data' => ['judul' => 'Total Menu & Resep','nilai' => $daftarProdukBom->count() . ' Menu','subteks' => $menuTanpaResepCount . ' menu belum memiliki resep BOM']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('kpi-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['judul' => 'Total Menu & Resep','nilai' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($daftarProdukBom->count() . ' Menu'),'subteks' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($menuTanpaResepCount . ' menu belum memiliki resep BOM')]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi-card','data' => ['judul' => 'Valuasi Stok & Rata HPP','nilai' => format_rupiah($valuasiStokTotal),'subteks' => 'Estimasi HPP rata-rata: ' . format_rupiah($estimasiHppRataRata)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('kpi-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['judul' => 'Valuasi Stok & Rata HPP','nilai' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(format_rupiah($valuasiStokTotal)),'subteks' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Estimasi HPP rata-rata: ' . format_rupiah($estimasiHppRataRata))]); ?>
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

        <!-- Module Tabs -->
        <div class="border-b border-zinc-200 flex items-center gap-6 text-[13.5px] font-medium overflow-x-auto whitespace-nowrap">
            <button type="button" @click="tab = 'stok'" :class="tab === 'stok' ? 'border-b-2 border-[#78533B] text-zinc-900 font-semibold' : 'text-zinc-500 hover:text-zinc-900'" class="pb-3 transition flex items-center gap-2">
                <span>Stok Bahan Baku</span>
                <span class="px-2 py-0.5 rounded-full text-xs font-semibold" :class="tab === 'stok' ? 'bg-[#78533B]/10 text-[#78533B]' : 'bg-zinc-100 text-zinc-600'"><?php echo e($daftarBahan->count()); ?></span>
            </button>
            <button type="button" @click="tab = 'bom'" :class="tab === 'bom' ? 'border-b-2 border-[#78533B] text-zinc-900 font-semibold' : 'text-zinc-500 hover:text-zinc-900'" class="pb-3 transition flex items-center gap-2">
                <span>Resep &amp; Takaran (BOM)</span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($menuTanpaResepCount > 0): ?>
                    <span class="px-1.5 py-0.5 rounded-md bg-amber-100 text-amber-800 text-[11px] font-bold"><?php echo e($menuTanpaResepCount); ?> Belum Diatur</span>
                <?php else: ?>
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold" :class="tab === 'bom' ? 'bg-[#78533B]/10 text-[#78533B]' : 'bg-zinc-100 text-zinc-600'"><?php echo e($daftarProdukBom->count()); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </button>
            <button type="button" @click="tab = 'waste'" :class="tab === 'waste' ? 'border-b-2 border-[#78533B] text-zinc-900 font-semibold' : 'text-zinc-500 hover:text-zinc-900'" class="pb-3 transition flex items-center gap-2">
                <span>Barang Terbuang (Waste)</span>
                <span class="px-2 py-0.5 rounded-full text-xs font-semibold" :class="tab === 'waste' ? 'bg-[#78533B]/10 text-[#78533B]' : 'bg-zinc-100 text-zinc-600'"><?php echo e($daftarWaste->count()); ?></span>
            </button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tabAktif === 'po'): ?>
                <button type="button" @click="tab = 'po'" :class="tab === 'po' ? 'border-b-2 border-[#78533B] text-zinc-900 font-semibold' : 'text-zinc-500 hover:text-zinc-900'" class="pb-3 transition flex items-center gap-2">
                    <span>Purchase Order (PO Supplier)</span>
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-900"><?php echo e($daftarPo->where('status', 'dipesan')->count()); ?> Aktif</span>
                </button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <!-- TAB 1: STOK BAHAN BAKU -->
        <div x-show="tab === 'stok'" class="space-y-4">
            <div class="bg-white rounded-xl border border-zinc-200/90 p-4 flex flex-col sm:flex-row items-center justify-between gap-3 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                <div class="relative w-full sm:max-w-md">
                    <input type="text" x-model="cariBahan" placeholder="Cari SKU atau nama bahan baku..." class="w-full pl-9 pr-4 py-2 rounded-lg border border-zinc-200 bg-zinc-50 text-[13px] text-zinc-900 placeholder-zinc-400 focus:border-[#78533B] focus:bg-white focus:outline-none">
                    <svg class="w-4 h-4 text-zinc-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>

                <div class="flex items-center gap-1.5 text-xs font-medium">
                    <button type="button" @click="filterStatusBahan = 'semua'" :class="filterStatusBahan === 'semua' ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition">Semua</button>
                    <button type="button" @click="filterStatusBahan = 'kritis'" :class="filterStatusBahan === 'kritis' ? 'bg-rose-600 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition">Perlu Re-Order (<?php echo e($bahanKritisCount); ?>)</button>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-x-auto">
                <table class="w-full text-left text-[13px] border-collapse">
                    <thead>
                        <tr class="border-b border-zinc-200 bg-zinc-50/80 text-xs font-medium text-zinc-500">
                            <th class="py-3 px-4">Kode SKU</th>
                            <th class="py-3 px-4">Nama Bahan Baku</th>
                            <th class="py-3 px-4">Stok Saat Ini</th>
                            <th class="py-3 px-4">Batas Minimum</th>
                            <th class="py-3 px-4">Harga Beli / Unit</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $daftarBahan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr
                                x-show="(!cariBahan || '<?php echo e(strtolower($b->sku . ' ' . $b->nama)); ?>'.includes(cariBahan.toLowerCase())) && (filterStatusBahan === 'semua' || <?php echo e($b->apakahKritis() ? 'true' : 'false'); ?>)"
                                class="hover:bg-zinc-50/70 transition"
                            >
                                <td class="p-4 font-mono text-xs font-semibold text-zinc-800"><?php echo e($b->sku); ?></td>
                                <td class="p-4 font-medium text-zinc-900"><?php echo e($b->nama); ?></td>
                                <td class="p-4 font-semibold tabular-nums text-zinc-900"><?php echo e(number_format((float) $b->stok_saat_ini, 1, ',', '.')); ?> <?php echo e($b->satuan); ?></td>
                                <td class="p-4 text-zinc-500 tabular-nums"><?php echo e(number_format((float) $b->stok_minimum, 1, ',', '.')); ?> <?php echo e($b->satuan); ?></td>
                                <td class="p-4 text-zinc-800 tabular-nums"><?php echo e(format_rupiah($b->harga_beli_per_satuan)); ?> / <?php echo e($b->satuan); ?></td>
                                <td class="p-4 text-center">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($b->apakahKritis()): ?>
                                        <span class="px-2.5 py-0.5 rounded-md bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium">Kritis</span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-0.5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">Aman</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="p-4 text-right whitespace-nowrap">
                                    <button type="button" @click="bukaModalRestock('<?php echo e($b->id); ?>')" class="px-3 py-1.5 rounded-lg bg-zinc-50 hover:bg-zinc-100 border border-zinc-200 text-xs font-medium text-[#78533B] mr-1">+ Restock</button>
                                    <button type="button" @click="bukaModalOpname('<?php echo e($b->id); ?>')" class="px-3 py-1.5 rounded-lg border border-zinc-200 hover:bg-zinc-50 text-xs font-medium text-zinc-700">Opname</button>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 2: BILL OF MATERIALS -->
        <div x-show="tab === 'bom'" x-cloak class="space-y-4">
            <div class="bg-white rounded-xl border border-zinc-200/90 p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-3 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                <div class="flex items-center gap-1.5 flex-wrap text-xs font-medium">
                    <button type="button" @click="kategoriBom = 'semua'" :class="kategoriBom === 'semua' ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition">
                        Semua Menu (<?php echo e($daftarProdukBom->count()); ?>)
                    </button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $daftarKategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button" @click="kategoriBom = '<?php echo e($kat->id); ?>'" :class="kategoriBom === '<?php echo e($kat->id); ?>' ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition">
                            <?php echo e($kat->nama); ?> (<?php echo e($kat->produk_count); ?>)
                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="relative w-full lg:w-72">
                    <input type="text" x-model="cariBom" placeholder="Cari menu, SKU, atau bahan..." class="w-full pl-9 pr-4 py-2 rounded-lg border border-zinc-200 bg-zinc-50 text-[13px] text-zinc-900 placeholder-zinc-400 focus:border-[#78533B] focus:bg-white focus:outline-none">
                    <svg class="w-4 h-4 text-zinc-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-x-auto">
                <table class="w-full text-left text-[13px] border-collapse min-w-[780px]">
                    <thead>
                        <tr class="border-b border-zinc-200 bg-zinc-50/80 text-xs font-medium text-zinc-500">
                            <th class="py-3 px-4">Produk &amp; Kategori</th>
                            <th class="py-3 px-4">SKU Produk</th>
                            <th class="py-3 px-4">Jumlah Bahan</th>
                            <th class="py-3 px-4">HPP / Porsi</th>
                            <th class="py-3 px-4">Harga Jual</th>
                            <th class="py-3 px-4 text-center">Margin</th>
                            <th class="py-3 px-4 text-center">Status Resep</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        <template x-for="p in bomTersaring" :key="p.id">
                            <tr class="hover:bg-zinc-50/70 transition">
                                <td class="p-4">
                                    <p class="font-medium text-zinc-900" x-text="p.nama"></p>
                                    <span class="text-xs text-zinc-500" x-text="p.kategori_nama"></span>
                                </td>
                                <td class="p-4 font-mono text-xs text-zinc-600" x-text="'#' + p.sku"></td>
                                <td class="p-4 text-zinc-800">
                                    <span x-text="p.jumlah_bahan > 0 ? p.jumlah_bahan + ' Bahan Baku' : '—'"></span>
                                </td>
                                <td class="p-4 font-medium text-zinc-900 tabular-nums" x-text="formatRupiah(p.hpp_hitung)"></td>
                                <td class="p-4 font-semibold text-zinc-900 tabular-nums" x-text="formatRupiah(p.harga_dasar)"></td>
                                <td class="p-4 text-center">
                                    <span class="px-2 py-0.5 rounded-md text-xs font-medium bg-zinc-100 text-zinc-800 tabular-nums" x-text="p.margin_persen + '%'"></span>
                                </td>
                                <td class="p-4 text-center">
                                    <span
                                        x-show="p.jumlah_bahan > 0"
                                        class="px-2.5 py-0.5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium"
                                    >Lengkap</span>
                                    <span
                                        x-show="p.jumlah_bahan === 0"
                                        class="px-2.5 py-0.5 rounded-md bg-amber-50 border border-amber-200 text-amber-800 text-xs font-medium"
                                    >Belum Diatur</span>
                                </td>
                                <td class="p-4 text-right">
                                    <button
                                        type="button"
                                        @click="bukaDrawerBom(p)"
                                        class="px-3 py-1.5 rounded-lg bg-zinc-900 hover:bg-[#78533B] text-white text-xs font-medium transition"
                                    >
                                        Kelola Resep
                                    </button>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="bomTersaring.length === 0">
                            <td colspan="8" class="p-10 text-center text-zinc-500">Tidak ada menu yang sesuai dengan kata kunci pencarian BOM.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 3: BARANG TERBUANG (WASTE/SPOILAGE) -->
        <div x-show="tab === 'waste'" x-cloak class="space-y-4">
            <!-- Header & Action for Waste -->
            <div class="bg-white rounded-xl border border-zinc-200/90 p-4 flex flex-col sm:flex-row items-center justify-between gap-3 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                <div>
                    <h2 class="text-base font-semibold text-zinc-900">Catatan Bahan Rusak, Basi &amp; Minuman Gagal Buat</h2>
                    <p class="text-xs text-zinc-500 mt-0.5">Monitoring barang terbuang (waste/spoilage) untuk audit biaya operasional dan efisiensi barista.</p>
                </div>
                <button type="button" @click="modalWaste = true" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-rose-700 hover:bg-rose-800 text-white text-xs font-semibold transition shadow-sm shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>Catat Barang Terbuang</span>
                </button>
            </div>

            <!-- Waste KPIs -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <?php if (isset($component)) { $__componentOriginala4ae059936bc185e758290466e2179c1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala4ae059936bc185e758290466e2179c1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi-card','data' => ['judul' => 'Total Insiden Waste','nilai' => $daftarWaste->count() . ' Kejadian','subteks' => 'Tercatat dalam riwayat mutasi dapur']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('kpi-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['judul' => 'Total Insiden Waste','nilai' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($daftarWaste->count() . ' Kejadian'),'subteks' => 'Tercatat dalam riwayat mutasi dapur']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi-card','data' => ['judul' => 'Estimasi Kerugian Waste','nilai' => format_rupiah($totalKerugianWaste),'aksen' => 'merah','subteks' => 'Akumulasi nilai rupiah bahan terbuang']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('kpi-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['judul' => 'Estimasi Kerugian Waste','nilai' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(format_rupiah($totalKerugianWaste)),'aksen' => 'merah','subteks' => 'Akumulasi nilai rupiah bahan terbuang']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi-card','data' => ['judul' => 'Kepatuhan Resep','nilai' => ($daftarProdukBom->count() - $menuTanpaResepCount) . ' / ' . $daftarProdukBom->count() . ' Menu','aksen' => 'hijau','subteks' => 'Telah memiliki takaran standar otomatis']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('kpi-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['judul' => 'Kepatuhan Resep','nilai' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(($daftarProdukBom->count() - $menuTanpaResepCount) . ' / ' . $daftarProdukBom->count() . ' Menu'),'aksen' => 'hijau','subteks' => 'Telah memiliki takaran standar otomatis']); ?>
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

            <!-- Table of Waste Records -->
            <div class="bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-x-auto">
                <table class="w-full text-left text-[13px] border-collapse">
                    <thead>
                        <tr class="border-b border-zinc-200 bg-zinc-50/80 text-xs font-medium text-zinc-500">
                            <th class="py-3 px-4">Waktu (WIB)</th>
                            <th class="py-3 px-4">Bahan Baku</th>
                            <th class="py-3 px-4 text-right">Jumlah Dibuang</th>
                            <th class="py-3 px-4 text-right">Estimasi Kerugian</th>
                            <th class="py-3 px-4">Alasan &amp; Kronologi Kejadian</th>
                            <th class="py-3 px-4">Petugas / Barista</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $daftarWaste; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $kerugianRow = (int) round(((float) $w->jumlah) * ((int) ($w->bahanBaku?->harga_beli_per_satuan ?? 0)));
                            ?>
                            <tr class="hover:bg-zinc-50/70 transition">
                                <td class="p-4 text-zinc-500 whitespace-nowrap font-mono text-xs"><?php echo e(waktu_wib($w->waktu)); ?></td>
                                <td class="p-4 font-medium text-zinc-900">
                                    <?php echo e($w->bahanBaku?->nama ?? '-'); ?>

                                    <span class="block text-xs font-mono text-zinc-400"><?php echo e($w->bahanBaku?->sku); ?></span>
                                </td>
                                <td class="p-4 text-right font-semibold text-rose-700 tabular-nums">
                                    -<?php echo e($w->jumlah); ?> <?php echo e($w->bahanBaku?->satuan); ?>

                                </td>
                                <td class="p-4 text-right font-semibold text-zinc-900 tabular-nums">
                                    <?php echo e(format_rupiah($kerugianRow)); ?>

                                </td>
                                <td class="p-4 text-zinc-700 max-w-md">
                                    <?php echo e($w->keterangan); ?>

                                </td>
                                <td class="p-4 text-zinc-600 text-xs">
                                    <?php echo e($w->user?->nama ?? 'Staf Operasional'); ?>

                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="p-10 text-center text-zinc-500">Belum ada catatan barang terbuang (waste).</td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 4 (OPSIONAL): PURCHASE ORDER -->
        <div x-show="tab === 'po'" x-cloak class="space-y-4">
            <div class="bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-x-auto">
                <table class="w-full text-left text-[13px] border-collapse">
                    <thead>
                        <tr class="border-b border-zinc-200 bg-zinc-50/80 text-xs font-medium text-zinc-500">
                            <th class="py-3 px-4">No. Purchase Order</th>
                            <th class="py-3 px-4">Supplier</th>
                            <th class="py-3 px-4">Item Bahan Baku</th>
                            <th class="py-3 px-4">Total Biaya</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $daftarPo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $po): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-zinc-50/70 transition">
                                <td class="p-4">
                                    <span class="font-mono text-xs font-semibold text-zinc-900 block"><?php echo e($po->nomor_po); ?></span>
                                    <span class="text-xs text-zinc-500"><?php echo e(waktu_wib($po->created_at)); ?></span>
                                </td>
                                <td class="p-4 font-medium text-zinc-900"><?php echo e($po->supplier?->nama ?? '-'); ?></td>
                                <td class="p-4">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $po->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $itPo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <p class="text-zinc-800"><?php echo e($itPo->bahanBaku?->nama); ?> (<?php echo e($itPo->jumlah_pesan); ?> <?php echo e($itPo->bahanBaku?->satuan); ?>)</p>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="p-4 font-semibold text-zinc-900 tabular-nums"><?php echo e(format_rupiah($po->total_biaya)); ?></td>
                                <td class="p-4 text-center">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($po->status === 'diterima'): ?>
                                        <span class="px-2.5 py-0.5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">Diterima</span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-0.5 rounded-md bg-amber-50 border border-amber-200 text-amber-800 text-xs font-medium">Dipesan</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="p-4 text-right">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($po->status !== 'diterima'): ?>
                                        <form method="POST" action="<?php echo e(route('admin.stok.po.terima', $po)); ?>" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-medium transition">
                                                Tandai Barang Tiba
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-xs text-zinc-500">Tiba <?php echo e(waktu_wib($po->diterima_pada, 'd M, H:i')); ?></span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="p-10 text-center text-zinc-500">Belum ada Purchase Order ke supplier.</td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 4: LOG MUTASI STOK -->
        <div x-show="tab === 'mutasi'" x-cloak class="bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-x-auto">
            <table class="w-full text-left text-[13px] border-collapse">
                <thead>
                    <tr class="border-b border-zinc-200 bg-zinc-50/80 text-xs font-medium text-zinc-500">
                        <th class="py-3 px-4">Waktu (WIB)</th>
                        <th class="py-3 px-4">Bahan Baku</th>
                        <th class="py-3 px-4">Jenis Mutasi</th>
                        <th class="py-3 px-4 text-right">Perubahan</th>
                        <th class="py-3 px-4 text-right">Saldo Akhir</th>
                        <th class="py-3 px-4">Keterangan &amp; Operator</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $riwayatMutasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-zinc-50/70 transition">
                            <td class="p-4 text-zinc-500 whitespace-nowrap font-mono text-xs"><?php echo e(waktu_wib($m->waktu)); ?></td>
                            <td class="p-4 font-medium text-zinc-900"><?php echo e($m->bahanBaku?->nama ?? '-'); ?></td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded-md bg-zinc-100 border border-zinc-200 text-xs font-medium text-zinc-700 capitalize">
                                    <?php echo e(str_replace('_', ' ', (string) $m->jenis)); ?>

                                </span>
                            </td>
                            <td class="p-4 text-right font-semibold tabular-nums <?php echo e($m->jumlah >= 0 ? 'text-emerald-700' : 'text-rose-700'); ?>">
                                <?php echo e($m->jumlah >= 0 ? '+' : ''); ?><?php echo e($m->jumlah); ?> <?php echo e($m->bahanBaku?->satuan); ?>

                            </td>
                            <td class="p-4 text-right font-medium text-zinc-900 tabular-nums"><?php echo e($m->stok_sesudah); ?> <?php echo e($m->bahanBaku?->satuan); ?></td>
                            <td class="p-4 text-zinc-600">
                                <?php echo e($m->keterangan); ?>

                                <span class="block text-xs text-zinc-400">Oleh: <?php echo e($m->user?->nama ?? 'Otomatis Sistem POS'); ?></span>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="p-10 text-center text-zinc-500">Belum ada riwayat mutasi stok tercatat.</td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- SLIDE-OVER BOM DRAWER -->
        <div
            x-show="drawerBomTerbuka"
            x-cloak
            class="fixed inset-0 z-50 flex justify-end bg-zinc-950/45 backdrop-blur-[2px]"
            @click.self="drawerBomTerbuka = false"
        >
            <div
                x-show="drawerBomTerbuka"
                x-transition:enter="transition ease-out duration-200 transform"
                x-transition:enter-start="translate-x-full"
                x-transition:enter-end="translate-x-0"
                class="w-full max-w-lg bg-white h-full shadow-2xl border-l border-zinc-200 flex flex-col justify-between overflow-hidden"
            >
                <!-- Drawer Header -->
                <div class="px-6 py-4 bg-white border-b border-zinc-200 flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-base font-semibold text-zinc-900" x-text="produkBomAktif ? produkBomAktif.nama : ''"></h3>
                        <p class="text-xs font-mono text-zinc-500 mt-0.5">
                            <span x-text="produkBomAktif ? '#' + produkBomAktif.sku : ''"></span> &middot;
                            <span class="font-erp" x-text="produkBomAktif ? produkBomAktif.kategori_nama : ''"></span>
                        </p>
                    </div>
                    <button type="button" @click="drawerBomTerbuka = false" class="p-1.5 rounded-lg border border-zinc-200 text-zinc-500 hover:text-zinc-900 hover:bg-zinc-50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Drawer Body Form -->
                <template x-if="produkBomAktif">
                <form
                    method="POST"
                    :action="produkBomAktif.action_url"
                    class="flex-1 flex flex-col min-h-0"
                >
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div class="flex-1 overflow-y-auto p-6 space-y-5">
                        <!-- Summary Strip -->
                        <div class="grid grid-cols-3 gap-3 p-3.5 rounded-xl bg-zinc-50 border border-zinc-200 text-xs">
                            <div>
                                <span class="font-medium text-zinc-500 block">Harga Jual</span>
                                <span class="font-semibold text-zinc-900 text-sm tabular-nums mt-0.5 block" x-text="formatRupiah(produkBomAktif.harga_dasar)"></span>
                            </div>
                            <div>
                                <span class="font-medium text-zinc-500 block">HPP Resep</span>
                                <span class="font-semibold text-[#78533B] text-sm tabular-nums mt-0.5 block" x-text="formatRupiah(totalHppDrawer())"></span>
                            </div>
                            <div>
                                <span class="font-medium text-zinc-500 block">Margin Kotor</span>
                                <span class="font-semibold text-emerald-700 text-sm tabular-nums mt-0.5 block" x-text="marginDrawerPersen() + '%'"></span>
                            </div>
                        </div>

                        <!-- Ingredients Rows -->
                        <div class="space-y-3">
                            <div class="flex items-center justify-between text-xs font-medium text-zinc-500 px-0.5">
                                <span>Bahan Baku</span>
                                <span>Takaran &amp; Biaya</span>
                            </div>

                            <template x-for="(row, index) in barisResep" :key="index">
                                <div class="p-3 rounded-xl border border-zinc-200 bg-white space-y-2.5">
                                    <div class="flex items-center gap-2">
                                        <select
                                            :name="'items[' + index + '][bahan_baku_id]'"
                                            x-model="row.bahan_baku_id"
                                            class="flex-1 rounded-lg border border-zinc-200 px-3 py-2 text-[13px] font-medium text-zinc-900 focus:border-[#78533B] focus:outline-none"
                                        >
                                            <template x-for="b in katalogBahan" :key="b.id">
                                                <option :value="b.id" x-text="b.nama + ' (' + b.satuan + ')'"></option>
                                            </template>
                                        </select>

                                        <button type="button" @click="hapusBarisResep(index)" title="Hapus Bahan" class="p-2 rounded-lg text-rose-600 hover:bg-rose-50 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>

                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-2">
                                            <input
                                                type="number"
                                                step="0.1"
                                                min="0.1"
                                                :name="'items[' + index + '][takaran]'"
                                                x-model.number="row.takaran"
                                                required
                                                class="w-24 rounded-lg border border-zinc-200 px-3 py-1.5 text-sm font-semibold tabular-nums text-zinc-900 focus:border-[#78533B] focus:outline-none"
                                            >
                                            <span class="text-xs font-medium text-zinc-500" x-text="cariDetailBahan(row.bahan_baku_id).satuan"></span>
                                        </div>
                                        <span class="text-[13px] font-semibold text-zinc-900 tabular-nums" x-text="formatRupiah(biayaBaris(row))"></span>
                                    </div>
                                </div>
                            </template>

                            <button
                                type="button"
                                @click="tambahBarisResep()"
                                class="w-full py-2.5 rounded-lg border border-dashed border-zinc-300 text-xs font-semibold text-[#78533B] hover:bg-zinc-50 transition"
                            >
                                + Tambah Bahan Baku
                            </button>
                        </div>

                        <p class="text-xs text-zinc-600 leading-relaxed bg-zinc-50 p-3 rounded-lg border border-zinc-200/80">
                            Takaran bahan digunakan untuk pemotongan stok otomatis saat pesanan masuk status Diproses. HPP produk diperbarui otomatis saat resep disimpan.
                        </p>
                    </div>

                    <!-- Drawer Footer -->
                    <div class="p-5 border-t border-zinc-200 bg-zinc-50 flex items-center justify-between gap-3">
                        <div>
                            <span class="text-xs font-medium text-zinc-500 block">Total Biaya Bahan / Porsi</span>
                            <span class="text-lg font-semibold text-zinc-900 tabular-nums" x-text="formatRupiah(totalHppDrawer())"></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="drawerBomTerbuka = false" class="px-4 py-2 rounded-lg border border-zinc-200 bg-white text-sm font-medium text-zinc-700 hover:bg-zinc-50">Batal</button>
                            <button type="submit" class="px-4 py-2 rounded-lg bg-zinc-900 hover:bg-[#78533B] text-white text-sm font-semibold shadow-sm transition">Simpan Resep</button>
                        </div>
                    </div>
                </form>
                </template>
            </div>
        </div>

        <!-- Modal Catat Stok Masuk -->
        <div x-show="modalStokMasuk" x-cloak @click.self="modalStokMasuk = false" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/45 backdrop-blur-[2px] p-4">
            <div class="bg-white rounded-xl border border-zinc-200 w-full max-w-md shadow-2xl overflow-hidden text-sm">
                <div class="px-6 py-4 border-b border-zinc-200 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-zinc-900">Catat Stok Masuk Bahan Baku</h3>
                    <button type="button" @click="modalStokMasuk = false" class="p-1.5 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form method="POST" action="<?php echo e(route('admin.stok.masuk')); ?>" class="p-6 space-y-4">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Bahan Baku</label>
                        <select name="bahan_baku_id" x-model="bahanTerpilihId" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-900">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $daftarBahan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($b->id); ?>"><?php echo e($b->nama); ?> (Sisa: <?php echo e($b->stok_saat_ini); ?> <?php echo e($b->satuan); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Jumlah Masuk</label>
                        <input type="number" step="0.1" min="0.1" name="jumlah" required placeholder="Contoh: 5000" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-semibold tabular-nums">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Keterangan / No. Surat Jalan</label>
                        <input type="text" name="keterangan" required placeholder="Contoh: Pengiriman rutin PT Nusantara Roastery" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm">
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t border-zinc-100">
                        <button type="button" @click="modalStokMasuk = false" class="px-4 py-2 rounded-lg border border-zinc-200 font-medium text-zinc-700 hover:bg-zinc-50">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-semibold">Simpan Stok Masuk</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Stock Opname -->
        <div x-show="modalOpname" x-cloak @click.self="modalOpname = false" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/45 backdrop-blur-[2px] p-4">
            <div class="bg-white rounded-xl border border-zinc-200 w-full max-w-md shadow-2xl overflow-hidden text-sm">
                <div class="px-6 py-4 border-b border-zinc-200 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-zinc-900">Penyesuaian Stock Opname Fisik</h3>
                    <button type="button" @click="modalOpname = false" class="p-1.5 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form method="POST" action="<?php echo e(route('admin.stok.opname')); ?>" class="p-6 space-y-4">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Bahan Baku</label>
                        <select name="bahan_baku_id" x-model="bahanTerpilihId" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-900">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $daftarBahan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($b->id); ?>"><?php echo e($b->nama); ?> (Tercatat: <?php echo e($b->stok_saat_ini); ?> <?php echo e($b->satuan); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Jumlah Stok Fisik Aktual</label>
                        <input type="number" step="0.1" min="0" name="stok_fisik_aktual" required placeholder="Masukkan hasil hitung fisik gudang" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-semibold tabular-nums">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Alasan Penyesuaian (Audit Log)</label>
                        <input type="text" name="alasan" required minlength="5" placeholder="Contoh: Susut penyimpanan atau selisih opname mingguan" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm">
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t border-zinc-100">
                        <button type="button" @click="modalOpname = false" class="px-4 py-2 rounded-lg border border-zinc-200 font-medium text-zinc-700 hover:bg-zinc-50">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-zinc-900 hover:bg-zinc-800 text-white font-semibold">Simpan Opname</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Buat Purchase Order -->
        <div x-show="modalPoBaru" x-cloak @click.self="modalPoBaru = false" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/45 backdrop-blur-[2px] p-4">
            <div class="bg-white rounded-xl border border-zinc-200 w-full max-w-md shadow-2xl overflow-hidden text-sm">
                <div class="px-6 py-4 border-b border-zinc-200 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-zinc-900">Terbitkan Purchase Order Supplier</h3>
                    <button type="button" @click="modalPoBaru = false" class="p-1.5 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form method="POST" action="<?php echo e(route('admin.stok.po')); ?>" class="p-6 space-y-4">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Supplier Vendor</label>
                        <select name="supplier_id" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-900">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $daftarSupplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($sup->id); ?>"><?php echo e($sup->nama); ?> (<?php echo e($sup->kontak_person); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Bahan Baku yang Dipesan</label>
                        <select name="bahan_baku_id" x-model="bahanTerpilihId" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-900">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $daftarBahan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($b->id); ?>"><?php echo e($b->nama); ?> (<?php echo e(format_rupiah($b->harga_beli_per_satuan)); ?>/<?php echo e($b->satuan); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Jumlah Pemesanan</label>
                        <input type="number" step="1" min="1" name="jumlah_pesan" required placeholder="Contoh: 1000" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-semibold tabular-nums">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Catatan ke Vendor</label>
                        <input type="text" name="catatan" placeholder="Opsional: Jadwal kirim atau spesifikasi khusus" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm">
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t border-zinc-100">
                        <button type="button" @click="modalPoBaru = false" class="px-4 py-2 rounded-lg border border-zinc-200 font-medium text-zinc-700 hover:bg-zinc-50">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white font-semibold">Kirim Purchase Order</button>
                    </div>
                </form>
            </div>
        </div>
        <!-- Modal Catat Barang Terbuang (Waste) -->
        <div x-show="modalWaste" x-cloak @click.self="modalWaste = false" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/45 backdrop-blur-[2px] p-4">
            <div class="bg-white rounded-xl border border-zinc-200 w-full max-w-md shadow-2xl overflow-hidden text-sm">
                <div class="px-6 py-4 border-b border-zinc-200 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-semibold text-zinc-900">Catat Barang Terbuang (Waste / Spoilage)</h3>
                        <p class="text-xs text-zinc-500 mt-0.5">Pencatatan bahan baku rusak, basi, atau gagal racik</p>
                    </div>
                    <button type="button" @click="modalWaste = false" class="p-1.5 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form method="POST" action="<?php echo e(route('admin.stok.waste')); ?>" class="p-6 space-y-4">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Bahan Baku</label>
                        <select name="bahan_baku_id" x-model="bahanTerpilihId" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-900">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $daftarBahan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($b->id); ?>"><?php echo e($b->nama); ?> (Sisa: <?php echo e($b->stok_saat_ini); ?> <?php echo e($b->satuan); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Jumlah Terbuang</label>
                        <input type="number" step="0.01" min="0.01" name="jumlah" required placeholder="Contoh: 250" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-semibold tabular-nums text-zinc-900">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Alasan / Kronologi Kejadian</label>
                        <input type="text" name="alasan" required placeholder="Contoh: Susu pecah/tumpah saat foaming, atau biji gosong" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900">
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t border-zinc-100">
                        <button type="button" @click="modalWaste = false" class="px-4 py-2 rounded-lg border border-zinc-200 font-medium text-zinc-700 hover:bg-zinc-50">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-rose-700 hover:bg-rose-800 text-white font-semibold">Simpan Catatan Waste</button>
                    </div>
                </form>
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
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/admin/stok.blade.php ENDPATH**/ ?>