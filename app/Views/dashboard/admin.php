<?php
// app/Views/dashboard/admin.php
$title = 'Dashboard';
ob_start();
?>
<div class="page-header">
  <div>
    <h2 class="page-title">Overview</h2>
    <p class="text-muted" style="font-size:.875rem;margin-top:.25rem">Welcome back, <?= e(auth_user()['full_name']) ?></p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('admin/courses/create') ?>" class="btn btn-primary btn-sm">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      New Course
    </a>
    <a href="<?= base_url('admin/participants/create') ?>" class="btn btn-outline btn-sm">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      New Participant
    </a>
  </div>
</div>

<!-- Stats -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon icon-primary">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
    </div>
    <div>
      <div class="stat-value"><?= number_format($stats['total_courses']) ?></div>
      <div class="stat-label">Total Courses</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon icon-secondary">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
    </div>
    <div>
      <div class="stat-value"><?= number_format($stats['total_participants']) ?></div>
      <div class="stat-label">Participants</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon icon-info">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
    </div>
    <div>
      <div class="stat-value"><?= number_format($stats['total_enrollments']) ?></div>
      <div class="stat-label">Enrollments</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon icon-success">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
    </div>
    <div>
      <div class="stat-value"><?= number_format($stats['completed_enrollments']) ?></div>
      <div class="stat-label">Completed</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon icon-warning">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
    </div>
    <div>
      <div class="stat-value"><?= number_format($stats['certificates_issued']) ?></div>
      <div class="stat-label">Certificates</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon icon-danger">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="21 8 21 21 3 21 3 8"/><rect x="1" y="3" width="22" height="5"/><line x1="10" y1="12" x2="14" y2="12"/></svg>
    </div>
    <div>
      <div class="stat-value"><?= number_format($stats['archived_certificates']) ?></div>
      <div class="stat-label">Archived</div>
    </div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;margin-bottom:1.5rem" class="dashboard-grid">

  <!-- Recent courses -->
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Recent Courses</h3>
      <a href="<?= base_url('admin/courses') ?>" class="btn btn-outline btn-sm">View All</a>
    </div>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Course</th><th>Status</th><th>End Date</th></tr></thead>
        <tbody>
        <?php if (empty($recentCourses)): ?>
          <tr><td colspan="3"><div class="empty-state" style="padding:1.5rem">No courses yet.</div></td></tr>
        <?php else: ?>
          <?php foreach ($recentCourses as $c): ?>
          <tr>
            <td>
              <a href="<?= base_url('admin/courses/' . $c['id']) ?>" style="font-weight:500;color:var(--primary)"><?= e($c['title']) ?></a>
              <div style="font-size:.78rem;color:var(--muted)"><?= e($c['course_code']) ?></div>
            </td>
            <td><?= status_badge($c['status']) ?></td>
            <td style="font-size:.8125rem;color:var(--muted)"><?= format_date($c['end_date']) ?></td>
          </tr>
          <?php endforeach ?>
        <?php endif ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Enrollment status summary -->
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Enrollment Status</h3>
      <a href="<?= base_url('admin/enrollments') ?>" class="btn btn-outline btn-sm">View All</a>
    </div>
    <div class="card-body">
      <?php
      $statusList = [
        'registered'  => ['label' => 'Registered',  'cls' => 'badge-info'],
        'in_progress' => ['label' => 'In Progress',  'cls' => 'badge-warning'],
        'completed'   => ['label' => 'Completed',    'cls' => 'badge-success'],
        'cancelled'   => ['label' => 'Cancelled',    'cls' => 'badge-danger'],
      ];
      $total = max(1, array_sum($enrollmentStatuses));
      foreach ($statusList as $key => $meta):
        $cnt = $enrollmentStatuses[$key] ?? 0;
        $pct = round($cnt / $total * 100);
      ?>
      <div style="margin-bottom:1rem">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.35rem">
          <span class="badge <?= $meta['cls'] ?>"><?= $meta['label'] ?></span>
          <span style="font-size:.875rem;font-weight:600"><?= $cnt ?></span>
        </div>
        <div style="background:var(--border);border-radius:4px;height:6px;overflow:hidden">
          <div style="background:var(--secondary);height:100%;width:<?= $pct ?>%;border-radius:4px;transition:width .4s"></div>
        </div>
      </div>
      <?php endforeach ?>
    </div>
  </div>
</div>

<!-- Recent activity -->
<div class="card">
  <div class="card-header">
    <h3 class="card-title">Recent Activity</h3>
    <a href="<?= base_url('admin/logs') ?>" class="btn btn-outline btn-sm">View All Logs</a>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Action</th><th>User</th><th>Description</th><th>Time</th></tr></thead>
      <tbody>
      <?php if (empty($recentLogs)): ?>
        <tr><td colspan="4"><div class="empty-state" style="padding:1.5rem">No activity yet.</div></td></tr>
      <?php else: ?>
        <?php foreach ($recentLogs as $log): ?>
        <tr>
          <td><span class="badge badge-info"><?= e(str_replace('_',' ', $log['action'])) ?></span></td>
          <td style="font-size:.8125rem"><?= e($log['full_name'] ?? 'System') ?></td>
          <td style="font-size:.8125rem;color:var(--muted)"><?= e($log['description']) ?></td>
          <td style="font-size:.78rem;color:var(--muted);white-space:nowrap"><?= format_datetime($log['created_at']) ?></td>
        </tr>
        <?php endforeach ?>
      <?php endif ?>
      </tbody>
    </table>
  </div>
</div>

<style>
@media(max-width:768px){.dashboard-grid{grid-template-columns:1fr!important}}
</style>
<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/admin.php'; ?>
