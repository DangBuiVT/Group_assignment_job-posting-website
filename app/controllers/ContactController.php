<?php
// app/controllers/ContactController.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/feedbacks.php';
require_once __DIR__ . '/../models/auth.php';

class ContactController {
	public function index(): void {
		$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

		// Lấy flash từ session nếu có
		$flash = $_SESSION['flash'] ?? [];
		unset($_SESSION['flash']);

		$errors = [];
		$old    = [];

		// Đảm bảo có CSRF token
		if (empty($_SESSION['csrf_token'])) {
			$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
		}
		$csrf_token = $_SESSION['csrf_token'];

		if ($method === 'POST') {
			// CSRF check
			$posted_token = $_POST['csrf_token'] ?? '';
			if (!hash_equals($csrf_token, $posted_token)) {
				$errors['_form'] = 'Invalid CSRF token. Please reload the page and try again.';
			} else {
				$name    = $_POST['name']    ?? '';
				$email   = $_POST['email']   ?? '';
				$subject = $_POST['subject'] ?? '';
				$message = $_POST['message'] ?? '';

				$old = [
					'name'    => $name,
					'email'   => $email,
					'subject' => $subject,
					'message' => $message,
				];

				$result = feedbacks_create($name, $email, $subject, $message);
				if ($result['ok']) {
					$_SESSION['flash'] = [
						'success' => 'Thank you for your feedback. Our staff will review your message.'
					];
					// Sau khi gửi thành công thì redirect để tránh resubmit
					header('Location: ' . BASE_URL . 'contact');
					exit;
				} else {
					$errors = $result['errors'] ?? ['_form' => 'Unable to send your message.'];
				}
			}
		}

		// Data cho view + layout
		$pageTitle = 'Contact – Maiko Job Site';
		$pageDesc  = 'Send feedback or report an issue to the Maiko Job Site staff team.';
		$canonical = BASE_URL . 'contact';
		$ogImage   = BASE_URL . 'images/og-default.png';

		$view_file = __DIR__ . '/../../resources/views/contact.php';

		// Các biến truyền xuống view
		$me       = current_user();
		$roleName = $me ? user_role_name((int)$me['id']) : null;

		// Bao gồm layout
		require __DIR__ . '/../../resources/views/layout.php';
	}
}
