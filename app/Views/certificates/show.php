<?php
// app/Views/certificates/show.php
$title = 'Certificate ' . $certificate['certificate_number'];
ob_start();
?>
<div class="page-header">
  <div>
    <h2 class="page-title"><?= e($certificate['certificate_number']) ?></h2>
    <nav class="breadcrumb">
      <a href="<?= base_url('admin/dashboard') ?>">Home</a><span class="breadcrumb-sep">/</span>
      <a href="<?= base_url('admin/certificates') ?>">Certificates</a><span class="breadcrumb-sep">/</span>
      <span><?= e($certificate['certificate_number']) ?></span>
    </nav>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('admin/certificates/' . $certificate['id'] . '/download') ?>" class="btn btn-primary">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
      Download Official PDF
    </a>
    <a href="<?= base_url('verify/' . $certificate['certificate_number']) ?>" target="_blank" class="btn btn-outline">
      Public Verification Page &rarr;
    </a>
  </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.25rem">
  <div class="d-flex flex-col gap-3">
    <!-- Certificate Card -->
    <div class="card">
      <div class="card-header d-flex justify-between align-center">
        <h3 class="card-title">Certificate Records</h3>
        <div class="d-flex gap-2">
          <?= status_badge($certificate['status']) ?>
          <?php if (!empty($certificate['archived_at'])): ?>
            <span class="badge badge-secondary">Archived</span>
          <?php endif ?>
        </div>
      </div>
      <div class="card-body">
        <div class="detail-grid" style="margin-bottom:1.5rem">
          <div class="detail-item">
            <div class="detail-label">Certificate Number</div>
            <div class="detail-value"><strong style="font-family:monospace;font-size:1.1rem;color:var(--primary)"><?= e($certificate['certificate_number']) ?></strong></div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Validity Status</div>
            <div class="detail-value"><?= status_badge($certificate['status']) ?></div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Participant Name</div>
            <div class="detail-value">
              <a href="<?= base_url('admin/participants/' . $certificate['user_id']) ?>" style="font-weight:600;color:var(--primary)">
                <?= e($certificate['full_name']) ?>
              </a>
            </div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Participant Code</div>
            <div class="detail-value"><code><?= e($certificate['participant_code']) ?></code></div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Organization</div>
            <div class="detail-value"><?= e($certificate['organization'] ?: '—') ?></div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Course Title</div>
            <div class="detail-value">
              <a href="<?= base_url('admin/courses/' . $certificate['course_code']) ?>" style="font-weight:600;color:var(--primary)">
                <?= e($certificate['course_title']) ?>
              </a>
            </div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Course Code</div>
            <div class="detail-value"><code><?= e($certificate['course_code']) ?></code></div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Completion Date</div>
            <div class="detail-value"><?= format_date($certificate['completion_date'], 'F j, Y') ?></div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Issue Date</div>
            <div class="detail-value"><?= format_datetime($certificate['issued_at']) ?></div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Issued By</div>
            <div class="detail-value"><?= e($certificate['issued_by_name'] ?? 'System') ?></div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Archived At</div>
            <div class="detail-value"><?= $certificate['archived_at'] ? format_datetime($certificate['archived_at']) : 'Active (Not Archived)' ?></div>
          </div>
          <div class="detail-item">
            <div class="detail-label">PDF Storage File</div>
            <div class="detail-value"><small class="text-muted"><?= e($certificate['pdf_path'] ?: 'Auto-generated on demand') ?></small></div>
          </div>
        </div>
      </div>
      <div class="card-footer d-flex justify-between align-center">
        <a href="<?= base_url('admin/certificates') ?>" class="btn btn-outline btn-sm">Back to Certificates</a>
        <a href="<?= base_url('admin/certificates/' . $certificate['id'] . '/download') ?>" class="btn btn-secondary btn-sm">Download PDF</a>
      </div>
    </div>
  </div>

  <!-- Administrative Actions -->
  <div class="d-flex flex-col gap-3">
    <!-- Revocation Card -->
    <div class="card">
      <div class="card-header"><h3 class="card-title">Revocation Control</h3></div>
      <div class="card-body">
        <?php if ($certificate['status'] === 'valid'): ?>
          <p class="text-muted" style="font-size:.875rem;margin-bottom:1rem">
            Revoking marks this certificate as invalid during public verification checks.
          </p>
          <form method="POST" action="<?= base_url('admin/certificates/' . $certificate['id'] . '/revoke') ?>">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger w-100" style="justify-content:center"
              data-confirm="Are you sure you want to REVOKE this certificate? It will be marked invalid during verification.">
              Revoke Certificate
            </button>
          </form>
        <?php else: ?>
          <div class="alert alert-error" style="font-size:.8125rem;margin-bottom:1rem">
            This certificate is currently <strong>REVOKED</strong>.
          </div>
          <form method="POST" action="<?= base_url('admin/certificates/' . $certificate['id'] . '/reinstate') ?>">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-success w-100" style="justify-content:center">
              Reinstate Certificate
            </button>
          </form>
        <?php endif ?>
      </div>
    </div>

    <!-- Archive Card -->
    <div class="card">
      <div class="card-header"><h3 class="card-title">Archive Management</h3></div>
      <div class="card-body">
        <?php if (empty($certificate['archived_at'])): ?>
          <p class="text-muted" style="font-size:.875rem;margin-bottom:1rem">
            Archiving moves the certificate out of active listings while preserving all historical data and public verification capability.
          </p>
          <form method="POST" action="<?= base_url('admin/certificates/' . $certificate['id'] . '/archive') ?>">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-outline w-100" style="justify-content:center">
              Move to Archive
            </button>
          </form>
        <?php else: ?>
          <p class="text-muted" style="font-size:.875rem;margin-bottom:1rem">
            This certificate is in the archive (archived <?= format_datetime($certificate['archived_at']) ?>).
          </p>
          <form method="POST" action="<?= base_url('admin/certificates/' . $certificate['id'] . '/unarchive') ?>">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-primary w-100" style="justify-content:center">
              Restore from Archive
            </button>
          </form>
        <?php endif ?>
      </div>
    </div>
  </div>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/admin.php'; ?>
