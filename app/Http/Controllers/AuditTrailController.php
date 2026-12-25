<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditTrailController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $todaysActivities = AuditLog::whereDate('created_at', today())->count();

        $modules = AuditLog::whereNotNull('module')
            ->distinct()
            ->orderBy('module')
            ->pluck('module');

        $totalActivities = AuditLog::count();

        $successfulActivities = AuditLog::where(
            'action_status',
            'Success'
        )->count();

        $failedActivities = AuditLog::where(
            'action_status',
            'Failed'
        )->count();

        $query = AuditLog::with('user');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('action_desc', 'like', "%{$search}%")
                    ->orWhere('action_type', 'like', "%{$search}%");
            });
        }

        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        if ($request->filled('status')) {
            $query->where('action_status', $request->status);
        }

        $activities = $query
            ->orderByDesc('created_at')
            ->paginate(5)
            ->withQueryString();

        return view('audit-trail.index', compact(
            'todaysActivities',
            'modules',
            'totalActivities',
            'successfulActivities',
            'failedActivities',
            'activities'
        ));
    }
}
