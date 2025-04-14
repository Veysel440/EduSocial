<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookmarkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'post_id' => 'required|exists:posts,id',
            'content' => 'nullable|string',
            'media_path' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,webm,ogg',
        ];
    }
}
