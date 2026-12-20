@php
    $faqList = [
        [
            'kategori' => 'pemesanan',
            'tanya' => 'Berapa lama masa simpan optimal dan anjuran degassing biji kopi Sembada?',
            'jawab' => 'Setiap pouch biji kopi kami mencantumkan Roast Date resmi. Untuk seduhan manual filter pour-over, kami menyarankan waktu istirahat (degassing) 7 hingga 12 hari setelah sangrai agar aroma volatil stabil. Biji tetap nikmat hingga 60 hari bila disimpan dalam kemasan kedap berkatup satu arah di tempat sejuk.',
        ],
        [
            'kategori' => 'reservasi',
            'tanya' => 'Bagaimana cara memesan Dine-In dari meja atau reservasi terlebih dahulu?',
            'jawab' => 'Saat berada di kedai, pilih layanan Dine-In di halaman Checkout lalu pilih nomor meja Anda. Untuk kunjungan terencana atau acara komunitas, Anda dapat mengajukan reservasi gratis melalui halaman Lokasi & Reservasi.',
        ],
        [
            'kategori' => 'loyalty',
            'tanya' => 'Bagaimana cara menukarkan Beans Poin reward atau voucher ulang tahun?',
            'jawab' => 'Setiap pembelanjaan berstatus Selesai otomatis menambah poin loyalty Anda. Kunjungi menu Akun Saya > Voucher & Kupon Member untuk menukarkan poin dengan potongan harga atau klaim promo aktif, lalu terapkan kode voucher di halaman Keranjang.',
        ],
        [
            'kategori' => 'eatery',
            'tanya' => 'Apakah seluruh sajian makanan & minuman Sembada bebas bahan non-halal?',
            'jawab' => 'Seluruh bahan baku dapur Sembada Eatery—termasuk daging ayam untuk Nasi Kulit Crispy, dairy, sirup gula aren, dan mentega pastry—100% bersumber dari pemasok halal bersertifikat serta bebas alkohol.',
        ],
        [
            'kategori' => 'pembayaran',
            'tanya' => 'Berapa lama batas waktu pembayaran QRIS maupun Virtual Account?',
            'jawab' => 'Batas waktu penyelesaian pembayaran digital adalah 15 menit sejak pesanan dibuat. Jika melewati tenggat, pesanan akan kedaluwarsa otomatis dan stok dikembalikan.',
        ],
        [
            'kategori' => 'retur',
            'tanya' => 'Bagaimana prosedur komplain atau pengajuan retur pesanan (RMA)?',
            'jawab' => 'Jika terdapat kendala seperti kemasan beans bocor saat pengiriman, salah profil gilingan, atau minuman tumpah, Anda dapat mengajukan tiket Retur RMA dalam 2 jam setelah pesanan Selesai melalui halaman Akun Saya > Riwayat Pesanan.',
        ],
    ];
@endphp

<x-layouts.pelanggan>
    <div
        x-data="{
            cari: '',
            kategoriAktif: 'semua',
            faqs: {{ Illuminate\Support\Js::from($faqList) }},
            get faqTersaring() {
                const q = this.cari.trim().toLowerCase();
                return this.faqs.filter(f => {
                    const cocokKat = this.kategoriAktif === 'semua' || f.kategori === this.kategoriAktif;
                    const cocokTeks = !q || f.tanya.toLowerCase().includes(q) || f.jawab.toLowerCase().includes(q);
                    return cocokKat && cocokTeks;
                });
            }
        }"
        class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12 space-y-14"
    >
        <!-- Header & Search Hero -->
        <header class="text-center max-w-3xl mx-auto space-y-4">
            <span class="inline-block px-3.5 py-1 rounded-full bg-[#F5EBE1] border border-[#E6D5C5] text-[#8C5A3C] text-[10px] font-bold uppercase tracking-[0.2em]">
                Layanan Bantuan Tamu &amp; Pelanggan
            </span>
            <h1 class="font-serif text-3xl sm:text-5xl font-bold text-[#1F1A16]">Pusat Bantuan &amp; FAQ Sembada</h1>
            <p class="text-xs sm:text-sm text-[#786E65] leading-relaxed">
                Temukan panduan lengkap kurasi biji kopi sangrai segar, reservasi meja, program loyalty member, hingga pengajuan garansi pesanan.
            </p>

            <!-- Search Box -->
            <div class="relative max-w-xl mx-auto pt-2">
                <svg class="w-4 h-4 text-[#9E9389] absolute left-4 top-6 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input
                    type="text"
                    x-model="cari"
                    placeholder="Cari topik bantuan, kata kunci (contoh: degassing, retur, QRIS)..."
                    class="w-full rounded-full border border-[#EFEAE2] bg-white pl-11 pr-5 py-3.5 text-xs text-[#1F1A16] shadow-sm focus:border-[#8C5A3C] focus:outline-none"
                >
            </div>
        </header>

        <!-- Quick Category Selector Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 text-xs">
            @foreach([
                ['semua', 'Semua Topik', 'Panduan lengkap'],
                ['pemesanan', 'Beans & Pengiriman', 'Degassing & kurir'],
                ['reservasi', 'Reservasi & Meja', 'Slow bar & dine-in'],
                ['loyalty', 'Member & Poin', 'Tukar poin & kupon'],
                ['pembayaran', 'Pembayaran', 'QRIS & Transfer VA'],
                ['retur', 'Garansi & RMA', 'Komplain & refund'],
            ] as [$idKat, $namaKat, $subKat])
                <button
                    type="button"
                    @click="kategoriAktif = '{{ $idKat }}'"
                    :class="kategoriAktif === '{{ $idKat }}' ? 'bg-[#221812] text-white border-[#221812] shadow-md' : 'bg-white text-[#1F1A16] border-[#EFEAE2] hover:border-[#8C5A3C]'"
                    class="p-4 rounded-2xl border text-left transition space-y-1"
                >
                    <p class="font-bold">{{ $namaKat }}</p>
                    <p class="text-[10.5px]" :class="kategoriAktif === '{{ $idKat }}' ? 'text-[#D8CFC6]' : 'text-[#786E65]'">{{ $subKat }}</p>
                </button>
            @endforeach
        </div>

        <!-- Main FAQ + Ticket Form Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left FAQ Accordion (7 cols) -->
            <div class="lg:col-span-7 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-serif text-2xl font-bold text-[#1F1A16]">Pertanyaan yang Sering Diajukan</h2>
                    <span class="text-xs font-semibold text-[#786E65]" x-text="faqTersaring.length + ' topik'"></span>
                </div>

                <div class="space-y-3">
                    <template x-for="(faq, idx) in faqTersaring" :key="faq.tanya">
                        <details class="bg-white rounded-2xl border border-[#EFEAE2] p-5 group shadow-sm" :open="idx === 0">
                            <summary class="font-bold text-sm text-[#1F1A16] cursor-pointer list-none flex items-center justify-between gap-4">
                                <span x-text="faq.tanya"></span>
                                <span class="text-[#8C5A3C] font-bold text-base shrink-0">+</span>
                            </summary>
                            <p class="text-xs text-[#5E544C] leading-relaxed mt-3 pt-3 border-t border-[#F5F2EB]" x-text="faq.jawab"></p>
                        </details>
                    </template>

                    <div x-show="faqTersaring.length === 0" style="display:none;" class="bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-8 text-center text-xs text-[#786E65]">
                        Topik pencarian tidak ditemukan di daftar FAQ. Silakan kirim pertanyaan melalui formulir di samping.
                    </div>
                </div>

                <!-- Slow Bar Quote & Direct Support -->
                <div class="bg-[#221812] text-[#FAF7F2] rounded-3xl p-6 sm:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-[#D5B588]">Barista Concierge</span>
                        <h3 class="font-bold text-base text-white">Butuh Panduan Personal?</h3>
                        <p class="text-xs text-[#D8CFC6]">WhatsApp resmi +62 821-2494-0012 siap merespons pukul 13.00 – 23.00 WIB.</p>
                    </div>
                    <a href="https://wa.me/6282124940012" target="_blank" rel="noopener" class="rounded-full bg-[#8C5A3C] hover:bg-[#A67C52] text-white px-5 py-2.5 text-xs font-bold transition shrink-0 text-center">
                        Chat WhatsApp &nearr;
                    </a>
                </div>
            </div>

            <!-- Right Ticket Submission Form (5 cols) -->
            <div class="lg:col-span-5 bg-white rounded-3xl border border-[#EFEAE2] p-6 sm:p-8 shadow-[0_6px_28px_rgba(29,21,16,0.04)] space-y-5">
                <div>
                    <h2 class="font-serif text-xl font-bold text-[#1F1A16]">Kirim Tiket Bantuan</h2>
                    <p class="text-xs text-[#786E65] mt-1">Pertanyaan Anda akan langsung dicatat tim layanan pelanggan kami dengan nomor tiket pelacakan resmi.</p>
                </div>

                @if(session('sukses'))
                    <div
                        x-data="{ show: true }"
                        x-init="setTimeout(() => show = false, 4500)"
                        x-show="show"
                        x-transition:leave="transition ease-in duration-400 transform"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 -translate-y-2"
                        class="relative overflow-hidden rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs text-emerald-800 font-semibold flex items-center justify-between gap-2 shadow-sm"
                    >
                        <span>{{ session('sukses') }}</span>
                        <button type="button" @click="show = false" class="text-emerald-800 hover:text-emerald-950 p-1">✕</button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs text-rose-800 space-y-1">
                        @foreach($errors->all() as $err)
                            <p>&bull; {{ $err }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('pelanggan.bantuan.kirim') }}" class="space-y-3.5 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-[#1F1A16] mb-1">Nama Pengirim</label>
                        <input type="text" name="nama_pengirim" value="{{ old('nama_pengirim', auth()->user()?->nama) }}" required placeholder="Nama Lengkap" class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/60 focus:bg-white px-3.5 py-2.5 focus:border-[#8C5A3C] focus:outline-none">
                    </div>

                    <div>
                        <label class="block font-bold text-[#1F1A16] mb-1">Alamat Email</label>
                        <input type="email" name="email_pengirim" value="{{ old('email_pengirim', auth()->user()?->email) }}" required placeholder="nama@email.com" class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/60 focus:bg-white px-3.5 py-2.5 focus:border-[#8C5A3C] focus:outline-none">
                    </div>

                    <div>
                        <label class="block font-bold text-[#1F1A16] mb-1">Kategori Topik</label>
                        <select name="kategori" required class="w-full rounded-xl border border-[#EFEAE2] bg-white px-3.5 py-2.5 font-semibold focus:border-[#8C5A3C] focus:outline-none">
                            @foreach(['Kendala Pesanan', 'Pembayaran & Refund', 'Poin & Voucher Member', 'Reservasi & Acara', 'Kemitraan Roastery'] as $kat)
                                <option value="{{ $kat }}" @selected(old('kategori') === $kat)>{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-[#1F1A16] mb-1">Subjek Pesan</label>
                        <input type="text" name="subjek" value="{{ old('subjek') }}" required placeholder="Ringkasan kendala atau pertanyaan Anda" class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/60 focus:bg-white px-3.5 py-2.5 focus:border-[#8C5A3C] focus:outline-none">
                    </div>

                    <div>
                        <label class="block font-bold text-[#1F1A16] mb-1">Detail Pesan</label>
                        <textarea name="pesan" rows="4" required placeholder="Tuliskan detail pertanyaan, kode pesanan (#SMB-...), atau kebutuhan Anda..." class="w-full rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/60 focus:bg-white px-3.5 py-2.5 focus:border-[#8C5A3C] focus:outline-none">{{ old('pesan') }}</textarea>
                    </div>

                    <button type="submit" class="w-full rounded-full bg-[#221812] hover:bg-[#8C5A3C] text-white py-3 text-xs font-bold uppercase tracking-wider transition shadow">
                        Kirim Tiket Bantuan
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.pelanggan>
