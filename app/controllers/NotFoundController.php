<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';

class NotFoundController {
	public function index(): void {
		$baseUrl = defined('BASE_URL') ? BASE_URL : '/';

		// Meta cho trang 404
		$pageTitle = 'Page not found – Maiko Job Site';
		$pageDesc  = 'The page you are looking for could not be found on Maiko Job Site.';
		$canonical = ''; // hoặc URL hiện tại nếu bạn muốn set
		$ogImage   = $baseUrl . 'images/not-found.jpg';

		// File view chính
		$view_file = __DIR__ . '/../../resources/views/not-found.php';

		require __DIR__ . '/../../resources/views/layout.php';
	}
}
