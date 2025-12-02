<?php
// app/controllers/StaffController.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/auth.php';
require_once __DIR__ . '/../models/staff_moderation.php';

final class StaffController {
	/** GET /staff */
	public function index(): void
	{
		$baseUrl = defined('BASE_URL') ? BASE_URL : '/';

		require_auth();
		$me = current_user();

		// Chỉ staff hoặc admin mới vào được
		if (!$me || (!is_staff() && !is_admin())) {
			header('Location: ' . $baseUrl);
			exit;
		}

		// Flash from session
		$flash = $_SESSION['flash'] ?? [];
		unset($_SESSION['flash']);

		// CSRF token
		if (empty($_SESSION['csrf_token'])) {
			$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
		}
		$csrf_token = $_SESSION['csrf_token'];

		// Stats
		$stats = staff_dashboard_stats();

		// Pending jobs
		$pendingJobs = staff_pending_jobs(10);

		// Recent actions for this staff
		$recentActions = staff_recent_actions_for_staff((int)$me['id'], 10);

		$errors = [];
		$roleName = user_role_name((int)$me['id']) ?? null;

		// SEO / meta
		$pageTitle = 'Staff moderation – Maiko Job Site';
		$pageDesc  = 'Moderation dashboard for staff and admin to review job postings.';
		$canonical = $baseUrl . 'staff';
		$ogImage   = $baseUrl . 'assets/og/staff-dashboard.jpg';

		$active = 'staff';

		$view_file = __DIR__ . '/../../resources/views/staff.php';
		require __DIR__ . '/../../resources/views/layout.php';
	}

	/** POST /staff/jobs/approve */
	public function approveJob(): void {
		$this->handleJobAction('approve');
	}

	/** POST /staff/jobs/reject */
	public function rejectJob(): void {
		$this->handleJobAction('reject');
	}

	/**
	 * Hàm dùng chung cho approve / reject (sau này có thể dùng deactivate/reactivate)
	 */
	private function handleJobAction(string $action_type): void {
		$baseUrl = defined('BASE_URL') ? BASE_URL : '/';

		require_auth();
		$me = current_user();

		if (!$me || (!is_staff() && !is_admin())) {
			header('Location: ' . $baseUrl);
			exit;
		}

		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			header('Location: ' . $baseUrl . 'staff');
			exit;
		}

		// CSRF check
		$token = $_POST['csrf_token'] ?? '';
		if (empty($_SESSION['csrf_token']) || !$token || !hash_equals($_SESSION['csrf_token'], $token)) {
			$_SESSION['flash'] = [
				'error' => 'Invalid form token. Please try again.',
			];
			header('Location: ' . $baseUrl . 'staff');
			exit;
		}

		$job_id_raw = $_POST['job_id'] ?? '';
		if (!ctype_digit((string)$job_id_raw)) {
			$_SESSION['flash'] = [
				'error' => 'Invalid job id.',
			];
			header('Location: ' . $baseUrl . 'staff');
			exit;
		}

		$job_id = (int)$job_id_raw;
		$staff_id = (int)$me['id'];

		$result = staff_moderate_job($staff_id, $job_id, $action_type);

		if ($result['ok']) {
			$msg = $action_type === 'approve'
				? 'Job has been approved and is now public.'
				: 'Job has been rejected successfully.';
			$_SESSION['flash'] = ['success' => $msg];
		} else {
			$_SESSION['flash'] = [
				'error' => $result['error'] ?? 'Unable to process this action.',
			];
		}

		header('Location: ' . $baseUrl . 'staff');
		exit;
	}
}
