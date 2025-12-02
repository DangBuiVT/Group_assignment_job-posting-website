<?php

require_once __DIR__ . '/../../app/models/auth.php';

$baseUrl    = defined('BASE_URL') ? BASE_URL : '/';
$me         = $me ?? current_user();
$employer   = $employer ?? null;
$job        = $job ?? null;
$categories = $categories ?? [];

$errors = $errors ?? [];
$flash  = $flash ?? [];
$old    = $old ?? [];

if (empty($_SESSION['csrf_token'])) {
	$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $csrf_token ?? $_SESSION['csrf_token'];

function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

// Lấy value: ưu tiên $old nếu có, nếu không thì dùng $job
$title       = $old['title']        ?? ($job['title']        ?? '');
$category_id = $old['category_id']  ?? ($job['category_id']  ?? '');
$location    = $old['location']     ?? ($job['location']     ?? '');
$description = $old['description']  ?? ($job['description']  ?? '');
$requirements= $old['requirements'] ?? ($job['requirements'] ?? '');
$salary      = $old['salary']       ?? ($job['salary']       ?? '');
$deadline    = $old['deadline']     ?? ($job['deadline']     ?? '');
$status      = $old['status']       ?? ($job['status']       ?? 'pending');

$slug = $job['slug'] ?? '';
?>

<link rel="stylesheet" href="css/employer-edit.css">

<div class="edit-job-page">
	<header class="ej-header">
		<h1 class="ej-title">
			<i class="fa-solid fa-pen-to-square"></i>
			<span>Edit job posting</span>
		</h1>
		<p class="ej-sub">
			Update job details, requirements and salary to keep your posting fresh and accurate.
		</p>
		<?php if ($employer): ?>
			<div class="ej-company-pill">
				<i class="fa-solid fa-building"></i>
				<span><?= e($employer['company_name'] ?? 'Your company') ?></span>
			</div>
		<?php endif; ?>

		<?php
		// status pill preview
		$stClass = 'pending';
		$stText  = 'Pending';
		if ($status === 'approved') { $stClass = 'approved'; $stText = 'Approved'; }
		elseif ($status === 'inactive') { $stClass = 'inactive'; $stText = 'Inactive'; }
		elseif ($status === 'rejected') { $stClass = 'rejected'; $stText = 'Rejected'; }
		elseif ($status === 'draft') { $stClass = 'draft'; $stText = 'Draft'; }
		?>
		<div class="ej-status-preview">
			<span class="ej-job-status <?= $stClass ?>">
				<i class="fa-solid fa-circle"></i>
				<?= e(ucfirst($stText)) ?>
			</span>
			<span class="ej-help">
				Status is mainly controlled by admin/staff. You can still deactivate a job by contacting support.
			</span>
		</div>
	</header>

	<?php if (!empty($flash['success'])): ?>
		<div class="ej-flash ej-flash-success">
			<i class="fa-solid fa-circle-check"></i>
			<div><?= e($flash['success']) ?></div>
		</div>
	<?php endif; ?>
	<?php if (!empty($flash['error']) || !empty($errors['_form'])): ?>
		<div class="ej-flash ej-flash-error">
			<i class="fa-solid fa-circle-exclamation"></i>
			<div><?= e($flash['error'] ?? $errors['_form'] ?? 'Something went wrong.') ?></div>
		</div>
	<?php endif; ?>

	<form
		action="<?= e($baseUrl . 'employer-edit?slug=' . urlencode($slug)) ?>"
		method="POST"
		class="ej-card"
	>
		<input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">

		<section>
			<h2 class="ej-section-title">
				<i class="fa-solid fa-file-pen"></i>
				<span>Job details</span>
			</h2>
			<p class="ej-section-sub">
				Adjust core information so candidates understand the role correctly.
			</p>

			<div class="ej-grid">
				<div class="ej-field">
					<label for="title" class="ej-label">
						<span>Job title <span class="required">*</span></span>
					</label>
					<input
						type="text"
						id="title"
						name="title"
						class="ej-input"
						placeholder="e.g. Mid-level PHP Developer"
						value="<?= e($title) ?>">
					<?php if (!empty($errors['title'])): ?>
						<div class="ej-error"><?= e($errors['title']) ?></div>
					<?php else: ?>
						<div class="ej-help">Keep the title specific and searchable.</div>
					<?php endif; ?>
				</div>

				<div class="ej-field">
					<label for="category_id" class="ej-label">
						<span>Job category <span class="required">*</span></span>
					</label>
					<select id="category_id" name="category_id" class="ej-select">
						<option value="">Choose a category</option>
						<?php foreach ($categories as $cat): ?>
							<option value="<?= (int)$cat['id'] ?>"
								<?= (int)$category_id === (int)$cat['id'] ? 'selected' : '' ?>>
								<?= e($cat['name']) ?>
							</option>
						<?php endforeach; ?>
					</select>
					<?php if (!empty($errors['category_id'])): ?>
						<div class="ej-error"><?= e($errors['category_id']) ?></div>
					<?php else: ?>
						<div class="ej-help">Choose the most relevant category for your job.</div>
					<?php endif; ?>
				</div>

				<div class="ej-field">
					<label for="location" class="ej-label">
						<span>Location <span class="required">*</span></span>
					</label>
					<input
						type="text"
						id="location"
						name="location"
						class="ej-input"
						placeholder="City, district, or full address"
						value="<?= e($location) ?>">
					<?php if (!empty($errors['location'])): ?>
						<div class="ej-error"><?= e($errors['location']) ?></div>
					<?php else: ?>
						<div class="ej-help">e.g. Ho Chi Minh City, District 1 (On-site / Hybrid / Remote).</div>
					<?php endif; ?>
				</div>

				<div class="ej-field">
					<label for="deadline" class="ej-label">
						<span>Application deadline</span>
					</label>
					<input
						type="date"
						id="deadline"
						name="deadline"
						class="ej-input"
						value="<?= e($deadline) ?>">
					<?php if (!empty($errors['deadline'])): ?>
						<div class="ej-error"><?= e($errors['deadline']) ?></div>
					<?php else: ?>
						<div class="ej-help">Update the deadline if you want to extend or shorten the posting.</div>
					<?php endif; ?>
				</div>
			</div>
		</section>

		<section>
			<h2 class="ej-section-title">
				<i class="fa-solid fa-list-ul"></i>
				<span>Description & requirements</span>
			</h2>
			<p class="ej-section-sub">
				Keep your description clear and up-to-date so candidates know exactly what to expect.
			</p>

			<div class="ej-field">
				<label for="description" class="ej-label">
					<span>Job description <span class="required">*</span></span>
				</label>
				<textarea
					id="description"
					name="description"
					class="ej-textarea"
					placeholder="Overview, responsibilities, team context, tools, etc."><?= e($description) ?></textarea>
				<?php if (!empty($errors['description'])): ?>
					<div class="ej-error"><?= e($errors['description']) ?></div>
				<?php else: ?>
					<div class="ej-help">Use bullet points and sections for clarity.</div>
				<?php endif; ?>
			</div>

			<div class="ej-field" style="margin-top:8px;">
				<label for="requirements" class="ej-label">
					<span>Requirements</span>
				</label>
				<textarea
					id="requirements"
					name="requirements"
					class="ej-textarea"
					placeholder="Required degree, experience, technical & soft skills, certifications, etc."><?= e($requirements) ?></textarea>
				<?php if (!empty($errors['requirements'])): ?>
					<div class="ej-error"><?= e($errors['requirements']) ?></div>
				<?php else: ?>
					<div class="ej-help">Highlight must-have vs. nice-to-have skills.</div>
				<?php endif; ?>
			</div>
		</section>

		<section>
			<h2 class="ej-section-title">
				<i class="fa-solid fa-coins"></i>
				<span>Salary & notes</span>
			</h2>
			<p class="ej-section-sub">
				Update compensation information if your budget or offer has changed.
			</p>

			<div class="ej-grid">
				<div class="ej-field">
					<label for="salary" class="ej-label">
						<span>Monthly salary (VND)</span>
					</label>
					<input
						type="number"
						min="0"
						step="100000"
						id="salary"
						name="salary"
						class="ej-input"
						placeholder="e.g. 18000000"
						value="<?= e($salary) ?>">
					<?php if (!empty($errors['salary'])): ?>
						<div class="ej-error"><?= e($errors['salary']) ?></div>
					<?php else: ?>
						<div class="ej-help">You can leave this empty or specify a range in the description.</div>
					<?php endif; ?>
				</div>

				<div class="ej-field">
					<label class="ej-label">
						<span>Visibility & status</span>
					</label>
					<div class="ej-help">
						Job visibility (approved/pending/rejected) is handled by the moderation team.
						If you need urgent change (e.g. deactivate), please contact admin/staff.
					</div>
				</div>
			</div>
		</section>

		<div class="ej-actions">
			<div class="ej-actions-left">
				<a href="<?= e($baseUrl . 'employer-jobs') ?>" class="ej-btn-secondary">
					<i class="fa-solid fa-arrow-left"></i>
					<span>Back to job list</span>
				</a>
			</div>
			<div class="ej-actions-right">
				<button
					type="submit"
					class="ej-btn-primary"
				>
					<i class="fa-solid fa-floppy-disk"></i>
					<span>Save changes</span>
				</button>
			</div>
		</div>
	</form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
	const autos = document.querySelectorAll('.ej-textarea');
	autos.forEach(t => {
		const resize = () => {
			t.style.height = 'auto';
			t.style.height = (t.scrollHeight + 2) + 'px';
		};
		t.addEventListener('input', resize);
		resize();
	});
});
</script>
