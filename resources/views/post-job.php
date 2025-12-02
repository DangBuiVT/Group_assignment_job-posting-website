<?php

require_once __DIR__ . '/../../app/models/auth.php';

$baseUrl    = defined('BASE_URL') ? BASE_URL : '/';
$me         = $me ?? current_user();
$employer   = $employer ?? null;
$categories = $categories ?? [];
$errors     = $errors ?? [];
$old        = $old ?? [];
$flash      = $flash ?? [];
$csrf_token = $csrf_token ?? ($_SESSION['csrf_token'] ?? '');

function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?>

<link rel="stylesheet" href="css/post-job.css">

<div class="post-job-page">
	<header class="pj-header">
		<h1 class="pj-title">
			<i class="fa-solid fa-briefcase"></i>
			<span>Post a new job</span>
		</h1>
		<p class="pj-sub">
			Create a clear and attractive job listing to reach the right candidates on Maiko Job Site.
		</p>
		<?php if ($employer): ?>
			<div class="pj-company-pill">
				<i class="fa-solid fa-building"></i>
				<span><?= e($employer['company_name'] ?? 'Your company') ?></span>
			</div>
		<?php endif; ?>
	</header>

	<?php if (!empty($flash['success'])): ?>
		<div class="pj-flash pj-flash-success">
			<i class="fa-solid fa-circle-check"></i>
			<div><?= e($flash['success']) ?></div>
		</div>
	<?php endif; ?>
	<?php if (!empty($flash['error']) || !empty($errors['_form'])): ?>
		<div class="pj-flash pj-flash-error">
			<i class="fa-solid fa-circle-exclamation"></i>
			<div><?= e($flash['error'] ?? $errors['_form'] ?? 'Something went wrong.') ?></div>
		</div>
	<?php endif; ?>

	<form action="<?= e($baseUrl . 'post-job') ?>" method="POST" class="pj-card">
		<?php if ($csrf_token): ?>
			<input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">
		<?php endif; ?>

		<section>
			<h2 class="pj-section-title">
				<i class="fa-solid fa-file-pen"></i>
				<span>Job details</span>
			</h2>
			<p class="pj-section-sub">
				Start with a clear job title and basic information so candidates know if it’s a good fit.
			</p>

			<div class="pj-grid">
				<div class="pj-field">
					<label for="title" class="pj-label">
						<span>Job title <span class="required">*</span></span>
					</label>
					<input
						type="text"
						id="title"
						name="title"
						class="pj-input"
						placeholder="e.g. Junior PHP Developer"
						value="<?= e($old['title'] ?? '') ?>">
					<?php if (!empty($errors['title'])): ?>
						<div class="pj-error"><?= e($errors['title']) ?></div>
					<?php else: ?>
						<div class="pj-help">Use a specific, searchable job title.</div>
					<?php endif; ?>
				</div>

				<div class="pj-field">
					<label for="category_id" class="pj-label">
						<span>Job category <span class="required">*</span></span>
					</label>
					<select id="category_id" name="category_id" class="pj-select">
						<option value="">Choose a category</option>
						<?php foreach ($categories as $cat): ?>
							<option value="<?= (int)$cat['id'] ?>"
								<?= isset($old['category_id']) && (int)$old['category_id'] === (int)$cat['id'] ? 'selected' : '' ?>>
								<?= e($cat['name']) ?>
							</option>
						<?php endforeach; ?>
					</select>
					<?php if (!empty($errors['category_id'])): ?>
						<div class="pj-error"><?= e($errors['category_id']) ?></div>
					<?php else: ?>
						<div class="pj-help">Group your job under the right category (IT, Finance, Marketing, ...).</div>
					<?php endif; ?>
				</div>

				<div class="pj-field">
					<label for="location" class="pj-label">
						<span>Location <span class="required">*</span></span>
					</label>
					<input
						type="text"
						id="location"
						name="location"
						class="pj-input"
						placeholder="City, district, or full address"
						value="<?= e($old['location'] ?? '') ?>">
					<?php if (!empty($errors['location'])): ?>
						<div class="pj-error"><?= e($errors['location']) ?></div>
					<?php else: ?>
						<div class="pj-help">e.g. Ho Chi Minh City, District 1 (On-site / Hybrid / Remote).</div>
					<?php endif; ?>
				</div>

				<div class="pj-field">
					<label for="deadline" class="pj-label">
						<span>Application deadline</span>
					</label>
					<input
						type="date"
						id="deadline"
						name="deadline"
						class="pj-input"
						value="<?= e($old['deadline'] ?? '') ?>">
					<?php if (!empty($errors['deadline'])): ?>
						<div class="pj-error"><?= e($errors['deadline']) ?></div>
					<?php else: ?>
						<div class="pj-help">Candidates will see this as the last date to apply.</div>
					<?php endif; ?>
				</div>
			</div>
		</section>

		<section>
			<h2 class="pj-section-title">
				<i class="fa-solid fa-list-ul"></i>
				<span>Description & requirements</span>
			</h2>
			<p class="pj-section-sub">
				Describe what the role involves and what you expect from candidates.
			</p>

			<div class="pj-field">
				<label for="description" class="pj-label">
					<span>Job description <span class="required">*</span></span>
				</label>
				<textarea
					id="description"
					name="description"
					class="pj-textarea"
					placeholder="Write a short overview, responsibilities, daily tasks, team, reporting line, etc."><?= e($old['description'] ?? '') ?></textarea>
				<?php if (!empty($errors['description'])): ?>
					<div class="pj-error"><?= e($errors['description']) ?></div>
				<?php else: ?>
					<div class="pj-help">Use bullet points and short paragraphs to make it easy to scan.</div>
				<?php endif; ?>
			</div>

			<div class="pj-field" style="margin-top:8px;">
				<label for="requirements" class="pj-label">
					<span>Requirements</span>
				</label>
				<textarea
					id="requirements"
					name="requirements"
					class="pj-textarea"
					placeholder="Required degree, years of experience, technical skills, soft skills, certifications, etc."><?= e($old['requirements'] ?? '') ?></textarea>
				<?php if (!empty($errors['requirements'])): ?>
					<div class="pj-error"><?= e($errors['requirements']) ?></div>
				<?php else: ?>
					<div class="pj-help">You can also mention “nice to have” skills separately.</div>
				<?php endif; ?>
			</div>
		</section>

		<section>
			<h2 class="pj-section-title">
				<i class="fa-solid fa-coins"></i>
				<span>Salary & visibility</span>
			</h2>
			<p class="pj-section-sub">
				Salary information helps you attract more relevant candidates. You can leave it blank if you prefer.
			</p>

			<div class="pj-grid">
				<div class="pj-field">
					<label for="salary" class="pj-label">
						<span>Monthly salary (VND)</span>
					</label>
					<input
						type="number"
						min="0"
						step="100000"
						id="salary"
						name="salary"
						class="pj-input"
						placeholder="e.g. 15000000"
						value="<?= e($old['salary'] ?? '') ?>">
					<?php if (!empty($errors['salary'])): ?>
						<div class="pj-error"><?= e($errors['salary']) ?></div>
					<?php else: ?>
						<div class="pj-help">You can also specify a range in the description if needed.</div>
					<?php endif; ?>
				</div>

				<div class="pj-field">
					<label class="pj-label">
						<span>Posting status</span>
					</label>
					<div class="pj-help">
						New jobs will be created as <strong>“pending”</strong> and need to be approved by admin/staff
						before they are visible to candidates.
					</div>
				</div>
			</div>
		</section>

		<div class="pj-actions">
			<a href="<?= e($baseUrl . 'employer') ?>" class="pj-btn-secondary">
				<i class="fa-solid fa-arrow-left"></i>
				<span>Back to dashboard</span>
			</a>
			<button type="submit" class="pj-btn-primary">
				<i class="fa-solid fa-paper-plane"></i>
				<span>Submit job for review</span>
			</button>
		</div>
	</form>
</div>

<script>
// Tự động co giãn textarea một chút cho đẹp
document.addEventListener('DOMContentLoaded', function () {
	const autos = document.querySelectorAll('.pj-textarea');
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
