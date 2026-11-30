<?php
// app/Helpers/security.php

/**
 * CertiArchive Security Helpers
 */

if (! function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (! function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_csrf_token" value="' . csrf_token() . '">';
    }
}

if (! function_exists('verify_csrf')) {
    function verify_csrf(): bool
    {
        $token = $_POST['_csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        return hash_equals(csrf_token(), $token);
    }
}

if (! function_exists('require_csrf')) {
    function require_csrf(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ! verify_csrf()) {
            http_response_code(403);
            view('errors.403', ['message' => 'Invalid or expired security token. Please try again.']);
            exit;
        }
    }
}

if (! function_exists('require_auth')) {
    function require_auth(): void
    {
        if (! is_logged_in()) {
            flash_set('error', 'You must be logged in to access this page.');
            redirect('login');
        }
    }
}

if (! function_exists('require_admin')) {
    function require_admin(): void
    {
        require_auth();
        if (! is_admin()) {
            http_response_code(403);
            view('errors.403', ['message' => 'Administrator access required.']);
            exit;
        }
    }
}

if (! function_exists('require_participant')) {
    function require_participant(): void
    {
        require_auth();
        if (! is_participant()) {
            http_response_code(403);
            view('errors.403', ['message' => 'Participant access required.']);
            exit;
        }
    }
}

if (! function_exists('sanitize_int')) {
    function sanitize_int(mixed $value): int
    {
        return (int)filter_var($value, FILTER_SANITIZE_NUMBER_INT);
    }
}

if (! function_exists('sanitize_string')) {
    function sanitize_string(mixed $value, int $maxLen = 500): string
    {
        return mb_substr(trim((string)($value ?? '')), 0, $maxLen);
    }
}

if (! function_exists('validate_email')) {
    function validate_email(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}

if (! function_exists('validate_date')) {
    function validate_date(string $date, string $format = 'Y-m-d'): bool
    {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }
}

if (! function_exists('hash_password')) {
    function hash_password(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }
}

if (! function_exists('verify_password')) {
    function verify_password(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }
}

if (! function_exists('set_security_headers')) {
    function set_security_headers(): void
    {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
    }
}
