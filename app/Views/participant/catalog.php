<?php
// app/Views/participant/catalog.php
$title = 'Available Training Courses';
ob_start();
?>
<div class="page-header">
  <div>
    <h2 class="page-title">Available Training Courses</h2>
    <nav class="breadcrumb">
      <a href="<?= base_url('participant/dashboard') ?>">Home</a><span class="breadcrumb-sep">/</span>
      <span>Course Catalog</span>
    </nav>
  </div>
  <div>
    <a href="<?= base_url('participant/courses') ?>" class="btn btn-outline btn-sm">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
      My Enrolled Courses
    </a>
  </div>
</div>

<?php if (empty($availableCourses)): ?>
  <div class="card">
    <div class="card-body">
      <div class="empty-state">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="48" height="48" style="margin:0 auto 1rem;color:var(--muted)">
          <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <h3 style="font-size:1.125rem;color:var(--text-bright);margin-bottom:.5rem">No New Courses Available</h3>
        <p class="text-muted" style="max-width:460px;margin:0 auto 1.5rem">
          You are either already registered in all currently active and upcoming courses, or no new sessions are open at this time.
        </p>
        <a href="<?= base_url('participant/courses') ?>" class="btn btn-primary btn-sm">View My Courses</a>
      </div>
    </div>
  </div>
<?php else: ?>
  <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(320px, 1fr));gap:1.25rem">
    <?php foreach ($availableCourses as $course): ?>
      <div class="card" style="display:flex;flex-direction:column;justify-content:space-between">
        <div>
          <div class="card-header d-flex justify-between align-center" style="padding:.9rem 1.25rem">
            <code><?= e($course['course_code']) ?></code>
            <?= status_badge($course['status']) ?>
          </div>
          <div class="card-body" style="padding:1.25rem">
            <h3 style="font-size:1.125rem;color:var(--text-bright);margin-bottom:.5rem">
              <?= e($course['title']) ?>
            </h3>
            <p class="text-muted" style="font-size:.875rem;line-height:1.6;margin-bottom:1.25rem">
              <?= nl2br(e(mb_strimwidth($course['description'] ?? 'No description provided.', 0, 150, '...'))) ?>
            </p>

            <div class="detail-grid" style="grid-template-columns:1fr 1fr;gap:.75rem;margin-bottom:1.25rem;background:var(--bg);padding:.85rem;border-radius:var(--radius);border:1px solid var(--border)">
              <div>
                <div class="detail-label" style="font-size:.72rem">Start Date</div>
                <div class="detail-value" style="font-size:.8125rem"><?= format_date($course['start_date']) ?></div>
              </div>
              <div>
                <div class="detail-label" style="font-size:.72rem">End Date</div>
                <div class="detail-value" style="font-size:.8125rem"><?= format_date($course['end_date']) ?></div>
              </div>
            </div>
          </div>
        </div>

        <div style="padding:1rem 1.25rem;border-top:1px solid var(--border);background:var(--card-header);border-radius:0 0 var(--radius) var(--radius)">
          <form method="POST" action="<?= base_url('participant/enrollments') ?>" onsubmit="return confirm('Do you want to enroll in this course: <?= e(addslashes($course['title'])) ?>?')">
            <?= csrf_field() ?>
            <input type="hidden" name="course_id" value="<?= (int)$course['id'] ?>">
            <button type="submit" class="btn btn-primary btn-sm" style="width:100%">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
              Enroll in Course
            </button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/participant.php'; ?>
