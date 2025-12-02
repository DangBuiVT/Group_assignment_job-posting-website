<?php
// app/controllers/LoginController.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/auth.php';

final class LoginController {
	/** Hiển thị & xử lý form đăng nhập */
	public function index(): void {
		require_guest(); // đã login thì về home

		$baseUrl = "http://localhost:8000";
		$canonical = $baseUrl . ($_SERVER['REQUEST_URI'] ?? '/');
		$ogImage   = $baseUrl . '/images/maiko.jpg';
		$pageTitle = 'Login - Maiko Job Site';
		$pageDesc  = 'Sign in to manage your account and access job tools.';

		$active    = 'login'; // nếu header có highlight
		$errors = [];
		$old    = [];
		$flash  = [];

		// CSRF
		if (empty($_SESSION['csrf_token'])) {
			$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
		}
		$csrf_token = $_SESSION['csrf_token'];

		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			// CSRF check (nếu muốn strict, bỏ qua nếu bạn chưa bật trong form)
			$posted_csrf = $_POST['csrf_token'] ?? '';
			if (!hash_equals($csrf_token, (string)$posted_csrf)) {
				$errors['_form'] = 'Invalid session. Please try again.';
			} else {
				$email    = (string)($_POST['email'] ?? '');
				$password = (string)($_POST['password'] ?? '');
				$remember = isset($_POST['remember']) && $_POST['remember'] === '1';

				$old['email']    = $email;
				$old['remember'] = $remember ? '1' : '';

				$res = login_user($email, $password);

				if ($res['ok'] ?? false) {
					// "Remember me" đơn giản: kéo dài lifetime session đã cấu hình trong config.php (đã set cookie params)
					// Nếu muốn Persistent Cookie riêng, bạn có thể set thêm tại đây.

					// Redirect sau khi login
					header('Location: ' . BASE_URL);
					exit;
				}
				$errors = $res['errors'] ?? ['_form' => 'Login failed. Please try again.'];
			}
		}

		// Render view
		$view_file = __DIR__ . '/../../resources/views/login.php';
		require __DIR__ . '/../../resources/views/layout.php';
	}
}
