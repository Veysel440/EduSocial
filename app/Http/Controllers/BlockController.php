<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Engelleme kullanıcının kendi güvenlik aracıdır; moderasyon kararı değildir ve karşı tarafa bildirilmez.
 * Etkisi: iki taraf birbirinin gönderisini, yorumunu ve profilini görmez; yorum, beğeni ve mesaj kapanır.
 */
class BlockController extends Controller
{
    public function index(Request $request): View
    {
        $blocked = $request->user()->blockedUsers()->with('audienceRoles')->orderByPivot('created_at', 'desc')->get();

        return view('profile.blocked', compact('blocked'));
    }

    public function store(Request $request, User $user): RedirectResponse
    {
        abort_if($request->user()->is($user), 422, 'Kendini engelleyemezsin.');

        $request->user()->blockedUsers()->syncWithoutDetaching([$user->id]);

        return redirect()->route('feed')->with('status', "{$user->name} engellendi. Artık birbirinizin içeriğini görmeyeceksiniz.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $request->user()->blockedUsers()->detach($user->id);

        return back()->with('status', "{$user->name} için engel kaldırıldı.");
    }
}
