<?php

// Save this as check_gemini.php in the root
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Http;

$apiKey = env('GEMINI_API_KEY');
if (!$apiKey) {
    echo "GEMINI_API_KEY is not set.\n";
    exit(1);
}

echo "Checking Gemini API versions...\n";

$versions = ['v1', 'v1beta'];
foreach ($versions as $v) {
    echo "--- Testing $v ---\n";
    try {
        $response = Http::get("https://generativelanguage.googleapis.com/$v/models?key=$apiKey");
        if ($response->successful()) {
            $models = $response->json();
            echo "Successfully listed models for $v. First 3 models:\n";
            foreach (array_slice($models['models'], 0, 3) as $m) {
                echo " - " . $m['name'] . "\n";
            }
        } else {
            echo "Failed for $v: " . $response->status() . " " . $response->body() . "\n";
        }
    } catch (\Exception $e) {
        echo "Exception for $v: " . $e->getMessage() . "\n";
    }
}
