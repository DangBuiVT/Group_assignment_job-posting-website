<?php
// View only. Controller có thể set (tùy chọn):
// $errors = ['name'=>..., 'email'=>..., 'password'=>..., 'password_confirm'=>..., '_form'=>..., 'company_name'=>..., 'contact_person'=>..., 'contact_email'=>...];
// $old    = ['name'=>..., 'email'=>..., 'as_employer'=>'1', 'company_name'=>..., ...];
// $flash  = ['success'=>..., 'error'=>...];
// $csrf_token = '...';

$pageTitle = $pageTitle ?? 'Register – Maiko Job Site';
$pageDesc  = $pageDesc  ?? 'Create your Maiko account to apply or post jobs.';
$canonical = $canonical ?? (defined('BASE_URL') ? BASE_URL . 'register' : '/register');

$old    = $old    ?? [];
$errors = $errors ?? [];
$flash  = $flash  ?? [];

$csrf_value = htmlspecialchars($csrf_token ?? ($_SESSION['csrf_token'] ?? ''), ENT_QUOTES, 'UTF-8');
function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

$asEmployerChecked = !empty($old['as_employer']) ? 'checked' : '';
?>

<link rel="stylesheet" href="css/register.css">

<section class="auth-wrapper">
	<div class="auth-card" style="max-width: 720px;">
		<h1 class="auth-title">Create your account</h1>
		<p class="auth-sub">Join Maiko to discover jobs or start hiring today.</p>

		<?php if (!empty($flash['success'])): ?>
		<div class="alert alert-success"><?= e($flash['success']) ?></div>
		<?php endif; ?>
		<?php if (!empty($flash['error'])): ?>
		<div class="alert alert-error"><?= e($flash['error']) ?></div>
		<?php endif; ?>
		<?php if (!empty($errors['_form'])): ?>
		<div class="alert alert-error"><?= e($errors['_form']) ?></div>
		<?php endif; ?>

		<form class="auth-form" method="POST" action="/register" enctype="multipart/form-data" id="registerForm">
			<input type="hidden" name="csrf_token" value="<?= $csrf_value ?>">

			<!-- Basic info -->
			<div class="grid-2">
				<div class="form-group">
					<label for="name">Full name</label>
					<input
						id="name"
						name="name"
						type="text"
						required
						value="<?= e($old['name'] ?? '') ?>"
						placeholder="Nguyễn Văn A">
					<?php if (!empty($errors['name'])): ?>
					<div class="field-error"><?= e($errors['name']) ?></div>
					<?php endif; ?>
				</div>

				<div class="form-group">
					<label for="email">Email</label>
					<input
						id="email"
						name="email"
						type="email"
						autocomplete="email"
						required
						value="<?= e($old['email'] ?? '') ?>"
						placeholder="you@example.com">
					<?php if (!empty($errors['email'])): ?>
					<div class="field-error"><?= e($errors['email']) ?></div>
					<?php endif; ?>
				</div>
			</div>

			<div class="grid-2">
				<div class="form-group">
					<label for="password">Password</label>
					<input
						id="password"
						name="password"
						type="password"
						autocomplete="new-password"
						required
						placeholder="••••••••">
					<?php if (!empty($errors['password'])): ?>
					<div class="field-error"><?= e($errors['password']) ?></div>
					<?php endif; ?>
				</div>

				<div class="form-group">
					<label for="password_confirm">Confirm password</label>
					<input
						id="password_confirm"
						name="password_confirm"
						type="password"
						autocomplete="new-password"
						required
						placeholder="••••••••">
					<?php if (!empty($errors['password_confirm'])): ?>
					<div class="field-error"><?= e($errors['password_confirm']) ?></div>
					<?php endif; ?>
				</div>
			</div>

			<!-- Toggle employer -->
			<div class="form-row between" style="margin-top: 4px;">
				<label class="checkbox">
					<input type="checkbox" id="as_employer" name="as_employer" value="1" <?= $asEmployerChecked ?>>
					<span>I’m an employer (I want to post jobs)</span>
				</label>
			</div>

			<!-- Employer section -->
			<fieldset id="employerSection" class="employer-section <?= $asEmployerChecked ? 'is-open' : '' ?>">
				<legend>Company Information</legend>

				<div class="grid-2">
					<div class="form-group">
						<label for="company_name">Company name</label>
						<input
							id="company_name"
							name="company_name"
							type="text"
							value="<?= e($old['company_name'] ?? '') ?>"
							placeholder="Maiko Technologies Ltd.">
						<?php if (!empty($errors['company_name'])): ?>
						<div class="field-error"><?= e($errors['company_name']) ?></div>
						<?php endif; ?>
					</div>

					<div class="form-group">
						<label for="contact_person">Contact person</label>
						<input
							id="contact_person"
							name="contact_person"
							type="text"
							value="<?= e($old['contact_person'] ?? '') ?>"
							placeholder="Nguyễn Văn B (HR)">
						<?php if (!empty($errors['contact_person'])): ?>
						<div class="field-error"><?= e($errors['contact_person']) ?></div>
						<?php endif; ?>
					</div>
				</div>

				<div class="grid-2">
					<div class="form-group">
						<label for="contact_email">Company email</label>
						<input
							id="contact_email"
							name="contact_email"
							type="email"
							value="<?= e($old['contact_email'] ?? '') ?>"
							placeholder="hr@yourcompany.com">
						<?php if (!empty($errors['contact_email'])): ?>
						<div class="field-error"><?= e($errors['contact_email']) ?></div>
						<?php endif; ?>
					</div>

					<div class="form-group">
						<label for="contact_phone">Phone (optional)</label>
						<input
							id="contact_phone"
							name="contact_phone"
							type="text"
							value="<?= e($old['contact_phone'] ?? '') ?>"
							placeholder="+84 912 345 678">
						<?php if (!empty($errors['contact_phone'])): ?>
						<div class="field-error"><?= e($errors['contact_phone']) ?></div>
						<?php endif; ?>
					</div>
				</div>

				<div class="grid-2">
					<div class="form-group">
						<label for="website_url">Website (optional)</label>
						<input
							id="website_url"
							name="website_url"
							type="url"
							value="<?= e($old['website_url'] ?? '') ?>"
							placeholder="https://yourcompany.com">
						<?php if (!empty($errors['website_url'])): ?>
						<div class="field-error"><?= e($errors['website_url']) ?></div>
						<?php endif; ?>
					</div>

					<div class="form-group">
						<label for="logo">Company logo (optional)</label>
						<input id="logo" name="logo" type="file" accept="image/*">
						<?php if (!empty($errors['logo'])): ?>
						<div class="field-error"><?= e($errors['logo']) ?></div>
						<?php endif; ?>
					</div>
				</div>

				<div class="form-group">
					<label for="description">Company description (optional)</label>
					<textarea
						id="description"
						name="description"
						rows="4"
						placeholder="Short intro about your company, culture, and what you’re hiring for."><?= e($old['description'] ?? '') ?></textarea>
					<?php if (!empty($errors['description'])): ?>
					<div class="field-error"><?= e($errors['description']) ?></div>
					<?php endif; ?>
				</div>
			</fieldset>

			<div class="form-row between" style="margin-top: 2px;">
				<label class="checkbox">
					<input type="checkbox" name="accept_terms" value="1" <?= !empty($old['accept_terms']) ? 'checked' : '' ?> required>
					<span>I agree to the <a class="link" href="/terms" target="_blank" rel="noopener">Terms</a> and <a class="link" href="/privacy" target="_blank" rel="noopener">Privacy Policy</a>.</span>
				</label>
			</div>

			<button type="submit" class="btn btn-primary w-100" style="margin-top: 8px;">Create account</button>
		</form>
		<p class="auth-foot">
			Already have an account?
			<a class="link" href="/login">Sign in</a>
		</p>
	</div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
	const cb  = document.getElementById('as_employer');
	const sec = document.getElementById('employerSection');
	if (!cb || !sec) return;

	const sync = () => sec.classList.toggle('is-open', cb.checked);
	cb.addEventListener('change', sync);
	sync(); // init
});
</script>
