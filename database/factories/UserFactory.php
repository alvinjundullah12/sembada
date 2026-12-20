<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\Peran;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'nama' => fake('id_ID')->name(),
            'email' => fake()->unique()->safeEmail(),
            'telepon' => '0812' . fake()->numerify('########'),
            'password' => Hash::make('Sembada#2026'),
            'peran' => Peran::Pelanggan,
            'aktif' => true,
            'two_factor_aktif' => false,
            'email_verified_at' => now(),
        ];
    }
}
