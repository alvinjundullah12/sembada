<x-layouts.pelanggan>
    <div
        x-data="{
            babAktif: 'bab-1',
            init() {
                const sections = Array.from(this.$el.querySelectorAll('section[data-bab]'));
                if (!sections.length || typeof IntersectionObserver === 'undefined') return;
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            this.babAktif = entry.target.getAttribute('data-bab');
                        }
                    });
                }, { rootMargin: '-20% 0px -65% 0px', threshold: 0 });
                sections.forEach((sec) => observer.observe(sec));
            }
        }"
        class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-10 sm:py-12 space-y-10"
    >
        <!-- Breadcrumb & Editorial Header -->
        <div class="space-y-4 max-w-3xl">
            <nav class="flex items-center gap-2 text-xs text-[#786E65]">
                <a href="{{ route('beranda') }}" class="hover:text-[#1F1A16] transition">Beranda</a>
                <span>&rsaquo;</span>
                <span class="text-[#1F1A16] font-semibold">Syarat &amp; Ketentuan</span>
            </nav>

            <span class="inline-block px-3.5 py-1.5 rounded-full bg-[#EFE5D8] border border-[#E6D5C5] text-[#78533B] text-[10px] font-bold uppercase tracking-[0.14em]">
                Dokumen Legal &amp; Transparansi Pelanggan
            </span>

            <h1 class="font-serif text-3xl sm:text-5xl font-bold text-[#1F1A16] leading-tight">
                Syarat &amp; Ketentuan Layanan Sembada
            </h1>

            <p class="text-xs sm:text-sm text-[#5E544C] leading-relaxed">
                Komitmen kami menghadirkan transparansi penuh dalam setiap tegukan kopi artisanal, santapan mindful eatery, serta kenyamanan pengalaman reservasi slow bar Anda.
            </p>

            <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-[#786E65] pt-1">
                <span>Berlaku per <strong class="text-[#1F1A16]">15 Mei 2026</strong></span>
                <span class="text-[#DCD5CC]">&bull;</span>
                <span>Versi Dokumen: <strong class="text-[#1F1A16]">v2.4 (Terbitan Roastery Utama)</strong></span>
                <span class="text-[#DCD5CC]">&bull;</span>
                <span>Waktu Baca: <strong class="text-[#1F1A16]">~7 Menit</strong></span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left Sticky Sidebar: Scroll-Spy Table of Contents + Etika Slow Living -->
            <aside class="lg:col-span-4 lg:sticky lg:top-24 space-y-5">
                <div class="bg-white rounded-2xl border border-[#EFEAE2] p-5 shadow-[0_4px_20px_rgba(31,20,14,0.03)] space-y-3">
                    <div class="flex items-center justify-between border-b border-[#F5F2EB] pb-2.5">
                        <h2 class="text-xs font-extrabold text-[#1F1A16]">Daftar Bab &amp; Klausul</h2>
                        <span class="px-2 py-0.5 rounded-full bg-[#FAF7F2] border border-[#EFEAE2] text-[10px] font-bold text-[#786E65]">7 Bab</span>
                    </div>

                    <nav class="space-y-1 text-xs">
                        @foreach([
                            ['id' => 'bab-1', 'no' => '01', 'judul' => 'Ketentuan Umum & Penerimaan'],
                            ['id' => 'bab-2', 'no' => '02', 'judul' => 'Akun Member & Keanggotaan Poin'],
                            ['id' => 'bab-3', 'no' => '03', 'judul' => 'Pemesanan Menu & Biji Kopi Sangrai'],
                            ['id' => 'bab-4', 'no' => '04', 'judul' => 'Kebijakan Reservasi Meja Slow Bar'],
                            ['id' => 'bab-5', 'no' => '05', 'judul' => 'Penggunaan Voucher & Promosi'],
                            ['id' => 'bab-6', 'no' => '06', 'judul' => 'Hak Kekayaan Intelektual & Konten'],
                            ['id' => 'bab-7', 'no' => '07', 'judul' => 'Batasan Tanggung Jawab & Sengketa'],
                        ] as $item)
                            <a
                                href="#{{ $item['id'] }}"
                                @click="babAktif = '{{ $item['id'] }}'"
                                :class="babAktif === '{{ $item['id'] }}'
                                    ? 'bg-[#FAF5EF] text-[#78533B] font-bold border-l-2 border-[#8C5A3C]'
                                    : 'text-[#5E544C] hover:bg-[#FAF7F2] hover:text-[#1F1A16] border-l-2 border-transparent'"
                                class="flex items-start gap-2.5 px-3 py-2 rounded-r-xl transition"
                            >
                                <span class="font-mono text-[11px] font-bold opacity-75 shrink-0 pt-0.5">{{ $item['no'] }}</span>
                                <span class="leading-snug">{{ $item['judul'] }}</span>
                            </a>
                        @endforeach
                    </nav>
                </div>

                <!-- Etika Slow Living Card -->
                <div class="bg-[#221812] text-[#FAF7F2] rounded-2xl p-5 sm:p-6 space-y-2.5 shadow-lg">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#D5B588]">Etika Slow Living</h3>
                    <p class="text-[11px] text-[#D8CFC6] leading-relaxed">
                        Kami menyeduh tiap sajian dengan metode manual pour-over dan espresso double-shot terkalibrasi presisi. Harap memberi waktu barista 8&ndash;12 menit per batch seduhan.
                    </p>
                </div>
            </aside>

            <!-- Right Legal Content -->
            <div class="lg:col-span-8 space-y-6">
                <!-- Komitmen Roaster Intro Card -->
                <div class="bg-[#F9F5EE] rounded-2xl border border-[#EAE0D2] p-6 sm:p-8 space-y-3 shadow-[0_4px_16px_rgba(31,20,14,0.02)]">
                    <h2 class="font-serif text-xl font-bold text-[#1F1A16]">Komitmen Roaster</h2>
                    <p class="text-xs sm:text-sm text-[#4A423B] leading-relaxed">
                        Selamat datang di SEMBADA Caffe &amp; Eatery (<strong class="text-[#1F1A16]">"Sembada"</strong>, <strong class="text-[#1F1A16]">"kami"</strong>, atau <strong class="text-[#1F1A16]">"roastery"</strong>). Ketentuan ini mengatur hak dan kewajiban hukum Anda saat menjelajahi web kami, memesan biji kopi sangrai fresh (<span class="italic">single origin &amp; house blend</span>), memanfaatkan layanan slow bar dine-in, serta bertransaksi produk kurasi eatery kami.
                    </p>
                    <div class="pt-3 border-t border-[#E6DDD0] flex flex-wrap items-center justify-between gap-2 text-[11px] text-[#6B6158]">
                        <span class="font-medium">Dengan mengakses platform atau mengunjungi gerai kami, Anda menyatakan sepakat atas klausul ini.</span>
                        <a href="{{ route('pelanggan.privasi') }}" class="font-bold text-[#78533B] hover:underline shrink-0">Kebijakan Privasi &rarr;</a>
                    </div>
                </div>

                <!-- BAB 01 -->
                <section id="bab-1" data-bab="bab-1" class="scroll-mt-24 bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-8 space-y-3.5 shadow-[0_4px_20px_rgba(31,20,14,0.025)]">
                    <div class="flex items-center gap-3">
                        <span class="px-2.5 py-1 rounded-md bg-[#EFE5D8] text-[#78533B] font-mono text-[10px] font-extrabold uppercase tracking-wider">BAB 01</span>
                        <h2 class="font-serif text-xl font-bold text-[#1F1A16]">Ketentuan Umum &amp; Penerimaan</h2>
                    </div>
                    <div class="text-xs sm:text-[13px] text-[#4A423B] leading-relaxed space-y-3">
                        <p>1.1. Perjanjian Pengguna ini mengikat secara sah antara Anda sebagai pelanggan perorangan maupun perwakilan badan usaha dengan manajemen <strong class="text-[#1F1A16]">PT Sembada Kopi Nusantara</strong>.</p>
                        <p>1.2. Layanan kami ditujukan untuk pengguna berusia minimal <strong class="text-[#1F1A16]">17 tahun</strong> atau yang telah memiliki kecakapan bertransaksi elektronik sesuai regulasi Undang-Undang ITE Republik Indonesia. Seluruh harga ditampilkan dalam mata uang Rupiah (IDR) dengan batas pembayaran transaksi digital maksimal 15 menit setelah pesanan dibuat.</p>
                        <p>1.3. Kami berhak memperbarui klausul syarat dan ketentuan secara berkala untuk menyesuaikan inovasi teknologi seduh, ketersediaan hasil panen kebun kopi mitra kami di Gayo, Kintamani, dan Toraja, serta penyesuaian regulasi pangan nasional.</p>
                    </div>
                </section>

                <!-- BAB 02 -->
                <section id="bab-2" data-bab="bab-2" class="scroll-mt-24 bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-8 space-y-4 shadow-[0_4px_20px_rgba(31,20,14,0.025)]">
                    <div class="flex items-center gap-3">
                        <span class="px-2.5 py-1 rounded-md bg-[#EFE5D8] text-[#78533B] font-mono text-[10px] font-extrabold uppercase tracking-wider">BAB 02</span>
                        <h2 class="font-serif text-xl font-bold text-[#1F1A16]">Akun Member &amp; Keanggotaan Poin</h2>
                    </div>
                    <div class="text-xs sm:text-[13px] text-[#4A423B] leading-relaxed space-y-3">
                        <p>2.1. Pendaftaran akun member Sembada Club dapat dilakukan melalui portal online atau dibantu oleh barista di kasir roastery dengan mencantumkan nomor ponsel dan alamat email aktif.</p>
                        <p>2.2. Setiap pembelanjaan senilai <strong class="text-[#1F1A16]">Rp10.000,-</strong> (sepuluh ribu rupiah) pada gerai fisik atau website berhak memperoleh <strong class="text-[#1F1A16]">1 (satu) Sembada Bean Point</strong> saat pesanan berstatus Selesai. Poin tidak dapat diuangkan atau dipindahtangankan ke pengguna lain.</p>
                    </div>

                    <div class="rounded-xl bg-[#FAF7F2] border border-[#EAE0D2] p-5 space-y-2.5">
                        <h3 class="text-xs font-extrabold text-[#1F1A16]">Masa Berlaku &amp; Ketentuan Penukaran Sembada Rewards</h3>
                        <ul class="space-y-1.5 text-xs text-[#5E544C] list-disc pl-5">
                            <li>Poin reward terakumulasi aktif selama <strong class="text-[#1F1A16]">12 (dua belas) bulan kalender</strong> sejak tanggal transaksi terakhir dicatatkan.</li>
                            <li>Penukaran poin dapat dilakukan untuk menu seasonal pour-over, merchandise roastery (tumbler, totebag kanvas), atau voucher diskon potongan belanja.</li>
                            <li>Voucher yang telah ditukar melalui sistem memiliki masa kedaluwarsa <strong class="text-[#1F1A16]">30 hari kalender</strong> sejak tanggal cetak/klaim dan tidak dapat diperpanjang kembali.</li>
                        </ul>
                    </div>
                </section>

                <!-- BAB 03 -->
                <section id="bab-3" data-bab="bab-3" class="scroll-mt-24 bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-8 space-y-4 shadow-[0_4px_20px_rgba(31,20,14,0.025)]">
                    <div class="flex items-center gap-3">
                        <span class="px-2.5 py-1 rounded-md bg-[#EFE5D8] text-[#78533B] font-mono text-[10px] font-extrabold uppercase tracking-wider">BAB 03</span>
                        <h2 class="font-serif text-xl font-bold text-[#1F1A16]">Pemesanan Menu &amp; Biji Kopi Sangrai</h2>
                    </div>
                    <p class="text-xs sm:text-[13px] text-[#4A423B] leading-relaxed">
                        3.1. Seluruh pemesanan produk kemasan beans (whole beans atau pilihan giling: <span class="italic">Coarse, Medium, Fine</span>) diproses berdasarkan batch sangrai harian mikrolot di roastery kami.
                    </p>

                    <!-- Signature Dark Highlight Box -->
                    <div class="bg-[#221812] text-[#FAF7F2] rounded-2xl p-5 sm:p-6 space-y-3 shadow-md">
                        <h3 class="text-xs sm:text-sm font-extrabold text-white">Garansi Roast Date Fresh: Maksimal 14 Hari</h3>
                        <p class="text-xs text-[#D8CFC6] leading-relaxed">
                            Kami menjamin bahwa setiap kemasan biji kopi yang dikirimkan kepada Anda memiliki tanggal sangrai (<strong class="text-white">Roast Date</strong>) maksimal 14 hari sebelum waktu pengiriman. Hal ini untuk memastikan proses resting gas CO2 berada di kurva puncak kenikmatan aromatik dan ekstraksi optimal (<strong class="text-white">Peak Flavor Window</strong>).
                        </p>
                        <div class="pt-2.5 border-t border-white/10 flex flex-wrap gap-x-5 gap-y-1.5 text-[10px] font-mono text-[#C7BBAE]">
                            <span>*Termasuk valve degassing satu arah</span>
                            <span>*Sertifikasi asal muasal lot petani terlacak</span>
                        </div>
                    </div>

                    <div class="text-xs sm:text-[13px] text-[#4A423B] leading-relaxed space-y-3">
                        <p>
                            3.2. <strong class="text-[#1F1A16]">Kebijakan Retur &amp; Pengembalian:</strong> Apabila Anda menerima paket kemasan kopi dengan roast date melampaui 14 hari atau kemasan valve bocor/rusak saat pengiriman kurir logistik, hubungi layanan pelanggan atau ajukan tiket RMA pada halaman <a href="{{ route('akun.riwayat') }}" class="font-bold text-[#78533B] hover:underline">Riwayat Pesanan</a> dalam waktu <strong class="text-[#1F1A16]">2&times;24 jam</strong> sejak paket diterima (serta garansi 2 jam untuk pesanan makanan/minuman kedai). Kami akan mengirimkan paket pengganti baru tanpa biaya tambahan.
                        </p>
                        <p>
                            3.3. Untuk menu makanan segar (<span class="italic">hot kitchen and bakery sourdough</span>), seluruh penyajian dibuat langsung (<span class="italic">made-to-order</span>). Pembatalan pesanan makanan di gerai tidak dapat dilakukan setelah proses masak dimulai oleh tim dapur.
                        </p>
                    </div>
                </section>

                <!-- BAB 04 -->
                <section id="bab-4" data-bab="bab-4" class="scroll-mt-24 bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-8 space-y-4 shadow-[0_4px_20px_rgba(31,20,14,0.025)]">
                    <div class="flex items-center gap-3">
                        <span class="px-2.5 py-1 rounded-md bg-[#EFE5D8] text-[#78533B] font-mono text-[10px] font-extrabold uppercase tracking-wider">BAB 04</span>
                        <h2 class="font-serif text-xl font-bold text-[#1F1A16]">Kebijakan Reservasi Meja Slow Bar</h2>
                    </div>
                    <div class="text-xs sm:text-[13px] text-[#4A423B] leading-relaxed space-y-3">
                        <p>4.1. Meja Slow Bar Sembada dirancang untuk pengalaman <span class="italic">tasting experience</span> langsung bersama head barista, sesi cupping edukatif, dan diskusi varietas kopi specialty.</p>
                        <p>4.2. Reservasi meja dapat dilakukan melalui portal <a href="{{ route('pelanggan.lokasi') }}" class="font-bold text-[#78533B] hover:underline">Lokasi &amp; Reservasi</a> hingga 7 hari sebelumnya, dengan minimum deposit pemesanan apabila dipersyaratkan pada jam sibuk akhir pekan.</p>
                    </div>

                    <div class="rounded-xl bg-[#FAF7F2] border border-[#EAE0D2] p-5 space-y-2">
                        <h3 class="text-xs font-extrabold text-[#1F1A16]">Tenggat Pembatalan &amp; Perubahan Jadwal (Reschedule)</h3>
                        <p class="text-xs text-[#5E544C] leading-relaxed">
                            Pembatalan atau perubahan jam reservasi meja Slow Bar wajib diberitahukan minimal <strong class="text-[#1F1A16]">2 (dua) jam sebelum jadwal</strong> sesi yang dipesan melalui tautan konfirmasi WhatsApp resmi Sembada atau sistem akun online. Pembatalan tepat waktu (&ge; 2 jam) berhak atas pengembalian penuh deposit atau reschedule tanpa biaya. Keterlambatan hadir di atas 15 menit tanpa konfirmasi akan mengakibatkan meja dialihkan ke antrean tamu walk-in.
                        </p>
                    </div>
                </section>

                <!-- BAB 05 -->
                <section id="bab-5" data-bab="bab-5" class="scroll-mt-24 bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-8 space-y-3.5 shadow-[0_4px_20px_rgba(31,20,14,0.025)]">
                    <div class="flex items-center gap-3">
                        <span class="px-2.5 py-1 rounded-md bg-[#EFE5D8] text-[#78533B] font-mono text-[10px] font-extrabold uppercase tracking-wider">BAB 05</span>
                        <h2 class="font-serif text-xl font-bold text-[#1F1A16]">Penggunaan Voucher &amp; Promosi</h2>
                    </div>
                    <div class="text-xs sm:text-[13px] text-[#4A423B] leading-relaxed space-y-3">
                        <p>5.1. Kode voucher promosi, diskon bundling roasting, atau promo hari besar hanya dapat diaplikasikan <strong class="text-[#1F1A16]">1 (satu) kali</strong> per transaksi akun, kecuali dinyatakan lain pada syarat promo terkait.</p>
                        <p>5.2. Kupon diskon tidak dapat digabungkan dengan promo kombo seasonal atau penukaran poin rewards secara bersamaan dalam struk kasir yang sama.</p>
                        <p>5.3. Sembada berhak membatalkan transaksi atau membekukan kupon promosi apabila terindikasi adanya manipulasi sistem, duplikasi akun fiktif, atau penyalahgunaan kupon yang merugikan.</p>
                    </div>
                </section>

                <!-- BAB 06 -->
                <section id="bab-6" data-bab="bab-6" class="scroll-mt-24 bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-8 space-y-3.5 shadow-[0_4px_20px_rgba(31,20,14,0.025)]">
                    <div class="flex items-center gap-3">
                        <span class="px-2.5 py-1 rounded-md bg-[#EFE5D8] text-[#78533B] font-mono text-[10px] font-extrabold uppercase tracking-wider">BAB 06</span>
                        <h2 class="font-serif text-xl font-bold text-[#1F1A16]">Hak Kekayaan Intelektual &amp; Konten</h2>
                    </div>
                    <div class="text-xs sm:text-[13px] text-[#4A423B] leading-relaxed space-y-3">
                        <p>6.1. Semua materi visual, logo tipografi <strong class="text-[#1F1A16]">"SEMBADA Caffe &amp; Eatery"</strong>, kurasi resep house blend (seperti racikan <span class="italic">Sembada Kinship</span> &amp; <span class="italic">Senja Roastery</span>), panduan cupping score, dan infografis kebun petani adalah hak milik intelektual yang dilindungi undang-undang hak cipta.</p>
                        <p>6.2. Dilarang keras mereproduksi, mendistribusikan ulang, atau mengeksploitasi materi komersial Sembada tanpa izin tertulis dari manajemen <strong class="text-[#1F1A16]">PT Sembada Kopi Nusantara</strong>.</p>
                    </div>
                </section>

                <!-- BAB 07 -->
                <section id="bab-7" data-bab="bab-7" class="scroll-mt-24 bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-8 space-y-3.5 shadow-[0_4px_20px_rgba(31,20,14,0.025)]">
                    <div class="flex items-center gap-3">
                        <span class="px-2.5 py-1 rounded-md bg-[#EFE5D8] text-[#78533B] font-mono text-[10px] font-extrabold uppercase tracking-wider">BAB 07</span>
                        <h2 class="font-serif text-xl font-bold text-[#1F1A16]">Batasan Tanggung Jawab &amp; Sengketa</h2>
                    </div>
                    <div class="text-xs sm:text-[13px] text-[#4A423B] leading-relaxed space-y-3">
                        <p>7.1. Sembada berkomitmen mematuhi standar <strong class="text-[#1F1A16]">Good Manufacturing Practice (GMP)</strong> dan sanitasi pangan bersertifikasi dalam setiap batch sangrai dan pengolahan hidangan di dapur kami.</p>
                        <p>7.2. <strong class="text-[#1F1A16]">Alergi Makanan:</strong> Menu kami mencantumkan informasi alergen (seperti susu, kacang almond, gluten). Pelanggan diharapkan menginformasikan preferensi diet atau riwayat alergi kepada barista kami sebelum memesan.</p>
                        <p>7.3. <strong class="text-[#1F1A16]">Penyelesaian Sengketa:</strong> Segala perselisihan yang timbul sehubungan dengan penafsiran atau pelaksanaan syarat dan ketentuan ini diutamakan diselesaikan secara musyawarah mufakat. Apabila kesepakatan tidak tercapai dalam kurun waktu <strong class="text-[#1F1A16]">30 hari kalender</strong>, sengketa akan diselesaikan melalui yurisdiksi Badan Arbitrase Nasional Indonesia (BANI) atau Pengadilan Negeri Jakarta Selatan.</p>
                    </div>
                </section>

                <!-- Bottom Pusat Layanan & Konsultasi Card (Matches Syarat PDF) -->
                <div class="bg-[#F6EFE6] rounded-3xl border border-[#E7DCCB] p-6 sm:p-8 space-y-5 shadow-[0_6px_24px_rgba(31,20,14,0.03)]">
                    <div class="space-y-1.5 max-w-xl">
                        <span class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#8C5A3C]">Pusat Layanan &amp; Konsultasi</span>
                        <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#1F1A16]">Ada Pertanyaan Mengenai Ketentuan Ini?</h2>
                        <p class="text-xs text-[#5E544C] leading-relaxed">
                            Tim kepatuhan legal dan layanan pelanggan roastery kami siap menjawab setiap pertanyaan terkait pesanan kopi, keanggotaan poin, maupun hak privasi data Anda.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="mailto:info@kopisembada.com" class="bg-white rounded-2xl border border-[#EAE0D2] p-4 hover:border-[#8C5A3C] transition space-y-1 group">
                            <p class="text-[11px] font-semibold text-[#786E65]">Email Resmi</p>
                            <p class="text-xs font-extrabold text-[#1F1A16] group-hover:text-[#78533B] transition truncate">info@kopisembada.com</p>
                        </a>

                        <a href="https://wa.me/6282124940012" target="_blank" rel="noopener" class="bg-white rounded-2xl border border-[#EAE0D2] p-4 hover:border-[#8C5A3C] transition space-y-1 group">
                            <p class="text-[11px] font-semibold text-[#786E65]">Hotline WhatsApp</p>
                            <p class="text-xs font-extrabold text-[#1F1A16] group-hover:text-[#78533B] transition">+62 821-2494-0012</p>
                        </a>

                        <a href="{{ route('pelanggan.lokasi') }}" class="bg-white rounded-2xl border border-[#EAE0D2] p-4 hover:border-[#8C5A3C] transition space-y-1 group">
                            <p class="text-[11px] font-semibold text-[#786E65]">Roastery &amp; Eatery</p>
                            <p class="text-xs font-extrabold text-[#1F1A16] group-hover:text-[#78533B] transition">Jakarta, Indonesia</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.pelanggan>
