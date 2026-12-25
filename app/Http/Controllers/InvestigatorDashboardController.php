<?php

namespace App\Http\Controllers;

use App\Models\InvestigationCase;
use Illuminate\Contracts\View\View;

class InvestigatorDashboardController extends Controller
{
    public function index(): View
    {
        // Only investigators can access this dashboard
        abort_unless(auth()->user()->isInvestigator(), 403);

        $investigatorId = auth()->id();

        // Get cases assigned to the logged-in investigator
        $cases = InvestigationCase::where('user_id', $investigatorId);

        // Total open cases
        $openCases = (clone $cases)
            ->where('case_status', 'Open')
            ->count();

        // Total evidence files
        $evidenceFiles = (clone $cases)
            ->withCount('evidence')
            ->get()
            ->sum('evidence_count');

        // Pending analysis: evidence without analysis results
        $pendingAnalysis = (clone $cases)
            ->with(['evidence' => function ($query) {
                $query->whereDoesntHave('analysisResults');
            }])
            ->get()
            ->sum(fn ($case) => $case->evidence->count());

        // Total reports generated
        $reportsGenerated = (clone $cases)
            ->withCount('reports')
            ->get()
            ->sum('reports_count');

        // Latest five investigation cases
        $recentCases = (clone $cases)
            ->latest('updated_at')
            ->limit(5)
            ->get();

        return view('investigator.dashboard', compact(
            'openCases',
            'evidenceFiles',
            'pendingAnalysis',
            'reportsGenerated',
            'recentCases'
        ));
    }
}