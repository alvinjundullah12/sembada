<x-layouts.admin title="Pusat Bantuan & Tiket · Sembada ERP">
    <div x-data="{ cari: '', filterStatus: 'semua' }" class="space-y-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-zinc-900">Pusat Bantuan &amp; Tiket Masuk</h1>
            <p class="text-sm text-zinc-500 mt-1">Tinjau pertanyaan, permintaan reservasi khusus, atau kendala pelanggan dan kirimkan balasan resmi.</p>
        </div>

        <!-- Quick SOP Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-[13px]">
            <div class="bg-white rounded-xl border border-zinc-200/90 p-5 space-y-1.5 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                <span class="text-xs font-medium text-[#78533B]">Panduan Cepat</span>
                <h2 class="font-semibold text-sm text-zinc-900">Pembayaran QRIS Belum Terkonfirmasi</h2>
                <p class="text-zinc-600 leading-relaxed">Periksa menu <strong>Pembayaran</strong>, cek mutasi bank masuk, lalu klik Verifikasi Lunas dengan menyertakan catatan audit.</p>
            </div>
            <div class="bg-white rounded-xl border border-zinc-200/90 p-5 space-y-1.5 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                <span class="text-xs font-medium text-[#78533B]">Panduan Cepat</span>
                <h2 class="font-semibold text-sm text-zinc-900">Pemotongan Stok Resep Otomatis</h2>
                <p class="text-zinc-600 leading-relaxed">Stok bahan baku berkurang saat status pesanan masuk tahap <strong>Diproses</strong> berdasarkan komposisi di <strong>Bill of Materials</strong>.</p>
            </div>
            <div class="bg-white rounded-xl border border-zinc-200/90 p-5 space-y-1.5 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                <span class="text-xs font-medium text-[#78533B]">Panduan Cepat</span>
                <h2 class="font-semibold text-sm text-zinc-900">SLA Klaim Garansi 2 Jam</h2>
                <p class="text-zinc-600 leading-relaxed">Klaim kerusakan kemasan/racikan diproses lewat tab <strong>Pengembalian &amp; RMA</strong> dalam maksimal 2 jam sejak pesanan selesai.</p>
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="bg-white rounded-xl border border-zinc-200/90 p-4 flex flex-col sm:flex-row items-center justify-between gap-3 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
            <div class="flex items-center gap-1.5 text-xs font-medium">
                <button type="button" @click="filterStatus = 'semua'" :class="filterStatus === 'semua' ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition">Semua ({{ $daftarTiket->count() }})</button>
                <button type="button" @click="filterStatus = 'terbuka'" :class="filterStatus === 'terbuka' ? 'bg-amber-600 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition">Menunggu Balasan</button>
                <button type="button" @click="filterStatus = 'selesai'" :class="filterStatus === 'selesai' ? 'bg-emerald-700 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition">Selesai</button>
            </div>
            <div class="relative w-full sm:w-72">
                <input type="text" x-model="cari" placeholder="Cari nomor tiket, pengirim, atau subjek..." class="w-full pl-9 pr-4 py-2 rounded-lg border border-zinc-200 bg-zinc-50 text-[13px] text-zinc-900 placeholder-zinc-400 focus:border-[#78533B] focus:bg-white focus:outline-none">
                <svg class="w-4 h-4 text-zinc-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
        </div>

        <!-- Tickets List -->
        <div class="space-y-4">
            @forelse($daftarTiket as $t)
                @php $sudahSelesai = $t->status === 'selesai'; @endphp
                <div
                    x-show="(filterStatus === 'semua' || (filterStatus === 'selesai' ? {{ $sudahSelesai ? 'true' : 'false' }} : {{ !$sudahSelesai ? 'true' : 'false' }})) && (!cari || '{{ strtolower($t->nomor_tiket . ' ' . $t->subjek . ' ' . ($t->nama_pengirim ?? '')) }}'.includes(cari.toLowerCase()))"
                    class="bg-white rounded-xl border border-zinc-200/90 p-5 space-y-3 shadow-[0_1px_2px_rgba(0,0,0,0.03)] text-[13px]"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-zinc-100 pb-3">
                        <div>
                            <span class="font-mono font-semibold text-sm text-zinc-900">{{ $t->nomor_tiket }}</span>
                            <span class="mx-1.5 text-zinc-300">&middot;</span>
                            <span class="font-semibold text-[#78533B]">{{ $t->subjek }}</span>
                            <p class="text-xs text-zinc-500 mt-0.5">
                                Pengirim: {{ $t->nama_pengirim ?? $t->user?->nama ?? 'Tamu' }} ({{ $t->email_pengirim ?? $t->user?->email ?? '-' }})
                                &middot; {{ waktu_wib($t->created_at) }}
                            </p>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-md text-xs font-medium border capitalize {{ $sudahSelesai ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-amber-50 border-amber-200 text-amber-800' }}">
                            {{ $t->status }}
                        </span>
                    </div>

                    <p class="text-zinc-800 leading-relaxed">{{ $t->pesan }}</p>

                    <form method="POST" action="{{ route('admin.bantuan.balas', $t) }}" class="flex flex-col sm:flex-row gap-2 pt-2">
                        @csrf
                        <input type="text" name="balasan_admin" value="{{ $t->balasan_admin }}" required placeholder="Tulis balasan resmi tim Sembada..." class="flex-1 rounded-lg border border-zinc-200 px-3.5 py-2 text-[13px] focus:border-[#78533B] focus:outline-none">
                        <button type="submit" class="px-4 py-2 rounded-lg bg-zinc-900 hover:bg-[#78533B] text-white text-[13px] font-medium transition whitespace-nowrap">
                            {{ $t->balasan_admin ? 'Perbarui Balasan' : 'Kirim Balasan Resmi' }}
                        </button>
                    </form>
                </div>
            @empty
                <div class="bg-white rounded-xl border border-zinc-200/90 p-10 text-center text-sm text-zinc-500">
                    Belum ada tiket bantuan pelanggan masuk saat ini.
                </div>
            @endforelse
        </div>
    </div>
</x-layouts.admin>
