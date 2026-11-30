<?php
// app/Controllers/CourseController.php

namespace App\Controllers;

use App\Models\Course;
use App\Models\ActivityLog;
use App\Services\ValidationService;

class CourseController
{
    private Course      $model;
    private ActivityLog $log;

    public function __construct()
    {
        require_admin();
        $this->model = new Course();
        $this->log   = new ActivityLog();
    }

    public function index(): void
    {
        $perPage = 15;
        $page    = max(1, (int)($_GET['page'] ?? 1));
        $filters = [
            'search' => sanitize_string($_GET['search'] ?? ''),
            'status' => sanitize_string($_GET['status'] ?? ''),
        ];

        $total   = $this->model->count($filters);
        $paging  = paginate($total, $perPage, $page);
        $courses = $this->model->getAll($filters, $perPage, $paging['offset']);

        view('courses.index', compact('courses', 'filters', 'paging'));
    }

    public function create(): void
    {
        view('courses.create', ['title' => 'Create Course', 'errors' => [], 'old' => []]);
    }

    public function store(): void
    {
        require_csrf();
        $data = [
            'course_code'  => strtoupper(sanitize_string($_POST['course_code'] ?? '')),
            'title'        => sanitize_string($_POST['title'] ?? '', 255),
            'description'  => sanitize_string($_POST['description'] ?? '', 2000),
            'start_date'   => sanitize_string($_POST['start_date'] ?? ''),
            'end_date'     => sanitize_string($_POST['end_date'] ?? ''),
            'status'       => sanitize_string($_POST['status'] ?? 'upcoming'),
        ];

        $v = ValidationService::make($data)
            ->required('course_code', 'Course Code')
            ->required('title',       'Course Title')
            ->required('start_date',  'Start Date')
            ->required('end_date',    'End Date')
            ->date('start_date', 'Start Date')
            ->date('end_date',   'End Date')
            ->dateAfter('end_date', 'start_date', 'End Date', 'Start Date')
            ->in('status', ['upcoming','active','completed','cancelled'], 'Status');

        if ($v->fails()) {
            view('courses.create', ['title' => 'Create Course', 'errors' => $v->errors(), 'old' => $data]);
            return;
        }

        if ($this->model->codeExists($data['course_code'])) {
            view('courses.create', [
                'title'  => 'Create Course',
                'errors' => ['course_code' => 'This course code already exists.'],
                'old'    => $data,
            ]);
            return;
        }

        $id = $this->model->create($data);
        $this->log->log(auth_id(), 'create', 'course', $id, 'Created course: ' . $data['title']);
        flash_set('success', 'Course created successfully.');
        redirect('admin/courses');
    }

    public function show(int $id): void
    {
        $course = $this->model->findById($id);
        if (! $course) { $this->notFound(); return; }
        $enrollmentCount = $this->model->getEnrollmentCount($id);
        view('courses.show', compact('course', 'enrollmentCount'));
    }

    public function edit(int $id): void
    {
        $course = $this->model->findById($id);
        if (! $course) { $this->notFound(); return; }
        view('courses.edit', ['title' => 'Edit Course', 'course' => $course, 'errors' => []]);
    }

    public function update(int $id): void
    {
        require_csrf();
        $course = $this->model->findById($id);
        if (! $course) { $this->notFound(); return; }

        $data = [
            'course_code'  => strtoupper(sanitize_string($_POST['course_code'] ?? '')),
            'title'        => sanitize_string($_POST['title'] ?? '', 255),
            'description'  => sanitize_string($_POST['description'] ?? '', 2000),
            'start_date'   => sanitize_string($_POST['start_date'] ?? ''),
            'end_date'     => sanitize_string($_POST['end_date'] ?? ''),
            'status'       => sanitize_string($_POST['status'] ?? ''),
        ];

        $v = ValidationService::make($data)
            ->required('course_code', 'Course Code')
            ->required('title',       'Course Title')
            ->required('start_date',  'Start Date')
            ->required('end_date',    'End Date')
            ->date('start_date', 'Start Date')
            ->date('end_date',   'End Date')
            ->dateAfter('end_date', 'start_date', 'End Date', 'Start Date')
            ->in('status', ['upcoming','active','completed','cancelled'], 'Status');

        if ($v->fails()) {
            view('courses.edit', ['title' => 'Edit Course', 'course' => array_merge($course, $data), 'errors' => $v->errors()]);
            return;
        }

        if ($this->model->codeExists($data['course_code'], $id)) {
            view('courses.edit', [
                'title'  => 'Edit Course',
                'course' => array_merge($course, $data),
                'errors' => ['course_code' => 'This course code already exists.'],
            ]);
            return;
        }

        $this->model->update($id, $data);
        $this->log->log(auth_id(), 'update', 'course', $id, 'Updated course: ' . $data['title']);
        flash_set('success', 'Course updated successfully.');
        redirect('admin/courses/' . $id);
    }

    public function delete(int $id): void
    {
        require_csrf();
        $course = $this->model->findById($id);
        if (! $course) { $this->notFound(); return; }

        // Check for enrollments
        if ($this->model->getEnrollmentCount($id) > 0) {
            flash_set('error', 'Cannot delete this course because it has active enrollments.');
            redirect('admin/courses/' . $id);
        }

        $this->model->softDelete($id);
        $this->log->log(auth_id(), 'delete', 'course', $id, 'Deleted course: ' . $course['title']);
        flash_set('success', 'Course deleted successfully.');
        redirect('admin/courses');
    }

    private function notFound(): void
    {
        http_response_code(404);
        view('errors.404', ['message' => 'Course not found.']);
    }
}
