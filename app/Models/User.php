<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Peran;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory;
    use HasUlids;
    use Notifiable;
    use SoftDeletes;

    protected $fillable = [
        'nama',
        'email',
        'telepon',
        'password',
        'peran',
        'google_id',
        'apple_id',
        'two_factor_aktif',
        'two_factor_secret',
        'aktif',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'peran' => Peran::class,
            'two_factor_aktif' => 'boolean',
            'aktif' => 'boolean',
        ];
    }

    public function member(): HasOne
    {
        return $this->hasOne(Member::class);
    }

    public function alamat(): HasMany
    {
        return $this->hasMany(Alamat::class);
    }

    public function metodeBayarTersimpan(): HasMany
    {
        return $this->hasMany(MetodeBayarModel::class, 'user_id');
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class);
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class);
    }

    public function voucherMember(): HasMany
    {
        return $this->hasMany(VoucherMember::class);
    }

    public function adalahOwner(): bool
    {
        return $this->peran === Peran::Owner;
    }

    public function adalahAdmin(): bool
    {
        return in_array($this->peran, [Peran::Admin, Peran::Owner], true);
    }

    public function adalahAdminMurni(): bool
    {
        return $this->peran === Peran::Admin;
    }

    public function adalahKasir(): bool
    {
        return $this->peran === Peran::Kasir;
    }

    public function adalahAdminAtauKasir(): bool
    {
        return in_array($this->peran, [Peran::Admin, Peran::Kasir, Peran::Owner], true);
    }
}
