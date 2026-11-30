<?php
// app/Views/certificates/archive.php
$title = 'Certificate Archive';
ob_start();
?>
<div class="page-header">
  <div>
    <h2 class="page-title">Certificate Archive</h2>
    <nav class="breadcrumb">
      <a href="<?= base_url('admin/dashboard') ?>">Home</a><span class="breadcrumb-sep">/</span>
      <a href="<?= base_url('admin/certificates') ?>">Certificates</a><span class="breadcrumb-sep">/</span>
      <span>Archive</span>
    </nav>
  </div>
  <a href="<?= base_url('admin/certificates') ?>" class="btn btn-primary">
    Active Certificates
  </a>
</div>

<div class="alert alert-info">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
  <div>
    <strong>Historical Integrity Protected:</strong> Archived certificates retain full historical traceability and cannot be deleted. They remain distinct from revocation status and can be restored at any time.
  </div>
</div>

<div class="card">
  <div class="card-header">
    <form method="GET" action="" class="search-filter-bar" style="margin:0;flex:1">
      <div class="search-input-wrap">
        <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="search" name="search" value="<?= e($filters['search']) ?>" placeholder="Search archived certificates…">
      </div>
      <select name="status" onchange="this.form.submit()">
        <option value="">All Statuses</option>
        <option value="valid" <?= $filters['status'] === 'valid' ? 'selected' : '' ?>>Valid</option>
        <option value="revoked" <?= $filters['status'] === 'revoked' ? 'selected' : '' ?>>Revoked</option>
      </select>
      <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
      <?php if ($filters['search'] || $filters['status']): ?>
        <a href="<?= base_url('admin/certificates/archive') ?>" class="btn btn-outline btn-sm">Clear</a>
      <?php endif ?>
    </form>
    <span class="text-muted" style="font-size:.8125rem;white-space:nowrap"><?= number_format($paging['total']) ?> archived certificates</span>
  </div>

  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Certificate #</th>
          <th>Participant</th>
          <th>Course</th>
          <th>Issued Date</th>
          <th>Archived Date</th>
          <th>Validity</th>
          <th class="text-right">Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($certificates)): ?>
        <tr>
          <td colspan="7">
            <div class="empty-state">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="21 8 21 21 3 21 3 8"/><rect x="1" y="3" width="22" height="5"/><line x1="10" y1="12" x2="14" y2="12"/></svg>
              <h3>No archived certificates</h3>
              <p>Certificates moved to the archive will appear here.</p>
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
          <td style="font-size:.8125rem"><?= format_date($cert['issued_at']) ?></td>
          <td style="font-size:.8125rem"><?= format_datetime($cert['archived_at']) ?></td>
          <td><?= status_badge($cert['status']) ?></td>
          <td class="actions text-right">
            <a href="<?= base_url('admin/certificates/' . $cert['id']) ?>" class="btn btn-outline btn-sm">View</a>
            <form method="POST" action="<?= base_url('admin/certificates/' . $cert['id'] . '/unarchive') ?>" style="display:inline">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-secondary btn-sm">Restore</button>
            </form>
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
        <a href="?page=<?= $p ?><?= $q ?>" class="<?= $p==$paging['currentPage'] ? 'active' : '' ?>"><?= $p ?></a>
      <?php endfor ?>
      <a href="?page=<?= min($paging['totalPages'],$paging['currentPage']+1) ?><?= $q ?>" class="<?= $paging['currentPage']==$paging['totalPages'] ? 'disabled' : '' ?>">›</a>
    </nav>
  </div>
  <?php endif ?>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/admin.php'; ?>
