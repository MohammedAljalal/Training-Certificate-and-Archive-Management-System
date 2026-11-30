<?php
// app/Views/layouts/participant.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($title ?? 'My Portal') ?> — CertiArchive</title>
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
<link rel="stylesheet" href="<?= asset('css/responsive.css') ?>">
</head>
<body>

<div id="sidebarOverlay" class="sidebar-overlay"></div>

<div class="app-wrap">
  <nav id="sidebar" class="sidebar" aria-label="Participant navigation">
    <a href="<?= base_url('participant/dashboard') ?>" class="sidebar-logo">
      <div class="sidebar-logo-icon">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
      </div>
      <div class="sidebar-brand">
        <span class="sidebar-brand-name">CertiArchive</span>
        <span class="sidebar-brand-sub">Participant Portal</span>
      </div>
    </a>

    <div class="sidebar-section">
      <ul class="sidebar-nav">
        <li>
          <a href="<?= base_url('participant/dashboard') ?>" class="<?= str_ends_with(request_path(), 'dashboard') ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            Dashboard
          </a>
        </li>
        <li>
          <a href="<?= base_url('participant/catalog') ?>" class="<?= str_contains(request_path(), '/catalog') ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            Course Catalog
          </a>
        </li>
        <li>
          <a href="<?= base_url('participant/courses') ?>" class="<?= str_contains(request_path(), '/courses') || str_contains(request_path(), '/enrollments') ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            My Courses
          </a>
        </li>
        <li>
          <a href="<?= base_url('participant/certificates') ?>" class="<?= str_contains(request_path(), '/certificates') ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
            My Certificates
          </a>
        </li>
        <li>
          <a href="<?= base_url('participant/profile') ?>" class="<?= str_contains(request_path(), '/profile') ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            My Profile
          </a>
        </li>
      </ul>
    </div>

    <div class="sidebar-footer">
      <a href="<?= base_url('logout') ?>" onclick="return confirm('Log out?')">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        Logout
      </a>
    </div>
  </nav>

  <div class="app-main">
    <header class="topbar">
      <button id="sidebarToggle" class="topbar-toggle" aria-label="Toggle menu">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      </button>
      <div class="topbar-title">
        <h1><?= e($title ?? 'Portal') ?></h1>
      </div>
      <div class="topbar-actions">
        <div class="topbar-user">
          <div class="topbar-avatar"><?= strtoupper(substr(auth_user()['full_name'] ?? 'P', 0, 1)) ?></div>
          <span class="topbar-user-name"><?= e(auth_user()['full_name'] ?? '') ?></span>
        </div>
      </div>
    </header>
    <main class="app-content">
      <?php if ($msg = flash_get('success')): ?>
        <div class="alert alert-success" data-auto-dismiss>
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
          <span><?= e($msg) ?></span>
        </div>
      <?php endif ?>
      <?php if ($msg = flash_get('error')): ?>
        <div class="alert alert-error" data-auto-dismiss>
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/></svg>
          <span><?= e($msg) ?></span>
        </div>
      <?php endif ?>
      <?= $content ?? '' ?>
    </main>
  </div>
</div>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
