@php
    $member = $user->member;
    $poinAktif = (int) ($member?->poin_aktif ?? 0);
    $tierSaatIni = $member?->tier?->value ?? 'bronze';
@endphp

<x-layouts.pelanggan>
    <div x-data="{ tab: 'voucher_saya' }" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs text-[#786E65] mb-6">
            <a href="{{ route('beranda') }}" class="hover:text-[#1F1A16] transition">Beranda</a>
            <span>&rsaquo;</span>
            <a href="{{ route('akun.profil') }}" class="hover:text-[#1F1A16] transition">Akun Saya</a>
            <span>&rsaquo;</span>
            <span class="text-[#1F1A16] font-semibold">Voucher &amp; Kupon Member</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-4">
                <x-sidebar-akun />
            </div>

            <div class="lg:col-span-8 space-y-6">
                <!-- Header -->
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#8C5A3C]">Privilese Kopi Sembada</span>
                    <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#1F1A16] mt-1">Voucher &amp; Keuntungan Member Sembada</h1>
                    <p class="text-xs text-[#786E65] mt-1">Klaim kode voucher spesial, tukarkan Sembada Beans Poin Anda, dan nikmati reward loyalitas eksklusif.</p>
                </div>

                <!-- Aktivasi Kode Voucher Form (Matches PDF) -->
                <div class="bg-[#221812] text-[#FAF7F2] rounded-2xl p-6 shadow-md space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-[#D5B588]">Aktivasi Voucher</span>
                            <h2 class="text-base font-bold text-white mt-0.5">Punya Kode Promo / Voucher Khusus?</h2>
                            <p class="text-xs text-[#D8CFC6] mt-0.5">Masukkan kode promosi dari event, kartu kolaborasi artisan, atau newsletter roastery Anda.</p>
                        </div>
                        <div class="px-3.5 py-2 rounded-xl bg-white/10 border border-white/15 text-right shrink-0">
                            <span class="block text-[10px] text-[#D8CFC6]">Saldo Poin Aktif</span>
                            <span class="font-extrabold text-sm text-[#D5B588]">{{ number_format($poinAktif, 0, ',', '.') }} Poin</span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('akun.voucher.klaim-kode') }}" class="flex flex-col sm:flex-row gap-2.5">
                        @csrf
                        <input
                            type="text"
                            name="kode_voucher"
                            required
                            placeholder="CONTOH: SEMBADA26"
                            class="flex-1 rounded-xl border border-white/20 bg-white text-[#1F1A16] placeholder-[#9E9389] px-4 py-2.5 text-xs font-mono uppercase tracking-wider focus:border-[#D5B588] focus:outline-none"
                        >
                        <button type="submit" class="rounded-xl bg-[#8C5A3C] hover:bg-[#A67C52] text-white px-6 py-2.5 text-xs font-bold transition shadow-sm shrink-0">
                            Klaim ke Dompet
                        </button>
                    </form>
                </div>

                <!-- Switch Tabs -->
                <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
                    <button type="button" @click="tab = 'voucher_saya'" :class="tab === 'voucher_saya' ? 'bg-[#221812] text-white' : 'bg-white border border-[#EFEAE2] text-[#786E65]'" class="px-4 py-2 rounded-xl transition">
                        Dompet Voucher Saya ({{ $voucherSaya->where('status', 'tersedia')->count() }})
                    </button>
                    <button type="button" @click="tab = 'tukar_poin'" :class="tab === 'tukar_poin' ? 'bg-[#221812] text-white' : 'bg-white border border-[#EFEAE2] text-[#786E65]'" class="px-4 py-2 rounded-xl transition">
                        Tukar Poin Sembada ({{ $katalogTukarPoin->count() }})
                    </button>
                    <button type="button" @click="tab = 'promo_aktif'" :class="tab === 'promo_aktif' ? 'bg-[#221812] text-white' : 'bg-white border border-[#EFEAE2] text-[#786E65]'" class="px-4 py-2 rounded-xl transition">
                        Promo Terbuka ({{ $promoTersedia->count() }})
                    </button>
                </div>

                <!-- Tab 1: Voucher Saya -->
                <div x-show="tab === 'voucher_saya'" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse($voucherSaya as $vm)
                        @if($vm->voucher)
                            <div class="bg-white rounded-2xl border {{ $vm->status === 'tersedia' ? 'border-[#EFEAE2]' : 'border-[#EFEAE2] opacity-60' }} p-5 flex flex-col justify-between space-y-4">
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="px-2.5 py-1 rounded-lg bg-[#FAF7F2] border border-[#EFEAE2] font-mono text-[11px] font-extrabold text-[#8C5A3C]">{{ $vm->voucher->kode }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $vm->status === 'tersedia' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                            {{ $vm->status === 'tersedia' ? 'Siap Pakai' : 'Sudah Terpakai' }}
                                        </span>
                                    </div>
                                    <h3 class="font-bold text-sm text-[#1F1A16]">{{ $vm->voucher->nama }}</h3>
                                    <p class="text-xs text-[#786E65] leading-relaxed">{{ $vm->voucher->deskripsi }}</p>
                                    <div class="text-[11px] text-[#786E65] pt-1 space-y-0.5">
                                        <p>Min. Belanja: <strong class="text-[#1F1A16]">{{ format_rupiah($vm->voucher->min_belanja) }}</strong></p>
                                        @if($vm->voucher->berlaku_sampai)
                                            <p>Berlaku s.d. {{ $vm->voucher->berlaku_sampai->translatedFormat('d M Y') }}</p>
                                        @endif
                                    </div>
                                </div>

                                @if($vm->status === 'tersedia')
                                    <div class="pt-3 border-t border-[#F5F2EB] flex items-center justify-between gap-2">
                                        <button
                                            type="button"
                                            x-data="{ salin: false }"
                                            @click="navigator.clipboard?.writeText('{{ $vm->voucher->kode }}'); salin = true; $dispatch('toast', { pesan: 'Kode {{ $vm->voucher->kode }} disalin!', tipe: 'sukses' }); setTimeout(() => salin = false, 2000)"
                                            class="text-xs font-bold text-[#8C5A3C] hover:underline"
                                            x-text="salin ? 'Kode Tersalin ✓' : 'Salin Kode'"
                                        ></button>
                                        <a href="{{ route('pelanggan.keranjang') }}" class="rounded-full bg-[#221812] hover:bg-[#8C5A3C] text-white px-4 py-1.5 text-xs font-bold transition">
                                            Gunakan Sekarang
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endif
                    @empty
                        <div class="sm:col-span-2 bg-white rounded-2xl border border-[#EFEAE2] p-8 text-center space-y-2">
                            <h3 class="text-sm font-bold text-[#1F1A16]">Dompet Voucher Masih Kosong</h3>
                            <p class="text-xs text-[#786E65]">Klaim promo terbuka atau tukarkan Beans Poin Anda pada tab di atas.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Tab 2: Tukar Poin -->
                <div x-show="tab === 'tukar_poin'" style="display:none;" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse($katalogTukarPoin as $v)
                        @php $cukup = $poinAktif >= (int) $v->harga_tukar_poin; @endphp
                        <div class="bg-white rounded-2xl border border-[#EFEAE2] p-5 flex flex-col justify-between space-y-4">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="px-2.5 py-1 rounded-lg bg-[#F5EBE1] text-[#8C5A3C] text-[10px] font-extrabold font-mono">{{ $v->kode }}</span>
                                    <span class="text-xs font-extrabold text-[#1F1A16]">{{ number_format($v->harga_tukar_poin) }} Poin</span>
                                </div>
                                <h3 class="font-bold text-sm text-[#1F1A16]">{{ $v->nama }}</h3>
                                <p class="text-xs text-[#786E65] leading-relaxed">{{ $v->deskripsi }}</p>
                            </div>
                            <form method="POST" action="{{ route('akun.voucher.tukar', $v) }}" class="pt-3 border-t border-[#F5F2EB] flex items-center justify-between">
                                @csrf
                                <span class="text-[11px] {{ $cukup ? 'text-emerald-700 font-semibold' : 'text-[#9E9389]' }}">
                                    {{ $cukup ? 'Poin Anda mencukupi' : 'Butuh ' . number_format($v->harga_tukar_poin - $poinAktif) . ' poin lagi' }}
                                </span>
                                <button type="submit" @disabled(!$cukup) class="rounded-full {{ $cukup ? 'bg-[#221812] hover:bg-[#8C5A3C] text-white' : 'bg-[#EFEAE2] text-[#9E9389] cursor-not-allowed' }} px-4 py-1.5 text-xs font-bold transition">
                                    Tukar Poin
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="sm:col-span-2 bg-white rounded-2xl border border-[#EFEAE2] p-8 text-center text-xs text-[#786E65]">
                            Belum ada katalog penukaran poin aktif saat ini.
                        </div>
                    @endforelse
                </div>

                <!-- Tab 3: Promo Terbuka -->
                <div x-show="tab === 'promo_aktif'" style="display:none;" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse($promoTersedia as $p)
                        @php
                            $sudahDiklaim = $voucherSaya->pluck('voucher_id')->contains($p->id);
                        @endphp
                        <div class="bg-white rounded-2xl border border-[#EFEAE2] p-5 flex flex-col justify-between space-y-4">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="px-2.5 py-1 rounded-lg bg-[#FAF7F2] border border-[#EFEAE2] font-mono text-[11px] font-bold text-[#8C5A3C]">{{ $p->kode }}</span>
                                    @if($sudahDiklaim)
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 border border-emerald-300 text-emerald-800 flex items-center gap-1">
                                            <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                            Sudah Diklaim
                                        </span>
                                    @endif
                                </div>
                                <h3 class="font-bold text-sm text-[#1F1A16]">{{ $p->nama }}</h3>
                                <p class="text-xs text-[#786E65]">{{ $p->deskripsi }}</p>
                            </div>
                            @if($sudahDiklaim)
                                <div class="pt-3 border-t border-[#F5F2EB] flex items-center justify-between">
                                    <span class="text-[11px] text-[#786E65]">Min. {{ format_rupiah($p->min_belanja) }}</span>
                                    <span class="px-3.5 py-1.5 rounded-full bg-emerald-50 border border-emerald-300 text-emerald-800 text-xs font-bold flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        Sudah Diklaim
                                    </span>
                                </div>
                            @else
                                <form method="POST" action="{{ route('pelanggan.promo.klaim', $p) }}" class="pt-3 border-t border-[#F5F2EB] flex items-center justify-between">
                                    @csrf
                                    <span class="text-[11px] text-[#786E65]">Min. {{ format_rupiah($p->min_belanja) }}</span>
                                    <button type="submit" class="rounded-full bg-[#8C5A3C] hover:bg-[#734327] text-white px-4 py-1.5 text-xs font-bold transition cursor-pointer">Klaim Voucher</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <div class="sm:col-span-2 bg-white rounded-2xl border border-[#EFEAE2] p-8 text-center text-xs text-[#786E65]">
                            Semua promo terbuka dapat dicek kembali pada halaman Promo &amp; Event.
                        </div>
                    @endforelse
                </div>

                <!-- Jenjang Keanggotaan (Matches PDF) -->
                <div class="bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-7 space-y-4">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#8C5A3C]">Jenjang Keanggotaan</span>
                        <h2 class="font-serif text-xl font-bold text-[#1F1A16] mt-0.5">Tingkatan Member &amp; Keuntungan Eksklusif</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                        <div class="p-4 rounded-2xl border {{ $tierSaatIni === 'bronze' ? 'border-2 border-[#8C5A3C] bg-[#FAF7F2]' : 'border-[#EFEAE2]' }} space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-[#1F1A16]">Bronze Tier</span>
                                @if($tierSaatIni === 'bronze')
                                    <span class="px-2 py-0.5 rounded-full bg-[#221812] text-white text-[9px] font-bold">STATUS SAAT INI</span>
                                @endif
                            </div>
                            <p class="text-[11px] text-[#8C5A3C] font-semibold">0 - 249 Poin</p>
                            <ul class="space-y-1 text-[11px] text-[#5E544C]">
                                <li>&bull; 1x perolehan Beans Poin</li>
                                <li>&bull; Birthday Free Pour Over</li>
                                <li>&bull; Akses voucher member</li>
                            </ul>
                        </div>

                        <div class="p-4 rounded-2xl border {{ $tierSaatIni === 'silver' ? 'border-2 border-[#8C5A3C] bg-[#FAF7F2]' : 'border-[#EFEAE2]' }} space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-[#1F1A16]">Silver Tier</span>
                                @if($tierSaatIni === 'silver')
                                    <span class="px-2 py-0.5 rounded-full bg-[#221812] text-white text-[9px] font-bold">STATUS SAAT INI</span>
                                @endif
                            </div>
                            <p class="text-[11px] text-[#8C5A3C] font-semibold">250 - 749 Poin</p>
                            <ul class="space-y-1 text-[11px] text-[#5E544C]">
                                <li>&bull; 1.5x perolehan Beans Poin</li>
                                <li>&bull; Prioritas reservasi Slow Bar</li>
                                <li>&bull; Undangan Cupping bulanan</li>
                            </ul>
                        </div>

                        <div class="p-4 rounded-2xl border {{ $tierSaatIni === 'gold' ? 'border-2 border-[#8C5A3C] bg-[#FAF7F2]' : 'border-[#EFEAE2]' }} space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-[#1F1A16]">Gold Tier</span>
                                @if($tierSaatIni === 'gold')
                                    <span class="px-2 py-0.5 rounded-full bg-[#221812] text-white text-[9px] font-bold">STATUS SAAT INI</span>
                                @endif
                            </div>
                            <p class="text-[11px] text-[#8C5A3C] font-semibold">750+ Poin</p>
                            <ul class="space-y-1 text-[11px] text-[#5E544C]">
                                <li>&bull; 2x perolehan Double Points</li>
                                <li>&bull; Diskon khusus Beans Sangrai</li>
                                <li>&bull; Dedicated Concierge VIP</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.pelanggan>
