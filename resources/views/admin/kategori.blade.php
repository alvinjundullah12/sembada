<x-layouts.admin title="Manajemen Kategori Menu · Sembada ERP">
    @php
        $kategoriEditList = $daftarKategori->map(fn ($k) => [
            'id' => $k->id,
            'nama' => $k->nama,
            'deskripsi' => $k->deskripsi ?? '',
            'urutan' => (int) $k->urutan,
            'aktif' => $k->aktif ? '1' : '0',
            'action_url' => route('admin.kategori.perbarui', $k),
        ])->values();
    @endphp

    <div
        x-data="{
            cari: '',
            modalTambah: false,
            modalEdit: false,
            katEdit: null,
            daftarEdit: @js($kategoriEditList),
            bukaEdit(id) {
                const f = this.daftarEdit.find(k => k.id === id);
                if (!f) return;
                this.katEdit = { ...f };
                this.modalEdit = true;
            }
        }"
        @keydown.escape.window="modalTambah = false; modalEdit = false"
        class="space-y-6"
    >
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-zinc-900">Manajemen Kategori Menu</h1>
                <p class="text-sm text-zinc-500 mt-1">Atur urutan tampil dan pengelompokan divisi bar, roastery, dan dapur.</p>
            </div>
            <button type="button" @click="modalTambah = true" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white text-[13px] font-semibold transition shadow-sm self-start sm:self-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Kategori</span>
            </button>
        </div>

        <!-- KPIs -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <x-kpi-card judul="Total Kategori" :nilai="$daftarKategori->count() . ' Divisi'" subteks="Terdaftar di katalog etalase" />
            <x-kpi-card judul="Kategori Aktif" :nilai="$daftarKategori->where('aktif', true)->count() . ' Aktif'" aksen="hijau" subteks="Ditampilkan di menu pelanggan" />
            <x-kpi-card judul="Total SKU Terhubung" :nilai="$totalSkuTerhubung . ' Menu'" subteks="Tersebar di seluruh kategori" />
        </div>

        <!-- Search Filter -->
        <div class="bg-white rounded-xl border border-zinc-200/90 p-4 flex items-center justify-between gap-3 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
            <div class="relative w-full sm:max-w-md">
                <input type="text" x-model="cari" placeholder="Cari nama kategori atau kode slug..." class="w-full pl-9 pr-4 py-2 rounded-lg border border-zinc-200 bg-zinc-50 text-[13px] text-zinc-900 placeholder-zinc-400 focus:border-[#78533B] focus:bg-white focus:outline-none">
                <svg class="w-4 h-4 text-zinc-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
        </div>

        <!-- Table -->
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
                        <tr x-show="!cari || '{{ strtolower($kat->nama . ' ' . $kat->slug) }}'.includes(cari.toLowerCase())" class="hover:bg-zinc-50/70 transition">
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
                                <button type="button" @click="bukaEdit('{{ $kat->id }}')" class="px-3 py-1.5 rounded-lg border border-zinc-200 hover:bg-zinc-50 text-xs font-medium text-zinc-700 transition">Ubah</button>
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

        <!-- Modal Tambah -->
        <div x-show="modalTambah" x-cloak @click.self="modalTambah = false" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/45 backdrop-blur-[2px] p-4">
            <div class="bg-white rounded-xl border border-zinc-200 w-full max-w-md shadow-2xl overflow-hidden text-sm">
                <div class="px-6 py-4 border-b border-zinc-200 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-zinc-900">Tambah Kategori Menu</h3>
                    <button type="button" @click="modalTambah = false" class="p-1.5 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-100 transition">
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
                        <button type="button" @click="modalTambah = false" class="px-4 py-2 rounded-lg border border-zinc-200 text-sm font-medium text-zinc-700 hover:bg-zinc-50">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white text-sm font-semibold">Simpan Kategori</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Edit -->
        <div x-show="modalEdit" x-cloak @click.self="modalEdit = false" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/45 backdrop-blur-[2px] p-4">
            <div class="bg-white rounded-xl border border-zinc-200 w-full max-w-md shadow-2xl overflow-hidden text-sm">
                <div class="px-6 py-4 border-b border-zinc-200 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-zinc-900">Ubah Kategori Menu</h3>
                    <button type="button" @click="modalEdit = false" class="p-1.5 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-100 transition">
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
                            <button type="button" @click="modalEdit = false" class="px-4 py-2 rounded-lg border border-zinc-200 text-sm font-medium text-zinc-700 hover:bg-zinc-50">Batal</button>
                            <button type="submit" class="px-4 py-2 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white text-sm font-semibold">Perbarui</button>
                        </div>
                    </form>
                </template>
            </div>
        </div>
    </div>
</x-layouts.admin>
