<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/jobs.php';

final class HomeController {
	/**
	 * Trang chủ
	 * - Lấy jobs mới nhất
	 * - Set meta SEO cơ bản
	 * - Render layout + view
	 */
	public function index(): void {
		$pdo = db();

		// Dữ liệu nội dung
		$call    = "Hire smarter. Hire faster.";
		$subcall = "Talents are everywhere - connect with verified employers and standout candidates in minutes.";

		$jobs  = jobs_recent($pdo, 8);        // danh sách job mới
		$stats = jobs_stats($pdo);            // tuỳ dùng/không

		// Meta SEO (tùy chỉnh theo domain của bạn)
		$baseUrl = "http://localhost:8000";
		$canonical = $baseUrl . ($_SERVER['REQUEST_URI'] ?? '/');
		$ogImage   = $baseUrl . '/images/maiko.jpg';
		$pageTitle = 'Maiko Job Site – Find your best people!';
		$pageDesc  = 'Browse the latest jobs and discover top talents. Post jobs and hire faster with Maiko.';

		// Biến active cho header
		$active    = 'home';

		// View file (chỉ nội dung body)
		$view_file = __DIR__ . '/../../resources/views/home.php';

		// Biến để view dùng (scope địa phương -> extract trong layout hoặc require trực tiếp)
		// Ở đây dùng require layout và để view sử dụng các biến đã set.
		require __DIR__ . '/../../resources/views/layout.php';
	}
}
