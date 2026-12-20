<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Reservasi extends Model
{
    use HasUlids;

    protected $table = 'reservasi';

    protected $fillable = [
        'kode_reservasi',
        'user_id',
        'meja_id',
        'nama_tamu',
        'telepon_tamu',
        'email_tamu',
        'tanggal',
        'jam_wib',
        'jumlah_orang',
        'area_pilihan',
        'catatan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jumlah_orang' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function meja(): BelongsTo
    {
        return $this->belongsTo(Meja::class);
    }

    public static function lepaskanYangLewatBatas(): void
    {
        $sekarangWib = now('Asia/Jakarta');

        $kandidat = self::query()
            ->where('status', 'terkonfirmasi')
            ->whereDate('tanggal', '<=', $sekarangWib->toDateString())
            ->get();

        foreach ($kandidat as $rsv) {
            try {
                $jadwalWib = Carbon::parse($rsv->tanggal->format('Y-m-d') . ' ' . trim((string) $rsv->jam_wib), 'Asia/Jakarta');
            } catch (\Throwable) {
                continue;
            }

            if ($sekarangWib->gt($jadwalWib->copy()->addMinutes(20))) {
                $rsv->update([
                    'status' => 'tidak_hadir',
                    'meja_id' => null,
                ]);

                AuditLog::catat(
                    aksi: 'reservasi_no_show_otomatis',
                    objekTipe: 'reservasi',
                    objekId: $rsv->id,
                    sebelum: ['status' => 'terkonfirmasi'],
                    sesudah: ['status' => 'tidak_hadir', 'meja_id' => null],
                    alasan: "Reservasi {$rsv->kode_reservasi} otomatis ditandai tidak hadir dan meja dilepas karena melewati batas tunggu 20 menit."
                );

                if ($rsv->user_id !== null) {
                    Notifikasi::query()->create([
                        'user_id' => $rsv->user_id,
                        'kategori' => 'reservasi',
                        'judul' => 'Reservasi Melewati Batas Tunggu',
                        'pesan' => "Reservasi #{$rsv->kode_reservasi} melewati batas toleransi keterlambatan 20 menit sehingga meja dilepas.",
                        'tautan' => route('pelanggan.akun.riwayat'),
                    ]);
                }
            }
        }
    }
}
