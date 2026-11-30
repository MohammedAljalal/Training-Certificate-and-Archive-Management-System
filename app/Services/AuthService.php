<?php
// app/Services/AuthService.php

namespace App\Services;

use App\Models\User;
use App\Models\Participant;
use App\Models\ActivityLog;

class AuthService
{
    private User $userModel;
    private ActivityLog $activityLog;

    public function __construct()
    {
        $this->userModel   = new User();
        $this->activityLog = new ActivityLog();
    }

    public function attempt(string $email, string $password): array
    {
        $user = $this->userModel->findByEmail($email);

        if (! $user) {
            return ['success' => false, 'error' => 'Invalid email or password.'];
        }

        if (! verify_password($password, $user['password_hash'])) {
            $this->activityLog->log(null, 'failed_login', 'user', null, "Failed login for $email");
            return ['success' => false, 'error' => 'Invalid email or password.'];
        }

        if (! $user['is_active']) {
            return ['success' => false, 'error' => 'Your account is deactivated. Please contact the administrator.'];
        }

        // Regenerate session ID on login if session is active
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }

        $_SESSION['auth_user'] = [
            'id'        => $user['id'],
            'full_name' => $user['full_name'],
            'email'     => $user['email'],
            'role'      => $user['role'],
            'is_active' => $user['is_active'],
        ];

        // Load participant ID if participant
        if ($user['role'] === 'participant') {
            $participantModel = new Participant();
            $participant      = $participantModel->findByUserId($user['id']);
            if ($participant) {
                $_SESSION['auth_user']['participant_id'] = $participant['id'];
            }
        }

        $this->userModel->updateLastLogin($user['id']);
        $this->activityLog->log($user['id'], 'login', 'user', $user['id'], 'User logged in');

        return ['success' => true, 'user' => $user];
    }

    public function logout(): void
    {
        $userId = auth_id();
        if ($userId) {
            $this->activityLog->log($userId, 'logout', 'user', $userId, 'User logged out');
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
    }
}
