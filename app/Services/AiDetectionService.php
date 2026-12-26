<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class AiDetectionService
{
    private string $baseUrl;
    private string $apiKey;

    public function __construct()
    {
        $this->baseUrl = rtrim(
            config('services.eviscope_ai.url'),
            '/'
        );

        $this->apiKey = config('services.eviscope_ai.api_key');

        if (empty($this->apiKey)) {
            throw new RuntimeException(
                'EviScope AI API key is not configured.'
            );
        }
    }

    public function analyseImage(string $filePath): array
    {
        return $this->predict('/predict/image', $filePath);
    }

    public function analyseVideo(string $filePath): array
    {
        return $this->predict('/predict/video', $filePath);
    }

    private function predict(string $endpoint, string $filePath): array
    {
        try {
            $response = Http::timeout(300)
                ->withHeaders([
                    'X-API-Key' => $this->apiKey,
                ])
                ->post($this->baseUrl . $endpoint, [
                    'file_path' => $filePath,
                ]);

            if ($response->failed()) {
                Log::error('EviScope AI API request failed.', [
                    'endpoint' => $endpoint,
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);

                throw new RuntimeException(
                    'AI detection request failed with status '
                    . $response->status()
                );
            }

            return $response->json();

        } catch (\Illuminate\Http\Client\ConnectionException $exception) {
            Log::error('Unable to connect to EviScope AI API.', [
                'message' => $exception->getMessage(),
            ]);

            throw new RuntimeException(
                'Unable to connect to the EviScope AI service.',
                0,
                $exception
            );
        }
    }
}