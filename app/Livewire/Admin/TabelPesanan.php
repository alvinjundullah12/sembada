<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Enums\LayananPesanan;
use App\Enums\MetodeBayar;
use App\Enums\StatusPesanan;
use App\Enums\TierMember;
use App\Models\CounterKode;
use App\Models\ItemPesanan;
use App\Models\Meja;
use App\Models\Member;
use App\Models\Outlet;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\RiwayatStatus;
use App\Models\TiketRetur;
use App\Models\User;
use App\Services\Pesanan\HitungTotal;
use App\Services\Pesanan\UbahStatusPesanan;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TabelPesanan extends Component
{
    use WithPagination;

    #[Url(as: 'cari', except: '')]
    public string $cari = '';

    public string $filterStatus = '';
    public string $filterLayanan = '';
    public bool $modeAntreanBarista = false;

    public bool $modalPosManualTerbuka = false;
    public ?string $previewStrukKode = null;
    public string $posTipePelanggan = 'non_member'; // 'non_member' or 'member'
    public ?string $posMemberTerpilihId = null;
    public string $cariMember = '';
    public bool $modeCariMemberAktif = true;
    public bool $panelTambahMemberTerbuka = false;

    // Data registrasi member baru dari kasir:
    public string $baruMemberNama = '';
    public string $baruMemberTelepon = '';
    public string $baruMemberEmail = '';
    public string $baruMemberTier = 'bronze';

    public string $posNamaPemesan = 'Tamu Walk-In';
    public string $posTeleponPemesan = '081200000000';
    public string $posJenisLayanan = 'dine_in';
    public ?string $posMejaId = null;

    // Dynamic POS items list
    public array $posItems = [];

    // Fallbacks
    public string $posProdukId = '';
    public string $posNamaMenuLainnya = '';
    public ?int $posHargaMenuLainnya = null;
    public int $posQty = 1;

    public function mount(): void
    {
        $produkPertama = Produk::query()->where('tersedia', true)->first();
        $this->posProdukId = $produkPertama?->id ?? '';
        $mejaPertama = Meja::query()->first();
        $this->posMejaId = $mejaPertama?->id;

        $this->posItems = [
            [
                'produk_id' => $this->posProdukId,
                'nama_lainnya' => '',
                'harga_lainnya' => null,
                'qty' => 1,
            ],
        ];
    }

    public function bukaPreviewStruk(string $kode): void
    {
        $this->previewStrukKode = $kode;
    }

    public function tutupPreviewStruk(): void
    {
        $this->previewStrukKode = null;
    }

    public function bukaModalPosManual(): void
    {
        $this->modalPosManualTerbuka = true;
        $this->panelTambahMemberTerbuka = false;
        $this->posTipePelanggan = 'non_member';
        $this->posMemberTerpilihId = null;
        $this->cariMember = '';
        $this->modeCariMemberAktif = true;
        $this->posNamaPemesan = 'Tamu Walk-In';
        $this->posTeleponPemesan = '081200000000';
        $this->posJenisLayanan = 'dine_in';
        $mejaPertama = Meja::query()->first();
        $this->posMejaId = $mejaPertama?->id;

        $produkPertama = Produk::query()->where('tersedia', true)->first();
        $this->posProdukId = $produkPertama?->id ?? '';
        $this->posItems = [
            [
                'produk_id' => $this->posProdukId,
                'nama_lainnya' => '',
                'harga_lainnya' => null,
                'qty' => 1,
            ],
        ];
    }

    public function setTipePelanggan(string $tipe): void
    {
        $this->posTipePelanggan = $tipe;
        $this->panelTambahMemberTerbuka = false;

        if ($tipe === 'non_member') {
            $this->posMemberTerpilihId = null;
            $this->cariMember = '';
            $this->modeCariMemberAktif = true;
            if ($this->posNamaPemesan === '' || $this->posNamaPemesan === 'Tamu Walk-In') {
                $this->posNamaPemesan = 'Tamu Walk-In';
                $this->posTeleponPemesan = '081200000000';
            }
        } else {
            if ($this->posMemberTerpilihId) {
                $member = Member::with('user')->where('user_id', $this->posMemberTerpilihId)->first();
                if ($member && $member->user) {
                    $this->posNamaPemesan = $member->user->nama;
                    $this->posTeleponPemesan = $member->user->telepon ?? '081200000000';
                    $this->cariMember = $member->user->nama;
                    $this->modeCariMemberAktif = false;
                }
            } else {
                $this->modeCariMemberAktif = true;
            }
        }
    }

    public function pilihMember(string $userId): void
    {
        $member = Member::with('user')->where('user_id', $userId)->first();
        if ($member && $member->user) {
            $this->posMemberTerpilihId = (string) $member->user_id;
            $this->posNamaPemesan = $member->user->nama;
            $this->posTeleponPemesan = $member->user->telepon ?? '081200000000';
            $this->cariMember = $member->user->nama;
            $this->modeCariMemberAktif = false;
        }
    }

    public function batalPilihMember(): void
    {
        $this->posMemberTerpilihId = null;
        $this->cariMember = '';
        $this->modeCariMemberAktif = true;
    }

    public function bukaPencarianMember(): void
    {
        $this->modeCariMemberAktif = true;
    }

    public function getHasilPencarianMemberProperty()
    {
        $kueri = Member::with('user')->whereHas('user', fn($q) => $q->whereNull('deleted_at'));

        $kata = trim($this->cariMember);
        if ($kata !== '') {
            $wildcard = '%' . $kata . '%';
            $kueri->where(function ($q) use ($wildcard) {
                $q->where('kode_member', 'like', $wildcard)
                    ->orWhereHas('user', function ($uq) use ($wildcard) {
                        $uq->where('nama', 'like', $wildcard)
                            ->orWhere('telepon', 'like', $wildcard)
                            ->orWhere('email', 'like', $wildcard);
                    });
            });
        }

        return $kueri->take(8)->get();
    }

    public function updatedPosMemberTerpilihId(?string $val): void
    {
        if ($val) {
            $member = Member::with('user')->where('user_id', $val)->first();
            if ($member && $member->user) {
                $this->posNamaPemesan = $member->user->nama;
                $this->posTeleponPemesan = $member->user->telepon ?? '081200000000';
            }
        }
    }

    public function togglePanelTambahMember(): void
    {
        $this->panelTambahMemberTerbuka = !$this->panelTambahMemberTerbuka;
        if ($this->panelTambahMemberTerbuka) {
            $this->baruMemberNama = '';
            $this->baruMemberTelepon = '';
            $this->baruMemberEmail = '';
            $this->baruMemberTier = 'bronze';
        }
    }

    public function simpanMemberBaruDariKasir(): void
    {
        abort_if(auth()->user()?->adalahOwner(), 403, 'Akses dikunci: Owner hanya memiliki izin lihat saja (read-only).');

        $this->validate([
            'baruMemberNama' => ['required', 'string', 'max:120'],
            'baruMemberTelepon' => ['required', 'string', 'max:30'],
            'baruMemberEmail' => ['nullable', 'email', 'max:150'],
            'baruMemberTier' => ['required', 'in:bronze,silver,gold'],
        ], [
            'baruMemberNama.required' => 'Nama member wajib diisi.',
            'baruMemberTelepon.required' => 'Nomor HP/WhatsApp member wajib diisi.',
            'baruMemberEmail.email' => 'Format email tidak valid.',
        ]);

        $telp = trim($this->baruMemberTelepon);
        $telpClean = preg_replace('/\D+/', '', $telp) ?: '0812' . rand(10000000, 99999999);
        $email = trim($this->baruMemberEmail);
        if ($email === '') {
            $email = "member.{$telpClean}@sembada.local";
        }

        $user = User::query()->where('telepon', $telp)->orWhere('email', $email)->first();
        if ($user === null) {
            $user = User::query()->create([
                'nama' => trim($this->baruMemberNama),
                'email' => $email,
                'telepon' => $telp,
                'password' => \Illuminate\Support\Facades\Hash::make('sembada12345'),
                'peran' => \App\Enums\Peran::Pelanggan,
                'aktif' => true,
            ]);
        }

        $tierEnum = TierMember::tryFrom($this->baruMemberTier) ?? TierMember::Bronze;
        $member = Member::buatUntukUser($user);
        $member->update(['tier' => $tierEnum]);

        $this->posTipePelanggan = 'member';
        $this->posMemberTerpilihId = (string) $user->id;
        $this->posNamaPemesan = $user->nama;
        $this->posTeleponPemesan = $user->telepon;
        $this->cariMember = $user->nama;
        $this->modeCariMemberAktif = false;
        $this->panelTambahMemberTerbuka = false;

        $this->dispatch('toast', pesan: "Member {$user->nama} ({$tierEnum->label()}) berhasil didaftarkan & dipilih!");
    }

    public function tambahItemMenu(): void
    {
        $produkPertama = Produk::query()->where('tersedia', true)->first();
        $this->posItems[] = [
            'produk_id' => $produkPertama?->id ?? '',
            'nama_lainnya' => '',
            'harga_lainnya' => null,
            'qty' => 1,
        ];
    }

    public function hapusItemMenu(int $index): void
    {
        if (count($this->posItems) > 1) {
            unset($this->posItems[$index]);
            $this->posItems = array_values($this->posItems);
        }
    }

    public function getMemberTerpilihProperty(): ?Member
    {
        if (!$this->posMemberTerpilihId) {
            return null;
        }

        return Member::with('user')->where('user_id', $this->posMemberTerpilihId)->first();
    }

    public function getTotalEstimasiProperty(): array
    {
        $subtotal = 0;
        $semuaProdukMap = Produk::query()->whereIn('id', array_filter(array_column($this->posItems, 'produk_id')))->get()->keyBy('id');

        foreach ($this->posItems as $item) {
            $qty = max(1, (int) ($item['qty'] ?? 1));
            if (($item['produk_id'] ?? '') === 'lainnya') {
                $harga = (int) ($item['harga_lainnya'] ?? 0);
            } else {
                $pr = $semuaProdukMap->get($item['produk_id'] ?? '');
                $harga = (int) ($pr?->harga_dasar ?? 0);
            }
            $subtotal += ($harga * $qty);
        }

        $pajak = (int) round($subtotal * 0.11);
        $biayaLayanan = ($subtotal > 0 && $this->posJenisLayanan === 'delivery') ? 10000 : 0;
        $totalAkhir = $subtotal + $pajak + $biayaLayanan;

        return [
            'subtotal' => $subtotal,
            'pajak' => $pajak,
            'biaya_layanan' => $biayaLayanan,
            'total_akhir' => $totalAkhir,
        ];
    }

    public function updatingCari(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function updatingFilterLayanan(): void
    {
        $this->resetPage();
    }

    public function ubahStatusCepat(string $pesananId, string $statusTarget, UbahStatusPesanan $ubahStatusPesanan): void
    {
        abort_if(auth()->user()?->adalahOwner(), 403, 'Akses dikunci: Owner hanya memiliki izin lihat saja (read-only).');

        $pesanan = Pesanan::query()->findOrFail($pesananId);
        $statusEnum = StatusPesanan::from($statusTarget);

        if ($statusEnum === StatusPesanan::Lunas && $pesanan->pembayaran) {
            $pesanan->pembayaran->update([
                'status' => 'settlement',
                'dibayar_pada' => now(),
                'diverifikasi_oleh' => auth()->id(),
                'catatan_verifikasi' => 'Dikonfirmasi lunas oleh Kasir/Admin di dasbor pesanan.',
            ]);
        }

        $ubahStatusPesanan->eksekusi(
            pesanan: $pesanan,
            statusBaru: $statusEnum,
            catatan: 'Status diperbarui oleh ' . (auth()->user()?->nama ?? 'Kasir')
        );

        $this->dispatch('toast', pesan: "Pesanan {$pesanan->kode} diperbarui ke {$statusEnum->label()}.");
    }

    public function simpanPesananManualPos(HitungTotal $hitungTotal, UbahStatusPesanan $ubahStatusPesanan): void
    {
        abort_if(auth()->user()?->adalahOwner(), 403, 'Akses dikunci: Owner hanya memiliki izin lihat saja (read-only).');

        $this->validate([
            'posNamaPemesan' => ['required', 'string', 'max:120'],
            'posTeleponPemesan' => ['required', 'string', 'max:30'],
            'posJenisLayanan' => ['required', 'in:dine_in,pick_up,delivery'],
            'posItems' => ['required', 'array', 'min:1'],
            'posItems.*.qty' => ['required', 'integer', 'min:1', 'max:100'],
        ], [
            'posNamaPemesan.required' => 'Nama pemesan wajib diisi.',
            'posTeleponPemesan.required' => 'Nomor HP/WhatsApp wajib diisi.',
            'posItems.required' => 'Minimal pilih 1 menu.',
            'posItems.min' => 'Minimal pilih 1 menu.',
            'posItems.*.qty.min' => 'Jumlah menu minimal 1.',
        ]);

        if (empty($this->posItems)) {
            $this->addError('posItems', 'Minimal pilih 1 menu untuk pesanan kasir.');
            return;
        }

        // Tentukan pelanggan atau member
        $userPelanggan = null;
        if ($this->posTipePelanggan === 'member' && $this->posMemberTerpilihId) {
            $userPelanggan = User::query()->with('member')->find($this->posMemberTerpilihId);
        } else {
            $telp = trim($this->posTeleponPemesan);
            $telpClean = preg_replace('/\D+/', '', $telp);
            if ($telpClean !== '' && $telp !== '081200000000') {
                $userPelanggan = User::query()->where('telepon', $telp)->orWhere('telepon', $telpClean)->first();
                if ($userPelanggan === null) {
                    $nama = trim($this->posNamaPemesan);
                    $userPelanggan = User::query()->create([
                        'nama' => $nama,
                        'email' => "kasir.{$telpClean}@sembada.local",
                        'telepon' => $telp,
                        'password' => \Illuminate\Support\Facades\Hash::make('sembada12345'),
                        'peran' => \App\Enums\Peran::Pelanggan,
                        'aktif' => true,
                    ]);
                }
                Member::buatUntukUser($userPelanggan);
            }
        }

        // Proses setiap item menu pesanan
        $semuaProdukMap = Produk::query()->whereIn('id', array_filter(array_column($this->posItems, 'produk_id')))->get()->keyBy('id');
        $itemDataList = [];
        $subtotalSemua = 0;

        foreach ($this->posItems as $itemIndex => $item) {
            $qty = max(1, (int) ($item['qty'] ?? 1));
            if (($item['produk_id'] ?? '') === 'lainnya') {
                $namaMenu = trim((string) ($item['nama_lainnya'] ?? ''));
                $hargaMenu = (int) ($item['harga_lainnya'] ?? 0);
                if ($namaMenu === '' || $hargaMenu < 500) {
                    $this->addError("posItems.{$itemIndex}.nama_lainnya", 'Nama menu lainnya dan harga satuan wajib diisi minimal Rp 500.');
                    return;
                }

                $kategoriDefault = \App\Models\Kategori::query()->first();
                $slugMenu = \Illuminate\Support\Str::slug($namaMenu) ?: 'menu-khusus';

                $produk = Produk::firstOrCreate(
                    ['nama' => $namaMenu],
                    [
                        'kategori_id' => $kategoriDefault?->id,
                        'sku' => 'MNU-' . strtoupper(\Illuminate\Support\Str::random(6)),
                        'slug' => $slugMenu . '-' . uniqid(),
                        'deskripsi' => 'Menu kustom dari transaksi POS Kasir.',
                        'harga_dasar' => $hargaMenu,
                        'tersedia' => true,
                    ]
                );
                $hargaSatuan = $hargaMenu;
            } else {
                $produk = $semuaProdukMap->get($item['produk_id'] ?? '');
                if (!$produk) {
                    $this->addError("posItems.{$itemIndex}.produk_id", 'Menu yang dipilih tidak ditemukan.');
                    return;
                }
                $hargaSatuan = (int) $produk->harga_dasar;
            }

            $itemSubtotal = $hargaSatuan * $qty;
            $subtotalSemua += $itemSubtotal;

            $itemDataList[] = [
                'produk' => $produk,
                'qty' => $qty,
                'harga_satuan' => $hargaSatuan,
                'subtotal' => $itemSubtotal,
            ];
        }

        $layanan = LayananPesanan::from($this->posJenisLayanan);
        $rincian = $hitungTotal->hitung($subtotalSemua, $layanan, tierMember: $userPelanggan?->member?->tier);

        $pesanan = DB::transaction(function () use ($itemDataList, $layanan, $rincian, $userPelanggan): Pesanan {
            $kode = CounterKode::buatKodeBerikutnya('SMB');
            $outlet = Outlet::query()->first();

            $p = Pesanan::query()->create([
                'kode' => $kode,
                'outlet_id' => $outlet?->id,
                'user_id' => $userPelanggan?->id,
                'meja_id' => $layanan === LayananPesanan::DineIn ? $this->posMejaId : null,
                'kasir_id' => auth()->id(),
                'nama_pemesan' => $this->posNamaPemesan,
                'telepon_pemesan' => $this->posTeleponPemesan,
                'jenis_layanan' => $layanan,
                'status' => StatusPesanan::MenungguPembayaran,
                'metode_bayar' => MetodeBayar::BayarDiKasir,
                'subtotal' => $rincian['subtotal'],
                'diskon' => $rincian['diskon'] ?? 0,
                'pajak' => $rincian['pajak'],
                'biaya_layanan' => $rincian['biaya_layanan'],
                'biaya_pengiriman' => 0,
                'total_akhir' => $rincian['total_akhir'],
                'poin_didapat' => $rincian['poin_didapat'] ?? 0,
                'waktu_ambil' => 'Langsung di Kasir',
                'dibuat_pada' => now(),
            ]);

            foreach ($itemDataList as $item) {
                ItemPesanan::query()->create([
                    'pesanan_id' => $p->id,
                    'produk_id' => $item['produk']->id,
                    'nama_produk_snapshot' => $item['produk']->nama,
                    'sku_snapshot' => $item['produk']->sku,
                    'qty' => $item['qty'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            Pembayaran::query()->create([
                'pesanan_id' => $p->id,
                'referensi_eksternal' => 'KASIR-' . $p->kode,
                'provider' => 'kasir_pos',
                'metode' => MetodeBayar::BayarDiKasir->value,
                'status' => 'settlement',
                'nominal' => $p->total_akhir,
                'diverifikasi_oleh' => auth()->id(),
                'catatan_verifikasi' => 'Transaksi langsung di POS Kasir',
                'dibayar_pada' => now(),
            ]);

            RiwayatStatus::query()->create([
                'pesanan_id' => $p->id,
                'status_baru' => StatusPesanan::MenungguPembayaran->value,
                'diubah_oleh' => auth()->id(),
                'catatan' => 'Tiket POS Kasir dibuat.',
                'waktu' => now(),
            ]);

            return $p;
        });

        $ubahStatusPesanan->eksekusi($pesanan, StatusPesanan::Lunas, 'Pembayaran tunai/EDC diterima di Kasir.');

        $this->modalPosManualTerbuka = false;
        $this->previewStrukKode = $pesanan->kode;
        $this->posQty = 1;
        $this->posNamaMenuLainnya = '';
        $this->posHargaMenuLainnya = null;
        $this->posNamaPemesan = 'Tamu Walk-In';
        $this->dispatch('toast', pesan: "Tiket POS {$pesanan->kode} berhasil dibuat & lunas!");
    }

    public function eksporCsv(): StreamedResponse
    {
        $kueri = Pesanan::with(['items', 'meja'])->orderByDesc('dibuat_pada');

        if ($this->cari !== '') {
            $kata = '%' . trim($this->cari) . '%';
            $kueri->where(function ($q) use ($kata): void {
                $q->where('kode', 'like', $kata)
                    ->orWhere('nama_pemesan', 'like', $kata)
                    ->orWhere('telepon_pemesan', 'like', $kata);
            });
        }

        if ($this->filterStatus === 'perlu_diproses') {
            $kueri->whereIn('status', [
                StatusPesanan::MenungguPembayaran->value,
                StatusPesanan::Lunas->value,
                StatusPesanan::Diproses->value,
            ]);
        } elseif ($this->filterStatus !== '') {
            $kueri->where('status', $this->filterStatus);
        }

        $rows = $kueri->take(500)->get();

        return response()->streamDownload(function () use ($rows): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Kode Pesanan', 'Waktu (WIB)', 'Pelanggan', 'Telepon', 'Layanan', 'Metode Bayar', 'Total Akhir (Rp)', 'Status']);
            foreach ($rows as $p) {
                fputcsv($out, [
                    $p->kode,
                    waktu_wib($p->dibuat_pada),
                    $p->nama_pemesan,
                    $p->telepon_pemesan,
                    $p->jenis_layanan?->label() ?? '-',
                    $p->metode_bayar?->label() ?? '-',
                    $p->total_akhir,
                    $p->status?->label() ?? '-',
                ]);
            }
            fclose($out);
        }, 'pesanan-sembada-' . now()->format('Ymd-His') . '.csv');
    }

    public function render(): View
    {
        $kueri = Pesanan::with(['items.produk', 'pembayaran', 'meja', 'pengiriman'])
            ->orderByDesc('dibuat_pada');

        if ($this->cari !== '') {
            $kata = '%' . trim($this->cari) . '%';
            $kueri->where(function ($q) use ($kata): void {
                $q->where('kode', 'like', $kata)
                    ->orWhere('nama_pemesan', 'like', $kata)
                    ->orWhere('telepon_pemesan', 'like', $kata);
            });
        }

        if ($this->filterStatus === 'perlu_diproses') {
            $kueri->whereIn('status', [
                StatusPesanan::MenungguPembayaran->value,
                StatusPesanan::Lunas->value,
                StatusPesanan::Diproses->value,
            ]);
        } elseif ($this->filterStatus !== '') {
            $kueri->where('status', $this->filterStatus);
        }

        if ($this->filterLayanan !== '') {
            $kueri->where('jenis_layanan', $this->filterLayanan);
        }

        if ($this->modeAntreanBarista) {
            $kueri->whereIn('status', [
                StatusPesanan::Lunas->value,
                StatusPesanan::Diproses->value,
                StatusPesanan::SiapDiambil->value,
            ]);
        }

        $ringkasanStatus = [
            'total' => Pesanan::query()->count(),
            'konfirmasi' => Pesanan::query()->where('status', StatusPesanan::MenungguPembayaran->value)->count(),
            'diproses' => Pesanan::query()->whereIn('status', [StatusPesanan::Lunas->value, StatusPesanan::Diproses->value, StatusPesanan::SiapDiambil->value])->count(),
            'dikirim' => Pesanan::query()->where('status', StatusPesanan::Dikirim->value)->count(),
            'selesai' => Pesanan::query()->where('status', StatusPesanan::Selesai->value)->count(),
            'dibatalkan' => Pesanan::query()->whereIn('status', [StatusPesanan::Dibatalkan->value, StatusPesanan::Kedaluwarsa->value])->count(),
            'retur' => TiketRetur::query()->whereIn('status', ['menunggu', 'diproses'])->count(),
        ];

        return view('livewire.admin.tabel-pesanan', [
            'daftarPesanan' => $kueri->paginate(12),
            'ringkasanStatus' => $ringkasanStatus,
            'semuaProduk' => Produk::query()->where('tersedia', true)->orderBy('nama')->get(),
            'semuaMeja' => Meja::query()->orderBy('nomor_meja')->get(),
            'daftarMemberSemua' => Member::with('user')->whereHas('user', fn($q) => $q->whereNull('deleted_at'))->get()->sortBy('user.nama'),
        ]);
    }
}
