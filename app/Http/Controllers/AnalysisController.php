<?php

namespace App\Http\Controllers;

use App\Models\InvestigationCase;
use App\Models\DigitalEvidence;
use App\Models\IntegrityVerification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use App\Models\AnalysisResult;
use App\Services\EmailParserService;
use App\Services\RuleBasedDetectionService;
use Illuminate\Support\Facades\DB;

class AnalysisController extends Controller
{
    // Display investigation cases
    public function index(): View
    {
        abort_unless(auth()->user()->isInvestigator(), 403);

        $cases = InvestigationCase::where('user_id', auth()->id())
            ->withCount('evidence')
            ->latest('updated_at')
            ->paginate(10);

        return view('investigator.analysis.index', compact('cases'));
    }

    // Display evidence belonging to the selected case
    public function showCase(InvestigationCase $case): View
    {
        abort_unless(auth()->user()->isInvestigator(), 403);
        abort_unless($case->user_id === auth()->id(), 403);

        $evidence = $case->evidence()
            ->with(['verifications' => function ($query) {
                $query->latest('verified_at');
            }])
            ->latest('uploaded_at')
            ->paginate(10);

        return view('investigator.analysis.case', compact(
            'case',
            'evidence'
        ));
    }

    // Verify evidence integrity before allowing forensic analysis
    public function methods(DigitalEvidence $evidence): View|RedirectResponse
    {
        abort_unless(auth()->user()->isInvestigator(), 403);

        abort_unless(
            $evidence->case &&
                $evidence->case->user_id === auth()->id(),
            403
        );

        $disk = Storage::disk('local');

        // Check whether both evidence files exist
        if (
            !$disk->exists($evidence->file_path) ||
            !$evidence->working_copy_path ||
            !$disk->exists($evidence->working_copy_path) ||
            !$evidence->original_hash
        ) {
            return redirect()
                ->route('investigator.analysis.verify-integrity.show', $evidence->id)
                ->with('error', 'Analysis blocked. Evidence files are missing or the original hash is unavailable.');
        }

        // Calculate fresh SHA-256 hashes
        $originalPath = $disk->path($evidence->file_path);
        $workingPath = $disk->path($evidence->working_copy_path);

        $actualOriginalHash = hash_file('sha256', $originalPath);
        $actualWorkingHash = hash_file('sha256', $workingPath);

        if (
            $actualOriginalHash === false ||
            $actualWorkingHash === false
        ) {
            return redirect()
                ->route('investigator.analysis.verify-integrity.show', $evidence->id)
                ->with('error', 'Analysis blocked. Unable to calculate SHA-256 hashes.');
        }

        // Compare original and working copy against the stored hash
        $originalMatches = hash_equals(
            $evidence->original_hash,
            $actualOriginalHash
        );

        $workingMatches = hash_equals(
            $evidence->original_hash,
            $actualWorkingHash
        );

        $filesMatch = hash_equals(
            $actualOriginalHash,
            $actualWorkingHash
        );

        $isVerified = $originalMatches && $workingMatches && $filesMatch;

        // Save the latest verification result
        IntegrityVerification::create([
            'original_hash' => $evidence->original_hash,
            'current_hash' => $actualWorkingHash,
            'verification_result' => $isVerified ? 'Verified' : 'Mismatch',
            'verified_at' => now(),
            'digital_evidence_id' => $evidence->id,
            'user_id' => auth()->id(),
        ]);

        // Block analysis if integrity verification fails
        if (!$isVerified) {
            return redirect()
                ->route('investigator.analysis.verify-integrity.show', $evidence->id)
                ->with('error', 'Analysis blocked. Evidence integrity verification failed. Please investigate the hash mismatch.');
        }

        // Allow the investigator to choose an analysis method
        return view('investigator.analysis.methods', compact('evidence'));
    }

    // Run rule-based detection on verified email evidence
    public function runRuleBased(
        DigitalEvidence $evidence,
        EmailParserService $parser,
        RuleBasedDetectionService $detector
    ): RedirectResponse {

        abort_unless(auth()->user()->isInvestigator(), 403);

        abort_unless(
            $evidence->case &&
                $evidence->case->user_id === auth()->id(),
            403
        );

        // Only allow email evidence in EML format
        if (
            $evidence->evidence_category !== 'Email' ||
            strtolower(pathinfo($evidence->file_path, PATHINFO_EXTENSION)) !== 'eml'
        ) {
            return back()->with(
                'error',
                'Rule-Based Detection only supports EML email evidence.'
            );
        }

        $disk = Storage::disk('local');

        // Ensure evidence files exist
        if (
            !$disk->exists($evidence->file_path) ||
            !$evidence->working_copy_path ||
            !$disk->exists($evidence->working_copy_path)
        ) {
            return back()->with(
                'error',
                'Analysis blocked. Evidence files are missing.'
            );
        }

        // Verify evidence integrity again before analysis
        $originalHash = hash_file(
            'sha256',
            $disk->path($evidence->file_path)
        );

        $workingHash = hash_file(
            'sha256',
            $disk->path($evidence->working_copy_path)
        );

        if (
            $originalHash === false ||
            $workingHash === false ||
            !$evidence->original_hash ||
            !hash_equals($evidence->original_hash, $originalHash) ||
            !hash_equals($evidence->original_hash, $workingHash)
        ) {
            return back()->with(
                'error',
                'Analysis blocked. Evidence integrity verification failed.'
            );
        }

        // Parse the verified working copy
        $email = $parser->parse(
            $disk->path($evidence->working_copy_path)
        );

        // Run configured detection rules
        $matches = $detector->analyse($email);

        // Save analysis results and matched rules
        DB::transaction(function () use ($evidence, $matches) {

            $resultText = empty($matches)
                ? 'No configured indicators matched.'
                : count($matches) . ' detection rule(s) matched.';

            $analysisResult = AnalysisResult::create([
                'analysis_type' => 'Rule-based',
                'result' => $resultText,
                'confidence_score' => null,
                'analysis_date' => now(),
                'digital_evidence_id' => $evidence->id,
                'user_id' => auth()->id(),
            ]);

            foreach ($matches as $match) {
                $analysisResult->rules()->attach(
                    $match['rule_id'],
                    [
                        'matched_indicator' => implode(
                            ', ',
                            $match['matched_indicators']
                        ),
                    ]
                );
            }
        });

        return redirect()
            ->route('investigator.analysis.rule-based.results', $evidence->id)
            ->with('success', 'Rule-Based Detection completed successfully.');
    }

    // Display Rule-Based Detection results
    public function showRuleBasedResults(
        DigitalEvidence $evidence,
        EmailParserService $parser
    ): View {

        abort_unless(auth()->user()->isInvestigator(), 403);

        abort_unless(
            $evidence->case &&
                $evidence->case->user_id === auth()->id(),
            403
        );

        $analysisResult = $evidence->analysisResults()
            ->where('analysis_type', 'Rule-based')
            ->with('rules')
            ->latest('analysis_date')
            ->firstOrFail();

        // Display the original email as read-only evidence
        $disk = Storage::disk('local');

        abort_unless($disk->exists($evidence->file_path), 404);

        $email = $parser->parse(
            $disk->path($evidence->file_path)
        );

        return view(
            'investigator.analysis.rule-based-results',
            compact('evidence', 'analysisResult', 'email')
        );
    }
}
