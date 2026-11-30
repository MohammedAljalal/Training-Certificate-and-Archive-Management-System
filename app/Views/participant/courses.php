<?php
// app/Views/participant/courses.php
$title = 'My Enrolled Courses';
$currentStatus = $statusFilter ?? '';
ob_start();
?>
<div class="page-header">
  <div>
    <h2 class="page-title">My Enrolled Courses</h2>
    <nav class="breadcrumb">
      <a href="<?= base_url('participant/dashboard') ?>">Home</a><span class="breadcrumb-sep">/</span>
      <span>My Courses</span>
    </nav>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('participant/catalog') ?>" class="btn btn-primary btn-sm">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      Browse &amp; Enroll in Courses
    </a>
  </div>
</div>

<!-- Filters Bar -->
<div class="card" style="margin-bottom:1.25rem">
  <div class="card-body" style="padding:.85rem 1.25rem">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.75rem">
      <div class="d-flex gap-2 align-center" style="flex-wrap:wrap">
        <span style="font-size:.8125rem;font-weight:600;color:var(--muted)">Status Filter:</span>
        <a href="<?= base_url('participant/courses') ?>" class="btn <?= $currentStatus === '' ? 'btn-primary' : 'btn-outline' ?> btn-sm">All</a>
        <a href="<?= base_url('participant/courses?status=registered') ?>" class="btn <?= $currentStatus === 'registered' ? 'btn-primary' : 'btn-outline' ?> btn-sm">Registered</a>
        <a href="<?= base_url('participant/courses?status=in_progress') ?>" class="btn <?= $currentStatus === 'in_progress' ? 'btn-primary' : 'btn-outline' ?> btn-sm">In Progress</a>
        <a href="<?= base_url('participant/courses?status=completed') ?>" class="btn <?= $currentStatus === 'completed' ? 'btn-primary' : 'btn-outline' ?> btn-sm">Completed</a>
        <a href="<?= base_url('participant/courses?status=cancelled') ?>" class="btn <?= $currentStatus === 'cancelled' ? 'btn-primary' : 'btn-outline' ?> btn-sm">Cancelled</a>
      </div>
      <div style="font-size:.8125rem;color:var(--muted)">
        Total Found: <strong style="color:var(--text-bright)"><?= count($enrollments) ?></strong>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header d-flex justify-between align-center">
    <h3 class="card-title">Training Records</h3>
  </div>

  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Course Title</th>
          <th>Course Code</th>
          <th>Training Period</th>
          <th>Status</th>
          <th>Certificate</th>
          <th class="text-right">Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($enrollments)): ?>
        <tr>
          <td colspan="6">
            <div class="empty-state" style="padding:2.5rem 1rem">
              <p class="text-muted" style="margin-bottom:1rem">No enrollment records matching your current filter.</p>
              <a href="<?= base_url('participant/catalog') ?>" class="btn btn-secondary btn-sm">Explore Course Catalog</a>
            </div>
          </td>
        </tr>
      <?php else: ?>
        <?php foreach ($enrollments as $e): ?>
        <tr>
          <td>
            <a href="<?= base_url('participant/enrollments/' . $e['id']) ?>" style="font-weight:600;color:var(--primary)">
              <?= e($e['course_title']) ?>
            </a>
          </td>
          <td><code><?= e($e['course_code']) ?></code></td>
          <td style="font-size:.8125rem"><?= format_date($e['start_date']) ?> – <?= format_date($e['end_date']) ?></td>
          <td><?= status_badge($e['status']) ?></td>
          <td>
            <?php if (!empty($e['certificate_number'])): ?>
              <a href="<?= base_url('participant/certificates/' . $e['cert_id']) ?>" class="badge badge-success" title="View Certificate">
                <?= e($e['certificate_number']) ?>
              </a>
            <?php elseif ($e['status'] === 'completed'): ?>
              <span class="badge badge-info">Completed (Pending Issuance)</span>
            <?php else: ?>
              <span class="text-muted" style="font-size:.8125rem">—</span>
            <?php endif ?>
          </td>
          <td class="actions text-right" style="white-space:nowrap">
            <a href="<?= base_url('participant/enrollments/' . $e['id']) ?>" class="btn btn-outline btn-sm">Details</a>

            <?php if (!empty($e['cert_id'])): ?>
              <a href="<?= base_url('participant/certificates/' . $e['cert_id'] . '/download') ?>" class="btn btn-secondary btn-sm" title="Download Printable PDF">
                PDF
              </a>
            <?php endif ?>

            <?php if (in_array($e['status'], ['registered', 'upcoming'], true) && empty($e['certificate_number'])): ?>
              <form method="POST" action="<?= base_url('participant/enrollments/' . $e['id'] . '/cancel') ?>" style="display:inline" onsubmit="return confirm('Are you sure you want to cancel your enrollment in this course?')">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-danger btn-sm" style="background:rgba(248,113,113,0.15);color:var(--danger);border-color:rgba(248,113,113,0.3)">
                  Cancel
                </button>
              </form>
            <?php endif ?>

            <?php if ($e['status'] === 'cancelled' && empty($e['certificate_number'])): ?>
              <form method="POST" action="<?= base_url('participant/enrollments/' . $e['id'] . '/delete') ?>" style="display:inline" onsubmit="return confirm('Permanently remove this cancelled enrollment record?')">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-danger btn-sm" style="padding:.2rem .45rem;font-size:.75rem">
                  Remove
                </button>
              </form>
            <?php endif ?>
          </td>
        </tr>
        <?php endforeach ?>
      <?php endif ?>
      </tbody>
    </table>
  </div>
</div>

<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/participant.php'; ?>
