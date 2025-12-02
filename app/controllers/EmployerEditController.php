<?php
// app/controllers/EmployerEditController.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/auth.php';
require_once __DIR__ . '/../models/employers.php';
require_once __DIR__ . '/../models/jobs.php';

final class EmployerEditController {
	public function index(): void {
		$baseUrl = defined('BASE_URL') ? BASE_URL : '/';

		// Bắt buộc login
		require_auth();
		$me = current_user();
		if (!is_employer()) {
			header('Location: ' . $baseUrl);
			exit;
		}

		// Lấy slug từ query
		$slug = isset($_GET['slug']) ? trim((string)$_GET['slug']) : '';
		/* if ($slug === '') { */
		/* 	$_SESSION['flash'] = [ */
		/* 		'error' => 'Missing job identifier.', */
		/* 	]; */
		/* 	header('Location: ' . $baseUrl . 'employer/jobs'); */
		/* 	exit; */
		/* } */

		// Lấy employer profile
		$employer = employer_find_by_user_id((int)$me['id']);
		if (!$employer) {
			$_SESSION['flash'] = [
				'error' => 'Employer profile not found. Please complete your company profile first.',
			];
			header('Location: ' . $baseUrl . 'employer');
			exit;
		}

		$employer_id = (int)$employer['id'];

		// Lấy flash nếu có (từ redirect trước đó)
		$flash = $_SESSION['flash'] ?? [];
		unset($_SESSION['flash']);

		// CSRF token
		if (empty($_SESSION['csrf_token'])) {
			$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
		}
		$csrf_token = $_SESSION['csrf_token'];

		$errors = [];
		$old    = [];

		// Load categories
		$categories = job_categories_all();

		// Luôn lấy job hiện tại để đảm bảo tồn tại
		$job = employer_job_find_by_slug($employer_id, $slug);
		if (!$job) {
			$_SESSION['flash'] = [
				'error' => 'Job not found or you do not have permission to edit this job.',
			];
			header('Location: ' . $baseUrl . 'employer/jobs');
			exit;
		}

		// POST: update job
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$old = $_POST;

			// Check CSRF
			$token = $_POST['csrf_token'] ?? '';
			if (!$token || !hash_equals($_SESSION['csrf_token'], $token)) {
				$errors['_form'] = 'Invalid form token. Please try again.';
			} else {
				$result = job_update_for_employer($employer_id, $slug, $_POST);
				if ($result['ok']) {
					// Flash & redirect tránh resubmit
					$_SESSION['flash'] = [
						'success' => 'Job has been updated successfully.',
					];
					header('Location: ' . $baseUrl . 'employer-edit?slug=' . urlencode($slug));
					exit;
				} else {
					$errors = $result['errors'] ?? ['_form' => 'Could not update job.'];
					// job trong DB có thể chưa đổi, vẫn dùng $job cũ làm fallback;
					// form sẽ hiển thị theo $old.
				}
			}
		}

		// SEO/meta
		$pageTitle = 'Edit job – Maiko Job Site';
		$pageDesc  = 'Update details of your job posting on Maiko Job Site.';
		$canonical = $baseUrl . 'employer-edit?slug=' . urlencode($slug);
		$ogImage   = $baseUrl . 'assets/og/employer-edit-job.jpg';

		$active = 'employer';

		// File view: edit_job.php (bạn đã có ở bước trước)
		$view_file = __DIR__ . '/../../resources/views/employer-edit.php';
		require __DIR__ . '/../../resources/views/layout.php';
	}
}
