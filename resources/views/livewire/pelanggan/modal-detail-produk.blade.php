<div>
    @if($terbuka && $produk)
        @php
            $galeriFoto = $this->galeriFoto;
            $fotoUtamaUrl = $galeriFoto[$galeriIndex] ?? $galeriFoto[0];
        @endphp
        <div
            wire:key="modal-produk-{{ $produk->id }}"
            class="animate-backdrop-enter fixed inset-0 z-50 bg-[#18100B]/60 backdrop-blur-md flex items-center justify-center p-3 sm:p-5 overflow-y-auto"
            x-data="{}"
            x-on:keydown.escape.window="$wire.tutupModal()"
        >
            <div
                class="animate-modal-enter rounded-[24px] sm:rounded-[28px] overflow-hidden max-w-4xl w-full max-h-[92dvh] overflow-y-auto shadow-[0_32px_80px_rgba(20,13,8,0.28)] relative my-4 sm:my-6 bg-white border border-[#EAE1D5]"
                @click.outside="$wire.tutupModal()"
            >
                <!-- Floating Close Button -->
                <button
                    type="button"
                    wire:click="tutupModal"
                    class="absolute top-4 right-4 z-20 w-9 h-9 rounded-full bg-[#F5EFE6]/90 hover:bg-[#1F140E] text-[#1F140E] hover:text-white backdrop-blur-sm flex items-center justify-center transition-all duration-200 cursor-pointer shadow-sm"
                    aria-label="Tutup Modal"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

                <!-- Modern Split-Pane Layout -->
                <div class="grid grid-cols-1 md:grid-cols-12">
                    <!-- Left Pane: Warm Sand Gallery Stage -->
                    <div class="md:col-span-5 bg-[#F5EFE6] p-5 sm:p-6 flex flex-col justify-between gap-3.5 border-b md:border-b-0 md:border-r border-[#EAE1D5]">
                        <div class="relative rounded-2xl overflow-hidden bg-[#EAE1D5] aspect-[4/4.3] shadow-[0_14px_34px_rgba(31,20,14,0.12)] group">
                            <img
                                src="{{ $fotoUtamaUrl }}"
                                alt="{{ $produk->nama }}"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                            >
                            <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-black/45 to-transparent pointer-events-none"></div>

                            <!-- Floating Glass Rating Pill (Clickable to toggle reviews) -->
                            <button
                                type="button"
                                wire:click="$toggle('lihatUlasan')"
                                title="{{ $lihatUlasan ? 'Kembali ke form pemesanan' : 'Klik untuk lihat komentar pelanggan' }}"
                                class="absolute bottom-3 left-3 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full backdrop-blur-md text-xs font-bold shadow-md transition-all duration-150 cursor-pointer {{ $lihatUlasan ? 'bg-[#1F140E] text-white ring-2 ring-white/70' : 'bg-white/92 hover:bg-white text-[#1F140E] hover:scale-[1.03]' }}"
                            >
                                <svg class="w-3.5 h-3.5 text-amber-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <span>{{ ($produk->jumlah_ulasan ?? 0) > 0 ? number_format((float) $produk->rating_rata, 1) : 'Baru' }}</span>
                                <span class="{{ $lihatUlasan ? 'text-white/80' : 'text-[#9E9185]' }} font-medium">&middot; {{ (int) ($produk->jumlah_ulasan ?? 0) }} ulasan</span>
                                <span class="text-[10px] font-semibold {{ $lihatUlasan ? 'text-[#EAD8C7]' : 'text-[#8C5A3C]' }} ml-0.5">
                                    {{ $lihatUlasan ? '✕' : '›' }}
                                </span>
                            </button>
                        </div>

                        <!-- 4 Clickable Gallery Thumbnails -->
                        <div class="grid grid-cols-4 gap-2.5">
                            @foreach($galeriFoto as $idx => $thumbUrl)
                                <button
                                    type="button"
                                    wire:click="pilihFoto({{ $idx }})"
                                    aria-label="Pilih foto produk {{ $idx + 1 }}"
                                    class="rounded-xl overflow-hidden bg-[#EAE1D5] aspect-square transition-all duration-200 focus:outline-none cursor-pointer {{ $galeriIndex === $idx ? 'ring-2 ring-[#1F140E] ring-offset-2 ring-offset-[#F5EFE6] opacity-100 scale-[1.03] shadow-sm' : 'opacity-65 hover:opacity-100' }}"
                                >
                                    <img src="{{ $thumbUrl }}" alt="Galeri {{ $idx + 1 }}" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Right Pane: Crisp White Product Customizer -->
                    <div class="md:col-span-7 p-6 sm:p-8 flex flex-col justify-between gap-5">
                        <div class="space-y-4">
                            <!-- Header Info -->
                            <div class="pr-10 space-y-1.5">
                                <span class="inline-block text-[10px] font-bold uppercase tracking-[0.2em] text-[#8C5A3C]">
                                    {{ strtoupper($produk->origin ?: ($produk->kategori?->nama ?? 'SINGLE ORIGIN')) }}
                                </span>

                                <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                                    <h2 class="text-2xl sm:text-[28px] font-extrabold text-[#1F140E] tracking-tight leading-tight">
                                        {{ $produk->nama }}
                                    </h2>
                                    <span class="text-xl sm:text-2xl font-extrabold text-[#78533B] tabular-nums">
                                        {{ format_rupiah($this->hargaSatuanAktif) }}
                                    </span>
                                </div>

                                <p class="text-xs sm:text-[13px] text-[#6B5F55] leading-relaxed pt-1">
                                    {{ $produk->deskripsi ?: 'Diracik dari bahan pilihan terbaik dengan sentuhan khas Sembada Caffe & Eatery. Memiliki aroma yang kuat, body seimbang, dan cita rasa hangat di akhir sesapan.' }}
                                </p>
                            </div>

                            <div class="h-px bg-[#F0E9DF]"></div>

                            @if(!$lihatUlasan)
                            <!-- 1-Click Tactile Customizer Controls -->
                            <div class="space-y-4 text-[#1F1A16]">
                                <!-- Grind Size (when applicable) -->
                                @if($produk->bisa_gilingan)
                                    <div class="space-y-2">
                                        <label class="block text-[11px] font-bold uppercase tracking-wider text-[#786B5E]">
                                            Ukuran Gilingan
                                        </label>
                                        <div class="flex flex-wrap gap-1.5 text-xs">
                                            @foreach(['Biji Utuh (Whole Bean)', 'Kasar (Coarse)', 'Sedang (Medium)', 'Halus (Fine)'] as $g)
                                                <button
                                                    type="button"
                                                    wire:click="$set('gilingan', '{{ $g }}')"
                                                    class="px-3.5 py-1.5 rounded-full font-semibold transition-all duration-150 cursor-pointer {{ $gilingan === $g ? 'bg-[#1F140E] text-white shadow-sm' : 'bg-[#F5EFE6] text-[#5C5147] hover:bg-[#EAE1D5]' }}"
                                                >
                                                    {{ $g }}
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <!-- Kustom Minuman (1-click Segmented Pills) -->
                                @if($produk->bisa_kustom_minuman)
                                    <div class="space-y-2">
                                        <label class="block text-[11px] font-bold uppercase tracking-wider text-[#786B5E]">Pilihan Susu</label>
                                        <div class="grid grid-cols-2 gap-2 text-xs">
                                            @foreach(['Fresh Milk Full Cream' => 'Fresh Milk', 'Oat Milk Premium' => 'Oat Milk (+Rp 6.000)'] as $val => $label)
                                                <button
                                                    type="button"
                                                    wire:click="$set('jenisSusu', '{{ $val }}')"
                                                    class="px-3.5 py-2 rounded-xl font-semibold text-center transition-all duration-150 cursor-pointer border {{ $jenisSusu === $val ? 'bg-[#1F140E] text-white border-[#1F140E] shadow-sm' : 'bg-[#F8F5F0] text-[#4A423B] border-[#EAE1D5] hover:border-[#C5A880]' }}"
                                                >
                                                    {{ $label }}
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                        <div class="space-y-1.5">
                                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[#786B5E]">Takaran Es</label>
                                            <div class="flex flex-wrap gap-1.5 text-[11px]">
                                                @foreach(['Normal Ice' => 'Normal', 'Less Ice' => 'Less Ice', 'No Ice / Hot' => 'Hot'] as $val => $label)
                                                    <button
                                                        type="button"
                                                        wire:click="$set('takaranEs', '{{ $val }}')"
                                                        class="px-3 py-1.5 rounded-lg font-semibold transition-all duration-150 cursor-pointer {{ $takaranEs === $val ? 'bg-[#78533B] text-white shadow-sm' : 'bg-[#F5EFE6] text-[#5C5147] hover:bg-[#EAE1D5]' }}"
                                                    >
                                                        {{ $label }}
                                                    </button>
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[#786B5E]">Takaran Gula</label>
                                            <div class="flex flex-wrap gap-1.5 text-[11px]">
                                                @foreach(['Normal Aren' => 'Normal', 'Less Sugar' => 'Less Sugar'] as $val => $label)
                                                    <button
                                                        type="button"
                                                        wire:click="$set('takaranGula', '{{ $val }}')"
                                                        class="px-3 py-1.5 rounded-lg font-semibold transition-all duration-150 cursor-pointer {{ $takaranGula === $val ? 'bg-[#78533B] text-white shadow-sm' : 'bg-[#F5EFE6] text-[#5C5147] hover:bg-[#EAE1D5]' }}"
                                                    >
                                                        {{ $label }}
                                                    </button>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Ukuran Kemasan / Varian -->
                                @if($produk->varian->isNotEmpty())
                                    <div class="space-y-2">
                                        <label class="block text-[11px] font-bold uppercase tracking-wider text-[#786B5E]">
                                            Ukuran Kemasan
                                        </label>
                                        <div class="flex flex-wrap gap-2 text-xs">
                                            @foreach($produk->varian as $v)
                                                <button
                                                    type="button"
                                                    wire:click="$set('varianId', '{{ $v->id }}')"
                                                    class="px-4 py-2 rounded-xl border font-semibold transition-all duration-150 cursor-pointer {{ $varianId === $v->id ? 'bg-[#1F140E] text-white border-[#1F140E] shadow-sm' : 'bg-[#F8F5F0] text-[#4A423B] border-[#EAE1D5] hover:border-[#C5A880]' }}"
                                                >
                                                    {{ $v->nama }}
                                                    @if($v->selisih_harga > 0)
                                                        <span class="opacity-75 text-[10px]">(+{{ format_rupiah($v->selisih_harga) }})</span>
                                                    @endif
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <!-- Catatan Item -->
                                <div>
                                    <input
                                        type="text"
                                        wire:model="catatanItem"
                                        placeholder="Catatan tambahan (opsional, misal: pisah sambal / extra shot)..."
                                        class="w-full rounded-xl border border-transparent bg-[#F7F3ED] focus:bg-white focus:border-[#8C5A3C]/50 px-4 py-2.5 text-xs text-[#1F1A16] placeholder-[#9E9389] focus:outline-none transition"
                                    >
                                </div>
                            </div>
                            @else
                            <!-- Panel Ulasan Pelanggan (Muncul saat badge rating diklik) -->
                            <div class="space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#1F140E]">
                                            Ulasan Pelanggan ({{ (int) ($produk->jumlah_ulasan ?? 0) }})
                                        </h3>
                                        @if(($produk->jumlah_ulasan ?? 0) > 0)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[#FAF6F0] border border-[#EADBCC] text-[11px] font-bold text-[#1F140E]">
                                                <span class="text-[#D99B26]">★</span>
                                                <span>{{ number_format((float) $produk->rating_rata, 1) }}</span>
                                            </span>
                                        @endif
                                    </div>
                                    <button
                                        type="button"
                                        wire:click="$set('lihatUlasan', false)"
                                        class="inline-flex items-center gap-1 text-[11px] font-bold text-[#8C5A3C] hover:text-[#1F140E] transition cursor-pointer"
                                    >
                                        <span>&larr; Kembali Pesan</span>
                                    </button>
                                </div>

                                @if($this->ulasanProduk->isNotEmpty())
                                    <div class="max-h-64 overflow-y-auto pr-1 space-y-2.5">
                                        @foreach($this->ulasanProduk as $ulasan)
                                            @php
                                                $namaPengulas = $ulasan->user?->name ?? 'Pelanggan Sembada';
                                                $inisial = collect(explode(' ', trim($namaPengulas)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') ?: 'PS';
                                            @endphp
                                            <div class="rounded-xl bg-[#FAF7F2] border border-[#EFEAE2] p-3.5 space-y-1.5">
                                                <div class="flex items-center justify-between gap-2">
                                                    <div class="flex items-center gap-2 min-w-0">
                                                        <div class="w-6 h-6 rounded-full bg-[#3B281D] text-[#EAD8C7] flex items-center justify-center text-[10px] font-bold shrink-0">
                                                            {{ $inisial }}
                                                        </div>
                                                        <span class="text-xs font-bold text-[#1F140E] truncate">{{ $namaPengulas }}</span>
                                                    </div>
                                                    <div class="flex items-center gap-0.5 text-[11px] shrink-0" aria-label="Rating {{ $ulasan->rating }} dari 5">
                                                        @for($b = 1; $b <= 5; $b++)
                                                            <span class="{{ $b <= $ulasan->rating ? 'text-[#D99B26]' : 'text-[#DED6CC]' }}">★</span>
                                                        @endfor
                                                    </div>
                                                </div>
                                                <p class="text-xs text-[#4A423B] leading-relaxed">
                                                    &ldquo;{{ $ulasan->komentar }}&rdquo;
                                                </p>
                                                <span class="block text-[10px] text-[#9E9185]">
                                                    {{ $ulasan->created_at?->diffForHumans() }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-xs text-[#8C7A6B] bg-[#FAF7F2] border border-[#EFEAE2] rounded-xl p-4 text-center">
                                        Belum ada ulasan tertulis untuk menu ini. Jadilah yang pertama memberi ulasan setelah pesanan selesai!
                                    </div>
                                @endif
                            </div>
                            @endif
                        </div>

                        <!-- Bottom Counter & Modern Espresso CTA -->
                        <div class="flex items-center gap-3 pt-4 border-t border-[#F0E9DF]">
                            <div class="flex items-center rounded-full bg-[#F5EFE6] px-1.5 py-1 shrink-0">
                                <button type="button" wire:click="kurangQty" class="w-8 h-8 rounded-full text-sm font-bold text-[#1F140E] hover:bg-white flex items-center justify-center transition cursor-pointer">
                                    &minus;
                                </button>
                                <span class="w-8 text-center text-xs font-extrabold text-[#1F140E] tabular-nums">{{ $qty }}</span>
                                <button type="button" wire:click="tambahQty" class="w-8 h-8 rounded-full text-sm font-bold text-[#1F140E] hover:bg-white flex items-center justify-center transition cursor-pointer">
                                    +
                                </button>
                            </div>

                            @if($produk && ($produk->apakahHabis() || !$produk->stokResepMencukupi($qty)))
                                <button
                                    type="button"
                                    disabled
                                    class="flex-1 rounded-full bg-zinc-200 text-zinc-500 py-3.5 px-6 text-xs font-bold tracking-wide transition flex items-center justify-center gap-2 cursor-not-allowed"
                                >
                                    <span>Stok Habis</span>
                                </button>
                            @else
                                <button
                                    type="button"
                                    wire:click="masukkanKeKeranjang"
                                    wire:loading.attr="disabled"
                                    class="flex-1 rounded-full bg-[#1F140E] hover:bg-[#78533B] text-white py-3.5 px-6 text-xs font-bold tracking-wide transition-all duration-200 shadow-[0_10px_24px_rgba(31,20,14,0.18)] hover:shadow-[0_12px_28px_rgba(120,83,59,0.28)] hover:-translate-y-0.5 active:translate-y-0 flex items-center justify-center gap-2 disabled:opacity-60 cursor-pointer"
                                >
                                    <span wire:loading.remove wire:target="masukkanKeKeranjang">Tambah ke Keranjang &bull; {{ format_rupiah($this->hargaSatuanAktif * $qty) }}</span>
                                    <span wire:loading wire:target="masukkanKeKeranjang">Menambahkan...</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>