<?php
// scripts/test_participant_crud.php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\User;

$passed = 0;
$failed = 0;

function assertTest(string $description, bool $condition): void {
    global $passed, $failed;
    if ($condition) {
        echo "  [PASS] $description\n";
        $passed++;
    } else {
        echo "  [FAIL] $description\n";
        $failed++;
    }
}

echo "====================================================\n";
echo " CertiArchive - Participant Portal CRUD Test Suite\n";
echo "====================================================\n\n";

$partModel   = new Participant();
$userModel   = new User();
$courseModel = new Course();
$enrollModel = new Enrollment();

// 1. Fetch existing participant
$participant = $partModel->findById(1);
assertTest('Participant found by ID #1', $participant !== null);

$originalName = $participant['full_name'];
$originalPhone = $participant['phone'];

// 2. Test Profile Update (U)
$testName  = 'Ahmed Rashidi (Updated)';
$testPhone = '+966 50 123 4567';
$testOrg   = 'Tabuk College of Computing';

$userModel->update((int)$participant['user_id'], ['full_name' => $testName]);
$partModel->update(1, ['phone' => $testPhone, 'organization' => $testOrg]);

$updatedPart = $partModel->findById(1);
assertTest('Participant name updated in users table', $updatedPart['full_name'] === $testName);
assertTest('Participant phone updated in participants table', $updatedPart['phone'] === $testPhone);
assertTest('Participant organization updated', $updatedPart['organization'] === $testOrg);

// Restore original name
$userModel->update((int)$participant['user_id'], ['full_name' => $originalName]);
$partModel->update(1, ['phone' => $originalPhone]);

// 3. Test Course Catalog: Available Courses for Participant
$available = $courseModel->getAvailableForParticipant(1);
assertTest('Available courses returned for participant', is_array($available));

// 4. Test Student Self-Enrollment (C)
// Create a temporary upcoming course for testing
$tempCode = 'TEST-' . time();
$tempCourseId = $courseModel->create([
    'course_code' => $tempCode,
    'title'       => 'Temporary Test Course for Self-Enrollment',
    'description' => 'Test course description',
    'start_date'  => date('Y-m-d', strtotime('+7 days')),
    'end_date'    => date('Y-m-d', strtotime('+14 days')),
    'status'      => 'upcoming',
]);
assertTest('Temporary course created for self-enrollment test', $tempCourseId > 0);

// Enroll participant into the course
$enrollId = $enrollModel->create([
    'participant_id' => 1,
    'course_id'      => $tempCourseId,
    'status'         => 'registered',
]);
assertTest('Participant successfully enrolled into new course', $enrollId > 0);

// Verify enrollment in DB (R)
$fetchedEnroll = $enrollModel->findById($enrollId);
assertTest('Enrollment record verified with status registered', $fetchedEnroll['status'] === 'registered');

// 5. Test Participant Cancel Registration (U)
$enrollModel->updateStatus($enrollId, 'cancelled');
$cancelledEnroll = $enrollModel->findById($enrollId);
assertTest('Enrollment status successfully updated to cancelled', $cancelledEnroll['status'] === 'cancelled');

// 6. Test Participant Delete Cancelled Enrollment (D)
$deleted = $enrollModel->delete($enrollId);
assertTest('Cancelled enrollment successfully deleted', $deleted === true);
$afterDelete = $enrollModel->findById($enrollId);
assertTest('Enrollment no longer exists in database', $afterDelete === null);

// Clean up temp course
$courseModel->softDelete($tempCourseId);

echo "\n====================================================\n";
echo " Test Suite Finished: $passed Passed, $failed Failed\n";
echo "====================================================\n";
