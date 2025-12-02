<?php
// View only. Controller có thể set (tùy chọn):
// $errors = ['email' => '...', 'password' => '...', '_form' => '...'];
// $old    = ['email' => '...'];
// $flash  = ['success' => '...', 'error' => '...'];
// $csrf_token = '...';

$pageTitle = $pageTitle ?? 'Login – Maiko Job Site';
$pageDesc  = $pageDesc  ?? 'Sign in to manage your account and access job tools.';
$canonical = $canonical ?? (defined('BASE_URL') ? BASE_URL . 'login' : '/login');

$old    = $old    ?? [];
$errors = $errors ?? [];
$flash  = $flash  ?? [];

$csrf_value = htmlspecialchars($csrf_token ?? ($_SESSION['csrf_token'] ?? ''), ENT_QUOTES, 'UTF-8');
function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?>

<link rel="stylesheet" href="css/auth.css">

<section class="auth-wrapper">
	<div class="auth-card">
		<h1 class="auth-title">Welcome back</h1>
		<p class="auth-sub">Sign in to continue to Maiko Job Site.</p>

		<?php if (!empty($flash['success'])): ?>
		<div class="alert alert-success"><?= e($flash['success']) ?></div>
		<?php endif; ?>
		<?php if (!empty($flash['error'])): ?>
		<div class="alert alert-error"><?= e($flash['error']) ?></div>
		<?php endif; ?>
		<?php if (!empty($errors['_form'])): ?>
		<div class="alert alert-error"><?= e($errors['_form']) ?></div>
		<?php endif; ?>

		<form class="auth-form" method="POST" action="/login">
			<input type="hidden" name="csrf_token" value="<?= $csrf_value ?>">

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

			<div class="form-group">
				<label for="password">Password</label>
				<input
					id="password"
					name="password"
					type="password"
					autocomplete="current-password"
					required
					placeholder="••••••••">
				<?php if (!empty($errors['password'])): ?>
				<div class="field-error"><?= e($errors['password']) ?></div>
				<?php endif; ?>
			</div>

			<div class="form-row end">
				<a class="link" href="/forgot">Forgot password?</a>
			</div>

			<button type="submit" class="btn btn-primary w-100">Login</button>
		</form>

		<div class="oauth-sep">
			<span>or continue with</span>
		</div>

		<div class="oauth-buttons">
			<!-- Google (đỏ) -->
			<a class="btn btn-google w-50" href="/oauth_start?provider=google" aria-label="Sign in with Google">
				<span class="icon">
					<!-- Google G (SVG multicolor) -->
					<svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
						<path fill="#EA4335" d="M24 9.5c3.54 0 6.72 1.22 9.22 3.6l6.9-6.9C36.9 2.1 30.9 0 24 0 14.6 0 6.4 5.4 2.5 13.3l8.9 6.9C13.2 14.1 18.1 9.5 24 9.5z"/>
						<path fill="#4285F4" d="M46.5 24.5c0-1.6-.1-3.2-.4-4.7H24v9h12.7c-.6 3.2-2.5 5.9-5.4 7.7l8.3 6.5c4.9-4.5 7.9-11.1 7.9-18.5z"/>
						<path fill="#FBBC05" d="M11.4 28.7A14.47 14.47 0 0 1 10 24c0-1.6.3-3.2.8-4.6l-8.9-6.9C.6 15 0 19.4 0 24s.6 9 1.9 11.5l9.5-6.8z"/>
						<path fill="#34A853" d="M24 48c6.5 0 12-2.1 15.9-5.8l-8.3-6.5c-2.3 1.6-5.1 2.6-7.6 2.6-5.9 0-10.8-4.6-12.1-10.6l-9.5 6.8C6.4 42.6 14.6 48 24 48z"/>
						<path fill="none" d="M0 0h48v48H0z"/>
					</svg>
				</span>
				<span>Google</span>
			</a>

			<!-- Facebook (xanh dương) -->
			<a class="btn btn-facebook w-50" href="/oauth_start?provider=facebook" aria-label="Sign in with Facebook">
				<span class="icon">
					<!-- Facebook f: dùng currentColor để luôn trắng -->
					<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
						<path fill="currentColor" d="M22 12.06C22 6.49 17.52 2 12 2S2 6.49 2 12.06c0 5.02 3.66 9.18 8.44 9.94v-7.03H7.9v-2.91h2.54V9.41c0-2.51 1.5-3.9 3.79-3.9c1.1 0 2.24.2 2.24.2v2.48h-1.26c-1.24 0-1.62.77-1.62 1.56v1.87h2.76l-.44 2.91h-2.32V22c4.78-.76 8.44-4.92 8.44-9.94Z"/>
					</svg>
				</span>
				<span>Facebook</span>
			</a>
		</div>

		<p class="auth-foot">
			Don’t have an account?
			<a class="link" href="/register">Create an account</a>
		</p>
	</div>
</section>

<style>
</style>
