<?php

namespace App\Support;

use Illuminate\Validation\Rules\Password;

class PasswordRules
{
    /**
     * Aturan password: minimal 8 karakter, ada huruf, angka, dan simbol.
     *
     * @return array<int, mixed>
     */
    public static function rules(bool $confirmed = true): array
    {
        $rules = ['required', 'string', Password::min(8)->letters()->numbers()->symbols()];

        if ($confirmed) {
            $rules[] = 'confirmed';
        }

        return $rules;
    }

    /**
     * Pesan validasi password dalam bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public static function messages(string $field = 'password'): array
    {
        return [
            $field.'.required' => 'Password wajib diisi.',
            $field.'.string' => 'Password harus berupa teks.',
            $field.'.confirmed' => 'Konfirmasi password tidak sama dengan password.',
            $field.'.min' => 'Password minimal 8 karakter.',
            $field.'.letters' => 'Password harus mengandung minimal satu huruf.',
            $field.'.numbers' => 'Password harus mengandung minimal satu angka.',
            $field.'.symbols' => 'Password harus mengandung minimal satu simbol, contoh: ! @ # $ %.',
        ];
    }
}
