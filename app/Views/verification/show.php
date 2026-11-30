<?php
// app/Views/verification/show.php
$title = 'Verification: ' . $certificate['certificate_number'];
$isValid = ($certificate['status'] === 'valid');
ob_start();
?>
<div style="max-width:760px;margin:0 auto">
  <div style="margin-bottom:1.5rem">
    <a href="<?= base_url('verify') ?>" class="btn btn-outline btn-sm">&larr; Back to Verification Search</a>
  </div>

  <?php if ($isValid): ?>
    <!-- Valid Banner -->
    <div class="banner-valid">
      <div class="banner-icon">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="26" height="26"><polyline points="20 6 9 17 4 12"/></svg>
      </div>
      <div>
        <h2>Official Valid Certificate</h2>
        <p>
          This certificate is authentic, verified by <strong><?= e(app_config('institution', 'University of Tabuk')) ?></strong>, and currently in good standing.
        </p>
      </div>
    </div>
  <?php else: ?>
    <!-- Revoked Banner -->
    <div class="banner-revoked">
      <div class="banner-icon">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="26" height="26"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </div>
      <div>
        <h2>Certificate Has Been Revoked</h2>
        <p>
          Notice: This certificate has been officially <strong>REVOKED</strong> by the issuing authority and is no longer recognized as valid.
        </p>
      </div>
    </div>
  <?php endif ?>

  <div class="card" style="box-shadow:var(--shadow)">
    <div class="card-header d-flex justify-between align-center">
      <h3 class="card-title">Certificate Verification Record</h3>
      <span><?= status_badge($certificate['status']) ?></span>
    </div>
    <div class="card-body">
      <div class="detail-grid" style="margin-bottom:1.5rem">
        <div class="detail-item" style="grid-column:1/-1">
          <div class="detail-label">Unique Certificate Number</div>
          <div class="detail-value">
            <span style="font-family:monospace;font-size:1.375rem;font-weight:700;color:var(--primary)">
              <?= e($certificate['certificate_number']) ?>
            </span>
          </div>
        </div>

        <div class="detail-item">
          <div class="detail-label">Participant Full Name</div>
          <div class="detail-value" style="font-weight:700;font-size:1.1rem;color:var(--secondary)">
            <?= e($certificate['full_name']) ?>
          </div>
        </div>

        <div class="detail-item">
          <div class="detail-label">Participant ID Code</div>
          <div class="detail-value"><code><?= e($certificate['participant_code']) ?></code></div>
        </div>

        <div class="detail-item">
          <div class="detail-label">Training Course Title</div>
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
          <div class="detail-label">Original Issue Date</div>
          <div class="detail-value"><?= format_date($certificate['issued_at'], 'F j, Y') ?></div>
        </div>

        <div class="detail-item">
          <div class="detail-label">Issuing Institution</div>
          <div class="detail-value"><?= e(app_config('institution', 'University of Tabuk')) ?></div>
        </div>

        <div class="detail-item">
          <div class="detail-label">Issuing System</div>
          <div class="detail-value"><?= e(app_config('system_name', 'CertiArchive')) ?></div>
        </div>
      </div>

      <?php if ($isValid): ?>
        <div style="background:var(--bg);border-radius:var(--radius);padding:1.25rem;display:flex;align-items:center;justify-content:space-between;border:1px solid var(--border)">
          <div>
            <div style="font-weight:600;color:var(--primary)">Download Authentic PDF Certificate</div>
            <div class="text-muted" style="font-size:.8125rem">High-resolution printable document in A4 landscape format.</div>
          </div>
          <a href="<?= base_url('verify/' . $certificate['certificate_number'] . '/download') ?>" class="btn btn-secondary">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Download PDF
          </a>
        </div>
      <?php else: ?>
        <div class="alert alert-warning" style="margin:0">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          <div>
            Downloads are disabled for revoked certificates. Contact the issuing institution for further information.
          </div>
        </div>
      <?php endif ?>
    </div>
  </div>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/public.php'; ?>
