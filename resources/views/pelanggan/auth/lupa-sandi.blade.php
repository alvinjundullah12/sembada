<x-layouts.pelanggan>
    <div class="mx-auto max-w-[540px] px-4 sm:px-6 py-10 sm:py-12 space-y-5">
        <!-- Breadcrumb (Matches Lupa_sandi_via_email.pdf) -->
        <nav class="flex items-center gap-2 text-xs text-[#786E65]">
            <a href="{{ route('beranda') }}" class="hover:text-[#1F1A16] transition">Beranda</a>
            <span>&rsaquo;</span>
            <a href="{{ route('masuk') }}" class="hover:text-[#1F1A16] transition">Masuk Akun</a>
            <span>&rsaquo;</span>
            <span class="text-[#1F1A16] font-semibold">Lupa Kata Sandi</span>
        </nav>

        <!-- Main Centered Recovery Card -->
        <div
            x-data="{ metode: '{{ old('metode', 'email') }}' }"
            class="bg-white rounded-[24px] border border-[#EFEAE2] border-t-4 border-t-[#1F1510] shadow-[0_14px_40px_rgba(29,21,16,0.06)] p-7 sm:p-10 space-y-6"
        >
            <div class="text-center space-y-2.5">
                <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#8C5A3C] block">Pemulihan Akun</span>

                <h1 class="font-serif text-2xl sm:text-[26px] font-bold text-[#1F1A16]">
                    Lupa Kata Sandi Akun Sembada?
                </h1>

                <p class="text-xs text-[#786E65] leading-relaxed max-w-md mx-auto">
                    Jangan khawatir. Masukkan alamat surel (email) atau nomor WhatsApp yang terdaftar pada akun keanggotaan Sembada Anda. Kami akan mengirimkan tautan atau kode verifikasi untuk mengatur ulang kata sandi Anda.
                </p>
            </div>

            @if(session('sukses'))
                <div
                    x-data="{ show: true }"
                    x-init="setTimeout(() => show = false, 4500)"
                    x-show="show"
                    x-transition:leave="transition ease-in duration-400 transform"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-2"
                    class="relative overflow-hidden rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs text-emerald-800 font-medium flex items-center justify-between gap-2 shadow-sm"
                >
                    <span>{{ session('sukses') }}</span>
                    <button type="button" @click="show = false" class="text-emerald-800 hover:text-emerald-950 p-1">✕</button>
                </div>
            @endif

            <!-- Pill Switcher -->
            <div class="grid grid-cols-2 p-1 rounded-xl bg-[#FAF7F2] border border-[#EFEAE2] text-xs font-bold">
                <button
                    type="button"
                    @click="metode = 'email'"
                    :class="metode === 'email' ? 'bg-white text-[#1F1A16] shadow-sm border border-[#EFEAE2]/70' : 'text-[#786E65] hover:text-[#1F1A16]'"
                    class="py-2.5 px-3 rounded-lg transition cursor-pointer"
                >
                    Kirim ke Surel (Email)
                </button>
                <button
                    type="button"
                    @click="metode = 'whatsapp'"
                    :class="metode === 'whatsapp' ? 'bg-white text-[#1F1A16] shadow-sm border border-[#EFEAE2]/70' : 'text-[#786E65] hover:text-[#1F1A16]'"
                    class="py-2.5 px-3 rounded-lg transition cursor-pointer"
                >
                    Kirim via WhatsApp
                </button>
            </div>

            <!-- Form Email -->
            <form x-show="metode === 'email'" method="POST" action="{{ route('lupa-sandi.kirim') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="metode" value="email">

                <div>
                    <label class="block text-xs font-bold text-[#1F1A16] mb-1.5">Alamat Surel Terdaftar</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        :required="metode === 'email'"
                        placeholder="contoh: rian.pratama@email.com"
                        class="w-full rounded-full border border-[#EFEAE2] bg-[#FAF7F2]/60 focus:bg-white px-4 py-3 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none transition"
                    >
                    @error('email')
                        <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                    <p class="text-[11px] text-[#9E9389] mt-2 leading-relaxed">
                        Pastikan memeriksa folder Spam atau Promosi jika surel belum masuk dalam 2 menit.
                    </p>
                </div>

                <button type="submit" class="w-full rounded-full bg-[#2B1D15] hover:bg-[#8C5A3C] text-white py-3.5 text-xs font-bold transition shadow-md cursor-pointer">
                    Kirim Tautan Pemulihan &rarr;
                </button>
            </form>

            <!-- Form WhatsApp -->
            <form x-show="metode === 'whatsapp'" style="display:none;" method="POST" action="{{ route('lupa-sandi.kirim') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="metode" value="whatsapp">

                <div>
                    <label class="block text-xs font-bold text-[#1F1A16] mb-1.5">Nomor WhatsApp Terdaftar</label>
                    <input
                        type="tel"
                        name="whatsapp"
                        value="{{ old('whatsapp') }}"
                        :required="metode === 'whatsapp'"
                        placeholder="contoh: 081234567890"
                        class="w-full rounded-full border border-[#EFEAE2] bg-[#FAF7F2]/60 focus:bg-white px-4 py-3 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none transition"
                    >
                    @error('whatsapp')
                        <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                    <p class="text-[11px] text-[#9E9389] mt-2 leading-relaxed">
                        Kode OTP pemulihan hanya dikirim ke nomor aktif yang terhubung ke akun Member Anda.
                    </p>
                </div>

                <button type="submit" class="w-full rounded-full bg-[#2B1D15] hover:bg-[#8C5A3C] text-white py-3.5 text-xs font-bold transition shadow-md cursor-pointer">
                    Kirim Kode Pemulihan WhatsApp &rarr;
                </button>
            </form>

            <div class="pt-1 text-center">
                <a href="{{ route('masuk') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#786E65] hover:text-[#1F1A16] transition">
                    <span>&larr;</span>
                    <span>Kembali ke Halaman Masuk</span>
                </a>
            </div>
        </div>

        <!-- Standalone Concierge Support Card Below Main Card -->
        <div class="rounded-2xl bg-[#F4EFE6]/90 border border-[#E6DCD0] p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="text-xs">
                <h2 class="font-bold text-[#1F1A16]">Butuh bantuan lebih lanjut?</h2>
                <p class="text-[11px] text-[#5E544C] leading-relaxed mt-0.5">
                    Hubungi <strong class="font-bold">Barista Concierge</strong> atau Layanan Pelanggan WhatsApp kami di <strong class="font-bold text-[#1F1A16]">+62 821-2494-0012</strong> yang siap membantu setiap hari pukul 13:00 &ndash; 23:00 WIB.
                </p>
            </div>

            <a href="https://wa.me/6282124940012?text=Halo%20Sembada%2C%20saya%20butuh%20bantuan%20pemulihan%20kata%20sandi%20akun%20member." target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-white border border-[#DFD5C8] hover:border-[#8C5A3C] px-4 py-2 text-[11px] font-bold text-[#1F1A16] transition shrink-0 shadow-sm">
                <span>Chat Sekarang</span>
                <span>&nearr;</span>
            </a>
        </div>

        <!-- Bottom 3 Trust Badges -->
        <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-2 text-[11px] text-[#786E65] pt-1">
            <span>Enkripsi Sandi 256-bit</span>
            <span class="text-[#C8BCB0]" aria-hidden="true">&bull;</span>
            <span>Masa Berlaku Tautan 30 Menit</span>
            <span class="text-[#C8BCB0]" aria-hidden="true">&bull;</span>
            <span>Akses Terpadu Kafe &amp; Eatery</span>
        </div>
    </div>
</x-layouts.pelanggan>