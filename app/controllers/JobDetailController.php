<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/auth.php';
require_once __DIR__ . '/../models/jobs.php';

class JobDetailController {
	public function index(): void {
		$baseUrl = defined('BASE_URL') ? BASE_URL : '/';

		// Lấy slug từ query: job-detail?slug=...
		$slug = isset($_GET['slug']) ? trim((string)$_GET['slug']) : '';
		$job  = null;
		$relatedJobs = [];

		$me       = current_user();
		$roleName = $me ? user_role_name((int)$me['id']) : null;

		if ($slug !== '') {
			$job = job_find_by_slug_with_relations($slug);
		}

		// Kiểm tra quyền xem nếu job tồn tại
		if ($job) {
			$status     = $job['status'] ?? 'pending';
			$ownerId    = (int)($job['employer_user_id'] ?? 0);
			$currentUid = $me ? (int)$me['id'] : 0;

			$isAdminOrStaff = in_array($roleName, ['admin', 'staff'], true);
			$isEmployerOwner = $roleName === 'employer' && $currentUid === $ownerId;

			// Public user chỉ được xem job approved
			if ($status !== 'approved' && !$isAdminOrStaff && !$isEmployerOwner) {
				$job = null;
			}
		}

		// Nếu không thấy job (hoặc không được xem) -> 404
		if (!$job) {
			http_response_code(404);

			$pageTitle  = 'Job not found – Maiko Job Site';
			$pageDesc   = 'The job you are looking for does not exist or is no longer available on Maiko Job Site.';
			$canonical  = $baseUrl . 'job-detail';
			$ogImage    = $baseUrl . 'images/og-default-job.png';
			$view_file  = __DIR__ . '/../views/job-detail.php';

			// Truyền biến tối thiểu
			$flash      = [];
			$errors     = [];
			$relatedJobs = [];
			$me         = $me;
			$roleName   = $roleName;

			require __DIR__ . '/../views/layout.php';
			return;
		}

		// Nếu có job -> lấy related
		$categoryId = (int)($job['category_id'] ?? 0);
		if ($categoryId > 0) {
			$relatedJobs = jobs_find_related_by_category($categoryId, (int)$job['id'], 5);
		}

		// SEO meta
		$title       = $job['title']         ?? 'Job detail';
		$companyName = $job['company_name']  ?? 'Company';
		$location    = $job['location']      ?? '';
		$logo        = $job['logo_url']      ?? '';

		$pageTitle = $title . ' – ' . $companyName . ' – Maiko Job Site';
		$pageDesc  = $companyName
			. ($location ? (' • ' . $location) : '')
			. ' – Discover full job description, requirements and how to apply on Maiko Job Site.';
		$canonical = $baseUrl . 'job-detail?slug=' . urlencode($slug);
		$ogImage   = $logo ?: ($baseUrl . 'images/og-default-job.png');

		// Biến cho view
		$view_file    = __DIR__ . '/../../resources/views/job-detail.php';
		$flash        = [];
		$errors       = [];
		$job          = $job;
		$relatedJobs  = $relatedJobs;
		$me           = $me;
		$roleName     = $roleName;

		require __DIR__ . '/../../resources/views/layout.php';
	}
}
