<?php
// scripts/test_http_endpoints.php
declare(strict_types=1);

$urls = [
    'http://127.0.0.1:8000/',
    'http://127.0.0.1:8000/login',
    'http://127.0.0.1:8000/verify',
];

echo "Testing HTTP Endpoints:\n";

foreach ($urls as $url) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    $response = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);

    if ($code === 200) {
        $hasPhpError = str_contains($response, 'Fatal error') || str_contains($response, 'Parse error') || str_contains($response, 'Notice:') || str_contains($response, 'Warning:');
        if ($hasPhpError) {
            echo "  [FAIL] $url returned 200 but contained PHP errors!\n";
        } else {
            echo "  [PASS] $url -> HTTP $code OK\n";
        }
    } else {
        echo "  [FAIL] $url -> HTTP $code (Error: $err)\n";
    }
}
