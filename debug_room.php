<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Test room availability queries
use App\Services\ChatAIService;

echo "=== Testing Room Availability Queries ===\n";

try {
    $chatService = new ChatAIService();
    
    $testMessages = [
        "What rooms are available?",  // Should still work
        "available rooms",
        "vacant rooms",
        "free rooms",
        "Do you have rooms available?"
    ];
    
    foreach ($testMessages as $msg) {
        echo "Testing: '$msg'\n";
        $response = $chatService->handleCustomerQuery($msg);
        echo "Response: " . substr($response, 0, 100) . "...\n";
        echo "---\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
