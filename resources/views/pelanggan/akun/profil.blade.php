@php
    $member = $user->member;
    $pref = is_array($member?->preferensi_notifikasi) ? $member->preferensi_notifikasi : [];
    $panggilanAktif = old('panggilan', $pref['nama_panggilan'] ?? explode(' ', $user->nama)[0]);
    $tglLahir = $member?->tanggal_lahir;
    $tglDipilih = (int) old('tgl_lahir', $tglLahir?->day ?? 20);
    $blnDipilih = (int) old('bln_lahir', $tglLahir?->month ?? 4);
    $thnDipilih = (int) old('thn_lahir', $tglLahir?->year ?? 1994);

    $metodeSeduhAktif = old('metode_seduh', $pref['metode_seduh'] ?? ['Manual Brew V60']);
    $karakterRasaAktif = old('karakter_rasa', $pref['karakter_rasa'] ?? ['Fruity & Citrus Berries']);
    $susuAktif = old('preferensi_susu', $pref['preferensi_susu'] ?? 'oat');

    $daftarMetodeSeduh = ['Manual Brew V60', 'Espresso Base', 'Japanese Cold Brew', 'Aeropress', 'Syphon'];
    $daftarKarakterRasa = [
        'Floral & Jasmine',
        'Fruity & Citrus Berries',
        'Chocolaty & Molasses',
        'Nutty & Brown Sugar',
        'Spices & Herbal Warmth',
    ];
@endphp

<x-layouts.pelanggan>
    <div
        x-data="{
            bukaPreferensi: false,
            seduh: {{ Illuminate\Support\Js::from(array_values((array) $metodeSeduhAktif)) }},
            rasa: {{ Illuminate\Support\Js::from(array_values((array) $karakterRasaAktif)) }},
            susu: '{{ $susuAktif }}',
            toggleSeduh(item) {
                if (this.seduh.includes(item)) {
                    this.seduh = this.seduh.filter(i => i !== item);
                } else {
                    if (this.seduh.length >= 2) this.seduh.shift();
                    this.seduh.push(item);
                }
            },
            toggleRasa(item) {
                if (this.rasa.includes(item)) {
                    this.rasa = this.rasa.filter(i => i !== item);
                } else {
                    this.rasa.push(item);
                }
            }
        }"
        class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-8 sm:py-10"
    >
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-3">
                <x-sidebar-akun />
            </div>

            <div class="lg:col-span-9">
                <form method="POST" action="{{ route('akun.profil.perbarui') }}" class="bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-8 shadow-[0_2px_12px_rgba(29,21,16,0.03)] space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="border-b border-[#F5F2EB] pb-4">
                        <h1 class="font-serif text-xl sm:text-2xl font-bold text-[#1F1A16]">Profil Saya</h1>
                        <p class="text-xs text-[#786E65] mt-1">Kelola informasi pribadi dan detail kontak akun Anda.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <label class="block font-semibold text-[#1F1A16] mb-1.5">Nama Lengkap</label>
                            <input
                                type="text"
                                name="nama"
                                value="{{ old('nama', $user->nama) }}"
                                required
                                class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/50 focus:bg-white px-3.5 py-2.5 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none transition"
                            >
                            @error('nama')
                                <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block font-semibold text-[#1F1A16] mb-1.5">Nama Panggilan</label>
                            <input
                                type="text"
                                name="panggilan"
                                value="{{ $panggilanAktif }}"
                                placeholder="Contoh: Rian"
                                class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/50 focus:bg-white px-3.5 py-2.5 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none transition"
                            >
                        </div>

                        <div>
                            <label class="block font-semibold text-[#1F1A16] mb-1.5">Alamat Email</label>
                            <div class="relative">
                                <input
                                    type="email"
                                    value="{{ $user->email }}"
                                    disabled
                                    class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2] pl-3.5 pr-24 py-2.5 text-xs text-[#6B6158] cursor-not-allowed"
                                >
                                <span class="inset-y-0 right-3 flex items-center text-[10px] text-emerald-700 font-semibold absolute pointer-events-none">
                                    Terverifikasi
                                </span>
                            </div>
                        </div>

                        <div>
                            <label class="block font-semibold text-[#1F1A16] mb-1.5">Nomor WhatsApp</label>
                            <input
                                type="text"
                                name="telepon"
                                value="{{ old('telepon', $user->telepon) }}"
                                placeholder="08xxxxxxxxxx"
                                class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/50 focus:bg-white px-3.5 py-2.5 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none transition"
                            >
                            @error('telepon')
                                <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Tanggal Lahir -->
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <label class="block text-xs font-semibold text-[#1F1A16]">Tanggal Lahir</label>
                            <span class="text-[11px] text-[#9E9389]">Opsional &bull; untuk promo ulang tahun</span>
                        </div>
                        <div class="grid grid-cols-3 gap-3 text-xs">
                            <select name="tgl_lahir" class="rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/50 focus:bg-white px-3 py-2.5 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none">
                                @for($d = 1; $d <= 31; $d++)
                                    <option value="{{ $d }}" @selected($tglDipilih === $d)>{{ $d }}</option>
                                @endfor
                            </select>
                            <select name="bln_lahir" class="rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/50 focus:bg-white px-3 py-2.5 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none">
                                @foreach(['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $idx => $m)
                                    <option value="{{ $idx + 1 }}" @selected($blnDipilih === $idx + 1)>{{ $m }}</option>
                                @endforeach
                            </select>
                            <select name="thn_lahir" class="rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/50 focus:bg-white px-3 py-2.5 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none">
                                @for($y = 2010; $y >= 1960; $y--)
                                    <option value="{{ $y }}" @selected($thnDipilih === $y)>{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    <!-- Hidden Inputs untuk Preferensi Kopi -->
                    <template x-for="item in seduh" :key="'s-'+item">
                        <input type="hidden" name="metode_seduh[]" :value="item">
                    </template>
                    <template x-for="item in rasa" :key="'r-'+item">
                        <input type="hidden" name="karakter_rasa[]" :value="item">
                    </template>
                    <input type="hidden" name="preferensi_susu" :value="susu">

                    <!-- Preferensi Kopi (Collapsible agar tampilan utama tetap bersih) -->
                    <div class="pt-4 border-t border-[#F5F2EB]">
                        <button
                            type="button"
                            @click="bukaPreferensi = !bukaPreferensi"
                            class="w-full flex items-center justify-between text-left py-1 group cursor-pointer"
                        >
                            <div>
                                <span class="text-xs font-semibold text-[#1F1A16] group-hover:text-[#78533B] transition">Preferensi Kopi &amp; Seduhan</span>
                                <p class="text-[11px] text-[#786E65]">Opsional &bull; {{ implode(', ', (array) $metodeSeduhAktif) ?: 'Belum diatur' }}</p>
                            </div>
                            <svg class="w-4 h-4 text-[#786E65] transition-transform duration-200" :class="bukaPreferensi ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="bukaPreferensi" x-transition style="display:none;" class="pt-4 space-y-4">
                            <div class="space-y-2">
                                <label class="block text-[11px] font-semibold text-[#1F1A16]">Metode Seduh Favorit <span class="font-normal text-[#786E65]">(Maks. 2)</span></label>
                                <div class="flex flex-wrap gap-2 text-xs">
                                    @foreach($daftarMetodeSeduh as $m)
                                        <button
                                            type="button"
                                            @click="toggleSeduh('{{ $m }}')"
                                            :class="seduh.includes('{{ $m }}') ? 'bg-[#221812] text-white border-[#221812]' : 'border-[#E6DDD0] bg-[#FAF7F2] text-[#4A423B] hover:border-[#8C5A3C]'"
                                            class="px-3 py-1.5 rounded-full border text-[11px] font-medium transition cursor-pointer"
                                        >
                                            {{ $m }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-[11px] font-semibold text-[#1F1A16]">Karakter Rasa</label>
                                <div class="flex flex-wrap gap-2 text-xs">
                                    @foreach($daftarKarakterRasa as $r)
                                        <button
                                            type="button"
                                            @click="toggleRasa('{{ $r }}')"
                                            :class="rasa.includes('{{ $r }}') ? 'bg-[#F8EAE0] text-[#9A4B16] border-[#D98245]' : 'bg-[#FAF7F2] text-[#5E544C] border-[#EFEAE2] hover:border-[#8C5A3C]'"
                                            class="px-3 py-1.5 rounded-full border text-[11px] font-medium transition cursor-pointer"
                                        >
                                            {{ $r }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-[11px] font-semibold text-[#1F1A16]">Pilihan Susu</label>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 text-xs">
                                    @foreach([
                                        ['val' => 'oat', 'nama' => 'Oat Milk'],
                                        ['val' => 'almond', 'nama' => 'Almond Milk'],
                                        ['val' => 'fresh_milk', 'nama' => 'Fresh Dairy Milk'],
                                    ] as $optSusu)
                                        <button
                                            type="button"
                                            @click="susu = '{{ $optSusu['val'] }}'"
                                            :class="susu === '{{ $optSusu['val'] }}' ? 'border-[#78533B] bg-[#FAF6F0] text-[#1F1A16] font-semibold' : 'border-[#EFEAE2] bg-white text-[#5E544C] hover:border-[#8C5A3C]/60'"
                                            class="px-3.5 py-2.5 rounded-xl border text-left text-xs transition cursor-pointer"
                                        >
                                            {{ $optSusu['nama'] }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Simpan -->
                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#F5F2EB]">
                        <button type="reset" class="px-4 py-2 rounded-full border border-[#E5DDD2] bg-white text-xs font-medium text-[#5E544C] hover:bg-[#FAF7F2] transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-full bg-[#221812] hover:bg-[#78533B] text-white text-xs font-semibold transition cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.pelanggan>
