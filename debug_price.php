<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Test price queries specifically
use App\Services\ChatAIService;

echo "=== Testing Price Queries ===\n";

try {
    $chatService = new ChatAIService();
    
    // Test exact message from suggestion button
    $testMessage = "How much do your rooms cost?";
    echo "Testing message: '$testMessage'\n";
    
    $response = $chatService->handleCustomerQuery($testMessage);
    echo "Response: " . $response . "\n";
    
    // Test other variations
    $testMessages = [
        "How much do your rooms cost?",  // From suggestion button
        "price",
        "cost",
        "rate",
        "how much",
        "what are your prices",
        "room rates",
        "how much is a room"
    ];
    
    echo "\n=== Testing Variations ===\n";
    foreach ($testMessages as $msg) {
        echo "Testing: '$msg'\n";
        $response = $chatService->handleCustomerQuery($msg);
        echo "Response: " . substr($response, 0, 100) . "...\n";
        echo "---\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
