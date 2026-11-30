<?php
// app/Views/layouts/admin.php
// Admin layout – includes sidebar, topbar, main content
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="<?= csrf_token() ?>">
<title><?= e($title ?? 'CertiArchive') ?> — CertiArchive Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
<link rel="stylesheet" href="<?= asset('css/responsive.css') ?>">
</head>
<body>

<div id="sidebarOverlay" class="sidebar-overlay"></div>

<div class="app-wrap">

  <!-- ── Sidebar ───────────────────────────────── -->
  <nav id="sidebar" class="sidebar" aria-label="Main navigation">
    <a href="<?= base_url('admin/dashboard') ?>" class="sidebar-logo">
      <div class="sidebar-logo-icon">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
      </div>
      <div class="sidebar-brand">
        <span class="sidebar-brand-name">CertiArchive</span>
        <span class="sidebar-brand-sub">Admin Panel</span>
      </div>
    </a>

    <div class="sidebar-section">
      <div class="sidebar-section-label">Overview</div>
      <ul class="sidebar-nav">
        <li>
          <a href="<?= base_url('admin/dashboard') ?>" class="<?= str_ends_with(request_path(), 'dashboard') ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            Dashboard
          </a>
        </li>
      </ul>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-section-label">Management</div>
      <ul class="sidebar-nav">
        <li>
          <a href="<?= base_url('admin/courses') ?>" class="<?= str_contains(request_path(), '/courses') ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            Training Courses
          </a>
        </li>
        <li>
          <a href="<?= base_url('admin/participants') ?>" class="<?= str_contains(request_path(), '/participants') ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Participants
          </a>
        </li>
        <li>
          <a href="<?= base_url('admin/enrollments') ?>" class="<?= str_contains(request_path(), '/enrollments') ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            Enrollments
          </a>
        </li>
      </ul>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-section-label">Certificates</div>
      <ul class="sidebar-nav">
        <li>
          <a href="<?= base_url('admin/certificates') ?>" class="<?= request_path() === '/certiarchive/public/admin/certificates' || (str_contains(request_path(), '/certificates') && !str_contains(request_path(), '/archive')) ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
            Certificates
          </a>
        </li>
        <li>
          <a href="<?= base_url('admin/certificates/archive') ?>" class="<?= str_contains(request_path(), '/certificates/archive') ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="21 8 21 21 3 21 3 8"/><rect x="1" y="3" width="22" height="5"/><line x1="10" y1="12" x2="14" y2="12"/></svg>
            Certificate Archive
          </a>
        </li>
        <li>
          <a href="<?= base_url('verify') ?>" target="_blank">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            Verification Page
          </a>
        </li>
      </ul>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-section-label">System</div>
      <ul class="sidebar-nav">
        <li>
          <a href="<?= base_url('admin/logs') ?>" class="<?= str_contains(request_path(), '/logs') ? 'active' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
            Activity Logs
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

  <!-- ── Main ───────────────────────────────────── -->
  <div class="app-main">
    <header class="topbar">
      <button id="sidebarToggle" class="topbar-toggle" aria-label="Toggle navigation">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      </button>
      <div class="topbar-title">
        <h1><?= e($title ?? 'Dashboard') ?></h1>
        <?php if (! empty($breadcrumb)): ?>
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <a href="<?= base_url('admin/dashboard') ?>">Home</a>
          <?php foreach ($breadcrumb as $label => $url): ?>
            <span class="breadcrumb-sep">/</span>
            <?php if ($url): ?><a href="<?= e($url) ?>"><?= e($label) ?></a>
            <?php else: ?><span><?= e($label) ?></span><?php endif ?>
          <?php endforeach ?>
        </nav>
        <?php endif ?>
      </div>
      <div class="topbar-actions">
        <div class="topbar-user">
          <div class="topbar-avatar"><?= strtoupper(substr(auth_user()['full_name'] ?? 'A', 0, 1)) ?></div>
          <span class="topbar-user-name"><?= e(auth_user()['full_name'] ?? 'Admin') ?></span>
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
        </div>
      </div>
    </header>

    <main class="app-content">
      <!-- Flash messages -->
      <?php if ($msg = flash_get('success')): ?>
        <div class="alert alert-success" data-auto-dismiss>
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
          <span><?= e($msg) ?></span>
        </div>
      <?php endif ?>
      <?php if ($msg = flash_get('error')): ?>
        <div class="alert alert-error" data-auto-dismiss>
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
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
