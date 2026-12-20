<?php

declare(strict_types=1);

namespace App\Services\Loyalitas;

use App\Models\User;
use App\Models\Voucher;
use App\Models\VoucherMember;
use Illuminate\Validation\ValidationException;

class VoucherService
{
    public function validasiKode(string $kode, int $subtotal, ?User $user = null): Voucher
    {
        $voucher = Voucher::query()
            ->where('kode', strtoupper(trim($kode)))
            ->first();

        if ($voucher === null || !$voucher->masihBerlaku()) {
            throw ValidationException::withMessages([
                'kode_voucher' => 'Kode voucher tidak ditemukan, sudah kedaluwarsa, atau kuotanya telah habis.',
            ]);
        }

        if ($subtotal < (int) $voucher->min_belanja) {
            throw ValidationException::withMessages([
                'kode_voucher' => 'Minimum belanja untuk voucher ini adalah ' . format_rupiah($voucher->min_belanja) . '.',
            ]);
        }

        if ($voucher->khusus_tier !== null) {
            $tierUser = $user?->member?->tier?->value;
            if ($tierUser !== $voucher->khusus_tier) {
                throw ValidationException::withMessages([
                    'kode_voucher' => 'Voucher ini khusus untuk member dengan tier ' . strtoupper($voucher->khusus_tier) . '.',
                ]);
            }
        }

        if ($user !== null) {
            $sudahDipakai = VoucherMember::query()
                ->where('user_id', $user->id)
                ->where('voucher_id', $voucher->id)
                ->where('status', 'terpakai')
                ->count();

            if ($sudahDipakai >= (int) $voucher->batas_per_user) {
                throw ValidationException::withMessages([
                    'kode_voucher' => 'Voucher telah digunakan.',
                ]);
            }
        }

        return $voucher;
    }

    public function klaimVoucherUntukMember(User $user, Voucher $voucher): VoucherMember
    {
        if (!$voucher->masihBerlaku()) {
            throw ValidationException::withMessages([
                'voucher' => 'Voucher sudah tidak aktif atau kuota telah habis.',
            ]);
        }

        $sudahDipakai = VoucherMember::query()
            ->where('user_id', $user->id)
            ->where('voucher_id', $voucher->id)
            ->where('status', 'terpakai')
            ->count();

        if ($sudahDipakai >= (int) $voucher->batas_per_user) {
            throw ValidationException::withMessages([
                'voucher' => 'Voucher telah digunakan.',
            ]);
        }

        $jumlahKlaim = VoucherMember::query()
            ->where('user_id', $user->id)
            ->where('voucher_id', $voucher->id)
            ->count();

        if ($jumlahKlaim >= (int) $voucher->batas_per_user) {
            throw ValidationException::withMessages([
                'voucher' => 'Voucher ini sudah ada di dompet voucher Anda.',
            ]);
        }

        return VoucherMember::query()->create([
            'user_id' => $user->id,
            'voucher_id' => $voucher->id,
            'status' => 'tersedia',
            'diklaim_pada' => now(),
        ]);
    }
}
