@php
    $member = $user->member;
    $poinAktif = (int) ($member?->poin_aktif ?? 0);
    $tierLabel = ($member?->tier?->label() ?? 'Bronze') . ' Member';
    $kodeTersediaCount = collect($kodeCadangan ?? [])->where('terpakai', false)->count();

    $parsePerangkat = function (?string $ua): array {
        $raw = (string) ($ua ?? '');
        $browser = 'Browser Web';
        if (str_contains($raw, 'Edg')) $browser = 'Microsoft Edge';
        elseif (str_contains($raw, 'Chrome')) $browser = 'Google Chrome';
        elseif (str_contains($raw, 'Safari')) $browser = 'Safari';
        elseif (str_contains($raw, 'Firefox')) $browser = 'Mozilla Firefox';

        $os = 'Perangkat Desktop';
        $isMobile = false;
        if (str_contains($raw, 'iPhone')) { $os = 'iPhone (iOS)'; $isMobile = true; }
        elseif (str_contains($raw, 'Android')) { $os = 'Android'; $isMobile = true; }
        elseif (str_contains($raw, 'Mac OS')) { $os = 'macOS'; }
        elseif (str_contains($raw, 'Windows')) { $os = 'Windows'; }
        elseif (str_contains($raw, 'Linux')) { $os = 'Linux'; }

        return [
            'judul' => $raw !== '' ? "{$browser} di {$os}" : 'Peramban Sembada Web',
            'mobile' => $isMobile,
        ];
    };
@endphp

<x-layouts.pelanggan>
    <div
        x-data="{
            sandiBaru: '',
            konfirmasiSandi: '',
            tampilLama: false,
            tampilBaru: false,
            tampilKonfirmasi: false,
            modalGantiNomor: false,
            modalKodeCadangan: false,
            modalDeaktivasi: false,
            get panjangOk() { return this.sandiBaru.length >= 8; },
            get hurufBesarKecilOk() { return /[a-z]/.test(this.sandiBaru) && /[A-Z]/.test(this.sandiBaru); },
            get angkaOk() { return /\d/.test(this.sandiBaru); },
            get simbolOk() { return /[^A-Za-z0-9]/.test(this.sandiBaru); },
            get skor() { return [this.panjangOk, this.hurufBesarKecilOk, this.angkaOk, this.simbolOk].filter(Boolean).length; },
            get cocokKonfirmasi() { return this.konfirmasiSandi === '' || this.sandiBaru === this.konfirmasiSandi; }
        }"
        class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 sm:py-10"
    >
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs text-[#786E65] mb-6">
            <a href="{{ route('beranda') }}" class="hover:text-[#1F1A16] transition">Beranda</a>
            <span>&rsaquo;</span>
            <a href="{{ route('akun.profil') }}" class="hover:text-[#1F1A16] transition">Akun Saya</a>
            <span>&rsaquo;</span>
            <span class="text-[#1F1A16] font-semibold">Keamanan &amp; Kata Sandi</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-4">
                <x-sidebar-akun />
            </div>

            <div class="lg:col-span-8 space-y-6">
                <!-- Hidden inline reset form for signed-in users (avoids guest middleware bounce) -->
                <form id="form-kirim-reset-keamanan" method="POST" action="{{ route('akun.keamanan.kirim-reset') }}" class="hidden">
                    @csrf
                </form>

                <!-- Card 1: Ubah Kata Sandi (Matches Keamanan & Kata Sandi PDF) -->
                <form method="POST" action="{{ route('akun.keamanan.sandi') }}" class="bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-8 shadow-[0_4px_24px_rgba(29,21,16,0.03)] space-y-5 text-xs">
                    @csrf
                    @method('PUT')

                    <div class="border-b border-[#F5F2EB] pb-4">
                        <h1 class="text-base font-bold text-[#1F1A16]">Ubah Kata Sandi</h1>
                        <p class="text-[11px] text-[#786E65] mt-0.5">Perbarui kata sandi Anda secara berkala untuk menjaga keamanan akun Sembada.</p>
                    </div>

                    <!-- Kata Sandi Saat Ini -->
                    <div>
                        <label class="block font-bold text-[#1F1A16] mb-1.5">Kata Sandi Saat Ini</label>
                        <div class="relative">
                            <input :type="tampilLama ? 'text' : 'password'" name="password_lama" required placeholder="Masukkan kata sandi saat ini" class="w-full rounded-xl border border-[#EFEAE2] bg-white pl-4 pr-11 py-3 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none">
                            <button type="button" @click="tampilLama = !tampilLama" class="absolute inset-y-0 right-3.5 flex items-center text-[#8C7A6B] hover:text-[#1F1A16]" aria-label="Lihat Kata Sandi Saat Ini">
                                <svg x-show="!tampilLama" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="tampilLama" style="display:none;" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                        <div class="flex justify-end mt-1.5">
                            <button
                                type="button"
                                onclick="document.getElementById('form-kirim-reset-keamanan').submit()"
                                class="text-[11px] font-semibold text-[#8C5A3C] hover:underline"
                            >
                                Lupa kata sandi saat ini?
                            </button>
                        </div>
                    </div>

                    <!-- Kata Sandi Baru + Segmented Meter -->
                    <div>
                        <label class="block font-bold text-[#1F1A16] mb-1.5">Kata Sandi Baru</label>
                        <div class="relative">
                            <input :type="tampilBaru ? 'text' : 'password'" name="password" x-model="sandiBaru" required placeholder="Minimal 8 karakter dengan kombinasi kuat" class="w-full rounded-xl border border-[#EFEAE2] bg-white pl-4 pr-11 py-3 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none">
                            <button type="button" @click="tampilBaru = !tampilBaru" class="absolute inset-y-0 right-3.5 flex items-center text-[#8C7A6B] hover:text-[#1F1A16]" aria-label="Lihat Kata Sandi Baru">
                                <svg x-show="!tampilBaru" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="tampilBaru" style="display:none;" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>

                        <!-- 4-Segment Strength Bar -->
                        <div class="mt-3 space-y-1.5">
                            <div class="flex items-center justify-between text-[11px]">
                                <span class="text-[#786E65]">Kekuatan Kata Sandi:</span>
                                <span
                                    class="font-bold inline-flex items-center gap-1"
                                    :class="sandiBaru.length === 0 ? 'text-[#9E9389]' : (skor >= 3 ? 'text-emerald-700' : (skor === 2 ? 'text-amber-600' : 'text-rose-600'))"
                                    x-text="sandiBaru.length === 0 ? 'Menunggu input' : (skor >= 3 ? 'Kuat / Aman' : (skor === 2 ? 'Cukup Kuat' : 'Terlalu Lemah'))"
                                ></span>
                            </div>
                            <div class="grid grid-cols-4 gap-1.5 h-1.5">
                                <span class="rounded-full transition-colors" :class="skor >= 1 ? (skor >= 3 ? 'bg-emerald-600' : (skor === 2 ? 'bg-amber-500' : 'bg-rose-500')) : 'bg-[#EFEAE2]'"></span>
                                <span class="rounded-full transition-colors" :class="skor >= 2 ? (skor >= 3 ? 'bg-emerald-600' : 'bg-amber-500') : 'bg-[#EFEAE2]'"></span>
                                <span class="rounded-full transition-colors" :class="skor >= 3 ? 'bg-emerald-600' : 'bg-[#EFEAE2]'"></span>
                                <span class="rounded-full transition-colors" :class="skor >= 4 ? 'bg-emerald-600' : 'bg-[#EFEAE2]'"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Konfirmasi Kata Sandi Baru -->
                    <div>
                        <label class="block font-bold text-[#1F1A16] mb-1.5">Konfirmasi Kata Sandi Baru</label>
                        <div class="relative">
                            <input :type="tampilKonfirmasi ? 'text' : 'password'" name="password_confirmation" x-model="konfirmasiSandi" required placeholder="Ulangi kata sandi baru" class="w-full rounded-xl border border-[#EFEAE2] bg-white pl-4 pr-11 py-3 text-xs text-[#1F1A16] focus:border-[#8C5A3C] focus:outline-none">
                            <button type="button" @click="tampilKonfirmasi = !tampilKonfirmasi" class="absolute inset-y-0 right-3.5 flex items-center text-[#8C7A6B] hover:text-[#1F1A16]" aria-label="Lihat Konfirmasi Kata Sandi">
                                <svg x-show="!tampilKonfirmasi" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="tampilKonfirmasi" style="display:none;" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                        <p x-show="!cocokKonfirmasi" style="display:none;" class="text-[11px] text-rose-600 font-semibold mt-1">
                            Konfirmasi kata sandi belum cocok dengan kata sandi baru.
                        </p>
                    </div>

                    <!-- Checklist Rules Box -->
                    <div class="rounded-xl bg-[#FAF7F2] border border-[#EFEAE2] p-4 space-y-2.5">
                        <span class="block text-[11px] font-bold text-[#1F1A16]">Ketentuan Keamanan Sandi Sembada:</span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 text-[11px]">
                            <p :class="panjangOk ? 'text-emerald-700 font-semibold' : 'text-[#786E65]'" class="flex items-center gap-1.5">
                                <span x-text="panjangOk ? '✓' : '○'"></span> Minimal 8 karakter
                            </p>
                            <p :class="hurufBesarKecilOk ? 'text-emerald-700 font-semibold' : 'text-[#786E65]'" class="flex items-center gap-1.5">
                                <span x-text="hurufBesarKecilOk ? '✓' : '○'"></span> Kombinasi huruf besar &amp; kecil
                            </p>
                            <p :class="angkaOk ? 'text-emerald-700 font-semibold' : 'text-[#786E65]'" class="flex items-center gap-1.5">
                                <span x-text="angkaOk ? '✓' : '○'"></span> Mengandung setidaknya 1 angka
                            </p>
                            <p :class="simbolOk ? 'text-emerald-700 font-semibold' : 'text-[#786E65]'" class="flex items-center gap-1.5">
                                <span x-text="simbolOk ? '✓' : '○'"></span> Karakter khusus / simbol (!@#$%)
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <button type="submit" class="px-6 py-3 rounded-xl bg-[#221812] hover:bg-[#8C5A3C] text-white text-xs font-bold transition shadow-sm">
                            Perbarui Kata Sandi
                        </button>
                        <button type="reset" @click="sandiBaru = ''; konfirmasiSandi = ''" class="px-5 py-3 rounded-xl border border-[#EFEAE2] bg-white hover:bg-[#FAF7F2] text-xs font-semibold text-[#5E544C] transition">
                            Batal
                        </button>
                    </div>
                </form>

                <!-- Card 2: Autentikasi Dua Langkah (2FA) -->
                <div class="bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-8 shadow-[0_4px_24px_rgba(29,21,16,0.03)] space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#F5F2EB] pb-4">
                        <div>
                            <h2 class="text-base font-bold text-[#1F1A16]">Autentikasi Dua Langkah (2FA)</h2>
                            <p class="text-[11px] text-[#786E65] mt-0.5">Tambahan lapisan keamanan saat login dari perangkat atau lokasi baru.</p>
                        </div>

                        <form method="POST" action="{{ route('akun.keamanan.2fa') }}" class="shrink-0">
                            @csrf
                            <button
                                type="submit"
                                title="{{ $user->two_factor_aktif ? 'Klik untuk menonaktifkan 2FA' : 'Klik untuk mengaktifkan 2FA' }}"
                                class="inline-flex items-center gap-2 rounded-full px-3.5 py-1.5 text-[11px] font-bold border transition cursor-pointer {{ $user->two_factor_aktif ? 'bg-emerald-50 border-emerald-200 text-emerald-700 hover:bg-emerald-100' : 'bg-rose-50 border-rose-300 text-rose-700 hover:bg-rose-100' }}"
                            >
                                <span class="w-3.5 h-3.5 rounded-full border-2 {{ $user->two_factor_aktif ? 'border-emerald-600 bg-emerald-500' : 'border-rose-600 bg-rose-500' }}"></span>
                                <span>{{ $user->two_factor_aktif ? 'Aktif' : 'Nonaktif' }}</span>
                            </button>
                        </form>
                    </div>

                    <!-- Catatan Autentikasi (Authentication Note) -->
                    <div class="rounded-xl border p-4 transition-all duration-300 {{ $user->two_factor_aktif ? 'bg-emerald-50/70 border-emerald-200 text-emerald-900' : 'bg-rose-50 border-rose-300 text-rose-700 font-semibold' }}">
                        <div class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full flex items-center justify-center shrink-0 mt-0.5 {{ $user->two_factor_aktif ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white' }}">
                                @if($user->two_factor_aktif)
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                @else
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                @endif
                            </span>
                            <div class="space-y-1 text-xs">
                                <h3 class="font-extrabold uppercase tracking-wide text-[10.5px]">
                                    Catatan Autentikasi (Authentication Note) &bull; {{ $user->two_factor_aktif ? 'Proteksi Aktif' : 'Fitur Autentikasi Dinonaktifkan' }}
                                </h3>
                                <p class="leading-relaxed {{ $user->two_factor_aktif ? 'text-emerald-800' : 'text-rose-700' }}">
                                    @if($user->two_factor_aktif)
                                        Sistem autentikasi dua langkah saat ini aktif. Setiap login baru dari perangkat atau browser asing akan meminta verifikasi kode 6-digit untuk menjaga keamanan akun Anda.
                                    @else
                                        Perhatian: Fitur autentikasi dinonaktifkan. Akun Anda rentan terhadap akses yang tidak sah tanpa verifikasi lapis kedua. Sangat disarankan untuk mengaktifkan kembali fitur ini demi keamanan data pribadi.
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3 text-xs">
                        <!-- Row 1: WhatsApp / SMS OTP Terdaftar -->
                        <div class="rounded-xl bg-[#FAF7F2] border border-[#EFEAE2] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <h3 class="font-bold text-[#1F1A16]">WhatsApp / SMS OTP Terdaftar</h3>
                                <p class="text-[11px] text-[#786E65] mt-0.5">
                                    <span class="font-mono font-bold text-[#1F1A16]">{{ $user->telepon ?: 'Belum diatur' }}</span> &bull; Kode 6-digit verifikasi instan
                                </p>
                            </div>
                            <button type="button" @click="modalGantiNomor = true" class="px-4 py-2 rounded-lg bg-white border border-[#EFEAE2] hover:border-[#8C5A3C] text-[11px] font-bold text-[#1F1A16] transition shrink-0">
                                Ganti Nomor
                            </button>
                        </div>

                        <!-- Row 2: Kode Pemulihan Cadangan -->
                        <div class="rounded-xl bg-[#FAF7F2] border border-[#EFEAE2] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <h3 class="font-bold text-[#1F1A16]">Kode Pemulihan Cadangan</h3>
                                <p class="text-[11px] text-[#786E65] mt-0.5">
                                    {{ $kodeTersediaCount }} dari {{ count($kodeCadangan ?? []) }} kode cadangan offline masih tersedia
                                </p>
                            </div>
                            <button type="button" @click="modalKodeCadangan = true" class="px-4 py-2 rounded-lg bg-white border border-[#EFEAE2] hover:border-[#8C5A3C] text-[11px] font-bold text-[#1F1A16] transition shrink-0">
                                Lihat Kode Cadangan
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Perangkat & Sesi Masuk Aktif -->
                <div class="bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-8 shadow-[0_4px_24px_rgba(29,21,16,0.03)] space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#F5F2EB] pb-4">
                        <div>
                            <h2 class="text-base font-bold text-[#1F1A16]">Perangkat &amp; Sesi Masuk Aktif</h2>
                            <p class="text-[11px] text-[#786E65] mt-0.5">Daftar browser dan gadget yang saat ini terhubung ke akun Anda.</p>
                        </div>

                        <form method="POST" action="{{ route('akun.keamanan.keluar-sesi-lain') }}" class="shrink-0">
                            @csrf
                            <button type="submit" class="px-3.5 py-2 rounded-lg border border-rose-200 text-rose-700 hover:bg-rose-50 text-[11px] font-bold transition">
                                Keluar dari Semua Perangkat Lain
                            </button>
                        </form>
                    </div>

                    <div class="space-y-3">
                        @if($sesiAktif->isNotEmpty())
                            @foreach($sesiAktif as $sesi)
                                @php
                                    $adalahIni = $sesi->id === session()->getId();
                                    $info = $parsePerangkat($sesi->user_agent ?? '');
                                    $waktuAktif = \Carbon\Carbon::createFromTimestamp((int) $sesi->last_activity)->timezone('Asia/Jakarta')->diffForHumans();
                                @endphp
                                <div class="p-4 rounded-xl border {{ $adalahIni ? 'border-[#8C5A3C]/40 bg-[#FAF7F2]' : 'border-[#EFEAE2] bg-white' }} flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                                    <div class="min-w-0 space-y-0.5">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-bold text-[#1F1A16]">{{ $info['judul'] }}</span>
                                            <span class="px-2 py-0.5 rounded-full bg-white border border-[#EFEAE2] text-[#786E65] text-[9.5px] font-bold uppercase">{{ $info['mobile'] ? 'Mobile' : 'Desktop' }}</span>
                                            @if($adalahIni)
                                                <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[9.5px] font-bold">Sesi Ini</span>
                                            @endif
                                        </div>
                                        <p class="text-[11px] text-[#786E65]">Jakarta, Indonesia &bull; IP: {{ $sesi->ip_address ?: '127.0.0.1' }}</p>
                                        <p class="text-[10.5px] {{ $adalahIni ? 'text-emerald-700 font-semibold' : 'text-[#9E9389]' }}">
                                            {{ $adalahIni ? '• Aktif Sekarang' : 'Terakhir aktif: ' . $waktuAktif }}
                                        </p>
                                    </div>

                                    @if($adalahIni)
                                        <span class="text-[11px] font-medium text-[#786E65] shrink-0">Perangkat Utama</span>
                                    @else
                                        <form method="POST" action="{{ route('akun.keamanan.cabut-sesi', $sesi->id) }}" class="shrink-0">
                                            @csrf
                                            <button type="submit" class="text-[11px] font-bold text-rose-600 hover:text-rose-800 hover:underline">
                                                Cabut Akses
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        @else
                            @php $infoSekarang = $parsePerangkat(request()->userAgent()); @endphp
                            <div class="p-4 rounded-xl border border-[#8C5A3C]/40 bg-[#FAF7F2] flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                                <div class="space-y-0.5">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-bold text-[#1F1A16]">{{ $infoSekarang['judul'] }}</span>
                                        <span class="px-2 py-0.5 rounded-full bg-white border border-[#EFEAE2] text-[#786E65] text-[9.5px] font-bold uppercase">{{ $infoSekarang['mobile'] ? 'Mobile' : 'Desktop' }}</span>
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[9.5px] font-bold">Sesi Ini</span>
                                    </div>
                                    <p class="text-[11px] text-[#786E65]">Jakarta, Indonesia &bull; IP: {{ request()->ip() }}</p>
                                    <p class="text-[10.5px] text-emerald-700 font-semibold">&bull; Aktif Sekarang</p>
                                </div>
                                <span class="text-[11px] font-medium text-[#786E65] shrink-0">Perangkat Utama</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Card 4: Hapus Akun / Deaktivasi -->
                <div class="rounded-2xl border border-rose-200 bg-[#FFF9F8] p-6 sm:p-7 space-y-3 text-xs">
                    <div>
                        <h2 class="text-sm font-bold text-rose-900">Hapus Akun / Deaktivasi</h2>
                        <p class="text-[11.5px] text-rose-800/90 leading-relaxed mt-1">
                            Menghapus akun Anda bersifat permanen. Seluruh riwayat transaksi, voucher aktif, dan akumulasi <strong class="font-bold">{{ number_format($poinAktif, 0, ',', '.') }} Poin Sembada</strong> serta status <strong class="font-bold">{{ $tierLabel }}</strong> akan hangus dan tidak dapat dipulihkan kembali sesuai kebijakan privasi Sembada Caffe &amp; Eatery.
                        </p>
                    </div>
                    <button type="button" @click="modalDeaktivasi = true" class="px-4 py-2 rounded-lg border border-rose-300 bg-white hover:bg-rose-50 text-[11px] font-bold text-rose-700 transition">
                        Deaktivasi Akun Saya
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal 1: Ganti Nomor WhatsApp / OTP -->
        <div x-show="modalGantiNomor" style="display:none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
            <div @click.outside="modalGantiNomor = false" class="bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-7 max-w-md w-full space-y-4 shadow-2xl">
                <div class="flex items-center justify-between">
                    <h3 class="font-serif text-lg font-bold text-[#1F1A16]">Perbarui Nomor WhatsApp OTP</h3>
                    <button type="button" @click="modalGantiNomor = false" class="text-[#786E65] hover:text-[#1F1A16]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form method="POST" action="{{ route('akun.keamanan.telepon') }}" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-[#1F1A16] mb-1.5">Nomor WhatsApp / SMS Baru</label>
                        <input type="tel" name="telepon" value="{{ old('telepon', $user->telepon) }}" required placeholder="+62 812-3456-7890" class="w-full rounded-xl border border-[#EFEAE2] px-4 py-2.5 focus:border-[#8C5A3C] focus:outline-none">
                        <p class="text-[11px] text-[#786E65] mt-1.5">Digunakan untuk pengiriman kode verifikasi 6-digit dan notifikasi kedai.</p>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="modalGantiNomor = false" class="px-4 py-2 rounded-xl border border-[#EFEAE2] font-semibold text-[#786E65]">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#221812] hover:bg-[#8C5A3C] text-white font-bold transition">Simpan Nomor</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal 2: Lihat Kode Pemulihan Cadangan -->
        <div x-show="modalKodeCadangan" style="display:none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
            <div @click.outside="modalKodeCadangan = false" class="bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-7 max-w-lg w-full space-y-4 shadow-2xl text-xs">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-serif text-lg font-bold text-[#1F1A16]">Kode Pemulihan Cadangan 2FA</h3>
                        <p class="text-[11px] text-[#786E65]">Simpan kode sekali pakai ini di tempat aman jika Anda kehilangan akses ponsel.</p>
                    </div>
                    <button type="button" @click="modalKodeCadangan = false" class="text-[#786E65] hover:text-[#1F1A16]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="grid grid-cols-2 gap-2.5 p-4 rounded-xl bg-[#FAF7F2] border border-[#EFEAE2]">
                    @foreach($kodeCadangan ?? [] as $row)
                        <div class="px-3 py-2 rounded-lg bg-white border border-[#EFEAE2] flex items-center justify-between font-mono text-xs {{ $row['terpakai'] ? 'opacity-45 line-through text-[#9E9389]' : 'font-bold text-[#1F1A16]' }}">
                            <span>{{ $row['kode'] }}</span>
                            <span class="text-[9px] font-sans uppercase">{{ $row['terpakai'] ? 'Terpakai' : 'Tersedia' }}</span>
                        </div>
                    @endforeach
                </div>

                @php $teksSalin = collect($kodeCadangan ?? [])->where('terpakai', false)->pluck('kode')->implode("\n"); @endphp
                <div class="flex items-center justify-end gap-2">
                    <button
                        type="button"
                        @click="navigator.clipboard?.writeText(`{{ $teksSalin }}`); $dispatch('toast', { pesan: 'Kode cadangan tersedia berhasil disalin.', tipe: 'info' })"
                        class="px-4 py-2 rounded-xl border border-[#EFEAE2] bg-[#FAF7F2] hover:bg-[#EFEAE2] font-bold text-[#1F1A16] transition"
                    >
                        Salin Semua Kode
                    </button>
                    <button type="button" @click="modalKodeCadangan = false" class="px-5 py-2 rounded-xl bg-[#221812] text-white font-bold">Tutup</button>
                </div>
            </div>
        </div>

        <!-- Modal 3: Konfirmasi Deaktivasi Akun -->
        <div x-show="modalDeaktivasi" style="display:none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
            <div @click.outside="modalDeaktivasi = false" class="bg-white rounded-2xl border border-rose-200 p-6 sm:p-7 max-w-md w-full space-y-4 shadow-2xl text-xs">
                <div class="flex items-center justify-between">
                    <h3 class="font-serif text-lg font-bold text-rose-900">Konfirmasi Deaktivasi Akun</h3>
                    <button type="button" @click="modalDeaktivasi = false" class="text-[#786E65] hover:text-[#1F1A16]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <p class="text-[#5E544C] leading-relaxed">
                    Seluruh {{ number_format($poinAktif, 0, ',', '.') }} Sembada Beans Poin dan akses login akun Anda akan dinonaktifkan secara permanen.
                </p>
                <form method="POST" action="{{ route('akun.keamanan.deaktivasi') }}" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block font-bold text-[#1F1A16] mb-1">Kata Sandi Saat Ini</label>
                        <input type="password" name="password_deaktivasi" required placeholder="Masukkan kata sandi akun" class="w-full rounded-xl border border-[#EFEAE2] px-3.5 py-2.5 focus:border-rose-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-[#1F1A16] mb-1">Ketik <span class="font-mono text-rose-700">DEAKTIVASI</span></label>
                        <input type="text" name="konfirmasi_teks" required placeholder="DEAKTIVASI" class="w-full rounded-xl border border-[#EFEAE2] px-3.5 py-2.5 font-mono uppercase focus:border-rose-500 focus:outline-none">
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="modalDeaktivasi = false" class="px-4 py-2 rounded-xl border border-[#EFEAE2] font-semibold text-[#786E65]">Batalkan</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold transition">Deaktivasi Permanen</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.pelanggan>