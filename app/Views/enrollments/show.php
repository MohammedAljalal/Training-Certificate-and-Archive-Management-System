<?php
// app/Views/enrollments/show.php
$title = 'Enrollment #' . $enrollment['id'];
ob_start();
?>
<div class="page-header">
  <div>
    <h2 class="page-title">Enrollment Details</h2>
    <nav class="breadcrumb">
      <a href="<?= base_url('admin/dashboard') ?>">Home</a><span class="breadcrumb-sep">/</span>
      <a href="<?= base_url('admin/enrollments') ?>">Enrollments</a><span class="breadcrumb-sep">/</span>
      <span>#<?= $enrollment['id'] ?></span>
    </nav>
  </div>
  <div class="d-flex gap-2">
    <?php if ($enrollment['status'] === 'completed' && empty($enrollment['cert_id'])): ?>
      <form method="POST" action="<?= base_url('admin/enrollments/' . $enrollment['id'] . '/generate-certificate') ?>">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-secondary">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
          Generate Certificate
        </button>
      </form>
    <?php endif ?>
    <a href="<?= base_url('admin/enrollments') ?>" class="btn btn-outline">Back</a>
  </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.25rem">
  <div class="d-flex flex-col gap-3">
    <!-- Participant & Course Details -->
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Enrollment Information</h3>
        <span><?= status_badge($enrollment['status']) ?></span>
      </div>
      <div class="card-body">
        <div class="detail-grid" style="margin-bottom:1.5rem">
          <div class="detail-item">
            <div class="detail-label">Participant</div>
            <div class="detail-value">
              <a href="<?= base_url('admin/participants/' . $enrollment['participant_id']) ?>" style="font-weight:600;color:var(--primary)">
                <?= e($enrollment['full_name']) ?>
              </a>
            </div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Participant Code</div>
            <div class="detail-value"><code><?= e($enrollment['participant_code']) ?></code></div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Email</div>
            <div class="detail-value"><?= e($enrollment['email']) ?></div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Organization</div>
            <div class="detail-value"><?= e($enrollment['organization'] ?: '—') ?></div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Course Title</div>
            <div class="detail-value">
              <a href="<?= base_url('admin/courses/' . $enrollment['course_id']) ?>" style="font-weight:600;color:var(--primary)">
                <?= e($enrollment['course_title']) ?>
              </a>
            </div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Course Code</div>
            <div class="detail-value"><code><?= e($enrollment['course_code']) ?></code></div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Course Period</div>
            <div class="detail-value"><?= format_date($enrollment['start_date']) ?> – <?= format_date($enrollment['end_date']) ?></div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Enrolled At</div>
            <div class="detail-value"><?= format_datetime($enrollment['enrolled_at']) ?></div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Completed At</div>
            <div class="detail-value"><?= format_datetime($enrollment['completed_at']) ?></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Certificate Section -->
    <div class="card">
      <div class="card-header"><h3 class="card-title">Associated Certificate</h3></div>
      <div class="card-body">
        <?php if (!empty($enrollment['certificate_number'])): ?>
          <div style="display:flex;align-items:center;justify-content:space-between;background:var(--bg);padding:1rem;border-radius:var(--radius);border:1px solid var(--border)">
            <div>
              <div style="font-size:.78rem;color:var(--muted);text-transform:uppercase;font-weight:600">Certificate Number</div>
              <div style="font-size:1.125rem;font-weight:700;color:var(--primary);font-family:monospace">
                <?= e($enrollment['certificate_number']) ?>
              </div>
              <div style="margin-top:.25rem"><?= status_badge($enrollment['cert_status']) ?></div>
            </div>
            <div class="d-flex gap-2">
              <a href="<?= base_url('admin/certificates/' . $enrollment['cert_id']) ?>" class="btn btn-outline btn-sm">View Certificate</a>
              <a href="<?= base_url('admin/certificates/' . $enrollment['cert_id'] . '/download') ?>" class="btn btn-secondary btn-sm">Download PDF</a>
            </div>
          </div>
        <?php elseif ($enrollment['status'] === 'completed'): ?>
          <div class="alert alert-info">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            <div>
              <strong>Ready to issue certificate!</strong>
              <p style="margin:.25rem 0 0;font-size:.8125rem">This participant has completed the course. You can now generate an official certificate.</p>
            </div>
          </div>
          <form method="POST" action="<?= base_url('admin/enrollments/' . $enrollment['id'] . '/generate-certificate') ?>">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-secondary">Generate Official Certificate Now</button>
          </form>
        <?php else: ?>
          <p class="text-muted" style="font-size:.875rem">
            A certificate cannot be generated until the enrollment status is updated to <strong>Completed</strong>.
          </p>
        <?php endif ?>
      </div>
    </div>
  </div>

  <!-- Status Update Form -->
  <div class="card">
    <div class="card-header"><h3 class="card-title">Update Enrollment Status</h3></div>
    <div class="card-body">
      <form method="POST" action="<?= base_url('admin/enrollments/' . $enrollment['id'] . '/status') ?>">
        <?= csrf_field() ?>

        <div class="form-group">
          <label class="form-label" for="status">Enrollment Status <span class="required">*</span></label>
          <select id="status" name="status" class="form-control" onchange="toggleCompletionDate(this.value)">
            <?php foreach (['registered' => 'Registered', 'in_progress' => 'In Progress', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $val => $lbl): ?>
              <option value="<?= $val ?>" <?= $enrollment['status'] === $val ? 'selected' : '' ?>><?= $lbl ?></option>
            <?php endforeach ?>
          </select>
        </div>

        <div class="form-group" id="completedAtGroup" style="<?= $enrollment['status'] === 'completed' ? '' : 'display:none;' ?>">
          <label class="form-label" for="completed_at">Completion Date &amp; Time</label>
          <input type="datetime-local" id="completed_at" name="completed_at" class="form-control"
                 value="<?= $enrollment['completed_at'] ? date('Y-m-d\TH:i', strtotime($enrollment['completed_at'])) : date('Y-m-d\TH:i') ?>">
        </div>

        <button type="submit" class="btn btn-primary w-100" style="justify-content:center;margin-top:.5rem">
          Save Status
        </button>
      </form>
    </div>
  </div>
</div>

<script>
function toggleCompletionDate(status) {
  const grp = document.getElementById('completedAtGroup');
  grp.style.display = (status === 'completed') ? 'block' : 'none';
}
</script>
<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/admin.php'; ?>
