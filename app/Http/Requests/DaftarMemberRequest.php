<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class DaftarMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'telepon' => ['required', 'string', 'min:9', 'max:25'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
            'setuju_syarat' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.unique' => 'Alamat email sudah terdaftar di Sembada Caffe & Eatery.',
            'password.min' => 'Kata sandi minimal terdiri dari 8 karakter dengan kombinasi huruf besar dan angka.',
            'setuju_syarat.accepted' => 'Anda wajib menyetujui Syarat & Ketentuan keanggotaan.',
        ];
    }
}
