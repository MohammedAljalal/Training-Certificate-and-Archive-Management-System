<?php
// app/Views/participant/profile.php
$title  = 'My Profile';
$errors = $errors ?? [];
ob_start();
?>
<div class="page-header">
  <div>
    <h2 class="page-title">My Profile</h2>
    <nav class="breadcrumb">
      <a href="<?= base_url('participant/dashboard') ?>">Home</a><span class="breadcrumb-sep">/</span>
      <span>Profile</span>
    </nav>
  </div>
</div>

<!-- Profile info card -->
<div class="card" style="max-width:720px;margin-bottom:1.5rem">
  <div class="card-header">
    <h3 class="card-title">Account Information</h3>
  </div>
  <div class="card-body">
    <div class="detail-grid">
      <div class="detail-item">
        <div class="detail-label">Full Name</div>
        <div class="detail-value" style="font-weight:600"><?= e($participant['full_name']) ?></div>
      </div>
      <div class="detail-item">
        <div class="detail-label">Participant Code</div>
        <div class="detail-value"><code><?= e($participant['participant_code']) ?></code></div>
      </div>
      <div class="detail-item">
        <div class="detail-label">Email Address</div>
        <div class="detail-value"><?= e($participant['email']) ?></div>
      </div>
      <div class="detail-item">
        <div class="detail-label">Phone</div>
        <div class="detail-value"><?= e($participant['phone'] ?: '—') ?></div>
      </div>
      <div class="detail-item">
        <div class="detail-label">Organization</div>
        <div class="detail-value"><?= e($participant['organization'] ?: '—') ?></div>
      </div>
      <div class="detail-item">
        <div class="detail-label">Account Status</div>
        <div class="detail-value">
          <?= $participant['is_active']
            ? '<span class="badge badge-success">Active</span>'
            : '<span class="badge badge-secondary">Inactive</span>' ?>
        </div>
      </div>
      <div class="detail-item">
        <div class="detail-label">Registered On</div>
        <div class="detail-value"><?= format_datetime($participant['created_at']) ?></div>
      </div>
      <div class="detail-item">
        <div class="detail-label">Last Login</div>
        <div class="detail-value"><?= format_datetime($participant['last_login_at']) ?></div>
      </div>
    </div>
  </div>
</div>

<!-- Edit form card -->
<div class="card" style="max-width:720px">
  <div class="card-header">
    <h3 class="card-title">Edit Profile</h3>
  </div>
  <div class="card-body">
    <form method="POST" action="<?= base_url('participant/profile') ?>" novalidate>
      <?= csrf_field() ?>

      <!-- Full Name -->
      <div class="form-group">
        <label class="form-label" for="full_name">Full Name <span class="text-danger">*</span></label>
        <input type="text" id="full_name" name="full_name"
               class="form-control <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>"
               value="<?= e($_POST['full_name'] ?? $participant['full_name']) ?>"
               maxlength="120" required>
        <?php if (!empty($errors['full_name'])): ?>
          <div class="invalid-feedback"><?= e($errors['full_name']) ?></div>
        <?php endif ?>
      </div>

      <!-- Phone -->
      <div class="form-group">
        <label class="form-label" for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone"
               class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
               value="<?= e($_POST['phone'] ?? $participant['phone']) ?>"
               placeholder="+966 5x xxx xxxx" maxlength="20">
        <?php if (!empty($errors['phone'])): ?>
          <div class="invalid-feedback"><?= e($errors['phone']) ?></div>
        <?php endif ?>
      </div>

      <!-- Organization -->
      <div class="form-group">
        <label class="form-label" for="organization">Organization / Institution</label>
        <input type="text" id="organization" name="organization"
               class="form-control <?= isset($errors['organization']) ? 'is-invalid' : '' ?>"
               value="<?= e($_POST['organization'] ?? $participant['organization']) ?>"
               maxlength="150">
        <?php if (!empty($errors['organization'])): ?>
          <div class="invalid-feedback"><?= e($errors['organization']) ?></div>
        <?php endif ?>
      </div>

      <hr style="border-color:var(--border);margin:1.5rem 0">

      <p style="font-size:.8125rem;color:var(--muted);margin-bottom:1rem">
        Leave the password fields blank to keep your current password.
      </p>

      <!-- New Password -->
      <div class="form-group">
        <label class="form-label" for="password">New Password</label>
        <input type="password" id="password" name="password"
               class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
               placeholder="Min. 8 characters" autocomplete="new-password">
        <?php if (!empty($errors['password'])): ?>
          <div class="invalid-feedback"><?= e($errors['password']) ?></div>
        <?php endif ?>
      </div>

      <!-- Confirm Password -->
      <div class="form-group">
        <label class="form-label" for="password_confirm">Confirm New Password</label>
        <input type="password" id="password_confirm" name="password_confirm"
               class="form-control <?= isset($errors['password_confirm']) ? 'is-invalid' : '' ?>"
               placeholder="Repeat new password" autocomplete="new-password">
        <?php if (!empty($errors['password_confirm'])): ?>
          <div class="invalid-feedback"><?= e($errors['password_confirm']) ?></div>
        <?php endif ?>
      </div>

      <div class="d-flex gap-2" style="margin-top:1.5rem">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="<?= base_url('participant/profile') ?>" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/participant.php'; ?>
