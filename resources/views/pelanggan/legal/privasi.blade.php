<x-layouts.pelanggan>
    <div
        x-data="{
            seksiAktif: 1,
            analitikAktif: localStorage.getItem('sembada_cookie_analytics') !== 'false',
            toggleAnalitik() {
                this.analitikAktif = !this.analitikAktif;
                localStorage.setItem('sembada_cookie_analytics', String(this.analitikAktif));
                $dispatch('toast', {
                    pesan: this.analitikAktif
                        ? 'Cookies Analitik & Preferensi diaktifkan.'
                        : 'Cookies Analitik & Preferensi dinonaktifkan.',
                    tipe: 'info'
                });
            }
        }"
        class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-10 sm:py-12 space-y-10"
    >
        <!-- Header & Meta (Matches Kebijakan_Privasi.pdf) -->
        <header class="space-y-4 max-w-4xl">
            <nav class="flex items-center gap-2 text-xs text-[#786E65]">
                <a href="{{ route('beranda') }}" class="hover:text-[#1F1A16] transition">Beranda</a>
                <span>&rsaquo;</span>
                <span class="text-[#1F1A16] font-semibold">Kebijakan Privasi</span>
            </nav>

            <span class="inline-block px-3 py-1 rounded-full bg-[#EFEAE2]/80 border border-[#DFD5C8] text-[#8C5A3C] text-[10px] font-bold uppercase tracking-wider">
                Privasi Anda Prioritas Kami
            </span>

            <h1 class="font-serif text-3xl sm:text-5xl font-bold text-[#1F1A16] leading-tight tracking-tight">
                Kebijakan Privasi Tamu &amp; Pelanggan Sembada
            </h1>

            <!-- Meta Strip -->
            <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-[11px] font-medium text-[#786E65]">
                <span>Pembaruan Terakhir: 14 Februari 2026</span>
                <span class="text-[#DCD5CC]">&bull;</span>
                <span>Tunduk pada UU No. 27/2022 (UU PDP Republik Indonesia)</span>
                <span class="text-[#DCD5CC]">&bull;</span>
                <span>Waktu Baca: &plusmn; 6 Menit</span>
            </div>

            <p class="text-xs sm:text-sm text-[#4A423B] leading-relaxed border-b border-[#EFEAE2] pb-6">
                Di <strong class="font-bold text-[#1F1A16]">SEMBADA Caffe &amp; Eatery</strong>, kami percaya bahwa secangkir kopi istimewa disajikan dengan rasa percaya dan ketulusan. Dedikasi tersebut kami perluas hingga ke cara kami memperlakukan data pribadi Anda. Halaman ini memaparkan secara transparan bagaimana data dihimpun, dirawat, dan dilindungi selama Anda menikmati pengalaman di gerai maupun kanal digital kami.
            </p>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Sticky Left Sidebar -->
            <aside class="lg:col-span-4 lg:sticky lg:top-24 space-y-5">
                <div class="bg-white rounded-2xl border border-[#EFEAE2] p-5 shadow-[0_4px_20px_rgba(29,21,16,0.03)] space-y-3">
                    <h2 class="text-xs font-bold text-[#1F1A16] pb-2 border-b border-[#F5F2EB]">Daftar Pembahasan</h2>

                    <nav class="space-y-1 text-xs font-medium">
                        @foreach([
                            [1, '01', 'Informasi yang Kami Kumpulkan'],
                            [2, '02', 'Cara Kami Menggunakan Data'],
                            [3, '03', 'Perlindungan & Keamanan Informasi'],
                            [4, '04', 'Penggunaan Cookies & Pelacak'],
                            [5, '05', 'Pembagian Data Pihak Ketiga'],
                            [6, '06', 'Hak Kendali Data Pribadi Anda'],
                            [7, '07', 'Pembaruan & Kontak DPO'],
                        ] as [$idx, $kode, $judul])
                            <a
                                href="#priv-{{ $idx }}"
                                @click="seksiAktif = {{ $idx }}"
                                :class="seksiAktif === {{ $idx }} ? 'bg-[#FAF7F2] text-[#1F1A16] font-bold border border-[#EFEAE2]' : 'text-[#5E544C] hover:bg-[#FAF7F2] hover:text-[#1F1A16]'"
                                class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition"
                            >
                                <span
                                    :class="seksiAktif === {{ $idx }} ? 'bg-[#8C5A3C] text-white' : 'bg-[#221812] text-white'"
                                    class="w-6 h-5 rounded-md flex items-center justify-center text-[10px] font-bold shrink-0"
                                >{{ $kode }}</span>
                                <span class="truncate">{{ $judul }}</span>
                            </a>
                        @endforeach
                    </nav>
                </div>

                <!-- Dark Commitment Box -->
                <div class="bg-[#221812] text-[#FAF7F2] rounded-2xl p-6 space-y-3 shadow-md">
                    <h3 class="text-xs font-bold text-white">Komitmen Kerahasiaan</h3>
                    <p class="text-[11px] text-[#D8CFC6] leading-relaxed">
                        Data seduhan dan informasi kartu Anda tidak pernah kami perdagangkan ke platform periklanan pihak ketiga mana pun.
                    </p>
                    <a href="#priv-7" @click="seksiAktif = 7" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#8C5A3C] hover:bg-[#A66E4C] text-white text-[11px] font-bold transition">
                        <span>Hubungi Tim Data Perlindungan</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </aside>

            <!-- Right Detailed Content Sections -->
            <div class="lg:col-span-8 space-y-6">
                <!-- 01 -->
                <section id="priv-1" class="bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-8 shadow-[0_4px_20px_rgba(29,21,16,0.03)] space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-lg bg-[#F5EBE1] text-[#8C5A3C] font-bold text-xs flex items-center justify-center shrink-0">1</span>
                        <h2 class="font-serif text-xl font-bold text-[#1F1A16]">Informasi yang Kami Kumpulkan</h2>
                    </div>
                    <p class="text-xs text-[#4A423B] leading-relaxed">
                        Untuk menyajikan pengalaman roastery yang konsisten dan personal, kami mengumpulkan jenis informasi tertentu saat Anda mengunjungi gerai fisik kami, menggunakan aplikasi pemesanan meja, mendaftar keanggotaan Sembada Member Club, maupun berbelanja biji kopi sangrai via website:
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 pt-1">
                        <div class="rounded-xl bg-[#FAF7F2] border border-[#EFEAE2] p-4 space-y-1.5">
                            <h3 class="text-xs font-bold text-[#1F1A16]">Identitas &amp; Kontak</h3>
                            <p class="text-[11px] text-[#786E65] leading-relaxed">Nama lengkap, alamat surel, nomor ponsel WhatsApp untuk konfirmasi pesanan meja, dan alamat kirim beans.</p>
                        </div>
                        <div class="rounded-xl bg-[#FAF7F2] border border-[#EFEAE2] p-4 space-y-1.5">
                            <h3 class="text-xs font-bold text-[#1F1A16]">Preferensi Seduhan</h3>
                            <p class="text-[11px] text-[#786E65] leading-relaxed">Profil sangrai favorit (Light, Medium, Omni), preferensi tingkat kemanisan, susu oat/almond, serta riwayat manual brew.</p>
                        </div>
                        <div class="rounded-xl bg-[#FAF7F2] border border-[#EFEAE2] p-4 space-y-1.5">
                            <h3 class="text-xs font-bold text-[#1F1A16]">Riwayat Transaksi</h3>
                            <p class="text-[11px] text-[#786E65] leading-relaxed">Detail nota pembayaran digital, tanggal kunjungan gerai, nomor meja pesanan QR, dan perolehan poin loyalitas Sembada.</p>
                        </div>
                    </div>
                </section>

                <!-- 02 -->
                <section id="priv-2" class="bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-8 shadow-[0_4px_20px_rgba(29,21,16,0.03)] space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-lg bg-[#F5EBE1] text-[#8C5A3C] font-bold text-xs flex items-center justify-center shrink-0">2</span>
                        <h2 class="font-serif text-xl font-bold text-[#1F1A16]">Cara Kami Menggunakan Data Anda</h2>
                    </div>
                    <p class="text-xs text-[#4A423B] leading-relaxed">
                        Kami memproses data pelanggan semata-mata demi efisiensi operasional dan perbaikan kualitas layanan roastery kami:
                    </p>
                    <ul class="space-y-2.5 text-xs text-[#4A423B]">
                        @foreach([
                            ['Personalisasi Rasa & Roastery', 'Menyarankan lot panen micro-lot musiman (seperti Gayo Wine atau Java Preanger Natural) yang selaras dengan riwayat seduhan Anda.'],
                            ['Akumulasi Poin Keanggotaan', 'Mencatat stamp dan Sembada Beans Poin setiap Anda memesan langsung di gerai maupun platform daring untuk ditukar voucher gratis.'],
                            ['Logistik Roastery-to-Door', 'Memverifikasi ketepatan waktu pengiriman pesanan Delivery dalam radius Jabodetabek dengan kondisi penyajian terjaga.'],
                            ['Layanan Reservasi & Acara Cupping', 'Memberitahukan konfirmasi meja jam sibuk dan jadwal kelas publik seduh manual mingguan kami.'],
                        ] as [$judulPoin, $isiPoin])
                            <li class="flex items-start gap-2.5">
                                <span class="w-4 h-4 rounded-full bg-[#221812] text-white flex items-center justify-center shrink-0 mt-0.5 text-[9px] font-bold">&#10003;</span>
                                <span><strong class="font-bold text-[#1F1A16]">{{ $judulPoin }}:</strong> {{ $isiPoin }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <blockquote class="rounded-r-xl border-l-4 border-[#8C5A3C] bg-[#FAF7F2] p-4 space-y-1.5">
                        <p class="font-serif italic text-xs sm:text-sm text-[#1F1A16] leading-relaxed">
                            "Data preferensi bukanlah komoditas digital; itu adalah dialog hangat antara barista roaster kami dengan selera pribadi Anda."
                        </p>
                        <footer class="text-[11px] font-semibold text-[#786E65]">&mdash; Tim Roaster &amp; Manajemen Layanan Sembada</footer>
                    </blockquote>
                </section>

                <!-- 03 -->
                <section id="priv-3" class="bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-8 shadow-[0_4px_20px_rgba(29,21,16,0.03)] space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-lg bg-[#F5EBE1] text-[#8C5A3C] font-bold text-xs flex items-center justify-center shrink-0">3</span>
                        <h2 class="font-serif text-xl font-bold text-[#1F1A16]">Perlindungan &amp; Keamanan Informasi</h2>
                    </div>
                    <p class="text-xs text-[#4A423B] leading-relaxed">
                        SEMBADA Caffe &amp; Eatery menerapkan sistem pengamanan berstandar industri perbankan modern demi memastikan data Anda bebas dari akses tidak sah, pengubahan, ataupun kebocoran informasi:
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div class="rounded-xl bg-[#FAF7F2] border border-[#EFEAE2] p-4 space-y-1.5">
                            <h3 class="text-[#1F1A16] font-bold text-xs">Enkripsi End-to-End &amp; Argon2id</h3>
                            <p class="text-[11px] text-[#786E65] leading-relaxed">Setiap kata sandi di-hash dengan Argon2id serta transmisi pembayaran QRIS dan profil diproteksi SSL/TLS 256-bit.</p>
                        </div>
                        <div class="rounded-xl bg-[#FAF7F2] border border-[#EFEAE2] p-4 space-y-1.5">
                            <h3 class="text-[#1F1A16] font-bold text-xs">Kepatuhan UU PDP No. 27/2022</h3>
                            <p class="text-[11px] text-[#786E65] leading-relaxed">Kami menerapkan kebijakan retensi terstruktur, audit log aktivitas akun, dan hak penghapusan berkala bagi akun non-aktif.</p>
                        </div>
                    </div>
                </section>

                <!-- 04 -->
                <section id="priv-4" class="bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-8 shadow-[0_4px_20px_rgba(29,21,16,0.03)] space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-lg bg-[#F5EBE1] text-[#8C5A3C] font-bold text-xs flex items-center justify-center shrink-0">4</span>
                        <h2 class="font-serif text-xl font-bold text-[#1F1A16]">Penggunaan Cookies &amp; Teknologi Pelacak</h2>
                    </div>
                    <p class="text-xs text-[#4A423B] leading-relaxed">
                        Kami menggunakan cookies berukuran kecil pada peramban Anda untuk mengoptimalkan keutuhan sesi keranjang serta keamanan CSRF. Kategori cookies yang kami terapkan meliputi:
                    </p>
                    <div class="space-y-2.5 text-xs">
                        <div class="rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/60 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <h3 class="font-bold text-[#1F1A16]">Cookies Esensial (Wajib)</h3>
                                <p class="text-[11px] text-[#786E65] mt-0.5">Diperlukan agar keranjang belanja dan sesi login akun Anda tetap tersimpan aman saat berpindah halaman.</p>
                            </div>
                            <span class="px-3 py-1 rounded-lg bg-[#221812] text-white text-[10px] font-bold shrink-0 text-center">Diaktifkan Otomatis</span>
                        </div>
                        <div class="rounded-xl border border-[#EFEAE2] bg-[#FAF7F2]/60 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <h3 class="font-bold text-[#1F1A16]">Cookies Analitik &amp; Preferensi</h3>
                                <p class="text-[11px] text-[#786E65] mt-0.5">Membantu kami memahami menu favorit atau artikel cerita kebun yang paling digemari pengunjung.</p>
                            </div>
                            <button
                                type="button"
                                @click="toggleAnalitik()"
                                :class="analitikAktif ? 'bg-emerald-100 text-emerald-800 border-emerald-200' : 'bg-[#EFEAE2] text-[#5E544C] border-[#DFD5C8]'"
                                class="px-3 py-1.5 rounded-lg border text-[10px] font-bold shrink-0 transition cursor-pointer"
                            >
                                <span x-text="analitikAktif ? 'Aktif (Klik untuk Nonaktifkan)' : 'Dinonaktifkan'"></span>
                            </button>
                        </div>
                    </div>
                </section>

                <!-- 05 -->
                <section id="priv-5" class="bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-8 shadow-[0_4px_20px_rgba(29,21,16,0.03)] space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-lg bg-[#F5EBE1] text-[#8C5A3C] font-bold text-xs flex items-center justify-center shrink-0">5</span>
                        <h2 class="font-serif text-xl font-bold text-[#1F1A16]">Pembagian Data kepada Pihak Ketiga</h2>
                    </div>
                    <p class="text-xs text-[#4A423B] leading-relaxed">
                        Sembada Caffe &amp; Eatery tidak pernah memperjualbelikan, menyewakan, atau menukar data pribadi Anda dengan pihak luar. Pembagian data hanya terjadi secara terbatas dalam koridor berikut:
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div class="rounded-xl bg-[#FAF7F2] border border-[#EFEAE2] p-4 space-y-1.5">
                            <h3 class="font-bold text-xs text-[#1F1A16]">Mitra Logistik Terpercaya</h3>
                            <p class="text-[11px] text-[#786E65] leading-relaxed">Informasi nama penerima, kontak, dan alamat diteruskan kepada kurir pengantaran untuk menyelesaikan pesanan Delivery Anda.</p>
                        </div>
                        <div class="rounded-xl bg-[#FAF7F2] border border-[#EFEAE2] p-4 space-y-1.5">
                            <h3 class="font-bold text-xs text-[#1F1A16]">Payment Gateway Berizin OJK</h3>
                            <p class="text-[11px] text-[#786E65] leading-relaxed">Transaksi QRIS &amp; kartu diproses menggunakan agregator berlisensi &amp; sistem tokenisasi. Kami tidak pernah menyimpan digit CVV kartu.</p>
                        </div>
                    </div>
                </section>

                <!-- 06 -->
                <section id="priv-6" class="bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-8 shadow-[0_4px_20px_rgba(29,21,16,0.03)] space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-lg bg-[#F5EBE1] text-[#8C5A3C] font-bold text-xs flex items-center justify-center shrink-0">6</span>
                        <h2 class="font-serif text-xl font-bold text-[#1F1A16]">Hak Kendali Data Pribadi Anda</h2>
                    </div>
                    <p class="text-xs text-[#4A423B] leading-relaxed">
                        Sebagai subjek data berdaulat sesuai UU PDP No. 27/2022, Anda memiliki kendali penuh atas informasi yang tersimpan di sistem kami:
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 text-center">
                        <a href="{{ auth()->check() ? route('akun.profil') : route('masuk') }}" class="rounded-xl bg-[#FAF7F2] hover:bg-[#F5EBE1]/70 border border-[#EFEAE2] p-4 space-y-1.5 transition block">
                            <h3 class="text-xs font-bold text-[#1F1A16]">Hak Koreksi</h3>
                            <p class="text-[11px] text-[#786E65] leading-relaxed">Perbarui nomor WhatsApp, alamat rumah, atau preferensi seduh melalui dasbor profil.</p>
                        </a>
                        <a href="{{ auth()->check() ? route('akun.keamanan') : route('pelanggan.bantuan') }}" class="rounded-xl bg-[#FAF7F2] hover:bg-[#F5EBE1]/70 border border-[#EFEAE2] p-4 space-y-1.5 transition block">
                            <h3 class="text-xs font-bold text-[#1F1A16]">Hak Hapus (Erasure)</h3>
                            <p class="text-[11px] text-[#786E65] leading-relaxed">Deaktivasi dan tutup akun keanggotaan loyalti kapan pun melalui menu Keamanan.</p>
                        </a>
                        <a href="{{ auth()->check() ? route('akun.notifikasi') : route('pelanggan.bantuan') }}" class="rounded-xl bg-[#FAF7F2] hover:bg-[#F5EBE1]/70 border border-[#EFEAE2] p-4 space-y-1.5 transition block">
                            <h3 class="text-xs font-bold text-[#1F1A16]">Hak Opt-Out</h3>
                            <p class="text-[11px] text-[#786E65] leading-relaxed">Atur preferensi buletin warta biji sangrai atau notifikasi promosi kapan saja.</p>
                        </a>
                    </div>
                </section>

                <!-- 07: Pembaruan & DPO Contact Box -->
                <section id="priv-7" class="bg-white rounded-2xl border border-[#EFEAE2] p-6 sm:p-8 shadow-[0_4px_20px_rgba(29,21,16,0.03)] space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-lg bg-[#F5EBE1] text-[#8C5A3C] font-bold text-xs flex items-center justify-center shrink-0">7</span>
                        <h2 class="font-serif text-xl font-bold text-[#1F1A16]">Pembaruan Kebijakan &amp; Narahubung Perlindungan Data</h2>
                    </div>
                    <p class="text-xs text-[#4A423B] leading-relaxed">
                        Kebijakan ini dapat kami sesuaikan dari waktu ke waktu mengikuti perkembangan regulasi digital Indonesia maupun inovasi layanan sajian kami. Perubahan signifikan akan diumumkan melalui beranda situs atau surat elektronik resmi.
                    </p>

                    <div class="rounded-2xl bg-[#FAF7F2] border border-[#E6D5C5] p-5 sm:p-6 space-y-4">
                        <div>
                            <span class="text-[9.5px] font-bold uppercase tracking-widest text-[#8C5A3C] block">Office of Data Protection</span>
                            <h3 class="font-serif text-base font-bold text-[#1F1A16] mt-0.5">Petugas Perlindungan Data Pribadi (DPO) Sembada</h3>
                        </div>

                        <p class="text-xs text-[#5E544C] leading-relaxed">
                            Bila Anda memiliki pertanyaan, keberatan, atau ingin meminta salinan portabilitas data yang kami kelola, silakan hubungi tim kepatuhan data kami melalui kanal resmi berikut:
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                            <div class="rounded-xl bg-white border border-[#EFEAE2] p-3.5">
                                <span class="text-[10px] text-[#786E65] block">Surat Elektronik</span>
                                <a href="mailto:privasi@kopisembada.com" class="font-bold text-[#1F1A16] hover:text-[#8C5A3C] transition mt-0.5 block">privasi@kopisembada.com</a>
                            </div>
                            <div class="rounded-xl bg-white border border-[#EFEAE2] p-3.5">
                                <span class="text-[10px] text-[#786E65] block">WhatsApp Hotline Resmi</span>
                                <a href="https://wa.me/6282124940012" target="_blank" rel="noopener" class="font-bold text-[#1F1A16] hover:text-[#8C5A3C] transition mt-0.5 block">+62 821-2494-0012</a>
                            </div>
                            <div class="rounded-xl bg-white border border-[#EFEAE2] p-3.5">
                                <span class="text-[10px] text-[#786E65] block">Kedai &amp; Roastery Pusat</span>
                                <span class="font-bold text-[#1F1A16] mt-0.5 block">Kramat Jati, Jakarta Timur</span>
                            </div>
                        </div>

                        <p class="text-[10.5px] text-[#786E65]">
                            Jam Operasional DPO: Senin &ndash; Jumat, 09.00 &ndash; 17.00 WIB (Waktu respons maksimal 2 x 24 jam kerja).
                        </p>
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-layouts.pelanggan>