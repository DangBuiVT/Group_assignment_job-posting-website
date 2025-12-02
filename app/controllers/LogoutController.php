<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/auth.php';

final class LogoutController {
	public function index(): void {
		logout_user();

		// Optional
		if (!empty($_SESSION['csrf_token'])) {
			unset($_SESSION['csrf_token']);
		}

		header('Location: ' . BASE_URL);
		exit;
	}
}
