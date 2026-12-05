<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Moderation\SuspendUser;
use App\Enums\AudienceRole;
use App\Enums\StaffRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $users = User::query()
            ->with('audienceRoles')->withCount('posts')
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")))
            ->orderBy('name')
            ->paginate(25)->withQueryString();

        return view('admin.users.index', compact('users', 'q'));
    }

    public function edit(User $user): View
    {
        Gate::authorize('manage-users');

        return view('admin.users.edit', ['user' => $user->load('audienceRoles')]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $newRole = StaffRole::from($request->validated('staff_role'));

        if ($user->is($request->user()) && $newRole !== $user->staff_role) {
            return back()->withErrors(['staff_role' => 'Kendi yetki rolünüzü değiştiremezsiniz.']);
        }
        if ($user->isAdmin() && $newRole !== StaffRole::Admin && User::where('staff_role', StaffRole::Admin)->count() === 1) {
            return back()->withErrors(['staff_role' => 'Son yöneticinin yetkisi kaldırılamaz.']);
        }

        $before = [
            'staff_role' => $user->staff_role->value,
            'audience_roles' => $user->audienceRoles()->orderBy('role')->get()->map(fn ($m) => $m->role->value.($m->verified_at ? '' : ':unverified'))->all(),
        ];

        DB::transaction(function () use ($request, $user, $newRole) {
            $user->staff_role = $newRole;
            $user->save();

            $wanted = collect($request->validated('audience_roles', []))->map(fn ($r) => AudienceRole::from($r));
            $user->audienceRoles()->whereNotIn('role', $wanted->map->value)->delete();

            foreach ($wanted as $role) {
                $membership = $user->audienceRoles()->firstOrNew(['role' => $role->value]);
                if (! $membership->exists) {
                    $membership->verified_at = $role->requiresVerification() ? null : now();
                }
                if ($role === AudienceRole::Educator && $request->boolean('verify_educator') && $membership->verified_at === null) {
                    $membership->verified_at = now();
                    $membership->verified_by = $request->user()->id;
                }
                $membership->save();
            }
        });

        $after = [
            'staff_role' => $user->staff_role->value,
            'audience_roles' => $user->audienceRoles()->orderBy('role')->get()->map(fn ($m) => $m->role->value.($m->verified_at ? '' : ':unverified'))->all(),
        ];
        if ($before !== $after) {
            AuditLog::record('user.roles_changed', $user, ['before' => $before, 'after' => $after]);
        }

        return redirect()->route('admin.users.index')->with('status', "{$user->name} güncellendi.");
    }

    public function suspend(Request $request, User $user, SuspendUser $action): RedirectResponse
    {
        Gate::authorize('manage-users');

        $data = $request->validate(['suspension_reason' => ['required', 'string', 'max:500']], [], ['suspension_reason' => 'askıya alma gerekçesi']);
        $action->handle($request->user(), $user, $data['suspension_reason']);

        return back()->with('status', "{$user->name} askıya alındı.");
    }

    public function unsuspend(User $user, SuspendUser $action): RedirectResponse
    {
        Gate::authorize('manage-users');

        $action->lift($user);

        return back()->with('status', "{$user->name} için askı kaldırıldı.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('manage-users');

        if ($user->is($request->user()) || $user->isAdmin()) {
            return back()->withErrors(['user' => 'Kendi hesabınızı veya bir yöneticiyi buradan silemezsiniz.']);
        }

        AuditLog::record('user.deleted', $user, ['email_hash' => hash('sha256', $user->email)]);
        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'Hesap silindi.');
    }
}
