<?php
// app/Controllers/ParticipantController.php

namespace App\Controllers;

use App\Models\Participant;
use App\Models\User;
use App\Models\Enrollment;
use App\Models\Certificate;
use App\Models\ActivityLog;
use App\Services\ValidationService;
use App\Models\Database;

class ParticipantController
{
    private Participant $model;
    private User        $userModel;
    private ActivityLog $log;

    public function __construct()
    {
        require_admin();
        $this->model     = new Participant();
        $this->userModel = new User();
        $this->log       = new ActivityLog();
    }

    public function index(): void
    {
        $perPage = 15;
        $page    = max(1, (int)($_GET['page'] ?? 1));
        $filters = [
            'search' => sanitize_string($_GET['search'] ?? ''),
            'status' => sanitize_string($_GET['status'] ?? ''),
        ];

        $total        = $this->model->count($filters);
        $paging       = paginate($total, $perPage, $page);
        $participants = $this->model->getAll($filters, $perPage, $paging['offset']);

        view('participants.index', compact('participants', 'filters', 'paging'));
    }

    public function create(): void
    {
        view('participants.create', ['title' => 'Register Participant', 'errors' => [], 'old' => []]);
    }

    public function store(): void
    {
        require_csrf();
        $data = [
            'full_name'    => sanitize_string($_POST['full_name'] ?? '', 150),
            'email'        => strtolower(sanitize_string($_POST['email'] ?? '', 191)),
            'password'     => $_POST['password'] ?? '',
            'phone'        => sanitize_string($_POST['phone'] ?? '', 30),
            'organization' => sanitize_string($_POST['organization'] ?? '', 200),
        ];

        $v = ValidationService::make($data)
            ->required('full_name', 'Full Name')
            ->required('email',     'Email')
            ->required('password',  'Password')
            ->email('email', 'Email')
            ->minLength('password', 8, 'Password');

        if ($v->fails()) {
            view('participants.create', ['title' => 'Register Participant', 'errors' => $v->errors(), 'old' => $data]);
            return;
        }

        if ($this->userModel->emailExists($data['email'])) {
            view('participants.create', [
                'title'  => 'Register Participant',
                'errors' => ['email' => 'This email address is already registered.'],
                'old'    => $data,
            ]);
            return;
        }

        $db = Database::getInstance();
        $db->beginTransaction();
        try {
            $userId = $this->userModel->create([
                'full_name'     => $data['full_name'],
                'email'         => $data['email'],
                'password_hash' => hash_password($data['password']),
                'role'          => 'participant',
                'is_active'     => 1,
            ]);

            $code = $this->model->generateCode();
            $partId = $this->model->create($userId, [
                'participant_code' => $code,
                'phone'            => $data['phone'] ?: null,
                'organization'     => $data['organization'] ?: null,
            ]);

            $db->commit();
            $this->log->log(auth_id(), 'create', 'participant', $partId, 'Registered participant: ' . $data['full_name']);
            flash_set('success', 'Participant registered successfully. Login: ' . $data['email'] . ' | Code: ' . $code);
            redirect('admin/participants');
        } catch (\Throwable $e) {
            $db->rollBack();
            log_error('Failed to register participant', ['error' => $e->getMessage()]);
            flash_set('error', 'Failed to register participant. Please try again.');
            view('participants.create', ['title' => 'Register Participant', 'errors' => [], 'old' => $data]);
        }
    }

    public function show(int $id): void
    {
        $participant = $this->model->findById($id);
        if (! $participant) { $this->notFound(); return; }

        $enrollmentModel = new Enrollment();
        $certModel       = new Certificate();
        $enrollments     = $enrollmentModel->getByParticipant($id);
        $certificates    = $certModel->getByParticipant($id);

        view('participants.show', compact('participant', 'enrollments', 'certificates'));
    }

    public function edit(int $id): void
    {
        $participant = $this->model->findById($id);
        if (! $participant) { $this->notFound(); return; }
        view('participants.edit', ['title' => 'Edit Participant', 'participant' => $participant, 'errors' => []]);
    }

    public function update(int $id): void
    {
        require_csrf();
        $participant = $this->model->findById($id);
        if (! $participant) { $this->notFound(); return; }

        $data = [
            'full_name'    => sanitize_string($_POST['full_name'] ?? '', 150),
            'email'        => strtolower(sanitize_string($_POST['email'] ?? '', 191)),
            'phone'        => sanitize_string($_POST['phone'] ?? '', 30),
            'organization' => sanitize_string($_POST['organization'] ?? '', 200),
            'is_active'    => isset($_POST['is_active']) ? 1 : 0,
        ];

        $v = ValidationService::make($data)
            ->required('full_name', 'Full Name')
            ->required('email',     'Email')
            ->email('email', 'Email');

        if ($v->fails()) {
            view('participants.edit', ['title' => 'Edit Participant', 'participant' => array_merge($participant, $data), 'errors' => $v->errors()]);
            return;
        }

        if ($this->userModel->emailExists($data['email'], $participant['user_id'])) {
            view('participants.edit', [
                'title'       => 'Edit Participant',
                'participant' => array_merge($participant, $data),
                'errors'      => ['email' => 'Email already in use.'],
            ]);
            return;
        }

        $userUpdate = ['full_name' => $data['full_name'], 'email' => $data['email'], 'is_active' => $data['is_active']];
        if (! empty($_POST['password'])) {
            $pw = $_POST['password'];
            if (mb_strlen($pw) < 8) {
                view('participants.edit', ['title' => 'Edit Participant', 'participant' => array_merge($participant, $data), 'errors' => ['password' => 'Password must be at least 8 characters.']]);
                return;
            }
            $userUpdate['password_hash'] = hash_password($pw);
        }

        $this->userModel->update($participant['user_id'], $userUpdate);
        $this->model->update($id, ['phone' => $data['phone'] ?: null, 'organization' => $data['organization'] ?: null]);
        $this->log->log(auth_id(), 'update', 'participant', $id, 'Updated participant: ' . $data['full_name']);
        flash_set('success', 'Participant updated successfully.');
        redirect('admin/participants/' . $id);
    }

    public function archive(int $id): void
    {
        require_csrf();
        $participant = $this->model->findById($id);
        if (! $participant) { $this->notFound(); return; }

        $this->model->softDelete($id);
        $this->userModel->update($participant['user_id'], ['is_active' => 0]);
        $this->log->log(auth_id(), 'archive', 'participant', $id, 'Archived participant: ' . $participant['full_name']);
        flash_set('success', 'Participant archived. Historical records are preserved.');
        redirect('admin/participants');
    }

    public function restore(int $id): void
    {
        require_csrf();
        $this->model->restore($id);
        $part = $this->model->findById($id);
        if ($part) $this->userModel->update($part['user_id'], ['is_active' => 1]);
        flash_set('success', 'Participant restored successfully.');
        redirect('admin/participants/' . $id);
    }

    private function notFound(): void
    {
        http_response_code(404);
        view('errors.404', ['message' => 'Participant not found.']);
    }
}
