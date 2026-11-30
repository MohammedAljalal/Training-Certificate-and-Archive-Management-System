<?php
// app/Views/layouts/public.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($title ?? 'CertiArchive') ?></title>
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
<link rel="stylesheet" href="<?= asset('css/responsive.css') ?>">
</head>
<body>
<div class="public-wrap">
  <nav class="public-nav">
    <a href="<?= base_url() ?>" class="public-nav-logo">
      <div class="public-nav-logo-icon">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/></svg>
      </div>
      <span class="public-nav-brand">CertiArchive</span>
    </a>
    <div class="public-nav-links">
      <a href="<?= base_url('verify') ?>"><span class="nav-text">Verify Certificate</span></a>
      <a href="<?= base_url('login') ?>" class="btn btn-primary btn-sm">Login</a>
    </div>
  </nav>

  <div class="public-content">
    <?= $content ?? '' ?>
  </div>

  <footer class="public-footer">
    &copy; <?= date('Y') ?> CertiArchive — University of Tabuk | Training Certificate Management &amp; Archive System
  </footer>
</div>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
