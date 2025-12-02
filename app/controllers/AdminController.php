<?php
// app/controllers/AdminController.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/auth.php';
require_once __DIR__ . '/../models/admin.php';

final class AdminController {
	/** GET /admin */
	public function index(): void {
		$baseUrl = defined('BASE_URL') ? BASE_URL : '/';

		require_auth();
		$me = current_user();

		// Chỉ admin mới được vào
		if (!$me || !is_admin()) {
			header('Location: ' . $baseUrl);
			exit;
		}

		// Flash message
		$flash = $_SESSION['flash'] ?? [];
		unset($_SESSION['flash']);

		// CSRF token
		if (empty($_SESSION['csrf_token'])) {
			$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
		}
		$csrf_token = $_SESSION['csrf_token'];

		// Stats tổng
		$stats = admin_dashboard_stats();

		// Thống kê role
		$roleStats = admin_role_stats();

		// Job mới nhất
		$recentJobs = admin_recent_jobs(10);

		$recentCategories = admin_recent_categories(10);

		// Staff actions mới nhất
		$recentStaffActions = admin_recent_staff_actions(10);

		// Thông tin khác
		$errors   = [];
		$roleName = user_role_name((int)$me['id']) ?? 'admin';

		// SEO / meta
		$pageTitle = 'Admin dashboard – Maiko Job Site';
		$pageDesc  = 'Admin control panel for Maiko Job Site: users, employers, job postings and moderation.';
		$canonical = $baseUrl . 'admin';
		$ogImage   = $baseUrl . 'assets/og/admin-dashboard.jpg';

		$active   = 'admin';
		$view_file = __DIR__ . '/../../resources/views/admin.php';

		require __DIR__ . '/../../resources/views/layout.php';
	}
}
