<?php
// app/Controllers/ParticipantPortalController.php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enrollment;
use App\Models\Certificate;
use App\Models\Participant;
use App\Models\Course;
use App\Models\User;
use App\Services\PDFService;

class ParticipantPortalController
{
    private int   $participantId;
    private array $user;

    public function __construct()
    {
        require_participant();
        $this->user          = auth_user();
        $this->participantId = (int)($this->user['participant_id'] ?? 0);

        if (! $this->participantId) {
            flash_set('error', 'Participant profile not found.');
            redirect('login');
        }
    }

    /**
     * View personal profile and edit form.
     */
    public function profile(): void
    {
        $participantModel = new Participant();
        $participant      = $participantModel->findById($this->participantId);

        if (! $participant) {
            $this->notFound();
            return;
        }

        view('participant.profile', compact('participant'));
    }

    /**
     * Process profile updates and password change.
     */
    public function updateProfile(): void
    {
        require_csrf();

        $participantModel = new Participant();
        $userModel        = new User();
        $userId           = (int)$this->user['id'];

        $errors = [];

        $fullName    = trim($_POST['full_name'] ?? '');
        $phone       = trim($_POST['phone'] ?? '');
        $org         = trim($_POST['organization'] ?? '');
        $password    = $_POST['password'] ?? '';
        $passwordCfm = $_POST['password_confirm'] ?? '';

        if ($fullName === '') {
            $errors['full_name'] = 'Full name is required.';
        } elseif (mb_strlen($fullName) > 120) {
            $errors['full_name'] = 'Full name must be 120 characters or fewer.';
        }

        if ($phone !== '' && !preg_match('/^[\d\+\-\(\)\s]{6,20}$/', $phone)) {
            $errors['phone'] = 'Enter a valid phone number (6–20 digits).';
        }

        if (mb_strlen($org) > 150) {
            $errors['organization'] = 'Organization name must be 150 characters or fewer.';
        }

        $changePassword = ($password !== '');
        if ($changePassword) {
            if (strlen($password) < 8) {
                $errors['password'] = 'New password must be at least 8 characters.';
            } elseif ($password !== $passwordCfm) {
                $errors['password_confirm'] = 'Passwords do not match.';
            }
        }

        if (!empty($errors)) {
            $participant = $participantModel->findById($this->participantId);
            view('participant.profile', compact('participant', 'errors'));
            return;
        }

        $userUpdate = ['full_name' => $fullName];
        if ($changePassword) {
            $userUpdate['password_hash'] = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        }
        $userModel->update($userId, $userUpdate);

        $participantModel->update($this->participantId, [
            'phone'        => $phone ?: null,
            'organization' => $org ?: null,
        ]);

        $_SESSION['auth_user']['full_name'] = $fullName;

        app_log('participant_profile_updated', [
            'participant_id' => $this->participantId,
            'user_id'        => $userId,
        ]);

        flash_set('success', 'Your profile has been updated successfully.');
        redirect('participant/profile');
    }

    /**
     * View all enrolled courses with optional filtering.
     */
    public function courses(): void
    {
        $enrollmentModel = new Enrollment();
        $statusFilter    = trim($_GET['status'] ?? '');

        $filters = ['participant_id' => $this->participantId];
        if ($statusFilter !== '') {
            $filters['status'] = $statusFilter;
        }

        $enrollments = $enrollmentModel->getAll($filters, 100, 0);
        view('participant.courses', compact('enrollments', 'statusFilter'));
    }

    /**
     * Catalog of available training courses open for registration.
     */
    public function catalog(): void
    {
        $courseModel = new Course();
        $availableCourses = $courseModel->getAvailableForParticipant($this->participantId);

        view('participant.catalog', compact('availableCourses'));
    }

    /**
     * Student self-enrollment into a course.
     */
    public function enroll(): void
    {
        require_csrf();

        $courseId = (int)($_POST['course_id'] ?? 0);
        if ($courseId <= 0) {
            flash_set('error', 'Invalid course selection.');
            redirect('participant/catalog');
        }

        $courseModel = new Course();
        $course      = $courseModel->findById($courseId);

        if (! $course || ! in_array($course['status'], ['upcoming', 'active'], true)) {
            flash_set('error', 'This course is not open for registration.');
            redirect('participant/catalog');
        }

        $enrollmentModel = new Enrollment();
        $existing = $enrollmentModel->getByParticipantAndCourse($this->participantId, $courseId);

        if ($existing) {
            if ($existing['status'] === 'cancelled') {
                // Re-activate registration
                $enrollmentModel->updateStatus($existing['id'], 'registered');
                flash_set('success', "Your registration for \"{$course['title']}\" has been reactivated!");
                redirect('participant/courses');
            } else {
                flash_set('error', 'You are already enrolled in this course.');
                redirect('participant/courses');
            }
        }

        $enrollmentId = $enrollmentModel->create([
            'participant_id' => $this->participantId,
            'course_id'      => $courseId,
            'status'         => 'registered',
        ]);

        app_log('participant_self_enrolled', [
            'enrollment_id'  => $enrollmentId,
            'participant_id' => $this->participantId,
            'course_id'      => $courseId,
        ]);

        flash_set('success', "Successfully registered for \"{$course['title']}\"!");
        redirect('participant/courses');
    }

    /**
     * View details of a specific enrollment.
     */
    public function enrollment(int $enrollmentId): void
    {
        $enrollmentModel = new Enrollment();
        $enrollment      = $enrollmentModel->findById($enrollmentId);

        if (! $enrollment || (int)$enrollment['participant_id'] !== $this->participantId) {
            http_response_code(403);
            view('errors.403', ['message' => 'You do not have access to this enrollment.']);
            return;
        }

        view('participant.enrollment', compact('enrollment'));
    }

    /**
     * Cancel an active/pending registration.
     */
    public function cancelEnrollment(int $enrollmentId): void
    {
        require_csrf();

        $enrollmentModel = new Enrollment();
        $enrollment      = $enrollmentModel->findById($enrollmentId);

        if (! $enrollment || (int)$enrollment['participant_id'] !== $this->participantId) {
            http_response_code(403);
            view('errors.403', ['message' => 'You do not have access to this enrollment.']);
            return;
        }

        if (! in_array($enrollment['status'], ['registered', 'upcoming'], true)) {
            flash_set('error', 'Only pending or registered enrollments can be cancelled.');
            redirect('participant/enrollments/' . $enrollmentId);
        }

        if (! empty($enrollment['certificate_number'])) {
            flash_set('error', 'Cannot cancel an enrollment that has an issued certificate.');
            redirect('participant/enrollments/' . $enrollmentId);
        }

        $enrollmentModel->updateStatus($enrollmentId, 'cancelled');

        app_log('participant_enrollment_cancelled', [
            'enrollment_id'  => $enrollmentId,
            'participant_id' => $this->participantId,
        ]);

        flash_set('success', "Registration for \"{$enrollment['course_title']}\" has been cancelled.");
        redirect('participant/courses');
    }

    /**
     * Delete a cancelled enrollment record.
     */
    public function deleteEnrollment(int $enrollmentId): void
    {
        require_csrf();

        $enrollmentModel = new Enrollment();
        $enrollment      = $enrollmentModel->findById($enrollmentId);

        if (! $enrollment || (int)$enrollment['participant_id'] !== $this->participantId) {
            http_response_code(403);
            view('errors.403', ['message' => 'You do not have access to this enrollment.']);
            return;
        }

        if ($enrollment['status'] !== 'cancelled') {
            flash_set('error', 'Only cancelled enrollments can be removed.');
            redirect('participant/courses');
        }

        if (! empty($enrollment['certificate_number'])) {
            flash_set('error', 'Cannot remove an enrollment with historical certificate records.');
            redirect('participant/courses');
        }

        $enrollmentModel->delete($enrollmentId);

        app_log('participant_enrollment_deleted', [
            'enrollment_id'  => $enrollmentId,
            'participant_id' => $this->participantId,
        ]);

        flash_set('success', 'Enrollment record removed.');
        redirect('participant/courses');
    }

    /**
     * View all earned certificates.
     */
    public function certificates(): void
    {
        $certModel    = new Certificate();
        $certificates = $certModel->getByParticipant($this->participantId);
        view('participant.certificates', compact('certificates'));
    }

    /**
     * View a single certificate.
     */
    public function certificate(int $certId): void
    {
        $certModel   = new Certificate();
        $certificate = $certModel->findById($certId);

        if (! $certificate) {
            $this->notFound();
            return;
        }

        $enrollmentModel = new Enrollment();
        $enrollment      = $enrollmentModel->findById($certificate['enrollment_id']);

        if (! $enrollment || (int)$enrollment['participant_id'] !== $this->participantId) {
            http_response_code(403);
            view('errors.403', ['message' => 'You do not have access to this certificate.']);
            return;
        }

        view('participant.certificate', compact('certificate'));
    }

    /**
     * Download certificate PDF.
     */
    public function downloadCertificate(int $certId): void
    {
        $certModel   = new Certificate();
        $certificate = $certModel->findById($certId);

        if (! $certificate) {
            $this->notFound();
            return;
        }

        $enrollmentModel = new Enrollment();
        $enrollment      = $enrollmentModel->findById($certificate['enrollment_id']);

        if (! $enrollment || (int)$enrollment['participant_id'] !== $this->participantId) {
            http_response_code(403);
            echo 'Access denied.';
            exit;
        }

        $pdfService = new PDFService();

        if (empty($certificate['pdf_path'])) {
            $pdfPath = $pdfService->generateCertificate($certificate);
            $certModel->updatePdfPath($certId, $pdfPath);
            $certificate['pdf_path'] = $pdfPath;
        }

        $filePath = $pdfService->getFilePath($certificate['pdf_path']);

        if (! file_exists($filePath)) {
            $pdfPath  = $pdfService->generateCertificate($certificate);
            $certModel->updatePdfPath($certId, $pdfPath);
            $filePath = $pdfService->getFilePath($pdfPath);
        }

        $filename = $certificate['certificate_number'] . '.pdf';
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    }

    private function notFound(): void
    {
        http_response_code(404);
        view('errors.404', ['message' => 'Resource not found.']);
    }
}
