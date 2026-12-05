<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return ['comment_text' => ['required', 'string', 'max:500']];
    }

    public function attributes(): array
    {
        return ['comment_text' => 'yorum'];
    }
}
