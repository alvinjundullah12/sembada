<x-layouts.admin title="Rekonsiliasi Pembayaran · Sembada ERP">
    <div x-data="{ filterStatus: 'semua', cari: '' }" class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-zinc-900">Rekonsiliasi &amp; Verifikasi Pembayaran</h1>
                <p class="text-sm text-zinc-500 mt-1">Pantau transaksi QRIS, Virtual Account, E-Wallet, dan verifikasi pembayaran manual dengan jejak audit.</p>
            </div>
        </div>

        <!-- KPIs -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <x-kpi-card judul="Pembayaran Diterima" :nilai="format_rupiah($ringkasanBayar['settlement_nominal'])" aksen="hijau" :subteks="$ringkasanBayar['settlement_count'] . ' transaksi berstatus settlement'" />
            <x-kpi-card judul="Menunggu Pembayaran" :nilai="format_rupiah($ringkasanBayar['pending_nominal'])" :aksen="$ringkasanBayar['pending_count'] > 0 ? 'merah' : 'cokelat'" :subteks="$ringkasanBayar['pending_count'] . ' transaksi menunggu pelunasan'" />
            <x-kpi-card judul="Kedaluwarsa / Dibatalkan" :nilai="$ringkasanBayar['gagal_count'] . ' Transaksi'" subteks="Otomatis dibatalkan oleh gateway" />
        </div>

        <!-- Komposisi Metode Pembayaran -->
        @if($komposisiMetode->isNotEmpty())
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5">
                @foreach($komposisiMetode as $km)
                    <div class="bg-white rounded-xl border border-zinc-200/90 p-4 text-[13px] shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                        <span class="text-xs font-medium text-[#78533B] block">{{ strtoupper(str_replace('_', ' ', (string) $km->metode)) }}</span>
                        <span class="font-semibold text-lg text-zinc-900 block mt-1 tabular-nums">{{ format_rupiah($km->total_nominal) }}</span>
                        <span class="text-xs text-zinc-500">{{ $km->total_transaksi }} transaksi lunas</span>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Filter Bar -->
        <div class="bg-white rounded-xl border border-zinc-200/90 p-4 flex flex-col sm:flex-row items-center justify-between gap-3 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
            <div class="flex items-center gap-1.5 text-xs font-medium">
                <button type="button" @click="filterStatus = 'semua'" :class="filterStatus === 'semua' ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition">Semua</button>
                <button type="button" @click="filterStatus = 'settlement'" :class="filterStatus === 'settlement' ? 'bg-emerald-700 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition">Lunas (Settlement)</button>
                <button type="button" @click="filterStatus = 'pending'" :class="filterStatus === 'pending' ? 'bg-amber-600 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition">Menunggu Cek</button>
            </div>
            <div class="relative w-full sm:w-72">
                <input type="text" x-model="cari" placeholder="Cari referensi atau kode pesanan..." class="w-full pl-9 pr-4 py-2 rounded-lg border border-zinc-200 bg-zinc-50 text-[13px] text-zinc-900 placeholder-zinc-400 focus:border-[#78533B] focus:bg-white focus:outline-none">
                <svg class="w-4 h-4 text-zinc-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
        </div>

        <!-- Payment Table -->
        <div class="bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-x-auto">
            <table class="w-full text-left text-[13px] border-collapse min-w-[780px]">
                <thead>
                    <tr class="border-b border-zinc-200 bg-zinc-50/80 text-xs font-medium text-zinc-500">
                        <th class="py-3 px-4">Referensi &amp; Pesanan</th>
                        <th class="py-3 px-4">Metode &amp; Nominal</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4">Verifikasi Manual (Wajib Catatan Audit)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse($daftarPembayaran as $byr)
                        <tr
                            x-show="(filterStatus === 'semua' || filterStatus === '{{ $byr->status }}') && (!cari || '{{ strtolower($byr->referensi_eksternal . ' ' . ($byr->pesanan?->kode ?? '') . ' ' . ($byr->pesanan?->nama_pemesan ?? '')) }}'.includes(cari.toLowerCase()))"
                            class="hover:bg-zinc-50/70 transition"
                        >
                            <td class="p-4">
                                <span class="font-mono text-xs font-semibold text-zinc-900 block">{{ $byr->referensi_eksternal }}</span>
                                <span class="text-zinc-500 text-xs">
                                    Pesanan: <strong class="font-mono text-[#78533B]">{{ $byr->pesanan?->kode ?? '-' }}</strong>
                                    @if($byr->pesanan) &middot; {{ $byr->pesanan->nama_pemesan }} @endif
                                </span>
                            </td>
                            <td class="p-4">
                                <span class="font-semibold text-sm text-zinc-900 block tabular-nums">{{ format_rupiah($byr->nominal) }}</span>
                                <span class="text-xs font-medium text-[#78533B]">{{ strtoupper(str_replace('_', ' ', (string) $byr->metode)) }}</span>
                            </td>
                            <td class="p-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-medium border capitalize {{ $byr->status === 'settlement' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : ($byr->status === 'pending' ? 'bg-amber-50 border-amber-200 text-amber-800' : 'bg-rose-50 border-rose-200 text-rose-800') }}">
                                    {{ $byr->status }}
                                </span>
                            </td>
                            <td class="p-4">
                                @if($byr->status !== 'settlement')
                                    <form method="POST" action="{{ route('admin.pembayaran.verifikasi', $byr) }}" class="flex gap-2">
                                        @csrf
                                        <input type="text" name="catatan_verifikasi" required minlength="10" placeholder="Alasan verifikasi manual (min. 10 karakter)..." class="flex-1 rounded-lg border border-zinc-200 px-3 py-1.5 text-[13px] focus:border-[#78533B] focus:outline-none">
                                        <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold whitespace-nowrap transition">
                                            Verifikasi Lunas
                                        </button>
                                    </form>
                                @else
                                    <div class="text-zinc-600">
                                        <p class="font-medium text-zinc-900">{{ $byr->catatan_verifikasi ?? 'Terverifikasi otomatis via Payment Gateway' }}</p>
                                        <span class="text-xs text-zinc-500">
                                            {{ $byr->dibayar_pada ? waktu_wib($byr->dibayar_pada) : '-' }}
                                            @if($byr->verifikator) &middot; Oleh: {{ $byr->verifikator->nama }} @endif
                                        </span>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-10 text-center text-zinc-500">Belum ada catatan transaksi pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if($daftarPembayaran->hasPages())
                <div class="p-4 border-t border-zinc-100">{{ $daftarPembayaran->links() }}</div>
            @endif
        </div>
    </div>
</x-layouts.admin>
