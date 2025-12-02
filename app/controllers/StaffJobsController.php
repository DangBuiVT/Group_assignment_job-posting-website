<?php
// app/controllers/StaffJobsController.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/auth.php';
require_once __DIR__ . '/../models/jobs.php';
require_once __DIR__ . '/../models/job_categories.php';
require_once __DIR__ . '/../models/staff_actions.php';

class StaffJobsController {

	/** List + filter jobs cho staff: /staff-jobs */
	public function index(): void {
		require_auth();
		if (!is_staff() && !is_admin()) {
			header('Location: ' . BASE_URL);
			exit;
		}

		$me = current_user();

		// Query params
		$q           = isset($_GET['q']) ? trim((string)$_GET['q']) : '';
		$status      = isset($_GET['status']) ? trim((string)$_GET['status']) : '';
		$category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
		$page        = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
		$perPage     = 10;

		$filters = [
			'q'           => $q,
			'status'      => $status !== '' ? $status : null,
			'category_id' => $category_id > 0 ? $category_id : null,
		];

		$totalJobs  = staff_jobs_count($filters);
		$totalPages = (int)max(1, ceil($totalJobs / $perPage));
		if ($page > $totalPages) $page = $totalPages;
		$offset = ($page - 1) * $perPage;

		$jobs       = staff_jobs_search($filters, $perPage, $offset);
		$categories = job_categories_all(db()); // đã có trong job_categories.php

		$flash  = $_SESSION['flash'] ?? [];
		unset($_SESSION['flash']);

		$pageTitle = 'Staff Jobs – Maiko Job Site';
		$pageDesc  = 'Browse and review all job postings as staff.';
		$canonical = BASE_URL . 'staff-jobs';
		$ogImage   = BASE_URL . 'images/og-default.png';

		$view_file = __DIR__ . '/../../resources/views/staff-jobs.php';
		$search         = $q;
		$statusFilter   = $status;
		$categoryFilter = $category_id;

		require __DIR__ . '/../../resources/views/layout.php';
	}

	/** Chỉnh sửa job: /staff-jobs-edit?id=.. */
	public function edit(): void {
		require_auth();
		if (!is_staff() && !is_admin()) {
			header('Location: ' . BASE_URL);
			exit;
		}

		$me    = current_user();
		$errors = [];
		$flash  = $_SESSION['flash'] ?? [];
		unset($_SESSION['flash']);

		$jobId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
		if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['job_id'])) {
			$jobId = (int)$_POST['job_id'];
		}

		if ($jobId <= 0) {
			$_SESSION['flash'] = ['error' => 'Job not found.'];
			header('Location: ' . BASE_URL . 'staff-jobs');
			exit;
		}

		$job = staff_job_find_for_edit($jobId);
		if (!$job) {
			$_SESSION['flash'] = ['error' => 'Job not found.'];
			header('Location: ' . BASE_URL . 'staff-jobs');
			exit;
		}

		// CSRF token
		if (empty($_SESSION['csrf_token'])) {
			$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
		}
		$csrf_token = $_SESSION['csrf_token'];

		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			// Check CSRF
			$token = $_POST['csrf_token'] ?? '';
			if (!hash_equals($csrf_token, $token)) {
				$errors['_form'] = 'Invalid security token. Please reload and try again.';
			} else {
				// Lấy dữ liệu form
				$title        = trim((string)($_POST['title'] ?? ''));
				$category_id  = (int)($_POST['category_id'] ?? 0);
				$location     = trim((string)($_POST['location'] ?? ''));
				$salary_raw   = trim((string)($_POST['salary'] ?? ''));
				$deadline     = trim((string)($_POST['deadline'] ?? ''));
				$description  = trim((string)($_POST['description'] ?? ''));
				$requirements = trim((string)($_POST['requirements'] ?? ''));

				// Validate
				if ($title === '' || mb_strlen($title) < 3) {
					$errors['title'] = 'Title must be at least 3 characters.';
				}
				if ($location === '') {
					$errors['location'] = 'Location is required.';
				}
				if ($category_id <= 0) {
					$errors['category_id'] = 'Please select a job category.';
				}

				$salary = null;
				if ($salary_raw !== '') {
					if (!is_numeric($salary_raw) || (float)$salary_raw < 0) {
						$errors['salary'] = 'Salary must be a non-negative number.';
					} else {
						$salary = number_format((float)$salary_raw, 2, '.', '');
					}
				}

				if ($deadline !== '') {
					$dt = \DateTime::createFromFormat('Y-m-d', $deadline);
					if (!$dt || $dt->format('Y-m-d') !== $deadline) {
						$errors['deadline'] = 'Invalid date format.';
					}
				}

				if ($description === '') {
					$errors['description'] = 'Description is required.';
				}

				// Nếu không lỗi -> cập nhật
				if (!$errors) {
					$ok = staff_job_update($jobId, [
						'title'        => $title,
						'category_id'  => $category_id,
						'location'     => $location,
						'salary'       => $salary ?? '',
						'deadline'     => $deadline,
						'description'  => $description,
						'requirements' => $requirements,
						'status'       => $job['status'],
					]);

					if ($ok) {
						// Log action edit
						staff_log_action((int)$me['id'], $jobId, 'edit');

						$_SESSION['flash'] = ['success' => 'Job updated successfully.'];
						header('Location: ' . BASE_URL . 'staff-jobs-edit?id=' . $jobId);
						exit;
					} else {
						$errors['_form'] = 'Failed to update job. Please try again.';
					}
				}

				// Gộp lại để hiển thị lại form với dữ liệu POST
				$job = array_merge($job, [
					'title'        => $title,
					'category_id'  => $category_id,
					'location'     => $location,
					'salary'       => $salary ?? $salary_raw,
					'deadline'     => $deadline,
					'description'  => $description,
					'requirements' => $requirements,
				]);
			}
		}

		$categories = job_categories_all(db());

		$pageTitle = 'Edit Job – Staff – Maiko Job Site';
		$pageDesc  = 'Edit job posting as staff.';
		$canonical = BASE_URL . 'staff-jobs-edit?id=' . $jobId;
		$ogImage   = BASE_URL . 'images/og-default.png';

		$view_file = __DIR__ . '/../../resources/views/staff-jobs-edit.php';

		require __DIR__ . '/../../resources/views/layout.php';
	}
}
