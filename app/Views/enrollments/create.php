<?php
// app/Views/enrollments/create.php
$title = 'Create Enrollment';
ob_start();
?>
<div class="page-header">
  <div>
    <h2 class="page-title">Register Participant into Course</h2>
    <nav class="breadcrumb">
      <a href="<?= base_url('admin/dashboard') ?>">Home</a><span class="breadcrumb-sep">/</span>
      <a href="<?= base_url('admin/enrollments') ?>">Enrollments</a><span class="breadcrumb-sep">/</span>
      <span>Create</span>
    </nav>
  </div>
</div>

<div class="card" style="max-width:720px">
  <div class="card-header"><h3 class="card-title">Enrollment Information</h3></div>
  <div class="card-body">
    <form method="POST" action="<?= base_url('admin/enrollments') ?>" novalidate>
      <?= csrf_field() ?>

      <div class="form-group">
        <label class="form-label" for="participant_id">Select Participant <span class="required">*</span></label>
        <select id="participant_id" name="participant_id" class="form-control" required>
          <option value="">-- Choose Participant --</option>
          <?php foreach ($participants as $p): ?>
            <option value="<?= $p['id'] ?>">
              <?= e($p['full_name']) ?> (<?= e($p['participant_code']) ?>) — <?= e($p['email']) ?>
            </option>
          <?php endforeach ?>
        </select>
        <div class="form-hint">A participant can only be enrolled once in a given course.</div>
      </div>

      <div class="form-group">
        <label class="form-label" for="course_id">Select Training Course <span class="required">*</span></label>
        <select id="course_id" name="course_id" class="form-control" required>
          <option value="">-- Choose Course --</option>
          <?php foreach ($courses as $c): ?>
            <option value="<?= $c['id'] ?>">
              <?= e($c['course_code']) ?> — <?= e($c['title']) ?> (<?= ucfirst($c['status']) ?>)
            </option>
          <?php endforeach ?>
        </select>
      </div>

      <div style="display:flex;gap:.75rem;margin-top:1.5rem">
        <button type="submit" class="btn btn-primary">Enroll Participant</button>
        <a href="<?= base_url('admin/enrollments') ?>" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/admin.php'; ?>
