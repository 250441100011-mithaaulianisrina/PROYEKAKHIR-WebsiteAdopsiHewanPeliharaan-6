<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'address' => ['nullable', 'string', new \App\Rules\ContainsLetters(), 'max:1000'],
            'city' => ['nullable', 'string', new \App\Rules\ContainsLetters(), 'max:100'],
            'province' => ['nullable', 'string', new \App\Rules\ContainsLetters(), 'max:100'],
            'remove_avatar' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Custom validation error messages in Indonesian.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email ini sudah terdaftar pada akun lain.',
            'phone.regex' => 'Format nomor telepon tidak valid. Gunakan angka, spasi, atau tanda tambah (+).',
            'phone.max' => 'Nomor telepon maksimal 30 karakter.',
            'avatar.image' => 'File avatar harus berupa gambar.',
            'avatar.mimes' => 'Format foto profil yang didukung: JPG, JPEG, PNG, atau WebP.',
            'avatar.max' => 'Ukuran foto profil maksimal 2 MB.',
            'address.max' => 'Alamat tempat tinggal maksimal 1000 karakter.',
        ];
    }
}
