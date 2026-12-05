<?php

namespace App\Http\Requests;

use App\Enums\PostType;
use App\Models\Post;
use App\Services\MediaStore;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', [Post::class, $this->postType()]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'content' => ['required', 'string', 'max:2000'],
            'type' => ['nullable', Rule::enum(PostType::class)],
            'media' => MediaStore::imageRules(),
        ];
    }

    public function attributes(): array
    {
        return ['content' => 'gönderi metni', 'type' => 'gönderi türü', 'media' => 'görsel'];
    }

    public function postType(): PostType
    {
        return PostType::tryFrom((string) $this->input('type')) ?? PostType::Note;
    }
}
