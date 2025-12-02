<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/auth.php';

class TermsController {
	public function index(): void {
		$pageTitle = 'Terms & Conditions – Maiko Job Site';
		$pageDesc  = 'Terms & Conditions of Maiko Job Site: user roles, acceptable use, job posting rules, privacy and liability.';
		$canonical = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http')
			. '://' . $_SERVER['HTTP_HOST']
			. rtrim(BASE_URL, '/')
			. '/terms';

		$ogImage = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http')
			. '://' . $_SERVER['HTTP_HOST']
			. BASE_URL . 'images/og-maiko-job-site.png';

		// View file
		$view_file = __DIR__ . '/../../resources/views/terms.php';

		// Render qua layout chung
		require __DIR__ . '/../../resources/views/layout.php';
	}
}
