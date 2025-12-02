<?php
// app/controllers/EmployerController.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/auth.php';
require_once __DIR__ . '/../models/employers.php';

final class EmployerController {
	public function index(): void {
		$baseUrl = "http://localhost:8000";

		// Phải đăng nhập mới vào được /employer
		require_auth();
		$me = current_user();

		// Chỉ cho role employer, các role khác redirect về home (hoặc 403 tuỳ bạn)
		if (!is_employer()) {
			header('Location: ' . $baseUrl);
			exit;
		}

		$user_id  = (int)$me['id'];
		$employer = employer_find_by_user_id($user_id);

		// Nếu chưa có profile employer -> có thể redirect sang trang setup,
		// ở đây tạm thời cho stats = 0 và jobs rỗng.
		if ($employer) {
			$stats      = employer_job_stats((int)$employer['id']);
			$recentJobs = employer_recent_jobs((int)$employer['id'], 5);
		} else {
			$stats      = ['total' => 0, 'active' => 0, 'pending' => 0, 'inactive' => 0];
			$recentJobs = [];
		}

		// SEO + header info
		$pageTitle = 'Employer Dashboard – Maiko Job Site';
		$pageDesc  = 'Manage your company profile and job postings on Maiko Job Site.';
		$canonical = $baseUrl . ($_SERVER['REQUEST_URI'] ?? '/');
		$ogImage   = $baseUrl . 'assets/og/employer-dashboard.jpg';

		$active = 'employer';

		// View file
		$view_file = __DIR__ . '/../../resources/views/employer.php';

		require __DIR__ . '/../../resources/views/layout.php';
	}
}
