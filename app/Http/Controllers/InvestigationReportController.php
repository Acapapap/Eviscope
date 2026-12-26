<?php

namespace App\Http\Controllers;

use App\Models\InvestigationCase;
use App\Models\InvestigationReport;
use App\Models\InvestigationFinding;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InvestigationReportController extends Controller
{
    /**
     * Display investigation cases and their reports.
     */
    public function index()
    {
        $cases = InvestigationCase::where('user_id', auth()->id())
            ->with('reports')
            ->latest()
            ->paginate(10);

        return view('investigator.reports.index', compact('cases'));
    }

    /**
     * Display the report writing form for a selected case.
     */
    public function create(InvestigationCase $case)
    {
        abort_unless($case->user_id === auth()->id(), 403);

        $reports = InvestigationReport::where('investigation_case_id', $case->id)
            ->where('user_id', auth()->id())
            ->latest('id')
            ->get();

        return view('investigator.reports.create', compact('case', 'reports'));
    }

    /**
     * Store a new investigation report as a draft.
     */
    public function store(Request $request, InvestigationCase $case)
    {
        abort_unless($case->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'report_name' => ['required', 'string', 'max:255'],
            'investigation_summary' => ['nullable', 'string'],
            'investigation_objective' => ['nullable', 'string'],
            'methodology' => ['nullable', 'string'],
            'analysis_discussion' => ['nullable', 'string'],
            'conclusion' => ['nullable', 'string'],
            'recommendations' => ['nullable', 'string'],
        ]);

        InvestigationReport::create([
            ...$validated,
            'investigation_case_id' => $case->id,
            'user_id' => auth()->id(),
            'status' => 'Draft',
            'report_path' => null,
            'generated_at' => null,
        ]);

        return redirect()
            ->route('investigator.reports.index')
            ->with('success', 'Investigation report saved successfully as a draft.');
    }

    /**
     * Display an existing draft for editing.
     */
    public function edit(InvestigationReport $report)
    {
        abort_unless($report->user_id === auth()->id(), 403);
        abort_unless($report->status === 'Draft', 403);

        $case = InvestigationCase::findOrFail($report->investigation_case_id);

        return view('investigator.reports.edit', compact('report', 'case'));
    }

    /**
     * Update an existing draft.
     */
    public function update(Request $request, InvestigationReport $report)
    {
        abort_unless($report->user_id === auth()->id(), 403);
        abort_unless($report->status === 'Draft', 403);

        $validated = $request->validate([
            'report_name' => ['required', 'string', 'max:255'],
            'investigation_summary' => ['nullable', 'string'],
            'investigation_objective' => ['nullable', 'string'],
            'methodology' => ['nullable', 'string'],
            'analysis_discussion' => ['nullable', 'string'],
            'conclusion' => ['nullable', 'string'],
            'recommendations' => ['nullable', 'string'],
        ]);

        $report->update($validated);

        return redirect()
            ->route('investigator.reports.index')
            ->with('success', 'Investigation report updated successfully.');
    }


    /**
     * Generate the investigation report PDF.
     */
    public function generate(InvestigationReport $report)
    {
        // Ensure the report belongs to the logged-in investigator.
        abort_unless($report->user_id === auth()->id(), 403);

        // Only draft reports can be generated.
        abort_unless($report->status === 'Draft', 403);

        // Retrieve the associated case and its information.
        $case = InvestigationCase::with([
            'user',
            'evidence.verifications',
            'evidence.analysisResults.rules',
            'findings',
        ])->findOrFail($report->investigation_case_id);

        // Retrieve investigation findings with related evidence.
        $findings = InvestigationFinding::with('evidence')
            ->where('investigation_case_id', $case->id)
            ->orderBy('recorded_at')
            ->get();

        // Generate a unique PDF filename.
        $filename = 'investigation-report-' . $report->id . '-' . Str::uuid() . '.pdf';

        // Prepare PDF content.
        $pdf = Pdf::loadView('investigator.reports.pdf', [
            'report' => $report,
            'case' => $case,
            'findings' => $findings,
        ])->setPaper('a4', 'portrait');

        // Store PDF in private storage.
        $directory = 'reports/' . $case->case_code;

        Storage::disk('local')->makeDirectory($directory);

        $path = $directory . '/' . $filename;

        Storage::disk('local')->put($path, $pdf->output());

        // Update report status after successful PDF generation.
        $report->update([
            'report_path' => $path,
            'generated_at' => now(),
            'status' => 'Generated',
        ]);

        // Open the generated PDF in the current response.
        return response()->file(
            Storage::disk('local')->path($path),
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' .
                    'Investigation-Report-' . $report->id . '.pdf"',
            ]
        );
    }



    /**
     * Preview the generated investigation report PDF.
     */
    public function preview(InvestigationReport $report)
    {
        // Ensure the report belongs to the logged-in investigator.
        abort_unless($report->user_id === auth()->id(), 403);

        // Ensure the PDF has been generated.
        abort_unless(
            $report->status === 'Generated' && $report->report_path,
            404
        );

        // Ensure the PDF file exists in private storage.
        abort_unless(
            Storage::disk('local')->exists($report->report_path),
            404
        );

        $filePath = Storage::disk('local')->path($report->report_path);

        return response()->file($filePath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' .
                basename($report->report_path) . '"',
        ]);
    }

    /**
     * Download the generated investigation report PDF.
     */
    public function download(InvestigationReport $report)
    {
        // Ensure the report belongs to the logged-in investigator.
        abort_unless($report->user_id === auth()->id(), 403);

        // Ensure the PDF has been generated.
        abort_unless(
            $report->status === 'Generated' && $report->report_path,
            404
        );

        // Ensure the PDF file exists in private storage.
        abort_unless(
            Storage::disk('local')->exists($report->report_path),
            404
        );

        return Storage::disk('local')->download(
            $report->report_path,
            'Investigation-Report-' . $report->id . '.pdf'
        );
    }
}
