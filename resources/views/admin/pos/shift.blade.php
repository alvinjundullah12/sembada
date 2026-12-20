<x-layouts.pos title="Shift Kasir · Point of Sale Sembada" activeMenu="shift">

    @php
        $durasi = $shiftAktif->waktu_buka->diff(now());
        $durasiText = ($durasi->h > 0 ? "{$durasi->h} jam " : '') . "{$durasi->i} menit";
    @endphp

    <div x-data="{
        kasSeharusnya: {{ $kasSeharusnya }},
        uangFisikDiLaci: {{ $kasSeharusnya }},
        modalTutupShiftTerbuka: false,
        modalMutasiTerbuka: false,
        formatRupiah(val) {
            return 'Rp' + Number(val || 0).toLocaleString('id-ID');
        },
        hitungSelisih() {
            return Number(this.uangFisikDiLaci || 0) - this.kasSeharusnya;
        }
    }" 
    class="flex-1 overflow-y-auto pos-scroll p-6 lg:p-8 space-y-6 bg-[#FAF9F6] print:overflow-visible print:p-0 print:bg-white print:space-y-0">

        {{-- SCREEN INTERACTIVE UI (HIDDEN WHEN PRINTING) --}}
        <div class="print:hidden space-y-6">

        {{-- PAGE HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-zinc-900 tracking-tight">Shift kasir</h1>
                <p class="text-xs text-zinc-500 mt-0.5">Kelola penerimaan dan pastikan kas tetap sesuai.</p>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <button type="button" 
                        onclick="window.print()"
                        class="px-4 py-2 rounded-xl border border-zinc-300 bg-white hover:bg-zinc-50 text-xs font-bold text-zinc-700 shadow-sm transition">
                    Cetak ringkasan
                </button>
                <button type="button" 
                        @click="modalTutupShiftTerbuka = true"
                        class="px-4 py-2 rounded-xl bg-[#78533B] hover:bg-[#634430] active:scale-[0.98] text-white text-xs font-bold shadow-sm transition">
                    Tutup shift
                </button>
            </div>
        </div>

        {{-- DARK HERO BANNER: ACTIVE SHIFT --}}
        <div class="p-6 rounded-2xl bg-[#161311] text-white border border-zinc-800 flex flex-col md:flex-row md:items-center justify-between gap-6 shadow-md">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="text-[11px] font-black uppercase tracking-widest text-emerald-400">SHIFT AKTIF</span>
                </div>
                <h2 class="text-xl font-extrabold tracking-tight">
                    Shift operasional · {{ $kasirUser->nama ?? 'Nadia' }}
                </h2>
                <div class="text-xs text-zinc-400 font-mono mt-1">
                    #SHF-{{ $shiftAktif->waktu_buka->format('ymd') }}-01 · {{ $shiftAktif->waktu_buka->isoFormat('dddd, D MMMM Y') }}
                </div>
            </div>

            <div class="flex items-center gap-6 text-xs border-t md:border-t-0 md:border-l border-zinc-800 pt-4 md:pt-0 md:pl-6">
                <div>
                    <span class="text-zinc-500 block text-[11px]">Jadwal</span>
                    <span class="font-bold text-zinc-200">13.00–23.00</span>
                </div>
                <div>
                    <span class="text-zinc-500 block text-[11px]">Berjalan sejak {{ $shiftAktif->waktu_buka->format('H.i') }}</span>
                    <span class="font-bold text-zinc-200">{{ $durasiText }}</span>
                </div>
                <div>
                    <span class="text-zinc-500 block text-[11px]">Lokasi</span>
                    <span class="font-bold text-zinc-200">Outlet utama · Terminal 01</span>
                </div>
            </div>
        </div>

        {{-- 4 SUMMARY METRIC TILES --}}
        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            {{-- 1. Penerimaan Pembayaran --}}
            <div class="bg-white p-5 rounded-2xl border border-zinc-200 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-zinc-500">Penerimaan pembayaran</span>
                    <div class="text-2xl font-black text-zinc-900 mt-1.5 tracking-tight">
                        Rp{{ number_format($totalPenerimaan, 0, ',', '.') }}
                    </div>
                </div>
                <span class="text-[11px] text-zinc-400 mt-2 block">Total tunai, QRIS, dan kartu</span>
            </div>

            {{-- 2. Transaksi Dibayar --}}
            <div class="bg-white p-5 rounded-2xl border border-zinc-200 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-zinc-500">Transaksi dibayar</span>
                    <div class="text-2xl font-black text-zinc-900 mt-1.5 tracking-tight">
                        {{ $transaksiDibayarCount }}
                    </div>
                </div>
                <span class="text-[11px] text-zinc-400 mt-2 block">Tidak termasuk pesanan belum bayar</span>
            </div>

            {{-- 3. Pesanan Belum Bayar --}}
            <div class="bg-white p-5 rounded-2xl border border-zinc-200 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-zinc-500">Pesanan belum bayar</span>
                    <div class="text-2xl font-black text-zinc-900 mt-1.5 tracking-tight">
                        {{ $pesananBelumBayarCount }}
                    </div>
                </div>
                <span class="text-[11px] text-zinc-400 mt-2 block">Selesaikan sebelum tutup shift</span>
            </div>

            {{-- 4. Kas Seharusnya --}}
            <div class="bg-white p-5 rounded-2xl border border-zinc-200 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-zinc-500">Kas seharusnya</span>
                    <div class="text-2xl font-black text-zinc-900 mt-1.5 tracking-tight">
                        Rp{{ number_format($kasSeharusnya, 0, ',', '.') }}
                    </div>
                </div>
                <span class="text-[11px] text-zinc-400 mt-2 block">Termasuk modal dan mutasi kas</span>
            </div>
        </div>

        {{-- TWO COLUMNS: DETAILS & CASH RECONCILIATION --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            {{-- LEFT COLUMN (~7 cols / 60%) --}}
            <div class="lg:col-span-7 space-y-6">
                
                {{-- Penerimaan per Metode --}}
                <div class="bg-white p-5 rounded-2xl border border-zinc-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-sm text-zinc-900">Penerimaan per metode</h3>
                        <span class="text-xs text-zinc-400">{{ $transaksiDibayarCount }} transaksi dibayar</span>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-100">
                            <span class="text-[11px] text-zinc-500 block font-medium">Tunai</span>
                            <div class="text-base font-extrabold text-zinc-900 mt-1">
                                Rp{{ number_format($tunai, 0, ',', '.') }}
                            </div>
                            <span class="text-[10px] text-zinc-400 mt-0.5 block">{{ $tunaiCount }} transaksi</span>
                        </div>

                        <div class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-100">
                            <span class="text-[11px] text-zinc-500 block font-medium">QRIS</span>
                            <div class="text-base font-extrabold text-zinc-900 mt-1">
                                Rp{{ number_format($qris, 0, ',', '.') }}
                            </div>
                            <span class="text-[10px] text-zinc-400 mt-0.5 block">{{ $qrisCount }} transaksi</span>
                        </div>

                        <div class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-100">
                            <span class="text-[11px] text-zinc-500 block font-medium">Kartu debit</span>
                            <div class="text-base font-extrabold text-zinc-900 mt-1">
                                Rp{{ number_format($kartu, 0, ',', '.') }}
                            </div>
                            <span class="text-[10px] text-zinc-400 mt-0.5 block">{{ $kartuCount }} transaksi</span>
                        </div>
                    </div>
                </div>

                {{-- Mutasi Kas Table --}}
                <div class="bg-white rounded-2xl border border-zinc-200 shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-zinc-100 flex items-center justify-between">
                        <div>
                            <h3 class="font-bold text-sm text-zinc-900">Mutasi kas</h3>
                        </div>

                        <button type="button" 
                                @click="modalMutasiTerbuka = true"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-zinc-300 bg-white hover:bg-zinc-50 text-xs font-bold text-zinc-700 transition">
                            <span>+ Tambah mutasi</span>
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="border-b border-zinc-100 text-zinc-400 font-bold uppercase tracking-wider bg-zinc-50/60">
                                    <th class="py-3 px-5">WAKTU</th>
                                    <th class="py-3 px-5">KETERANGAN</th>
                                    <th class="py-3 px-5 text-right">NOMINAL</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100">
                                @forelse($shiftAktif->mutasiKas as $mutasi)
                                    <tr class="hover:bg-zinc-50/60 transition">
                                        <td class="py-3 px-5 text-zinc-500 font-medium">{{ $mutasi->created_at->format('H.i') }}</td>
                                        <td class="py-3 px-5 font-bold text-zinc-800">
                                            {{ $mutasi->kategori }}
                                            @if($mutasi->keterangan)
                                                <span class="block text-[11px] font-normal text-zinc-400 mt-0.5">{{ $mutasi->keterangan }}</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-5 text-right font-bold text-sm {{ $mutasi->jenis === 'keluar' ? 'text-rose-600' : ($mutasi->kategori === 'Modal awal · Buka shift' ? 'text-zinc-900' : 'text-emerald-600') }}">
                                            {{ $mutasi->jenis === 'keluar' ? '- ' : ($mutasi->kategori === 'Modal awal · Buka shift' ? '' : '+ ') }}Rp{{ number_format($mutasi->nominal, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="py-8 text-center text-zinc-400">Belum ada mutasi kas tambahan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Riwayat Shift Terakhir --}}
                <div class="bg-white p-5 rounded-2xl border border-zinc-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-sm text-zinc-900">Riwayat shift terakhir</h3>
                        <span class="text-xs text-zinc-400">{{ now()->subDay()->isoFormat('D MMMM Y') }}</span>
                    </div>

                    <div class="space-y-3">
                        @forelse($riwayatShift as $rs)
                            <div class="p-3.5 rounded-xl border border-zinc-100 bg-zinc-50/50 flex items-center justify-between">
                                <div>
                                    <span class="font-bold text-xs text-zinc-900 block">{{ $rs->nama_shift }}</span>
                                    <span class="text-[11px] text-zinc-400 mt-0.5 block">
                                        {{ $rs->kasir->nama ?? 'Kasir' }} · Sudah ditutup
                                    </span>
                                </div>

                                <div class="text-right">
                                    <span class="font-bold text-xs text-zinc-900 block">
                                        Rp{{ number_format($rs->total_penjualan_sistem, 0, ',', '.') }}
                                    </span>
                                    <span class="text-[11px] font-semibold {{ $rs->apakahSelisihMinus() ? 'text-rose-600' : 'text-emerald-600' }}">
                                        {{ $rs->apakahSelisihMinus() ? 'Selisih minus Rp ' . number_format(abs($rs->selisih), 0, ',', '.') : 'Kas sesuai · Selisih Rp0' }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="text-xs text-zinc-400 py-4 text-center">Belum ada riwayat shift sebelumnya.</div>
                        @endforelse
                    </div>
                </div>

            </div>

            {{-- RIGHT COLUMN (~5 cols / 40%): REKONSILIASI KAS CALCULATOR --}}
            <div class="lg:col-span-5">
                <div class="bg-white p-6 rounded-2xl border border-zinc-200 shadow-sm space-y-5 sticky top-6">
                    <div>
                        <h3 class="font-bold text-base text-zinc-900">Rekonsiliasi kas</h3>
                        <p class="text-xs text-zinc-500 mt-0.5">Hitung uang fisik di laci sebelum menutup shift.</p>
                    </div>

                    {{-- Math Breakdown --}}
                    <div class="space-y-2.5 text-xs border-t border-b border-zinc-100 py-4">
                        <div class="flex items-center justify-between text-zinc-600">
                            <span>Modal awal</span>
                            <span class="font-semibold text-zinc-900">Rp{{ number_format($shiftAktif->modal_awal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-zinc-600">
                            <span>Penerimaan tunai</span>
                            <span class="font-semibold text-emerald-700">+ Rp{{ number_format($tunai, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-zinc-600">
                            <span>Kas masuk</span>
                            <span class="font-semibold text-emerald-700">+ Rp{{ number_format($totalKasMasuk, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-zinc-600">
                            <span>Kas keluar</span>
                            <span class="font-semibold text-rose-700">- Rp{{ number_format($totalKasKeluar, 0, ',', '.') }}</span>
                        </div>
                        <div class="pt-2 border-t border-zinc-200 flex items-center justify-between text-sm font-bold text-zinc-900">
                            <span>Kas seharusnya</span>
                            <span>Rp{{ number_format($kasSeharusnya, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    {{-- Interactive Cash Input --}}
                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-1.5">Uang fisik di laci</label>
                        <div class="relative">
                            <input type="number" 
                                   x-model.number="uangFisikDiLaci" 
                                   class="w-full text-xl font-extrabold p-3.5 bg-zinc-50 border border-zinc-300 rounded-xl focus:ring-2 focus:ring-[#78533B]/30 focus:border-[#78533B] focus:outline-none tracking-tight">
                        </div>
                    </div>

                    {{-- Dynamic Selisih Result Alert --}}
                    <div class="p-4 rounded-xl border transition"
                         :class="hitungSelisih() === 0 ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-rose-50 border-rose-200 text-rose-900'">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold">Selisih kas</span>
                            <span class="text-base font-black" x-text="formatRupiah(hitungSelisih())"></span>
                        </div>
                        <div class="text-[11px] mt-1"
                             x-text="hitungSelisih() === 0 ? 'Sesuai dengan perhitungan sistem.' : (hitungSelisih() < 0 ? 'Peringatan: Terdapat selisih kas minus (kurang kas).' : 'Peringatan: Terdapat selisih kas lebih.')">
                        </div>
                    </div>

                    {{-- Pending Orders Warning Box --}}
                    @if($pesananBelumBayarCount > 0)
                        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 space-y-2.5">
                            <div class="text-xs font-bold">
                                {{ $pesananBelumBayarCount }} pesanan belum dibayar
                            </div>
                            <p class="text-[11px] text-amber-700">
                                Selesaikan atau batalkan pesanan terbuka sebelum melanjutkan tutup shift.
                            </p>
                            <a href="{{ route('admin.pos.pesanan', ['status' => 'belum_bayar']) }}"
                               class="w-full block text-center py-2 bg-white border border-amber-300 rounded-lg text-xs font-bold text-amber-900 hover:bg-amber-100/50 transition">
                                Lihat pesanan belum bayar
                            </a>
                        </div>
                    @endif

                    <div class="text-[11px] text-zinc-400 text-center">
                        Perhitungan ini masih draf. Shift tetap aktif sampai penutupan dikonfirmasi.
                    </div>
                </div>
            </div>

        </div>

        {{-- MODAL TUTUP SHIFT --}}
        <div x-cloak x-show="modalTutupShiftTerbuka"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
            <div @click.away="modalTutupShiftTerbuka = false"
                 class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden border border-zinc-200 p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-zinc-100 pb-3">
                    <h3 class="font-bold text-base text-zinc-900">Konfirmasi Tutup Shift Kasir</h3>
                    <button type="button" @click="modalTutupShiftTerbuka = false" class="text-zinc-400 hover:text-zinc-700">✕</button>
                </div>

                <form method="POST" action="{{ route('admin.pos.shift.tutup', $shiftAktif->id) }}">
                    @csrf
                    <div class="space-y-4">
                        <div class="p-3.5 bg-zinc-900 text-white rounded-xl flex items-center justify-between">
                            <span class="text-xs text-zinc-400">Kas Seharusnya:</span>
                            <span class="text-base font-bold">Rp{{ number_format($kasSeharusnya, 0, ',', '.') }}</span>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-zinc-700 mb-1">Uang Fisik yang Disetor (Rp)</label>
                            <input type="number" 
                                   name="uang_fisik_disetor" 
                                   x-model.number="uangFisikDiLaci" 
                                   required 
                                   class="w-full text-base font-bold p-2.5 bg-zinc-50 border border-zinc-300 rounded-xl">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-zinc-700 mb-1">Catatan Penutupan Shift (Opsional)</label>
                            <textarea name="catatan" 
                                      rows="2" 
                                      placeholder="Contoh: Seluruh kasir klop, laci kasir dirapikan..."
                                      class="w-full text-xs p-2.5 bg-zinc-50 border border-zinc-300 rounded-xl"></textarea>
                        </div>

                        <div class="pt-2 flex gap-2">
                            <button type="button" @click="modalTutupShiftTerbuka = false" class="w-1/3 py-2.5 border border-zinc-300 rounded-xl text-xs font-bold text-zinc-600 hover:bg-zinc-50">
                                Batal
                            </button>
                            <button type="submit" class="w-2/3 py-2.5 bg-[#78533B] hover:bg-[#634430] text-white rounded-xl text-xs font-bold shadow-md transition">
                                Konfirmasi & Tutup Shift
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- MODAL TAMBAH MUTASI KAS --}}
        <div x-cloak x-show="modalMutasiTerbuka"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
            <div @click.away="modalMutasiTerbuka = false"
                 class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden border border-zinc-200 p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-zinc-100 pb-3">
                    <h3 class="font-bold text-base text-zinc-900">Catat Mutasi Kas Laci</h3>
                    <button type="button" @click="modalMutasiTerbuka = false" class="text-zinc-400 hover:text-zinc-700">✕</button>
                </div>

                <form method="POST" action="{{ route('admin.pos.shift.mutasi') }}">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-zinc-700 mb-1.5">Jenis Mutasi</label>
                            <div class="grid grid-cols-2 gap-2 text-xs font-bold">
                                <label class="p-2.5 rounded-xl border border-zinc-300 text-center cursor-pointer has-[:checked]:bg-emerald-600 has-[:checked]:text-white has-[:checked]:border-emerald-600">
                                    <input type="radio" name="jenis" value="masuk" class="sr-only" checked>
                                    + Kas Masuk
                                </label>
                                <label class="p-2.5 rounded-xl border border-zinc-300 text-center cursor-pointer has-[:checked]:bg-rose-600 has-[:checked]:text-white has-[:checked]:border-rose-600">
                                    <input type="radio" name="jenis" value="keluar" class="sr-only">
                                    - Kas Keluar
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-zinc-700 mb-1">Kategori Mutasi</label>
                            <input type="text" 
                                   name="kategori" 
                                   required 
                                   placeholder="Contoh: Beli es batu / Tambahan pecahan kecil"
                                   class="w-full text-xs p-2.5 bg-zinc-50 border border-zinc-300 rounded-xl">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-zinc-700 mb-1">Nominal (Rp)</label>
                            <input type="number" 
                                   name="nominal" 
                                   required 
                                   min="1000"
                                   placeholder="50000"
                                   class="w-full text-base font-bold p-2.5 bg-zinc-50 border border-zinc-300 rounded-xl">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-zinc-700 mb-1">Keterangan Tambahan</label>
                            <textarea name="keterangan" 
                                      rows="2" 
                                      placeholder="Alasan pengeluaran atau sumber penambahan kas..."
                                      class="w-full text-xs p-2.5 bg-zinc-50 border border-zinc-300 rounded-xl"></textarea>
                        </div>

                        <div class="pt-2 flex gap-2">
                            <button type="button" @click="modalMutasiTerbuka = false" class="w-1/3 py-2.5 border border-zinc-300 rounded-xl text-xs font-bold text-zinc-600 hover:bg-zinc-50">
                                Batal
                            </button>
                            <button type="submit" class="w-2/3 py-2.5 bg-[#78533B] hover:bg-[#634430] text-white rounded-xl text-xs font-bold shadow-md transition">
                                Simpan Mutasi Kas
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        </div>{{-- END SCREEN INTERACTIVE UI --}}

        {{-- DEDICATED PRINT SUMMARY REPORT (VISIBLE ONLY WHEN PRINTING) --}}
        @php
            $persenTunai = $totalPenerimaan > 0 ? round(($tunai / $totalPenerimaan) * 100, 1) : 0;
            $persenQris = $totalPenerimaan > 0 ? round(($qris / $totalPenerimaan) * 100, 1) : 0;
            $persenKartu = $totalPenerimaan > 0 ? round(($kartu / $totalPenerimaan) * 100, 1) : 0;
        @endphp
        <div class="hidden print:block text-zinc-900 bg-white space-y-5 text-xs leading-relaxed">
            {{-- 1. KOP / HEADER LAPORAN --}}
            <div class="flex items-start justify-between border-b-2 border-zinc-900 pb-4">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('assets/images/logo-sembada.png') }}" alt="Sembada Logo" class="w-11 h-11 object-contain">
                    <div>
                        <div class="text-base font-extrabold tracking-wider uppercase text-zinc-900">SEMBADA COFFEE &amp; EATERY</div>
                        <div class="text-sm font-bold text-[#78533B]">Laporan Ringkasan Shift Kasir</div>
                        <div class="text-[11px] text-zinc-500">{{ $outlet->nama ?? 'Outlet utama' }} · Terminal 01</div>
                    </div>
                </div>
                <div class="text-right">
                    <span class="inline-block px-2.5 py-0.5 rounded bg-emerald-100 text-emerald-800 font-extrabold text-[10px] uppercase tracking-wider border border-emerald-300">
                        Shift Aktif
                    </span>
                    <div class="font-mono font-bold text-zinc-900 mt-1">
                        #SHF-{{ $shiftAktif->waktu_buka->format('ymd') }}-01
                    </div>
                    <div class="text-[11px] text-zinc-500">
                        Dicetak: {{ now()->isoFormat('dddd, D MMMM Y · HH.mm') }} WIB
                    </div>
                </div>
            </div>

            {{-- 2. INFORMASI SHIFT & KASIR --}}
            <div class="grid grid-cols-4 gap-3 p-3.5 rounded-xl bg-zinc-50 border border-zinc-200">
                <div>
                    <span class="text-[10px] uppercase tracking-wider text-zinc-500 font-bold block">Kasir Bertugas</span>
                    <span class="font-bold text-zinc-900 text-xs">{{ $kasirUser->nama ?? 'Nadia' }}</span>
                </div>
                <div>
                    <span class="text-[10px] uppercase tracking-wider text-zinc-500 font-bold block">Tanggal Shift</span>
                    <span class="font-bold text-zinc-900 text-xs">{{ $shiftAktif->waktu_buka->isoFormat('D MMMM Y') }}</span>
                </div>
                <div>
                    <span class="text-[10px] uppercase tracking-wider text-zinc-500 font-bold block">Waktu Buka</span>
                    <span class="font-bold text-zinc-900 text-xs">{{ $shiftAktif->waktu_buka->format('H.i') }} WIB (Jadwal 13.00–23.00)</span>
                </div>
                <div>
                    <span class="text-[10px] uppercase tracking-wider text-zinc-500 font-bold block">Durasi Berjalan</span>
                    <span class="font-bold text-zinc-900 text-xs">{{ $durasiText }}</span>
                </div>
            </div>

            {{-- 3. RINGKASAN KPI UTAMA --}}
            <div class="grid grid-cols-4 gap-3">
                <div class="p-3 rounded-xl border border-zinc-200">
                    <span class="text-[10px] font-bold text-zinc-500 uppercase tracking-wider block">Penerimaan Pembayaran</span>
                    <div class="text-base font-black text-zinc-900 mt-1">Rp{{ number_format($totalPenerimaan, 0, ',', '.') }}</div>
                    <span class="text-[10px] text-zinc-400">Tunai, QRIS &amp; Kartu</span>
                </div>
                <div class="p-3 rounded-xl border border-zinc-200">
                    <span class="text-[10px] font-bold text-zinc-500 uppercase tracking-wider block">Transaksi Dibayar</span>
                    <div class="text-base font-black text-zinc-900 mt-1">{{ $transaksiDibayarCount }}</div>
                    <span class="text-[10px] text-zinc-400">Pesanan lunas</span>
                </div>
                <div class="p-3 rounded-xl border border-zinc-200">
                    <span class="text-[10px] font-bold text-zinc-500 uppercase tracking-wider block">Belum Bayar</span>
                    <div class="text-base font-black text-zinc-900 mt-1">{{ $pesananBelumBayarCount }}</div>
                    <span class="text-[10px] text-zinc-400">Pesanan terbuka</span>
                </div>
                <div class="p-3 rounded-xl border border-zinc-800 bg-zinc-50">
                    <span class="text-[10px] font-bold text-zinc-600 uppercase tracking-wider block">Kas Seharusnya</span>
                    <div class="text-base font-black text-zinc-900 mt-1">Rp{{ number_format($kasSeharusnya, 0, ',', '.') }}</div>
                    <span class="text-[10px] text-zinc-500">Modal + Tunai + Mutasi</span>
                </div>
            </div>

            {{-- 4. RINCIAN METODE PEMBAYARAN & REKONSILIASI KAS --}}
            <div class="grid grid-cols-12 gap-4">
                {{-- Penerimaan per Metode --}}
                <div class="col-span-6 border border-zinc-200 rounded-xl overflow-hidden">
                    <div class="px-3.5 py-2.5 bg-zinc-100 border-b border-zinc-200 font-bold text-zinc-900">
                        Rincian Penerimaan per Metode
                    </div>
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-zinc-200 text-[10px] uppercase text-zinc-500">
                                <th class="py-2 px-3.5">Metode</th>
                                <th class="py-2 px-2 text-center">Trx</th>
                                <th class="py-2 px-2 text-right">Porsi</th>
                                <th class="py-2 px-3.5 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100">
                            <tr>
                                <td class="py-2 px-3.5 font-semibold">Tunai</td>
                                <td class="py-2 px-2 text-center">{{ $tunaiCount }}</td>
                                <td class="py-2 px-2 text-right text-zinc-500">{{ $persenTunai }}%</td>
                                <td class="py-2 px-3.5 text-right font-bold">Rp{{ number_format($tunai, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="py-2 px-3.5 font-semibold">QRIS</td>
                                <td class="py-2 px-2 text-center">{{ $qrisCount }}</td>
                                <td class="py-2 px-2 text-right text-zinc-500">{{ $persenQris }}%</td>
                                <td class="py-2 px-3.5 text-right font-bold">Rp{{ number_format($qris, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="py-2 px-3.5 font-semibold">Kartu Debit / VA</td>
                                <td class="py-2 px-2 text-center">{{ $kartuCount }}</td>
                                <td class="py-2 px-2 text-right text-zinc-500">{{ $persenKartu }}%</td>
                                <td class="py-2 px-3.5 text-right font-bold">Rp{{ number_format($kartu, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="border-t border-zinc-300 bg-zinc-50 font-extrabold">
                                <td class="py-2 px-3.5">Total Penerimaan</td>
                                <td class="py-2 px-2 text-center">{{ $transaksiDibayarCount }}</td>
                                <td class="py-2 px-2 text-right">100%</td>
                                <td class="py-2 px-3.5 text-right">Rp{{ number_format($totalPenerimaan, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- Rekonsiliasi Kas Laci --}}
                <div class="col-span-6 border border-zinc-200 rounded-xl overflow-hidden">
                    <div class="px-3.5 py-2.5 bg-zinc-100 border-b border-zinc-200 font-bold text-zinc-900">
                        Rekonsiliasi Kas Laci
                    </div>
                    <div class="p-3.5 space-y-2">
                        <div class="flex justify-between">
                            <span class="text-zinc-600">Modal awal</span>
                            <span class="font-semibold">Rp{{ number_format($shiftAktif->modal_awal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-600">(+) Penerimaan tunai</span>
                            <span class="font-semibold text-emerald-700">+ Rp{{ number_format($tunai, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-600">(+) Kas masuk lainnya</span>
                            <span class="font-semibold text-emerald-700">+ Rp{{ number_format($totalKasMasuk, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-600">(-) Kas keluar</span>
                            <span class="font-semibold text-rose-700">- Rp{{ number_format($totalKasKeluar, 0, ',', '.') }}</span>
                        </div>
                        <div class="pt-2 border-t border-zinc-200 flex justify-between font-bold text-zinc-900">
                            <span>Kas seharusnya (sistem)</span>
                            <span>Rp{{ number_format($kasSeharusnya, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between font-bold text-zinc-900">
                            <span>Uang fisik di laci (hitungan kasir)</span>
                            <span x-text="formatRupiah(uangFisikDiLaci)"></span>
                        </div>
                        <div class="pt-2 border-t border-zinc-300 flex justify-between font-extrabold"
                             :class="hitungSelisih() === 0 ? 'text-emerald-700' : 'text-rose-700'">
                            <span>Selisih kas</span>
                            <span>
                                <span x-text="formatRupiah(hitungSelisih())"></span>
                                (<span x-text="hitungSelisih() === 0 ? 'Sesuai' : (hitungSelisih() < 0 ? 'Kurang' : 'Lebih')"></span>)
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 5. RINCIAN MUTASI KAS --}}
            <div class="border border-zinc-200 rounded-xl overflow-hidden">
                <div class="px-3.5 py-2.5 bg-zinc-100 border-b border-zinc-200 flex items-center justify-between">
                    <span class="font-bold text-zinc-900">Catatan Mutasi Kas</span>
                    <span class="text-[11px] text-zinc-500">{{ $shiftAktif->mutasiKas->count() }} entri</span>
                </div>
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-zinc-200 text-[10px] uppercase text-zinc-500">
                            <th class="py-2 px-3.5 w-20">Waktu</th>
                            <th class="py-2 px-2 w-24">Jenis</th>
                            <th class="py-2 px-2">Kategori &amp; Keterangan</th>
                            <th class="py-2 px-3.5 text-right w-32">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @forelse($shiftAktif->mutasiKas as $mutasi)
                            <tr>
                                <td class="py-2 px-3.5 text-zinc-600 font-mono">{{ $mutasi->created_at->format('H.i') }}</td>
                                <td class="py-2 px-2 font-semibold">
                                    @if($mutasi->kategori === 'Modal awal · Buka shift')
                                        <span class="text-zinc-700">Modal Awal</span>
                                    @elseif($mutasi->jenis === 'keluar')
                                        <span class="text-rose-700">Kas Keluar</span>
                                    @else
                                        <span class="text-emerald-700">Kas Masuk</span>
                                    @endif
                                </td>
                                <td class="py-2 px-2">
                                    <span class="font-bold text-zinc-900">{{ $mutasi->kategori }}</span>
                                    @if($mutasi->keterangan)
                                        <span class="text-zinc-500"> — {{ $mutasi->keterangan }}</span>
                                    @endif
                                </td>
                                <td class="py-2 px-3.5 text-right font-bold {{ $mutasi->jenis === 'keluar' ? 'text-rose-700' : ($mutasi->kategori === 'Modal awal · Buka shift' ? 'text-zinc-900' : 'text-emerald-700') }}">
                                    {{ $mutasi->jenis === 'keluar' ? '- ' : ($mutasi->kategori === 'Modal awal · Buka shift' ? '' : '+ ') }}Rp{{ number_format($mutasi->nominal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-4 text-center text-zinc-400">Tidak ada mutasi kas pada shift ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- 6. PENGESAHAN / TANDA TANGAN --}}
            <div class="pt-4 grid grid-cols-2 gap-8 text-center">
                <div>
                    <div class="text-[11px] text-zinc-500">Diserahkan oleh (Kasir),</div>
                    <div class="h-14"></div>
                    <div class="border-t border-zinc-400 pt-1.5 font-bold text-zinc-900 w-48 mx-auto">
                        {{ $kasirUser->nama ?? 'Nadia' }}
                    </div>
                </div>
                <div>
                    <div class="text-[11px] text-zinc-500">Diperiksa oleh (Supervisor / Manajer),</div>
                    <div class="h-14"></div>
                    <div class="border-t border-zinc-400 pt-1.5 font-bold text-zinc-900 w-48 mx-auto">
                        (........................................)
                    </div>
                </div>
            </div>
        </div>

    </div>

</x-layouts.pos>
