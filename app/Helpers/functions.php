<?php
// app/Helpers/functions.php

/**
 * CertiArchive Global Helper Functions
 */

if (! function_exists('app_config')) {
    function app_config(string $key, mixed $default = null): mixed
    {
        static $config = null;
        if ($config === null) {
            $config = require dirname(__DIR__, 2) . '/config/app.php';
        }
        return $config[$key] ?? $default;
    }
}

if (! function_exists('redirect')) {
    function redirect(string $url, int $status = 302): never
    {
        // Relative → absolute using base URL
        if (! str_starts_with($url, 'http')) {
            $url = base_url($url);
        }
        header("Location: $url", true, $status);
        exit;
    }
}

if (! function_exists('base_url')) {
    function base_url(string $path = ''): string
    {
        if (isset($_SERVER['HTTP_HOST'])) {
            $isHttps = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
            $scheme = $isHttps ? 'https' : 'http';
            $scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
            // If running via built-in server with -t public, scriptDir might be empty or "/"
            if ($scriptDir === '/' || $scriptDir === '\\') {
                $scriptDir = '';
            }
            $base = $scheme . '://' . $_SERVER['HTTP_HOST'] . $scriptDir;
            return rtrim($base, '/') . '/' . ltrim($path, '/');
        }
        $base = rtrim($_ENV['APP_URL'] ?? 'http://localhost:8000', '/');
        return $base . '/' . ltrim($path, '/');
    }
}

if (! function_exists('asset')) {
    function asset(string $path): string
    {
        return base_url('assets/' . ltrim($path, '/'));
    }
}

if (! function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (! function_exists('old')) {
    function old(string $key, mixed $default = ''): string
    {
        return e($_SESSION['old'][$key] ?? $default);
    }
}

if (! function_exists('flash_set')) {
    function flash_set(string $type, string $message): void
    {
        $_SESSION['flash'][$type] = $message;
    }
}

if (! function_exists('flash_get')) {
    function flash_get(string $type): ?string
    {
        $msg = $_SESSION['flash'][$type] ?? null;
        unset($_SESSION['flash'][$type]);
        return $msg;
    }
}

if (! function_exists('flash_has')) {
    function flash_has(string $type): bool
    {
        return isset($_SESSION['flash'][$type]);
    }
}

if (! function_exists('view')) {
    function view(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $file = dirname(__DIR__) . '/Views/' . str_replace('.', '/', $template) . '.php';
        if (! file_exists($file)) {
            http_response_code(500);
            echo "View not found: $template";
            exit;
        }
        require $file;
    }
}

if (! function_exists('auth_user')) {
    function auth_user(): ?array
    {
        return $_SESSION['auth_user'] ?? null;
    }
}

if (! function_exists('auth_id')) {
    function auth_id(): ?int
    {
        return isset($_SESSION['auth_user']['id']) ? (int)$_SESSION['auth_user']['id'] : null;
    }
}

if (! function_exists('is_admin')) {
    function is_admin(): bool
    {
        return ($_SESSION['auth_user']['role'] ?? '') === 'admin';
    }
}

if (! function_exists('is_participant')) {
    function is_participant(): bool
    {
        return ($_SESSION['auth_user']['role'] ?? '') === 'participant';
    }
}

if (! function_exists('is_logged_in')) {
    function is_logged_in(): bool
    {
        return isset($_SESSION['auth_user']);
    }
}

if (! function_exists('format_date')) {
    function format_date(?string $date, string $format = 'M d, Y'): string
    {
        if (empty($date)) return '—';
        try {
            return (new DateTime($date))->format($format);
        } catch (Exception) {
            return '—';
        }
    }
}

if (! function_exists('format_datetime')) {
    function format_datetime(?string $dt, string $format = 'M d, Y H:i'): string
    {
        return format_date($dt, $format);
    }
}

if (! function_exists('status_badge')) {
    function status_badge(string $status): string
    {
        $map = [
            'active'      => 'badge-success',
            'completed'   => 'badge-success',
            'valid'       => 'badge-success',
            'upcoming'    => 'badge-info',
            'registered'  => 'badge-info',
            'in_progress' => 'badge-warning',
            'cancelled'   => 'badge-danger',
            'revoked'     => 'badge-danger',
            'archived'    => 'badge-secondary',
            'inactive'    => 'badge-secondary',
        ];
        $cls   = $map[$status] ?? 'badge-secondary';
        $label = ucwords(str_replace('_', ' ', $status));
        return "<span class=\"badge $cls\">$label</span>";
    }
}

if (! function_exists('paginate')) {
    function paginate(int $total, int $perPage, int $currentPage): array
    {
        $totalPages = max(1, (int)ceil($total / $perPage));
        $currentPage = max(1, min($currentPage, $totalPages));
        $offset = ($currentPage - 1) * $perPage;
        return compact('total', 'perPage', 'currentPage', 'totalPages', 'offset');
    }
}

if (! function_exists('current_url')) {
    function current_url(): string
    {
        $scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        return $scheme . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    }
}

if (! function_exists('request_path')) {
    function request_path(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        return strtok($uri, '?');
    }
}

if (! function_exists('log_error')) {
    function log_error(string $message, array $context = []): void
    {
        $logDir  = dirname(__DIR__, 2) . '/storage/logs';
        $logFile = $logDir . '/error_' . date('Y-m-d') . '.log';
        $entry   = '[' . date('Y-m-d H:i:s') . '] ERROR: ' . $message;
        if ($context) {
            $entry .= ' | Context: ' . json_encode($context);
        }
        $entry .= PHP_EOL;
        file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
    }
}

if (! function_exists('app_log')) {
    function app_log(string $message, array $context = []): void
    {
        $logDir  = dirname(__DIR__, 2) . '/storage/logs';
        $logFile = $logDir . '/app_' . date('Y-m-d') . '.log';
        $entry   = '[' . date('Y-m-d H:i:s') . '] INFO: ' . $message;
        if ($context) {
            $entry .= ' | ' . json_encode($context);
        }
        $entry .= PHP_EOL;
        file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
    }
}
