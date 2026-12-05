<?php

namespace App\Http\Requests\Admin;

use App\Enums\AudienceRole;
use App\Enums\StaffRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage-users');
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'staff_role' => ['required', Rule::enum(StaffRole::class)],
            'audience_roles' => ['array'],
            'audience_roles.*' => [Rule::enum(AudienceRole::class)],
            'verify_educator' => ['sometimes', 'boolean'],
        ];
    }
}
