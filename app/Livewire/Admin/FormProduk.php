<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class FormProduk extends Component
{
    use WithFileUploads;

    public ?string $produkId = null;
    public string $kategori_id = '';
    public string $sku = '';
    public string $nama = '';
    public string $deskripsi = '';
    public int $harga_dasar = 25000;
    public int $hpp = 10000;
    public string $origin = 'Nusantara';
    public string $tingkat_sangrai = 'Medium';
    public string $catatan_rasa_teks = 'Caramel, Chocolate';
    public bool $bisa_gilingan = false;
    public bool $bisa_kustom_minuman = true;
    public bool $tersedia = true;
    public bool $unggulan = false;
    public mixed $gambar = null;
    public ?string $gambarLama = null;

    public function mount(?Produk $produk = null): void
    {
        if ($produk && $produk->exists) {
            $this->produkId = $produk->id;
            $this->kategori_id = $produk->kategori_id;
            $this->sku = $produk->sku;
            $this->nama = $produk->nama;
            $this->deskripsi = (string) $produk->deskripsi;
            $this->harga_dasar = (int) $produk->harga_dasar;
            $this->hpp = (int) $produk->hpp;
            $this->origin = (string) $produk->origin;
            $this->tingkat_sangrai = (string) $produk->tingkat_sangrai;
            $this->catatan_rasa_teks = is_array($produk->catatan_rasa) ? implode(', ', $produk->catatan_rasa) : '';
            $this->bisa_gilingan = (bool) $produk->bisa_gilingan;
            $this->bisa_kustom_minuman = (bool) $produk->bisa_kustom_minuman;
            $this->tersedia = (bool) $produk->tersedia;
            $this->unggulan = (bool) $produk->unggulan;
            $this->gambarLama = $produk->gambar_utama ? $produk->urlGambar() : null;
        } else {
            $kategoriPertama = Kategori::query()->first();
            $this->kategori_id = $kategoriPertama?->id ?? '';
        }
    }

    public function simpan(): void
    {
        abort_unless(auth()->user()?->adalahAdminMurni(), 403);

        $this->validate([
            'kategori_id' => ['required', 'exists:kategori,id'],
            'sku' => ['required', 'string', 'max:40'],
            'nama' => ['required', 'string', 'max:150'],
            'harga_dasar' => ['required', 'integer', 'min:1000'],
            'hpp' => ['required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $catatanRasa = array_values(array_filter(array_map('trim', explode(',', $this->catatan_rasa_teks))));
        $pathGambarBaru = null;

        if ($this->gambar) {
            $direktoriTujuan = public_path('assets/images/menu');
            File::ensureDirectoryExists($direktoriTujuan);

            $ekstensi = strtolower($this->gambar->getClientOriginalExtension() ?: 'jpg');
            $namaFile = Str::slug($this->nama ?: $this->sku) . '-' . strtolower(Str::random(6)) . '.' . $ekstensi;
            File::copy($this->gambar->getRealPath(), $direktoriTujuan . DIRECTORY_SEPARATOR . $namaFile);
            $pathGambarBaru = 'assets/images/menu/' . $namaFile;
        }

        if ($this->produkId) {
            $produk = Produk::findOrFail($this->produkId);
            $sebelum = ['harga_dasar' => $produk->harga_dasar, 'tersedia' => $produk->tersedia];

            $produk->update([
                'kategori_id' => $this->kategori_id,
                'sku' => strtoupper($this->sku),
                'nama' => $this->nama,
                'deskripsi' => $this->deskripsi,
                'harga_dasar' => $this->harga_dasar,
                'hpp' => $this->hpp,
                'gambar_utama' => $pathGambarBaru ?? $produk->gambar_utama,
                'origin' => $this->origin,
                'tingkat_sangrai' => $this->tingkat_sangrai,
                'catatan_rasa' => $catatanRasa,
                'bisa_gilingan' => $this->bisa_gilingan,
                'bisa_kustom_minuman' => $this->bisa_kustom_minuman,
                'tersedia' => $this->tersedia,
                'unggulan' => $this->unggulan,
            ]);

            AuditLog::catat('ubah_produk', 'produk', $produk->id, $sebelum, [
                'harga_dasar' => $produk->harga_dasar,
                'tersedia' => $produk->tersedia,
            ]);
        } else {
            $produk = Produk::create([
                'kategori_id' => $this->kategori_id,
                'sku' => strtoupper($this->sku),
                'nama' => $this->nama,
                'slug' => Str::slug($this->nama) . '-' . strtolower(Str::random(4)),
                'deskripsi' => $this->deskripsi,
                'harga_dasar' => $this->harga_dasar,
                'hpp' => $this->hpp,
                'gambar_utama' => $pathGambarBaru,
                'origin' => $this->origin,
                'tingkat_sangrai' => $this->tingkat_sangrai,
                'catatan_rasa' => $catatanRasa,
                'bisa_gilingan' => $this->bisa_gilingan,
                'bisa_kustom_minuman' => $this->bisa_kustom_minuman,
                'tersedia' => $this->tersedia,
                'unggulan' => $this->unggulan,
                'rating_rata' => 4.80,
                'jumlah_ulasan' => 1,
            ]);

            AuditLog::catat('buat_produk', 'produk', $produk->id, null, ['sku' => $produk->sku, 'harga' => $produk->harga_dasar]);
        }

        session()->flash('sukses', 'Data produk berhasil disimpan.');
        $this->redirectRoute('admin.produk');
    }

    public function render(): View
    {
        return view('livewire.admin.form-produk', [
            'daftarKategori' => Kategori::orderBy('urutan')->get(),
        ]);
    }
}
