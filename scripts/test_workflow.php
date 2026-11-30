<?php
// scripts/test_workflow.php
// Automated Verification Test Suite for CertiArchive

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

if (file_exists(dirname(__DIR__) . '/.env')) {
    $dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
    $dotenv->safeLoad();
}

require_once dirname(__DIR__) . '/app/Helpers/functions.php';
require_once dirname(__DIR__) . '/app/Helpers/security.php';

use App\Models\Database;
use App\Models\User;
use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use App\Models\Certificate;
use App\Models\ActivityLog;
use App\Services\AuthService;
use App\Services\CertificateService;
use App\Services\PDFService;

echo "====================================================\n";
echo " CertiArchive - Comprehensive Workflow Test Suite\n";
echo "====================================================\n\n";

$passCount = 0;
$failCount = 0;

function assertTest(string $description, bool $condition): void {
    global $passCount, $failCount;
    if ($condition) {
        echo "  [PASS] $description\n";
        $passCount++;
    } else {
        echo "  [FAIL] $description\n";
        $failCount++;
    }
}

// 1. Database Connection
$db = Database::getInstance();
assertTest("Database connection established via PDO", $db instanceof PDO);

// 2. Authentication: Admin Login
$auth = new AuthService();
$adminAuth = $auth->attempt('admin@certiarchive.test', 'Admin@2026');
assertTest("Admin login succeeds with valid credentials", $adminAuth['success'] === true && $adminAuth['user']['role'] === 'admin');

// 3. Authentication: Invalid Password
$badAuth = $auth->attempt('admin@certiarchive.test', 'WrongPassword!');
assertTest("Login rejected with invalid password", $badAuth['success'] === false);

// 4. Authentication: Participant Login
$partAuth = $auth->attempt('ahmed.rashidi@example.com', 'Pass@2026');
assertTest("Participant login succeeds with valid credentials", $partAuth['success'] === true && $partAuth['user']['role'] === 'participant');

// 5. Course CRUD
$courseModel = new Course();
$testCode = 'CRS-TEST-' . time();
$courseId = $courseModel->create([
    'course_code' => $testCode,
    'title'       => 'Test Course Lifecycle',
    'description' => 'Automated test course description',
    'start_date'  => '2026-06-01',
    'end_date'    => '2026-08-01',
    'status'      => 'upcoming',
]);
assertTest("Course created in database with ID #$courseId", $courseId > 0);

$fetchedCourse = $courseModel->findById($courseId);
assertTest("Course fetched by ID matches course code", $fetchedCourse['course_code'] === $testCode);

$courseModel->update($courseId, [
    'course_code' => $testCode,
    'title'       => 'Updated Test Course Title',
    'description' => 'Updated description',
    'start_date'  => '2026-06-01',
    'end_date'    => '2026-08-01',
    'status'      => 'active',
]);
$updatedCourse = $courseModel->findById($courseId);
assertTest("Course updated successfully to status 'active'", $updatedCourse['title'] === 'Updated Test Course Title' && $updatedCourse['status'] === 'active');

// 6. Participant CRUD & Auto Code
$userModel = new User();
$partModel = new Participant();
$testEmail = 'test.participant.' . time() . '@example.com';
$newUserId = $userModel->create([
    'full_name'     => 'Automated Test Participant',
    'email'         => $testEmail,
    'password_hash' => hash_password('TestPass@123'),
    'role'          => 'participant',
    'is_active'     => 1,
]);
$partCode = $partModel->generateCode();
$newPartId = $partModel->create($newUserId, [
    'participant_code' => $partCode,
    'phone'            => '+966-55-999-8888',
    'organization'     => 'University of Tabuk QA Lab',
]);
assertTest("Participant created with auto-code $partCode", $newPartId > 0 && str_starts_with($partCode, 'PART-'));

// 7. Enrollment & Duplicate Prevention
$enrollModel = new Enrollment();
$enrollId = $enrollModel->create([
    'participant_id' => $newPartId,
    'course_id'      => $courseId,
    'status'         => 'registered',
]);
assertTest("Participant enrolled in course (Enrollment #$enrollId)", $enrollId > 0);

$isDuplicate = $enrollModel->exists($newPartId, $courseId);
assertTest("Duplicate check identifies existing enrollment", $isDuplicate === true);

// 8. Enrollment Progression to Completed
$enrollModel->updateStatus($enrollId, 'in_progress');
$eInProgress = $enrollModel->findById($enrollId);
assertTest("Enrollment status updated to 'in_progress'", $eInProgress['status'] === 'in_progress');

$enrollModel->updateStatus($enrollId, 'completed', date('Y-m-d H:i:s'));
$eCompleted = $enrollModel->findById($enrollId);
assertTest("Enrollment status updated to 'completed' with completion date", $eCompleted['status'] === 'completed' && !empty($eCompleted['completed_at']));

// 9. Certificate Generation & PDF Compilation
$certService = new CertificateService();
$certGen = $certService->generate($enrollId, $adminAuth['user']['id']);
assertTest("Certificate generated with unique number: {$certGen['cert_number']}", $certGen['success'] === true && !empty($certGen['cert_number']));

$certModel = new Certificate();
$certRecord = $certModel->findById((int)$certGen['cert_id']);
$pdfPath = dirname(__DIR__) . '/' . $certRecord['pdf_path'];
assertTest("Physical PDF certificate file exists on disk", file_exists($pdfPath) && filesize($pdfPath) > 5000);

// 10. Duplicate Certificate Prevention
$duplicateCertGen = $certService->generate($enrollId, $adminAuth['user']['id']);
assertTest("System blocks duplicate certificate for same completed enrollment", $duplicateCertGen['success'] === false);

// 11. Public Verification Search by Number
$verifyByNum = $certModel->findByNumber($certGen['cert_number']);
assertTest("Verification search finds certificate by number", $verifyByNum !== null && $verifyByNum['full_name'] === 'Automated Test Participant');

// 12. Public Verification Search by Participant Name
$verifyByName = $certModel->search('Automated Test');
assertTest("Verification search finds certificate by partial participant name", count($verifyByName) > 0);

// 13. Certificate Revocation & Archiving
$certModel->revoke((int)$certGen['cert_id']);
$revokedCert = $certModel->findById((int)$certGen['cert_id']);
assertTest("Certificate status updated to 'revoked'", $revokedCert['status'] === 'revoked');

$certModel->archive((int)$certGen['cert_id']);
$archivedCert = $certModel->findById((int)$certGen['cert_id']);
assertTest("Certificate archived with timestamp (history preserved)", !empty($archivedCert['archived_at']));

// 14. Activity Logs
$logModel = new ActivityLog();
$logs = $logModel->getAll(10);
assertTest("Activity log recorded administrative actions", count($logs) > 0);

echo "\n====================================================\n";
echo " Test Suite Finished: $passCount Passed, $failCount Failed\n";
echo "====================================================\n";

if ($failCount > 0) {
    exit(1);
}
