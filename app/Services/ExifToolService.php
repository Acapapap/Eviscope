<?php

namespace App\Services;

use Symfony\Component\Process\Process;
use RuntimeException;
use App\Models\EvidenceMetadata;
use App\Models\DigitalEvidence;

class ExifToolService
{
    public function extractMetadata(string $filePath): array
    {
        $exifToolPath = config('services.exiftool.path');

        if (!file_exists($exifToolPath)) {
            throw new RuntimeException('ExifTool executable was not found.');
        }

        if (!file_exists($filePath)) {
            throw new RuntimeException('Evidence file was not found.');
        }

        $process = new Process([
            $exifToolPath,
            '-json',
            '-G1',
            $filePath,
        ]);

        $process->setTimeout(30);
        $process->run();

        if (!$process->isSuccessful()) {
            throw new RuntimeException(
                'ExifTool extraction failed: ' . $process->getErrorOutput()
            );
        }

        $metadata = json_decode($process->getOutput(), true);

        if (!is_array($metadata) || !isset($metadata[0])) {
            throw new RuntimeException('Invalid metadata output from ExifTool.');
        }

        return $metadata[0];
    }

    public function saveMetadata(DigitalEvidence $evidence): int
    {
        // Get the absolute path of the working copy
        $workingCopyPath = \Storage::disk('local')->path(
            $evidence->working_copy_path
        );

        // Extract metadata using ExifTool
        $metadata = $this->extractMetadata($workingCopyPath);

        // Remove SourceFile because it contains a local server path
        unset($metadata['SourceFile']);

        $savedCount = 0;

        foreach ($metadata as $key => $value) {

            // Separate metadata group and metadata name
            $parts = explode(':', $key, 2);

            $metadataType = count($parts) === 2
                ? $parts[0]
                : 'General';

            $metadataName = count($parts) === 2
                ? $parts[1]
                : $parts[0];

            // Convert arrays or objects into JSON
            $metadataValue = is_array($value) || is_object($value)
                ? json_encode($value)
                : (string) $value;

            EvidenceMetadata::create([
                'metadata_type' => $metadataType,
                'metadata_name' => $metadataName,
                'metadata_value' => $metadataValue,
                'extracted_at' => now(),
                'digital_evidence_id' => $evidence->id,
            ]);

            $savedCount++;
        }

        return $savedCount;
    }
}
