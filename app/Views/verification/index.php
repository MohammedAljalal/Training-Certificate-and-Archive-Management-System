<?php
// app/Views/verification/index.php
$title = 'Public Certificate Verification';
ob_start();
?>
<div style="text-align:center;margin-bottom:2rem">
  <h1 style="font-size:1.875rem;font-weight:700;color:var(--primary);margin-bottom:.5rem">
    Certificate Verification &amp; Search
  </h1>
  <p class="text-muted" style="max-width:540px;margin:0 auto">
    Verify the authenticity of training certificates issued by the system. Search by certificate number or participant name.
  </p>
</div>

<div class="card" style="margin-bottom:2rem;box-shadow:var(--shadow)">
  <div class="card-body" style="padding:1.5rem">
    <form method="GET" action="<?= base_url('verify') ?>" class="d-flex gap-2" style="flex-wrap:wrap">
      <div style="flex:1;min-width:240px;position:relative">
        <svg style="position:absolute;left:.85rem;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--muted)" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" name="q" value="<?= e($query) ?>"
               class="form-control"
               style="padding-left:2.5rem;font-size:1rem;height:46px"
               placeholder="Enter Certificate Number (e.g. CERT-2026-...) or Participant Name"
               required autofocus>
      </div>
      <button type="submit" class="btn btn-primary btn-lg" style="height:46px;padding:0 1.5rem">
        Verify Certificate
      </button>
    </form>
  </div>
</div>

<?php if ($searched): ?>
  <div class="card">
    <div class="card-header d-flex justify-between align-center">
      <h3 class="card-title">Search Results</h3>
      <span class="text-muted" style="font-size:.8125rem"><?= count($results) ?> certificate(s) found</span>
    </div>

    <?php if (empty($results)): ?>
      <div class="card-body">
        <div class="empty-state">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="8.01"/><line x1="11" y1="11" x2="11" y2="14"/></svg>
          <h3>No matching certificates found</h3>
          <p>We could not find any certificate matching "<strong><?= e($query) ?></strong>". Please ensure the certificate number or participant name is spelled correctly.</p>
        </div>
      </div>
    <?php else: ?>
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Certificate #</th>
              <th>Participant Name</th>
              <th>Course Title</th>
              <th>Completion Date</th>
              <th>Issue Date</th>
              <th>Status</th>
              <th class="text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($results as $cert): ?>
            <tr>
              <td>
                <a href="<?= base_url('verify/' . $cert['certificate_number']) ?>" style="font-family:monospace;font-weight:700;color:var(--primary)">
                  <?= e($cert['certificate_number']) ?>
                </a>
              </td>
              <td style="font-weight:600"><?= e($cert['full_name']) ?></td>
              <td><?= e($cert['course_title']) ?></td>
              <td style="font-size:.8125rem"><?= format_date($cert['completion_date']) ?></td>
              <td style="font-size:.8125rem"><?= format_date($cert['issued_at']) ?></td>
              <td><?= status_badge($cert['status']) ?></td>
              <td class="actions text-right">
                <a href="<?= base_url('verify/' . $cert['certificate_number']) ?>" class="btn btn-outline btn-sm">View Details</a>
                <?php if ($cert['status'] === 'valid'): ?>
                  <a href="<?= base_url('verify/' . $cert['certificate_number'] . '/download') ?>" class="btn btn-secondary btn-sm">Download PDF</a>
                <?php else: ?>
                  <span class="badge badge-danger">Revoked</span>
                <?php endif ?>
              </td>
            </tr>
          <?php endforeach ?>
          </tbody>
        </table>
      </div>
    <?php endif ?>
  </div>
<?php else: ?>
  <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));gap:1.25rem;margin-top:1rem">
    <div class="card" style="padding:1.5rem">
      <div class="stat-icon icon-primary" style="margin-bottom:.75rem">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
      </div>
      <h3 style="font-size:1.05rem;margin-bottom:.35rem">Authentic Certificates</h3>
      <p class="text-muted" style="font-size:.875rem">Every certificate is assigned an immutable, unique identifier with digital verification metadata.</p>
    </div>
    <div class="card" style="padding:1.5rem">
      <div class="stat-icon icon-secondary" style="margin-bottom:.75rem">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      </div>
      <h3 style="font-size:1.05rem;margin-bottom:.35rem">Public Transparency</h3>
      <p class="text-muted" style="font-size:.875rem">Institutions and employers can instantly verify credential validity without requiring administrative logins.</p>
    </div>
    <div class="card" style="padding:1.5rem">
      <div class="stat-icon icon-info" style="margin-bottom:.75rem">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
      </div>
      <h3 style="font-size:1.05rem;margin-bottom:.35rem">Official PDF Export</h3>
      <p class="text-muted" style="font-size:.875rem">Download vector-quality institutional PDF certificates formatted in official A4 landscape standard.</p>
    </div>
  </div>
<?php endif ?>
<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/public.php'; ?>
