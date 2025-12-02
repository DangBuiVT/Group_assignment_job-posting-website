<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/auth.php';

class ResetPasswordController {
	public function index(): void {
		$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
		$baseUrl = BASE_URL;

		$errors = [];
		$flash  = [];
		$token  = $_GET['token'] ?? '';

		// CSRF init
		if (empty($_SESSION['csrf_token'])) {
			$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
		}
		$csrf_token = $_SESSION['csrf_token'];

		if ($method === 'POST') {
			// --- HANDLE POST (submit form reset) ---
			$postedToken = $_POST['token']      ?? '';
			$csrf        = $_POST['csrf_token'] ?? '';
			$password    = $_POST['password']   ?? '';
			$confirm     = $_POST['password_confirm'] ?? '';

			$token = $postedToken; // để view hiển thị lại

			// Check CSRF
			if ($csrf === '' || !hash_equals($_SESSION['csrf_token'], $csrf)) {
				$errors['_form'] = 'Invalid CSRF token. Please reload the page and try again.';
			}

			// Basic validation
			if ($postedToken === '') {
				$errors['token'] = 'Missing reset token.';
			} elseif (!validate_reset_token($postedToken)) {
				$errors['token'] = 'Invalid or expired reset link.';
			}

			if (mb_strlen($password) < 6) {
				$errors['password'] = 'Password must be at least 6 characters.';
			}
			if ($password !== $confirm) {
				$errors['password_confirm'] = 'Passwords do not match.';
			}

			if (!$errors) {
				$result = reset_password($postedToken, $password);
				if (!$result['ok']) {
					// merge lỗi từ model (token/password)
					$errors = array_merge($errors, $result['errors'] ?? []);
				} else {
					$flash['success'] = 'Your password has been updated. You can now log in with your new password.';
					// Có thể redirect sang /login nếu muốn:
					// header('Location: ' . $baseUrl . 'login');
					// exit;
				}
			}
		} else {
			$token = $_GET['token'] ?? '';
			if ($token === '' || !validate_reset_token($token)) {
				$errors['token'] = 'This reset link is invalid or has expired.';
			}
		}

		// SEO meta
		$pageTitle = 'Reset Password - Maiko Job Site';
		$pageDesc  = 'Reset your password to regain access to your Maiko Job Site account.';
		$canonical = $baseUrl . ($_SERVER['REQUEST_URI'] ?? '/');
		$ogImage   = $baseUrl . 'images/og-image.png';

		// Truyền biến cho view
		$view_file = __DIR__ . '/../../resources/views/reset-password.php';
		// các biến dùng trong view
		$csrf_token = $csrf_token;
		$errors     = $errors;
		$flash      = $flash;
		$token      = $token;

		require __DIR__ . '/../../resources/views/layout.php';
	}
}
