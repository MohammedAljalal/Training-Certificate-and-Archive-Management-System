<?php
// app/Views/errors/404.php
$title = '404 Not Found';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>404 Not Found — CertiArchive</title>
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body style="display:flex;align-items:center;justify-content:center;min-height:100vh;background:var(--bg)">
<div class="card" style="max-width:480px;text-align:center;padding:2.5rem 2rem;margin:1rem">
  <div style="width:64px;height:64px;border-radius:50%;background:rgba(56, 189, 248, 0.15);border:1px solid rgba(56, 189, 248, 0.3);display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;color:var(--primary)">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="32" height="32"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
  </div>
  <h1 style="font-size:1.75rem;margin-bottom:.5rem;color:var(--text-bright)">404 Page Not Found</h1>
  <p class="text-muted" style="margin-bottom:1.5rem"><?= e($message ?? 'The page you are looking for does not exist or has been moved.') ?></p>
  <div class="d-flex gap-2 justify-center" style="justify-content:center">
    <a href="<?= base_url() ?>" class="btn btn-primary">Return to Homepage</a>
  </div>
</div>
</body>
</html>
