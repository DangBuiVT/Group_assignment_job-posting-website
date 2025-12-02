<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/auth.php';
require_once __DIR__ . '/../models/employers.php';
require_once __DIR__ . '/../models/jobs.php';

final class EmployerJobController {
	/** GET /employer/jobs */
	public function index(): void {
		$baseUrl = defined('BASE_URL') ? BASE_URL : '/';

		// Bắt buộc login + role employer
		require_auth();
		$me = current_user();
		if (!is_employer()) {
			header('Location: ' . $baseUrl);
			exit;
		}

		// Employer profile
		$employer = employer_find_by_user_id((int)$me['id']);
		if (!$employer) {
			$flash = [
				'error' => 'Please complete your company profile before managing job postings.',
			];
			$jobs        = [];
			$categories  = job_categories_all();
			$errors      = [];
			$search      = '';
			$status      = '';
			$category_id = '';
			$page        = 1;
			$totalPages  = 1;
			$totalJobs   = 0;

			if (empty($_SESSION['csrf_token'])) {
				$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
			}
			$csrf_token = $_SESSION['csrf_token'];

			$canonical = $baseUrl . ($_SERVER['REQUEST_URI'] ?? '');
			$pageTitle = 'Your jobs – Maiko Job Site';
			$pageDesc  = 'Manage your job postings on Maiko Job Site.';
			$ogImage   = $baseUrl . 'assets/og/employer-jobs.jpg';
			$active    = 'employer';

			$view_file = __DIR__ . '/../views/employer/jobs_index.php';
			require __DIR__ . '/../views/layout.php';
			return;
		}

		// Lấy flash từ session (nếu có)
		$flash = $_SESSION['flash'] ?? [];
		unset($_SESSION['flash']);

		// CSRF token
		if (empty($_SESSION['csrf_token'])) {
			$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
		}
		$csrf_token = $_SESSION['csrf_token'];

		$errors = [];

		// Filters từ query string
		$search      = isset($_GET['q']) ? trim((string)$_GET['q']) : '';
		$status      = isset($_GET['status']) ? trim((string)$_GET['status']) : '';
		$category_id = isset($_GET['category_id']) ? trim((string)$_GET['category_id']) : '';

		$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
		if ($page < 1) $page = 1;

		$perPage = 10;

		$catIdInt = null;
		if ($category_id !== '' && ctype_digit($category_id)) {
			$catIdInt = (int)$category_id;
		}

		$employer_id = (int)$employer['id'];

		$totalJobs = employer_jobs_count_with_filters(
			$employer_id,
			$search,
			$status,
			$catIdInt
		);

		$totalPages = max(1, (int)ceil($totalJobs / $perPage));
		if ($page > $totalPages) {
			$page = $totalPages;
		}
		$offset = ($page - 1) * $perPage;

		$jobs = [];
		if ($totalJobs > 0) {
			$jobs = employer_jobs_find_with_filters(
				$employer_id,
				$search,
				$status,
				$catIdInt,
				$perPage,
				$offset
			);
		}

		$categories = job_categories_all();

		// SEO/meta
		$pageTitle = 'Your job postings – Maiko Job Site';
		$pageDesc  = 'Review and manage all job postings created by your company.';
		$canonical = $baseUrl . '/employer/jobs';
		$ogImage   = $baseUrl . 'assets/og/employer-jobs.jpg';

		$active = 'employer';

		$view_file = __DIR__ . '/../../resources/views/employer-jobs.php';
		require __DIR__ . '/../../resources/views/layout.php';
	}

	/** POST /employer/jobs/delete */
	public function delete(): void {
		$baseUrl = defined('BASE_URL') ? BASE_URL : '/';

		require_auth();
		$me = current_user();
		if (!is_employer()) {
			header('Location: ' . $baseUrl);
			exit;
		}

		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			header('Location: ' . $baseUrl . 'employer-jobs');
			exit;
		}

		// CSRF check
		$token = $_POST['csrf_token'] ?? '';
		if (empty($_SESSION['csrf_token']) || !$token || !hash_equals($_SESSION['csrf_token'], $token)) {
			$_SESSION['flash'] = [
				'error' => 'Invalid form token. Please try again.',
			];
			header('Location: ' . $baseUrl . 'employer-jobs');
			exit;
		}

		$slug = trim((string)($_POST['slug'] ?? ''));
		if ($slug === '') {
			$_SESSION['flash'] = [
				'error' => 'Missing job identifier.',
			];
			header('Location: ' . $baseUrl . 'employer-jobs');
			exit;
		}

		$employer = employer_find_by_user_id((int)$me['id']);
		if (!$employer) {
			$_SESSION['flash'] = [
				'error' => 'Employer profile not found.',
			];
			header('Location: ' . $baseUrl . 'employer-jobs');
			exit;
		}

		$employer_id = (int)$employer['id'];

		$ok = employer_job_delete_by_slug($employer_id, $slug);

		if ($ok) {
			$_SESSION['flash'] = [
				'success' => 'Job has been deleted successfully.',
			];
		} else {
			$_SESSION['flash'] = [
				'error' => 'Unable to delete this job. It may not exist or may not belong to your account.',
			];
		}

		header('Location: ' . $baseUrl . 'employer-jobs');
		exit;
	}
}
