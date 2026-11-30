<?php
// app/Views/participants/show.php
$title = $participant['full_name'];
ob_start();
?>
<div class="page-header">
  <div>
    <h2 class="page-title"><?= e($participant['full_name']) ?></h2>
    <nav class="breadcrumb">
      <a href="<?= base_url('admin/dashboard') ?>">Home</a><span class="breadcrumb-sep">/</span>
      <a href="<?= base_url('admin/participants') ?>">Participants</a><span class="breadcrumb-sep">/</span>
      <span><?= e($participant['participant_code']) ?></span>
    </nav>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('admin/participants/' . $participant['id'] . '/edit') ?>" class="btn btn-secondary btn-sm">Edit Participant</a>
    <a href="<?= base_url('admin/enrollments/create') ?>" class="btn btn-primary btn-sm">Enroll in Course</a>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 2fr;gap:1.25rem;margin-bottom:1.5rem">
  <!-- Profile Card -->
  <div class="card">
    <div class="card-header"><h3 class="card-title">Profile Information</h3></div>
    <div class="card-body">
      <div class="detail-item" style="margin-bottom:1rem">
        <div class="detail-label">Participant Code</div>
        <div class="detail-value"><code><?= e($participant['participant_code']) ?></code></div>
      </div>
      <div class="detail-item" style="margin-bottom:1rem">
        <div class="detail-label">Email Address</div>
        <div class="detail-value"><?= e($participant['email']) ?></div>
      </div>
      <div class="detail-item" style="margin-bottom:1rem">
        <div class="detail-label">Phone</div>
        <div class="detail-value"><?= e($participant['phone'] ?: '—') ?></div>
      </div>
      <div class="detail-item" style="margin-bottom:1rem">
        <div class="detail-label">Organization</div>
        <div class="detail-value"><?= e($participant['organization'] ?: '—') ?></div>
      </div>
      <div class="detail-item" style="margin-bottom:1rem">
        <div class="detail-label">Account Status</div>
        <div class="detail-value">
          <?= $participant['is_active'] ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-secondary">Inactive</span>' ?>
          <?php if (!empty($participant['deleted_at'])): ?>
            <span class="badge badge-danger">Archived</span>
          <?php endif ?>
        </div>
      </div>
      <div class="detail-item" style="margin-bottom:1rem">
        <div class="detail-label">Registration Date</div>
        <div class="detail-value"><?= format_datetime($participant['created_at']) ?></div>
      </div>
      <div class="detail-item">
        <div class="detail-label">Last Login</div>
        <div class="detail-value"><?= format_datetime($participant['last_login_at']) ?></div>
      </div>
    </div>
    <div class="card-footer d-flex justify-between">
      <?php if (!empty($participant['deleted_at'])): ?>
        <form method="POST" action="<?= base_url('admin/participants/' . $participant['id'] . '/restore') ?>">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-success btn-sm">Restore Participant</button>
        </form>
      <?php else: ?>
        <form method="POST" action="<?= base_url('admin/participants/' . $participant['id'] . '/archive') ?>">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-danger btn-sm"
            data-confirm="Archive participant? Historical enrollments & certificates will be preserved.">Archive Participant</button>
        </form>
      <?php endif ?>
      <a href="<?= base_url('admin/participants') ?>" class="btn btn-outline btn-sm">Back</a>
    </div>
  </div>

  <!-- Associated Courses & Enrollments -->
  <div class="d-flex flex-col gap-3">
    <div class="card">
      <div class="card-header d-flex justify-between align-center">
        <h3 class="card-title">Enrolled Courses (<?= count($enrollments) ?>)</h3>
        <a href="<?= base_url('admin/enrollments/create') ?>" class="btn btn-primary btn-sm">+ Enroll</a>
      </div>
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Course</th>
              <th>Status</th>
              <th>Enrolled Date</th>
              <th>Certificate</th>
              <th class="text-right">Action</th>
            </tr>
          </thead>
          <tbody>
          <?php if (empty($enrollments)): ?>
            <tr><td colspan="5"><div class="empty-state" style="padding:1.5rem">No course enrollments found.</div></td></tr>
          <?php else: ?>
            <?php foreach ($enrollments as $e): ?>
            <tr>
              <td>
                <div style="font-weight:600;color:var(--primary)"><?= e($e['course_title']) ?></div>
                <div style="font-size:.78rem;color:var(--muted)"><?= e($e['course_code']) ?></div>
              </td>
              <td><?= status_badge($e['status']) ?></td>
              <td style="font-size:.8125rem"><?= format_date($e['enrolled_at']) ?></td>
              <td>
                <?php if (!empty($e['certificate_number'])): ?>
                  <a href="<?= base_url('admin/certificates/' . $e['cert_id']) ?>" class="badge badge-success">
                    <?= e($e['certificate_number']) ?>
                  </a>
                <?php elseif ($e['status'] === 'completed'): ?>
                  <form method="POST" action="<?= base_url('admin/enrollments/' . $e['id'] . '/generate-certificate') ?>" style="display:inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-secondary btn-sm" style="padding:.2rem .5rem;font-size:.75rem">Generate</button>
                  </form>
                <?php else: ?>
                  <span class="text-muted" style="font-size:.8125rem">—</span>
                <?php endif ?>
              </td>
              <td class="actions text-right">
                <a href="<?= base_url('admin/enrollments/' . $e['id']) ?>" class="btn btn-outline btn-sm">View</a>
              </td>
            </tr>
            <?php endforeach ?>
          <?php endif ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Associated Certificates -->
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Issued Certificates (<?= count($certificates) ?>)</h3>
      </div>
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Certificate #</th>
              <th>Course</th>
              <th>Issue Date</th>
              <th>Status</th>
              <th class="text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php if (empty($certificates)): ?>
            <tr><td colspan="5"><div class="empty-state" style="padding:1.5rem">No certificates issued yet.</div></td></tr>
          <?php else: ?>
            <?php foreach ($certificates as $cert): ?>
            <tr>
              <td><a href="<?= base_url('admin/certificates/' . $cert['id']) ?>" style="font-weight:600;font-family:monospace"><?= e($cert['certificate_number']) ?></a></td>
              <td style="font-size:.875rem"><?= e($cert['course_title']) ?></td>
              <td style="font-size:.8125rem"><?= format_date($cert['issued_at']) ?></td>
              <td><?= status_badge($cert['status']) ?></td>
              <td class="actions text-right">
                <a href="<?= base_url('admin/certificates/' . $cert['id']) ?>" class="btn btn-outline btn-sm">View</a>
                <a href="<?= base_url('admin/certificates/' . $cert['id'] . '/download') ?>" class="btn btn-secondary btn-sm">Download</a>
              </td>
            </tr>
            <?php endforeach ?>
          <?php endif ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/admin.php'; ?>
