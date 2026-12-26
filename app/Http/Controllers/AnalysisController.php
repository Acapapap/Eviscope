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
use App\Services\AiDetectionService;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpFoundation\Response;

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

    // Run AI-Based Media Analysis
    public function runAiMedia(
        DigitalEvidence $evidence,
        AiDetectionService $aiDetection
    ): RedirectResponse {

        abort_unless(auth()->user()->isInvestigator(), 403);

        // Ensure the evidence belongs to the logged-in investigator
        abort_unless(
            $evidence->case &&
                $evidence->case->user_id === auth()->id(),
            403
        );

        // Determine supported media type
        $extension = strtolower($evidence->file_type);

        $imageExtensions = ['jpg', 'jpeg', 'png'];
        $videoExtensions = ['mp4', 'mov'];

        if (
            $evidence->evidence_category !== 'Image' &&
            $evidence->evidence_category !== 'Video'
        ) {
            return back()->with(
                'error',
                'AI-Based Media Analysis only supports image and video evidence.'
            );
        }

        if (
            !in_array($extension, $imageExtensions, true) &&
            !in_array($extension, $videoExtensions, true)
        ) {
            return back()->with(
                'error',
                'The selected media format is not supported by AI analysis.'
            );
        }

        // Ensure evidence category matches its file extension
        $isImage = in_array($extension, $imageExtensions, true);

        if (
            ($evidence->evidence_category === 'Image' && !$isImage) ||
            ($evidence->evidence_category === 'Video' && $isImage)
        ) {
            return back()->with(
                'error',
                'Evidence category does not match the uploaded file format.'
            );
        }

        $disk = Storage::disk('local');

        // Ensure original and working copy exist
        if (
            !$disk->exists($evidence->file_path) ||
            !$evidence->working_copy_path ||
            !$disk->exists($evidence->working_copy_path) ||
            !$evidence->original_hash
        ) {
            return back()->with(
                'error',
                'AI analysis blocked. Evidence files are missing.'
            );
        }

        // Require the latest integrity verification to be Verified
        $latestVerification = $evidence->verifications()
            ->latest('verified_at')
            ->latest('id')
            ->first();

        if (
            !$latestVerification ||
            $latestVerification->verification_result !== 'Verified'
        ) {
            return back()->with(
                'error',
                'AI analysis blocked. Please verify evidence integrity again.'
            );
        }

        // Recalculate SHA-256 hashes immediately before AI analysis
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
            !hash_equals($evidence->original_hash, $originalHash) ||
            !hash_equals($evidence->original_hash, $workingHash)
        ) {
            return back()->with(
                'error',
                'AI analysis blocked. Evidence integrity verification failed.'
            );
        }

        // Send only the verified working copy to FastAPI
        $workingCopyPath = $disk->path(
            $evidence->working_copy_path
        );

        try {

            $prediction = $isImage
                ? $aiDetection->analyseImage($workingCopyPath)
                : $aiDetection->analyseVideo($workingCopyPath);

            // Prepare analysis result
            if (($prediction['status'] ?? null) === 'completed') {

                $fakeProbability = $prediction['fake_probability'];
                $realProbability = $prediction['real_probability'];

                $confidence = max(
                    $fakeProbability,
                    $realProbability
                ) * 100;

                $resultText = sprintf(
                    "Fake Probability: %.2f%%\nReal Probability: %.2f%%\nModel: DeepGuard MS-EffGCViT-B0",
                    $fakeProbability * 100,
                    $realProbability * 100
                );
            } elseif (($prediction['status'] ?? null) === 'inconclusive') {

                $confidence = null;

                $resultText = 'Inconclusive: ' . (
                    $prediction['message'] ??
                    'The AI model could not produce a reliable prediction.'
                );
            } else {
                throw new \RuntimeException(
                    'Unexpected response from AI detection service.'
                );
            }

            // Save the AI analysis result
            AnalysisResult::create([
                'analysis_type' => 'AI media',
                'result' => $resultText,
                'confidence_score' => isset($confidence)
                    ? round($confidence, 2)
                    : null,
                'analysis_date' => now(),
                'digital_evidence_id' => $evidence->id,
                'user_id' => auth()->id(),
            ]);
        } catch (\Throwable $exception) {

            report($exception);

            return back()->with(
                'error',
                'AI analysis could not be completed. Please check the AI detection service.'
            );
        }

        return redirect()
            ->route(
                'investigator.analysis.ai-media.results',
                $evidence->id
            )
            ->with(
                'success',
                'AI-Based Media Analysis completed successfully.'
            );
    }

    // Display AI-Based Media Analysis results
    public function showAiMediaResults(
        DigitalEvidence $evidence
    ): View {

        abort_unless(auth()->user()->isInvestigator(), 403);

        // Ensure the evidence belongs to the logged-in investigator
        abort_unless(
            $evidence->case &&
                $evidence->case->user_id === auth()->id(),
            403
        );

        // Retrieve the latest AI analysis result
        $analysisResult = $evidence->analysisResults()
            ->where('analysis_type', 'AI media')
            ->latest('analysis_date')
            ->firstOrFail();

        return view(
            'investigator.analysis.ai-media-results',
            compact('evidence', 'analysisResult')
        );
    }

    // Display original media evidence as a protected read-only preview
    public function showAiMediaPreview(
        DigitalEvidence $evidence
    ): Response|StreamedResponse {

        abort_unless(auth()->user()->isInvestigator(), 403);

        // Verify investigator ownership
        abort_unless(
            $evidence->case &&
                $evidence->case->user_id === auth()->id(),
            403
        );

        // Only image and video evidence can be previewed here
        abort_unless(
            in_array($evidence->evidence_category, ['Image', 'Video']),
            403
        );

        $disk = Storage::disk('local');

        abort_unless(
            $disk->exists($evidence->file_path),
            404
        );

        $extension = strtolower($evidence->file_type);

        $mimeTypes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'mp4' => 'video/mp4',
            'mov' => 'video/quicktime',
        ];

        abort_unless(isset($mimeTypes[$extension]), 415);

        return response()->file(
            $disk->path($evidence->file_path),
            [
                'Content-Type' => $mimeTypes[$extension],
                'Content-Disposition' => 'inline; filename="'
                    . basename($evidence->evidence_name)
                    . '.' . $extension . '"',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store',
            ]
        );
    }
}
