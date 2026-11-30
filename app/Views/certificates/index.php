<?php
// app/Views/certificates/index.php
$title = 'Certificates';
ob_start();
?>
<div class="page-header">
  <div>
    <h2 class="page-title">Issued Certificates</h2>
    <nav class="breadcrumb">
      <a href="<?= base_url('admin/dashboard') ?>">Home</a><span class="breadcrumb-sep">/</span>
      <span>Certificates</span>
    </nav>
  </div>
  <a href="<?= base_url('admin/certificates/archive') ?>" class="btn btn-outline">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><polyline points="21 8 21 21 3 21 3 8"/><rect x="1" y="3" width="22" height="5"/><line x1="10" y1="12" x2="14" y2="12"/></svg>
    View Archive
  </a>
</div>

<div class="card">
  <div class="card-header">
    <form method="GET" action="" class="search-filter-bar" style="margin:0;flex:1">
      <div class="search-input-wrap">
        <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="search" name="search" value="<?= e($filters['search']) ?>" placeholder="Search certificate #, participant, course…">
      </div>
      <select name="status" onchange="this.form.submit()">
        <option value="">All Statuses</option>
        <option value="valid" <?= $filters['status'] === 'valid' ? 'selected' : '' ?>>Valid</option>
        <option value="revoked" <?= $filters['status'] === 'revoked' ? 'selected' : '' ?>>Revoked</option>
      </select>
      <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
      <?php if ($filters['search'] || $filters['status']): ?>
        <a href="<?= base_url('admin/certificates') ?>" class="btn btn-outline btn-sm">Clear</a>
      <?php endif ?>
    </form>
    <span class="text-muted" style="font-size:.8125rem;white-space:nowrap"><?= number_format($paging['total']) ?> certificates</span>
  </div>

  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Certificate #</th>
          <th>Participant</th>
          <th>Course</th>
          <th>Completion Date</th>
          <th>Issued Date</th>
          <th>Status</th>
          <th class="text-right">Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($certificates)): ?>
        <tr>
          <td colspan="7">
            <div class="empty-state">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
              <h3>No certificates found</h3>
              <p>Certificates are issued when participant enrollments are marked completed.</p>
              <a href="<?= base_url('admin/enrollments') ?>" class="btn btn-primary btn-sm">View Enrollments</a>
            </div>
          </td>
        </tr>
      <?php else: ?>
        <?php foreach ($certificates as $cert): ?>
        <tr>
          <td>
            <a href="<?= base_url('admin/certificates/' . $cert['id']) ?>" style="font-weight:700;font-family:monospace;color:var(--primary)">
              <?= e($cert['certificate_number']) ?>
            </a>
          </td>
          <td>
            <div style="font-weight:600"><?= e($cert['full_name']) ?></div>
            <div style="font-size:.78rem;color:var(--muted)"><code><?= e($cert['participant_code']) ?></code></div>
          </td>
          <td>
            <div style="font-weight:500"><?= e($cert['course_title']) ?></div>
            <div style="font-size:.78rem;color:var(--muted)"><?= e($cert['course_code']) ?></div>
          </td>
          <td style="font-size:.8125rem"><?= format_date($cert['completion_date']) ?></td>
          <td style="font-size:.8125rem"><?= format_date($cert['issued_at']) ?></td>
          <td><?= status_badge($cert['status']) ?></td>
          <td class="actions text-right">
            <a href="<?= base_url('admin/certificates/' . $cert['id']) ?>" class="btn btn-outline btn-sm">View</a>
            <a href="<?= base_url('admin/certificates/' . $cert['id'] . '/download') ?>" class="btn btn-secondary btn-sm">Download PDF</a>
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
      Showing <?= ($paging['offset']+1) ?>–<?= min($paging['offset']+count($certificates), $paging['total']) ?> of <?= $paging['total'] ?>
    </span>
    <nav class="pagination">
      <?php
      $q = http_build_query(array_filter(['search'=>$filters['search'],'status'=>$filters['status']]));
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
