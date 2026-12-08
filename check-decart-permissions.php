<?php

require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$apiKey = config('services.decart.api_key');

echo "=== Decart API Key Diagnostic ===\n\n";
echo "API Key: " . substr($apiKey, 0, 30) . "...\n\n";

// 1. Try to create a client token
echo "1. Testing client token creation...\n";
try {
    $response = \Illuminate\Support\Facades\Http::withHeaders([
        'x-api-key' => $apiKey,
        'Content-Type' => 'application/json',
    ])->timeout(10)->send('POST', 'https://api.decart.ai/v1/client/tokens', [
        'body' => json_encode(new \stdClass())
    ]);
    
    if ($response->successful()) {
        $data = $response->json();
        echo "   ✓ Token creation SUCCESSFUL\n";
        echo "   - Expires at: " . ($data['expiresAt'] ?? 'N/A') . "\n";
        
        // Decode the JWT to see permissions
        $token = $data['apiKey'] ?? $data['token'] ?? null;
        if ($token) {
            $parts = explode('.', $token);
            if (count($parts) === 3) {
                $payload = json_decode(base64_decode(strtr($parts[1], '-_', '+/')), true);
                echo "   - Models allowed: " . json_encode($payload['models'] ?? 'ALL (unrestricted)') . "\n";
                echo "   - Origins allowed: " . json_encode($payload['origins'] ?? 'ALL (unrestricted)') . "\n";
                echo "   - Realtime limit: " . json_encode($payload['realtimeConcurrentSessionLimit'] ?? 'No limit') . "\n";
                echo "   - Constraints: " . json_encode($payload['constraints'] ?? 'None') . "\n";
            }
        }
    } else {
        echo "   ✗ Token creation FAILED\n";
        echo "   - Status: " . $response->status() . "\n";
        echo "   - Response: " . $response->body() . "\n";
    }
} catch (\Exception $e) {
    echo "   ✗ ERROR: " . $e->getMessage() . "\n";
}

echo "\n";

// 2. Check account info
echo "2. Checking account information...\n";
try {
    $response = \Illuminate\Support\Facades\Http::withHeaders([
        'x-api-key' => $apiKey,
    ])->timeout(10)->get('https://api.decart.ai/v1/account');
    
    if ($response->successful()) {
        echo "   ✓ Account info retrieved\n";
        echo "   - Response: " . $response->body() . "\n";
    } else {
        echo "   ⚠ Account endpoint returned: " . $response->status() . "\n";
        if ($response->status() === 404) {
            echo "   (This is normal - endpoint may not exist)\n";
        } else {
            echo "   - Response: " . $response->body() . "\n";
        }
    }
} catch (\Exception $e) {
    echo "   ⚠ Could not reach account endpoint: " . $e->getMessage() . "\n";
}

echo "\n";

// 3. Try listing available models
echo "3. Checking available models...\n";
try {
    $response = \Illuminate\Support\Facades\Http::withHeaders([
        'x-api-key' => $apiKey,
    ])->timeout(10)->get('https://api.decart.ai/v1/models');
    
    if ($response->successful()) {
        echo "   ✓ Models list retrieved\n";
        $models = $response->json();
        if (is_array($models)) {
            echo "   - Available models: " . implode(', ', $models) . "\n";
        } else {
            echo "   - Response: " . json_encode($models) . "\n";
        }
    } else {
        echo "   ⚠ Models endpoint returned: " . $response->status() . "\n";
        if ($response->status() === 404) {
            echo "   (This is normal - endpoint may not exist)\n";
        }
    }
} catch (\Exception $e) {
    echo "   ⚠ Could not reach models endpoint: " . $e->getMessage() . "\n";
}

echo "\n";

// 4. Important diagnostic info
echo "=== Diagnostic Summary ===\n\n";
echo "If token creation succeeded but realtime connection fails:\n";
echo "1. ✓ API key is valid\n";
echo "2. ✓ You have basic API access\n";
echo "3. ✗ REALTIME access may not be enabled on your account\n\n";
echo "Common causes:\n";
echo "- Billing not set up (realtime requires payment)\n";
echo "- Account not approved for realtime features\n";
echo "- API key created before realtime access was granted\n";
echo "- Free tier doesn't include realtime (only batch)\n\n";
echo "Solution:\n";
echo "1. Check your Decart dashboard: https://platform.decart.ai/settings/keys\n";
echo "2. Verify billing is set up: https://platform.decart.ai/settings/billing\n";
echo "3. Contact Decart support: support@decart.ai\n";
echo "   - Mention you're getting 'signaling: server error received'\n";
echo "   - Ask to enable realtime access for lucy-vton-latest\n";
echo "   - Provide your API key name: 'Tahiconnect'\n\n";
