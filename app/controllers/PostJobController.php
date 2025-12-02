<?php
// app/controllers/PostJobController.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/auth.php';
require_once __DIR__ . '/../models/employers.php';
require_once __DIR__ . '/../models/jobs.php';

final class PostJobController {
	public function index(): void {
		$baseUrl = "http://localhost:8000";

		// Chỉ employer đã login mới được post job
		require_auth();
		$me = current_user();
		if (!is_employer()) {
			// Nếu không phải employer thì đưa về trang chủ (hoặc 403 tuỳ bạn)
			header('Location: ' . $baseUrl);
			exit;
		}

		// Lấy employer profile
		$employer = employer_find_by_user_id((int)$me['id']);
		if (!$employer) {
			// Nếu chưa có profile employer thì có thể redirect sang trang setup
			// Tạm thời đưa về /employer với message
			$errors  = ['_form' => 'Please complete your company profile before posting a job.'];
			$flash   = ['error' => 'Please complete your company profile before posting a job.'];
			$old     = [];
			$categories = job_categories_all();

			$pageTitle = 'Post Job – Maiko Job Site';
			$pageDesc  = 'Create a new job posting on Maiko Job Site.';
			$canonical = $baseUrl . 'post-job';
			$ogImage   = $baseUrl . 'assets/og/post-job.jpg';
			$active    = 'employer';

			// chuẩn bị CSRF token
			if (empty($_SESSION['csrf_token'])) {
				$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
			}
			$csrf_token = $_SESSION['csrf_token'];

			$view_file = __DIR__ . '/../views/employer/post_job.php';
			require __DIR__ . '/../views/layout.php';
			return;
		}

		$errors = [];
		$flash  = [];
		$old    = [];

		// CSRF token
		if (empty($_SESSION['csrf_token'])) {
			$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
		}
		$csrf_token = $_SESSION['csrf_token'];

		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$old = $_POST;

			// Check CSRF
			$token = $_POST['csrf_token'] ?? '';
			if (!$token || !hash_equals($_SESSION['csrf_token'], $token)) {
				$errors['_form'] = 'Invalid form token. Please try again.';
			} else {
				// Gọi model để validate + insert
				$result = job_create_for_employer((int)$employer['id'], $_POST);
				if ($result['ok']) {
					$flash['success'] = 'Your job has been submitted for review. It will go live after approval.';
					$old = []; // reset form
					// tạo token mới sau khi submit thành công
					$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
					$csrf_token = $_SESSION['csrf_token'];
				} else {
					$errors = $result['errors'] ?? ['_form' => 'Could not create job.'];
				}
			}
		}

		// Load danh sách categories cho select
		$categories = job_categories_all();

		// SEO meta
		$pageTitle = 'Post Job – Maiko Job Site';
		$pageDesc  = 'Create a new job posting on Maiko Job Site.';
		$canonical = $baseUrl . 'post-job';
		$ogImage   = $baseUrl . 'assets/og/post-job.jpg';

		$active = 'employer';

		// Biến sẽ dùng trong view post_job.php
		$view_file = __DIR__ . '/../../resources/views/post-job.php';
		require __DIR__ . '/../../resources/views/layout.php';
	}
}
