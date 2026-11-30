<?php
// app/Views/participants/create.php
$title = 'Register Participant';
ob_start();
?>
<div class="page-header">
  <div>
    <h2 class="page-title">Register Participant</h2>
    <nav class="breadcrumb">
      <a href="<?= base_url('admin/dashboard') ?>">Home</a><span class="breadcrumb-sep">/</span>
      <a href="<?= base_url('admin/participants') ?>">Participants</a><span class="breadcrumb-sep">/</span>
      <span>Register</span>
    </nav>
  </div>
</div>

<div class="card" style="max-width:720px">
  <div class="card-header"><h3 class="card-title">Participant Account &amp; Profile Details</h3></div>
  <div class="card-body">
    <form method="POST" action="<?= base_url('admin/participants') ?>" novalidate>
      <?= csrf_field() ?>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
        <div class="form-group" style="grid-column:1/-1">
          <label class="form-label" for="full_name">Full Name <span class="required">*</span></label>
          <input type="text" id="full_name" name="full_name"
                 class="form-control <?= !empty($errors['full_name']??'') ? 'is-invalid':'' ?>"
                 value="<?= e($old['full_name']??'') ?>" placeholder="e.g. Abdullah Al-Ghamdi" required>
          <?php if (!empty($errors['full_name']??'')): ?><div class="form-error"><?= e($errors['full_name']) ?></div><?php endif ?>
        </div>

        <div class="form-group">
          <label class="form-label" for="email">Email Address <span class="required">*</span></label>
          <input type="email" id="email" name="email"
                 class="form-control <?= !empty($errors['email']??'') ? 'is-invalid':'' ?>"
                 value="<?= e($old['email']??'') ?>" placeholder="e.g. user@example.com" required>
          <?php if (!empty($errors['email']??'')): ?><div class="form-error"><?= e($errors['email']) ?></div><?php endif ?>
          <div class="form-hint">Used by the participant to log in.</div>
        </div>

        <div class="form-group">
          <label class="form-label" for="password">Initial Password <span class="required">*</span></label>
          <input type="password" id="password" name="password"
                 class="form-control <?= !empty($errors['password']??'') ? 'is-invalid':'' ?>"
                 placeholder="Min. 8 characters" required>
          <?php if (!empty($errors['password']??'')): ?><div class="form-error"><?= e($errors['password']) ?></div><?php endif ?>
          <div class="form-hint">Minimum 8 characters.</div>
        </div>

        <div class="form-group">
          <label class="form-label" for="phone">Phone Number</label>
          <input type="tel" id="phone" name="phone" class="form-control"
                 value="<?= e($old['phone']??'') ?>" placeholder="e.g. +966-50-123-4567">
        </div>

        <div class="form-group">
          <label class="form-label" for="organization">Organization / Institution</label>
          <input type="text" id="organization" name="organization" class="form-control"
                 value="<?= e($old['organization']??'') ?>" placeholder="e.g. University of Tabuk">
        </div>
      </div>

      <div style="display:flex;gap:.75rem;margin-top:.75rem">
        <button type="submit" class="btn btn-primary">Register Participant</button>
        <a href="<?= base_url('admin/participants') ?>" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/admin.php'; ?>
