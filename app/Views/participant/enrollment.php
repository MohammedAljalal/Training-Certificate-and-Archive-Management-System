<?php
// app/Views/participant/enrollment.php
$title = $enrollment['course_title'];
ob_start();
?>
<div class="page-header">
  <div>
    <h2 class="page-title"><?= e($enrollment['course_title']) ?></h2>
    <nav class="breadcrumb">
      <a href="<?= base_url('participant/dashboard') ?>">Home</a><span class="breadcrumb-sep">/</span>
      <a href="<?= base_url('participant/courses') ?>">Courses</a><span class="breadcrumb-sep">/</span>
      <span>Enrollment #<?= $enrollment['id'] ?></span>
    </nav>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('participant/courses') ?>" class="btn btn-outline btn-sm">&larr; Back to Courses</a>

    <?php if (in_array($enrollment['status'], ['registered', 'upcoming'], true) && empty($enrollment['certificate_number'])): ?>
      <form method="POST" action="<?= base_url('participant/enrollments/' . $enrollment['id'] . '/cancel') ?>" onsubmit="return confirm('Are you sure you want to cancel your enrollment in this course?')">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-danger btn-sm" style="background:rgba(248,113,113,0.15);color:var(--danger);border-color:rgba(248,113,113,0.3)">
          Cancel Enrollment
        </button>
      </form>
    <?php endif ?>

    <?php if ($enrollment['status'] === 'cancelled' && empty($enrollment['certificate_number'])): ?>
      <form method="POST" action="<?= base_url('participant/enrollments') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="course_id" value="<?= (int)$enrollment['course_id'] ?>">
        <button type="submit" class="btn btn-primary btn-sm">
          Re-enroll in Course
        </button>
      </form>
    <?php endif ?>
  </div>
</div>

<div class="card" style="max-width:760px">
  <div class="card-header d-flex justify-between align-center">
    <h3 class="card-title">Enrollment &amp; Course Details</h3>
    <span><?= status_badge($enrollment['status']) ?></span>
  </div>
  <div class="card-body">
    <div class="detail-grid" style="margin-bottom:1.5rem">
      <div class="detail-item">
        <div class="detail-label">Course Code</div>
        <div class="detail-value"><code><?= e($enrollment['course_code']) ?></code></div>
      </div>
      <div class="detail-item">
        <div class="detail-label">Enrollment Status</div>
        <div class="detail-value"><?= status_badge($enrollment['status']) ?></div>
      </div>
      <div class="detail-item">
        <div class="detail-label">Training Start</div>
        <div class="detail-value"><?= format_date($enrollment['start_date']) ?></div>
      </div>
      <div class="detail-item">
        <div class="detail-label">Training End</div>
        <div class="detail-value"><?= format_date($enrollment['end_date']) ?></div>
      </div>
      <div class="detail-item">
        <div class="detail-label">Enrolled On</div>
        <div class="detail-value"><?= format_datetime($enrollment['enrolled_at']) ?></div>
      </div>
      <div class="detail-item">
        <div class="detail-label">Completed On</div>
        <div class="detail-value"><?= format_datetime($enrollment['completed_at']) ?></div>
      </div>
    </div>

    <div class="detail-item" style="margin-bottom:1.5rem">
      <div class="detail-label">Course Description</div>
      <div class="detail-value" style="background:var(--bg);padding:1rem;border-radius:var(--radius);border:1px solid var(--border);line-height:1.7">
        <?= nl2br(e($enrollment['course_desc'] ?? 'No description available for this course.')) ?>
      </div>
    </div>

    <?php if (!empty($enrollment['certificate_number'])): ?>
      <div style="background:rgba(45, 212, 191, 0.1);border:1px solid rgba(45, 212, 191, 0.25);border-radius:var(--radius);padding:1.25rem;display:flex;align-items:center;justify-content:space-between">
        <div>
          <div style="font-size:.78rem;font-weight:700;color:var(--secondary);text-transform:uppercase">Issued Certificate</div>
          <div style="font-family:monospace;font-size:1.1rem;font-weight:700;color:var(--primary);margin-top:.2rem">
            <?= e($enrollment['certificate_number']) ?>
          </div>
        </div>
        <div class="d-flex gap-2">
          <a href="<?= base_url('participant/certificates/' . $enrollment['cert_id']) ?>" class="btn btn-outline btn-sm">View Certificate</a>
          <a href="<?= base_url('participant/certificates/' . $enrollment['cert_id'] . '/download') ?>" class="btn btn-secondary btn-sm">Download PDF</a>
        </div>
      </div>
    <?php endif ?>
  </div>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/participant.php'; ?>
