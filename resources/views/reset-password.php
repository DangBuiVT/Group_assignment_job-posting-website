<?php
require_once __DIR__ . '/../../app/models/auth.php';

$baseUrl = defined('BASE_URL') ? BASE_URL : '/';

$errors = $errors ?? [];
$flash  = $flash  ?? [];
$token  = $token  ?? ($_GET['token'] ?? '');

// CSRF
if (empty($_SESSION['csrf_token'])) {
	$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $csrf_token ?? $_SESSION['csrf_token'];

function e(?string $s): string {
	return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

// Nếu token lỗi thì không cho reset
$canReset = !empty($token) && empty($errors['token']);
?>

<link rel="stylesheet" href="css/reset-password.css">

<div class="reset-container">
	<div class="reset-card">
		<div class="reset-header">
			<div class="reset-icon-circle">
				<i class="fa-solid fa-key"></i>
			</div>
			<h1 class="reset-title">Reset your password</h1>
			<p class="reset-subtitle">
				Choose a new password for your Maiko account.
			</p>
		</div>

		<?php if (!empty($flash['success'])): ?>
			<div class="reset-alert reset-alert-success">
				<i class="fa-solid fa-circle-check"></i>
				<div><?= e($flash['success']) ?></div>
			</div>
		<?php endif; ?>

		<?php if (!empty($flash['error']) || !empty($errors['_form']) || !empty($errors['token'])): ?>
			<div class="reset-alert reset-alert-error">
				<i class="fa-solid fa-circle-exclamation"></i>
				<div>
					<?= e($flash['error'] ?? $errors['_form'] ?? $errors['token'] ?? 'Something went wrong.') ?>
				</div>
			</div>
		<?php endif; ?>

		<?php if (!$canReset): ?>
			<div class="reset-alert reset-alert-error">
				<i class="fa-solid fa-triangle-exclamation"></i>
				<div>
					This reset link is invalid or has expired.<br>
					Please request a new password reset email.
				</div>
			</div>
		<?php else: ?>
			<form method="post"
				  action="<?= e($baseUrl . 'reset-password') ?>"
				  class="reset-form">
				<input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">
				<input type="hidden" name="token" value="<?= e($token) ?>">

				<div class="reset-field">
					<label for="password">New password</label>
					<div class="reset-input-wrapper">
						<input
							type="password"
							id="password"
							name="password"
							autocomplete="new-password"
							placeholder="Enter a new password (min 6 characters)">
						<span class="reset-input-icon">
							<i class="fa-solid fa-lock"></i>
						</span>
					</div>
					<?php if (!empty($errors['password'])): ?>
						<div class="reset-error"><?= e($errors['password']) ?></div>
					<?php endif; ?>
				</div>

				<div class="reset-field">
					<label for="password_confirm">Confirm new password</label>
					<div class="reset-input-wrapper">
						<input
							type="password"
							id="password_confirm"
							name="password_confirm"
							autocomplete="new-password"
							placeholder="Re-enter the same password">
						<span class="reset-input-icon">
							<i class="fa-solid fa-lock"></i>
						</span>
					</div>
					<?php if (!empty($errors['password_confirm'])): ?>
						<div class="reset-error"><?= e($errors['password_confirm']) ?></div>
					<?php endif; ?>
				</div>

				<button type="submit" class="reset-btn-primary">
					<i class="fa-solid fa-rotate-right"></i>
					<span>Update password</span>
				</button>
			</form>
		<?php endif; ?>

		<div class="reset-footer-links">
			<a href="<?= e($baseUrl) ?>">
				<i class="fa-solid fa-arrow-left"></i>
				<span>Back to home</span>
			</a>
			<a href="<?= e($baseUrl . 'login') ?>">
				<i class="fa-solid fa-right-to-bracket"></i>
				<span>Back to login</span>
			</a>
		</div>
	</div>
</div>
