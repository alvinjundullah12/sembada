<x-layouts.admin title="Manajemen Menu & Produk · Sembada ERP">
    @php
        $tabAktif = request('tab', 'menu');
        $produkEditList = $daftarProduk->map(fn ($p) => [
            'id' => $p->id,
            'sku' => $p->sku,
            'nama' => $p->nama,
            'kategori_id' => $p->kategori_id,
            'harga_dasar' => (int) $p->harga_dasar,
            'hpp' => (int) $p->hpp,
            'tersedia' => $p->tersedia ? '1' : '0',
            'unggulan' => $p->unggulan ? '1' : '0',
            'gambar_url' => $p->urlGambar(),
            'action_url' => route('admin.produk.harga', $p),
        ])->values();

        $kategoriEditList = $daftarKategori->map(fn ($k) => [
            'id' => $k->id,
            'nama' => $k->nama,
            'deskripsi' => $k->deskripsi ?? '',
            'urutan' => (int) $k->urutan,
            'aktif' => $k->aktif ? '1' : '0',
            'action_url' => route('admin.kategori.perbarui', $k),
        ])->values();
        $totalSkuTerhubung = $daftarProduk->count();
    @endphp

    <div
        x-data="{
            tab: '{{ $tabAktif }}',
            cari: '',
            filterKategori: 'semua',
            tampilkanFormTambah: false,
            modalEditTerbuka: false,
            produkEdit: null,
            gambarPreviewEdit: null,
            daftarEdit: @js($produkEditList),
            bukaModalEdit(idProduk) {
                const found = this.daftarEdit.find(item => item.id === idProduk);
                if (!found) return;
                this.produkEdit = { ...found };
                if (this.gambarPreviewEdit) {
                    URL.revokeObjectURL(this.gambarPreviewEdit);
                    this.gambarPreviewEdit = null;
                }
                this.modalEditTerbuka = true;
                this.$nextTick(() => {
                    if (this.$refs.inputGambarEdit) {
                        this.$refs.inputGambarEdit.value = '';
                    }
                });
            },
            pilihGambarEdit(event) {
                const file = event.target.files?.[0];
                if (this.gambarPreviewEdit) {
                    URL.revokeObjectURL(this.gambarPreviewEdit);
                    this.gambarPreviewEdit = null;
                }
                if (file) {
                    this.gambarPreviewEdit = URL.createObjectURL(file);
                }
            },
            // Kategori state
            cariKategori: '',
            modalTambahKat: false,
            modalEditKat: false,
            katEdit: null,
            daftarEditKat: @js($kategoriEditList),
            bukaEditKat(id) {
                const f = this.daftarEditKat.find(k => k.id === id);
                if (!f) return;
                this.katEdit = { ...f };
                this.modalEditKat = true;
            }
        }"
        @keydown.escape.window="modalEditTerbuka = false; modalTambahKat = false; modalEditKat = false"
        class="space-y-6"
    >
        <!-- Header & Action Links -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-zinc-900">Manajemen Menu &amp; Produk</h1>
                <p class="text-sm text-zinc-500 mt-1">Kelola katalog produk, penetapan harga jual, status ketersediaan, serta pengelompokan kategori menu.</p>
            </div>

            <div class="flex items-center gap-2.5 flex-wrap">
                <a href="{{ route('admin.stok', ['tab' => 'bom']) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-50 text-[13px] font-medium text-zinc-700 transition shadow-sm">
                    <svg class="w-4 h-4 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                    <span>Resep BOM</span>
                </a>
                <a href="{{ route('admin.produk.ekspor') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-50 text-[13px] font-medium text-zinc-700 transition shadow-sm">
                    <svg class="w-4 h-4 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Ekspor CSV</span>
                </a>

                <template x-if="tab === 'menu'">
                    <button type="button" @click="tampilkanFormTambah = !tampilkanFormTambah" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white text-[13px] font-semibold transition shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span x-text="tampilkanFormTambah ? 'Tutup Form Menu' : 'Tambah Menu Baru'"></span>
                    </button>
                </template>

                <template x-if="tab === 'kategori'">
                    <button type="button" @click="modalTambahKat = true" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white text-[13px] font-semibold transition shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Tambah Kategori</span>
                    </button>
                </template>
            </div>
        </div>

        <!-- 2 Internal Tabs Navigation Bar -->
        <div class="border-b border-zinc-200 flex items-center gap-6 text-[13.5px] font-medium overflow-x-auto whitespace-nowrap">
            <button
                type="button"
                @click="tab = 'menu'"
                :class="tab === 'menu' ? 'border-b-2 border-[#78533B] text-zinc-900 font-semibold' : 'text-zinc-500 hover:text-zinc-900'"
                class="pb-3 transition flex items-center gap-2"
            >
                <span>Daftar Menu</span>
                <span class="px-2 py-0.5 rounded-full text-xs font-semibold" :class="tab === 'menu' ? 'bg-[#78533B]/10 text-[#78533B]' : 'bg-zinc-100 text-zinc-600'">{{ $daftarProduk->count() }}</span>
            </button>
            <button
                type="button"
                @click="tab = 'kategori'"
                :class="tab === 'kategori' ? 'border-b-2 border-[#78533B] text-zinc-900 font-semibold' : 'text-zinc-500 hover:text-zinc-900'"
                class="pb-3 transition flex items-center gap-2"
            >
                <span>Kategori Menu</span>
                <span class="px-2 py-0.5 rounded-full text-xs font-semibold" :class="tab === 'kategori' ? 'bg-[#78533B]/10 text-[#78533B]' : 'bg-zinc-100 text-zinc-600'">{{ $daftarKategori->count() }}</span>
            </button>
        </div>

        <!-- =================== TAB 1: DAFTAR MENU =================== -->
        <div x-show="tab === 'menu'" class="space-y-6">
            <!-- 4 Real KPI Metrics Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <x-kpi-card judul="Total Menu Terdaftar" :nilai="$daftarProduk->count() . ' SKU'" subteks="Aktif &amp; siap dijual di kasir/web" />
                <x-kpi-card judul="Kategori Aktif" :nilai="$daftarKategori->count() . ' Kategori'" subteks="Divisi bar, roastery &amp; dapur" />
                <x-kpi-card judul="Bahan Baku Kurang" :nilai="$stokMenipisCount . ' Menu'" :aksen="$stokMenipisCount > 0 ? 'merah' : 'hijau'" subteks="Terkendala stok resep / menipis" />
                <x-kpi-card judul="Menu Dinonaktifkan" :nilai="$produkNonAktifCount . ' Menu'" subteks="Ditandai habis sementara" />
            </div>

            <!-- Collapsible Create Menu Form -->
            <div x-show="tampilkanFormTambah" x-cloak x-transition>
                <livewire:admin.form-produk />
            </div>

            <!-- Search & Category Filter Bar -->
            <div class="bg-white rounded-xl border border-zinc-200/90 p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-3 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                <div class="flex items-center gap-1.5 flex-wrap text-xs font-medium">
                    <button type="button" @click="filterKategori = 'semua'" :class="filterKategori === 'semua' ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition">Semua ({{ $daftarProduk->count() }})</button>
                    @foreach($daftarKategori as $kat)
                        <button type="button" @click="filterKategori = '{{ $kat->id }}'" :class="filterKategori === '{{ $kat->id }}' ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition">{{ $kat->nama }} ({{ $kat->produk_count }})</button>
                    @endforeach
                </div>

                <div class="relative w-full lg:w-72">
                    <input
                        type="text"
                        x-model="cari"
                        placeholder="Cari nama produk atau SKU..."
                        class="w-full pl-9 pr-4 py-2 rounded-lg border border-zinc-200 bg-zinc-50 text-[13px] text-zinc-900 placeholder-zinc-400 focus:border-[#78533B] focus:bg-white focus:outline-none transition"
                    >
                    <svg class="w-4 h-4 text-zinc-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>

            <!-- Product Catalog Table -->
            <div class="bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-x-auto">
                <table class="w-full text-left text-[13px] border-collapse min-w-[820px]">
                    <thead>
                        <tr class="border-b border-zinc-200 text-xs font-medium text-zinc-500 bg-zinc-50/80">
                            <th class="py-3 px-4">Produk</th>
                            <th class="py-3 px-4">Kategori</th>
                            <th class="py-3 px-4">Harga Jual</th>
                            <th class="py-3 px-4">HPP &amp; Margin</th>
                            <th class="py-3 px-4 text-center">Kesiapan BOM</th>
                            <th class="py-3 px-4 text-center">Terjual</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @foreach($daftarProduk as $p)
                            @php
                                $cukupStok = $p->stokResepMencukupi(1);
                                $marginNominal = max(0, (int) $p->harga_dasar - (int) $p->hpp);
                                $marginPersen = $p->harga_dasar > 0 ? (int) round(($marginNominal / $p->harga_dasar) * 100) : 0;
                            @endphp
                            <tr
                                x-show="(filterKategori === 'semua' || filterKategori === '{{ $p->kategori_id }}') && (!cari || '{{ strtolower($p->nama . ' ' . $p->sku) }}'.includes(cari.toLowerCase()))"
                                class="hover:bg-zinc-50/70 transition"
                            >
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $p->urlGambar() }}" alt="{{ $p->nama }}" class="w-10 h-10 rounded-lg object-cover border border-zinc-200 shrink-0">
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <h3 class="font-medium text-zinc-900">{{ $p->nama }}</h3>
                                                @if($p->unggulan)
                                                    <span class="px-1.5 py-0.5 rounded bg-amber-50 border border-amber-200 text-amber-800 text-[11px] font-medium">Unggulan</span>
                                                @endif
                                            </div>
                                            <span class="text-xs font-mono text-zinc-500">{{ $p->sku }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4 text-zinc-600">{{ $p->kategori?->nama ?? '-' }}</td>
                                <td class="p-4 font-semibold text-zinc-900 tabular-nums">{{ format_rupiah($p->harga_dasar) }}</td>
                                <td class="p-4 text-zinc-600 tabular-nums">
                                    <span class="block font-medium text-zinc-900">{{ format_rupiah($p->hpp) }}</span>
                                    <span class="text-xs text-emerald-700 font-medium">Margin {{ $marginPersen }}%</span>
                                </td>
                                <td class="p-4 text-center">
                                    @if($p->resep->isEmpty())
                                        <a href="{{ route('admin.stok', ['tab' => 'bom']) }}" class="text-xs font-medium text-amber-700 hover:underline">Belum Ada Resep</a>
                                    @elseif($cukupStok)
                                        <span class="text-xs font-medium text-emerald-700">{{ $p->resep->count() }} Bahan Siap</span>
                                    @else
                                        <span class="text-xs font-medium text-rose-700">Bahan Menipis</span>
                                    @endif
                                </td>
                                <td class="p-4 text-center font-semibold text-zinc-900 tabular-nums">{{ number_format($p->total_terjual) }}</td>
                                <td class="p-4 text-center">
                                    @if($p->tersedia)
                                        <span class="px-2.5 py-0.5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 font-medium text-xs">Aktif</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-md bg-rose-50 border border-rose-200 text-rose-800 font-medium text-xs">Non-Aktif</span>
                                    @endif
                                </td>
                                <td class="p-4 text-right whitespace-nowrap">
                                    <button type="button" @click="bukaModalEdit('{{ $p->id }}')" class="px-3 py-1.5 rounded-lg border border-zinc-200 hover:bg-zinc-50 text-xs font-medium text-zinc-700 transition">
                                        Ubah Harga / Status
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- =================== TAB 2: KATEGORI MENU =================== -->
        <div x-show="tab === 'kategori'" x-cloak class="space-y-6">
            <!-- KPIs Kategori -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-kpi-card judul="Total Kategori" :nilai="$daftarKategori->count() . ' Divisi'" subteks="Terdaftar di katalog etalase" />
                <x-kpi-card judul="Kategori Aktif" :nilai="$daftarKategori->where('aktif', true)->count() . ' Aktif'" aksen="hijau" subteks="Ditampilkan di menu kasir & web" />
                <x-kpi-card judul="Total Menu Terhubung" :nilai="$totalSkuTerhubung . ' Menu'" subteks="Tersebar di seluruh divisi kategori" />
            </div>

            <!-- Search Filter Kategori -->
            <div class="bg-white rounded-xl border border-zinc-200/90 p-4 flex items-center justify-between gap-3 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                <div class="relative w-full sm:max-w-md">
                    <input type="text" x-model="cariKategori" placeholder="Cari nama kategori atau kode slug..." class="w-full pl-9 pr-4 py-2 rounded-lg border border-zinc-200 bg-zinc-50 text-[13px] text-zinc-900 placeholder-zinc-400 focus:border-[#78533B] focus:bg-white focus:outline-none">
                    <svg class="w-4 h-4 text-zinc-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <button type="button" @click="modalTambahKat = true" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white text-xs font-semibold transition shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Kategori</span>
                </button>
            </div>

            <!-- Table Kategori -->
            <div class="bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-x-auto">
                <table class="w-full text-left text-[13px] border-collapse">
                    <thead>
                        <tr class="border-b border-zinc-200 bg-zinc-50/80 text-xs font-medium text-zinc-500">
                            <th class="py-3 px-4 w-20 text-center">Urutan</th>
                            <th class="py-3 px-4">Nama &amp; Slug Kategori</th>
                            <th class="py-3 px-4">Deskripsi</th>
                            <th class="py-3 px-4 text-center">Jumlah Menu</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @forelse($daftarKategori as $kat)
                            <tr x-show="!cariKategori || '{{ strtolower($kat->nama . ' ' . $kat->slug) }}'.includes(cariKategori.toLowerCase())" class="hover:bg-zinc-50/70 transition">
                                <td class="p-4 text-center">
                                    <span class="w-7 h-7 rounded-md bg-zinc-100 border border-zinc-200 inline-flex items-center justify-center font-mono text-xs font-semibold text-zinc-800">#{{ $kat->urutan }}</span>
                                </td>
                                <td class="p-4">
                                    <span class="font-medium text-zinc-900 text-sm block">{{ $kat->nama }}</span>
                                    <span class="font-mono text-xs text-zinc-500">/{{ $kat->slug }}</span>
                                </td>
                                <td class="p-4 text-zinc-600 max-w-sm">{{ $kat->deskripsi ?: '-' }}</td>
                                <td class="p-4 text-center font-semibold text-zinc-900 tabular-nums">{{ $kat->produk_count }} SKU</td>
                                <td class="p-4 text-center">
                                    @if($kat->aktif)
                                        <span class="px-2.5 py-0.5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">Aktif</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-md bg-zinc-100 border border-zinc-200 text-zinc-600 text-xs font-medium">Non-Aktif</span>
                                    @endif
                                </td>
                                <td class="p-4 text-right">
                                    <button type="button" @click="bukaEditKat('{{ $kat->id }}')" class="px-3 py-1.5 rounded-lg border border-zinc-200 hover:bg-zinc-50 text-xs font-medium text-zinc-700 transition">Ubah</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-10 text-center text-zinc-500">Belum ada kategori menu terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Edit Product Price & Availability -->
        <div x-show="modalEditTerbuka" x-cloak @click.self="modalEditTerbuka = false" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/45 backdrop-blur-[2px] p-4">
            <div class="bg-white rounded-xl border border-zinc-200 w-full max-w-md shadow-2xl overflow-hidden text-sm">
                <div class="px-6 py-4 border-b border-zinc-200 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-semibold text-zinc-900" x-text="produkEdit ? produkEdit.nama : ''"></h3>
                        <p class="text-xs text-zinc-500 mt-0.5">Sunting harga jual, HPP, dan status ketersediaan menu</p>
                    </div>
                    <button type="button" @click="modalEditTerbuka = false" class="p-1.5 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-100 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <template x-if="produkEdit">
                <form method="POST" :action="produkEdit.action_url" enctype="multipart/form-data" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Foto Menu</label>
                        <div class="flex items-center gap-3.5 rounded-xl border border-dashed border-zinc-300 bg-zinc-50/70 p-3">
                            <img
                                :src="gambarPreviewEdit || produkEdit.gambar_url"
                                :alt="produkEdit.nama"
                                class="w-16 h-16 rounded-lg object-cover border border-zinc-200 bg-white shrink-0"
                            >
                            <div class="flex-1 min-w-0 space-y-1">
                                <input
                                    type="file"
                                    name="gambar"
                                    x-ref="inputGambarEdit"
                                    @change="pilihGambarEdit($event)"
                                    accept="image/jpeg,image/png,image/webp"
                                    class="block w-full text-xs text-zinc-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#78533B]/10 file:text-[#78533B] hover:file:bg-[#78533B]/20 cursor-pointer"
                                >
                                <p class="text-[11px] text-zinc-500">JPG, PNG, atau WebP (maks. 2 MB). Kosongkan jika tidak ingin mengganti foto.</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Nama Menu</label>
                        <input type="text" name="nama" x-model="produkEdit.nama" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-900 focus:border-[#78533B] focus:outline-none">
                    </div>
                    <div class="grid grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Harga Jual (Rp)</label>
                            <input type="number" name="harga_dasar" x-model.number="produkEdit.harga_dasar" min="1000" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-semibold tabular-nums text-zinc-900 focus:border-[#78533B] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">HPP (Rp)</label>
                            <input type="number" name="hpp" x-model.number="produkEdit.hpp" min="0" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-semibold tabular-nums text-zinc-900 focus:border-[#78533B] focus:outline-none">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Status Katalog</label>
                            <select name="tersedia" x-model="produkEdit.tersedia" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-900 focus:border-[#78533B] focus:outline-none">
                                <option value="1">Aktif (Tersedia)</option>
                                <option value="0">Non-Aktif / Habis</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Sorot Hero Beranda</label>
                            <select name="unggulan" x-model="produkEdit.unggulan" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-900 focus:border-[#78533B] focus:outline-none">
                                <option value="1">Ya, Menu Unggulan</option>
                                <option value="0">Standar Katalog</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t border-zinc-100">
                        <button type="button" @click="modalEditTerbuka = false" class="px-4 py-2 rounded-lg border border-zinc-200 text-sm font-medium text-zinc-700 hover:bg-zinc-50">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white text-sm font-semibold">Simpan Perubahan</button>
                    </div>
                </form>
                </template>
            </div>
        </div>

        <!-- Modal Tambah Kategori -->
        <div x-show="modalTambahKat" x-cloak @click.self="modalTambahKat = false" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/45 backdrop-blur-[2px] p-4">
            <div class="bg-white rounded-xl border border-zinc-200 w-full max-w-md shadow-2xl overflow-hidden text-sm">
                <div class="px-6 py-4 border-b border-zinc-200 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-zinc-900">Tambah Kategori Menu</h3>
                    <button type="button" @click="modalTambahKat = false" class="p-1.5 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-100 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form method="POST" action="{{ route('admin.kategori.simpan') }}" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Nama Kategori</label>
                        <input type="text" name="nama" required placeholder="Contoh: Seasonal Cold Brew" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-900 focus:border-[#78533B] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Deskripsi Singkat</label>
                        <input type="text" name="deskripsi" placeholder="Deskripsi kategori untuk etalase pelanggan" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900 focus:border-[#78533B] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Urutan Tampil</label>
                        <input type="number" name="urutan" value="{{ $daftarKategori->count() + 1 }}" min="1" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-semibold tabular-nums text-zinc-900 focus:border-[#78533B] focus:outline-none">
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t border-zinc-100">
                        <button type="button" @click="modalTambahKat = false" class="px-4 py-2 rounded-lg border border-zinc-200 text-sm font-medium text-zinc-700 hover:bg-zinc-50">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white text-sm font-semibold">Simpan Kategori</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Edit Kategori -->
        <div x-show="modalEditKat" x-cloak @click.self="modalEditKat = false" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/45 backdrop-blur-[2px] p-4">
            <div class="bg-white rounded-xl border border-zinc-200 w-full max-w-md shadow-2xl overflow-hidden text-sm">
                <div class="px-6 py-4 border-b border-zinc-200 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-zinc-900">Ubah Kategori Menu</h3>
                    <button type="button" @click="modalEditKat = false" class="p-1.5 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-100 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <template x-if="katEdit">
                    <form method="POST" :action="katEdit.action_url" class="p-6 space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Nama Kategori</label>
                            <input type="text" name="nama" x-model="katEdit.nama" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-900 focus:border-[#78533B] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Deskripsi</label>
                            <input type="text" name="deskripsi" x-model="katEdit.deskripsi" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900 focus:border-[#78533B] focus:outline-none">
                        </div>
                        <div class="grid grid-cols-2 gap-3.5">
                            <div>
                                <label class="block text-xs font-medium text-zinc-700 mb-1.5">Urutan</label>
                                <input type="number" name="urutan" x-model="katEdit.urutan" min="1" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-semibold tabular-nums text-zinc-900 focus:border-[#78533B] focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-zinc-700 mb-1.5">Status</label>
                                <select name="aktif" x-model="katEdit.aktif" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-900 focus:border-[#78533B] focus:outline-none">
                                    <option value="1">Aktif</option>
                                    <option value="0">Non-Aktif</option>
                                </select>
                            </div>
                        </div>
                        <div class="flex justify-end gap-2 pt-3 border-t border-zinc-100">
                            <button type="button" @click="modalEditKat = false" class="px-4 py-2 rounded-lg border border-zinc-200 text-sm font-medium text-zinc-700 hover:bg-zinc-50">Batal</button>
                            <button type="submit" class="px-4 py-2 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white text-sm font-semibold">Perbarui Kategori</button>
                        </div>
                    </form>
                </template>
            </div>
        </div>
    </div>
</x-layouts.admin>
