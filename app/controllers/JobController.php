<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/jobs.php';
require_once __DIR__ . '/../models/auth.php';

final class JobController {
	public function index(): void {
		$baseUrl = "http://localhost:8000";

		// --- Lấy query params ---
		$page  = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
		$query = isset($_GET['q']) ? trim((string)$_GET['q']) : '';
		$cat   = isset($_GET['category']) ? trim((string)$_GET['category']) : null;
		$sort  = isset($_GET['sort']) ? trim((string)$_GET['sort']) : 'recent';

		// Giới hạn sort hợp lệ
		$allowedSort = ['recent', 'salary_desc', 'deadline_asc'];
		if (!in_array($sort, $allowedSort, true)) {
			$sort = 'recent';
		}

		$perPage = 10;
		$offset  = ($page - 1) * $perPage;

		// --- Lấy categories (sidebar, filter) ---
		$categories = job_categories_all();

		// --- Lấy jobs + total ---
		$totalJobs = jobs_count_with_filters($query, $cat);
		$totalPages = max(1, (int)ceil($totalJobs / $perPage));

		// Nếu page > totalPages thì đưa về page cuối
		if ($page > $totalPages) {
			$page   = $totalPages;
			$offset = ($page - 1) * $perPage;
		}

		$jobs = jobs_find_with_filters($query, $cat, $sort, $perPage, $offset);

		// --- SEO meta ---
		$pageTitle = 'Jobs – Maiko Job Site';
		if ($query) {
			$pageTitle = 'Jobs – Search: ' . $query . ' - Maiko Job Site';
		}
		$pageDesc  = 'Browse and search job opportunities from verified employers on Maiko Job Site.';
		$canonical = $baseUrl . ($_SERVER['REQUEST_URI'] ?? '/');
		$ogImage   = $baseUrl . 'assets/og/maiko-jobs.jpg';

		$active = 'jobs';

		// --- Biến cho view ---
		$currentCategorySlug = $cat;

		$view_file = __DIR__ . '/../../resources/views/jobs.php';
		require __DIR__ . '/../../resources/views/layout.php';
	}
}
