<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    private const ALLOWED_LABELS = ['luka', 'obat', 'tidak_relevan'];

    /**
     * Mengirim gambar ke Python FastAPI untuk klasifikasi CNN
     *
     * @return array{success: bool, label?: string, confidence?: float, model_version?: string, message?: string}
     */
    public function predictImage(string $imagePath): array
    {
        $url = config('services.ai_service.url').'/api/v1/predict';
        $token = config('services.ai_service.token');

        try {
            $response = Http::withHeaders([
                'x-ai-service-token' => $token,
            ])
                ->connectTimeout(3)
                ->timeout(config('services.ai_service.timeout'))
                ->attach('file', file_get_contents($imagePath), 'image.jpg')
                ->post($url);

            $label = $response->json('label');
            if ($response->successful()
                && is_string($label)
                && in_array($label, self::ALLOWED_LABELS, true)
                && is_numeric($response->json('confidence_score'))
                && is_string($response->json('model_version'))
                && (float) $response->json('confidence_score') >= 0
                && (float) $response->json('confidence_score') <= 1) {
                return [
                    'success' => true,
                    'label' => $label,
                    'confidence' => (float) $response->json('confidence_score'),
                    'model_version' => $response->json('model_version'),
                ];
            }

            Log::error('AI Service returned an invalid response.', [
                'status' => $response->status(),
                'label' => $label,
            ]);

            return ['success' => false, 'message' => 'Gagal dari Python API.'];

        } catch (\Throwable $e) {
            Log::error('AI Service connection failed.', [
                'exception' => $e,
            ]);

            return ['success' => false, 'message' => 'Layanan AI sedang offline.'];
        }
    }
}
