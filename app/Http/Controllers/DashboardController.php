<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\DetectionRule;
use App\Models\InvestigationCase;
use App\Models\AuditLog;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Only administrators can access this dashboard
        abort_unless(auth()->user()->isAdmin(), 403);

        return view('dashboard', [

            // Registered investigators
            'registeredInvestigators' => User::where(
                'role',
                'investigator'
            )->count(),

            // Active detection rules
            'activeDetectionRules' => DetectionRule::where(
                'rule_status',
                'enabled'
            )->count(),

            // Total investigation cases
            'totalCases' => InvestigationCase::count(),

            // Open investigation cases
            'openCases' => InvestigationCase::where(
                'case_status',
                'Open'
            )->count(),

            // Latest five system activities
            'recentActivities' => AuditLog::with('user')
                ->orderByDesc('created_at')
                ->limit(5)
                ->get(),

            // Phishing cases
            'phishingCases' => InvestigationCase::where(
                'scam_type',
                'Phishing'
            )->count(),

            // AI impersonation cases
            'impersonationCases' => InvestigationCase::where(
                'scam_type',
                'AI Impersonation'
            )->count(),

        ]);
    }
}