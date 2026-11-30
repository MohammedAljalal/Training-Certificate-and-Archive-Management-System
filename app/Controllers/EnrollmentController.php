<?php
// app/Controllers/EnrollmentController.php

namespace App\Controllers;

use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\Course;
use App\Models\ActivityLog;
use App\Services\ValidationService;

class EnrollmentController
{
    private Enrollment  $model;
    private ActivityLog $log;

    public function __construct()
    {
        require_admin();
        $this->model = new Enrollment();
        $this->log   = new ActivityLog();
    }

    public function index(): void
    {
        $perPage = 15;
        $page    = max(1, (int)($_GET['page'] ?? 1));
        $filters = [
            'search'    => sanitize_string($_GET['search'] ?? ''),
            'status'    => sanitize_string($_GET['status'] ?? ''),
            'course_id' => sanitize_int($_GET['course_id'] ?? 0) ?: null,
        ];

        $total       = $this->model->count($filters);
        $paging      = paginate($total, $perPage, $page);
        $enrollments = $this->model->getAll($filters, $perPage, $paging['offset']);
        $courses     = (new Course())->getAll([], 200, 0);

        view('enrollments.index', compact('enrollments', 'filters', 'paging', 'courses'));
    }

    public function create(): void
    {
        $participantModel = new Participant();
        $courseModel      = new Course();
        $participants     = $participantModel->getAll([], 500, 0);
        $courses          = $courseModel->getAll(['status' => ''], 500, 0);
        view('enrollments.create', [
            'title'        => 'Create Enrollment',
            'participants' => $participants,
            'courses'      => $courses,
            'errors'       => [],
            'old'          => [],
        ]);
    }

    public function store(): void
    {
        require_csrf();
        $participantId = sanitize_int($_POST['participant_id'] ?? 0);
        $courseId      = sanitize_int($_POST['course_id']      ?? 0);

        $v = ValidationService::make(['participant_id' => $participantId, 'course_id' => $courseId])
            ->required('participant_id', 'Participant')
            ->required('course_id',      'Course');

        if ($v->fails() || ! $participantId || ! $courseId) {
            flash_set('error', 'Please select both a participant and a course.');
            redirect('admin/enrollments/create');
        }

        if ($this->model->exists($participantId, $courseId)) {
            flash_set('error', 'This participant is already enrolled in that course.');
            redirect('admin/enrollments/create');
        }

        $id = $this->model->create([
            'participant_id' => $participantId,
            'course_id'      => $courseId,
            'status'         => 'registered',
        ]);
        $this->log->log(auth_id(), 'create', 'enrollment', $id, "Enrolled participant #$participantId in course #$courseId");
        flash_set('success', 'Enrollment created successfully.');
        redirect('admin/enrollments/' . $id);
    }

    public function show(int $id): void
    {
        $enrollment = $this->model->findById($id);
        if (! $enrollment) { $this->notFound(); return; }
        view('enrollments.show', compact('enrollment'));
    }

    public function updateStatus(int $id): void
    {
        require_csrf();
        $enrollment = $this->model->findById($id);
        if (! $enrollment) { $this->notFound(); return; }

        $status      = sanitize_string($_POST['status'] ?? '');
        $completedAt = sanitize_string($_POST['completed_at'] ?? '');

        $allowed = ['registered', 'in_progress', 'completed', 'cancelled'];
        if (! in_array($status, $allowed, true)) {
            flash_set('error', 'Invalid status.');
            redirect('admin/enrollments/' . $id);
        }

        if ($status === 'completed' && empty($completedAt)) {
            $completedAt = date('Y-m-d H:i:s');
        }

        // Cannot complete a cancelled enrollment
        if ($enrollment['status'] === 'cancelled' && $status === 'completed') {
            flash_set('error', 'Cannot mark a cancelled enrollment as completed.');
            redirect('admin/enrollments/' . $id);
        }

        $this->model->updateStatus($id, $status, $completedAt ?: null);
        $this->log->log(auth_id(), 'update', 'enrollment', $id, "Changed enrollment #$id status to $status");
        flash_set('success', 'Enrollment status updated.');
        redirect('admin/enrollments/' . $id);
    }

    private function notFound(): void
    {
        http_response_code(404);
        view('errors.404', ['message' => 'Enrollment not found.']);
    }
}
