<?php
require_once __DIR__ . '/../../app/models/auth.php';

$baseUrl  = defined('BASE_URL') ? BASE_URL : '/';
$me       = $me ?? current_user();
$category = $category ?? null;
$errors   = $errors   ?? [];
$flash    = $flash    ?? [];

if (!$category) {
	$category = [
		'id'         => 0,
		'name'       => '',
		'slug'       => '',
		'created_at' => null,
		'updated_at' => null,
	];
}

$id        = (int)($category['id'] ?? 0);
$name      = $category['name'] ?? '';
$slug      = $category['slug'] ?? '';
$createdAt = $category['created_at'] ?? null;
$updatedAt = $category['updated_at'] ?? null;

if (empty($_SESSION['csrf_token'])) {
	$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $csrf_token ?? $_SESSION['csrf_token'];

function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?>

<link rel="stylesheet" href="css/admin-job-categories-edit.css">

<div class="admin-cat-edit-page">
	<header class="ace-header">
		<div class="ace-header-left">
			<h1 class="ace-title">
				<i class="fa-solid fa-pen-to-square"></i>
				<span>Edit job category</span>
			</h1>
			<p class="ace-sub">
				Update name and slug for this job category. Changes will affect how it is displayed and referenced in URLs.
			</p>
		</div>

		<div class="ace-actions">
			<a href="<?= e($baseUrl . 'admin-job-categories') ?>" class="ace-btn-outline">
				<i class="fa-solid fa-arrow-left"></i>
				<span>Back to categories</span>
			</a>
		</div>
	</header>

	<?php if (!empty($flash['success'])): ?>
		<div class="ace-flash ace-flash-success">
			<i class="fa-solid fa-circle-check"></i>
			<div><?= e($flash['success']) ?></div>
		</div>
	<?php endif; ?>
	<?php if (!empty($flash['error']) || !empty($errors['_form'])): ?>
		<div class="ace-flash ace-flash-error">
			<i class="fa-solid fa-circle-exclamation"></i>
			<div><?= e($flash['error'] ?? $errors['_form'] ?? 'Something went wrong.') ?></div>
		</div>
	<?php endif; ?>

	<section class="ace-card">
		<h2 class="ace-card-title">
			<i class="fa-solid fa-layer-group"></i>
			<span>Category details</span>
		</h2>
		<p class="ace-card-sub">
			Adjust the category name used in the UI and the slug used in the URL. Slug should be lowercase and hyphen-separated.
		</p>

		<form action="<?= e($baseUrl . 'admin-job-categories-update?id=' . $id) ?>" method="post" class="ace-form">
			<input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">
			<input type="hidden" name="id" value="<?= $id ?>">

			<div class="ace-form-group">
				<label class="ace-label" for="cat-name">Category name</label>
				<input
					type="text"
					id="cat-name"
					name="name"
					class="ace-input"
					value="<?= e($_POST['name'] ?? $name) ?>"
					placeholder="e.g. Information Technology">
				<?php if (!empty($errors['name'])): ?>
					<div class="ace-error"><?= e($errors['name']) ?></div>
				<?php else: ?>
					<div class="ace-help">Human-friendly name shown to employers and job seekers.</div>
				<?php endif; ?>
			</div>

			<div class="ace-form-group">
				<label class="ace-label" for="cat-slug">Slug</label>
				<input
					type="text"
					id="cat-slug"
					name="slug"
					class="ace-input"
					value="<?= e($_POST['slug'] ?? $slug) ?>"
					placeholder="e.g. information-technology">
				<?php if (!empty($errors['slug'])): ?>
					<div class="ace-error"><?= e($errors['slug']) ?></div>
				<?php else: ?>
					<div class="ace-help">
						URL-friendly identifier. Lowercase, no spaces, use hyphens (<code>-</code>) between words.
					</div>
				<?php endif; ?>
			</div>

			<div class="ace-meta">
				<?php if ($createdAt): ?>
					<span>
						<i class="fa-regular fa-calendar-plus"></i>
						Created: <?= e($createdAt) ?>
					</span>
				<?php endif; ?>
				<?php if ($updatedAt): ?>
					<span>
						<i class="fa-regular fa-clock"></i>
						Last updated: <?= e($updatedAt) ?>
					</span>
				<?php endif; ?>
			</div>

			<div class="ace-btn-row">
				<button type="submit" class="ace-btn-primary">
					<i class="fa-solid fa-floppy-disk"></i>
					<span>Save changes</span>
				</button>

				<a href="<?= e($baseUrl . 'admin-job-categories') ?>" class="ace-btn-ghost">
					<i class="fa-solid fa-xmark"></i>
					<span>Cancel</span>
				</a>
			</div>
		</form>
	</section>
</div>
