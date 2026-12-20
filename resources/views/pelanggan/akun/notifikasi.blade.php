@php
    $zonaWib = config('sembada.zona_waktu_tampil', 'Asia/Jakarta');
    $sekarangWib = now($zonaWib);
    $koleksi = $daftarNotifikasi->getCollection();

    $grupOrder = ['HARI INI', 'KEMARIN', 'MINGGU INI', 'TERDAHULU'];
    $grupNotifikasi = $koleksi->groupBy(function ($notif) use ($zonaWib, $sekarangWib) {
        $w = \Carbon\Carbon::parse($notif->created_at)->timezone($zonaWib);
        if ($w->isToday()) {
            return 'HARI INI';
        }
        if ($w->isYesterday()) {
            return 'KEMARIN';
        }
        if ($w->greaterThanOrEqualTo($sekarangWib->copy()->subDays(7))) {
            return 'MINGGU INI';
        }
        return 'TERDAHULU';
    });
@endphp

<x-layouts.pelanggan>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs text-[#786E65] mb-6">
            <a href="{{ route('beranda') }}" class="hover:text-[#1F1A16] transition">Beranda</a>
            <span>&rsaquo;</span>
            <a href="{{ route('akun.profil') }}" class="hover:text-[#1F1A16] transition">Akun Saya</a>
            <span>&rsaquo;</span>
            <span class="text-[#1F1A16] font-semibold">Pengaturan &amp; Notifikasi</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-4">
                <x-sidebar-akun />
            </div>

            <div class="lg:col-span-8">
                <div class="bg-white rounded-3xl border border-[#EFEAE2] p-6 sm:p-8 shadow-[0_4px_24px_rgba(29,21,16,0.03)] space-y-6">
                    <!-- Header -->
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                        <div>
                            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#1F1A16]">Pengaturan &amp; Notifikasi</h1>
                            <p class="text-xs text-[#786E65] mt-1">Kelola preferensi akun, riwayat notifikasi pesanan, promo eksklusif, dan aktivitas sistem.</p>
                        </div>

                        <form method="POST" action="{{ route('akun.notifikasi.baca-semua') }}" class="shrink-0">
                            @csrf
                            <button
                                type="submit"
                                @disabled($jumlahBelumDibaca === 0)
                                class="inline-flex items-center justify-center rounded-full border {{ $jumlahBelumDibaca > 0 ? 'border-[#DCD4C8] bg-[#FAF7F2] hover:bg-[#221812] hover:text-white hover:border-[#221812] text-[#1F1A16] cursor-pointer' : 'border-[#EFEAE2] bg-[#FAF7F2]/60 text-[#9E9389] cursor-not-allowed' }} px-4 py-2 text-xs font-bold transition shadow-sm"
                            >
                                Tandai Semua Dibaca{{ $jumlahBelumDibaca > 0 ? " ({$jumlahBelumDibaca})" : '' }}
                            </button>
                        </form>
                    </div>

                    <!-- Filter Kategori Pills -->
                    <div class="flex flex-wrap items-center gap-2 text-xs font-bold pb-1">
                        <a href="{{ route('akun.notifikasi') }}" class="px-4 py-2 rounded-full transition {{ $kategoriFilter === '' ? 'bg-[#221812] text-white shadow-sm' : 'bg-[#F5F2EB] text-[#6B6158] hover:text-[#1F1A16]' }}">
                            Semua
                        </a>
                        <a href="{{ route('akun.notifikasi', ['kategori' => 'pesanan']) }}" class="px-4 py-2 rounded-full transition {{ $kategoriFilter === 'pesanan' ? 'bg-[#221812] text-white shadow-sm' : 'bg-[#F5F2EB] text-[#6B6158] hover:text-[#1F1A16]' }}">
                            Pesanan
                        </a>
                        <a href="{{ route('akun.notifikasi', ['kategori' => 'promo']) }}" class="px-4 py-2 rounded-full transition {{ $kategoriFilter === 'promo' ? 'bg-[#221812] text-white shadow-sm' : 'bg-[#F5F2EB] text-[#6B6158] hover:text-[#1F1A16]' }}">
                            Promo
                        </a>
                        <a href="{{ route('akun.notifikasi', ['kategori' => 'sistem']) }}" class="px-4 py-2 rounded-full transition {{ $kategoriFilter === 'sistem' ? 'bg-[#221812] text-white shadow-sm' : 'bg-[#F5F2EB] text-[#6B6158] hover:text-[#1F1A16]' }}">
                            Sistem
                        </a>
                    </div>

                    <!-- Chronological Feed -->
                    @if($koleksi->isEmpty())
                        <div class="rounded-2xl border border-dashed border-[#DCD5CC] bg-[#FAF7F2]/60 p-12 text-center space-y-2">
                            <h3 class="text-sm font-bold text-[#1F1A16]">Belum Ada Notifikasi</h3>
                            <p class="text-xs text-[#786E65]">Informasi status pesanan, klaim promo, dan aktivitas keamanan Sembada akan tampil di sini.</p>
                        </div>
                    @else
                        <div class="space-y-6">
                            @foreach($grupOrder as $namaGrup)
                                @if($grupNotifikasi->has($namaGrup))
                                    <div class="space-y-3">
                                        <p class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-[#9E9389]">
                                            {{ $namaGrup }}
                                        </p>

                                        <div class="space-y-2.5">
                                            @foreach($grupNotifikasi->get($namaGrup) as $notif)
                                                @php
                                                    $belumDibaca = is_null($notif->dibaca_pada);
                                                    $waktuWib = \Carbon\Carbon::parse($notif->created_at)->timezone($zonaWib)->locale('id');
                                                    if ($waktuWib->isToday()) {
                                                        $labelWaktu = $waktuWib->format('H:i') . ' WIB';
                                                    } elseif ($waktuWib->isYesterday()) {
                                                        $labelWaktu = 'Kemarin, ' . $waktuWib->format('H:i') . ' WIB';
                                                    } else {
                                                        $labelWaktu = $waktuWib->translatedFormat('d M, H:i') . ' WIB';
                                                    }

                                                    $kat = strtolower((string) $notif->kategori);
                                                    $judulLower = strtolower((string) $notif->judul);
                                                    $pesanBersih = trim(preg_replace('/[\x{1F300}-\x{1FAFF}]/u', '', (string) $notif->pesan) ?? (string) $notif->pesan);
                                                    $judulBersih = trim(preg_replace('/[\x{1F300}-\x{1FAFF}]/u', '', (string) $notif->judul) ?? (string) $notif->judul);
                                                    [$katLabel, $katClass] = match(true) {
                                                        $kat === 'pesanan' => ['PESANAN', 'bg-orange-50 border-orange-200/70 text-orange-800'],
                                                        $kat === 'promo' => ['PROMO', 'bg-emerald-50 border-emerald-200/70 text-emerald-800'],
                                                        str_contains($judulLower, 'sandi') || str_contains($judulLower, 'keamanan') || str_contains($judulLower, 'sesi') => ['KEAMANAN', 'bg-rose-50 border-rose-200/70 text-rose-800'],
                                                        default => ['INFO', 'bg-[#FAF2E8] border-[#EADBC8] text-[#8C5A3C]'],
                                                    };
                                                @endphp

                                                <div class="rounded-2xl border {{ $belumDibaca ? 'border-[#E6D4BF] bg-[#FBF6EE]' : 'border-[#EFEAE2] bg-white' }} p-4 sm:p-5 space-y-1.5 transition hover:border-[#8C5A3C]/40">
                                                    <div class="flex items-start justify-between gap-3">
                                                        <div class="flex flex-wrap items-center gap-2 min-w-0">
                                                            <span class="px-2 py-0.5 rounded-md border text-[9px] font-extrabold tracking-wider {{ $katClass }} shrink-0">{{ $katLabel }}</span>
                                                            <h3 class="font-bold text-sm text-[#1F1A16] leading-snug">{{ $judulBersih }}</h3>
                                                        </div>
                                                        <span class="text-[11px] font-medium text-[#9E9389] whitespace-nowrap shrink-0">{{ $labelWaktu }}</span>
                                                    </div>

                                                    <div class="flex items-center justify-between gap-3">
                                                        <p class="text-xs text-[#6B6158] leading-relaxed">{{ $pesanBersih }}</p>
                                                        @if($belumDibaca)
                                                            <span class="w-2 h-2 rounded-full bg-[#78533B] shrink-0" title="Belum dibaca"></span>
                                                        @endif
                                                    </div>

                                                    @if($notif->tautan || $belumDibaca)
                                                        <div class="flex flex-wrap items-center gap-3 pt-1">
                                                            @if($notif->tautan)
                                                                @if($belumDibaca)
                                                                    <form method="POST" action="{{ route('akun.notifikasi.baca', $notif) }}">
                                                                        @csrf
                                                                        <input type="hidden" name="buka_tautan" value="1">
                                                                        <button type="submit" class="text-[11px] font-bold text-[#78533B] hover:underline">
                                                                            Lihat Detail &rarr;
                                                                        </button>
                                                                    </form>
                                                                @else
                                                                    <a href="{{ $notif->tautan }}" class="text-[11px] font-bold text-[#78533B] hover:underline">
                                                                        Lihat Detail &rarr;
                                                                    </a>
                                                                @endif
                                                            @endif

                                                            @if($belumDibaca)
                                                                <form method="POST" action="{{ route('akun.notifikasi.baca', $notif) }}">
                                                                    @csrf
                                                                    <button type="submit" class="text-[11px] font-semibold text-[#786E65] hover:text-[#1F1A16]">
                                                                        Tandai Dibaca
                                                                    </button>
                                                                </form>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    <!-- Archive / Pagination Button (Matches PDF Bottom Center Pill) -->
                    @if($totalNotifikasi > 8 || $daftarNotifikasi->hasPages())
                        <div class="pt-4 flex flex-col items-center gap-3">
                            @if($daftarNotifikasi->hasPages())
                                {{ $daftarNotifikasi->links() }}
                            @endif

                            <a
                                href="{{ route('akun.notifikasi', array_filter(['kategori' => $kategoriFilter ?: null, 'tampilkan' => $tampilkanSemua ? null : 'semua'])) }}"
                                class="inline-flex items-center justify-center rounded-full bg-[#221812] hover:bg-[#78533B] text-white px-7 py-2.5 text-xs font-bold transition shadow-sm"
                            >
                                {{ $tampilkanSemua ? 'Tampilkan Ringkas' : 'Lihat Notifikasi Terdahulu' }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layouts.pelanggan>
