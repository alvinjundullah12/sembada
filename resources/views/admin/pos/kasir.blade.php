<x-layouts.pos title="Kasir · Terminal Point of Sale Sembada" activeMenu="kasir">

    <script>
        window.posTerminal = function(config) {
            return {
                outletId: config.outletId,
                kasirNama: config.kasirNama,
                csrfToken: config.csrfToken,
                urlSimpan: config.urlSimpan,
                urlCariMember: config.urlCariMember,
                urlTambahMember: config.urlTambahMember,
                semuaProduk: config.produkList || [],
                mejaList: config.mejaList || [],
                pesananTersimpanList: {{ Js::from($pesananTersimpan) }},
                pesananDiedit: config.pesananDiedit || null,
                pesananDieditId: config.pesananDiedit ? config.pesananDiedit.id : null,

                // UI & State
                kataKunciCari: '',
                kategoriTerpilih: 'semua',
                jenisLayanan: 'dine_in', // dine_in, take_away
                tipePelanggan: 'non_member', // non_member, member
                namaPemesan: 'Pelanggan umum',
                nomorMejaTerpilih: '05',
                nomorMejaId: null,
                catatanPesanan: '',
                bukaInputCatatan: false,

                // Cart
                keranjang: [],
                panelPesananTerbuka: false,
                kodePosAktif: 'POS-' + String(new Date().getHours()).padStart(2, '0') + String(new Date().getMinutes()).padStart(2, '0'),
                waktuSekarang: '',

                // Modals
                modalPelangganTerbuka: false,
                tabPelanggan: 'non_member', // non_member, cari_member, daftar_member
                modalParkirTerbuka: false,
                modalPembayaranTerbuka: false,

                // Customer Modal States
                formNonMember: {
                    nama: 'Pelanggan umum',
                    meja: '05',
                    meja_id: null
                },
                queryCariMember: '',
                hasilCariMember: [],
                sedangCariMember: false,
                memberTerpilih: null,

                formDaftarMember: {
                    nama: '',
                    telepon: '',
                    email: ''
                },
                sedangDaftarMember: false,

                // Payment Modal States
                metodeBayarPilihan: 'tunai',
                uangDiterima: 150000,
                sedangProsesTransaksi: false,

                init() {
                    this.perbaruiWaktu();
                    setInterval(() => this.perbaruiWaktu(), 60000);

                    if (this.pesananDiedit) {
                        this.muatPesananKeKasir(this.pesananDiedit);
                    } else {
                        // Standard POS initialization: starts clean with 0 items, drawer hidden until items are added
                        this.keranjang = [];
                        this.panelPesananTerbuka = false;

                        if (this.mejaList && this.mejaList.length > 0) {
                            this.nomorMejaTerpilih = this.mejaList[0].nomor_meja || '05';
                            this.nomorMejaId = this.mejaList[0].id || null;
                            this.formNonMember.meja = this.nomorMejaTerpilih;
                            this.formNonMember.meja_id = this.nomorMejaId;
                        }
                    }

                    this.uangDiterima = 0;
                    this.lakukanCariMember();
                },

                muatPesananKeKasir(p) {
                    this.pesananDiedit = p;
                    this.pesananDieditId = p.id;
                    this.kodePosAktif = p.kode;

                    const layStr = (typeof p.jenis_layanan === 'object' && p.jenis_layanan !== null) ? p.jenis_layanan.value : String(p.jenis_layanan || 'dine_in');
                    this.jenisLayanan = (layStr === 'dine_in') ? 'dine_in' : 'take_away';

                    this.nomorMejaId = p.meja_id || null;
                    this.nomorMejaTerpilih = p.meja ? p.meja.nomor_meja : (p.nomor_meja || '05');
                    this.formNonMember.meja = this.nomorMejaTerpilih;
                    this.formNonMember.meja_id = this.nomorMejaId;

                    this.namaPemesan = p.nama_pemesan || 'Pelanggan umum';
                    if (p.user && p.user.member) {
                        this.tipePelanggan = 'member';
                        const m = p.user.member;
                        const tierStr = (typeof m.tier === 'object' && m.tier !== null) ? (m.tier.value || 'member') : String(m.tier || 'member');
                        this.memberTerpilih = {
                            id: m.id,
                            nama: p.nama_pemesan,
                            telepon: p.telepon_pemesan || m.user?.telepon || '',
                            email: p.email_pemesan || m.user?.email || '',
                            tier: tierStr,
                            tier_label: tierStr.toUpperCase(),
                            poin: m.poin_aktif || m.poin || 0
                        };
                    } else {
                        this.tipePelanggan = 'non_member';
                        this.memberTerpilih = null;
                        this.formNonMember.nama = this.namaPemesan;
                    }

                    this.catatanPesanan = p.catatan || '';
                    this.bukaInputCatatan = !!this.catatanPesanan;

                    this.keranjang = (p.items || []).map(item => {
                        const prod = this.semuaProduk.find(x => x.id === item.produk_id) || item.produk || {
                            id: item.produk_id,
                            nama: item.nama_produk_snapshot || 'Menu',
                            harga_dasar: item.harga_satuan,
                            sku: item.sku_snapshot || 'SKU',
                            gambar_url: '{{ asset("assets/images/kopi-arenian.jpg") }}'
                        };
                        return {
                            produk: prod,
                            qty: Number(item.qty || 1),
                            harga_satuan: Number(item.harga_satuan || prod.harga_dasar),
                            varian_nama: item.nama_varian_snapshot || 'Regular'
                        };
                    });

                    this.panelPesananTerbuka = true;
                    this.uangDiterima = this.hitungTotalAkhir();
                    window.dispatchEvent(new CustomEvent('toast', { detail: { pesan: `Pesanan #${p.kode} dimuat ke kasir untuk diedit!` } }));
                },

                batalEditPesanan() {
                    if (confirm('Batalkan pengeditan pesanan ini dan reset kasir?')) {
                        this.pesananDiedit = null;
                        this.pesananDieditId = null;
                        this.kodePosAktif = 'POS-' + String(new Date().getHours()).padStart(2, '0') + String(new Date().getMinutes()).padStart(2, '0');
                        this.keranjang = [];
                        this.panelPesananTerbuka = false;
                        this.namaPemesan = 'Pelanggan umum';
                        this.tipePelanggan = 'non_member';
                        this.memberTerpilih = null;
                        this.catatanPesanan = '';
                        this.bukaInputCatatan = false;
                        if (window.history.pushState) {
                            const url = new URL(window.location);
                            url.searchParams.delete('edit_pesanan_id');
                            url.searchParams.delete('pesanan_id');
                            window.history.replaceState({}, document.title, url.toString());
                        }
                    }
                },

                perbaruiWaktu() {
                    const now = new Date();
                    const options = { weekday: 'long', day: 'numeric', month: 'short', year: 'numeric' };
                    const tgl = now.toLocaleDateString('id-ID', options);
                    const jam = String(now.getHours()).padStart(2, '0') + '.' + String(now.getMinutes()).padStart(2, '0');
                    this.waktuSekarang = `${tgl} · ${jam}`;
                },

                get produkDifilter() {
                    const filtered = this.semuaProduk.filter(p => {
                        let matchKategori = true;
                        if (this.kategoriTerpilih === 'semua') {
                            matchKategori = true;
                        } else if (this.kategoriTerpilih === 'coffee') {
                            matchKategori = (p.tipe_kategori === 'coffee');
                        } else if (this.kategoriTerpilih === 'non_coffee') {
                            matchKategori = (p.tipe_kategori === 'non_coffee');
                        } else if (this.kategoriTerpilih === 'makanan') {
                            matchKategori = (p.tipe_kategori === 'makanan');
                        } else if (this.kategoriTerpilih === 'camilan') {
                            matchKategori = (p.tipe_kategori === 'camilan');
                        } else {
                            matchKategori = (p.kategori_id === this.kategoriTerpilih);
                        }

                        const matchCari = (!this.kataKunciCari) || 
                            p.nama.toLowerCase().includes(this.kataKunciCari.toLowerCase()) || 
                            p.sku.toLowerCase().includes(this.kataKunciCari.toLowerCase());
                        return matchKategori && matchCari;
                    });

                    // GoFood Standard: Urutkan produk yang habis (stock === 0 || habis || !tersedia) ke urutan paling bawah
                    return filtered.sort((a, b) => {
                        const aOut = (a.stock === 0 || a.habis || !a.tersedia) ? 1 : 0;
                        const bOut = (b.stock === 0 || b.habis || !b.tersedia) ? 1 : 0;
                        return aOut - bOut;
                    });
                },

                get totalItemKeranjang() {
                    return this.keranjang.reduce((acc, it) => acc + it.qty, 0);
                },

                tambahKeKeranjang(produk) {
                    if (produk.stock === 0 || produk.habis || !produk.tersedia) {
                        return; // Produk habis, tidak dapat ditambahkan ke keranjang
                    }

                    const idx = this.keranjang.findIndex(it => it.produk.id === produk.id);
                    if (idx > -1) {
                        this.keranjang[idx].qty++;
                    } else {
                        this.keranjang.push({
                            produk: produk,
                            qty: 1,
                            harga_satuan: produk.harga_dasar,
                            varian_nama: 'Regular'
                        });
                    }
                    this.uangDiterima = this.hitungTotalAkhir();
                    this.panelPesananTerbuka = true;
                },

                tambahQty(index) {
                    this.keranjang[index].qty++;
                    this.uangDiterima = this.hitungTotalAkhir();
                },

                kurangQty(index) {
                    if (this.keranjang[index].qty > 1) {
                        this.keranjang[index].qty--;
                    } else {
                        this.keranjang.splice(index, 1);
                        if (this.keranjang.length === 0) {
                            this.panelPesananTerbuka = false;
                        }
                    }
                    this.uangDiterima = this.hitungTotalAkhir();
                },

                kosongkanKeranjang() {
                    this.keranjang = [];
                    this.panelPesananTerbuka = false;
                },

                hitungSubtotal() {
                    return this.keranjang.reduce((acc, it) => acc + (it.qty * it.harga_satuan), 0);
                },

                hitungDiskon() {
                    if (this.tipePelanggan === 'member' && this.memberTerpilih) {
                        const sub = this.hitungSubtotal();
                        return Math.round((sub * (this.memberTerpilih.diskon_persen || 0)) / 100);
                    }
                    return 0;
                },

                hitungPajak() {
                    const subSetelahDiskon = Math.max(0, this.hitungSubtotal() - this.hitungDiskon());
                    return Math.round((subSetelahDiskon * 10) / 100);
                },

                hitungTotalAkhir() {
                    const subSetelahDiskon = Math.max(0, this.hitungSubtotal() - this.hitungDiskon());
                    return subSetelahDiskon + this.hitungPajak();
                },

                formatRupiah(val) {
                    return 'Rp' + Number(val || 0).toLocaleString('id-ID');
                },

                pilihTipePelanggan(tipe) {
                    this.tipePelanggan = tipe;
                    if (tipe === 'member' && !this.memberTerpilih) {
                        this.modalPelangganTerbuka = true;
                        this.tabPelanggan = 'cari_member';
                    }
                },

                terapkanNonMember() {
                    this.tipePelanggan = 'non_member';
                    this.namaPemesan = this.formNonMember.nama || 'Pelanggan umum';
                    this.nomorMejaTerpilih = this.formNonMember.meja;
                    this.nomorMejaId = this.formNonMember.meja_id;
                    this.memberTerpilih = null;
                    this.modalPelangganTerbuka = false;
                    window.dispatchEvent(new CustomEvent('toast', { detail: { pesan: 'Pelanggan umum diterapkan!' } }));
                },

                async lakukanCariMember() {
                    this.sedangCariMember = true;
                    try {
                        const res = await fetch(this.urlCariMember, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken
                            },
                            body: JSON.stringify({ q: this.queryCariMember })
                        });
                        const data = await res.json();
                        if (data.sukses) {
                            this.hasilCariMember = data.data;
                        }
                    } catch (e) {
                        console.error(e);
                    } finally {
                        this.sedangCariMember = false;
                    }
                },

                pilihMemberHasil(m) {
                    this.memberTerpilih = m;
                    this.tipePelanggan = 'member';
                    this.namaPemesan = m.nama;
                    this.modalPelangganTerbuka = false;
                    this.uangDiterima = this.hitungTotalAkhir();
                    window.dispatchEvent(new CustomEvent('toast', { detail: { pesan: `Member ${m.nama} (${m.tier_label}) berhasil dipilih!` } }));
                },

                async eksekusiDaftarMember() {
                    this.sedangDaftarMember = true;
                    try {
                        const res = await fetch(this.urlTambahMember, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken
                            },
                            body: JSON.stringify(this.formDaftarMember)
                        });
                        const data = await res.json();
                        if (data.sukses) {
                            this.pilihMemberHasil(data.member);
                            this.formDaftarMember = { nama: '', telepon: '', email: '' };
                        } else {
                            alert(data.message || 'Gagal mendaftarkan member.');
                        }
                    } catch (e) {
                        alert('Terjadi kesalahan koneksi.');
                    } finally {
                        this.sedangDaftarMember = false;
                    }
                },

                bukaModalPembayaran() {
                    this.uangDiterima = this.hitungTotalAkhir();
                    this.modalPembayaranTerbuka = true;
                },

                tutupSemuaModal() {
                    this.modalPelangganTerbuka = false;
                    this.modalParkirTerbuka = false;
                    this.modalPembayaranTerbuka = false;
                },

                async kirimTransaksi(aksi) {
                    this.sedangProsesTransaksi = true;

                    const payload = {
                        edit_pesanan_id: this.pesananDieditId,
                        jenis_layanan: this.jenisLayanan,
                        nomor_meja_input: this.nomorMejaTerpilih,
                        meja_id: this.nomorMejaId,
                        tipe_pelanggan: this.tipePelanggan,
                        member_id: this.memberTerpilih ? this.memberTerpilih.id : null,
                        nama_pemesan: this.namaPemesan,
                        telepon_pemesan: this.memberTerpilih ? this.memberTerpilih.telepon : null,
                        catatan: this.catatanPesanan,
                        items: this.keranjang.map(it => ({
                            produk_id: it.produk.id,
                            qty: it.qty,
                            harga_satuan: it.harga_satuan,
                            catatan_item: it.varian_nama,
                            nama_varian: it.varian_nama
                        })),
                        metode_bayar: this.metodeBayarPilihan,
                        aksi: aksi,
                        uang_diterima: this.uangDiterima
                    };

                    try {
                        const res = await fetch(this.urlSimpan, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken
                            },
                            body: JSON.stringify(payload)
                        });
                        const data = await res.json();
                        if (data.sukses) {
                            this.tutupSemuaModal();
                            window.dispatchEvent(new CustomEvent('toast', { detail: { pesan: data.pesan } }));
                            
                            // Redirect to Pesanan screen to show queue or print
                            setTimeout(() => {
                                window.location.href = "{{ route('admin.pos.pesanan') }}?selected_id=" + data.pesanan.id;
                            }, 800);
                        } else {
                            alert(data.pesan || 'Gagal memproses pesanan.');
                        }
                    } catch (e) {
                        alert('Gagal mengirim pesanan ke server.');
                    } finally {
                        this.sedangProsesTransaksi = false;
                    }
                },

                simpanPesananParkir() {
                    this.kirimTransaksi('simpan');
                },

                eksekusiPembayaran() {
                    this.kirimTransaksi('bayar');
                }
            };
        };

        document.addEventListener('alpine:init', () => {
            Alpine.data('posTerminal', (config) => window.posTerminal(config));
        });
    </script>

    <div x-data="posTerminal({
        outletId: '{{ $outlet->id }}',
        kasirNama: '{{ $kasirUser->nama ?? 'Nadia' }}',
        csrfToken: '{{ csrf_token() }}',
        urlSimpan: '{{ route('admin.pos.transaksi.simpan') }}',
        urlCariMember: '{{ route('admin.pos.member.cari') }}',
        urlTambahMember: '{{ route('admin.pos.member.tambah') }}',
        produkList: {{ Js::from($daftarProduk) }},
        mejaList: {{ Js::from($daftarMeja) }},
        pesananDiedit: {{ Js::from($pesananDiedit) }}
    })" 
    class="flex-1 flex overflow-hidden w-full h-full relative"
    @keydown.escape.window="tutupSemuaModal()">

        {{-- LEFT COLUMN: PRODUCT CATALOG (65% width) --}}
        <div class="flex-1 flex flex-col h-full overflow-hidden border-r border-zinc-200/80 bg-[#FAF9F6]">
            
            {{-- CATALOG HEADER --}}
            <div class="p-6 pb-4 border-b border-zinc-200/60 bg-[#FAF9F6] shrink-0">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h1 class="text-2xl font-bold text-zinc-900 tracking-tight">Kasir</h1>
                        <p class="text-xs text-zinc-500 mt-0.5">Pesanan baru, pelayanan lebih hangat.</p>
                    </div>

                    <div class="flex items-center gap-2">
                        {{-- Parked Orders Button --}}
                        <button type="button" 
                                @click="modalParkirTerbuka = true"
                                class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-zinc-300 bg-white hover:bg-zinc-50 text-xs font-semibold text-zinc-700 shadow-sm transition active:scale-95">
                            <span>Pesanan tersimpan</span>
                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                            <span class="text-zinc-900 font-bold" x-text="pesananTersimpanList.length"></span>
                        </button>

                        {{-- Cart Drawer Toggle Button (Standard POS) --}}
                        <button type="button" 
                                @click="panelPesananTerbuka = !panelPesananTerbuka"
                                class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold transition shadow-sm active:scale-95"
                                :class="panelPesananTerbuka ? 'bg-[#78533B] text-white shadow-md' : 'bg-white border border-zinc-300 text-zinc-700 hover:bg-zinc-50'">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            <span>Keranjang</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold"
                                  :class="keranjang.length > 0 ? (panelPesananTerbuka ? 'bg-amber-300 text-zinc-950' : 'bg-[#78533B] text-white') : 'bg-zinc-200 text-zinc-700'"
                                  x-text="totalItemKeranjang"></span>
                        </button>
                    </div>
                </div>

                {{-- Live Search Input --}}
                <div class="relative mb-3">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-zinc-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" 
                           x-model="kataKunciCari"
                           placeholder="Cari nama produk atau kode produk..."
                           class="w-full pl-10 pr-4 py-2 text-sm bg-white border border-zinc-300/80 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#78533B]/30 focus:border-[#78533B] shadow-sm transition placeholder:text-zinc-400">
                </div>

                {{-- Category Filter Pills (Exact Photo 1 Aesthetic) --}}
                <div class="flex items-center gap-2 overflow-x-auto pos-scroll pb-1">
                    <button type="button"
                            @click="kategoriTerpilih = 'semua'"
                            :class="kategoriTerpilih === 'semua' ? 'bg-[#78533B] text-white shadow-sm' : 'bg-white text-zinc-600 hover:bg-zinc-100 border border-zinc-200'"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition shrink-0 active:scale-95">
                        Semua menu
                    </button>
                    <button type="button"
                            @click="kategoriTerpilih = 'coffee'"
                            :class="kategoriTerpilih === 'coffee' ? 'bg-[#78533B] text-white shadow-sm' : 'bg-white text-zinc-600 hover:bg-zinc-100 border border-zinc-200'"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition shrink-0 active:scale-95">
                        Coffee
                    </button>
                    <button type="button"
                            @click="kategoriTerpilih = 'non_coffee'"
                            :class="kategoriTerpilih === 'non_coffee' ? 'bg-[#78533B] text-white shadow-sm' : 'bg-white text-zinc-600 hover:bg-zinc-100 border border-zinc-200'"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition shrink-0 active:scale-95">
                        Non-coffee
                    </button>
                    <button type="button"
                            @click="kategoriTerpilih = 'makanan'"
                            :class="kategoriTerpilih === 'makanan' ? 'bg-[#78533B] text-white shadow-sm' : 'bg-white text-zinc-600 hover:bg-zinc-100 border border-zinc-200'"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition shrink-0 active:scale-95">
                        Makanan
                    </button>
                    <button type="button"
                            @click="kategoriTerpilih = 'camilan'"
                            :class="kategoriTerpilih === 'camilan' ? 'bg-[#78533B] text-white shadow-sm' : 'bg-white text-zinc-600 hover:bg-zinc-100 border border-zinc-200'"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition shrink-0 active:scale-95">
                        Camilan
                    </button>
                </div>
            </div>

            {{-- Sub-header info --}}
            <div class="px-4 sm:px-6 py-2 flex items-center justify-between text-xs text-zinc-500 bg-[#FAF9F6]/80 shrink-0">
                <div>
                    Menu tersedia <span class="font-bold text-zinc-700" x-text="produkDifilter.length"></span> produk · Harga sesuai katalog
                </div>
                <div class="text-[11px] text-zinc-400 hidden sm:block">
                    Sentuh produk untuk menambah ke pesanan
                </div>
            </div>

            {{-- PRODUCTS GRID (Responsive for POS Touch Terminals, Tablets & Desktop) --}}
            <div class="flex-1 overflow-y-auto pos-scroll p-3 sm:p-4 lg:p-6 pt-2">
                <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-3 sm:gap-4 pb-12"
                     :class="!panelPesananTerbuka ? 'lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6' : 'lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-4'">
                    <template x-for="produk in produkDifilter" :key="produk.id">
                        <div @click="tambahKeKeranjang(produk)"
                             class="bg-white rounded-2xl overflow-hidden border border-zinc-200/90 shadow-[0_2px_8px_rgba(0,0,0,0.04)] transition-all group flex flex-col justify-between"
                             :class="(produk.stock === 0 || produk.habis || !produk.tersedia) 
                                 ? 'opacity-60 cursor-not-allowed select-none' 
                                 : 'hover:shadow-md hover:border-[#78533B]/40 active:scale-[0.98] cursor-pointer'">
                            
                            {{-- Product Image Thumbnail (GoFood Style Grayscale & Habis Badge) --}}
                            <div class="h-28 sm:h-32 lg:h-36 w-full bg-zinc-100 relative overflow-hidden">
                                <img :src="produk.gambar_url || ('/' + produk.gambar_utama)" 
                                     :alt="produk.nama"
                                     x-on:error="$event.target.src = '{{ asset('assets/images/kopi-arenian.jpg') }}'"
                                     class="w-full h-full object-cover transition duration-300"
                                     :class="(produk.stock === 0 || produk.habis || !produk.tersedia) ? 'grayscale contrast-90' : 'group-hover:scale-105'"
                                     loading="lazy">

                                {{-- Category Tag Pill --}}
                                <div class="absolute top-2 left-2 sm:top-2.5 sm:left-2.5 z-10">
                                    <span class="text-[9px] sm:text-[10px] font-bold tracking-wide uppercase px-2 py-0.5 rounded-md bg-black/60 backdrop-blur-sm text-white border border-white/10"
                                          x-text="produk.kategori_badge || produk.kategori?.nama || 'Signature'">
                                    </span>
                                </div>

                                {{-- GoFood-Style Prominent 'Habis' Overlay Badge --}}
                                <template x-if="produk.stock === 0 || produk.habis || !produk.tersedia">
                                    <div class="absolute inset-0 bg-black/45 backdrop-blur-[1px] flex items-center justify-center z-20">
                                        <span class="px-3 py-1 rounded-full bg-zinc-950/90 text-white text-[11px] font-black uppercase tracking-wider shadow-lg border border-white/20 flex items-center gap-1.5">
                                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                            <span>Habis</span>
                                        </span>
                                    </div>
                                </template>
                            </div>

                            {{-- Product Details --}}
                            <div class="p-2.5 sm:p-3.5 flex flex-col justify-between flex-1">
                                <div>
                                    <span class="text-[10px] sm:text-[11px] text-zinc-400 font-medium block" x-text="produk.sku"></span>
                                    <h3 class="font-bold text-xs sm:text-sm text-zinc-900 transition line-clamp-1" 
                                        :class="(produk.stock === 0 || produk.habis || !produk.tersedia) ? 'text-zinc-500' : 'group-hover:text-[#78533B]'"
                                        x-text="produk.nama"></h3>
                                </div>

                                <div class="flex items-center justify-between mt-2 sm:mt-3 pt-2 border-t border-zinc-100">
                                    <span class="font-bold text-xs sm:text-sm" 
                                          :class="(produk.stock === 0 || produk.habis || !produk.tersedia) ? 'text-zinc-400' : 'text-zinc-900'"
                                          x-text="formatRupiah(produk.harga_dasar)"></span>
                                    
                                    {{-- Add Button (Available) --}}
                                    <template x-if="!(produk.stock === 0 || produk.habis || !produk.tersedia)">
                                        <button type="button" 
                                                @click.stop="tambahKeKeranjang(produk)"
                                                class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[#78533B] hover:bg-[#5E3F2B] text-white flex items-center justify-center shadow-sm group-hover:scale-110 active:scale-95 transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                                            </svg>
                                        </button>
                                    </template>

                                    {{-- Add Button (Disabled / Out of Stock) --}}
                                    <template x-if="produk.stock === 0 || produk.habis || !produk.tersedia">
                                        <button type="button" 
                                                disabled
                                                class="px-2.5 py-1 rounded-full bg-zinc-200 text-zinc-500 text-[10px] font-bold uppercase tracking-wide cursor-not-allowed border border-zinc-300">
                                            Habis
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Footnote --}}
            <div class="px-4 sm:px-6 py-2 bg-white border-t border-zinc-200 text-xs text-zinc-400 shrink-0 flex items-center justify-between">
                <span class="truncate">Harga belum termasuk pajak · Sentuh produk untuk menambah pesanan</span>
                <span class="font-mono text-[11px] text-zinc-500 hidden md:inline">Terminal POS 01 Online</span>
            </div>
        </div>

        {{-- BACKDROP FOR SMALL DEVICES (< md: 768px) --}}
        <div x-show="panelPesananTerbuka"
             @click="panelPesananTerbuka = false"
             x-transition:enter="transition-opacity ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-black/50 backdrop-blur-xs z-30 md:hidden"
             x-cloak>
        </div>

        {{-- RIGHT COLUMN: CART & CHECKOUT DRAWER (Responsive: Side-by-side on desktop/tablet, Slide-over on mobile) --}}
        <div x-show="panelPesananTerbuka"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-x-full"
             x-transition:enter-end="opacity-100 translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-x-0"
             x-transition:leave-end="opacity-0 translate-x-full"
             class="fixed inset-y-0 right-0 z-40 w-full sm:w-[380px] md:relative md:inset-auto md:w-[360px] lg:w-[380px] xl:w-[400px] 2xl:w-[420px] bg-white h-full flex flex-col shrink-0 shadow-[-6px_0_25px_rgba(0,0,0,0.06)] md:z-20 border-l border-zinc-200 overflow-hidden select-none"
             style="min-width: 320px;"
             x-cloak>
            
            {{-- DRAWER HEADER & CUSTOMER CONTROLS (Exact Original Sembada Layout) --}}
            <div class="p-3 sm:p-4 pb-3 border-b border-zinc-100 shrink-0">
                {{-- Top Line: Order Code, Edit Badges, Close --}}
                <div class="flex items-center justify-between">
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <h2 class="font-bold text-base sm:text-lg text-zinc-900 tracking-tight" 
                                x-text="'Pesanan #' + kodePosAktif"></h2>
                            
                            {{-- Edit Mode Badges (Exact Image 5 Styling) --}}
                            <template x-if="pesananDieditId">
                                <div class="flex items-center gap-1">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-amber-100 text-amber-900 border border-amber-300">
                                        MODE EDIT
                                    </span>
                                    <button type="button" 
                                            @click="batalEditPesanan()" 
                                            title="Batalkan pengeditan dan kembali ke kasir baru"
                                            class="px-2 py-0.5 rounded text-[10px] font-bold text-amber-900 bg-amber-50 hover:bg-amber-100 border border-amber-300 transition active:scale-95 cursor-pointer">
                                        Batal Edit
                                    </button>
                                </div>
                            </template>
                        </div>
                        <span class="text-xs text-zinc-400 block mt-0.5" x-text="waktuSekarang"></span>
                    </div>

                    <div class="flex items-center gap-1 shrink-0">
                        {{-- Hapus Button (Only when not editing & cart not empty) --}}
                        <template x-if="!pesananDieditId">
                            <button type="button" 
                                    @click="kosongkanKeranjang()"
                                    x-show="keranjang.length > 0"
                                    class="text-xs text-rose-500 hover:text-rose-700 font-semibold px-2 py-1 transition active:scale-95">
                                Hapus
                            </button>
                        </template>

                        {{-- Close Drawer Button --}}
                        <button type="button" 
                                @click="panelPesananTerbuka = false"
                                title="Sembunyikan Panel Pesanan"
                                class="p-1.5 rounded-lg text-zinc-400 hover:text-zinc-800 hover:bg-zinc-100 transition active:scale-95">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Alert Banner for Edit Mode (Exact Image 5 Styling) --}}
                <template x-if="pesananDieditId">
                    <div class="mt-2.5 p-2 px-3 rounded-xl bg-amber-50/90 border border-amber-200/90 flex items-center gap-2 text-amber-900 text-xs">
                        <span class="w-2 h-2 rounded-full bg-amber-500 shrink-0"></span>
                        <p class="leading-tight">Sedang mengubah pesanan tersimpan di kasir. Tambah atau kurangi menu sesuai kebutuhan.</p>
                    </div>
                </template>

                {{-- Service Type Toggle: Dine-in vs Take away --}}
                <div class="grid grid-cols-2 gap-1 p-1 bg-zinc-100 rounded-xl mt-3">
                    <button type="button"
                            @click="jenisLayanan = 'dine_in'"
                            :class="jenisLayanan === 'dine_in' ? 'bg-[#78533B] text-white shadow-xs font-bold' : 'text-zinc-600 hover:text-zinc-900 font-medium'"
                            class="py-1.5 rounded-lg text-xs transition text-center active:scale-95">
                        Dine-in
                    </button>
                    <button type="button"
                            @click="jenisLayanan = 'take_away'"
                            :class="jenisLayanan === 'take_away' ? 'bg-[#78533B] text-white shadow-xs font-bold' : 'text-zinc-600 hover:text-zinc-900 font-medium'"
                            class="py-1.5 rounded-lg text-xs transition text-center active:scale-95">
                        Take away
                    </button>
                </div>

                {{-- Pelanggan Row (Label + Meja Badge) --}}
                <div class="flex items-center justify-between mt-3 px-0.5">
                    <span class="text-xs font-bold text-zinc-800">Pelanggan</span>
                    <div>
                        <template x-if="jenisLayanan === 'dine_in'">
                            <span class="px-2 py-0.5 rounded-lg bg-amber-100/90 text-amber-900 border border-amber-200/90 text-xs font-bold" 
                                  x-text="'Meja: ' + (nomorMejaTerpilih || '05')"></span>
                        </template>
                        <template x-if="jenisLayanan === 'take_away'">
                            <span class="px-2 py-0.5 rounded-lg bg-zinc-100 text-zinc-600 border border-zinc-200 text-xs font-medium">
                                Bungkus
                            </span>
                        </template>
                    </div>
                </div>

                {{-- Customer Type Toggle: Non-member vs Member --}}
                <div class="grid grid-cols-2 gap-1 p-1 bg-zinc-100 rounded-xl mt-1.5">
                    <button type="button"
                            @click="tipePelanggan = 'non_member'; tabPelanggan = 'non_member'"
                            :class="tipePelanggan === 'non_member' ? 'bg-[#78533B] text-white shadow-xs font-bold' : 'text-zinc-600 hover:text-zinc-900 font-medium'"
                            class="py-1.5 rounded-lg text-xs transition text-center active:scale-95">
                        Non-member
                    </button>
                    <button type="button"
                            @click="tipePelanggan = 'member'; if(!memberTerpilih) { tabPelanggan = 'cari_member'; modalPelangganTerbuka = true; }"
                            :class="tipePelanggan === 'member' ? 'bg-[#78533B] text-white shadow-xs font-bold' : 'text-zinc-600 hover:text-zinc-900 font-medium'"
                            class="py-1.5 rounded-lg text-xs transition text-center active:scale-95">
                        Member
                    </button>
                </div>

                {{-- Atur Tamu & Meja Button --}}
                <div class="mt-2">
                    <button type="button"
                            @click="modalPelangganTerbuka = true"
                            class="w-full py-1.5 px-3 rounded-xl border border-dashed border-zinc-300 hover:border-[#78533B] hover:bg-zinc-50 transition text-xs font-bold text-zinc-700 flex items-center justify-center gap-1.5 active:scale-[0.99] cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-zinc-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                        </svg>
                        <span x-text="tipePelanggan === 'member' && memberTerpilih ? 'Ganti Member Terpilih' : '+ Atur Tamu & Meja'"></span>
                    </button>
                </div>

                {{-- Customer Info Snapshot Label --}}
                <div class="mt-1 px-0.5">
                    <p class="text-xs text-zinc-500 truncate"
                       x-text="tipePelanggan === 'member' && memberTerpilih ? ('Member · ' + memberTerpilih.nama + ' (' + (memberTerpilih.tier_label || 'Poin: ' + (memberTerpilih.poin ?? 0)) + ')') : ('Pelanggan umum · ' + (namaPemesan || 'Pelanggan umum'))">
                    </p>
                </div>
            </div>

            {{-- CART ITEMS LIST (Flex-1 with min-h-0 and dedicated pos-scroll) --}}
            <div class="flex-1 min-h-0 overflow-y-auto pos-scroll p-2.5 sm:p-3 space-y-1.5">
                <template x-if="keranjang.length === 0">
                    <div class="h-full flex flex-col items-center justify-center text-center p-6 text-zinc-400">
                        <div class="w-14 h-14 rounded-full bg-zinc-100 flex items-center justify-center mb-3 text-zinc-400">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <p class="text-sm font-bold text-zinc-700">Keranjang masih kosong</p>
                        <p class="text-xs text-zinc-400 mt-1 max-w-xs">Sentuh produk di sebelah kiri untuk menambah ke pesanan.</p>
                    </div>
                </template>

                <template x-for="(item, index) in keranjang" :key="index">
                    <div class="flex items-center gap-2 p-1.5 px-2 rounded-xl border border-zinc-200/70 hover:border-zinc-300 transition bg-white shadow-[0_1px_3px_rgba(0,0,0,0.02)]">
                        {{-- Thumbnail (Using Customer Catalog Photo) --}}
                        <div class="w-10 h-10 rounded-lg bg-zinc-100 overflow-hidden shrink-0 border border-zinc-200/60">
                            <img :src="item.produk.gambar_url || ('/' + item.produk.gambar_utama)" 
                                 :alt="item.produk.nama" 
                                 x-on:error="$event.target.src = '{{ asset('assets/images/kopi-arenian.jpg') }}'"
                                 class="w-full h-full object-cover">
                        </div>

                        {{-- Details & Stepper --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-1">
                                <h4 class="font-bold text-xs text-zinc-900 truncate" x-text="item.produk.nama"></h4>
                                <span class="font-bold text-xs text-zinc-900 shrink-0" x-text="formatRupiah(item.qty * item.harga_satuan)"></span>
                            </div>

                            <div class="flex items-center justify-between text-[10px] text-zinc-400">
                                <span class="truncate max-w-[130px]" x-text="item.varian_nama || 'Regular'"></span>
                                <span class="shrink-0" x-text="item.qty + ' × ' + formatRupiah(item.harga_satuan)"></span>
                            </div>

                            <div class="flex items-center justify-between mt-1 pt-1 border-t border-zinc-100">
                                {{-- Touch Stepper: - Qty + --}}
                                <div class="flex items-center gap-1 border border-zinc-200 rounded-lg p-0.5 bg-zinc-50">
                                    <button type="button" 
                                            @click="kurangQty(index)" 
                                            class="w-4.5 h-4.5 flex items-center justify-center text-zinc-600 hover:text-zinc-900 active:bg-zinc-200 text-xs font-bold leading-none rounded transition">
                                        −
                                    </button>
                                    <span class="text-xs font-bold text-zinc-800 w-4 text-center select-none" x-text="item.qty"></span>
                                    <button type="button" 
                                            @click="tambahQty(index)" 
                                            class="w-4.5 h-4.5 flex items-center justify-center text-zinc-600 hover:text-zinc-900 active:bg-zinc-200 text-xs font-bold leading-none rounded transition">
                                        +
                                    </button>
                                </div>

                                {{-- Remove Item Button --}}
                                <button type="button"
                                        @click="keranjang.splice(index, 1); if(keranjang.length === 0) panelPesananTerbuka = false; uangDiterima = hitungTotalAkhir();"
                                        class="text-[11px] text-zinc-400 hover:text-rose-600 transition p-0.5"
                                        title="Hapus menu dari pesanan">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            {{-- CART FOOTER & CHECKOUT SUMMARY (Compact for 768px height POS displays) --}}
            <div class="p-2.5 sm:p-3 pt-1.5 border-t border-zinc-200/80 bg-white shrink-0">
                
                {{-- Optional Order Note --}}
                <div class="mb-1">
                    <button type="button" 
                            @click="bukaInputCatatan = !bukaInputCatatan"
                            class="text-xs font-medium text-zinc-500 hover:text-[#78533B] flex items-center gap-1 transition">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span x-text="catatanPesanan ? 'Catatan: ' + catatanPesanan : '+ Tambahkan catatan pesanan'"></span>
                    </button>
                    <div x-show="bukaInputCatatan" class="mt-1" x-cloak>
                        <input type="text" 
                               x-model="catatanPesanan"
                               placeholder="Contoh: Less ice, gula aren pisah, meja outdoor..."
                               class="w-full text-xs p-2 bg-zinc-50 border border-zinc-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-[#78533B]">
                    </div>
                </div>

                {{-- Price Breakdown --}}
                <div class="space-y-0.5 text-xs text-zinc-500 mb-1.5 border-b border-zinc-100 pb-1">
                    <div class="flex items-center justify-between">
                        <span>Subtotal · <span x-text="totalItemKeranjang"></span> item</span>
                        <span class="font-semibold text-zinc-800" x-text="formatRupiah(hitungSubtotal())"></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Pajak restoran (10%)</span>
                        <span class="font-semibold text-zinc-800" x-text="formatRupiah(hitungPajak())"></span>
                    </div>
                    <template x-if="hitungDiskon() > 0">
                        <div class="flex items-center justify-between text-emerald-600">
                            <span>Diskon Member</span>
                            <span class="font-bold" x-text="'- ' + formatRupiah(hitungDiskon())"></span>
                        </div>
                    </template>
                </div>

                {{-- Total Tagihan --}}
                <div class="flex items-baseline justify-between mb-2">
                    <span class="font-bold text-xs text-zinc-900">Total tagihan</span>
                    <span class="font-extrabold text-xl text-zinc-900" x-text="formatRupiah(hitungTotalAkhir())"></span>
                </div>

                {{-- Action Buttons: Simpan Pesanan & Bayar --}}
                <div class="grid grid-cols-2 gap-2">
                    <button type="button"
                            @click="simpanPesananParkir()"
                            :disabled="keranjang.length === 0 || sedangProsesTransaksi"
                            class="w-full py-2.5 px-2.5 rounded-xl border border-zinc-300 hover:bg-zinc-50 active:scale-[0.98] text-xs font-bold text-zinc-700 transition disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center gap-1.5 shadow-2xs">
                        <svg class="w-3.5 h-3.5 text-zinc-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                        </svg>
                        <span x-text="pesananDieditId ? 'Simpan Perubahan' : 'Simpan pesanan'"></span>
                    </button>
                    <button type="button"
                            @click="bukaModalPembayaran()"
                            :disabled="keranjang.length === 0 || sedangProsesTransaksi"
                            class="w-full py-2.5 px-2.5 rounded-xl bg-[#78533B] hover:bg-[#634430] active:scale-[0.98] text-white text-xs font-bold transition shadow-md disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center gap-1">
                        <span>Bayar ·</span>
                        <span x-text="formatRupiah(hitungTotalAkhir())"></span>
                    </button>
                </div>

                <div class="text-[10px] text-zinc-400 text-center mt-1">
                    Periksa pesanan sebelum pembayaran.
                </div>
            </div>
        </div>

        {{-- FLOATING CHECKOUT PILL (When cart drawer is collapsed but has items) --}}
        <div x-cloak 
             x-show="!panelPesananTerbuka && keranjang.length > 0"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-6 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-6 scale-95"
             class="fixed bottom-6 right-8 z-30 flex items-center gap-4 bg-[#161311] text-white p-3 pl-5 rounded-2xl shadow-2xl border border-zinc-800">
            <div class="leading-tight">
                <div class="text-xs font-bold text-white flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span x-text="totalItemKeranjang + ' Item dalam Pesanan'"></span>
                </div>
                <div class="text-sm text-[#D5B588] font-black mt-0.5" x-text="formatRupiah(hitungTotalAkhir())"></div>
            </div>
            <button type="button"
                    @click="panelPesananTerbuka = true"
                    class="px-4 py-2.5 rounded-xl bg-[#78533B] hover:bg-[#8d6246] active:scale-95 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-md">
                <span>Buka Pesanan &amp; Bayar</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>

        {{-- ============================================================ --}}
        {{-- MODAL POP-UP: MEMBER & NON-MEMBER (REQUESTED BY USER)        --}}
        {{-- ============================================================ --}}
        <div x-cloak x-show="modalPelangganTerbuka"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">

            <div @click.away="modalPelangganTerbuka = false"
                 class="bg-white rounded-2xl shadow-2xl max-w-lg w-full overflow-hidden border border-zinc-200"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
                
                {{-- Modal Header with 3 Tabs --}}
                <div class="p-5 border-b border-zinc-100 bg-[#FAF9F6]">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-[#78533B]/10 text-[#78533B] flex items-center justify-center font-bold">
                                👤
                            </div>
                            <div>
                                <h3 class="font-bold text-base text-zinc-900">Pengaturan Pelanggan & Meja</h3>
                                <p class="text-xs text-zinc-500">Pilih identitas tamu atau hubungkan member loyalitas.</p>
                            </div>
                        </div>
                        <button type="button" @click="modalPelangganTerbuka = false" class="text-zinc-400 hover:text-zinc-700 p-1">
                            ✕
                        </button>
                    </div>

                    {{-- 3 Mode Tabs --}}
                    <div class="grid grid-cols-3 gap-1.5 p-1 bg-zinc-200/70 rounded-xl text-xs font-bold">
                        <button type="button"
                                @click="tabPelanggan = 'non_member'"
                                :class="tabPelanggan === 'non_member' ? 'bg-white text-zinc-900 shadow-sm' : 'text-zinc-600 hover:text-zinc-900'"
                                class="py-1.5 rounded-lg transition text-center">
                            Non-Member
                        </button>
                        <button type="button"
                                @click="tabPelanggan = 'cari_member'"
                                :class="tabPelanggan === 'cari_member' ? 'bg-white text-zinc-900 shadow-sm' : 'text-zinc-600 hover:text-zinc-900'"
                                class="py-1.5 rounded-lg transition text-center">
                            Cari Member
                        </button>
                        <button type="button"
                                @click="tabPelanggan = 'daftar_member'"
                                :class="tabPelanggan === 'daftar_member' ? 'bg-white text-zinc-900 shadow-sm' : 'text-zinc-600 hover:text-zinc-900'"
                                class="py-1.5 rounded-lg transition text-center">
                            + Daftar Baru
                        </button>
                    </div>
                </div>

                {{-- TAB 1: NON-MEMBER (TAMU UMUM & PILIH MEJA) --}}
                <div x-show="tabPelanggan === 'non_member'" class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-1">Nama Tamu / Pelanggan</label>
                        <input type="text" 
                               x-model="formNonMember.nama" 
                               placeholder="Contoh: Pelanggan umum / Bpk. Danang"
                               class="w-full text-sm p-2.5 bg-zinc-50 border border-zinc-300 rounded-xl focus:ring-2 focus:ring-[#78533B]/30 focus:border-[#78533B] focus:outline-none">
                    </div>

                    <div x-show="jenisLayanan === 'dine_in'">
                        <label class="block text-xs font-bold text-zinc-700 mb-1">Pilih Nomor Meja (Dine-in)</label>
                        <div class="grid grid-cols-5 gap-2 max-h-36 overflow-y-auto pos-scroll p-1 border border-zinc-200 rounded-xl bg-zinc-50">
                            <template x-for="meja in mejaList" :key="meja.id">
                                <button type="button"
                                        @click="formNonMember.meja = meja.nomor_meja; formNonMember.meja_id = meja.id"
                                        :class="formNonMember.meja === meja.nomor_meja ? 'bg-[#78533B] text-white font-bold' : 'bg-white text-zinc-700 border border-zinc-200'"
                                        class="py-1.5 text-xs rounded-lg transition text-center hover:border-[#78533B]">
                                    <span x-text="meja.nomor_meja"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <div class="pt-2 flex justify-end gap-2">
                        <button type="button" 
                                @click="modalPelangganTerbuka = false" 
                                class="px-4 py-2 rounded-xl border border-zinc-300 text-xs font-bold text-zinc-600 hover:bg-zinc-50">
                            Batal
                        </button>
                        <button type="button" 
                                @click="terapkanNonMember()" 
                                class="px-5 py-2 rounded-xl bg-[#78533B] hover:bg-[#634430] text-xs font-bold text-white shadow-sm transition">
                            Terapkan Tamu Non-Member
                        </button>
                    </div>
                </div>

                {{-- TAB 2: CARI MEMBER TERDAFTAR --}}
                <div x-show="tabPelanggan === 'cari_member'" class="p-5 space-y-3">
                    <div class="relative">
                        <input type="text" 
                               x-model="queryCariMember"
                               @input.debounce.300ms="lakukanCariMember()"
                               placeholder="Cari berdasarkan nama, No. HP, atau kode member..."
                               class="w-full pl-9 pr-4 py-2 text-sm bg-zinc-50 border border-zinc-300 rounded-xl focus:ring-2 focus:ring-[#78533B]/30 focus:border-[#78533B] focus:outline-none">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-zinc-400">
                            🔍
                        </div>
                    </div>

                    {{-- Member Search Results List --}}
                    <div class="max-h-60 overflow-y-auto pos-scroll space-y-2 pt-1">
                        <template x-if="sedangCariMember">
                            <div class="py-8 text-center text-xs text-zinc-400">
                                Mencari member...
                            </div>
                        </template>

                        <template x-if="!sedangCariMember && hasilCariMember.length === 0">
                            <div class="py-8 text-center text-xs text-zinc-400">
                                Tidak ada member ditemukan. Silakan gunakan tab <strong>+ Daftar Baru</strong> untuk membuat member instan.
                            </div>
                        </template>

                        <template x-for="m in hasilCariMember" :key="m.id">
                            <div @click="pilihMemberHasil(m)"
                                 class="p-3 rounded-xl border border-zinc-200 hover:border-[#78533B] hover:bg-[#78533B]/5 transition cursor-pointer flex items-center justify-between group">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-[#78533B]/10 text-[#78533B] font-bold flex items-center justify-center text-xs uppercase"
                                         x-text="m.nama.substring(0, 2)">
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h4 class="font-bold text-sm text-zinc-900 group-hover:text-[#78533B]" x-text="m.nama"></h4>
                                            <span class="text-[10px] font-bold px-1.5 py-0.5 rounded uppercase"
                                                  :class="m.tier === 'platinum' ? 'bg-purple-100 text-purple-800' : (m.tier === 'gold' ? 'bg-amber-100 text-amber-800' : 'bg-zinc-100 text-zinc-700')"
                                                  x-text="m.tier_label">
                                            </span>
                                        </div>
                                        <div class="text-xs text-zinc-400 mt-0.5" x-text="m.kode_member + ' · ' + m.telepon"></div>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <div class="text-xs font-bold text-zinc-800" x-text="m.poin + ' Poin'"></div>
                                    <div class="text-[11px] text-emerald-600 font-semibold" x-text="'Diskon ' + m.diskon_persen + '%'"></div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- TAB 3: DAFTAR MEMBER KILAT DI TEMPAT --}}
                <div x-show="tabPelanggan === 'daftar_member'" class="p-5 space-y-3.5">
                    <p class="text-xs text-zinc-500">Pendaftaran kilat di kasir. Pelanggan langsung terdaftar sebagai Member Bronze dan mendapat 50 Poin sambutan.</p>

                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-1">Nama Lengkap Member <span class="text-rose-500">*</span></label>
                        <input type="text" 
                               x-model="formDaftarMember.nama" 
                               placeholder="Nama lengkap sesuai identitas"
                               class="w-full text-sm p-2.5 bg-zinc-50 border border-zinc-300 rounded-xl focus:ring-2 focus:ring-[#78533B]/30 focus:border-[#78533B] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-1">Nomor WhatsApp / HP <span class="text-rose-500">*</span></label>
                        <input type="text" 
                               x-model="formDaftarMember.telepon" 
                               placeholder="Contoh: 081234567890"
                               class="w-full text-sm p-2.5 bg-zinc-50 border border-zinc-300 rounded-xl focus:ring-2 focus:ring-[#78533B]/30 focus:border-[#78533B] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-1">Alamat Email (Opsional)</label>
                        <input type="email" 
                               x-model="formDaftarMember.email" 
                               placeholder="email.pelanggan@gmail.com"
                               class="w-full text-sm p-2.5 bg-zinc-50 border border-zinc-300 rounded-xl focus:ring-2 focus:ring-[#78533B]/30 focus:border-[#78533B] focus:outline-none">
                    </div>

                    <div class="pt-2 flex justify-end gap-2">
                        <button type="button" 
                                @click="modalPelangganTerbuka = false" 
                                class="px-4 py-2 rounded-xl border border-zinc-300 text-xs font-bold text-zinc-600 hover:bg-zinc-50">
                            Batal
                        </button>
                        <button type="button" 
                                @click="eksekusiDaftarMember()" 
                                :disabled="sedangDaftarMember || !formDaftarMember.nama || !formDaftarMember.telepon"
                                class="px-5 py-2 rounded-xl bg-[#78533B] hover:bg-[#634430] text-xs font-bold text-white shadow-sm transition disabled:opacity-50">
                            <span x-text="sedangDaftarMember ? 'Mendaftarkan...' : 'Daftarkan & Pilih Jadi Member'"></span>
                        </button>
                    </div>
                </div>

            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- MODAL PARKIR / PESANAN TERSIMPAN                            --}}
        {{-- ============================================================ --}}
        <div x-cloak x-show="modalParkirTerbuka"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">

            <div @click.away="modalParkirTerbuka = false"
                 class="bg-white rounded-2xl shadow-2xl max-w-lg w-full overflow-hidden border border-zinc-200">
                <div class="p-5 border-b border-zinc-100 bg-[#FAF9F6] flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-base text-zinc-900">Daftar Pesanan Tersimpan (Parkir)</h3>
                        <p class="text-xs text-zinc-500">Pilih pesanan yang ingin dilanjutkan ke pembayaran.</p>
                    </div>
                    <button type="button" @click="modalParkirTerbuka = false" class="text-zinc-400 hover:text-zinc-700">✕</button>
                </div>

                <div class="p-5 max-h-80 overflow-y-auto pos-scroll space-y-2.5">
                    <template x-if="pesananTersimpanList.length === 0">
                        <div class="py-10 text-center text-xs text-zinc-400">
                            Tidak ada pesanan tersimpan saat ini.
                        </div>
                    </template>

                    <template x-for="p in pesananTersimpanList" :key="p.id">
                        <div class="p-3.5 rounded-xl border border-zinc-200 bg-white flex items-center justify-between hover:border-[#78533B] transition">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-sm text-zinc-900" x-text="p.kode"></span>
                                    <span class="text-[10px] uppercase font-bold px-2 py-0.5 rounded bg-amber-100 text-amber-800">Tersimpan</span>
                                </div>
                                <div class="text-xs text-zinc-500 mt-1" x-text="p.nama_pemesan + ' · ' + p.items.length + ' item'"></div>
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="font-bold text-sm text-zinc-900" x-text="formatRupiah(p.total_akhir)"></span>
                                <button type="button"
                                        @click="modalParkirTerbuka = false; muatPesananKeKasir(p)"
                                        class="px-3 py-1.5 bg-[#78533B] text-white rounded-lg text-xs font-bold hover:bg-[#634430] transition flex items-center gap-1 active:scale-95 shadow-sm">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    <span>Ubah di Kasir</span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- MODAL CHECKOUT & PEMBAYARAN KASIR                           --}}
        {{-- ============================================================ --}}
        <div x-cloak x-show="modalPembayaranTerbuka"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">

            <div @click.away="modalPembayaranTerbuka = false"
                 class="bg-white rounded-2xl shadow-2xl max-w-lg w-full overflow-hidden border border-zinc-200">
                
                {{-- Payment Modal Header --}}
                <div class="p-5 border-b border-zinc-100 bg-[#FAF9F6] flex items-center justify-between">
                    <div>
                        <span class="text-[11px] font-semibold text-zinc-400 uppercase tracking-wider block">Point of Sale · Kasir</span>
                        <h3 class="font-bold text-lg text-zinc-900">Pembayaran Pesanan</h3>
                    </div>
                    <button type="button" @click="modalPembayaranTerbuka = false" class="text-zinc-400 hover:text-zinc-700">✕</button>
                </div>

                <div class="p-5 space-y-4">
                    {{-- Total Amount Large Tile --}}
                    <div class="p-4 rounded-xl bg-zinc-900 text-white flex items-center justify-between">
                        <div>
                            <span class="text-xs text-zinc-400 block font-medium">Total yang harus dibayar</span>
                            <span class="text-2xl font-extrabold tracking-tight" x-text="formatRupiah(hitungTotalAkhir())"></span>
                        </div>
                        <span class="text-xs px-2.5 py-1 rounded bg-zinc-800 text-zinc-300 font-mono" x-text="kodePosAktif"></span>
                    </div>

                    {{-- Payment Method Selection --}}
                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-2">Metode Pembayaran</label>
                        <div class="grid grid-cols-4 gap-2 text-xs font-bold">
                            <button type="button"
                                    @click="metodeBayarPilihan = 'tunai'"
                                    :class="metodeBayarPilihan === 'tunai' ? 'bg-[#78533B] text-white shadow-sm' : 'bg-zinc-100 text-zinc-700 hover:bg-zinc-200'"
                                    class="py-2.5 rounded-xl transition text-center">
                                💵 Tunai
                            </button>
                            <button type="button"
                                    @click="metodeBayarPilihan = 'qris'"
                                    :class="metodeBayarPilihan === 'qris' ? 'bg-[#78533B] text-white shadow-sm' : 'bg-zinc-100 text-zinc-700 hover:bg-zinc-200'"
                                    class="py-2.5 rounded-xl transition text-center">
                                📱 QRIS
                            </button>
                            <button type="button"
                                    @click="metodeBayarPilihan = 'kartu'"
                                    :class="metodeBayarPilihan === 'kartu' ? 'bg-[#78533B] text-white shadow-sm' : 'bg-zinc-100 text-zinc-700 hover:bg-zinc-200'"
                                    class="py-2.5 rounded-xl transition text-center">
                                💳 Kartu / EDC
                            </button>
                            <button type="button"
                                    @click="metodeBayarPilihan = 'transfer'"
                                    :class="metodeBayarPilihan === 'transfer' ? 'bg-[#78533B] text-white shadow-sm' : 'bg-zinc-100 text-zinc-700 hover:bg-zinc-200'"
                                    class="py-2.5 rounded-xl transition text-center">
                                🏦 Transfer
                            </button>
                        </div>
                    </div>

                    {{-- CASH PAYMENT CALCULATOR --}}
                    <div x-show="metodeBayarPilihan === 'tunai'" class="space-y-3 pt-1">
                        <div>
                            <label class="block text-xs font-bold text-zinc-700 mb-1">Uang Tunai Diterima (Rp)</label>
                            <input type="number" 
                                   x-model.number="uangDiterima"
                                   placeholder="0"
                                   class="w-full text-lg font-bold p-3 bg-zinc-50 border border-zinc-300 rounded-xl focus:ring-2 focus:ring-[#78533B]/30 focus:border-[#78533B] focus:outline-none">
                        </div>

                        {{-- Quick Cash Presets --}}
                        <div class="grid grid-cols-4 gap-2">
                            <button type="button" 
                                    @click="uangDiterima = hitungTotalAkhir()" 
                                    class="py-1.5 rounded-lg border border-zinc-200 text-xs font-bold text-zinc-700 bg-white hover:bg-zinc-50">
                                Uang Pas
                            </button>
                            <button type="button" 
                                    @click="uangDiterima = 50000" 
                                    class="py-1.5 rounded-lg border border-zinc-200 text-xs font-bold text-zinc-700 bg-white hover:bg-zinc-50">
                                50.000
                            </button>
                            <button type="button" 
                                    @click="uangDiterima = 100000" 
                                    class="py-1.5 rounded-lg border border-zinc-200 text-xs font-bold text-zinc-700 bg-white hover:bg-zinc-50">
                                100.000
                            </button>
                            <button type="button" 
                                    @click="uangDiterima = 200000" 
                                    class="py-1.5 rounded-lg border border-zinc-200 text-xs font-bold text-zinc-700 bg-white hover:bg-zinc-50">
                                200.000
                            </button>
                        </div>

                        {{-- Live Kembalian Tile --}}
                        <div class="p-3.5 rounded-xl flex items-center justify-between"
                             :class="(uangDiterima >= hitungTotalAkhir()) ? 'bg-emerald-50 border border-emerald-200 text-emerald-900' : 'bg-rose-50 border border-rose-200 text-rose-900'">
                            <span class="text-xs font-bold">Kembalian:</span>
                            <span class="text-lg font-extrabold" x-text="formatRupiah(Math.max(0, uangDiterima - hitungTotalAkhir()))"></span>
                        </div>
                    </div>

                    {{-- QRIS PAYMENT MOCKUP --}}
                    <div x-show="metodeBayarPilihan === 'qris'" class="text-center py-4 bg-zinc-50 rounded-xl border border-zinc-200 space-y-2">
                        <div class="w-32 h-32 mx-auto bg-white p-2 border border-zinc-300 rounded-lg flex items-center justify-center">
                            {{-- Simulated QR Code --}}
                            <div class="w-full h-full border-2 border-dashed border-zinc-400 flex items-center justify-center text-zinc-400 text-xs font-mono font-bold">
                                QRIS SCAN
                            </div>
                        </div>
                        <p class="text-xs font-bold text-zinc-800">Scan QRIS Sembada Terminal 01</p>
                        <p class="text-[11px] text-zinc-400">Dukungan: BCA, Mandiri, BRI, GoPay, OVO, ShopeePay</p>
                    </div>

                    {{-- Action Checkout Buttons --}}
                    <div class="pt-2 flex gap-2">
                        <button type="button" 
                                @click="modalPembayaranTerbuka = false" 
                                class="w-1/3 py-3 rounded-xl border border-zinc-300 text-xs font-bold text-zinc-600 hover:bg-zinc-50">
                            Batal
                        </button>
                        <button type="button" 
                                @click="eksekusiPembayaran()"
                                :disabled="sedangProsesTransaksi || (metodeBayarPilihan === 'tunai' && uangDiterima < hitungTotalAkhir())"
                                class="w-2/3 py-3 rounded-xl bg-[#78533B] hover:bg-[#634430] active:scale-[0.98] text-white text-xs font-bold transition shadow-md disabled:opacity-50 flex items-center justify-center gap-1.5">
                            <span x-text="sedangProsesTransaksi ? 'Memproses Transaksi...' : 'Konfirmasi Bayar & Cetak Struk'"></span>
                        </button>
                    </div>
                </div>

            </div>
        </div>

    </div>

</x-layouts.pos>
