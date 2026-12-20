<?php

declare(strict_types=1);

namespace App\Livewire\Pelanggan;

use App\Enums\LayananPesanan;
use App\Enums\MetodeBayar;
use App\Models\Alamat;
use App\Models\ItemKeranjang;
use App\Models\Keranjang;
use App\Models\Meja;
use App\Models\Outlet;
use App\Models\ZonaPengiriman;
use App\Services\Loyalitas\VoucherService;
use App\Services\Pesanan\BuatPesanan;
use App\Services\Pesanan\HitungTotal;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.pelanggan')]
#[Title('Checkout Pesanan · Sembada Caffe & Eatery')]
class CheckoutWizard extends Component
{
    public string $jenis_layanan = 'dine_in';
    public ?string $meja_id = null;
    public ?string $outlet_id = null;
    public ?string $alamat_id = null;
    public string $label_alamat_baru = 'Rumah';
    public string $alamat_manual = '';
    public string $kecamatan = '';
    public string $kota_kabupaten = '';
    public string $kode_pos = '';
    public string $patokan = '';
    public bool $simpan_alamat_baru = true;
    public bool $modal_alamat_baru = false;
    public float $jarak_km = 2.5;
    public ?float $titik_lat = -6.27855;
    public ?float $titik_lng = 106.86242;
    public string $mode_waktu_ambil = 'segera';
    public string $jam_ambil = '16:30';
    public string $waktu_ambil = 'Segera (15-20 Menit)';
    public string $metode_ambil = 'counter';
    public bool $bawa_tumbler = false;
    public bool $perlu_paper_bag = false;
    public bool $tanpa_sedotan = true;
    public string $waktu_saji = 'sajikan_langsung';
    public string $nama_pemesan = '';
    public string $telepon_pemesan = '';
    public string $email_pemesan = '';
    public string $metode_bayar = 'qris';
    public string $kode_voucher = '';
    public ?string $pesan_voucher = null;
    public bool $voucher_sukses = false;
    public string $catatan = '';

    public function mount(): void
    {
        $user = auth()->user();
        if ($user !== null) {
            $this->nama_pemesan = $user->nama;
            $this->telepon_pemesan = (string) ($user->telepon ?? '');
            $this->email_pemesan = $user->email;
            $alamatUtama = Alamat::query()->where('user_id', $user->id)->where('utama', true)->first();
            if ($alamatUtama) {
                $this->alamat_id = $alamatUtama->id;
                $this->jarak_km = (float) $alamatUtama->estimasi_jarak_km;
            }
        }

        if (empty($this->telepon_pemesan) && session()->has('pelanggan_telepon')) {
            $this->telepon_pemesan = (string) session('pelanggan_telepon');
        }
        if (empty($this->nama_pemesan) && session()->has('pelanggan_nama')) {
            $this->nama_pemesan = (string) session('pelanggan_nama');
        }
        if (empty($this->email_pemesan) && session()->has('pelanggan_email')) {
            $this->email_pemesan = (string) session('pelanggan_email');
        }

        $keranjang = $this->ambilKeranjang();
        $layananAwal = session('layanan_terpilih', $keranjang->jenis_layanan ?? 'dine_in');
        $this->jenis_layanan = $layananAwal === 'take_away' ? 'pick_up' : $layananAwal;
        $this->meja_id = session('meja_terpilih_id', $keranjang->meja_id);
        $this->catatan = (string) ($keranjang->catatan_pesanan ?? '');

        if ($keranjang->voucher) {
            $sudahDipakai = $user !== null && \App\Models\VoucherMember::query()
                ->where('user_id', $user->id)
                ->where('voucher_id', $keranjang->voucher->id)
                ->where('status', 'terpakai')
                ->count() >= (int) $keranjang->voucher->batas_per_user;

            if ($sudahDipakai) {
                $keranjang->update(['voucher_id' => null]);
                $this->kode_voucher = '';
                $this->pesan_voucher = 'Voucher telah digunakan.';
                $this->voucher_sukses = false;
            } else {
                $this->kode_voucher = $keranjang->voucher->kode;
                $this->pesan_voucher = "Diskon Member Terverifikasi ({$keranjang->voucher->kode})";
                $this->voucher_sukses = true;
            }
        }

        if ($this->meja_id === null) {
            $mejaPertama = Meja::query()->where('status', 'tersedia')->first();
            $this->meja_id = $mejaPertama?->id;
        }

        $outletPertama = Outlet::query()->orderByDesc('utama')->first();
        $this->outlet_id = $outletPertama?->id;
    }

    public function updatedJenisLayanan(string $nilai): void
    {
        if ($nilai === LayananPesanan::Delivery->value && $this->metode_bayar === MetodeBayar::BayarDiKasir->value) {
            $this->metode_bayar = MetodeBayar::Qris->value;
        }
    }

    public function updatedAlamatId(?string $id): void
    {
        if ($id) {
            $alamat = Alamat::query()->find($id);
            if ($alamat) {
                $this->jarak_km = (float) $alamat->estimasi_jarak_km;
                $this->titik_lat = $alamat->latitude !== null ? (float) $alamat->latitude : $this->titik_lat;
                $this->titik_lng = $alamat->longitude !== null ? (float) $alamat->longitude : $this->titik_lng;
                $this->alamat_manual = '';
                $this->kota_kabupaten = '';
                $this->kode_pos = '';
                $this->dispatch('sync-peta-checkout', lat: $this->titik_lat, lng: $this->titik_lng, jarak: $this->jarak_km);
            }
        }
    }

    public function updatedAlamatManual(string $nilai): void
    {
        if (trim($nilai) !== '') {
            $this->alamat_id = null;
        }
    }

    public function updatedKodeVoucher(): void
    {
        $this->voucher_sukses = false;
        $this->pesan_voucher = null;
    }

    public function pilihAlamat(?string $id): void
    {
        if ($id) {
            $this->alamat_id = $id;
            $this->updatedAlamatId($id);
            return;
        }

        $this->alamat_id = null;
        $this->label_alamat_baru = 'Rumah';
        $this->alamat_manual = '';
        $this->kecamatan = '';
        $this->kota_kabupaten = '';
        $this->kode_pos = '';
        $this->patokan = '';
        $this->jarak_km = 2.5;
        $this->dispatch('fokus-alamat-baru');
    }

    public function updateTitikLokasi(
        float $lat,
        float $lng,
        float $jarak,
        string $labelAlamat = '',
        string $kecamatan = '',
        string $kota = '',
        string $kodePos = ''
    ): void {
        $this->titik_lat = $lat;
        $this->titik_lng = $lng;
        $this->jarak_km = max(0.5, round($jarak, 1));
        $this->alamat_id = null;

        if (trim($labelAlamat) !== '') {
            $this->alamat_manual = trim($labelAlamat);
        }
        if (trim($kecamatan) !== '') {
            $this->kecamatan = trim($kecamatan);
        }
        if (trim($kota) !== '') {
            $this->kota_kabupaten = trim($kota);
        }
        if (trim($kodePos) !== '') {
            $this->kode_pos = trim($kodePos);
        }
    }

    public function bukaModalAlamatBaru(bool $reset = true): void
    {
        if ($reset) {
            $this->label_alamat_baru = 'Rumah';
            $this->alamat_manual = '';
            $this->kecamatan = '';
            $this->kota_kabupaten = '';
            $this->kode_pos = '';
            $this->patokan = '';
            $this->jarak_km = 2.5;
        }
        $this->modal_alamat_baru = true;
        $this->dispatch('buka-peta-modal');
    }

    public function tutupModalAlamatBaru(): void
    {
        $this->modal_alamat_baru = false;
    }

    public function terapkanAlamatBaru(): void
    {
        $user = auth()->user();

        if ($user !== null && $this->simpan_alamat_baru) {
            $this->validate([
                'label_alamat_baru' => ['required', 'string', 'max:50'],
                'alamat_manual' => ['required', 'string', 'max:500'],
                'kecamatan' => ['required', 'string', 'max:100'],
            ], [
                'label_alamat_baru.required' => 'Label alamat wajib diisi (misal: Rumah / Kantor).',
                'alamat_manual.required' => 'Detail alamat lengkap wajib diisi.',
                'kecamatan.required' => 'Kecamatan wajib diisi.',
            ]);

            $belumPunya = !Alamat::query()->where('user_id', $user->id)->exists();
            $alamat = Alamat::query()->create([
                'user_id' => $user->id,
                'label' => trim($this->label_alamat_baru),
                'nama_penerima' => trim($this->nama_pemesan) ?: $user->nama,
                'telepon_penerima' => trim($this->telepon_pemesan) ?: ($user->telepon ?? '-'),
                'alamat_lengkap' => trim($this->alamat_manual),
                'kecamatan' => trim($this->kecamatan),
                'kota' => trim($this->kota_kabupaten) ?: 'Jakarta',
                'kode_pos' => trim($this->kode_pos),
                'patokan' => trim($this->patokan) ?: null,
                'latitude' => $this->titik_lat,
                'longitude' => $this->titik_lng,
                'estimasi_jarak_km' => $this->jarak_km,
                'utama' => $belumPunya,
            ]);

            $this->alamat_id = $alamat->id;
            $this->alamat_manual = '';
            $this->kecamatan = '';
            $this->kota_kabupaten = '';
            $this->kode_pos = '';
            $this->patokan = '';
            $this->modal_alamat_baru = false;
            $this->dispatch('sync-peta-checkout', lat: $this->titik_lat, lng: $this->titik_lng, jarak: $this->jarak_km);
            $this->dispatch('toast', pesan: "Alamat \"{$alamat->label}\" berhasil disimpan & dipilih!", tipe: 'sukses');
            return;
        }

        $this->validate([
            'alamat_manual' => ['required', 'string', 'max:500'],
        ], [
            'alamat_manual.required' => 'Detail alamat lengkap wajib diisi.',
        ]);

        $this->alamat_id = null;
        $this->modal_alamat_baru = false;
        $this->dispatch('sync-peta-checkout', lat: $this->titik_lat, lng: $this->titik_lng, jarak: $this->jarak_km);
        $this->dispatch('toast', pesan: 'Alamat pengiriman baru berhasil diterapkan!', tipe: 'sukses');
    }

    public function pakaiKodeCepat(string $kode, VoucherService $voucherService): void
    {
        $this->kode_voucher = $kode;
        $this->terapkanVoucher($voucherService);
    }

    public function ambilKeranjang(): Keranjang
    {
        $keranjang = Keranjang::with(['items.produk', 'items.varian', 'voucher'])
            ->firstOrCreate([
                'user_id' => auth()->id(),
                'session_id' => auth()->check() ? null : session()->getId(),
            ]);

        session(['keranjang_id' => $keranjang->id]);

        return $keranjang;
    }

    public function terapkanVoucher(VoucherService $voucherService): void
    {
        $kode = strtoupper(trim($this->kode_voucher));
        $keranjang = $this->ambilKeranjang();

        if ($kode === '') {
            $keranjang->update(['voucher_id' => null]);
            $this->pesan_voucher = null;
            $this->voucher_sukses = false;
            return;
        }

        $subtotal = (int) $keranjang->items->sum(fn (ItemKeranjang $i) => $i->subtotal());

        try {
            $voucher = $voucherService->validasiKode($kode, $subtotal, auth()->user());
            $keranjang->update(['voucher_id' => $voucher->id]);
            $this->kode_voucher = $voucher->kode;
            $potongan = $voucher->hitungPotongan($subtotal);
            $this->pesan_voucher = "Diskon Voucher {$voucher->kode} (-" . format_rupiah($potongan) . ')';
            $this->voucher_sukses = true;
        } catch (ValidationException $e) {
            $keranjang->update(['voucher_id' => null]);
            $this->pesan_voucher = collect($e->errors())->flatten()->first() ?? 'Voucher tidak valid.';
            $this->voucher_sukses = false;
        }
    }

    public function buatPesananSekarang(BuatPesanan $buatPesanan): void
    {
        $this->validate([
            'nama_pemesan' => ['required', 'string', 'max:120'],
            'telepon_pemesan' => ['required', 'string', 'min:9', 'max:30'],
            'jenis_layanan' => ['required', 'in:dine_in,pick_up,delivery'],
            'metode_bayar' => ['required', 'string'],
        ]);

        if ($this->jenis_layanan === 'pick_up' && $this->mode_waktu_ambil === 'jadwal') {
            if (!preg_match('/^(\d{2}):(\d{2})$/', $this->jam_ambil, $m)) {
                $this->addError('jam_ambil', 'Format jadwal waktu ambil tidak valid.');
                return;
            }
            $totalMenit = ((int) $m[1]) * 60 + ((int) $m[2]);
            if ($totalMenit < (13 * 60 + 30) || $totalMenit > (22 * 60 + 45)) {
                $this->addError('jam_ambil', 'Jadwal waktu ambil hanya tersedia pukul 13:30 - 22:45 WIB.');
                return;
            }
        }

        session([
            'pelanggan_telepon' => $this->telepon_pemesan,
            'pelanggan_nama' => $this->nama_pemesan,
            'pelanggan_email' => $this->email_pemesan,
        ]);

        $keranjang = $this->ambilKeranjang();

        $alamatManualClean = trim($this->alamat_manual);
        $alamatGabung = $alamatManualClean;
        if ($alamatGabung !== '') {
            $extra = collect([
                trim($this->kecamatan) !== '' ? 'Kec. ' . trim($this->kecamatan) : null,
                trim($this->kota_kabupaten) ?: null,
                trim($this->kode_pos) ?: null,
            ])->filter()->implode(', ');
            if ($extra !== '') {
                $alamatGabung .= ' — ' . $extra;
            }
            if (trim($this->patokan) !== '') {
                $alamatGabung .= ' (Patokan: ' . trim($this->patokan) . ')';
            }
        }

        $alamatIdFinal = $alamatManualClean !== '' ? null : $this->alamat_id;

        if (
            $this->jenis_layanan === 'delivery'
            && $alamatIdFinal === null
            && $alamatManualClean !== ''
            && $this->simpan_alamat_baru
            && auth()->check()
        ) {
            $user = auth()->user();
            $belumPunya = !Alamat::query()->where('user_id', $user->id)->exists();
            $alamatTersimpan = Alamat::query()->create([
                'user_id' => $user->id,
                'label' => trim($this->label_alamat_baru) ?: 'Alamat Baru',
                'nama_penerima' => trim($this->nama_pemesan),
                'telepon_penerima' => trim($this->telepon_pemesan),
                'alamat_lengkap' => $alamatManualClean,
                'kecamatan' => trim($this->kecamatan) ?: '-',
                'kota' => trim($this->kota_kabupaten) ?: 'Jakarta',
                'kode_pos' => trim($this->kode_pos),
                'patokan' => trim($this->patokan) ?: null,
                'latitude' => $this->titik_lat,
                'longitude' => $this->titik_lng,
                'estimasi_jarak_km' => $this->jarak_km,
                'utama' => $belumPunya,
            ]);
            $alamatIdFinal = $alamatTersimpan->id;
        }
        $kodeVoucherFinal = ($this->pesan_voucher !== null && !$this->voucher_sukses)
            ? ''
            : trim($this->kode_voucher);

        $catatanTambahan = [];
        if (trim($this->catatan) !== '') {
            $catatanTambahan[] = trim($this->catatan);
        }

        $waktuAmbilFinal = $this->waktu_ambil;
        if ($this->jenis_layanan === 'dine_in') {
            $catatanTambahan[] = $this->waktu_saji === 'pastry_bersamaan'
                ? 'Penyajian: Kopi & Pastry bersamaan'
                : 'Penyajian: Sajikan langsung';
        } elseif ($this->jenis_layanan === 'pick_up') {
            $waktuAmbilFinal = $this->mode_waktu_ambil === 'jadwal'
                ? "Dijadwalkan {$this->jam_ambil} WIB"
                : 'Segera (15-20 Menit)';
            $catatanTambahan[] = $this->metode_ambil === 'curbside'
                ? 'Ambil: Curbside Pick-Up'
                : 'Ambil: Counter Pick-Up';
            if ($this->bawa_tumbler) {
                $catatanTambahan[] = 'Bawa Tumbler Sendiri (+50 Poin)';
            }
            if ($this->perlu_paper_bag) {
                $catatanTambahan[] = 'Perlu Paper Bag Ramah Lingkungan';
            }
            if ($this->tanpa_sedotan) {
                $catatanTambahan[] = 'Tanpa Sedotan/Cutlery Plastik';
            }
        }

        $pesanan = $buatPesanan->dariKeranjang($keranjang, [
            'jenis_layanan' => $this->jenis_layanan,
            'outlet_id' => $this->outlet_id,
            'meja_id' => $this->meja_id,
            'alamat_id' => $alamatIdFinal,
            'alamat_manual' => $alamatGabung,
            'jarak_km' => $this->jarak_km,
            'waktu_ambil' => $waktuAmbilFinal,
            'nama_pemesan' => $this->nama_pemesan,
            'telepon_pemesan' => $this->telepon_pemesan,
            'email_pemesan' => $this->email_pemesan,
            'metode_bayar' => $this->metode_bayar,
            'kode_voucher' => $kodeVoucherFinal,
            'catatan' => implode(' • ', $catatanTambahan),
        ], auth()->user());

        $this->redirectRoute('pelanggan.pembayaran', ['kode' => $pesanan->kode]);
    }

    public function render(HitungTotal $hitungTotal): View
    {
        $keranjang = $this->ambilKeranjang();
        $subtotal = (int) $keranjang->items->sum(fn (ItemKeranjang $i) => $i->subtotal());
        $diskon = $keranjang->voucher ? $keranjang->voucher->hitungPotongan($subtotal) : 0;
        $layananEnum = LayananPesanan::tryFrom($this->jenis_layanan) ?? LayananPesanan::DineIn;
        $ongkir = $layananEnum === LayananPesanan::Delivery
            ? ZonaPengiriman::hitungOngkirUntukJarak((float) $this->jarak_km)
            : 0;

        $rincian = $hitungTotal->hitung(
            subtotalProduk: $subtotal,
            jenisLayanan: $layananEnum,
            diskonVoucher: $diskon,
            ongkosKirim: $ongkir,
            tierMember: auth()->user()?->member?->tier
        );

        $daftarMeja = Meja::query()->orderBy('nomor_meja')->get();
        $mejaIndoor = $daftarMeja->first(fn ($m) => str_contains(strtolower((string) $m->area), 'indoor')) ?? $daftarMeja->first();
        $mejaOutdoor = $daftarMeja->first(fn ($m) => str_contains(strtolower((string) $m->area), 'outdoor'))
            ?? $daftarMeja->first(fn ($m) => $mejaIndoor === null || $m->id !== $mejaIndoor->id)
            ?? $daftarMeja->last();

        $opsiAreaSantap = collect([
            ['id' => $mejaIndoor?->id, 'label' => 'Indoor'],
            ['id' => $mejaOutdoor?->id, 'label' => 'Outdoor'],
        ])->filter(fn ($item) => !empty($item['id']))->values();

        if ($opsiAreaSantap->isNotEmpty() && !$opsiAreaSantap->pluck('id')->contains($this->meja_id)) {
            $mejaTerpilih = $daftarMeja->firstWhere('id', $this->meja_id);
            $isOutdoor = $mejaTerpilih && str_contains(strtolower((string) $mejaTerpilih->area), 'outdoor');
            $this->meja_id = $isOutdoor ? ($mejaOutdoor?->id ?? $mejaIndoor?->id) : ($mejaIndoor?->id ?? $mejaOutdoor?->id);
        }

        $opsiJamAmbil = [];
        for ($menit = 13 * 60 + 30; $menit <= 22 * 60 + 45; $menit += 15) {
            $opsiJamAmbil[] = sprintf('%02d:%02d', intdiv($menit, 60), $menit % 60);
        }
        if (!in_array($this->jam_ambil, $opsiJamAmbil, true)) {
            $this->jam_ambil = $opsiJamAmbil[0];
        }

        $daftarOutlet = Outlet::query()->orderByDesc('utama')->get();
        $daftarAlamat = auth()->check()
            ? Alamat::query()->where('user_id', auth()->id())->get()
            : collect();
        $daftarZona = ZonaPengiriman::query()->where('aktif', true)->orderBy('jarak_min_km')->get();

        return view('livewire.pelanggan.checkout-wizard', compact(
            'keranjang',
            'rincian',
            'daftarMeja',
            'opsiAreaSantap',
            'opsiJamAmbil',
            'daftarOutlet',
            'daftarAlamat',
            'daftarZona'
        ));
    }
}
