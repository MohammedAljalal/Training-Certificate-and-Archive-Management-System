<?php
// app/Views/participant/certificates.php
$title = 'My Certificates';
ob_start();
?>
<div class="page-header">
  <div>
    <h2 class="page-title">My Earned Certificates</h2>
    <nav class="breadcrumb">
      <a href="<?= base_url('participant/dashboard') ?>">Home</a><span class="breadcrumb-sep">/</span>
      <span>Certificates</span>
    </nav>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Certificates List (<?= count($certificates) ?>)</h3>
  </div>

  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Certificate #</th>
          <th>Course Title</th>
          <th>Course Code</th>
          <th>Issue Date</th>
          <th>Status</th>
          <th class="text-right">Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($certificates)): ?>
        <tr>
          <td colspan="6">
            <div class="empty-state">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
              <h3>No certificates available yet</h3>
              <p>When you complete an enrolled training course, your official certificate will appear here.</p>
              <a href="<?= base_url('participant/courses') ?>" class="btn btn-primary btn-sm">View My Courses</a>
            </div>
          </td>
        </tr>
      <?php else: ?>
        <?php foreach ($certificates as $cert): ?>
        <tr>
          <td>
            <a href="<?= base_url('participant/certificates/' . $cert['id']) ?>" style="font-family:monospace;font-weight:700;color:var(--primary)">
              <?= e($cert['certificate_number']) ?>
            </a>
          </td>
          <td style="font-weight:600"><?= e($cert['course_title']) ?></td>
          <td><code><?= e($cert['course_code']) ?></code></td>
          <td style="font-size:.8125rem"><?= format_date($cert['issued_at']) ?></td>
          <td><?= status_badge($cert['status']) ?></td>
          <td class="actions text-right">
            <a href="<?= base_url('participant/certificates/' . $cert['id']) ?>" class="btn btn-outline btn-sm">View</a>
            <a href="<?= base_url('participant/certificates/' . $cert['id'] . '/download') ?>" class="btn btn-secondary btn-sm">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
              Download PDF
            </a>
          </td>
        </tr>
        <?php endforeach ?>
      <?php endif ?>
      </tbody>
    </table>
  </div>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/participant.php'; ?>
