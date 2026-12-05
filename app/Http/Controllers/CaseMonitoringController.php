<?php

namespace App\Http\Controllers;

use App\Models\InvestigationCase;
use Illuminate\View\View;
use Illuminate\Http\Request;

class CaseMonitoringController extends Controller
{
    public function index(Request $request): View
    {
        // Overall case statistics
        $totalCases = InvestigationCase::count();

        $openCases = InvestigationCase::where('case_status', 'Open')->count();

        $reviewCases = InvestigationCase::where('case_status', 'In Review')->count();

        $closedCases = InvestigationCase::where('case_status', 'Closed')->count();

        // Case search and filtering
        $query = InvestigationCase::with('user')
            ->withCount('evidence');

        // Search by case ID or title
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('case_code', 'like', "%{$search}%")
                    ->orWhere('case_title', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('scam_type', $request->category);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('case_status', $request->status);
        }

        // Retrieve cases with pagination
        $cases = $query->latest('updated_at')
            ->paginate(5)
            ->withQueryString();

        return view('cases.index', compact(
            'totalCases',
            'openCases',
            'reviewCases',
            'closedCases',
            'cases'
        ));
    }

    public function show(InvestigationCase $case): View
    {
        $case->load([
            'user',
            'evidence.user',
            'findings',
            'reports',
        ]);

        return view('cases.show', compact('case'));
    }
}
