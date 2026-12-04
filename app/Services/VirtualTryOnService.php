<?php

namespace App\Services;

use App\Services\DecartVirtualTryOnService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Exception;

class VirtualTryOnService
{
    /**
     * No longer needs constructor - using Decart directly
     */
    public function __construct()
    {
        // Decart configuration is in DecartVirtualTryOnService
    }

    /**
     * Generate a virtual try-on using Decart batch API
     *
     * @param UploadedFile $personImage The person's photo
     * @param UploadedFile $clothImage The garment image  
     * @param string $clothType Category: 'upper', 'lower', or 'overall'
     * @return string Base64 image data URL for the result
     */
    public function generateTryOn(
        UploadedFile $personImage,
        UploadedFile $clothImage,
        string $clothType = 'upper'
    ): string {
        Log::info('Starting virtual try-on via Decart batch API');

        // Use Decart service instead
        $decartService = new DecartVirtualTryOnService();
        
        // Convert images to base64
        $personBase64 = base64_encode($personImage->get());
        $garmentBase64 = base64_encode($clothImage->get());
        
        // Generate prompt based on garment type
        $prompt = match($clothType) {
            'upper' => 'Substitute the current top with this garment. Match the fit and style naturally.',
            'lower' => 'Substitute the current bottom with this garment. Match the fit and style naturally.',
            'overall' => 'Substitute the entire outfit with this garment. Match the fit and style naturally.',
            default => 'Apply this garment naturally to the person.',
        };
        
        // Submit to Decart batch API
        $result = $decartService->submitBatchTryOn(
            $personBase64,
            $garmentBase64,
            $prompt
        );
        
        $taskId = $result['taskId'];
        Log::info('Decart batch job submitted', ['task_id' => $taskId]);
        
        // Poll for completion (max 2 minutes)
        $maxAttempts = 40; // 40 * 3 seconds = 2 minutes
        $attempt = 0;
        
        while ($attempt < $maxAttempts) {
            sleep(3); // Wait 3 seconds between checks
            
            $status = $decartService->getBatchTryOnStatus($taskId);
            
            if ($status['status'] === 'completed' && isset($status['output'])) {
                Log::info('Decart batch job completed', ['task_id' => $taskId]);
                // Return the output URL or base64 data
                return $status['output'];
            }
            
            if ($status['status'] === 'failed') {
                throw new Exception('Decart processing failed: ' . ($status['error'] ?? 'Unknown error'));
            }
            
            $attempt++;
            Log::debug('Polling Decart batch job', [
                'task_id' => $taskId,
                'attempt' => $attempt,
                'status' => $status['status']
            ]);
        }
        
        throw new Exception('Decart processing timeout after 2 minutes');
    }

    /**
     * Check if Decart API is online
     */
    public function checkApiHealth(): array
    {
        try {
            $decartService = new DecartVirtualTryOnService();
            return $decartService->checkApiHealth();
        } catch (Exception $e) {
            return [
                'online' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}
