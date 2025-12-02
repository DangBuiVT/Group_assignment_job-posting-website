<?php
// app/controllers/StaffFeedbacksController.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/auth.php';
require_once __DIR__ . '/../models/feedbacks.php';

class StaffFeedbacksController {

	/**
	 * GET /staff-feedbacks
	 * Danh sách feedback + filter + phân trang
	 */
	public function index(): void {
		require_auth();
		if (!is_staff() && !is_admin()) {
			header('Location: ' . BASE_URL);
			exit;
		}

		$db     = db();
		$me     = current_user();
		$flash  = $_SESSION['flash'] ?? [];
		unset($_SESSION['flash']);
		$errors = [];

		// Lấy filter từ query string
		$search        = isset($_GET['q'])       ? trim((string)$_GET['q'])       : '';
		$emailFilter   = isset($_GET['email'])   ? trim((string)$_GET['email'])   : '';
		$subjectFilter = isset($_GET['subject']) ? trim((string)$_GET['subject']) : '';

		$page    = isset($_GET['page']) ? (int)$_GET['page'] : 1;
		$page    = max(1, $page);
		$perPage = 10;

		$result = feedbacks_search_paginated(
			$db,
			$search,
			$emailFilter,
			$subjectFilter,
			$page,
			$perPage
		);

		$feedbacks      = $result['rows'];
		$totalFeedbacks = $result['total'];
		$totalPages     = (int)max(1, ceil($totalFeedbacks / $perPage));

		$pageTitle = 'User Feedbacks – Staff – Maiko Job Site';
		$pageDesc  = 'View and filter feedback messages from users.';
		$canonical = BASE_URL . 'staff-feedbacks';
		$ogImage   = BASE_URL . 'images/og-default.png';

		$view_file = __DIR__ . '/../../resources/views/staff-feedbacks.php';
		require __DIR__ . '/../../resources/views/layout.php';
	}

	/**
	 * GET /staff-feedbacks-detail?id=...
	 * Xem 1 feedback chi tiết
	 */
	public function detail(): void {
		require_auth();
		if (!is_staff() && !is_admin()) {
			header('Location: ' . BASE_URL);
			exit;
		}

		$db     = db();
		$me     = current_user();
		$flash  = $_SESSION['flash'] ?? [];
		unset($_SESSION['flash']);
		$errors = [];

		$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
		if ($id <= 0) {
			$_SESSION['flash'] = ['error' => 'Feedback not found.'];
			header('Location: ' . BASE_URL . 'staff-feedbacks');
			exit;
		}

		$feedback = feedback_find_by_id($db, $id);
		if (!$feedback) {
			$_SESSION['flash'] = ['error' => 'Feedback not found.'];
			header('Location: ' . BASE_URL . 'staff-feedbacks');
			exit;
		}

		$pageTitle = 'Feedback detail – Staff – Maiko Job Site';
		$pageDesc  = 'Review a feedback message from user.';
		$canonical = BASE_URL . 'staff-feedbacks-detail?id=' . $id;
		$ogImage   = BASE_URL . 'images/og-default.png';

		$view_file = __DIR__ . '/../../resources/views/staff-feedbacks-detail.php';
		require __DIR__ . '/../../resources/views/layout.php';
	}
}
