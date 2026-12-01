<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Field yang boleh diubah. Email sengaja TIDAK ada di sini.
     */
    public function rules(): array
    {
        return [
            'name'   => ['required', 'string', 'max:255'],
            'bio'    => ['nullable', 'string', 'max:500'],
            'phone'  => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'bio.max'       => 'Bio maksimal 500 karakter.',
            'phone.regex'   => 'Nomor telepon hanya boleh berisi angka, spasi, +, -, dan ().',
            'avatar.image'  => 'File harus berupa gambar.',
            'avatar.mimes'  => 'Format avatar harus jpg, jpeg, png, atau webp.',
            'avatar.max'    => 'Ukuran avatar maksimal 2MB.',
        ];
    }
}
