<x-layouts.admin title="Penjualan & Riwayat Transaksi · Sembada ERP">
    <div
        x-data="{
            filterMetode: 'semua',
            cari: '',
            modalVoid: false,
            pesananVoid: null,
            jenisTindakan: 'void'
        }"
        @keydown.escape.window="modalVoid = false"
        class="space-y-6"
    >
        <!-- Header Halaman -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-zinc-900">Penjualan &amp; Rekapitulasi Transaksi</h1>
                <p class="text-sm text-zinc-500 mt-1">Riwayat seluruh transaksi harian, filter metode pembayaran kasir, cetak ulang struk, serta audit Void &amp; Refund.</p>
            </div>
            <div class="flex items-center gap-2 self-start sm:self-auto">
                <a href="{{ route('admin.pos.kasir') }}" class="inline-flex items-center gap-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 px-3.5 py-2 text-[13px] font-semibold text-white transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5"/></svg>
                    <span>Buka POS Kasir</span>
                </a>
                <a href="{{ route('admin.pesanan') }}" class="inline-flex items-center gap-2 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-50 px-3.5 py-2 text-[13px] font-medium text-zinc-700 transition shadow-sm">
                    Antrean Barista &rarr;
                </a>
            </div>
        </div>

        <!-- 4 Real Sales KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-kpi-card judul="Total Penjualan Bersih" :nilai="format_rupiah($totalPenjualanBersih)" aksen="hijau" subteks="Akumulasi transaksi lunas &amp; selesai" />
            <x-kpi-card judul="Transaksi Sah" :nilai="number_format($totalPesananSah) . ' Pesanan'" subteks="Tidak termasuk pesanan batal/kedaluwarsa" />
            <x-kpi-card judul="Rata-rata Keranjang (AOV)" :nilai="format_rupiah($rataRataKeranjang)" subteks="Nilai rata-rata per transaksi kasir" />
            <x-kpi-card judul="Total Produk Terjual" :nilai="number_format($totalItemTerjual) . ' Porsi'" subteks="Cup kopi, makanan &amp; pastry" />
        </div>

        <!-- Channel Breakdown Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($perLayanan as $row)
                @php
                    $labelLayanan = $row->jenis_layanan instanceof \App\Enums\LayananPesanan
                        ? $row->jenis_layanan->label()
                        : strtoupper(str_replace('_', ' ', (string) $row->jenis_layanan));
                    $porsiPersen = $totalPenjualanBersih > 0 ? round(($row->omzet / $totalPenjualanBersih) * 100) : 0;
                @endphp
                <div class="bg-white rounded-xl border border-zinc-200/90 p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[13px] font-medium text-zinc-600">{{ $labelLayanan }}</span>
                        <span class="px-2 py-0.5 rounded-md bg-zinc-100 text-xs font-semibold text-zinc-700 tabular-nums">{{ $porsiPersen }}% omzet</span>
                    </div>
                    <p class="text-2xl font-bold tracking-tight text-zinc-900 tabular-nums">{{ format_rupiah($row->omzet) }}</p>
                    <p class="text-xs text-zinc-500">{{ $row->jumlah_pesanan }} transaksi berhasil</p>
                </div>
            @endforeach
        </div>

        <!-- Top Menu + Payment Methods -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <div class="lg:col-span-7 bg-white rounded-xl border border-zinc-200/90 p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.03)] space-y-4">
                <h2 class="text-base font-semibold text-zinc-900">Peringkat Penjualan Menu Terlaris</h2>
                <div class="space-y-3.5 text-[13px]">
                    @php $maksQty = max(1, (int) ($produkTerlaris->max('total_qty') ?? 1)); @endphp
                    @forelse($produkTerlaris as $idx => $item)
                        @php $pct = max(6, (int) round(($item->total_qty / $maksQty) * 100)); @endphp
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-medium text-zinc-900">
                                    <span class="text-[#78533B] font-mono text-xs mr-1.5">#{{ $idx + 1 }}</span>
                                    {{ $item->nama_produk_snapshot }}
                                    <span class="font-mono text-xs text-zinc-400 ml-1">{{ $item->sku_snapshot }}</span>
                                </span>
                                <span class="font-semibold text-zinc-900 tabular-nums shrink-0">{{ $item->total_qty }} porsi &middot; {{ format_rupiah($item->total_omzet) }}</span>
                            </div>
                            <div class="w-full h-1.5 rounded-full bg-zinc-100 overflow-hidden">
                                <div class="h-full bg-[#78533B] rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-zinc-500">Belum ada data penjualan menu.</p>
                    @endforelse
                </div>
            </div>

            <div class="lg:col-span-5 bg-white rounded-xl border border-zinc-200/90 p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.03)] space-y-4">
                <h2 class="text-base font-semibold text-zinc-900">Rekapitulasi Kanal Pembayaran</h2>
                <div class="space-y-2.5 text-[13px]">
                    @foreach($perMetodeBayar as $pm)
                        @php
                            $metodeStr = strtolower((string) ($pm->metode_bayar->value ?? $pm->metode_bayar));
                            $labelMetode = $pm->metode_bayar instanceof \App\Enums\MetodeBayar
                                ? $pm->metode_bayar->label()
                                : strtoupper(str_replace('_', ' ', (string) $pm->metode_bayar));
                        @endphp
                        <div class="p-3.5 rounded-lg bg-zinc-50 border border-zinc-200/80 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5">
                                <span class="text-base">
                                    @if(str_contains($metodeStr, 'tunai') || str_contains($metodeStr, 'cash')) 💵
                                    @elseif(str_contains($metodeStr, 'qris')) 📱
                                    @elseif(str_contains($metodeStr, 'bank') || str_contains($metodeStr, 'transfer')) 🏦
                                    @else 💳 @endif
                                </span>
                                <div>
                                    <p class="font-medium text-zinc-900">{{ $labelMetode }}</p>
                                    <p class="text-xs text-zinc-500">{{ $pm->jumlah_pesanan }} transaksi lunas</p>
                                </div>
                            </div>
                            <span class="font-semibold text-zinc-900 tabular-nums">{{ format_rupiah($pm->omzet) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Filter Bar Metode Pembayaran & Pencarian -->
        <div class="bg-white rounded-xl border border-zinc-200/90 p-4 flex flex-col sm:flex-row items-center justify-between gap-3 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
            <div class="flex items-center gap-1.5 text-xs font-medium flex-wrap">
                <span class="text-zinc-500 mr-1 hidden sm:inline">Filter Pembayaran:</span>
                <button type="button" @click="filterMetode = 'semua'" :class="filterMetode === 'semua' ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition cursor-pointer">Semua</button>
                <button type="button" @click="filterMetode = 'tunai'" :class="filterMetode === 'tunai' ? 'bg-emerald-700 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition cursor-pointer">💵 Tunai (Cash)</button>
                <button type="button" @click="filterMetode = 'qris'" :class="filterMetode === 'qris' ? 'bg-amber-600 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition cursor-pointer">📱 QRIS</button>
                <button type="button" @click="filterMetode = 'transfer'" :class="filterMetode === 'transfer' ? 'bg-blue-700 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition cursor-pointer">🏦 Transfer Bank</button>
            </div>
            <div class="relative w-full sm:w-72">
                <input type="text" x-model="cari" placeholder="Cari kode pesanan atau nama..." class="w-full pl-9 pr-4 py-2 rounded-lg border border-zinc-200 bg-zinc-50 text-[13px] text-zinc-900 placeholder-zinc-400 focus:border-[#78533B] focus:bg-white focus:outline-none">
                <svg class="w-4 h-4 text-zinc-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
        </div>

        <!-- Tabel Riwayat Transaksi Penjualan Lengkap -->
        <div class="bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-x-auto">
            <div class="px-5 py-4 border-b border-zinc-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-zinc-900">Riwayat Transaksi Penjualan Kasir</h2>
                    <p class="text-xs text-zinc-500 mt-0.5">Daftar transaksi harian, status pembayaran, cetak ulang struk, dan opsi void transaksi</p>
                </div>
                <span class="text-xs text-zinc-500 tabular-nums">Menampilkan {{ $daftarTransaksiPenjualan->count() }} transaksi terakhir</span>
            </div>
            <table class="w-full text-left text-[13px] border-collapse min-w-[840px]">
                <thead>
                    <tr class="border-b border-zinc-200 bg-zinc-50/80 text-xs font-medium text-zinc-500">
                        <th class="py-3 px-4">Kode &amp; Waktu</th>
                        <th class="py-3 px-4">Pelanggan &amp; Layanan</th>
                        <th class="py-3 px-4">Metode Bayar</th>
                        <th class="py-3 px-4 text-right">Subtotal</th>
                        <th class="py-3 px-4 text-right">Diskon</th>
                        <th class="py-3 px-4 text-right">Penjualan Bersih</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-center">Aksi Transaksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse($daftarTransaksiPenjualan as $trx)
                        @php
                            $metodeVal = strtolower((string) ($trx->metode_bayar->value ?? $trx->metode_bayar ?? 'tunai'));
                            $kategoriMetode = str_contains($metodeVal, 'qris') ? 'qris' : (str_contains($metodeVal, 'transfer') || str_contains($metodeVal, 'bank') ? 'transfer' : 'tunai');
                            $bisaVoid = $trx->status->value !== 'dibatalkan' && $trx->status->value !== 'kedaluwarsa';
                        @endphp
                        <tr
                            x-show="(filterMetode === 'semua' || filterMetode === '{{ $kategoriMetode }}') && (!cari || '{{ strtolower($trx->kode . ' ' . $trx->nama_pemesan) }}'.includes(cari.toLowerCase()))"
                            class="hover:bg-zinc-50/70 transition"
                        >
                            <td class="p-4">
                                <span class="font-mono text-xs font-bold text-zinc-900 block">{{ $trx->kode }}</span>
                                <span class="text-xs text-zinc-500">{{ waktu_wib($trx->dibuat_pada) }}</span>
                            </td>
                            <td class="p-4">
                                <span class="font-medium text-zinc-900 block">{{ $trx->nama_pemesan }}</span>
                                <span class="text-xs text-zinc-500">{{ $trx->jenis_layanan?->label() }} ({{ $trx->items->sum('qty') }} item)</span>
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-md text-xs font-semibold inline-flex items-center gap-1 {{ $kategoriMetode === 'tunai' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : ($kategoriMetode === 'qris' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-blue-50 text-blue-800 border border-blue-200') }}">
                                    @if($kategoriMetode === 'tunai') 💵 @elseif($kategoriMetode === 'qris') 📱 @else 🏦 @endif
                                    {{ $trx->metode_bayar?->label() ?? strtoupper($metodeVal) }}
                                </span>
                            </td>
                            <td class="p-4 text-right tabular-nums text-zinc-700">{{ format_rupiah($trx->subtotal) }}</td>
                            <td class="p-4 text-right tabular-nums text-rose-600">{{ $trx->diskon > 0 ? '-' . format_rupiah($trx->diskon) : 'Rp 0' }}</td>
                            <td class="p-4 text-right font-bold text-zinc-900 tabular-nums">{{ format_rupiah($trx->total_akhir) }}</td>
                            <td class="p-4 text-center"><x-badge-status :status="$trx->status" :erp="true" /></td>
                            <td class="p-4 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <!-- Tombol Cetak Struk -->
                                    <a
                                        href="{{ route('admin.pesanan.struk-pdf', $trx->kode) }}"
                                        target="_blank"
                                        title="Cetak Ulang Struk"
                                        class="p-1.5 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-50 text-zinc-700 hover:text-zinc-900 transition shadow-sm cursor-pointer"
                                    >
                                        <svg class="w-4 h-4 text-[#78533B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                    </a>

                                    <!-- Tombol Void / Refund -->
                                    @if($bisaVoid)
                                        <button
                                            type="button"
                                            @click="pesananVoid = {
                                                id: '{{ $trx->id }}',
                                                kode: '{{ $trx->kode }}',
                                                nama_pemesan: '{{ addslashes($trx->nama_pemesan) }}',
                                                total_akhir: '{{ format_rupiah($trx->total_akhir) }}',
                                                metode: '{{ $trx->metode_bayar?->label() ?? 'Tunai' }}'
                                            }; modalVoid = true"
                                            title="Void / Refund Transaksi"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold transition cursor-pointer shadow-sm"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                            <span>Void</span>
                                        </button>
                                    @else
                                        <span class="text-xs text-zinc-400 italic">Dibatalkan</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-zinc-500">Belum ada transaksi penjualan tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Tabel Log Transaksi Dibatalkan / Void / Refund -->
        <div class="bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-x-auto">
            <div class="px-5 py-4 border-b border-zinc-100 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-rose-100 text-rose-800 flex items-center justify-center font-bold text-sm">
                        ⚠️
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-zinc-900">Log Transaksi Dibatalkan, Void &amp; Refund</h2>
                        <p class="text-xs text-zinc-500 mt-0.5">Pencatatan ketat pembatalan transaksi kasir untuk transparansi audit dan pencegahan kecurangan (fraud)</p>
                    </div>
                </div>
                <span class="text-xs px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 font-semibold border border-rose-200">
                    {{ $daftarTransaksiVoid->count() }} Transaksi Void
                </span>
            </div>
            <table class="w-full text-left text-[13px] border-collapse min-w-[700px]">
                <thead>
                    <tr class="border-b border-zinc-200 bg-zinc-50/80 text-xs font-medium text-zinc-500">
                        <th class="py-3 px-4">Kode Transaksi</th>
                        <th class="py-3 px-4">Pelanggan</th>
                        <th class="py-3 px-4 text-right">Nominal Refund</th>
                        <th class="py-3 px-4">Waktu Pembatalan</th>
                        <th class="py-3 px-4">Alasan Audit / Catatan Void</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse($daftarTransaksiVoid as $vTrx)
                        @php
                            $catatanVoid = $vTrx->riwayatStatus->where('status_baru', 'dibatalkan')->last()?->catatan ?? 'Pembatalan transaksi oleh staf';
                        @endphp
                        <tr class="hover:bg-zinc-50/70 transition">
                            <td class="p-4 font-mono font-bold text-xs text-rose-700">{{ $vTrx->kode }}</td>
                            <td class="p-4 font-medium text-zinc-900">{{ $vTrx->nama_pemesan }}</td>
                            <td class="p-4 text-right font-bold text-rose-600 tabular-nums">{{ format_rupiah($vTrx->total_akhir) }}</td>
                            <td class="p-4 text-xs text-zinc-500">{{ waktu_wib($vTrx->dibatalkan_pada ?? $vTrx->updated_at) }}</td>
                            <td class="p-4 text-zinc-700 text-xs">
                                <span class="px-2 py-0.5 rounded bg-zinc-100 border border-zinc-200 font-mono text-zinc-800">{{ $catatanVoid }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-xs text-zinc-400">
                                Tidak ada transaksi yang dibatalkan atau di-void pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Modal Konfirmasi Void / Refund Transaksi -->
        <div x-show="modalVoid" x-cloak @click.self="modalVoid = false" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/45 backdrop-blur-[2px] p-4">
            <div class="bg-white rounded-xl border border-zinc-200 w-full max-w-lg shadow-2xl overflow-hidden text-sm" x-show="pesananVoid">
                <div class="px-6 py-4 border-b border-zinc-200 flex items-center justify-between bg-rose-50/60">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-full bg-rose-600 text-white flex items-center justify-center text-xs font-bold">!</span>
                        <div>
                            <h3 class="text-base font-semibold text-rose-950">Konfirmasi Void / Refund Transaksi</h3>
                            <p class="text-xs text-rose-700 mt-0.5" x-text="'Pesanan: ' + pesananVoid?.kode + ' &middot; ' + pesananVoid?.nama_pemesan"></p>
                        </div>
                    </div>
                    <button type="button" @click="modalVoid = false" class="p-1.5 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-100 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" :action="'/admin/penjualan/' + pesananVoid?.id + '/void'" class="p-6 space-y-4">
                    @csrf

                    <!-- Ringkasan Nilai Transaksi -->
                    <div class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-200/80 flex items-center justify-between text-xs">
                        <div>
                            <span class="text-zinc-500 block">Metode Pembayaran:</span>
                            <span class="font-medium text-zinc-900" x-text="pesananVoid?.metode"></span>
                        </div>
                        <div class="text-right">
                            <span class="text-zinc-500 block">Nilai Transaksi:</span>
                            <span class="font-bold text-base text-rose-600" x-text="pesananVoid?.total_akhir"></span>
                        </div>
                    </div>

                    <!-- Pilihan Tindakan -->
                    <div>
                        <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Jenis Tindakan Pembatalan</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="flex items-center gap-2 p-3 rounded-lg border cursor-pointer transition" :class="jenisTindakan === 'void' ? 'border-[#78533B] bg-orange-50/40 text-zinc-900 font-semibold' : 'border-zinc-200 bg-white text-zinc-600'">
                                <input type="radio" name="jenis_tindakan" value="void" x-model="jenisTindakan" class="text-[#78533B]">
                                <div>
                                    <span class="block text-xs font-bold">Void Transaksi</span>
                                    <span class="block text-[11px] text-zinc-500 font-normal">Salah input / belum bayar</span>
                                </div>
                            </label>
                            <label class="flex items-center gap-2 p-3 rounded-lg border cursor-pointer transition" :class="jenisTindakan === 'refund' ? 'border-rose-600 bg-rose-50/40 text-zinc-900 font-semibold' : 'border-zinc-200 bg-white text-zinc-600'">
                                <input type="radio" name="jenis_tindakan" value="refund" x-model="jenisTindakan" class="text-rose-600">
                                <div>
                                    <span class="block text-xs font-bold">Refund Dana</span>
                                    <span class="block text-[11px] text-zinc-500 font-normal">Retur produk rusak / gagal</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Alasan Wajib Audit Log -->
                    <div>
                        <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Alasan Pembatalan / Void (Wajib untuk Jejak Audit)</label>
                        <textarea
                            name="alasan_void"
                            rows="3"
                            required
                            minlength="5"
                            placeholder="Contoh: Pelanggan salah memilih varian minuman, transaksi dibatalkan sebelum racikan dibuat kasir."
                            class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900 focus:border-[#78533B] focus:outline-none"
                        ></textarea>
                        <p class="text-[11px] text-zinc-500 mt-1">Catatan ini akan tersimpan permanen di Log Audit Sistem Sembada.</p>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-zinc-100">
                        <button type="button" @click="modalVoid = false" class="px-4 py-2 rounded-lg border border-zinc-200 font-medium text-zinc-700 hover:bg-zinc-50 cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-rose-700 hover:bg-rose-800 text-white font-semibold shadow-sm cursor-pointer">
                            Eksekusi Void Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.admin>