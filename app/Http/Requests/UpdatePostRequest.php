<?php

namespace App\Http\Requests;

use App\Services\MediaStore;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('post'));
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'content' => ['required', 'string', 'max:2000'],
            'media' => MediaStore::imageRules(),
            'remove_media' => ['sometimes', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['content' => 'gönderi metni', 'media' => 'görsel'];
    }
}
