<?php
require_once __DIR__ . '/../../config/config.php';

$baseUrl  = defined('BASE_URL') ? BASE_URL : '/';
$errors   = $errors   ?? [];
$flash    = $flash    ?? [];
$emailVal = $old['email'] ?? '';

if (empty($_SESSION['csrf_token'])) {
	$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $csrf_token ?? $_SESSION['csrf_token'];

function e(?string $s): string {
	return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<link rel="stylesheet" href="css/forgot.css">

<div class="forgot-page">
	<div class="forgot-wrapper">
		<!-- Left side (info) -->
		<div class="forgot-left">
			<div>
				<div class="forgot-left-header">
					<div class="forgot-logo">
						<i class="fa-solid fa-briefcase"></i>
					</div>
					<div class="forgot-brand">
						<span class="forgot-brand-title">Maiko Job Site</span>
						<span class="forgot-brand-sub">Smart hiring & career matching</span>
					</div>
				</div>

				<h1 class="forgot-main-title">Forgot your password?</h1>
				<p class="forgot-main-sub">
					No worries. Enter your email and we’ll send you a secure link to reset your password.
				</p>

				<div class="forgot-steps">
					<div class="forgot-step">
						<div class="forgot-step-icon">
							<i class="fa-solid fa-circle-check"></i>
						</div>
						<div>
							<strong>Step 1:</strong> Enter the email you used to create your account.
						</div>
					</div>
					<div class="forgot-step">
						<div class="forgot-step-icon">
							<i class="fa-solid fa-envelope-open-text"></i>
						</div>
						<div>
							<strong>Step 2:</strong> Check your inbox and click the reset link.
						</div>
					</div>
					<div class="forgot-step">
						<div class="forgot-step-icon">
							<i class="fa-solid fa-lock"></i>
						</div>
						<div>
							<strong>Step 3:</strong> Choose a new password and sign in again.
						</div>
					</div>
				</div>
			</div>

			<p class="forgot-footer-note">
				If you don’t receive the email after a few minutes,<br>
				please check your spam folder or contact our support team.
			</p>
		</div>

		<!-- Right side (form) -->
		<div class="forgot-right">
			<div class="forgot-heading">
				<div>
					<div class="forgot-heading-title">Reset your password</div>
					<p class="forgot-heading-sub">
						We’ll send a reset link to your email address if it matches an existing account.
					</p>
				</div>
				<div class="forgot-back-login">
					<a href="<?= e($baseUrl . 'login') ?>">
						<i class="fa-solid fa-arrow-left-long"></i>
						<span>Back to login</span>
					</a>
				</div>
			</div>

			<?php if (!empty($flash['success'])): ?>
				<div class="fg-flash fg-flash-success">
					<i class="fa-solid fa-circle-check"></i>
					<div><?= e($flash['success']) ?></div>
				</div>
			<?php endif; ?>

			<?php if (!empty($flash['error']) || !empty($errors['_form'])): ?>
				<div class="fg-flash fg-flash-error">
					<i class="fa-solid fa-circle-exclamation"></i>
					<div><?= e($flash['error'] ?? $errors['_form'] ?? 'Something went wrong. Please try again.') ?></div>
				</div>
			<?php endif; ?>

			<form action="<?= e($baseUrl . 'forgot') ?>" method="POST" class="fg-form" novalidate>
				<input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">

				<div class="fg-field">
					<div class="fg-label-row">
						<label for="email" class="fg-label">Email address</label>
						<span class="fg-hint">We’ll never share your email.</span>
					</div>
					<div class="fg-input-wrap">
						<span class="fg-input-icon">
							<i class="fa-regular fa-envelope"></i>
						</span>
						<input
							type="email"
							id="email"
							name="email"
							class="fg-input"
							placeholder="you@example.com"
							value="<?= e($emailVal) ?>"
							required
						>
					</div>
					<?php if (!empty($errors['email'])): ?>
						<div class="fg-error"><?= e($errors['email']) ?></div>
					<?php endif; ?>
				</div>

				<div class="fg-submit">
					<button type="submit" class="fg-btn-primary">
						<i class="fa-solid fa-paper-plane"></i>
						<span>Send reset link</span>
					</button>

					<a href="<?= e($baseUrl . 'login') ?>" class="fg-btn-secondary">
						<i class="fa-solid fa-arrow-left"></i>
						<span>Back to login</span>
					</a>

					<p class="fg-note">
						If there is an account associated with this email, you’ll receive a password reset link.
						For security reasons, we do not indicate whether an email exists in our system.
					</p>
				</div>
			</form>
		</div>
	</div>
</div>
