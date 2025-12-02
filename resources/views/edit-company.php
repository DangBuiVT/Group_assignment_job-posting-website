<?php
// app/views/employer_edit_company.php

require_once __DIR__ . '/../../app/models/auth.php';

$baseUrl  = defined('BASE_URL') ? BASE_URL : '/';
$me       = $me ?? current_user();
$flash    = $flash   ?? [];
$errors   = $errors  ?? [];
$employer = $employer ?? [];

if (!function_exists('e')) {
	function e(?string $s): string {
		return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
	}
}

// CSRF token đã được set trong controller
$csrf_token = $csrf_token ?? ($_SESSION['csrf_token'] ?? '');
$company_name   = $employer['company_name']   ?? '';
$contact_person = $employer['contact_person'] ?? '';
$contact_email  = $employer['contact_email']  ?? '';
$contact_phone  = $employer['contact_phone']  ?? '';
$website_url    = $employer['website_url']    ?? '';
$logo_url       = $employer['logo_url']       ?? '';
$description    = $employer['description']    ?? '';
?>

<link rel="stylesheet" href="css/edit-company.css">

<div class="edit-company-wrapper">
	<header class="ec-header">
		<div class="ec-header-left">
			<h1 class="ec-title">
				<i class="fa-solid fa-building-user"></i>
				<span>Edit company profile</span>
			</h1>
			<p class="ec-sub">
				Update your company information, contact details and logo as an employer on Maiko Job Site.
			</p>
		</div>

		<div class="ec-actions">
			<a href="<?= e($baseUrl . 'employer') ?>" class="ec-btn-outline">
				<i class="fa-solid fa-chart-line"></i>
				<span>Back to employer dashboard</span>
			</a>
		</div>
	</header>

	<?php if (!empty($flash['success'])): ?>
		<div class="ec-flash ec-flash-success">
			<i class="fa-solid fa-circle-check"></i>
			<div><?= e($flash['success']) ?></div>
		</div>
	<?php endif; ?>
	<?php if (!empty($flash['error']) || !empty($errors['_form'])): ?>
		<div class="ec-flash ec-flash-error">
			<i class="fa-solid fa-circle-exclamation"></i>
			<div><?= e($flash['error'] ?? $errors['_form'] ?? 'Something went wrong.') ?></div>
		</div>
	<?php endif; ?>

	<div class="ec-card">
		<h2 class="ec-card-title">
			<i class="fa-solid fa-id-card-clip"></i>
			<span>Company information</span>
		</h2>
		<p class="ec-card-sub">
			The data below will be shown on your public employer profile and on all job postings.
		</p>

		<form action="<?= e($baseUrl . 'edit-company') ?>" method="POST" enctype="multipart/form-data">
			<input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">

			<div class="ec-form-grid">
				<div class="ec-field">
					<label class="ec-label" for="company_name">
						<span>Company name</span>
						<span class="ec-required">*</span>
					</label>
					<input
						type="text"
						id="company_name"
						name="company_name"
						class="ec-input"
						value="<?= e($company_name) ?>"
						placeholder="e.g. Maiko Technologies Co., Ltd."
						required
					>
					<?php if (!empty($errors['company_name'])): ?>
						<div class="ec-error"><?= e($errors['company_name']) ?></div>
					<?php endif; ?>
				</div>

				<div class="ec-field">
					<label class="ec-label" for="contact_person">
						<span>Contact person</span>
						<span class="ec-required">*</span>
					</label>
					<input
						type="text"
						id="contact_person"
						name="contact_person"
						class="ec-input"
						value="<?= e($contact_person) ?>"
						placeholder="Full name of HR / recruiter"
						required
					>
					<?php if (!empty($errors['contact_person'])): ?>
						<div class="ec-error"><?= e($errors['contact_person']) ?></div>
					<?php endif; ?>
				</div>

				<div class="ec-field">
					<label class="ec-label" for="contact_email">
						<span>Contact email</span>
						<span class="ec-required">*</span>
					</label>
					<input
						type="email"
						id="contact_email"
						name="contact_email"
						class="ec-input"
						value="<?= e($contact_email) ?>"
						placeholder="hr@example.com"
						required
					>
					<?php if (!empty($errors['contact_email'])): ?>
						<div class="ec-error"><?= e($errors['contact_email']) ?></div>
					<?php endif; ?>
					<div class="ec-help">Candidates might see this email when applying.</div>
				</div>

				<div class="ec-field">
					<label class="ec-label" for="contact_phone">
						<span>Contact phone</span>
					</label>
					<input
						type="text"
						id="contact_phone"
						name="contact_phone"
						class="ec-input"
						value="<?= e($contact_phone) ?>"
						placeholder="+84 123 456 789"
					>
					<?php if (!empty($errors['contact_phone'])): ?>
						<div class="ec-error"><?= e($errors['contact_phone']) ?></div>
					<?php endif; ?>
				</div>

				<div class="ec-field">
					<label class="ec-label" for="website_url">
						<span>Company website</span>
					</label>
					<input
						type="url"
						id="website_url"
						name="website_url"
						class="ec-input"
						value="<?= e($website_url) ?>"
						placeholder="https://example.com"
					>
					<?php if (!empty($errors['website_url'])): ?>
						<div class="ec-error"><?= e($errors['website_url']) ?></div>
					<?php endif; ?>
				</div>
			</div>

			<div class="ec-logo-section">
				<label class="ec-label" for="logo_file">
					<span>Company logo</span>
				</label>

				<div class="ec-logo-preview">
					<?php if ($logo_url): ?>
						<img src="<?= e($logo_url) ?>" alt="Company logo" class="ec-logo-image">
					<?php else: ?>
						<div class="ec-logo-placeholder">
							<i class="fa-regular fa-image"></i>
						</div>
					<?php endif; ?>

					<div class="ec-logo-text">
						<div style="margin-bottom:4px;">Upload a square logo (recommended 256×256px).</div>
						<div>Supported formats: JPG, PNG, WEBP, GIF. Max size: 2MB.</div>
					</div>
				</div>

				<input
					type="file"
					id="logo_file"
					name="logo_file"
					accept="image/*"
					class="ec-input"
					style="margin-top:8px;"
				>
				<?php if (!empty($errors['logo_file'])): ?>
					<div class="ec-error"><?= e($errors['logo_file']) ?></div>
				<?php endif; ?>
				<?php if (!empty($errors['logo_url'])): ?>
					<div class="ec-error"><?= e($errors['logo_url']) ?></div>
				<?php endif; ?>
			</div>

			<div class="ec-field" style="margin-top:14px;">
				<label class="ec-label" for="description">
					<span>Company description</span>
				</label>
				<textarea
					id="description"
					name="description"
					class="ec-textarea"
					placeholder="Introduce your company, culture, products and working environment..."
				><?= e($description) ?></textarea>
				<?php if (!empty($errors['description'])): ?>
					<div class="ec-error"><?= e($errors['description']) ?></div>
				<?php endif; ?>
			</div>

			<div class="ec-form-actions">
				<button type="submit" class="ec-btn-primary">
					<i class="fa-solid fa-floppy-disk"></i>
					<span>Save changes</span>
				</button>
				<a href="<?= e($baseUrl . 'employer') ?>" class="ec-btn-secondary">
					<i class="fa-solid fa-arrow-left"></i>
					<span>Back without saving</span>
				</a>
			</div>
		</form>
	</div>
</div>
