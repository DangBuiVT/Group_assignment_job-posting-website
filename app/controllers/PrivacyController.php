<?php
// app/controllers/PrivacyController.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/auth.php';

class PrivacyController {
	public function index(): void {
		$pageTitle = 'Privacy Policy - Maiko Job Site';
		$pageDesc  = 'Privacy Policy of Maiko Job Site: how we collect, use, protect, and share your data as candidates and employers.';
		$canonical = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http')
			. '://' . $_SERVER['HTTP_HOST']
			. rtrim(BASE_URL, '/')
			. '/privacy';

		$ogImage = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http')
			. '://' . $_SERVER['HTTP_HOST']
			. BASE_URL . 'images/og-maiko-job-site.png';

		$view_file = __DIR__ . '/../../resources/views/privacy.php';

		require __DIR__ . '/../../resources/views/layout.php';
	}
}
