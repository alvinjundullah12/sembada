<x-layouts.pelanggan>
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-14 space-y-10">
        <div class="bg-white rounded-3xl border border-[#EFEAE2] p-8 sm:p-12 text-center space-y-4 shadow-sm max-w-2xl mx-auto">
            <div class="w-14 h-14 rounded-full bg-white border border-[#EFEAE2] overflow-hidden shadow-sm mx-auto">
                <img
                    src="{{ asset('assets/images/logo-sembada.png') }}"
                    alt="Logo Sembada Coffee &amp; Eatery"
                    class="w-full h-full object-contain block"
                >
            </div>
            <span class="inline-block px-3 py-1 rounded-full bg-[#F5EBE1] text-[#8C5A3C] text-[10px] font-bold uppercase tracking-widest">
                Mode Offline PWA
            </span>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#1F1A16]">Koneksi Internet Terputus</h1>
            <p class="text-xs sm:text-sm text-[#786E65] leading-relaxed">
                Perangkat Anda saat ini sedang offline. Anda tetap dapat meninjau menu unggulan Sembada yang telah tersimpan di cache di bawah ini.
            </p>
            <div class="pt-2">
                <button type="button" onclick="window.location.reload()" class="rounded-full bg-[#221812] hover:bg-[#8C5A3C] text-white px-6 py-2.5 text-xs font-bold transition shadow-sm">
                    Muat Ulang Halaman
                </button>
            </div>
        </div>

        @if(isset($produkCache) && $produkCache->isNotEmpty())
            <section class="space-y-5">
                <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#1F1A16] text-center">Menu Favorit Tersimpan</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($produkCache as $p)
                        <x-kartu-produk :produk="$p" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts.pelanggan>
