<?php
// public/index.php — Front Controller & Router

declare(strict_types=1);

// CLI built-in server static file bypass (for Railway & local development)
if (php_sapi_name() === 'cli-server') {
    $staticFile = __DIR__ . parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    if (is_file($staticFile)) {
        return false;
    }
}

// ── Bootstrap ────────────────────────────────────────────────
define('ROOT', dirname(__DIR__));
define('APP_START', microtime(true));

require ROOT . '/vendor/autoload.php';

// Ensure writable storage directories exist
foreach ([ROOT . '/storage/certificates', ROOT . '/storage/logs', ROOT . '/storage/cache'] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

// Load .env
if (file_exists(ROOT . '/.env')) {
    $dotenv = Dotenv\Dotenv::createImmutable(ROOT);
    $dotenv->safeLoad();
}

// Security headers
set_security_headers();

// Error display control
if (filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
}

// Session (with reverse-proxy HTTPS detection)
$isHttps = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

session_name('certiarchive_session');
session_set_cookie_params([
    'lifetime' => 7200,
    'path'     => '/',
    'secure'   => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

// ── Routing ──────────────────────────────────────────────────
$requestUri    = $_SERVER['REQUEST_URI'] ?? '/';
$scriptDir     = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
$path          = $requestUri;

// Strip script directory and query string
if ($scriptDir !== '' && str_starts_with($path, $scriptDir)) {
    $path = substr($path, strlen($scriptDir));
}
$path = strtok($path, '?');
$path = trim($path, '/');

$method = strtoupper($_SERVER['REQUEST_METHOD']);

// Support POST method override via hidden _method field
if ($method === 'POST' && isset($_POST['_method'])) {
    $method = strtoupper($_POST['_method']);
}

// ── Route definitions ─────────────────────────────────────────
function matchRoute(string $pattern, string $path): array|false
{
    $regex = preg_replace('/\{(\w+)\}/', '(\d+)', $pattern);
    $regex = '#^' . $regex . '$#';
    if (preg_match($regex, $path, $matches)) {
        array_shift($matches);
        return $matches;
    }
    return false;
}

function matchRouteStr(string $pattern, string $path): array|false
{
    $regex = preg_replace('/\{(\w+)\}/', '([^/]+)', $pattern);
    $regex = '#^' . $regex . '$#';
    if (preg_match($regex, $path, $matches)) {
        array_shift($matches);
        return $matches;
    }
    return false;
}

try {
    // ── Public routes ──────────────────────────────────────────
    if ($path === '' || $path === 'home') {
        if (is_logged_in()) {
            redirect(is_admin() ? 'admin/dashboard' : 'participant/dashboard');
        }
        redirect('login');
    }

    if ($path === 'landing') {
        view('public.home', ['title' => 'CertiArchive']);
        exit;
    }

    if ($path === 'login') {
        $ctrl = new \App\Controllers\AuthController();
        $method === 'POST' ? $ctrl->login() : $ctrl->showLogin();
        exit;
    }

    if ($path === 'logout') {
        (new \App\Controllers\AuthController())->logout();
        exit;
    }

    // Public certificate verification
    if ($path === 'verify') {
        (new \App\Controllers\VerificationController())->index();
        exit;
    }

    if ($m = matchRouteStr('verify/{number}', $path)) {
        (new \App\Controllers\VerificationController())->show($m[0]);
        exit;
    }

    if ($m = matchRouteStr('verify/{number}/download', $path)) {
        (new \App\Controllers\VerificationController())->download($m[0]);
        exit;
    }

    // ── Admin routes ───────────────────────────────────────────
    if ($path === 'admin/dashboard') {
        (new \App\Controllers\DashboardController())->admin();
        exit;
    }

    // Activity logs
    if ($path === 'admin/logs') {
        require_admin();
        $logModel = new \App\Models\ActivityLog();
        $perPage = 25;
        $page    = max(1, (int)($_GET['page'] ?? 1));
        $total   = $logModel->totalCount();
        $paging  = paginate($total, $perPage, $page);
        $logs    = $logModel->getAll($perPage, $paging['offset']);
        view('dashboard.logs', compact('logs', 'paging'));
        exit;
    }

    // Courses
    if ($path === 'admin/courses') {
        $ctrl = new \App\Controllers\CourseController();
        $method === 'POST' ? $ctrl->store() : $ctrl->index();
        exit;
    }
    if ($path === 'admin/courses/create') {
        (new \App\Controllers\CourseController())->create();
        exit;
    }
    if ($m = matchRoute('admin/courses/{id}', $path)) {
        $ctrl = new \App\Controllers\CourseController();
        match($method) {
            'GET'    => $ctrl->show((int)$m[0]),
            'POST'   => $ctrl->update((int)$m[0]),
            'DELETE' => $ctrl->delete((int)$m[0]),
            default  => null,
        };
        exit;
    }
    if ($m = matchRoute('admin/courses/{id}/edit', $path)) {
        (new \App\Controllers\CourseController())->edit((int)$m[0]);
        exit;
    }
    if ($m = matchRoute('admin/courses/{id}/delete', $path)) {
        (new \App\Controllers\CourseController())->delete((int)$m[0]);
        exit;
    }

    // Participants
    if ($path === 'admin/participants') {
        $ctrl = new \App\Controllers\ParticipantController();
        $method === 'POST' ? $ctrl->store() : $ctrl->index();
        exit;
    }
    if ($path === 'admin/participants/create') {
        (new \App\Controllers\ParticipantController())->create();
        exit;
    }
    if ($m = matchRoute('admin/participants/{id}', $path)) {
        $ctrl = new \App\Controllers\ParticipantController();
        match($method) {
            'GET'  => $ctrl->show((int)$m[0]),
            'POST' => $ctrl->update((int)$m[0]),
            default=> null,
        };
        exit;
    }
    if ($m = matchRoute('admin/participants/{id}/edit', $path)) {
        (new \App\Controllers\ParticipantController())->edit((int)$m[0]);
        exit;
    }
    if ($m = matchRoute('admin/participants/{id}/archive', $path)) {
        (new \App\Controllers\ParticipantController())->archive((int)$m[0]);
        exit;
    }
    if ($m = matchRoute('admin/participants/{id}/restore', $path)) {
        (new \App\Controllers\ParticipantController())->restore((int)$m[0]);
        exit;
    }

    // Enrollments
    if ($path === 'admin/enrollments') {
        $ctrl = new \App\Controllers\EnrollmentController();
        $method === 'POST' ? $ctrl->store() : $ctrl->index();
        exit;
    }
    if ($path === 'admin/enrollments/create') {
        (new \App\Controllers\EnrollmentController())->create();
        exit;
    }
    if ($m = matchRoute('admin/enrollments/{id}', $path)) {
        (new \App\Controllers\EnrollmentController())->show((int)$m[0]);
        exit;
    }
    if ($m = matchRoute('admin/enrollments/{id}/status', $path)) {
        (new \App\Controllers\EnrollmentController())->updateStatus((int)$m[0]);
        exit;
    }

    // Certificates
    if ($path === 'admin/certificates') {
        (new \App\Controllers\CertificateController())->index();
        exit;
    }
    if ($path === 'admin/certificates/archive') {
        (new \App\Controllers\CertificateController())->archive();
        exit;
    }
    if ($m = matchRoute('admin/certificates/{id}', $path)) {
        (new \App\Controllers\CertificateController())->show((int)$m[0]);
        exit;
    }
    if ($m = matchRoute('admin/certificates/{id}/download', $path)) {
        (new \App\Controllers\CertificateController())->download((int)$m[0]);
        exit;
    }
    if ($m = matchRoute('admin/certificates/{id}/archive', $path)) {
        (new \App\Controllers\CertificateController())->doArchive((int)$m[0]);
        exit;
    }
    if ($m = matchRoute('admin/certificates/{id}/unarchive', $path)) {
        (new \App\Controllers\CertificateController())->doUnarchive((int)$m[0]);
        exit;
    }
    if ($m = matchRoute('admin/certificates/{id}/revoke', $path)) {
        (new \App\Controllers\CertificateController())->revoke((int)$m[0]);
        exit;
    }
    if ($m = matchRoute('admin/certificates/{id}/reinstate', $path)) {
        (new \App\Controllers\CertificateController())->reinstate((int)$m[0]);
        exit;
    }
    if ($m = matchRoute('admin/enrollments/{id}/generate-certificate', $path)) {
        (new \App\Controllers\CertificateController())->generate((int)$m[0]);
        exit;
    }

    // ── Participant portal ─────────────────────────────────────
    if ($path === 'participant/dashboard') {
        (new \App\Controllers\DashboardController())->participant();
        exit;
    }
    if ($path === 'participant/profile') {
        $ctrl = new \App\Controllers\ParticipantPortalController();
        $method === 'POST' ? $ctrl->updateProfile() : $ctrl->profile();
        exit;
    }
    if ($path === 'participant/catalog') {
        (new \App\Controllers\ParticipantPortalController())->catalog();
        exit;
    }
    if ($path === 'participant/courses') {
        (new \App\Controllers\ParticipantPortalController())->courses();
        exit;
    }
    if ($path === 'participant/enrollments' && $method === 'POST') {
        (new \App\Controllers\ParticipantPortalController())->enroll();
        exit;
    }
    if ($m = matchRoute('participant/enrollments/{id}/cancel', $path)) {
        (new \App\Controllers\ParticipantPortalController())->cancelEnrollment((int)$m[0]);
        exit;
    }
    if ($m = matchRoute('participant/enrollments/{id}/delete', $path)) {
        (new \App\Controllers\ParticipantPortalController())->deleteEnrollment((int)$m[0]);
        exit;
    }
    if ($path === 'participant/certificates') {
        (new \App\Controllers\ParticipantPortalController())->certificates();
        exit;
    }
    if ($m = matchRoute('participant/enrollments/{id}', $path)) {
        (new \App\Controllers\ParticipantPortalController())->enrollment((int)$m[0]);
        exit;
    }
    if ($m = matchRoute('participant/certificates/{id}', $path)) {
        (new \App\Controllers\ParticipantPortalController())->certificate((int)$m[0]);
        exit;
    }
    if ($m = matchRoute('participant/certificates/{id}/download', $path)) {
        (new \App\Controllers\ParticipantPortalController())->downloadCertificate((int)$m[0]);
        exit;
    }

    // ── 404 ───────────────────────────────────────────────────
    http_response_code(404);
    view('errors.404', ['message' => 'The page you are looking for could not be found.']);

} catch (\Throwable $e) {
    log_error('Unhandled exception', [
        'message' => $e->getMessage(),
        'file'    => $e->getFile(),
        'line'    => $e->getLine(),
    ]);
    if (filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
        echo '<pre>' . htmlspecialchars($e->getMessage() . "\n\n" . $e->getTraceAsString()) . '</pre>';
    } else {
        http_response_code(500);
        view('errors.500', ['message' => 'An unexpected error occurred. Please try again.']);
    }
}
