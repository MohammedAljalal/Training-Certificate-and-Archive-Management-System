<?php
// app/Views/courses/edit.php
$title = 'Edit Course';
ob_start();
?>
<div class="page-header">
  <div>
    <h2 class="page-title">Edit Course</h2>
    <nav class="breadcrumb">
      <a href="<?= base_url('admin/dashboard') ?>">Home</a><span class="breadcrumb-sep">/</span>
      <a href="<?= base_url('admin/courses') ?>">Courses</a><span class="breadcrumb-sep">/</span>
      <a href="<?= base_url('admin/courses/'.$course['id']) ?>"><?= e($course['title']) ?></a><span class="breadcrumb-sep">/</span>
      <span>Edit</span>
    </nav>
  </div>
</div>

<div class="card" style="max-width:720px">
  <div class="card-header"><h3 class="card-title">Edit Course Information</h3></div>
  <div class="card-body">
    <form method="POST" action="<?= base_url('admin/courses/'.$course['id']) ?>" novalidate>
      <?= csrf_field() ?>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
        <div class="form-group" style="grid-column:1/-1">
          <label class="form-label" for="title">Course Title <span class="required">*</span></label>
          <input type="text" id="title" name="title" class="form-control <?= !empty($errors['title']??'') ? 'is-invalid':'' ?>"
                 value="<?= e($course['title']) ?>" required>
          <?php if (!empty($errors['title']??'')): ?><div class="form-error"><?= e($errors['title']) ?></div><?php endif ?>
        </div>

        <div class="form-group">
          <label class="form-label" for="course_code">Course Code <span class="required">*</span></label>
          <input type="text" id="course_code" name="course_code" class="form-control <?= !empty($errors['course_code']??'') ? 'is-invalid':'' ?>"
                 value="<?= e($course['course_code']) ?>" required>
          <?php if (!empty($errors['course_code']??'')): ?><div class="form-error"><?= e($errors['course_code']) ?></div><?php endif ?>
        </div>

        <div class="form-group">
          <label class="form-label" for="status">Status</label>
          <select id="status" name="status" class="form-control">
            <?php foreach (['upcoming','active','completed','cancelled'] as $s): ?>
              <option value="<?= $s ?>" <?= $course['status']===$s ? 'selected':'' ?>><?= ucfirst($s) ?></option>
            <?php endforeach ?>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="start_date">Start Date <span class="required">*</span></label>
          <input type="date" id="start_date" name="start_date" class="form-control <?= !empty($errors['start_date']??'') ? 'is-invalid':'' ?>"
                 value="<?= e($course['start_date']) ?>" required>
          <?php if (!empty($errors['start_date']??'')): ?><div class="form-error"><?= e($errors['start_date']) ?></div><?php endif ?>
        </div>

        <div class="form-group">
          <label class="form-label" for="end_date">End Date <span class="required">*</span></label>
          <input type="date" id="end_date" name="end_date" class="form-control <?= !empty($errors['end_date']??'') ? 'is-invalid':'' ?>"
                 value="<?= e($course['end_date']) ?>" required>
          <?php if (!empty($errors['end_date']??'')): ?><div class="form-error"><?= e($errors['end_date']) ?></div><?php endif ?>
        </div>

        <div class="form-group" style="grid-column:1/-1">
          <label class="form-label" for="description">Description</label>
          <textarea id="description" name="description" class="form-control" rows="4"><?= e($course['description']??'') ?></textarea>
        </div>
      </div>

      <div style="display:flex;gap:.75rem;margin-top:.5rem">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="<?= base_url('admin/courses/'.$course['id']) ?>" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/admin.php'; ?>
