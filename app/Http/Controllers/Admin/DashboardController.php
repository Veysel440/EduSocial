<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AudienceMembership;
use App\Models\Comment;
use App\Models\GuardianLink;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'users' => User::count(),
                'posts' => Post::count(),
                'comments' => Comment::count(),
                'openReports' => Report::query()->open()->count(),
                'urgentReports' => Report::query()->open()->where('priority', '>=', 2)->count(),
                'pendingFamily' => GuardianLink::query()->pending()->count(),
                'pendingEducators' => AudienceMembership::query()->where('role', 'educator')->whereNull('verified_at')->count(),
            ],
            'pending' => AudienceMembership::query()->with('user:id,name,email')
                ->where('role', 'educator')->whereNull('verified_at')->latest()->limit(10)->get(),
            'recentPosts' => Post::query()->with('user:id,name')->latest()->limit(6)->get(),
        ]);
    }
}
