<?php
// app/Views/courses/index.php
$title = 'Training Courses';
ob_start();
?>
<div class="page-header">
  <div>
    <h2 class="page-title">Training Courses</h2>
    <nav class="breadcrumb"><a href="<?= base_url('admin/dashboard') ?>">Home</a><span class="breadcrumb-sep">/</span><span>Courses</span></nav>
  </div>
  <a href="<?= base_url('admin/courses/create') ?>" class="btn btn-primary">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    Add Course
  </a>
</div>

<div class="card">
  <div class="card-header">
    <form method="GET" action="" class="search-filter-bar" style="margin:0;flex:1">
      <div class="search-input-wrap">
        <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="search" name="search" value="<?= e($filters['search']) ?>" placeholder="Search courses…">
      </div>
      <select name="status" onchange="this.form.submit()">
        <option value="">All Statuses</option>
        <?php foreach (['upcoming','active','completed','cancelled'] as $s): ?>
          <option value="<?= $s ?>" <?= $filters['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
        <?php endforeach ?>
      </select>
      <button type="submit" class="btn btn-secondary btn-sm">Search</button>
      <?php if ($filters['search'] || $filters['status']): ?>
        <a href="<?= base_url('admin/courses') ?>" class="btn btn-outline btn-sm">Clear</a>
      <?php endif ?>
    </form>
    <span class="text-muted" style="font-size:.8125rem;white-space:nowrap"><?= number_format($paging['total']) ?> results</span>
  </div>

  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Course</th>
          <th>Code</th>
          <th>Start Date</th>
          <th>End Date</th>
          <th>Status</th>
          <th class="text-right">Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($courses)): ?>
        <tr>
          <td colspan="6">
            <div class="empty-state">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
              <h3>No courses found</h3>
              <p>Get started by creating your first training course.</p>
              <a href="<?= base_url('admin/courses/create') ?>" class="btn btn-primary btn-sm">Add Course</a>
            </div>
          </td>
        </tr>
      <?php else: ?>
        <?php foreach ($courses as $c): ?>
        <tr>
          <td>
            <a href="<?= base_url('admin/courses/' . $c['id']) ?>" style="font-weight:500;color:var(--primary)"><?= e($c['title']) ?></a>
            <?php if ($c['description']): ?>
              <div style="font-size:.78rem;color:var(--muted);max-width:280px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= e($c['description']) ?></div>
            <?php endif ?>
          </td>
          <td><code style="font-size:.8rem;background:var(--bg);padding:.15rem .4rem;border-radius:4px"><?= e($c['course_code']) ?></code></td>
          <td style="font-size:.8125rem"><?= format_date($c['start_date']) ?></td>
          <td style="font-size:.8125rem"><?= format_date($c['end_date']) ?></td>
          <td><?= status_badge($c['status']) ?></td>
          <td class="actions text-right">
            <a href="<?= base_url('admin/courses/' . $c['id']) ?>" class="btn btn-outline btn-sm" title="View">View</a>
            <a href="<?= base_url('admin/courses/' . $c['id'] . '/edit') ?>" class="btn btn-outline btn-sm" title="Edit">Edit</a>
            <form method="POST" action="<?= base_url('admin/courses/' . $c['id'] . '/delete') ?>" style="display:inline">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-danger btn-sm"
                data-confirm="Delete course '<?= e($c['title']) ?>'? This cannot be undone.">Delete</button>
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
      Showing <?= ($paging['offset']+1) ?>–<?= min($paging['offset']+count($courses), $paging['total']) ?> of <?= $paging['total'] ?>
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
