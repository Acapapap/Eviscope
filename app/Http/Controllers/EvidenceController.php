<?php

namespace App\Http\Controllers;

use App\Models\DigitalEvidence;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use App\Models\InvestigationCase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Services\ExifToolService;

class EvidenceController extends Controller
{
    // Display evidence uploaded by the logged-in investigator

    // Display investigation cases for Evidence Management
    public function index(Request $request): View
    {
        abort_unless(auth()->user()->isInvestigator(), 403);

        $cases = \App\Models\InvestigationCase::where('user_id', auth()->id())
            ->withCount('evidence')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('case_code', 'like', "%{$search}%")
                        ->orWhere('case_title', 'like', "%{$search}%");
                });
            })
            ->when($request->case_status, function ($query, $status) {
                $query->where('case_status', $status);
            })
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('investigator.evidence.index', compact('cases'));
    }

    // Display evidence belonging to a specific case
    public function showCase(InvestigationCase $case): View
    {
        abort_unless(auth()->user()->isInvestigator(), 403);

        // Ensure the case belongs to the logged-in investigator
        abort_unless($case->user_id === auth()->id(), 403);

        $evidence = $case->evidence()
            ->with(['user', 'verifications' => function ($query) {
                $query->latest('verified_at');
            }])
            ->latest('uploaded_at')
            ->paginate(10);

        return view('investigator.evidence.case', compact('case', 'evidence'));
    }

    // Display extracted metadata for specific evidence
    public function showMetadata(DigitalEvidence $evidence): View
    {
        abort_unless(auth()->user()->isInvestigator(), 403);

        // Ensure evidence belongs to the logged-in investigator
        abort_unless(
            $evidence->case && $evidence->case->user_id === auth()->id(),
            403
        );

        // Retrieve extracted metadata
        $metadata = $evidence->metadata()
            ->orderBy('metadata_type')
            ->orderBy('metadata_name')
            ->get();

        return view('investigator.evidence.metadata', compact(
            'evidence',
            'metadata'
        ));
    }

    // Display the evidence upload form
    public function create(InvestigationCase $case): View
    {
        abort_unless(auth()->user()->isInvestigator(), 403);

        // Ensure the case belongs to the logged-in investigator
        abort_unless($case->user_id === auth()->id(), 403);

        // Prevent uploading evidence to closed cases
        abort_if($case->case_status === 'Closed', 403);

        return view('investigator.evidence.create', compact('case'));
    }


    // Store uploaded digital evidence

    // Store uploaded digital evidence
    public function store(
        Request $request,
        InvestigationCase $case,
        ExifToolService $exifTool
    ): RedirectResponse {

        abort_unless(auth()->user()->isInvestigator(), 403);

        // Ensure the case belongs to the logged-in investigator
        abort_unless($case->user_id === auth()->id(), 403);

        // Prevent uploading evidence to closed cases
        abort_if($case->case_status === 'Closed', 403);

        $validated = $request->validate([
            'evidence_name' => ['required', 'string', 'max:255'],
            'evidence_category' => ['required', 'in:Email,Image,Video,Document,Other'],
            'description' => ['nullable', 'string'],
            'evidence_file' => [
                'required',
                'file',
                'max:20480',
                'mimes:eml,msg,pdf,doc,docx,xls,xlsx,csv,txt,jpg,jpeg,png,gif,mp4,mov,zip'
            ],
        ]);

        $file = $request->file('evidence_file');

        // Generate SHA-256 hash from the uploaded original
        $originalHash = hash_file('sha256', $file->getRealPath());

        $extension = strtolower($file->getClientOriginalExtension());
        $filename = Str::uuid() . '.' . $extension;

        // Define case-specific original and working folders
        $basePath = 'evidence/' . $case->case_code;

        $originalFolder = $basePath . '/original';
        $workingFolder = $basePath . '/working';

        Storage::disk('local')->makeDirectory($originalFolder);
        Storage::disk('local')->makeDirectory($workingFolder);

        // Store the original evidence file
        $originalPath = Storage::disk('local')->putFileAs(
            $originalFolder,
            $file,
            $filename
        );

        if (!$originalPath) {
            return back()
                ->withInput()
                ->withErrors([
                    'evidence_file' => 'Unable to store the original evidence file.'
                ]);
        }

        // Define working copy path
        $workingPath = $workingFolder . '/' . $filename;

        try {

            // Create working copy
            $copied = Storage::disk('local')->copy(
                $originalPath,
                $workingPath
            );

            if (!$copied) {
                throw new \RuntimeException('Unable to create the working copy.');
            }

            // Generate SHA-256 hash of working copy
            $workingHash = hash_file(
                'sha256',
                Storage::disk('local')->path($workingPath)
            );

            // Verify original and working copy integrity
            if (!hash_equals($originalHash, $workingHash)) {
                throw new \RuntimeException('Working copy integrity verification failed.');
            }

            // Save evidence information in database
            $evidence = DigitalEvidence::create([
                'evidence_name' => $validated['evidence_name'],
                'evidence_category' => $validated['evidence_category'],
                'description' => $validated['description'] ?? null,
                'file_path' => $originalPath,
                'file_type' => $extension,
                'file_size' => $file->getSize(),
                'original_hash' => $originalHash,
                'working_copy_path' => $workingPath,
                'working_copy_hash' => $workingHash,
                'uploaded_at' => now(),
                'investigation_case_id' => $case->id,
                'user_id' => auth()->id(),
            ]);
        } catch (\Throwable $exception) {

            // Remove files if evidence storage or verification fails
            Storage::disk('local')->delete([
                $originalPath,
                $workingPath,
            ]);

            throw $exception;
        }

        // Automatically extract metadata from the working copy
        try {

            $metadataCount = $exifTool->saveMetadata($evidence);

            $successMessage = 'Evidence uploaded successfully. Original and working copy created, SHA-256 integrity verified, and ' . $metadataCount . ' metadata records extracted.';
        } catch (\Throwable $exception) {

            // Preserve uploaded evidence if metadata extraction fails
            report($exception);

            $successMessage = 'Evidence uploaded successfully. Original and working copy created and SHA-256 integrity verified. However, metadata extraction failed.';
        }

        return redirect()
            ->route('investigator.evidence.case', ['case' => $case->id])
            ->with('success', $successMessage);
    }
}
