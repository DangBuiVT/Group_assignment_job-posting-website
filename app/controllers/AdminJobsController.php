<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/auth.php';
require_once __DIR__ . '/../models/jobs.php';

/**
 * Controller cho /admin-jobs (quản lý job) dành cho admin/staff
 */
class AdminJobsController {
	/** Yêu cầu quyền admin hoặc staff */
	private function ensureStaffOrAdmin(): void {
		$me = current_user();
		if (!$me || (!is_admin() && !is_staff())) {
			// Không đủ quyền → đá về home
			header('Location: ' . BASE_URL);
			exit;
		}
	}

	/**
	 * GET /admin-jobs
	 * Hiển thị danh sách job với filter + pagination
	 */
	public function index(): void {
		$this->ensureStaffOrAdmin();

		// Lấy filter từ query
		$page       = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
		$perPage    = 20;

		$search     = trim($_GET['q']          ?? '');
		$status     = trim($_GET['status']     ?? '');
		$categoryId = $_GET['category_id']     ?? '';
		$categoryId = ($categoryId !== '' ? (int)$categoryId : null);

		// Gọi model để phân trang jobs
		$pagination = admin_jobs_paginate(
			$page,
			$perPage,
			$search,
			$status,
			$categoryId
		);

		$jobs       = $pagination['items'];
		$total      = $pagination['total'];
		$totalPages = $pagination['totalPages'];
		$page       = $pagination['page'];

		// Lấy toàn bộ category cho filter
		$categories = admin_job_categories_all_simple();

		// Flash & errors từ session
		$flash  = $_SESSION['flash']  ?? [];
		$errors = $_SESSION['errors'] ?? [];
		unset($_SESSION['flash'], $_SESSION['errors']);

		// Meta
		$pageTitle = 'Manage job postings – Maiko Job Site';
		$pageDesc  = 'Admin / staff interface to search, filter and moderate job postings.';
		$canonical = BASE_URL . 'admin-jobs';
		$ogImage   = BASE_URL . 'images/og-maiko.png';

		$view_file = __DIR__ . '/../../resources/views/admin-jobs.php';
		require __DIR__ . '/../../resources/views/layout.php';
	}

	/**
	 * POST /admin-jobs/status
	 * Đổi trạng thái job (approve/reject/deactivate/reactivate) + ghi staff_actions
	 */
	public function updateStatus(): void {
		$this->ensureStaffOrAdmin();

		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			header('Location: ' . BASE_URL . 'admin-jobs');
			exit;
		}

		// CSRF
		$token = $_POST['csrf_token'] ?? '';
		if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
			$_SESSION['flash'] = ['error' => 'Invalid CSRF token. Please try again.'];
			header('Location: ' . BASE_URL . 'admin-jobs');
			exit;
		}

		$jobId      = isset($_POST['job_id']) ? (int)$_POST['job_id'] : 0;
		$actionType = trim($_POST['action_type'] ?? '');

		if ($jobId <= 0 || $actionType === '') {
			$_SESSION['flash']  = ['error' => 'Missing job or action type.'];
			$_SESSION['errors'] = ['_form' => 'Please select a valid job and action.'];
			header('Location: ' . BASE_URL . 'admin-jobs');
			exit;
		}

		$me = current_user();
		if (!$me) {
			$_SESSION['flash'] = ['error' => 'Please log in again.'];
			header('Location: ' . BASE_URL . 'login');
			exit;
		}

		$staffId = (int)$me['id'];

		$res = admin_job_change_status($jobId, $staffId, $actionType);

		if (!$res['ok']) {
			$_SESSION['flash']  = ['error' => 'Could not update job status.'];
			$_SESSION['errors'] = $res['errors'] ?? ['_form' => 'Unknown error'];
		} else {
			$label = ucfirst($actionType);
			$_SESSION['flash'] = ['success' => "Job status updated via action: {$label}."];
		}

		// Quay lại trang admin-jobs (giữ nguyên filter thì bạn có thể custom thêm)
		header('Location: ' . BASE_URL . 'admin-jobs');
		exit;
	}
}
