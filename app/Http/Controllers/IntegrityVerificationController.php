<?php

namespace App\Http\Controllers;

use App\Models\DigitalEvidence;
use App\Models\IntegrityVerification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\View\View;

class IntegrityVerificationController extends Controller
{
    public function show(DigitalEvidence $evidence): View
    {
        abort_unless(auth()->user()->isInvestigator(), 403);

        abort_unless(
            $evidence->case &&
                $evidence->case->user_id === auth()->id(),
            403
        );

        $verifications = $evidence->verifications()
            ->with('user')
            ->latest('verified_at')
            ->get();

        $latestVerification = $verifications->first();

        return view('investigator.analysis.verify-integrity', compact(
            'evidence',
            'verifications',
            'latestVerification'
        ));
    }

    public function verify(DigitalEvidence $evidence): RedirectResponse
    {
        abort_unless(auth()->user()->isInvestigator(), 403);

        // Ensure evidence belongs to the logged-in investigator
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
            !$disk->exists($evidence->working_copy_path)
        ) {
            return back()->with(
                'error',
                'Integrity verification failed. Original or working copy file is missing.'
            );
        }

        // Calculate fresh SHA-256 hashes
        $originalPath = $disk->path($evidence->file_path);
        $workingPath = $disk->path($evidence->working_copy_path);

        $actualOriginalHash = hash_file('sha256', $originalPath);
        $actualWorkingHash = hash_file('sha256', $workingPath);

        if ($actualOriginalHash === false || $actualWorkingHash === false) {
            return back()->with(
                'error',
                'Unable to calculate the SHA-256 hash.'
            );
        }

        // Compare both files against the original stored hash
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

        // Save verification record
        IntegrityVerification::create([
            'original_hash' => $evidence->original_hash,
            'current_hash' => $actualWorkingHash,
            'verification_result' => $isVerified
                ? 'Verified'
                : 'Mismatch',
            'verified_at' => now(),
            'digital_evidence_id' => $evidence->id,
            'user_id' => auth()->id(),
        ]);

        if (!$isVerified) {
            return back()->with(
                'error',
                'Integrity verification failed. The original evidence or working copy may have been modified.'
            );
        }

        return back()->with(
            'success',
            'Evidence integrity successfully verified. Both original and working copy passed SHA-256 verification.'
        );
    }
}
