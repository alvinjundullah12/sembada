<x-layouts.admin title="Analitik & Statistik · Sembada ERP">
    @php
        $jamMax = max(1, max($jamSibukWib));
        $totalSemuaLayanan = max(1, $perLayanan->sum('count'));
    @endphp

    <div class="space-y-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-zinc-900">Analitik Operasional &amp; Perilaku Pelanggan</h1>
            <p class="text-sm text-zinc-500 mt-1">Kenali pola jam ramai barista (13:00 &ndash; 23:00 WIB), retensi pelanggan, dan kanal terkuat outlet.</p>
        </div>

        <!-- Analitik KPIs -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-kpi-card judul="Rata-rata Transaksi (AOV)" :nilai="format_rupiah($rataRataBelanja)" subteks="Nilai belanja rata-rata pelanggan" />
            <x-kpi-card judul="Pelanggan Kembali" :nilai="$persenRepeat . '%'" aksen="hijau" :subteks="'Dari ' . $totalPelangganTransaksi . ' pelanggan bertransaksi >1x'" />
            <x-kpi-card judul="Member Gold Loyal" :nilai="($sebaranTier['gold'] ?? 0) . ' Member'" subteks="Tier tertinggi program loyalitas" />
            <x-kpi-card judul="Jam Puncak Order" :nilai="sprintf('%02d:00 WIB', array_search(max($jamSibukWib), $jamSibukWib))" subteks="{{ max($jamSibukWib) }} pesanan tercatat di jam ini" />
        </div>

        <!-- Hourly Distribution (13:00 - 23:00 WIB) -->
        <div class="bg-white rounded-xl border border-zinc-200/90 p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.03)] space-y-5">
            <div>
                <h2 class="text-base font-semibold text-zinc-900">Distribusi Transaksi per Jam Operasional (13:00 &ndash; 23:00 WIB)</h2>
                <p class="text-xs text-zinc-500 mt-0.5">Membantu penjadwalan shift barista dan kesiapan bahan sebelum jam sibuk</p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-6 lg:grid-cols-11 gap-2.5 text-center text-xs">
                @foreach($jamSibukWib as $jam => $jumlah)
                    @php $rasio = $jumlah / $jamMax; @endphp
                    <div class="p-3 rounded-xl border transition {{ $jumlah > 0 ? ($rasio >= 0.7 ? 'bg-zinc-900 text-white border-zinc-900' : 'bg-[#FAF6F0] text-zinc-900 border-[#DFD2C0]') : 'bg-zinc-50 text-zinc-400 border-zinc-200/80' }}">
                        <span class="block font-mono text-xs opacity-80">{{ sprintf('%02d:00', $jam) }}</span>
                        <span class="font-semibold text-lg block mt-1 tabular-nums">{{ $jumlah }}</span>
                        <span class="text-xs opacity-75 block mt-0.5 tabular-nums">{{ $omzetPerJamWib[$jam] > 0 ? number_format($omzetPerJamWib[$jam] / 1000, 0) . 'rb' : '-' }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Bottom Grid: Tier Sebaran & Layanan & Produk -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <div class="lg:col-span-5 bg-white rounded-xl border border-zinc-200/90 p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.03)] space-y-4">
                <h2 class="text-base font-semibold text-zinc-900">Komposisi Kanal Layanan</h2>
                <div class="space-y-3 text-[13px]">
                    @forelse($perLayanan as $namaLayanan => $info)
                        @php $pct = round(($info['count'] / $totalSemuaLayanan) * 100); @endphp
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="font-medium text-zinc-900">{{ $namaLayanan }} ({{ $info['count'] }} pesanan)</span>
                                <span class="font-semibold text-[#78533B] tabular-nums">{{ $pct }}% &middot; {{ format_rupiah($info['omzet']) }}</span>
                            </div>
                            <div class="w-full h-1.5 rounded-full bg-zinc-100 overflow-hidden">
                                <div class="h-full bg-[#78533B] rounded-full" style="width: {{ max(5, $pct) }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-zinc-500">Belum ada transaksi pesanan masuk.</p>
                    @endforelse
                </div>

                <div class="pt-4 border-t border-zinc-100 flex items-center justify-between text-xs">
                    <span class="text-zinc-500 font-medium">Sebaran Member:</span>
                    <div class="flex items-center gap-1.5 font-medium">
                        <span class="px-2 py-0.5 rounded-md bg-amber-50 border border-amber-200 text-amber-800">Gold {{ $sebaranTier['gold'] ?? 0 }}</span>
                        <span class="px-2 py-0.5 rounded-md bg-zinc-100 border border-zinc-200 text-zinc-700">Silver {{ $sebaranTier['silver'] ?? 0 }}</span>
                        <span class="px-2 py-0.5 rounded-md bg-orange-50 border border-orange-200 text-[#78533B]">Bronze {{ $sebaranTier['bronze'] ?? 0 }}</span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 bg-white rounded-xl border border-zinc-200/90 p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.03)] space-y-4">
                <h2 class="text-base font-semibold text-zinc-900">Kontribusi Produk Terbaik</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[13px] border-collapse">
                        <thead>
                            <tr class="border-b border-zinc-200 text-xs font-medium text-zinc-500">
                                <th class="pb-2.5">Menu</th>
                                <th class="pb-2.5 text-center">Terjual</th>
                                <th class="pb-2.5 text-right">Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100">
                            @forelse($produkTerlaris as $pr)
                                <tr>
                                    <td class="py-3 font-medium text-zinc-900">{{ $pr->nama_produk_snapshot }} <span class="font-mono text-xs text-zinc-400 font-normal ml-1">{{ $pr->sku_snapshot }}</span></td>
                                    <td class="py-3 text-center font-medium text-zinc-700 tabular-nums">{{ $pr->total_qty }} porsi</td>
                                    <td class="py-3 text-right font-semibold text-zinc-900 tabular-nums">{{ format_rupiah($pr->total_omzet) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-6 text-center text-zinc-500">Belum ada data produk terjual.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
