<?php
// app/Views/auth/login.php
$title = 'Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — CertiArchive</title>
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
<link rel="stylesheet" href="<?= asset('css/responsive.css') ?>">
</head>
<body>
<div class="login-page">
  <div class="login-card">
    <div class="login-logo">
      <div class="login-logo-icon">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
      </div>
      <div class="login-logo-text">
        <h1>CertiArchive</h1>
        <p>Training Certificate Management &amp; Archive System</p>
      </div>
    </div>

    <?php if ($msg = flash_get('error')): ?>
      <div class="alert alert-error" style="margin-bottom:1.25rem">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <span><?= e($msg) ?></span>
      </div>
    <?php endif ?>
    <?php if ($msg = flash_get('success')): ?>
      <div class="alert alert-success" style="margin-bottom:1.25rem">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        <span><?= e($msg) ?></span>
      </div>
    <?php endif ?>

    <form method="POST" action="<?= base_url('login') ?>" novalidate>
      <?= csrf_field() ?>

      <div class="form-group">
        <label class="form-label" for="email">Email Address <span class="required">*</span></label>
        <input type="email" id="email" name="email"
               class="form-control <?= !empty($errors['email'] ?? '') ? 'is-invalid' : '' ?>"
               value="<?= old('email') ?>"
               placeholder="you@example.com"
               autocomplete="email"
               required>
        <?php if (!empty($errors['email'] ?? '')): ?>
          <div class="form-error"><?= e($errors['email']) ?></div>
        <?php endif ?>
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Password <span class="required">*</span></label>
        <input type="password" id="password" name="password"
               class="form-control <?= !empty($errors['password'] ?? '') ? 'is-invalid' : '' ?>"
               placeholder="••••••••"
               autocomplete="current-password"
               required>
        <?php if (!empty($errors['password'] ?? '')): ?>
          <div class="form-error"><?= e($errors['password']) ?></div>
        <?php endif ?>
      </div>

      <button type="submit" class="btn btn-primary w-100" style="margin-top:.5rem;justify-content:center">
        Sign In
      </button>
    </form>

    <div style="margin-top:1.5rem;text-align:center;border-top:1px solid var(--border);padding-top:1rem">
      <p class="text-muted" style="font-size:.8125rem;margin:0">
        Public certificate verification?
        <a href="<?= base_url('verify') ?>">Search here</a>
      </p>
    </div>
  </div>
</div>
<script>
// Clear old session data
</script>
</body>
</html>
