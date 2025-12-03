<?php
// app/controllers/EmployerDetailsController.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/auth.php';
require_once __DIR__ . '/../models/employers.php';

class EmployerDetailController {
	public function index(): void {
		$baseUrl = defined('BASE_URL') ? BASE_URL : '/';

		$slug = isset($_GET['slug']) ? trim((string)$_GET['slug']) : '';
		$employer = null;
		$jobs     = [];

		$me       = current_user();
		$roleName = $me ? user_role_name((int)$me['id']) : null;
		$currentUid = $me ? (int)$me['id'] : 0;

		if ($slug !== '') {
			$employer = employer_find_by_slug_with_stats($slug);
		}

		// Không tìm thấy -> 404
		if (!$employer) {
			header("Location: /not-found");
			exit;
			/* http_response_code(404); */
			/**/
			/* $pageTitle = 'Employer not found - Maiko Job Site'; */
			/* $pageDesc  = 'The employer profile you are looking for does not exist or is no longer available.'; */
			/* $canonical = $baseUrl . 'employer-detail'; */
			/* $ogImage   = $baseUrl . 'images/og-default-employer.png'; */
			/**/
			/* $view_file = __DIR__ . '/../../resources/views/employer-detail.php'; */
			/* $flash     = []; */
			/* $errors    = []; */
			/* $jobs      = []; */
			/**/
			/* require __DIR__ . '/../../resources/views/layout.php'; */
		}

		// Quyền xem: jobs trong profile
		$isAdminOrStaff  = in_array($roleName, ['admin', 'staff'], true);
		$isOwnerEmployer = ($roleName === 'employer' && $currentUid === (int)$employer['user_id']);

		$includeAllJobs = $isAdminOrStaff || $isOwnerEmployer;
		$jobs = employer_find_jobs_for_profile((int)$employer['id'], $includeAllJobs, 10);

		// SEO
		$companyName = $employer['company_name'] ?? 'Employer';
		$shortDesc   = $employer['description']   ?? '';
		$location    = $employer['contact_email'] ?? '';
		$logo        = $employer['logo_url']      ?? '';

		$pageTitle = $companyName . ' – Employer profile – Maiko Job Site';
		$pageDesc  = $shortDesc
			? mb_substr(strip_tags($shortDesc), 0, 150) . '…'
			: ($companyName . ' is hiring on Maiko Job Site. View company profile and open positions.');
		$canonical = $baseUrl . 'employer-detail?slug=' . urlencode($slug);
		$ogImage   = $logo ?: ($baseUrl . 'images/og-default-employer.png');

		$view_file = __DIR__ . '/../../resources/views/employer-detail.php';
		$flash     = [];
		$errors    = [];
		// truyền cho view:
		$employer  = $employer;
		$jobs      = $jobs;
		$me        = $me;
		$roleName  = $roleName;

		require __DIR__ . '/../../resources/views/layout.php';
	}
}
