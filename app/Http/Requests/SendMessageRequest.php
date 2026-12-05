<?php

namespace App\Http\Requests;

use App\Models\Message;
use Illuminate\Foundation\Http\FormRequest;

class SendMessageRequest extends FormRequest
{
    /** Alıcı ada göre değil, rotadaki kullanıcı kimliğiyle belirlenir; kural MessagePolicy::send. */
    public function authorize(): bool
    {
        return $this->user()->can('send', [Message::class, $this->route('user')]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return ['message_text' => ['required', 'string', 'max:2000']];
    }

    public function attributes(): array
    {
        return ['message_text' => 'mesaj'];
    }
}
