<x-layouts.admin title="Pengembalian & Retur RMA · Sembada ERP">
    <div class="space-y-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-zinc-900">Pengembalian &amp; Penukaran (RMA)</h1>
            <p class="text-sm text-zinc-500 mt-1">Tinjau pengajuan keluhan kemasan, ketidakcocokan racikan, atau retur produk dalam batas garansi 2 jam.</p>
        </div>

        <!-- RMA KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-kpi-card judul="Tiket Perlu Ditinjau" :nilai="$ringkasanRetur['menunggu'] . ' Kasus'" :aksen="$ringkasanRetur['menunggu'] > 0 ? 'merah' : 'hijau'" subteks="SLA respon maksimal 2 jam" />
            <x-kpi-card judul="Retur Disetujui" :nilai="$ringkasanRetur['disetujui'] . ' Kasus'" subteks="Menunggu proses penggantian" />
            <x-kpi-card judul="Kasus Selesai" :nilai="$ringkasanRetur['selesai'] . ' Kasus'" aksen="hijau" subteks="Tuntas ditangani CS / Barista" />
            <x-kpi-card judul="Total Nilai Klaim" :nilai="format_rupiah($ringkasanRetur['total_refund'])" subteks="Akumulasi refund disetujui" />
        </div>

        <!-- RMA Tickets List -->
        <div class="space-y-4">
            @forelse($daftarRetur as $r)
                <div class="bg-white rounded-xl border border-zinc-200/90 p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] space-y-4 text-[13px]">
                    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-zinc-100 pb-3.5">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-mono font-semibold text-sm text-zinc-900">{{ $r->nomor_rma }}</span>
                                <span class="text-zinc-300">&middot;</span>
                                <span class="font-mono text-xs font-medium text-[#78533B]">Order {{ $r->pesanan?->kode ?? '-' }}</span>
                            </div>
                            <p class="text-xs text-zinc-500 mt-0.5">
                                Pelanggan: <strong class="font-medium text-zinc-900">{{ $r->user?->nama ?? $r->pesanan?->nama_pemesan ?? '-' }}</strong>
                                &middot; Diajukan {{ waktu_wib($r->created_at) }}
                            </p>
                        </div>

                        <div class="flex items-center gap-2">
                            @if($r->nominal_refund)
                                <span class="font-semibold text-zinc-900 bg-zinc-50 border border-zinc-200 px-2.5 py-1 rounded-md text-xs tabular-nums">
                                    Klaim: {{ format_rupiah($r->nominal_refund) }}
                                </span>
                            @endif
                            <span class="px-2.5 py-1 rounded-md text-xs font-medium border capitalize {{ in_array($r->status, ['disetujui', 'selesai'], true) ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : ($r->status === 'ditolak' ? 'bg-rose-50 border-rose-200 text-rose-800' : 'bg-amber-50 border-amber-200 text-amber-800') }}">
                                {{ $r->status }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                        <div class="md:col-span-6 space-y-1">
                            <p class="text-zinc-900"><strong class="font-semibold">Alasan:</strong> {{ $r->alasan }}</p>
                            <p class="text-zinc-600">{{ $r->deskripsi_kendala }}</p>
                            @if($r->opsi_penyelesaian)
                                <p class="text-xs text-[#78533B] font-medium">Permintaan Pelanggan: {{ ucfirst(str_replace('_', ' ', (string) $r->opsi_penyelesaian)) }}</p>
                            @endif
                        </div>

                        <div class="md:col-span-6">
                            <form method="POST" action="{{ route('admin.pengembalian.proses', $r) }}" class="flex flex-col sm:flex-row gap-2">
                                @csrf
                                <select name="status" class="rounded-lg border border-zinc-200 px-3 py-2 font-medium text-[13px] text-zinc-900 focus:border-[#78533B] focus:outline-none">
                                    <option value="disetujui" @selected($r->status === 'disetujui')>Setujui Retur / Refund</option>
                                    <option value="selesai" @selected($r->status === 'selesai')>Tandai Selesai</option>
                                    <option value="ditolak" @selected($r->status === 'ditolak')>Tolak Pengajuan</option>
                                </select>
                                <input type="text" name="catatan_admin" value="{{ $r->catatan_admin }}" required minlength="5" placeholder="Catatan keputusan admin (min. 5 karakter)" class="flex-1 rounded-lg border border-zinc-200 px-3 py-2 text-[13px] focus:border-[#78533B] focus:outline-none">
                                <button type="submit" class="px-4 py-2 rounded-lg bg-zinc-900 hover:bg-[#78533B] text-white text-[13px] font-medium transition whitespace-nowrap">
                                    Simpan Keputusan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-xl border border-zinc-200/90 p-10 text-center text-sm text-zinc-500">
                    Tidak ada pengajuan pengembalian atau penukaran RMA yang terbuka saat ini.
                </div>
            @endforelse
        </div>

        @if($daftarRetur->hasPages())
            <div>{{ $daftarRetur->links() }}</div>
        @endif
    </div>
</x-layouts.admin>
