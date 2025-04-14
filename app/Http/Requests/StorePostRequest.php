<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'content' => 'required|string',
            'media' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,mp4',
            'source_page' => 'nullable|string'
        ];
    }
}
