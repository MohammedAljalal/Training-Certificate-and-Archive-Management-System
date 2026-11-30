<?php
// app/Views/errors/403.php
$title = '403 Forbidden';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>403 Forbidden — CertiArchive</title>
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body style="display:flex;align-items:center;justify-content:center;min-height:100vh;background:var(--bg)">
<div class="card" style="max-width:480px;text-align:center;padding:2.5rem 2rem;margin:1rem">
  <div style="width:64px;height:64px;border-radius:50%;background:rgba(248, 113, 113, 0.15);border:1px solid rgba(248, 113, 113, 0.3);display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;color:var(--danger)">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="32" height="32"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
  </div>
  <h1 style="font-size:1.75rem;margin-bottom:.5rem;color:var(--text-bright)">403 Access Denied</h1>
  <p class="text-muted" style="margin-bottom:1.5rem"><?= e($message ?? 'You do not have permission to access this resource.') ?></p>
  <div class="d-flex gap-2 justify-center" style="justify-content:center">
    <a href="<?= base_url() ?>" class="btn btn-outline">Go Home</a>
    <a href="<?= base_url('login') ?>" class="btn btn-primary">Sign In</a>
  </div>
</div>
</body>
</html>
