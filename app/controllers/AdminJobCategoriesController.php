<?php
// app/controllers/AdminJobCategoriesController.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/auth.php';
require_once __DIR__ . '/../models/job_categories.php';

class AdminJobCategoriesController {
	private function ensureAdmin(): void {
		require_auth();
		if (!is_admin()) {
			header('Location: ' . BASE_URL);
			exit;
		}
	}

	private function render(array $data = []): void {
		$pageTitle = 'Manage job categories – Maiko Job Site';
		$pageDesc  = 'Admin page to manage job categories used across Maiko Job Site.';
		$canonical = BASE_URL . 'admin-job-categories';
		$ogImage   = BASE_URL . 'images/og-maiko.png'; // tuỳ bạn có ảnh hay không

		extract($data, EXTR_SKIP);

		$view_file = __DIR__ . '/../../resources/views/admin-job-categories.php';
		require __DIR__ . '/../../resources/views/layout.php';
	}

	public function index(): void {
		$this->ensureAdmin();

		$page   = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
		$search = trim($_GET['q'] ?? '');
		$perPage = 10;

		$result      = admin_job_categories_paginate($page, $perPage, $search);
		$categories  = $result['rows'];
		$totalRows   = $result['totalRows'];
		$totalPages  = max(1, (int)ceil($totalRows / $perPage));

		// Flash + errors (nếu có từ request trước)
		$flash  = $_SESSION['flash']  ?? [];
		$errors = $_SESSION['errors'] ?? [];

		unset($_SESSION['flash'], $_SESSION['errors']);

		$this->render(compact(
			'categories',
			'page',
			'totalPages',
			'search',
			'flash',
			'errors'
		));
	}

	/**
	 * POST /admin-job-categories/create
	 */
	public function create(): void {
		$this->ensureAdmin();

		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			header('Location: ' . BASE_URL . 'admin-job-categories');
			exit;
		}

		// CSRF
		$token = $_POST['csrf_token'] ?? '';
		if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
			$_SESSION['flash'] = ['error' => 'Invalid CSRF token.'];
			header('Location: ' . BASE_URL . 'admin-job-categories');
			exit;
		}

		$name = $_POST['name'] ?? '';
		$slug = $_POST['slug'] ?? '';

		$res = admin_job_category_create($name, $slug !== '' ? $slug : null);

		if (!$res['ok']) {
			// Lưu errors + giữ lại form state qua session (view dùng $_POST nhưng sau redirect sẽ mất;
			// để đơn giản, mình giữ errors + báo cho bạn tự giữ old input nếu cần).
			$_SESSION['errors'] = $res['errors'] ?? ['_form' => 'Failed to create category.'];
			$_SESSION['flash']  = ['error' => 'Could not create category. Please check the form.'];

			// Có thể lưu lại old input vào session nếu muốn:
			$_SESSION['old_cat_name'] = $name;
			$_SESSION['old_cat_slug'] = $slug;

			header('Location: ' . BASE_URL . 'admin-job-categories');
			exit;
		}

		$_SESSION['flash'] = ['success' => 'Category created successfully.'];
		header('Location: ' . BASE_URL . 'admin-job-categories');
		exit;
	}

	/**
	 * POST /admin-job-categories/delete
	 */
	public function delete(): void {
		$this->ensureAdmin();

		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			header('Location: ' . BASE_URL . 'admin-job-categories');
			exit;
		}

		// CSRF
		$token = $_POST['csrf_token'] ?? '';
		if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
			$_SESSION['flash'] = ['error' => 'Invalid CSRF token.'];
			header('Location: ' . BASE_URL . 'admin-job-categories');
			exit;
		}

		$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
		if ($id <= 0) {
			$_SESSION['flash'] = ['error' => 'Invalid category id.'];
			header('Location: ' . BASE_URL . 'admin-job-categories');
			exit;
		}

		$res = admin_job_category_delete($id);

		if (!$res['ok']) {
			$_SESSION['flash'] = ['error' => $res['error'] ?? 'Could not delete category.'];
		} else {
			$_SESSION['flash'] = ['success' => 'Category deleted successfully.'];
		}

		header('Location: ' . BASE_URL . 'admin-job-categories');
		exit;
	}

	// === Tuỳ chọn: skeleton cho edit/update nếu sau này bạn làm view riêng ===
	public function edit(): void {
		$this->ensureAdmin();

		$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

		if ($id <= 0) {
			$_SESSION['flash'] = ['error' => 'Invalid category id.'];
			header('Location: ' . BASE_URL . 'admin-job-categories');
			exit;
		}

		$category = admin_job_category_find($id);
		if (!$category) {
			$_SESSION['flash'] = ['error' => 'Category not found.'];
			header('Location: ' . BASE_URL . 'admin-job-categories');
			exit;
		}

		$flash  = $_SESSION['flash']  ?? [];
		$errors = $_SESSION['errors'] ?? [];
		unset($_SESSION['flash'], $_SESSION['errors']);

		$pageTitle = 'Edit job category – Maiko Job Site';
		$pageDesc  = 'Edit a job category in the admin panel.';
		$canonical = BASE_URL . 'admin-job-categories-edit?id=' . $id;
		$ogImage   = BASE_URL . 'images/og-maiko.png';

		$view_file = __DIR__ . '/../../resources/views/admin-job-categories-edit.php';
		require __DIR__ . '/../../resources/views/layout.php';
	}

	public function update(): void {
		$this->ensureAdmin();

		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			header('Location: ' . BASE_URL . 'admin-job-categories');
			exit;
		}

		$token = $_POST['csrf_token'] ?? '';
		if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
			$_SESSION['flash'] = ['error' => 'Invalid CSRF token.'];
			header('Location: ' . BASE_URL . 'admin-job-categories');
			exit;
		}

		$id   = isset($_POST['id']) ? (int)$_POST['id'] : 0;
		$name = $_POST['name'] ?? '';
		$slug = $_POST['slug'] ?? '';

		if ($id <= 0) {
			$_SESSION['flash'] = ['error' => 'Invalid category id.'];
			header('Location: ' . BASE_URL . 'admin-job-categories');
			exit;
		}

		$res = admin_job_category_update($id, $name, $slug !== '' ? $slug : null);

		if (!$res['ok']) {
			$_SESSION['errors'] = $res['errors'] ?? ['_form' => 'Failed to update category.'];
			$_SESSION['flash']  = ['error' => 'Could not update category. Please check the form.'];
			header('Location: ' . BASE_URL . 'admin-job-categories-edit?id=' . $id);
			exit;
		}

		$_SESSION['flash'] = ['success' => 'Category updated successfully.'];
		header('Location: ' . BASE_URL . 'admin-job-categories');
		exit;
	}
}
