<?php
// app/Views/participants/index.php
$title = 'Participants';
ob_start();
?>
<div class="page-header">
  <div>
    <h2 class="page-title">Participants Management</h2>
    <nav class="breadcrumb">
      <a href="<?= base_url('admin/dashboard') ?>">Home</a><span class="breadcrumb-sep">/</span>
      <span>Participants</span>
    </nav>
  </div>
  <a href="<?= base_url('admin/participants/create') ?>" class="btn btn-primary">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    Register Participant
  </a>
</div>

<div class="card">
  <div class="card-header">
    <form method="GET" action="" class="search-filter-bar" style="margin:0;flex:1">
      <div class="search-input-wrap">
        <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="search" name="search" value="<?= e($filters['search']) ?>" placeholder="Search by name, email, code…">
      </div>
      <select name="status" onchange="this.form.submit()">
        <option value="">All Statuses</option>
        <option value="active" <?= $filters['status'] === 'active' ? 'selected' : '' ?>>Active</option>
        <option value="inactive" <?= $filters['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
      </select>
      <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
      <?php if ($filters['search'] || $filters['status']): ?>
        <a href="<?= base_url('admin/participants') ?>" class="btn btn-outline btn-sm">Clear</a>
      <?php endif ?>
    </form>
    <span class="text-muted" style="font-size:.8125rem;white-space:nowrap"><?= number_format($paging['total']) ?> participants</span>
  </div>

  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Participant</th>
          <th>Code</th>
          <th>Organization</th>
          <th>Phone</th>
          <th>Account</th>
          <th>Registered</th>
          <th class="text-right">Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($participants)): ?>
        <tr>
          <td colspan="7">
            <div class="empty-state">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
              <h3>No participants found</h3>
              <p>Register training course participants to track their enrollments.</p>
              <a href="<?= base_url('admin/participants/create') ?>" class="btn btn-primary btn-sm">Register Participant</a>
            </div>
          </td>
        </tr>
      <?php else: ?>
        <?php foreach ($participants as $p): ?>
        <tr>
          <td>
            <a href="<?= base_url('admin/participants/' . $p['id']) ?>" style="font-weight:600;color:var(--primary)"><?= e($p['full_name']) ?></a>
            <div style="font-size:.78rem;color:var(--muted)"><?= e($p['email']) ?></div>
          </td>
          <td><code style="font-size:.8rem;background:var(--bg);padding:.15rem .4rem;border-radius:4px"><?= e($p['participant_code']) ?></code></td>
          <td style="font-size:.8125rem"><?= e($p['organization'] ?: '—') ?></td>
          <td style="font-size:.8125rem"><?= e($p['phone'] ?: '—') ?></td>
          <td>
            <?= $p['is_active'] ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-secondary">Inactive</span>' ?>
          </td>
          <td style="font-size:.8125rem"><?= format_date($p['created_at']) ?></td>
          <td class="actions text-right">
            <a href="<?= base_url('admin/participants/' . $p['id']) ?>" class="btn btn-outline btn-sm">View</a>
            <a href="<?= base_url('admin/participants/' . $p['id'] . '/edit') ?>" class="btn btn-outline btn-sm">Edit</a>
            <form method="POST" action="<?= base_url('admin/participants/' . $p['id'] . '/archive') ?>" style="display:inline">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-danger btn-sm"
                data-confirm="Archive participant '<?= e($p['full_name']) ?>'? Historical enrollments and certificates will be preserved.">Archive</button>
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
      Showing <?= ($paging['offset']+1) ?>–<?= min($paging['offset']+count($participants), $paging['total']) ?> of <?= $paging['total'] ?>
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
