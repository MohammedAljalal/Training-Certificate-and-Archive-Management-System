<?php
// app/Views/dashboard/logs.php
$title = 'Activity Logs';
ob_start();
?>
<div class="page-header">
  <div>
    <h2 class="page-title">System Activity Logs</h2>
    <nav class="breadcrumb">
      <a href="<?= base_url('admin/dashboard') ?>">Home</a><span class="breadcrumb-sep">/</span>
      <span>Activity Logs</span>
    </nav>
  </div>
</div>

<div class="card">
  <div class="card-header d-flex justify-between align-center">
    <h3 class="card-title">Audit Trail</h3>
    <span class="text-muted" style="font-size:.8125rem"><?= number_format($paging['total']) ?> logged actions</span>
  </div>

  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Timestamp</th>
          <th>Action</th>
          <th>User</th>
          <th>Entity</th>
          <th>Description</th>
          <th>IP Address</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($logs)): ?>
        <tr><td colspan="6"><div class="empty-state" style="padding:2rem">No activity logged yet.</div></td></tr>
      <?php else: ?>
        <?php foreach ($logs as $log): ?>
        <tr>
          <td style="font-size:.8125rem;white-space:nowrap;color:var(--muted)"><?= format_datetime($log['created_at']) ?></td>
          <td><span class="badge badge-info"><?= e(strtoupper($log['action'])) ?></span></td>
          <td style="font-size:.875rem;font-weight:500"><?= e($log['full_name'] ?? 'System') ?></td>
          <td style="font-size:.8125rem"><?= e($log['entity_type'] ?: '—') ?> #<?= e($log['entity_id'] ?: '—') ?></td>
          <td style="font-size:.875rem"><?= e($log['description']) ?></td>
          <td style="font-size:.78rem;font-family:monospace;color:var(--muted)"><?= e($log['ip_address'] ?: '—') ?></td>
        </tr>
        <?php endforeach ?>
      <?php endif ?>
      </tbody>
    </table>
  </div>

  <?php if ($paging['totalPages'] > 1): ?>
  <div class="card-footer d-flex justify-between align-center">
    <span style="font-size:.8125rem;color:var(--muted)">
      Showing <?= ($paging['offset']+1) ?>–<?= min($paging['offset']+count($logs), $paging['total']) ?> of <?= $paging['total'] ?>
    </span>
    <nav class="pagination">
      <a href="?page=<?= max(1,$paging['currentPage']-1) ?>" class="<?= $paging['currentPage']<=1 ? 'disabled' : '' ?>">‹</a>
      <?php for ($p=1; $p<=$paging['totalPages']; $p++): ?>
        <a href="?page=<?= $p ?>" class="<?= $p==$paging['currentPage'] ? 'active' : '' ?>"><?= $p ?></a>
      <?php endfor ?>
      <a href="?page=<?= min($paging['totalPages'],$paging['currentPage']+1) ?>" class="<?= $paging['currentPage']==$paging['totalPages'] ? 'disabled' : '' ?>">›</a>
    </nav>
  </div>
  <?php endif ?>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/admin.php'; ?>
