<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AudienceRole;
use App\Enums\StaffRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserRequest;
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

        return redirect()->route('admin.users.index')->with('status', "{$user->name} güncellendi.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('manage-users');

        if ($user->is($request->user()) || $user->isAdmin()) {
            return back()->withErrors(['user' => 'Kendi hesabınızı veya bir yöneticiyi buradan silemezsiniz.']);
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'Hesap silindi.');
    }
}
