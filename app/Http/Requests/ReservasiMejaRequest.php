<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReservasiMejaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $butuhDp = (int) $this->input('jumlah_orang', 0) >= 6;

        return [
            'nama_tamu' => ['required', 'string', 'max:120'],
            'telepon_tamu' => ['required', 'string', 'max:30'],
            'email_tamu' => ['nullable', 'email', 'max:120'],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'jam_wib' => ['required', 'string', 'regex:/^(1[3-9]|2[0-2]):[0-5][0-9]$/'],
            'jumlah_orang' => ['required', 'integer', 'min:1', 'max:20'],
            'area_pilihan' => ['required', 'string', 'in:Indoor,Outdoor'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'metode_dp' => $butuhDp ? ['required', 'string', 'in:Transfer BCA,QRIS,Bayar DP di Kasir'] : ['nullable', 'string'],
            'setuju_dp' => $butuhDp ? ['accepted'] : ['nullable'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $tanggal = (string) $this->input('tanggal');
            $jamWib = (string) $this->input('jam_wib');
            $sekarangWib = now('Asia/Jakarta');

            if ($tanggal === $sekarangWib->format('Y-m-d')) {
                $jamSekarang = (int) $sekarangWib->format('G');
                $jamInput = (int) explode(':', $jamWib)[0];
                if ($jamInput <= $jamSekarang) {
                    $validator->errors()->add('jam_wib', 'Waktu reservasi yang dipilih sudah terlewat untuk hari ini. Silakan pilih jam berikutnya atau reservasi esok hari.');
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'jam_wib.regex' => 'Reservasi hanya tersedia pada jam operasional 13:00 - 22:30 WIB.',
            'setuju_dp.accepted' => 'Reservasi rombongan (6 orang ke atas) wajib menyetujui ketentuan DP Rp 100.000.',
            'metode_dp.required' => 'Silakan pilih metode pembayaran DP untuk rombongan.',
        ];
    }
}
