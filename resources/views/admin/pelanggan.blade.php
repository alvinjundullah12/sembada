<x-layouts.admin title="Pelanggan & Promo · Sembada ERP">
    <div
        x-data="{
            tab: '{{ $tabAktif }}',
            cari: '',
            filterTier: 'semua',
            modalGabung: false,
            modalKelola: false,
            memberTerpilih: null,
            modalKampanye: false,
            modalVoucher: false
        }"
        @keydown.escape.window="modalGabung = false; modalKelola = false; modalKampanye = false; modalVoucher = false"
        class="space-y-6"
    >
        <!-- Header Halaman -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-zinc-900">Pelanggan &amp; Promo Loyalitas</h1>
                <p class="text-sm text-zinc-500 mt-1">Kelola data keanggotaan member, tingkat tier, poin loyalitas, serta penerbitan voucher &amp; kampanye siaran CRM.</p>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <!-- Aksi Tab Member -->
                <template x-if="tab === 'member'">
                    <button type="button" @click="modalGabung = true" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-50 text-[13px] font-medium text-zinc-700 transition shadow-sm cursor-pointer">
                        <svg class="w-4 h-4 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                        <span>Gabungkan Akun Duplikat</span>
                    </button>
                </template>

                <!-- Aksi Tab CRM & Voucher -->
                <template x-if="tab === 'crm'">
                    <div class="flex items-center gap-2">
                        <button type="button" @click="modalVoucher = true" class="px-3.5 py-2 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-50 text-[13px] font-medium text-zinc-700 transition shadow-sm cursor-pointer">
                            + Terbitkan Voucher Baru
                        </button>
                        <button type="button" @click="modalKampanye = true" class="px-4 py-2 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white text-[13px] font-semibold transition shadow-sm cursor-pointer">
                            + Kirim Kampanye Member
                        </button>
                    </div>
                </template>
            </div>
        </div>

        <!-- Tab Bar Navigasi Sub-Halaman -->
        <div class="border-b border-zinc-200/80 -mx-4 sm:-mx-6 px-4 sm:px-6">
            <nav class="flex space-x-6" aria-label="Tabs">
                <button
                    type="button"
                    @click="tab = 'member'; window.history.replaceState(null, null, '?tab=member')"
                    :class="tab === 'member' ? 'border-[#78533B] text-[#78533B] font-semibold' : 'border-transparent text-zinc-500 hover:text-zinc-700 hover:border-zinc-300 font-medium'"
                    class="py-3 px-1 border-b-2 text-sm transition flex items-center gap-2 cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>Tab 1: Data Pelanggan &amp; Member</span>
                    <span class="ml-1.5 px-2 py-0.5 rounded-full text-xs bg-zinc-100 text-zinc-600 font-medium tabular-nums">{{ $ringkasanMember['total'] }}</span>
                </button>

                <button
                    type="button"
                    @click="tab = 'crm'; window.history.replaceState(null, null, '?tab=crm')"
                    :class="tab === 'crm' ? 'border-[#78533B] text-[#78533B] font-semibold' : 'border-transparent text-zinc-500 hover:text-zinc-700 hover:border-zinc-300 font-medium'"
                    class="py-3 px-1 border-b-2 text-sm transition flex items-center gap-2 cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                    <span>Tab 2: CRM &amp; Voucher Promo</span>
                    <span class="ml-1.5 px-2 py-0.5 rounded-full text-xs bg-amber-50 text-amber-700 border border-amber-200/60 font-medium tabular-nums">{{ $daftarVoucher->where('aktif', true)->count() }}</span>
                </button>
            </nav>
        </div>

        <!-- ========================================== -->
        <!-- TAB 1: DATA PELANGGAN & MEMBER             -->
        <!-- ========================================== -->
        <div x-show="tab === 'member'" class="space-y-6">
            <!-- Tier Summary KPIs -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <x-kpi-card judul="Total Member Terdaftar" :nilai="$ringkasanMember['total'] . ' Akun'" subteks="Semua tier aktif Sembada" />
                <x-kpi-card judul="Gold Member" :nilai="$ringkasanMember['gold'] . ' Member'" aksen="hijau" subteks="Perolehan poin 2x setiap belanja" />
                <x-kpi-card judul="Silver Member" :nilai="$ringkasanMember['silver'] . ' Member'" subteks="Perolehan poin 1.5x per transaksi" />
                <x-kpi-card judul="Bronze Member" :nilai="$ringkasanMember['bronze'] . ' Member'" subteks="Anggota baru & reguler" />
            </div>

            <!-- Search & Filter -->
            <div class="bg-white rounded-xl border border-zinc-200/90 p-4 flex flex-col sm:flex-row items-center justify-between gap-3 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                <div class="flex items-center gap-1.5 text-xs font-medium">
                    <button type="button" @click="filterTier = 'semua'" :class="filterTier === 'semua' ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition cursor-pointer">Semua</button>
                    <button type="button" @click="filterTier = 'gold'" :class="filterTier === 'gold' ? 'bg-amber-600 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition cursor-pointer">Gold</button>
                    <button type="button" @click="filterTier = 'silver'" :class="filterTier === 'silver' ? 'bg-zinc-700 text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition cursor-pointer">Silver</button>
                    <button type="button" @click="filterTier = 'bronze'" :class="filterTier === 'bronze' ? 'bg-[#78533B] text-white' : 'bg-zinc-100 text-zinc-600 hover:text-zinc-900'" class="px-3 py-1.5 rounded-lg transition cursor-pointer">Bronze</button>
                </div>
                <div class="relative w-full sm:w-72">
                    <input type="text" x-model="cari" placeholder="Cari nama, email, atau kode member..." class="w-full pl-9 pr-4 py-2 rounded-lg border border-zinc-200 bg-zinc-50 text-[13px] text-zinc-900 placeholder-zinc-400 focus:border-[#78533B] focus:bg-white focus:outline-none">
                    <svg class="w-4 h-4 text-zinc-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>

            <!-- Customers Table -->
            <div class="bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-x-auto">
                <table class="w-full text-left text-[13px] border-collapse">
                    <thead>
                        <tr class="border-b border-zinc-200 bg-zinc-50/80 text-xs font-medium text-zinc-500">
                            <th class="py-3 px-4">Nama &amp; Kontak</th>
                            <th class="py-3 px-4">Kode Member</th>
                            <th class="py-3 px-4 text-center">Tier Loyalitas</th>
                            <th class="py-3 px-4 text-right">Poin Aktif</th>
                            <th class="py-3 px-4 text-right">Total Belanja</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @forelse($daftarMember as $u)
                            @php $tierVal = $u->member?->tier?->value ?? 'bronze'; @endphp
                            <tr
                                x-show="(filterTier === 'semua' || filterTier === '{{ $tierVal }}') && (!cari || '{{ strtolower($u->nama . ' ' . $u->email . ' ' . ($u->member?->kode_member ?? '')) }}'.includes(cari.toLowerCase()))"
                                class="hover:bg-zinc-50/70 transition"
                            >
                                <td class="p-4">
                                    <span class="font-medium text-zinc-900 block">{{ $u->nama }}</span>
                                    <span class="text-zinc-500 text-xs">{{ $u->email }} &middot; <span class="font-mono font-medium">{{ $u->telepon ?? '-' }}</span></span>
                                </td>
                                <td class="p-4 font-mono text-xs font-semibold text-[#78533B]">{{ $u->member?->kode_member ?? '-' }}</td>
                                <td class="p-4 text-center">
                                    <span class="px-2.5 py-0.5 rounded-md text-xs font-medium border capitalize {{ $tierVal === 'gold' ? 'bg-amber-50 border-amber-200 text-amber-800' : ($tierVal === 'silver' ? 'bg-zinc-100 border-zinc-200 text-zinc-700' : 'bg-orange-50 border-orange-200 text-[#78533B]') }}">
                                        {{ $tierVal }}
                                    </span>
                                </td>
                                <td class="p-4 text-right font-semibold text-zinc-900 tabular-nums">{{ number_format($u->member?->poin_aktif ?? 0) }} Poin</td>
                                <td class="p-4 text-right font-semibold text-zinc-900 tabular-nums">{{ format_rupiah($u->member?->total_belanja_rupiah ?? 0) }}</td>
                                <td class="p-4 text-center">
                                    <button
                                        type="button"
                                        @click="memberTerpilih = {
                                            id: '{{ $u->id }}',
                                            nama: '{{ addslashes($u->nama) }}',
                                            email: '{{ addslashes($u->email) }}',
                                            telepon: '{{ addslashes($u->telepon ?? '-') }}',
                                            kode_member: '{{ addslashes($u->member?->kode_member ?? 'MBR-BARU') }}',
                                            tier: '{{ $tierVal }}',
                                            poin_aktif: {{ (int) ($u->member?->poin_aktif ?? 0) }},
                                            total_belanja: '{{ format_rupiah($u->member?->total_belanja_rupiah ?? 0) }}',
                                            url_update: '{{ route('admin.pelanggan.member', $u) }}'
                                        }; modalKelola = true"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-50 text-xs font-semibold text-zinc-700 hover:text-zinc-900 transition shadow-sm cursor-pointer"
                                    >
                                        <svg class="w-3.5 h-3.5 text-[#78533B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        <span>Kelola</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-10 text-center text-zinc-500">Belum ada pelanggan terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if($daftarMember->hasPages())
                    <div class="p-4 border-t border-zinc-100">{{ $daftarMember->links() }}</div>
                @endif
            </div>
        </div>

        <!-- ========================================== -->
        <!-- TAB 2: CRM & VOUCHER PROMO                 -->
        <!-- ========================================== -->
        <div x-show="tab === 'crm'" x-cloak class="space-y-6">
            <!-- CRM KPIs -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <x-kpi-card judul="Total Member CRM" :nilai="$ringkasanMember['total'] . ' Member'" :subteks="'Gold: ' . $ringkasanMember['gold'] . ' · Silver: ' . $ringkasanMember['silver'] . ' · Bronze: ' . $ringkasanMember['bronze']" />
                <x-kpi-card judul="Poin Member Aktif" :nilai="number_format($totalPoinSirkulasi) . ' Poin'" aksen="hijau" subteks="Siap ditukarkan voucher di katalog poin" />
                <x-kpi-card judul="Kampanye Terkirim" :nilai="$daftarKampanye->count() . ' Siaran'" subteks="Total penerima: {{ $daftarKampanye->sum('total_penerima') }} member" />
                <x-kpi-card judul="Voucher Diterbitkan" :nilai="$daftarVoucher->where('aktif', true)->count() . ' Promo'" subteks="{{ $totalKlaimVoucher }} kali diklaim pelanggan" />
            </div>

            <!-- Active Campaigns + Vouchers Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <!-- Riwayat Kampanye CRM -->
                <div class="lg:col-span-6 bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
                    <div class="px-5 py-4 border-b border-zinc-100 flex items-center justify-between">
                        <div>
                            <h2 class="text-base font-semibold text-zinc-900">Riwayat Kampanye CRM</h2>
                            <p class="text-xs text-zinc-500 mt-0.5">Siaran pesan promosi langsung ke segmen member loyalitas</p>
                        </div>
                        <button type="button" @click="modalKampanye = true" class="text-xs font-semibold text-[#78533B] hover:underline cursor-pointer">+ Buat Siaran</button>
                    </div>
                    <div class="divide-y divide-zinc-100 text-[13px]">
                        @forelse($daftarKampanye as $k)
                            <div class="p-4 space-y-1.5 hover:bg-zinc-50/50 transition">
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

                <!-- Daftar Voucher & Tukar Poin -->
                <div class="lg:col-span-6 bg-white rounded-xl border border-zinc-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
                    <div class="px-5 py-4 border-b border-zinc-100 flex items-center justify-between">
                        <div>
                            <h2 class="text-base font-semibold text-zinc-900">Daftar Voucher &amp; Tukar Poin</h2>
                            <p class="text-xs text-zinc-500 mt-0.5">Kode promo diskon dan kupon penukaran poin member</p>
                        </div>
                        <button type="button" @click="modalVoucher = true" class="text-xs font-semibold text-[#78533B] hover:underline cursor-pointer">+ Tambah Kode</button>
                    </div>
                    <div class="divide-y divide-zinc-100 text-[13px]">
                        @forelse($daftarVoucher as $v)
                            <div class="p-4 flex items-center justify-between gap-3 hover:bg-zinc-50/50 transition {{ $v->sudahKedaluwarsa() ? 'opacity-65 bg-zinc-50/60' : '' }}">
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
        </div>

        <!-- ========================================== -->
        <!-- MODALS                                     -->
        <!-- ========================================== -->

        <!-- Modal Merge Duplicate Account -->
        <div x-show="modalGabung" x-cloak @click.self="modalGabung = false" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/45 backdrop-blur-[2px] p-4">
            <div class="bg-white rounded-xl border border-zinc-200 w-full max-w-lg shadow-2xl overflow-hidden text-sm">
                <div class="px-6 py-4 border-b border-zinc-200 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-zinc-900">Gabungkan Akun Pelanggan Duplikat</h3>
                    <button type="button" @click="modalGabung = false" class="p-1.5 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-100 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form method="POST" action="{{ route('admin.pelanggan.gabung') }}" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Akun Utama (Dipertahankan)</label>
                        <select name="user_utama_id" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-900">
                            @foreach($semuaPelangganDropdown as $m)
                                <option value="{{ $m->id }}">{{ $m->nama }} ({{ $m->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Akun Duplikat (Akan Dilebur &amp; Dihapus)</label>
                        <select name="user_duplikat_id" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-900">
                            @foreach($semuaPelangganDropdown as $m)
                                <option value="{{ $m->id }}">{{ $m->nama }} ({{ $m->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1.5">Alasan Penggabungan (Audit Log)</label>
                        <input type="text" name="alasan" required minlength="5" placeholder="Contoh: Pelanggan memiliki 2 email aktif" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900">
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t border-zinc-100">
                        <button type="button" @click="modalGabung = false" class="px-4 py-2 rounded-lg border border-zinc-200 font-medium text-zinc-700 hover:bg-zinc-50 cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-zinc-900 hover:bg-[#78533B] text-white font-semibold cursor-pointer">Satukan Akun</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Kelola & Lihat Data Member -->
        <div x-show="modalKelola" x-cloak @click.self="modalKelola = false" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/45 backdrop-blur-[2px] p-4">
            <div class="bg-white rounded-xl border border-zinc-200 w-full max-w-lg shadow-2xl overflow-hidden text-sm" x-show="memberTerpilih">
                <div class="px-6 py-4 border-b border-zinc-200 flex items-center justify-between bg-zinc-50/70">
                    <div>
                        <h3 class="text-base font-semibold text-zinc-900">Kelola Keanggotaan Member</h3>
                        <p class="text-xs text-zinc-500 mt-0.5" x-text="memberTerpilih?.nama + ' (' + memberTerpilih?.kode_member + ')'"></p>
                    </div>
                    <button type="button" @click="modalKelola = false" class="p-1.5 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-100 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form method="POST" :action="memberTerpilih?.url_update" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')
                    <!-- Ringkasan Info Member -->
                    <div class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-200/80 grid grid-cols-2 gap-3 text-xs">
                        <div>
                            <span class="text-zinc-500 block">Email Pelanggan:</span>
                            <span class="font-medium text-zinc-900" x-text="memberTerpilih?.email"></span>
                        </div>
                        <div>
                            <span class="text-zinc-500 block">Nomor Telepon:</span>
                            <span class="font-mono font-medium text-zinc-900" x-text="memberTerpilih?.telepon"></span>
                        </div>
                        <div>
                            <span class="text-zinc-500 block">Total Akumulasi Belanja:</span>
                            <span class="font-bold text-[#78533B]" x-text="memberTerpilih?.total_belanja"></span>
                        </div>
                        <div>
                            <span class="text-zinc-500 block">Poin Aktif Saat Ini:</span>
                            <span class="font-bold text-zinc-900" x-text="memberTerpilih?.poin_aktif + ' Poin'"></span>
                        </div>
                    </div>

                    <!-- Update Tier -->
                    <div>
                        <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Tingkat / Tier Keanggotaan</label>
                        <select name="tier" x-model="memberTerpilih.tier" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-medium text-zinc-900 focus:border-[#78533B] focus:outline-none">
                            <option value="bronze">Bronze (Anggota Reguler)</option>
                            <option value="silver">Silver (Poin 1.5x)</option>
                            <option value="gold">Gold (Poin 2x &amp; VIP Priority)</option>
                        </select>
                    </div>

                    <!-- Penyesuaian Poin -->
                    <div>
                        <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Penyesuaian Poin Loyalitas (+ / -)</label>
                        <input type="number" name="poin_penyesuaian" placeholder="0 (Isi misal +50 untuk bonus, atau -20 untuk koreksi)" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900 focus:border-[#78533B] focus:outline-none">
                        <p class="text-[11px] text-zinc-500 mt-1">Kosongkan jika tidak ingin mengubah saldo poin saat ini.</p>
                    </div>

                    <!-- Alasan Perubahan -->
                    <div>
                        <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Catatan / Alasan Penyesuaian (Audit Log)</label>
                        <input type="text" name="alasan" placeholder="Contoh: Reward apresiasi kunjungan pelanggan setia" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900 focus:border-[#78533B] focus:outline-none">
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-zinc-100">
                        <button type="button" @click="modalKelola = false" class="px-4 py-2 rounded-lg border border-zinc-200 font-medium text-zinc-700 hover:bg-zinc-50 cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white font-semibold shadow-sm cursor-pointer">Simpan Perubahan Member</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Buat Kampanye -->
        <div x-show="modalKampanye" x-cloak @click.self="modalKampanye = false" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/45 backdrop-blur-[2px] p-4">
            <div class="bg-white rounded-xl border border-zinc-200 w-full max-w-lg shadow-2xl overflow-hidden text-sm">
                <div class="px-6 py-4 border-b border-zinc-200 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-zinc-900">Kirim Kampanye Promo Terjadwal</h3>
                    <button type="button" @click="modalKampanye = false" class="p-1.5 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-100 cursor-pointer">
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
                        <button type="button" @click="modalKampanye = false" class="px-4 py-2 rounded-lg border border-zinc-200 font-medium text-zinc-700 hover:bg-zinc-50 cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-zinc-900 hover:bg-[#78533B] text-white font-semibold cursor-pointer">Kirim Kampanye Sekarang</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Terbitkan Voucher -->
        <div x-show="modalVoucher" x-cloak @click.self="modalVoucher = false" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/45 backdrop-blur-[2px] p-4">
            <div class="bg-white rounded-xl border border-zinc-200 w-full max-w-lg shadow-2xl overflow-hidden text-sm">
                <div class="px-6 py-4 border-b border-zinc-200 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-zinc-900">Terbitkan Kode Voucher Baru</h3>
                    <button type="button" @click="modalVoucher = false" class="p-1.5 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-100 cursor-pointer">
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
                        <button type="button" @click="modalVoucher = false" class="px-4 py-2 rounded-lg border border-zinc-200 font-medium text-zinc-700 hover:bg-zinc-50 cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#78533B] hover:bg-[#5E402D] text-white font-semibold cursor-pointer">Terbitkan Voucher</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.admin>