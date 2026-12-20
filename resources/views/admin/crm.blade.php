<x-layouts.admin title="CRM & Loyalitas Member · Sembada ERP">
    <div x-data="{ modalKampanye: false, modalVoucher: false }" @keydown.escape.window="modalKampanye = false; modalVoucher = false" class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-zinc-900">CRM, Kampanye Siaran &amp; Voucher Promo</h1>
                <p class="text-sm text-zinc-500 mt-1">Kirim pengumuman promo tersegmen ke member dan terbitkan kode voucher tukar poin.</p>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <button type="button" @click="modalVoucher = true" class="px-3.5 py-2 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-50 text-[13px] font-medium text-zinc-700 transition shadow-sm">
                    + Terbitkan Voucher Baru
                </button>
                <button type="button" @click="modalKampanye = true" class="px-4 py-2 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white text-[13px] font-semibold transition shadow-sm">
                    + Kirim Kampanye Member
                </button>
            </div>
        </div>

        <!-- CRM KPIs -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-kpi-card judul="Total Member CRM" :nilai="$statistikTier['semua'] . ' Member'" :subteks="'Gold: ' . $statistikTier['gold'] . ' · Silver: ' . $statistikTier['silver'] . ' · Bronze: ' . $statistikTier['bronze']" />
            <x-kpi-card judul="Poin Member Aktif" :nilai="number_format($totalPoinSirkulasi) . ' Poin'" aksen="hijau" subteks="Siap ditukarkan voucher di katalog poin" />
            <x-kpi-card judul="Kampanye Terkirim" :nilai="$daftarKampanye->count() . ' Siaran'" subteks="Total penerima: {{ $daftarKampanye->sum('total_penerima') }} member" />
            <x-kpi-card judul="Voucher Diterbitkan" :nilai="$daftarVoucher->where('aktif', true)->count() . ' Promo'" subteks="{{ $totalKlaimVoucher }} kali diklaim pelanggan" />
        </div>

        <!-- Active Campaigns + Vouchers Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <div class="lg:col-span-6 bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
                <div class="px-5 py-4 border-b border-zinc-100 flex items-center justify-between">
                    <h2 class="text-base font-semibold text-zinc-900">Riwayat Kampanye CRM</h2>
                    <button type="button" @click="modalKampanye = true" class="text-xs font-semibold text-[#78533B] hover:underline">+ Buat Siaran</button>
                </div>
                <div class="divide-y divide-zinc-100 text-[13px]">
                    @forelse($daftarKampanye as $k)
                        <div class="p-4 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="font-medium text-zinc-900">{{ $k->judul }}</h3>
                                <span class="px-2 py-0.5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium capitalize">{{ $k->status }}</span>
                            </div>
                            <p class="text-zinc-600">{{ $k->isi_pesan }}</p>
                            <div class="flex items-center justify-between text-xs text-zinc-500 pt-1">
                                <span>Segmen: <strong class="uppercase text-[#78533B]">{{ $k->segmen_tier }}</strong> &middot; {{ $k->total_penerima }} penerima</span>
                                <span>{{ waktu_wib($k->dikirim_pada) }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="p-10 text-center text-zinc-500">Belum ada kampanye siaran dikirim.</div>
                    @endforelse
                </div>
            </div>

            <div class="lg:col-span-6 bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
                <div class="px-5 py-4 border-b border-zinc-100 flex items-center justify-between">
                    <h2 class="text-base font-semibold text-zinc-900">Daftar Voucher &amp; Tukar Poin</h2>
                    <button type="button" @click="modalVoucher = true" class="text-xs font-semibold text-[#78533B] hover:underline">+ Tambah Kode</button>
                </div>
                <div class="divide-y divide-zinc-100 text-[13px]">
                    @forelse($daftarVoucher as $v)
                        <div class="p-4 flex items-center justify-between gap-3 {{ $v->sudahKedaluwarsa() ? 'opacity-65 bg-zinc-50/60' : '' }}">
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-mono text-xs font-semibold px-2 py-0.5 rounded-md bg-zinc-100 border border-zinc-200 text-zinc-900">{{ $v->kode }}</span>
                                    <span class="font-medium text-zinc-900">{{ $v->nama }}</span>
                                    @if($v->sudahKedaluwarsa())
                                        <span class="px-2 py-0.5 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-[10px] font-semibold">Kedaluwarsa</span>
                                    @elseif($v->masihBerlaku())
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] font-semibold">Aktif</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full bg-zinc-100 border border-zinc-200 text-zinc-600 text-[10px] font-semibold">Nonaktif / Habis</span>
                                    @endif
                                </div>
                                <p class="text-xs text-zinc-500 mt-1">
                                    Potongan {{ $v->tipe_potongan === 'persen' ? $v->nilai_potongan . '%' : format_rupiah($v->nilai_potongan) }}
                                    &middot; Min. belanja {{ format_rupiah($v->min_belanja) }}
                                    &middot; Tukar {{ $v->harga_tukar_poin }} poin
                                </p>
                                @if($v->berlaku_sampai)
                                    <p class="text-[11px] mt-1 {{ $v->sudahKedaluwarsa() ? 'text-rose-600 font-medium' : 'text-zinc-500' }}">
                                        Berlaku {{ $v->berlaku_mulai ? waktu_wib($v->berlaku_mulai) : 'sekarang' }} s.d. {{ waktu_wib($v->berlaku_sampai) }}
                                    </p>
                                @endif
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                <div class="text-right">
                                    <span class="font-semibold text-zinc-900 block tabular-nums">{{ $v->kuota_terpakai }} / {{ $v->kuota_total }}</span>
                                    <span class="text-xs text-zinc-500">Terpakai</span>
                                </div>
                                <form method="POST"
                                      action="{{ route('admin.crm.voucher.hapus', $v) }}"
                                      onsubmit="return confirm('Hapus voucher {{ $v->kode }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            title="Hapus Voucher"
                                            class="px-2.5 py-1.5 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold transition cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-10 text-center text-zinc-500">Belum ada voucher diterbitkan.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Modal Buat Kampanye -->
        <div x-show="modalKampanye" x-cloak @click.self="modalKampanye = false" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/45 backdrop-blur-[2px] p-4">
            <div class="bg-white rounded-xl border border-zinc-200 w-full max-w-lg shadow-2xl overflow-hidden text-sm">
                <div class="px-6 py-4 border-b border-zinc-200 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-zinc-900">Kirim Kampanye Promo Terjadwal</h3>
                    <button type="button" @click="modalKampanye = false" class="p-1.5 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form method="POST" action="{{ route('admin.crm.kampanye') }}" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Judul Kampanye</label>
                        <input type="text" name="judul" required placeholder="Contoh: Promo Weekend Spesial Member Gold" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900">
                    </div>
                    <div class="grid grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Segmen Tier Target</label>
                            <select name="segmen_tier" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-900">
                                <option value="semua">Semua Tier Member</option>
                                <option value="gold">Khusus Gold Member</option>
                                <option value="silver">Khusus Silver Member</option>
                                <option value="bronze">Khusus Bronze Member</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Saluran Pengiriman</label>
                            <select name="saluran" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-900">
                                <option value="email_dan_in_app">Email &amp; Notifikasi Aplikasi</option>
                                <option value="in_app_saja">Notifikasi Aplikasi Saja</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Tautkan Voucher (Opsional)</label>
                        <select name="voucher_id" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-900">
                            <option value="">-- Tanpa Lampiran Voucher --</option>
                            @foreach($daftarVoucher as $v)
                                <option value="{{ $v->id }}">{{ $v->kode }} &mdash; {{ $v->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Isi Pesan Promosi</label>
                        <textarea name="isi_pesan" rows="3" required placeholder="Tulis pesan penawaran menarik untuk pelanggan setia..." class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t border-zinc-100">
                        <button type="button" @click="modalKampanye = false" class="px-4 py-2 rounded-lg border border-zinc-200 font-medium text-zinc-700 hover:bg-zinc-50">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-zinc-900 hover:bg-[#78533B] text-white font-semibold">Kirim Kampanye Sekarang</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Terbitkan Voucher -->
        <div x-show="modalVoucher" x-cloak @click.self="modalVoucher = false" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/45 backdrop-blur-[2px] p-4">
            <div class="bg-white rounded-xl border border-zinc-200 w-full max-w-lg shadow-2xl overflow-hidden text-sm">
                <div class="px-6 py-4 border-b border-zinc-200 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-zinc-900">Terbitkan Kode Voucher Baru</h3>
                    <button type="button" @click="modalVoucher = false" class="p-1.5 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form method="POST" action="{{ route('admin.crm.voucher') }}"
                      x-data="{
                          tipePotongan: '{{ old('tipe_potongan', 'nominal') }}',
                          nilaiPotongan: '{{ old('nilai_potongan') }}',
                          sesuaikanNilaiPersen() {
                              if (this.tipePotongan === 'persen' && this.nilaiPotongan !== '') {
                                  if (Number(this.nilaiPotongan) > 100) this.nilaiPotongan = 100;
                                  if (Number(this.nilaiPotongan) < 1) this.nilaiPotongan = 1;
                              }
                          }
                      }"
                      class="p-6 space-y-4">
                    @csrf
                    <div class="grid grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Kode Voucher</label>
                            <input type="text" name="kode" required placeholder="SEMBADA25" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-mono uppercase font-semibold text-zinc-900">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Nama Promo</label>
                            <input type="text" name="nama" required placeholder="Diskon Akhir Pekan" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900">
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-3.5">
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Tipe</label>
                            <select name="tipe_potongan" x-model="tipePotongan" @change="sesuaikanNilaiPersen()" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-900">
                                <option value="nominal">Nominal (Rp)</option>
                                <option value="persen">Persen (%)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Nilai</label>
                            <input type="number"
                                   name="nilai_potongan"
                                   x-model="nilaiPotongan"
                                   @input="sesuaikanNilaiPersen()"
                                   min="1"
                                   :max="tipePotongan === 'persen' ? 100 : null"
                                   required
                                   :placeholder="tipePotongan === 'persen' ? '1 - 100' : '15000'"
                                   class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-semibold tabular-nums text-zinc-900">
                            <span x-cloak x-show="tipePotongan === 'persen'" class="text-[11px] text-zinc-400 mt-1 block">Rentang 1 – 100%</span>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Min. Belanja</label>
                            <input type="number" name="min_belanja" value="50000" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-semibold tabular-nums text-zinc-900">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Kuota Total</label>
                            <input type="number" name="kuota_total" value="{{ old('kuota_total', 100) }}" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-semibold tabular-nums text-zinc-900">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Harga Tukar Poin</label>
                            <input type="number" name="harga_tukar_poin" value="{{ old('harga_tukar_poin', 50) }}" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-semibold tabular-nums text-zinc-900">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Berlaku Mulai</label>
                            <input type="datetime-local" name="berlaku_mulai" value="{{ old('berlaku_mulai', now()->format('Y-m-d\TH:i')) }}" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-xs font-medium text-zinc-900">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1.5">Batas Waktu (Berakhir Pada) <span class="text-rose-600">*</span></label>
                            <input type="datetime-local" name="berlaku_sampai" value="{{ old('berlaku_sampai', now()->addDays(7)->endOfDay()->format('Y-m-d\TH:i')) }}" min="{{ now()->format('Y-m-d\TH:i') }}" required class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-xs font-medium text-zinc-900">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Deskripsi Singkat (Opsional)</label>
                        <input type="text" name="deskripsi" value="{{ old('deskripsi') }}" placeholder="Potongan spesial untuk menu pilihan Sembada" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900">
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t border-zinc-100">
                        <button type="button" @click="modalVoucher = false" class="px-4 py-2 rounded-lg border border-zinc-200 font-medium text-zinc-700 hover:bg-zinc-50">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white font-semibold">Terbitkan Voucher</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.admin>
