<?php
// app/controllers/ForgotController.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/auth.php';
require_once __DIR__ . '/../models/mailer.php';

class ForgotController {
	public function index(): void {
		require_guest(); // nếu đã login thì không cho vào trang forgot

		$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

		$errors = [];
		$flash  = [];
		$old    = [];

		// CSRF token
		if (empty($_SESSION['csrf_token'])) {
			$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
		}
		$csrf_token = $_SESSION['csrf_token'];

		if ($method === 'POST') {
			// CSRF check
			$token = $_POST['csrf_token'] ?? '';
			if (!$token || !hash_equals($_SESSION['csrf_token'], $token)) {
				$errors['_form'] = 'Invalid request. Please try again.';
			} else {
				$email = trim((string)($_POST['email'] ?? ''));
				$old['email'] = $email;

				// Gọi create_reset_token trong models/auth.php
				$result = create_reset_token($email);

				if (!$result['ok']) {
					$errors = $result['errors'] ?? ['_form' => 'Something went wrong. Please try again.'];
				} else {
					// Nếu tồn tại token → gửi mail; nếu không có token thì vẫn hiển thị success (không lộ email)
					if (!empty($result['token'])) {
						$tokenVal = $result['token'];

						// Tạo absolute URL cho reset password
						$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
						$host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
						$resetUrl = $scheme . '://' . $host . BASE_URL . 'reset-password?token=' . urlencode($tokenVal);

						send_reset_email($email, $resetUrl);
					}

					$flash['success'] = 'If an account exists for this email, a reset link has been sent. Please check your inbox.';
				}
			}
		}

		// SEO meta
		$pageTitle = 'Forgot Password - Maiko Job Site';
		$pageDesc  = 'Reset your password for Maiko Job Site by requesting a secure reset link via email.';
		$canonical = BASE_URL . 'forgot';
		$ogImage   = BASE_URL . 'images/og-default.jpg'; // nếu chưa có thì để placeholder, chỉnh sau

		$view_file = __DIR__ . '/../../resources/views/forgot.php';

		// Biến truyền sang view
		$errors     = $errors;
		$flash      = $flash;
		$old        = $old;
		$csrf_token = $csrf_token;

		require __DIR__ . '/../../resources/views/layout.php';
	}
}
