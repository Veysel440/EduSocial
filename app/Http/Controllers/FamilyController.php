<?php

namespace App\Http\Controllers;

use App\Actions\Family\CreateGuardianInvite;
use App\Actions\Family\RedeemGuardianInvite;
use App\Actions\Family\ReviewGuardianLink;
use App\Enums\AudienceRole;
use App\Enums\GuardianRelation;
use App\Models\GuardianInvite;
use App\Models\GuardianLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Veli–öğrenci bağı (M41–M46). Bağ öğrencinin kendi verdiği kodla başlar, okul yönetimi onaylayınca
 * etkinleşir; iki taraf da her an sonlandırabilir.
 */
class FamilyController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $isStudent = $user->hasAudienceRole(AudienceRole::Student);
        $isParent = $user->hasAudienceRole(AudienceRole::Parent);
        abort_unless($isStudent || $isParent, 403, 'Aile bağları yalnız öğrenci ve veli hesapları içindir.');

        return view('family.index', [
            'isStudent' => $isStudent,
            'isParent' => $isParent,
            'guardians' => $isStudent ? $user->guardianLinks()->with('guardian.audienceRoles')->oldest()->get() : collect(),
            'children' => $isParent ? $user->childLinks()->with('student.audienceRoles')->oldest()->get() : collect(),
            'activeInvite' => $isStudent ? GuardianInvite::query()->usable()->where('student_id', $user->id)->latest('id')->first() : null,
            'relations' => GuardianRelation::options(),
        ]);
    }

    public function invite(Request $request, CreateGuardianInvite $action): RedirectResponse
    {
        $code = $action->handle($request->user());

        // Kod yalnız bu yönlendirmede, bir kez gösterilir.
        return redirect()->route('family.index')->with('invite_code', $code);
    }

    public function redeem(Request $request, RedeemGuardianInvite $action): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20'],
            'relation' => ['required', Rule::enum(GuardianRelation::class)],
        ]);

        $link = $action->handle($request->user(), $data['code'], GuardianRelation::from($data['relation']));
        $link->load('student');

        return redirect()->route('family.index')
            ->with('status', "{$link->student->name} ile bağ isteğin alındı. Okul yönetimi onayladığında mesajlaşabileceksiniz.");
    }

    public function destroy(Request $request, GuardianLink $link, ReviewGuardianLink $action): RedirectResponse
    {
        Gate::authorize('delete', $link);

        $action->remove($request->user(), $link, $link->guardian_id === $request->user()->id ? 'guardian' : 'student');

        return redirect()->route('family.index')->with('status', 'Aile bağı kaldırıldı.');
    }
}
