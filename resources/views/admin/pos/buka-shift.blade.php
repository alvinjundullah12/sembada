<x-layouts.pos title="Buka Shift Kasir · Point of Sale Sembada" activeMenu="shift">

    @php
        $jamSekarang = now()->hour;
        $labelShiftDefault = $jamSekarang < 18 ? 'Shift Siang' : 'Shift Malam';
        $namaShiftDefault = $labelShiftDefault . ' · ' . ($kasirUser->nama ?? 'Kasir');
    @endphp

    <div x-data="{
        kasirNama: @js($kasirUser->nama ?? 'Kasir'),
        labelShift: @js($labelShiftDefault),
        namaShift: @js(old('nama_shift', $namaShiftDefault)),
        modalAwal: {{ (int) old('modal_awal', 500000) }},
        pilihPresetShift(label) {
            this.labelShift = label;
            this.namaShift = label + ' · ' + this.kasirNama;
        },
        formatRupiah(val) {
            return 'Rp' + Number(val || 0).toLocaleString('id-ID');
        }
    }"
    class="flex-1 overflow-y-auto pos-scroll p-6 lg:p-10 bg-[#FAF9F6]">

        <div class="max-w-2xl mx-auto space-y-6">

            {{-- HERO HEADER --}}
            <div class="p-6 rounded-2xl bg-[#161311] text-white border border-zinc-800 shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                        <span class="text-[11px] font-black uppercase tracking-widest text-amber-400">BELUM ADA SHIFT AKTIF</span>
                    </div>
                    <h1 class="text-xl font-extrabold tracking-tight">Buka Shift Kasir</h1>
                    <p class="text-xs text-zinc-400 mt-1">
                        Hitung dan masukkan modal awal laci sebelum memulai transaksi POS.
                    </p>
                </div>

                <div class="text-xs border-t sm:border-t-0 sm:border-l border-zinc-800 pt-3 sm:pt-0 sm:pl-5 space-y-1 shrink-0">
                    <div class="text-zinc-400">Kasir: <span class="font-bold text-white">{{ $kasirUser->nama ?? 'Kasir' }}</span></div>
                    <div class="text-zinc-400">Outlet: <span class="font-bold text-zinc-200">{{ $outlet->nama ?? 'Outlet utama' }} · Terminal 01</span></div>
                    <div class="text-zinc-400">Waktu: <span class="font-mono text-zinc-200">{{ now()->format('d M Y, H.i') }} WIB</span></div>
                </div>
            </div>

            {{-- ERROR VALIDATION --}}
            @if ($errors->any())
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                    <div class="font-bold">Periksa kembali data buka shift:</div>
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- FORM BUKA SHIFT --}}
            <form method="POST" action="{{ route('admin.pos.shift.buka') }}"
                  class="bg-white p-6 rounded-2xl border border-zinc-200 shadow-sm space-y-5">
                @csrf

                {{-- Pilih & Nama Shift --}}
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-bold text-zinc-700">Sesi &amp; Nama Shift</label>
                        <span class="text-[11px] text-zinc-400">Jam operasional: 13.00–23.00 WIB</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 mb-2.5">
                        @foreach (['Shift Siang', 'Shift Malam', 'Shift Operasional'] as $opsi)
                            <button type="button"
                                    @click="pilihPresetShift('{{ $opsi }}')"
                                    :class="labelShift === '{{ $opsi }}' ? 'bg-[#78533B] text-white border-[#78533B]' : 'bg-zinc-50 text-zinc-700 border-zinc-200 hover:bg-zinc-100'"
                                    class="py-2 px-3 rounded-xl border text-xs font-bold transition">
                                {{ $opsi }}
                            </button>
                        @endforeach
                    </div>
                    <input type="text"
                           name="nama_shift"
                           x-model="namaShift"
                           required
                           maxlength="60"
                           placeholder="Contoh: Shift Siang · Nadia Putri"
                           class="w-full text-sm font-semibold p-3 bg-zinc-50 border border-zinc-300 rounded-xl focus:ring-2 focus:ring-[#78533B]/30 focus:border-[#78533B] focus:outline-none">
                </div>

                {{-- Modal Awal Laci --}}
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-bold text-zinc-700">Modal Awal Laci Kasir (Rp)</label>
                        <span class="text-xs font-extrabold text-[#78533B]" x-text="formatRupiah(modalAwal)"></span>
                    </div>

                    <div class="grid grid-cols-4 gap-2 mb-2.5">
                        @foreach ([200000, 300000, 500000, 1000000] as $preset)
                            <button type="button"
                                    @click="modalAwal = {{ $preset }}"
                                    :class="Number(modalAwal) === {{ $preset }} ? 'bg-zinc-900 text-white border-zinc-900' : 'bg-zinc-50 text-zinc-700 border-zinc-200 hover:bg-zinc-100'"
                                    class="py-2 px-2 rounded-xl border text-xs font-bold transition">
                                Rp{{ number_format($preset / 1000, 0, ',', '.') }}rb
                            </button>
                        @endforeach
                    </div>

                    <input type="number"
                           name="modal_awal"
                           x-model.number="modalAwal"
                           min="0"
                           step="1000"
                           required
                           class="w-full text-xl font-extrabold p-3.5 bg-zinc-50 border border-zinc-300 rounded-xl focus:ring-2 focus:ring-[#78533B]/30 focus:border-[#78533B] focus:outline-none tracking-tight">
                    <p class="text-[11px] text-zinc-400 mt-1.5">
                        Masukkan jumlah uang tunai fisik yang disiapkan di laci kasir saat awal shift.
                    </p>
                </div>

                {{-- Catatan Opsional --}}
                <div>
                    <label class="block text-xs font-bold text-zinc-700 mb-1.5">Catatan Pembukaan Shift (Opsional)</label>
                    <textarea name="catatan"
                              rows="2"
                              maxlength="255"
                              placeholder="Contoh: Pecahan kecil Rp5.000 & Rp10.000 sudah disiapkan..."
                              class="w-full text-xs p-3 bg-zinc-50 border border-zinc-300 rounded-xl focus:ring-2 focus:ring-[#78533B]/30 focus:border-[#78533B] focus:outline-none">{{ old('catatan') }}</textarea>
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full py-3.5 px-5 rounded-xl bg-[#78533B] hover:bg-[#634430] active:scale-[0.99] text-white text-sm font-bold shadow-md transition flex items-center justify-center gap-2">
                        <span>Buka Shift &amp; Mulai Kasir</span>
                        <span>→</span>
                    </button>
                </div>
            </form>

            {{-- RIWAYAT SHIFT TERAKHIR --}}
            @if($riwayatShift->isNotEmpty())
                <div class="bg-white p-5 rounded-2xl border border-zinc-200 shadow-sm">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-bold text-xs uppercase tracking-wider text-zinc-500">Riwayat Shift Terakhir</h3>
                        <span class="text-[11px] text-zinc-400">Referensi serah terima</span>
                    </div>
                    <div class="space-y-2.5">
                        @foreach($riwayatShift as $rs)
                            <div class="p-3 rounded-xl border border-zinc-100 bg-zinc-50/60 flex items-center justify-between text-xs">
                                <div>
                                    <span class="font-bold text-zinc-900 block">{{ $rs->nama_shift }}</span>
                                    <span class="text-[11px] text-zinc-400">
                                        {{ $rs->kasir->nama ?? 'Kasir' }} · Ditutup {{ $rs->waktu_tutup?->format('d M, H.i') ?? '-' }}
                                    </span>
                                </div>
                                <div class="text-right">
                                    <span class="font-bold text-zinc-900 block">Rp{{ number_format($rs->total_penjualan_sistem, 0, ',', '.') }}</span>
                                    <span class="text-[11px] font-semibold {{ $rs->apakahSelisihMinus() ? 'text-rose-600' : 'text-emerald-600' }}">
                                        {{ $rs->apakahSelisihMinus() ? 'Selisih -Rp' . number_format(abs($rs->selisih), 0, ',', '.') : 'Kas sesuai' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>

</x-layouts.pos>
