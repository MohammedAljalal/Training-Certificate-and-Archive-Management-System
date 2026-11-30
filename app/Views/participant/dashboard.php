<?php
// app/Views/participant/dashboard.php
$title = 'My Dashboard';
$completedCount = count(array_filter($enrollments, fn($item) => $item['status'] === 'completed'));
ob_start();
?>
<div class="page-header">
  <div>
    <h2 class="page-title">Welcome, <?= e($participant['full_name']) ?></h2>
    <p class="text-muted" style="font-size:.875rem;margin-top:.25rem">
      Participant Code: <code><?= e($participant['participant_code']) ?></code>
    </p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('participant/catalog') ?>" class="btn btn-primary btn-sm">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      Browse &amp; Enroll in Courses
    </a>
    <a href="<?= base_url('participant/profile') ?>" class="btn btn-outline btn-sm">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      Edit Profile
    </a>
  </div>
</div>

<div class="stats-grid" style="grid-template-columns:repeat(auto-fit, minmax(200px, 1fr))">
  <div class="stat-card">
    <div class="stat-icon icon-primary">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
    </div>
    <div>
      <div class="stat-value"><?= count($enrollments) ?></div>
      <div class="stat-label">Enrolled Courses</div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon icon-info">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
    </div>
    <div>
      <div class="stat-value"><?= $completedCount ?></div>
      <div class="stat-label">Completed Courses</div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon icon-success">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
    </div>
    <div>
      <div class="stat-value"><?= count($certificates) ?></div>
      <div class="stat-label">Earned Certificates</div>
    </div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem" class="dashboard-grid">
  <!-- My Certificates -->
  <div class="card">
    <div class="card-header d-flex justify-between align-center">
      <h3 class="card-title">My Certificates</h3>
      <a href="<?= base_url('participant/certificates') ?>" class="btn btn-outline btn-sm">View All</a>
    </div>
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Certificate #</th>
            <th>Course</th>
            <th>Status</th>
            <th class="text-right">Action</th>
          </tr>
        </thead>
        <tbody>
        <?php if (empty($certificates)): ?>
          <tr><td colspan="4"><div class="empty-state" style="padding:1.5rem">No certificates issued yet. Complete a course to earn certificates!</div></td></tr>
        <?php else: ?>
          <?php foreach (array_slice($certificates, 0, 5) as $c): ?>
          <tr>
            <td>
              <a href="<?= base_url('participant/certificates/' . $c['id']) ?>" style="font-family:monospace;font-weight:600">
                <?= e($c['certificate_number']) ?>
              </a>
            </td>
            <td style="font-size:.875rem"><?= e($c['course_title']) ?></td>
            <td><?= status_badge($c['status']) ?></td>
            <td class="actions text-right">
              <a href="<?= base_url('participant/certificates/' . $c['id'] . '/download') ?>" class="btn btn-secondary btn-sm">PDF</a>
            </td>
          </tr>
          <?php endforeach ?>
        <?php endif ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- My Enrolled Courses -->
  <div class="card">
    <div class="card-header d-flex justify-between align-center">
      <h3 class="card-title">My Courses</h3>
      <a href="<?= base_url('participant/courses') ?>" class="btn btn-outline btn-sm">View All</a>
    </div>
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Course</th>
            <th>Period</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
        <?php if (empty($enrollments)): ?>
          <tr><td colspan="3"><div class="empty-state" style="padding:1.5rem">You are not enrolled in any courses yet.</div></td></tr>
        <?php else: ?>
          <?php foreach (array_slice($enrollments, 0, 5) as $e): ?>
          <tr>
            <td>
              <div style="font-weight:600">
                <a href="<?= base_url('participant/enrollments/' . $e['id']) ?>" style="color:var(--text-bright)">
                  <?= e($e['course_title']) ?>
                </a>
              </div>
              <div style="font-size:.78rem;color:var(--muted)"><?= e($e['course_code']) ?></div>
            </td>
            <td style="font-size:.8125rem"><?= format_date($e['start_date']) ?> – <?= format_date($e['end_date']) ?></td>
            <td><?= status_badge($e['status']) ?></td>
          </tr>
          <?php endforeach ?>
        <?php endif ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<style>
@media(max-width:768px){.dashboard-grid{grid-template-columns:1fr!important}}
</style>
<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/participant.php'; ?>
