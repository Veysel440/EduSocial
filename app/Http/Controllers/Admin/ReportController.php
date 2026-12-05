<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Moderation\ResolveCase;
use App\Enums\ReportStatus;
use App\Enums\ReportSubject;
use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Moderasyon kuyruğu. Açık şikâyetler içerik başına bir "vaka"da toplanır; sıralama önce önceliğe
 * (çocuk güvenliği en üstte), sonra en eski bildirime göredir.
 */
class ReportController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('moderate-content');

        $status = ReportStatus::tryFrom((string) $request->query('durum')) ?? ReportStatus::Open;

        if ($status !== ReportStatus::Open) {
            $closed = Report::query()->where('status', $status->value)
                ->with(['reporter:id,name', 'reportedUser:id,name', 'resolver:id,name'])
                ->latest('resolved_at')->latest('id')->paginate(30)->withQueryString();

            return view('admin.reports.index', ['status' => $status, 'cases' => null, 'closed' => $closed]);
        }

        $cases = Report::query()->open()
            ->selectRaw('subject_type, subject_id, COUNT(*) as reports_count, MAX(priority) as top_priority, MIN(created_at) as first_reported_at')
            ->groupBy('subject_type', 'subject_id')
            ->orderByDesc('top_priority')->orderBy('first_reported_at')
            ->paginate(15);

        $keys = $cases->getCollection()->map(fn ($c) => [$c->subject_type, (int) $c->subject_id]);

        $reports = $keys->isEmpty() ? collect() : Report::query()->open()
            ->with(['reporter:id,name', 'reportedUser:id,name,suspended_at'])
            ->where(function (Builder $q) use ($keys) {
                foreach ($keys as [$type, $id]) {
                    $q->orWhere(fn (Builder $w) => $w->where('subject_type', $type->value)->where('subject_id', $id));
                }
            })
            ->orderBy('created_at')->get()
            ->groupBy(fn (Report $r) => $r->subject_type->value.':'.$r->subject_id);

        // Canlı konular: hâlâ var mı, gizli mi?
        $subjects = $keys->groupBy(fn ($k) => $k[0]->value)->mapWithKeys(fn ($items, $type) => [
            $type => ReportSubject::from($type)->modelClass()::query()->whereKey($items->pluck(1))->get()->keyBy('id'),
        ]);

        return view('admin.reports.index', compact('status', 'cases', 'reports', 'subjects') + ['closed' => null]);
    }

    public function decide(Request $request, string $type, int $id, ResolveCase $resolve): RedirectResponse
    {
        Gate::authorize('moderate-content');

        $subject = ReportSubject::tryFrom($type) ?? abort(404);
        $data = $request->validate([
            'decision' => ['required', Rule::in(ResolveCase::DECISIONS)],
            'note' => ['nullable', 'string', 'max:1000'],
        ], [], ['decision' => 'karar', 'note' => 'not']);

        $resolve->handle($request->user(), $subject, $id, $data['decision'], $data['note'] ?? null);

        $label = Str::ucfirst($subject->label());

        return back()->with('status', match ($data['decision']) {
            'remove' => "{$label} kaldırıldı, vaka kapatıldı.",
            'suspend' => 'Hesap askıya alındı, vaka kapatıldı.',
            default => 'Vaka ihlal bulunmadan kapatıldı.',
        });
    }
}
