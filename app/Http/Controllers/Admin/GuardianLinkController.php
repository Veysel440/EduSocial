<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Family\ReviewGuardianLink;
use App\Http\Controllers\Controller;
use App\Models\GuardianLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/** Aile bağı onayı yalnız yöneticidedir (manage-users): moderatör içerik denetler, kimlik bağı kurmaz (M43). */
class GuardianLinkController extends Controller
{
    public function index(): View
    {
        Gate::authorize('manage-users');

        $with = ['guardian.audienceRoles', 'student.audienceRoles'];

        return view('admin.family.index', [
            'pending' => GuardianLink::query()->pending()->with($with)->oldest()->get(),
            'active' => GuardianLink::query()->active()->with([...$with, 'verifier:id,name'])->latest('verified_at')->limit(50)->get(),
        ]);
    }

    public function approve(Request $request, GuardianLink $link, ReviewGuardianLink $action): RedirectResponse
    {
        Gate::authorize('manage-users');
        $action->approve($request->user(), $link);

        return back()->with('status', 'Aile bağı onaylandı; iki tarafa da bildirildi.');
    }

    public function destroy(Request $request, GuardianLink $link, ReviewGuardianLink $action): RedirectResponse
    {
        Gate::authorize('manage-users');
        $wasActive = $link->isActive();
        $action->remove($request->user(), $link, 'admin');

        return back()->with('status', $wasActive ? 'Aile bağı kaldırıldı.' : 'Bağ isteği reddedildi.');
    }
}
