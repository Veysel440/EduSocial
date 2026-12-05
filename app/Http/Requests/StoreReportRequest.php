<?php

namespace App\Http\Requests;

use App\Enums\ReportReason;
use App\Enums\ReportSubject;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReportRequest extends FormRequest
{
    /** Hatalar ayrı torbada döner; düzen şikâyet penceresini bu torbaya bakarak yeniden açar. */
    protected $errorBag = 'report';

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'subject_type' => ['required', Rule::enum(ReportSubject::class)],
            'subject_id' => ['required', 'integer', 'min:1'],
            'reason' => ['required', Rule::enum(ReportReason::class)],
            'details' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return ['reason' => 'gerekçe', 'details' => 'açıklama', 'subject_type' => 'tür', 'subject_id' => 'içerik'];
    }
}
