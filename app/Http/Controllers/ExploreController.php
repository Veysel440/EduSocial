<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExploreController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $posts = Post::query()
            ->forFeed($request->user())
            ->when($q !== '', fn ($query) => $query->where('content', 'like', '%'.$this->escapeLike($q).'%'))
            ->cursorPaginate(20)
            ->withQueryString();

        $people = $q === '' ? collect() : $this->searchPeople($q, $request->user())->limit(8)->get();

        return view('explore.index', compact('q', 'posts', 'people'));
    }

    /**
     * Mesaj ekranındaki kişi seçici için JSON. Yalnız açıkça seçilmiş alanlar döner (K5).
     */
    public function people(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q'));
        if (mb_strlen($q) < 2) {
            return response()->json([]);
        }

        $users = $this->searchPeople($q, $request->user())->whereKeyNot($request->user()->id)->limit(10)->get();

        return response()->json($users->map(fn (User $u) => [
            'id' => $u->id,
            'name' => $u->name,
            'role' => $u->primaryAudienceLabel(),
            'avatar_url' => $u->avatar_url,
            'initials' => $u->initials,
        ])->values());
    }

    /** @return Builder<User> */
    private function searchPeople(string $q, User $viewer): Builder
    {
        return User::query()
            ->whereNotIn('id', $viewer->blockRelationIds())
            ->select(['id', 'name', 'profile_picture', 'class_or_department'])
            ->with('audienceRoles')
            ->where('name', 'like', '%'.$this->escapeLike($q).'%')
            ->orderBy('name');
    }

    private function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }
}
