<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function __invoke(Request $request): View
    {
        Gate::authorize('manage-users');

        $action = (string) $request->query('eylem');
        $actions = AuditLog::query()->distinct()->orderBy('action')->pluck('action');

        $logs = AuditLog::query()->with('actor:id,name')
            ->when($actions->contains($action), fn ($q) => $q->where('action', $action))
            ->latest('id')->paginate(50)->withQueryString();

        return view('admin.audit', compact('logs', 'actions', 'action'));
    }
}
