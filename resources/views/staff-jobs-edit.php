<?php
// app/views/staff/job_edit.php

require_once __DIR__ . '/../../app/models/auth.php';

$baseUrl    = defined('BASE_URL') ? BASE_URL : '/';
$me         = $me ?? current_user();
$job        = $job ?? [];
$categories = $categories ?? [];
$flash      = $flash ?? [];
$errors     = $errors ?? [];

if (empty($_SESSION['csrf_token'])) {
	$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $csrf_token ?? $_SESSION['csrf_token'];

function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

$jobId        = (int)($job['id'] ?? 0);
$title        = $job['title']        ?? '';
$slug         = $job['slug']         ?? '';
$location     = $job['location']     ?? '';
$salary       = $job['salary']       ?? '';
$deadline     = $job['deadline']     ?? '';
$description  = $job['description']  ?? '';
$requirements = $job['requirements'] ?? '';
$status       = $job['status']       ?? 'pending';
$categoryId   = $job['category_id']  ?? null;
$companyName  = $job['company_name'] ?? 'Unknown company';

$statusOptions = ['draft','pending','approved','rejected','inactive'];
?>

<link rel="stylesheet" href="css/staff-jobs-edit.css">

<div class="staff-job-edit-page">
	<header class="sje-header">
		<div class="sje-header-left">
			<div class="sje-breadcrumb">
				<a href="<?= e($baseUrl . 'staff') ?>">Staff</a>
				<span>/</span>
				<a href="<?= e($baseUrl . 'staff-jobs') ?>">Jobs</a>
				<span>/</span>
				<span>Edit</span>
			</div>

			<h1 class="sje-title">
				<i class="fa-solid fa-pen-to-square"></i>
				<span>Edit job posting</span>
			</h1>
			<p class="sje-sub">
				Update job details or fix employer content. Changes are saved immediately.
			</p>
		</div>
		<div class="sje-actions">
			<a href="<?= e($baseUrl . 'staff-jobs') ?>" class="sje-btn-outline">
				<i class="fa-solid fa-arrow-left"></i>
				<span>Back to job list</span>
			</a>
			<?php if ($slug): ?>
				<a href="<?= e($baseUrl . 'jobs/' . $slug) ?>" target="_blank" class="sje-btn-outline">
					<i class="fa-solid fa-arrow-up-right-from-square"></i>
					<span>View public page</span>
				</a>
			<?php endif; ?>
		</div>
	</header>

	<?php if (!empty($flash['success'])): ?>
		<div class="sje-flash sje-flash-success">
			<i class="fa-solid fa-circle-check"></i>
			<div><?= e($flash['success']) ?></div>
		</div>
	<?php endif; ?>
	<?php if (!empty($flash['error']) || !empty($errors['_form'])): ?>
		<div class="sje-flash sje-flash-error">
			<i class="fa-solid fa-circle-exclamation"></i>
			<div><?= e($flash['error'] ?? $errors['_form'] ?? 'Something went wrong.') ?></div>
		</div>
	<?php endif; ?>

	<section class="sje-card">
		<div class="sje-card-header">
			<div>
				<h2 class="sje-card-title">
					<i class="fa-solid fa-briefcase"></i>
					<span><?= e($title ?: 'Untitled job') ?></span>
				</h2>
				<p class="sje-card-sub">
					<span class="sje-company-badge">
						<i class="fa-solid fa-building"></i>
						<span><?= e($companyName) ?></span>
					</span>
				</p>
			</div>
			<div>
				<?php
				$stClass = 'draft';
				if ($status === 'approved')  $stClass = 'approved';
				elseif ($status === 'pending')  $stClass = 'pending';
				elseif ($status === 'rejected') $stClass = 'rejected';
				elseif ($status === 'inactive') $stClass = 'inactive';
				?>
				<div class="sje-status-pill <?= $stClass ?>">
					<i class="fa-solid fa-circle"></i>
					<span><?= e(ucfirst($status)) ?></span>
				</div>
			</div>
		</div>

		<form action="<?= e($baseUrl . 'staff-jobs-edit?id=' . $jobId) ?>" method="post" class="sje-form">
			<input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">
			<input type="hidden" name="job_id" value="<?= $jobId ?>">

			<div class="sje-form-row">
				<div class="sje-form-group">
					<label class="sje-label" for="sje-title">
						Job title <span style="color:#DC2626">*</span>
					</label>
					<input
						type="text"
						id="sje-title"
						name="title"
						class="sje-input"
						value="<?= e($title) ?>"
						required
					>
					<?php if (!empty($errors['title'])): ?>
						<div class="sje-error"><?= e($errors['title']) ?></div>
					<?php endif; ?>
				</div>

				<div class="sje-form-group">
					<label class="sje-label" for="sje-category">
						Category <span style="color:#DC2626">*</span>
					</label>
					<select id="sje-category" name="category_id" class="sje-select" required>
						<option value="">-- Select category --</option>
						<?php foreach ($categories as $cat): ?>
							<option
								value="<?= (int)$cat['id'] ?>"
								<?= (string)$categoryId === (string)$cat['id'] ? 'selected' : '' ?>
							>
								<?= e($cat['name']) ?>
							</option>
						<?php endforeach; ?>
					</select>
					<?php if (!empty($errors['category_id'])): ?>
						<div class="sje-error"><?= e($errors['category_id']) ?></div>
					<?php endif; ?>
				</div>
			</div>

			<div class="sje-form-row">
				<div class="sje-form-group">
					<label class="sje-label" for="sje-location">
						Location <span style="color:#DC2626">*</span>
						<small>(City / address)</small>
					</label>
					<input
						type="text"
						id="sje-location"
						name="location"
						class="sje-input"
						value="<?= e($location) ?>"
						required
					>
					<?php if (!empty($errors['location'])): ?>
						<div class="sje-error"><?= e($errors['location']) ?></div>
					<?php endif; ?>
				</div>

				<div class="sje-form-group">
					<label class="sje-label" for="sje-salary">
						Salary (optional)
						<small>(Numeric, per month / year)</small>
					</label>
					<input
						type="number"
						step="0.01"
						min="0"
						id="sje-salary"
						name="salary"
						class="sje-input"
						value="<?= e((string)$salary) ?>"
						placeholder="e.g. 1500.00"
					>
					<?php if (!empty($errors['salary'])): ?>
						<div class="sje-error"><?= e($errors['salary']) ?></div>
					<?php endif; ?>
				</div>
			</div>

			<div class="sje-form-row">
				<div class="sje-form-group">
					<label class="sje-label" for="sje-deadline">
						Application deadline
					</label>
					<input
						type="date"
						id="sje-deadline"
						name="deadline"
						class="sje-input"
						value="<?= e($deadline) ?>"
					>
					<?php if (!empty($errors['deadline'])): ?>
						<div class="sje-error"><?= e($errors['deadline']) ?></div>
					<?php endif; ?>
				</div>

			</div>

			<div class="sje-form-group">
				<label class="sje-label" for="sje-description">
					Job description <span style="color:#DC2626">*</span>
					<small>(Duties, responsibilities)</small>
				</label>
				<textarea
					id="sje-description"
					name="description"
					class="sje-textarea"
					required
				><?= e($description) ?></textarea>
				<?php if (!empty($errors['description'])): ?>
					<div class="sje-error"><?= e($errors['description']) ?></div>
				<?php endif; ?>
			</div>

			<div class="sje-form-group">
				<label class="sje-label" for="sje-requirements">
					Requirements
					<small>(Degree, field, years of experience, skills…)</small>
				</label>
				<textarea
					id="sje-requirements"
					name="requirements"
					class="sje-textarea"
				><?= e($requirements) ?></textarea>
				<?php if (!empty($errors['requirements'])): ?>
					<div class="sje-error"><?= e($errors['requirements']) ?></div>
				<?php endif; ?>
			</div>

			<div class="sje-form-footer">
				<a href="<?= e($baseUrl . 'staff-jobs') ?>" class="sje-btn-secondary">
					<i class="fa-solid fa-arrow-left"></i>
					<span>Cancel</span>
				</a>
				<button type="submit" class="sje-btn-primary">
					<i class="fa-solid fa-floppy-disk"></i>
					<span>Save changes</span>
				</button>
			</div>
		</form>
	</section>
</div>
