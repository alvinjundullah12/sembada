@props(['langkahAktif' => 1])

@php
    $daftarLangkah = [
        1 => 'Keranjang',
        2 => 'Layanan & Tujuan',
        3 => 'Metode Bayar',
        4 => 'Konfirmasi',
        5 => 'Lacak Pesanan',
    ];
@endphp

<div class="w-full py-4 mb-8 overflow-x-auto">
    <ol class="flex items-center justify-between min-w-[560px] max-w-4xl mx-auto px-4">
        @foreach($daftarLangkah as $nomor => $nama)
            <li class="flex items-center {{ $nomor < 5 ? 'w-full' : '' }}">
                <div class="flex items-center gap-2.5">
                    @if($nomor < $langkahAktif)
                        <span class="w-7 h-7 rounded-full bg-[#C5A880] text-[#140D08] flex items-center justify-center text-xs font-bold shadow-sm">
                            ✓
                        </span>
                    @elseif($nomor === $langkahAktif)
                        <span class="w-7 h-7 rounded-full bg-[#1F140E] text-[#FAF7F2] ring-2 ring-[#C5A880] flex items-center justify-center text-xs font-bold shadow-md">
                            {{ $nomor }}
                        </span>
                    @else
                        <span class="w-7 h-7 rounded-full bg-[#E8DFD5] text-[#8C7D73] flex items-center justify-center text-xs font-semibold">
                            {{ $nomor }}
                        </span>
                    @endif

                    <span class="text-[11px] font-bold tracking-wider uppercase whitespace-nowrap {{ $nomor <= $langkahAktif ? 'text-[#1F140E]' : 'text-[#8C7D73]' }}">
                        {{ $nama }}
                    </span>
                </div>
                @if($nomor < 5)
                    <div class="flex-1 h-[2px] mx-3.5 {{ $nomor < $langkahAktif ? 'bg-[#C5A880]' : 'bg-[#E8DFD5]' }}"></div>
                @endif
            </li>
        @endforeach
    </ol>
</div>
