@php
    $user = auth()->user();
    $member = $user?->member;
    $poin = (int) ($member?->poin_aktif ?? 0);
    $tierLabel = $member?->tier?->label() ?? 'Bronze';

    $totalVoucher = 0;
    $notifBelumDibaca = 0;
    if ($user) {
        try {
            $totalVoucher = \App\Models\VoucherMember::where('user_id', $user->id)->where('status', 'tersedia')->count();
            $notifBelumDibaca = \App\Models\Notifikasi::where('user_id', $user->id)->whereNull('dibaca_pada')->count();
        } catch (\Throwable) {
        }
    }
@endphp

<aside class="bg-white rounded-2xl border border-[#EFEAE2] p-4 shadow-[0_2px_12px_rgba(29,21,16,0.03)] space-y-4">
    <!-- Ringkasan Akun Ringkas -->
    <div class="flex items-center gap-3 px-2 pt-1 pb-3 border-b border-[#F5F2EB]">
        <div class="w-10 h-10 rounded-full bg-[#221812] flex items-center justify-center text-[#FAF7F2] font-serif font-bold text-sm shrink-0">
            {{ strtoupper(substr((string) ($user?->nama ?? 'T'), 0, 1)) }}
        </div>
        <div class="min-w-0 flex-1">
            <h3 class="font-bold text-sm text-[#1F1A16] truncate">{{ $user?->nama ?? 'Pengunjung Tamu' }}</h3>
            <p class="text-[11px] text-[#786E65] truncate">
                {{ $tierLabel }} Member &bull; {{ number_format($poin, 0, ',', '.') }} Poin
            </p>
        </div>
    </div>

    <!-- Menu Navigasi Akun (Horizontal scroll di HP/Tablet, Vertikal di Desktop) -->
    <nav class="flex lg:flex-col gap-1.5 lg:gap-1 overflow-x-auto scrollbar-hide pb-1 lg:pb-0 text-xs font-medium">
        <a href="{{ route('akun.profil') }}" class="shrink-0 whitespace-nowrap flex items-center justify-between gap-2 px-3 py-2 sm:py-2.5 rounded-xl transition {{ request()->routeIs('akun.profil') ? 'bg-[#221812] text-white font-semibold' : 'text-[#4A423B] bg-[#FAF7F2]/60 lg:bg-transparent hover:bg-[#FAF7F2]' }}">
            <span>Profil Saya</span>
        </a>

        <a href="{{ route('akun.keamanan') }}" class="shrink-0 whitespace-nowrap flex items-center justify-between gap-2 px-3 py-2 sm:py-2.5 rounded-xl transition {{ request()->routeIs('akun.keamanan') ? 'bg-[#221812] text-white font-semibold' : 'text-[#4A423B] bg-[#FAF7F2]/60 lg:bg-transparent hover:bg-[#FAF7F2]' }}">
            <span>Keamanan &amp; Kata Sandi</span>
        </a>

        <a href="{{ route('akun.alamat') }}" class="shrink-0 whitespace-nowrap flex items-center justify-between gap-2 px-3 py-2 sm:py-2.5 rounded-xl transition {{ request()->routeIs('akun.alamat') ? 'bg-[#221812] text-white font-semibold' : 'text-[#4A423B] bg-[#FAF7F2]/60 lg:bg-transparent hover:bg-[#FAF7F2]' }}">
            <span>Alamat Pengiriman</span>
        </a>

        <a href="{{ route('akun.riwayat') }}" class="shrink-0 whitespace-nowrap flex items-center justify-between gap-2 px-3 py-2 sm:py-2.5 rounded-xl transition {{ request()->routeIs('akun.riwayat') ? 'bg-[#221812] text-white font-semibold' : 'text-[#4A423B] bg-[#FAF7F2]/60 lg:bg-transparent hover:bg-[#FAF7F2]' }}">
            <span>Riwayat Pesanan</span>
        </a>

        <a href="{{ route('akun.pembayaran') }}" class="shrink-0 whitespace-nowrap flex items-center justify-between gap-2 px-3 py-2 sm:py-2.5 rounded-xl transition {{ request()->routeIs('akun.pembayaran') ? 'bg-[#221812] text-white font-semibold' : 'text-[#4A423B] bg-[#FAF7F2]/60 lg:bg-transparent hover:bg-[#FAF7F2]' }}">
            <span>Metode Pembayaran</span>
        </a>

        <a href="{{ route('akun.voucher') }}" class="shrink-0 whitespace-nowrap flex items-center justify-between gap-2 px-3 py-2 sm:py-2.5 rounded-xl transition {{ request()->routeIs('akun.voucher') ? 'bg-[#221812] text-white font-semibold' : 'text-[#4A423B] bg-[#FAF7F2]/60 lg:bg-transparent hover:bg-[#FAF7F2]' }}">
            <span>Voucher &amp; Kupon</span>
            @if($totalVoucher > 0)
                <span class="px-2 py-0.5 rounded-full {{ request()->routeIs('akun.voucher') ? 'bg-white/20 text-white' : 'bg-[#F5EBE1] text-[#8C5A3C]' }} text-[10px] font-bold">{{ $totalVoucher }}</span>
            @endif
        </a>

        <a href="{{ route('akun.notifikasi') }}" class="shrink-0 whitespace-nowrap flex items-center justify-between gap-2 px-3 py-2 sm:py-2.5 rounded-xl transition {{ request()->routeIs('akun.notifikasi') ? 'bg-[#221812] text-white font-semibold' : 'text-[#4A423B] bg-[#FAF7F2]/60 lg:bg-transparent hover:bg-[#FAF7F2]' }}">
            <span>Notifikasi &amp; Preferensi</span>
            @if($notifBelumDibaca > 0)
                <span class="px-2 py-0.5 rounded-full bg-rose-500 text-white text-[10px] font-bold">{{ $notifBelumDibaca }}</span>
            @endif
        </a>
    </nav>

    <!-- Keluar -->
    <div class="pt-3 border-t border-[#F5F2EB]">
        <form method="POST" action="{{ route('keluar') }}">
            @csrf
            <button type="submit" class="w-full text-left px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                Keluar dari Akun
            </button>
        </form>
    </div>
</aside>
