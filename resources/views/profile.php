<?php
require_once __DIR__ . '/../../app/models/auth.php';

$baseUrl  = defined('BASE_URL') ? BASE_URL : '/';
$me       = $me ?? current_user();
$user     = $user ?? [];
$flash    = $flash ?? [];
$errors   = $errors ?? [];
$roleName = $roleName ?? ($me ? user_role_name((int)$me['id']) : null);

if (!function_exists('e')) {
	function e(?string $s): string {
		return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
	}
}

$csrf_token = $csrf_token ?? ($_SESSION['csrf_token'] ?? '');

$name      = $user['name']      ?? '';
$email     = $user['email']     ?? '';
$degree    = $user['degree']    ?? '';
$bio       = $user['bio']       ?? '';
$image_url = $user['image_url'] ?? 'https://cdn-icons-png.flaticon.com/512/149/149071.png';
?>

<link rel="stylesheet" href="css/profile.css">

<div class="profile-wrapper">
	<header class="pf-header">
		<div class="pf-header-left">
			<h1 class="pf-title">
				<i class="fa-regular fa-id-badge"></i>
				<span>Your profile</span>
			</h1>
			<p class="pf-sub">
				Manage your personal information and avatar used across Maiko Job Site.
			</p>

			<div class="pf-badge-row">
				<?php if ($roleName): ?>
					<?php
					$roleClass = 'candidate';
					if ($roleName === 'admin')    $roleClass = 'admin';
					elseif ($roleName === 'staff')    $roleClass = 'staff';
					elseif ($roleName === 'employer') $roleClass = 'employer';
					?>
					<div class="pf-role-pill <?= $roleClass ?>">
						<i class="fa-solid fa-user-shield"></i>
						<span><?= e(ucfirst($roleName)) ?></span>
					</div>
				<?php endif; ?>

				<?php if ($me): ?>
					<div class="pf-user-pill">
						<i class="fa-regular fa-circle-user"></i>
						<span><?= e($me['name'] ?? 'User') ?></span>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<div class="pf-actions">
			<?php if ($roleName === 'employer'): ?>
				<a href="<?= e($baseUrl . 'edit-company') ?>" class="pf-btn-outline">
					<i class="fa-solid fa-building"></i>
					<span>Edit company profile</span>
				</a>
			<?php endif; ?>

			<a href="<?= e($baseUrl) ?>" class="pf-btn-outline">
				<i class="fa-solid fa-house"></i>
				<span>Back to home</span>
			</a>
		</div>
	</header>

	<?php if (!empty($flash['success'])): ?>
		<div class="pf-flash pf-flash-success">
			<i class="fa-solid fa-circle-check"></i>
			<div><?= e($flash['success']) ?></div>
		</div>
	<?php endif; ?>
	<?php if (!empty($flash['error']) || !empty($errors['_form'])): ?>
		<div class="pf-flash pf-flash-error">
			<i class="fa-solid fa-circle-exclamation"></i>
			<div><?= e($flash['error'] ?? $errors['_form'] ?? 'Something went wrong.') ?></div>
		</div>
	<?php endif; ?>

	<div class="pf-grid">
		<!-- Avatar + role card -->
		<div class="pf-card">
			<h2 class="pf-card-title">
				<i class="fa-solid fa-user-circle"></i>
				<span>Avatar & identity</span>
			</h2>
			<p class="pf-card-sub">
				This picture will be shown in the top navigation and may be visible on employer / admin views.
			</p>

			<div class="pf-avatar-wrap">
				<img src="<?= e($image_url) ?>" alt="Avatar" class="pf-avatar">
				<div class="pf-avatar-name"><?= e($name) ?></div>
				<div class="pf-avatar-email"><?= e($email) ?></div>
				<?php if ($roleName): ?>
					<div class="pf-avatar-role">
						<i class="fa-solid fa-user-tag"></i>
						<span><?= e(ucfirst($roleName)) ?></span>
					</div>
				<?php endif; ?>

				<div class="pf-avatar-file">
					<input
						type="file"
						name="avatar_file"
						id="avatar_file"
						form="profile-form"
						class="pf-input-file"
						accept="image/*"
					>
					<?php if (!empty($errors['avatar_file'])): ?>
						<div class="pf-error"><?= e($errors['avatar_file']) ?></div>
					<?php endif; ?>
					<?php if (!empty($errors['image_url'])): ?>
						<div class="pf-error"><?= e($errors['image_url']) ?></div>
					<?php endif; ?>
					<div class="pf-help">
						Supported: JPG, PNG, WEBP, GIF. Max 2MB. Recommended square image.
					</div>
				</div>
			</div>
		</div>

		<!-- Profile form -->
		<div class="pf-card">
			<h2 class="pf-card-title">
				<i class="fa-solid fa-pen-to-square"></i>
				<span>Personal details</span>
			</h2>
			<p class="pf-card-sub">
				Keep your information up-to-date. This helps employers and admins recognise you correctly.
			</p>

			<form id="profile-form" action="<?= e($baseUrl . 'profile') ?>" method="POST" enctype="multipart/form-data" class="pf-form">
				<input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">

				<div class="pf-field">
					<label class="pf-label" for="name">
						<span>Full name</span>
						<span class="pf-required">*</span>
					</label>
					<input
						type="text"
						id="name"
						name="name"
						class="pf-input"
						value="<?= e($name) ?>"
						required
					>
					<?php if (!empty($errors['name'])): ?>
						<div class="pf-error"><?= e($errors['name']) ?></div>
					<?php endif; ?>
				</div>

				<div class="pf-field">
					<label class="pf-label" for="email">
						<span>Email (login)</span>
					</label>
					<input
						type="email"
						id="email"
						class="pf-input"
						value="<?= e($email) ?>"
						readonly
					>
				</div>

				<div class="pf-field">
					<label class="pf-label" for="degree">
						<span>Degree / title</span>
					</label>
					<input
						type="text"
						id="degree"
						name="degree"
						class="pf-input"
						value="<?= e($degree) ?>"
						placeholder="e.g. BSc Computer Science, HR Manager"
					>
					<?php if (!empty($errors['degree'])): ?>
						<div class="pf-error"><?= e($errors['degree']) ?></div>
					<?php endif; ?>
				</div>

				<div class="pf-field">
					<label class="pf-label" for="bio">
						<span>Short bio</span>
					</label>
					<textarea
						id="bio"
						name="bio"
						class="pf-textarea"
						placeholder="Tell others about your experience, interests or current role..."
					><?= e($bio) ?></textarea>
					<?php if (!empty($errors['bio'])): ?>
						<div class="pf-error"><?= e($errors['bio']) ?></div>
					<?php endif; ?>
					<div class="pf-help">Max about 2,000 characters.</div>
				</div>

				<div class="pf-form-actions">
					<button type="submit" class="pf-btn-primary">
						<i class="fa-solid fa-floppy-disk"></i>
						<span>Save profile</span>
					</button>
					<a href="<?= e($baseUrl) ?>" class="pf-btn-secondary">
						<i class="fa-solid fa-arrow-left"></i>
						<span>Back to home</span>
					</a>
				</div>
			</form>
		</div>
	</div>
</div>
