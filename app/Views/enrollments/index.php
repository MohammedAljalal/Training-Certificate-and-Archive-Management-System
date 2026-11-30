<?php
// app/Views/enrollments/index.php
$title = 'Enrollments';
ob_start();
?>
<div class="page-header">
  <div>
    <h2 class="page-title">Course Enrollments</h2>
    <nav class="breadcrumb">
      <a href="<?= base_url('admin/dashboard') ?>">Home</a><span class="breadcrumb-sep">/</span>
      <span>Enrollments</span>
    </nav>
  </div>
  <a href="<?= base_url('admin/enrollments/create') ?>" class="btn btn-primary">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    New Enrollment
  </a>
</div>

<div class="card">
  <div class="card-header">
    <form method="GET" action="" class="search-filter-bar" style="margin:0;flex:1">
      <div class="search-input-wrap">
        <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="search" name="search" value="<?= e($filters['search']) ?>" placeholder="Search participant or course…">
      </div>
      <select name="status" onchange="this.form.submit()">
        <option value="">All Statuses</option>
        <?php foreach (['registered','in_progress','completed','cancelled'] as $s): ?>
          <option value="<?= $s ?>" <?= $filters['status'] === $s ? 'selected' : '' ?>><?= ucwords(str_replace('_',' ',$s)) ?></option>
        <?php endforeach ?>
      </select>
      <select name="course_id" onchange="this.form.submit()">
        <option value="">All Courses</option>
        <?php foreach ($courses as $c): ?>
          <option value="<?= $c['id'] ?>" <?= ($filters['course_id'] == $c['id']) ? 'selected' : '' ?>><?= e($c['course_code']) ?> - <?= e($c['title']) ?></option>
        <?php endforeach ?>
      </select>
      <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
      <?php if ($filters['search'] || $filters['status'] || $filters['course_id']): ?>
        <a href="<?= base_url('admin/enrollments') ?>" class="btn btn-outline btn-sm">Clear</a>
      <?php endif ?>
    </form>
    <span class="text-muted" style="font-size:.8125rem;white-space:nowrap"><?= number_format($paging['total']) ?> enrollments</span>
  </div>

  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Participant</th>
          <th>Course</th>
          <th>Status</th>
          <th>Enrolled Date</th>
          <th>Completed Date</th>
          <th>Certificate</th>
          <th class="text-right">Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($enrollments)): ?>
        <tr>
          <td colspan="7">
            <div class="empty-state">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
              <h3>No enrollments found</h3>
              <p>Enroll registered participants into training courses.</p>
              <a href="<?= base_url('admin/enrollments/create') ?>" class="btn btn-primary btn-sm">Create Enrollment</a>
            </div>
          </td>
        </tr>
      <?php else: ?>
        <?php foreach ($enrollments as $e): ?>
        <tr>
          <td>
            <div style="font-weight:600;color:var(--primary)"><?= e($e['full_name']) ?></div>
            <div style="font-size:.78rem;color:var(--muted)"><code><?= e($e['participant_code']) ?></code></div>
          </td>
          <td>
            <div style="font-weight:500"><?= e($e['course_title']) ?></div>
            <div style="font-size:.78rem;color:var(--muted)"><?= e($e['course_code']) ?></div>
          </td>
          <td><?= status_badge($e['status']) ?></td>
          <td style="font-size:.8125rem"><?= format_date($e['enrolled_at']) ?></td>
          <td style="font-size:.8125rem"><?= format_date($e['completed_at']) ?></td>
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
            <a href="<?= base_url('admin/enrollments/' . $e['id']) ?>" class="btn btn-outline btn-sm">Manage</a>
          </td>
        </tr>
        <?php endforeach ?>
      <?php endif ?>
      </tbody>
    </table>
  </div>

  <?php if ($paging['totalPages'] > 1): ?>
  <div class="card-footer" style="display:flex;align-items:center;justify-content:space-between">
    <span style="font-size:.8125rem;color:var(--muted)">
      Showing <?= ($paging['offset']+1) ?>–<?= min($paging['offset']+count($enrollments), $paging['total']) ?> of <?= $paging['total'] ?>
    </span>
    <nav class="pagination">
      <?php
      $q = http_build_query(array_filter(['search'=>$filters['search'],'status'=>$filters['status'],'course_id'=>$filters['course_id']]));
      $q = $q ? "&$q" : '';
      ?>
      <a href="?page=<?= max(1,$paging['currentPage']-1) ?><?= $q ?>" class="<?= $paging['currentPage']<=1 ? 'disabled' : '' ?>">‹</a>
      <?php for ($p=1; $p<=$paging['totalPages']; $p++): ?>
        <?php if ($p==1 || $p==$paging['totalPages'] || abs($p-$paging['currentPage'])<=1): ?>
          <a href="?page=<?= $p ?><?= $q ?>" class="<?= $p==$paging['currentPage'] ? 'active' : '' ?>"><?= $p ?></a>
        <?php elseif (abs($p-$paging['currentPage'])==2): ?>
          <span>…</span>
        <?php endif ?>
      <?php endfor ?>
      <a href="?page=<?= min($paging['totalPages'],$paging['currentPage']+1) ?><?= $q ?>" class="<?= $paging['currentPage']==$paging['totalPages'] ? 'disabled' : '' ?>">›</a>
    </nav>
  </div>
  <?php endif ?>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/admin.php'; ?>
