<?php
// app/Views/courses/show.php
$title = $course['title'];
ob_start();
?>
<div class="page-header">
  <div>
    <h2 class="page-title"><?= e($course['title']) ?></h2>
    <nav class="breadcrumb">
      <a href="<?= base_url('admin/dashboard') ?>">Home</a><span class="breadcrumb-sep">/</span>
      <a href="<?= base_url('admin/courses') ?>">Courses</a><span class="breadcrumb-sep">/</span>
      <span><?= e($course['course_code']) ?></span>
    </nav>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('admin/courses/' . $course['id'] . '/edit') ?>" class="btn btn-secondary btn-sm">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
      Edit Course
    </a>
    <a href="<?= base_url('admin/enrollments/create') ?>" class="btn btn-primary btn-sm">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      Enroll Participant
    </a>
  </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.25rem">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Course Information</h3>
      <span><?= status_badge($course['status']) ?></span>
    </div>
    <div class="card-body">
      <div class="detail-grid" style="margin-bottom:1.5rem">
        <div class="detail-item">
          <div class="detail-label">Course Code</div>
          <div class="detail-value"><code><?= e($course['course_code']) ?></code></div>
        </div>
        <div class="detail-item">
          <div class="detail-label">Status</div>
          <div class="detail-value"><?= status_badge($course['status']) ?></div>
        </div>
        <div class="detail-item">
          <div class="detail-label">Start Date</div>
          <div class="detail-value"><?= format_date($course['start_date']) ?></div>
        </div>
        <div class="detail-item">
          <div class="detail-label">End Date</div>
          <div class="detail-value"><?= format_date($course['end_date']) ?></div>
        </div>
        <div class="detail-item">
          <div class="detail-label">Created At</div>
          <div class="detail-value"><?= format_datetime($course['created_at']) ?></div>
        </div>
        <div class="detail-item">
          <div class="detail-label">Last Updated</div>
          <div class="detail-value"><?= format_datetime($course['updated_at']) ?></div>
        </div>
      </div>

      <div class="detail-item" style="margin-bottom:1rem">
        <div class="detail-label">Description</div>
        <div class="detail-value" style="line-height:1.7;background:var(--bg);padding:1rem;border-radius:var(--radius);border:1px solid var(--border)">
          <?= nl2br(e($course['description'] ?? 'No description provided for this course.')) ?>
        </div>
      </div>
    </div>
    <div class="card-footer d-flex justify-between align-center">
      <a href="<?= base_url('admin/courses') ?>" class="btn btn-outline btn-sm">Back to Courses</a>
      <form method="POST" action="<?= base_url('admin/courses/' . $course['id'] . '/delete') ?>" style="display:inline">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-danger btn-sm" data-confirm="Are you sure you want to delete this course?">Delete Course</button>
      </form>
    </div>
  </div>

  <div class="d-flex flex-col gap-3">
    <div class="stat-card">
      <div class="stat-icon icon-info">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      </div>
      <div>
        <div class="stat-value"><?= number_format($enrollmentCount) ?></div>
        <div class="stat-label">Active Enrollments</div>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h3 class="card-title">Quick Actions</h3></div>
      <div class="card-body d-flex flex-col gap-2">
        <a href="<?= base_url('admin/enrollments?course_id=' . $course['id']) ?>" class="btn btn-outline btn-sm w-100 justify-between">
          <span>View Course Enrollments</span>
          <span>&rarr;</span>
        </a>
        <a href="<?= base_url('admin/enrollments/create') ?>" class="btn btn-secondary btn-sm w-100 justify-between">
          <span>Enroll New Participant</span>
          <span>+</span>
        </a>
      </div>
    </div>
  </div>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/admin.php'; ?>
