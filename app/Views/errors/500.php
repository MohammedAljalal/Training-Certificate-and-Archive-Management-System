<?php
// app/Views/errors/500.php
$title = '500 Server Error';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>500 Internal Server Error — CertiArchive</title>
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body style="display:flex;align-items:center;justify-content:center;min-height:100vh;background:var(--bg)">
<div class="card" style="max-width:480px;text-align:center;padding:2.5rem 2rem;margin:1rem">
  <div style="width:64px;height:64px;border-radius:50%;background:rgba(251, 191, 36, 0.15);border:1px solid rgba(251, 191, 36, 0.3);display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;color:var(--warning)">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="32" height="32"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
  </div>
  <h1 style="font-size:1.75rem;margin-bottom:.5rem;color:var(--text-bright)">500 Server Error</h1>
  <p class="text-muted" style="margin-bottom:1.5rem"><?= e($message ?? 'An unexpected error occurred on the server. Please try again later.') ?></p>
  <div class="d-flex gap-2 justify-center" style="justify-content:center">
    <a href="<?= base_url() ?>" class="btn btn-primary">Return to Homepage</a>
  </div>
</div>
</body>
</html>
