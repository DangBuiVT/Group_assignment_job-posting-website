<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';

class AboutController {
	public function index(): void {
		// SEO meta
		$pageTitle = 'About Maiko Job Site';
		$pageDesc  = 'Maiko Job Site is a learning-focused recruitment platform with multiple roles (admin, staff, employer, candidate) built on a clean MVC PHP structure.';
		
		// Canonical & OG URL
		$scheme   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
		$host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
		$basePath = rtrim(BASE_URL, '/');
		$canonical = $scheme . '://' . $host . $basePath . '/about';

		// Ảnh OG (tuỳ bạn có file này hay không, chỉnh lại path cho đúng)
		$ogImage = $basePath . '/images/maiko-og.png';

		// View chính
		$view_file = __DIR__ . '/../../resources/views/about.php';

		// Render qua layout
		require __DIR__ . '/../../resources/views/layout.php';
	}
}
