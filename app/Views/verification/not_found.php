<?php
// app/Views/verification/not_found.php
$title = 'Certificate Not Found';
ob_start();
?>
<div style="max-width:540px;margin:2rem auto;text-align:center">
  <div style="width:64px;height:64px;border-radius:50%;background:rgba(248, 113, 113, 0.15);border:1px solid rgba(248, 113, 113, 0.3);display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;color:var(--danger)">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="32" height="32"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
  </div>
  <h2 style="font-size:1.5rem;color:var(--text-bright);margin-bottom:.5rem">Certificate Not Found</h2>
  <p class="text-muted" style="margin-bottom:1.5rem">
    No certificate was found with the identifier "<strong><?= e($certNumber) ?></strong>".
    This record does not exist or may have been entered incorrectly.
  </p>
  <a href="<?= base_url('verify') ?>" class="btn btn-primary">Try Another Search</a>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/public.php'; ?>
