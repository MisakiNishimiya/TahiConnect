<?php

require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$apiKey = config('services.decart.api_key');

echo "=== Testing Decart Batch API Access ===\n\n";

// Try to submit a simple batch job (just to see if it's accepted)
echo "Testing batch job submission (won't actually process)...\n";

try {
    // Create a minimal test - just check if the endpoint accepts our key
    $response = \Illuminate\Support\Facades\Http::withHeaders([
        'x-api-key' => $apiKey,
    ])->timeout(10)->get('https://api.decart.ai/v1/jobs');
    
    echo "Jobs endpoint status: " . $response->status() . "\n";
    if ($response->successful()) {
        echo "✓ Batch API access: WORKING\n";
        echo "Response: " . $response->body() . "\n";
    } else {
        echo "Response: " . $response->body() . "\n";
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\n";
echo "=== Conclusion ===\n\n";
echo "If you can create tokens but realtime fails:\n";
echo "- Your account exists and API key is valid\n";
echo "- Free credits may have run out\n";
echo "- OR realtime access requires payment setup\n\n";
echo "Solution:\n";
echo "1. Check https://platform.decart.ai/settings/billing\n";
echo "2. Add payment method (even if you have free credits)\n";
echo "3. This often unlocks realtime features\n";
echo "4. You'll only be charged AFTER free credits run out\n\n";
echo "Or contact: support@decart.ai\n";
