<?php

namespace App\Http\Requests;

use Illuminate\Auth\Access\Response;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreCommentRequest extends FormRequest
{
    /** Policy cevabı olduğu gibi döner: engelleme/gizleme durumunda 403 değil 404. */
    public function authorize(): Response
    {
        return Gate::inspect('interact', $this->route('post'));
    }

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
