<?php
// app/Views/participants/edit.php
$title = 'Edit Participant';
ob_start();
?>
<div class="page-header">
  <div>
    <h2 class="page-title">Edit Participant</h2>
    <nav class="breadcrumb">
      <a href="<?= base_url('admin/dashboard') ?>">Home</a><span class="breadcrumb-sep">/</span>
      <a href="<?= base_url('admin/participants') ?>">Participants</a><span class="breadcrumb-sep">/</span>
      <a href="<?= base_url('admin/participants/' . $participant['id']) ?>"><?= e($participant['full_name']) ?></a><span class="breadcrumb-sep">/</span>
      <span>Edit</span>
    </nav>
  </div>
</div>

<div class="card" style="max-width:720px">
  <div class="card-header"><h3 class="card-title">Edit Participant Profile</h3></div>
  <div class="card-body">
    <form method="POST" action="<?= base_url('admin/participants/' . $participant['id']) ?>" novalidate>
      <?= csrf_field() ?>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
        <div class="form-group" style="grid-column:1/-1">
          <label class="form-label" for="full_name">Full Name <span class="required">*</span></label>
          <input type="text" id="full_name" name="full_name"
                 class="form-control <?= !empty($errors['full_name']??'') ? 'is-invalid':'' ?>"
                 value="<?= e($participant['full_name']) ?>" required>
          <?php if (!empty($errors['full_name']??'')): ?><div class="form-error"><?= e($errors['full_name']) ?></div><?php endif ?>
        </div>

        <div class="form-group">
          <label class="form-label" for="email">Email Address <span class="required">*</span></label>
          <input type="email" id="email" name="email"
                 class="form-control <?= !empty($errors['email']??'') ? 'is-invalid':'' ?>"
                 value="<?= e($participant['email']) ?>" required>
          <?php if (!empty($errors['email']??'')): ?><div class="form-error"><?= e($errors['email']) ?></div><?php endif ?>
        </div>

        <div class="form-group">
          <label class="form-label" for="password">Change Password</label>
          <input type="password" id="password" name="password"
                 class="form-control <?= !empty($errors['password']??'') ? 'is-invalid':'' ?>"
                 placeholder="Leave blank to keep unchanged">
          <?php if (!empty($errors['password']??'')): ?><div class="form-error"><?= e($errors['password']) ?></div><?php endif ?>
          <div class="form-hint">Leave blank if you do not want to change password.</div>
        </div>

        <div class="form-group">
          <label class="form-label" for="phone">Phone Number</label>
          <input type="tel" id="phone" name="phone" class="form-control"
                 value="<?= e($participant['phone'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="organization">Organization / Institution</label>
          <input type="text" id="organization" name="organization" class="form-control"
                 value="<?= e($participant['organization'] ?? '') ?>">
        </div>

        <div class="form-group" style="grid-column:1/-1">
          <label class="form-label" style="display:flex;align-items:center;gap:.5rem;cursor:pointer">
            <input type="checkbox" name="is_active" value="1" <?= $participant['is_active'] ? 'checked':'' ?>>
            <span>Active Account (user can log in to view and download certificates)</span>
          </label>
        </div>
      </div>

      <div style="display:flex;gap:.75rem;margin-top:.75rem">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="<?= base_url('admin/participants/' . $participant['id']) ?>" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/admin.php'; ?>
