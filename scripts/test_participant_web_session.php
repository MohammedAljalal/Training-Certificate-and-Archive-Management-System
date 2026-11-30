<?php
// scripts/test_participant_web_session.php
declare(strict_types=1);

$cookieJar = tempnam(sys_get_temp_dir(), 'cert_cookie_');

function request(string $url, string $method = 'GET', array $postData = [], string $cookieJar = ''): array {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieJar);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieJar);
    curl_setopt($ch, CURLOPT_TIMEOUT, 6);

    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
    }

    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return ['code' => $code, 'body' => (string)$body];
}

echo "========================================================\n";
echo " Testing Participant Web Portal Endpoints via Session\n";
echo "========================================================\n\n";

// 1. GET Login page & extract CSRF
$res = request('http://127.0.0.1:8000/login', 'GET', [], $cookieJar);
preg_match('/name="_csrf_token"\s+value="([^"]+)"/', $res['body'], $matches);
$csrf = $matches[1] ?? '';
echo "1. Login Page CSRF Extracted: " . ($csrf ? "OK" : "FAILED") . "\n";

// 2. POST Login with participant credentials
$loginRes = request('http://127.0.0.1:8000/login', 'POST', [
    '_csrf_token' => $csrf,
    'email'       => 'ahmed.rashidi@example.com',
    'password'    => 'Pass@2026',
], $cookieJar);

$loginOk = str_contains($loginRes['body'], 'Welcome') || str_contains($loginRes['body'], 'Participant');
echo "2. Participant Authentication: " . ($loginOk ? "PASS (Logged In)" : "FAIL") . "\n";

// 3. GET Participant Profile
$profileRes = request('http://127.0.0.1:8000/participant/profile', 'GET', [], $cookieJar);
$profileOk = str_contains($profileRes['body'], 'Personal Profile') || str_contains($profileRes['body'], 'Edit Profile');
echo "3. Participant Profile Page: " . ($profileOk ? "PASS (Profile Loaded)" : "FAIL") . "\n";

// 4. GET Participant Course Catalog
$catalogRes = request('http://127.0.0.1:8000/participant/catalog', 'GET', [], $cookieJar);
$catalogOk = str_contains($catalogRes['body'], 'Available Training Courses');
echo "4. Participant Catalog Page: " . ($catalogOk ? "PASS (Catalog Loaded)" : "FAIL") . "\n";

// 5. GET Participant Courses List
$coursesRes = request('http://127.0.0.1:8000/participant/courses', 'GET', [], $cookieJar);
$coursesOk = str_contains($coursesRes['body'], 'My Enrolled Courses');
echo "5. Participant Enrolled Courses Page: " . ($coursesOk ? "PASS (Courses Loaded)" : "FAIL") . "\n";

// 6. GET Participant Certificates
$certsRes = request('http://127.0.0.1:8000/participant/certificates', 'GET', [], $cookieJar);
$certsOk = str_contains($certsRes['body'], 'My Earned Certificates');
echo "6. Participant Certificates Page: " . ($certsOk ? "PASS (Certificates Loaded)" : "FAIL") . "\n";

@unlink($cookieJar);

echo "\nDone!\n";
