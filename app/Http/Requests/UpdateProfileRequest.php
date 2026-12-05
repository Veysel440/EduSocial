<?php

namespace App\Http\Requests;

use App\Services\MediaStore;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($this->user()->id)],
            'about' => ['nullable', 'string', 'max:500'],
            'class_or_department' => ['nullable', 'string', 'max:120'],
            'profile_picture' => MediaStore::imageRules(),
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'ad soyad', 'email' => 'e-posta', 'about' => 'hakkımda',
            'class_or_department' => 'sınıf veya bölüm', 'profile_picture' => 'profil fotoğrafı',
        ];
    }
}
