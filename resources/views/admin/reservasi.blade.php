<x-layouts.admin title="Manajemen Reservasi Meja · Sembada ERP">
    <div class="space-y-6">
        {{-- HEADER --}}
        <div>
            <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-zinc-900">Manajemen Reservasi Meja</h1>
            <p class="text-sm text-zinc-500 mt-1">
                Pantau permintaan reservasi tamu, konfirmasi kehadiran via WhatsApp, alokasikan meja, dan catat check-in kedatangan.
            </p>
        </div>

        {{-- SOP JAMINAN KEHADIRAN --}}
        <div class="bg-[#78533B]/5 border border-[#78533B]/20 rounded-xl px-4 py-3 text-xs text-zinc-700 flex flex-wrap items-center gap-x-6 gap-y-1.5">
            <span class="font-bold text-[#78533B]">SOP Kehadiran Tamu:</span>
            <span><strong>1.</strong> Hubungi WhatsApp tamu 1–2 jam sebelum jam kedatangan.</span>
            <span><strong>2.</strong> Toleransi keterlambatan (grace period) <strong>20 menit</strong>; jika tidak hadir, tandai <em>Tidak Hadir</em> agar meja bisa dipakai walk-in.</span>
        </div>

        {{-- KPI CARDS --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <x-kpi-card judul="Reservasi Hari Ini" :nilai="$ringkasanReservasi['hari_ini'] . ' Tamu'" subteks="Jadwal kedatangan hari ini" />
            <x-kpi-card judul="Menunggu Kedatangan" :nilai="$ringkasanReservasi['menunggu'] . ' Reservasi'" :aksen="$ringkasanReservasi['menunggu'] > 0 ? 'merah' : 'hijau'" subteks="Perlu konfirmasi / check-in" />
            <x-kpi-card judul="Sudah Check-in (Hadir)" :nilai="$ringkasanReservasi['hadir'] . ' Tamu'" aksen="hijau" subteks="Sedang menempati meja" />
            <x-kpi-card judul="Tidak Hadir / Batal" :nilai="$ringkasanReservasi['batal'] . ' Reservasi'" subteks="Meja dilepas untuk walk-in" />
        </div>

        {{-- FILTER & PENCARIAN --}}
        <form method="GET" action="{{ route('admin.reservasi') }}" class="bg-white rounded-xl border border-zinc-200/90 p-4 flex flex-col md:flex-row md:items-center justify-between gap-3 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <select name="tanggal" onchange="this.form.submit()" class="rounded-lg border border-zinc-200 px-3 py-2 font-medium text-zinc-700 bg-white focus:border-[#78533B] focus:outline-none">
                    <option value="semua" {{ $filterTanggal === 'semua' ? 'selected' : '' }}>Semua Tanggal</option>
                    <option value="hari_ini" {{ $filterTanggal === 'hari_ini' ? 'selected' : '' }}>Hari Ini</option>
                    <option value="mendatang" {{ $filterTanggal === 'mendatang' ? 'selected' : '' }}>Hari Ini &amp; Mendatang</option>
                </select>

                <select name="status" onchange="this.form.submit()" class="rounded-lg border border-zinc-200 px-3 py-2 font-medium text-zinc-700 bg-white focus:border-[#78533B] focus:outline-none">
                    <option value="semua" {{ $filterStatus === 'semua' ? 'selected' : '' }}>Semua Status</option>
                    <option value="terkonfirmasi" {{ $filterStatus === 'terkonfirmasi' ? 'selected' : '' }}>Menunggu Datang (Terkonfirmasi)</option>
                    <option value="hadir" {{ $filterStatus === 'hadir' ? 'selected' : '' }}>Hadir (Check-in)</option>
                    <option value="selesai" {{ $filterStatus === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="tidak_hadir" {{ $filterStatus === 'tidak_hadir' ? 'selected' : '' }}>Tidak Hadir (No-Show)</option>
                    <option value="dibatalkan" {{ $filterStatus === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <input type="text"
                       name="q"
                       value="{{ $cari }}"
                       placeholder="Cari kode RSV, nama tamu, atau WA..."
                       class="rounded-lg border border-zinc-200 px-3 py-2 text-xs w-full md:w-64 focus:border-[#78533B] focus:outline-none">
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-zinc-900 hover:bg-[#78533B] text-white text-xs font-semibold transition cursor-pointer">
                    Cari
                </button>
            </div>
        </form>

        {{-- DAFTAR RESERVASI --}}
        <div class="bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
            <div class="px-5 py-4 border-b border-zinc-100 flex items-center justify-between">
                <h2 class="text-base font-semibold text-zinc-900">Daftar Permintaan Reservasi</h2>
                <span class="text-xs text-zinc-500">Total {{ $daftarReservasi->total() }} reservasi</span>
            </div>

            <div class="divide-y divide-zinc-100">
                @forelse($daftarReservasi as $rsv)
                    @php
                        $badgeStatus = match ($rsv->status) {
                            'hadir' => ['label' => 'Hadir (Check-in)', 'class' => 'bg-emerald-50 border-emerald-200 text-emerald-800'],
                            'selesai' => ['label' => 'Selesai', 'class' => 'bg-zinc-100 border-zinc-200 text-zinc-700'],
                            'tidak_hadir' => ['label' => 'Tidak Hadir', 'class' => 'bg-rose-50 border-rose-200 text-rose-800'],
                            'dibatalkan' => ['label' => 'Dibatalkan', 'class' => 'bg-rose-50 border-rose-200 text-rose-800'],
                            default => ['label' => 'Menunggu Datang', 'class' => 'bg-amber-50 border-amber-200 text-amber-800'],
                        };
                        $waDigits = preg_replace('/\D/', '', (string) $rsv->telepon_tamu);
                        if (str_starts_with($waDigits, '0')) {
                            $waDigits = '62' . substr($waDigits, 1);
                        }
                        $waPesan = urlencode("Halo {$rsv->nama_tamu}, kami dari Sembada Coffee & Eatery mengonfirmasi reservasi meja #{$rsv->kode_reservasi} untuk tanggal " . $rsv->tanggal->locale('id')->translatedFormat('d M Y') . " pukul {$rsv->jam_wib} ({$rsv->jumlah_orang} orang, area {$rsv->area_pilihan}). Apakah Anda tetap hadir sesuai jadwal?");
                        $sisaGraceMenit = null;
                        if ($rsv->status === 'terkonfirmasi') {
                            try {
                                $jadwalWib = \Illuminate\Support\Carbon::parse($rsv->tanggal->format('Y-m-d') . ' ' . trim((string) $rsv->jam_wib), 'Asia/Jakarta');
                                $batasWib = $jadwalWib->copy()->addMinutes(20);
                                $sekarangWib = now('Asia/Jakarta');
                                if ($sekarangWib->gte($jadwalWib) && $sekarangWib->lte($batasWib)) {
                                    $sisaGraceMenit = (int) $sekarangWib->diffInMinutes($batasWib);
                                }
                            } catch (\Throwable) {
                            }
                        }
                    @endphp
                    <div class="p-5 flex flex-col xl:flex-row xl:items-center justify-between gap-4 hover:bg-zinc-50/70 transition text-[13px]">
                        {{-- Info Tamu & Jadwal --}}
                        <div class="space-y-1.5 max-w-2xl">
                            <div class="flex items-center gap-2.5 flex-wrap">
                                <span class="font-mono font-semibold text-sm text-zinc-900">{{ $rsv->kode_reservasi }}</span>
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold border {{ $badgeStatus['class'] }}">
                                    {{ $badgeStatus['label'] }}
                                </span>
                                @if($rsv->jumlah_orang >= 6)
                                    <span class="px-2 py-0.5 rounded-md bg-purple-50 border border-purple-200 text-purple-800 text-xs font-semibold">
                                        Rombongan · Wajib DP
                                    </span>
                                @endif
                                @if($sisaGraceMenit !== null)
                                    <span class="px-2 py-0.5 rounded-md bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                                        ⏳ Sisa tahan meja: {{ $sisaGraceMenit }} mnt
                                    </span>
                                @endif
                                <span class="px-2 py-0.5 rounded bg-zinc-100 text-zinc-700 text-xs font-semibold">
                                    {{ $rsv->tanggal->locale('id')->translatedFormat('D, d M Y') }} &middot; {{ $rsv->jam_wib }}
                                </span>
                                @if($rsv->meja)
                                    <span class="px-2 py-0.5 rounded bg-[#78533B]/10 text-[#78533B] text-xs font-bold">
                                        Meja {{ $rsv->meja->nomor_meja }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                <span class="font-semibold text-zinc-900">{{ $rsv->nama_tamu }}</span>
                                <span class="text-zinc-500">{{ $rsv->telepon_tamu }}</span>
                                <a href="https://wa.me/{{ $waDigits }}?text={{ $waPesan }}"
                                   target="_blank"
                                   class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-800 text-[11px] font-semibold transition">
                                    <span>Konfirmasi WA</span>
                                </a>
                            </div>

                            <p class="text-xs text-zinc-600">
                                <strong>{{ $rsv->jumlah_orang }} Orang</strong> &middot; Area: <strong>{{ $rsv->area_pilihan }}</strong>
                                @if($rsv->catatan)
                                    &middot; Catatan: <em>"{{ $rsv->catatan }}"</em>
                                @endif
                            </p>
                        </div>

                        {{-- Aksi Alokasi Meja & Status Kehadiran --}}
                        <form method="POST" action="{{ route('admin.reservasi.status', $rsv) }}" class="flex flex-wrap items-end gap-2 shrink-0">
                            @csrf
                            <div>
                                <label class="block text-[11px] font-semibold text-zinc-500 mb-1">Alokasi Meja</label>
                                <select name="meja_id" class="rounded-lg border border-zinc-200 px-2.5 py-2 text-xs font-medium bg-white focus:border-[#78533B] focus:outline-none">
                                    <option value="">-- Pilih Meja --</option>
                                    @foreach($daftarMeja as $meja)
                                        <option value="{{ $meja->id }}" {{ $rsv->meja_id === $meja->id ? 'selected' : '' }}>
                                            Meja {{ $meja->nomor_meja }} ({{ $meja->area }} · {{ $meja->kapasitas }} org)
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            @if($rsv->status === 'terkonfirmasi')
                                <button type="submit" name="status" value="hadir"
                                        class="px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition cursor-pointer h-[34px]">
                                    ✓ Check-in (Hadir)
                                </button>
                                <button type="submit" name="status" value="tidak_hadir"
                                        class="px-3 py-2 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold transition cursor-pointer h-[34px]">
                                    Tidak Hadir
                                </button>
                                <button type="submit" name="status" value="dibatalkan"
                                        class="px-3 py-2 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-100 text-zinc-700 text-xs font-semibold transition cursor-pointer h-[34px]">
                                    Batalkan
                                </button>
                            @elseif($rsv->status === 'hadir')
                                <button type="submit" name="status" value="selesai"
                                        class="px-3.5 py-2 rounded-lg bg-zinc-900 hover:bg-[#78533B] text-white text-xs font-semibold transition cursor-pointer h-[34px]">
                                    Selesaikan Kunjungan
                                </button>
                            @else
                                <button type="submit" name="status" value="{{ $rsv->status }}"
                                        class="px-3 py-2 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-50 text-zinc-700 text-xs font-semibold transition cursor-pointer h-[34px]">
                                    Simpan Meja
                                </button>
                            @endif
                        </form>
                    </div>
                @empty
                    <div class="p-10 text-center text-sm text-zinc-500">
                        Belum ada permintaan reservasi yang sesuai dengan filter saat ini.
                    </div>
                @endforelse
            </div>

            @if($daftarReservasi->hasPages())
                <div class="p-4 border-t border-zinc-100">{{ $daftarReservasi->links() }}</div>
            @endif
        </div>
    </div>
</x-layouts.admin>
