<?php

namespace App\Http\Controllers;

use App\Actions\Moderation\FileReport;
use App\Enums\ReportReason;
use App\Enums\ReportSubject;
use App\Http\Requests\StoreReportRequest;
use Illuminate\Http\RedirectResponse;

class ReportController extends Controller
{
    public function store(StoreReportRequest $request, FileReport $fileReport): RedirectResponse
    {
        $report = $fileReport->handle(
            $request->user(),
            ReportSubject::from($request->validated('subject_type')),
            (int) $request->validated('subject_id'),
            ReportReason::from($request->validated('reason')),
            $request->validated('details'),
        );

        $message = $report->priority >= 2
            ? 'Bildirimin acil olarak işaretlendi. Biri şu an tehlikedeyse hemen 112\'yi ara ve güvendiğin bir yetişkine haber ver.'
            : 'Teşekkürler. Bildirimin moderatörlere iletildi; sonucu sana bildireceğiz.';

        return back()->with('status', $message);
    }
}
