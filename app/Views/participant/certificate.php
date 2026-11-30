<?php
// app/Views/participant/certificate.php
$title = 'Certificate ' . $certificate['certificate_number'];
ob_start();
?>
<div class="page-header">
  <div>
    <h2 class="page-title"><?= e($certificate['certificate_number']) ?></h2>
    <nav class="breadcrumb">
      <a href="<?= base_url('participant/dashboard') ?>">Home</a><span class="breadcrumb-sep">/</span>
      <a href="<?= base_url('participant/certificates') ?>">Certificates</a><span class="breadcrumb-sep">/</span>
      <span><?= e($certificate['certificate_number']) ?></span>
    </nav>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('participant/certificates/' . $certificate['id'] . '/download') ?>" class="btn btn-primary">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
      Download Official PDF
    </a>
    <a href="<?= base_url('verify/' . $certificate['certificate_number']) ?>" target="_blank" class="btn btn-outline">
      Public Verification Link &rarr;
    </a>
  </div>
</div>

<div class="card" style="max-width:760px">
  <div class="card-header d-flex justify-between align-center">
    <h3 class="card-title">Certificate Information</h3>
    <span><?= status_badge($certificate['status']) ?></span>
  </div>
  <div class="card-body">
    <div class="detail-grid" style="margin-bottom:1.5rem">
      <div class="detail-item" style="grid-column:1/-1">
        <div class="detail-label">Certificate Number</div>
        <div class="detail-value">
          <span style="font-family:monospace;font-size:1.25rem;font-weight:700;color:var(--primary)">
            <?= e($certificate['certificate_number']) ?>
          </span>
        </div>
      </div>

      <div class="detail-item">
        <div class="detail-label">Course Title</div>
        <div class="detail-value" style="font-weight:600"><?= e($certificate['course_title']) ?></div>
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
        <div class="detail-label">Issuing Authority</div>
        <div class="detail-value"><?= e(app_config('institution', 'University of Tabuk')) ?></div>
      </div>

      <div class="detail-item">
        <div class="detail-label">Status</div>
        <div class="detail-value"><?= status_badge($certificate['status']) ?></div>
      </div>
    </div>

    <div style="background:var(--bg);padding:1.25rem;border-radius:var(--radius);border:1px solid var(--border);display:flex;align-items:center;justify-content:space-between">
      <div>
        <div style="font-weight:600;color:var(--primary)">Digital Verification</div>
        <div class="text-muted" style="font-size:.8125rem">Anyone can independently verify this certificate using the public verification URL.</div>
      </div>
      <a href="<?= base_url('verify/' . $certificate['certificate_number']) ?>" target="_blank" class="btn btn-outline btn-sm">
        Verify Online
      </a>
    </div>
  </div>
  <div class="card-footer d-flex justify-between">
    <a href="<?= base_url('participant/certificates') ?>" class="btn btn-outline btn-sm">&larr; Back to Certificates</a>
    <a href="<?= base_url('participant/certificates/' . $certificate['id'] . '/download') ?>" class="btn btn-secondary btn-sm">Download PDF</a>
  </div>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/participant.php'; ?>
