<?php

namespace App\Http\Controllers;

use App\Models\InvestigationCase;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class InvestigationCaseController extends Controller
{
    // Display cases assigned to the logged-in investigator
    public function index(Request $request): View
    {
        abort_unless(auth()->user()->isInvestigator(), 403);

        $cases = InvestigationCase::where('user_id', auth()->id())
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('case_code', 'like', "%{$search}%")
                        ->orWhere('case_title', 'like', "%{$search}%");
                });
            })
            ->when($request->case_status, function ($query, $status) {
                $query->where('case_status', $status);
            })
            ->when($request->scam_type, function ($query, $type) {
                $query->where('scam_type', $type);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('investigator.cases.index', compact('cases'));
    }

    // Display the create case form
    public function create(): View
    {
        abort_unless(auth()->user()->isInvestigator(), 403);

        return view('investigator.cases.create');
    }

    // Store a new investigation case
    public function store(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->isInvestigator(), 403);

        $validated = $request->validate([
            'case_title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'scam_type' => ['required', 'in:Phishing,AI Impersonation'],
            'case_date' => ['required', 'date'],
            'reported_by' => ['nullable', 'string', 'max:255'],
        ]);

        // Generate unique case code
        do {
            $caseCode = 'CASE-' . now()->format('Y') . '-' .
                strtoupper(Str::random(6));
        } while (InvestigationCase::where('case_code', $caseCode)->exists());

        // Create case and assign it to logged-in investigator
        $case = InvestigationCase::create([
            'case_code' => $caseCode,
            'case_title' => $validated['case_title'],
            'description' => $validated['description'],
            'scam_type' => $validated['scam_type'],
            'case_date' => $validated['case_date'],
            'case_status' => 'Open',
            'reported_by' => $validated['reported_by'] ?? null,
            'user_id' => auth()->id(),
        ]);

        // Automatically create a dedicated evidence folder for this case
        Storage::disk('local')->makeDirectory(
            'evidence/' . $case->case_code
        );

        // Record case creation activity
        AuditLogger::record([
            'action_type' => 'Create Case',
            'action_desc' => auth()->user()->name .
                ' created a new investigation case: ' .
                $case->case_code . ' - ' . $case->case_title . '.',
            'module' => 'Case Monitoring',
            'new_value' => [
                'case_code' => $case->case_code,
                'case_title' => $case->case_title,
                'description' => $case->description,
                'scam_type' => $case->scam_type,
                'case_date' => $case->case_date,
                'case_status' => $case->case_status,
                'reported_by' => $case->reported_by,
            ],
            'investigation_case_id' => $case->id,
            'action_status' => 'Success',
        ]);

        return redirect()
            ->route('investigator.dashboard')
            ->with('success', 'Investigation case created successfully. Case ID: ' . $case->case_code);
    }

    // Display investigation case details
    public function show(InvestigationCase $case): View
    {
        abort_unless(auth()->user()->isInvestigator(), 403);

        // Ensure investigator can only view their own cases
        abort_unless($case->user_id === auth()->id(), 403);

        // Record case viewing activity
        AuditLogger::record([
            'action_type' => 'View Case',
            'action_desc' => auth()->user()->name .
                ' viewed investigation case: ' .
                $case->case_code . ' - ' . $case->case_title . '.',
            'module' => 'Case Monitoring',
            'investigation_case_id' => $case->id,
            'action_status' => 'Success',
        ]);

        return view('investigator.cases.show', compact('case'));
    }

    // Display the edit case form
    public function edit(InvestigationCase $case): View
    {
        abort_unless(auth()->user()->isInvestigator(), 403);

        // Ensure investigator can only edit their own cases
        abort_unless($case->user_id === auth()->id(), 403);

        return view('investigator.cases.edit', compact('case'));
    }

    // Update investigation case information
    public function update(Request $request, InvestigationCase $case): RedirectResponse
    {
        abort_unless(auth()->user()->isInvestigator(), 403);

        // Ensure investigator can only update their own cases
        abort_unless($case->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'case_title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'scam_type' => ['required', 'in:Phishing,AI Impersonation'],
            'case_date' => ['required', 'date'],
            'reported_by' => ['nullable', 'string', 'max:255'],
        ]);

        // Capture previous case information
        $previousValues = [
            'case_title' => $case->case_title,
            'description' => $case->description,
            'scam_type' => $case->scam_type,
            'case_date' => $case->case_date,
            'reported_by' => $case->reported_by,
        ];

        // Update case information
        $case->update($validated);

        // Record case update activity
        AuditLogger::record([
            'action_type' => 'Update Case',
            'action_desc' => auth()->user()->name .
                ' updated investigation case: ' .
                $case->case_code . ' - ' . $case->case_title . '.',
            'module' => 'Case Monitoring',
            'previous_value' => $previousValues,
            'new_value' => [
                'case_title' => $case->case_title,
                'description' => $case->description,
                'scam_type' => $case->scam_type,
                'case_date' => $case->case_date,
                'reported_by' => $case->reported_by,
            ],
            'investigation_case_id' => $case->id,
            'action_status' => 'Success',
        ]);

        return redirect()
            ->route('investigator.cases.show', $case->id)
            ->with('success', 'Investigation case updated successfully.');
    }

    // Update investigation case status
    public function updateStatus(Request $request, InvestigationCase $case): RedirectResponse
    {
        abort_unless(auth()->user()->isInvestigator(), 403);

        // Ensure investigator can only update their own cases
        abort_unless($case->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'case_status' => ['required', 'in:Open,In Review,Closed'],
        ]);

        // Capture previous status
        $previousStatus = $case->case_status;

        // Update case status
        $case->update([
            'case_status' => $validated['case_status'],
        ]);

        // Record case status update activity
        AuditLogger::record([
            'action_type' => 'Update Case Status',
            'action_desc' => auth()->user()->name .
                ' changed the status of case ' .
                $case->case_code . ' from ' .
                $previousStatus . ' to ' .
                $case->case_status . '.',
            'module' => 'Case Monitoring',
            'previous_value' => [
                'case_status' => $previousStatus,
            ],
            'new_value' => [
                'case_status' => $case->case_status,
            ],
            'investigation_case_id' => $case->id,
            'action_status' => 'Success',
        ]);

        return redirect()
            ->route('investigator.cases.show', $case->id)
            ->with('success', 'Case status updated successfully.');
    }
}
