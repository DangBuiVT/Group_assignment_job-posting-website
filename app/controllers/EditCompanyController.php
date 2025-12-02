<?php
// app/controllers/EditCompanyController.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/auth.php';
require_once __DIR__ . '/../models/employers.php';

class EditCompanyController {

	public function index(): void {
		require_auth();               // phải login
		if (!is_employer()) {         // chỉ employer mới vào được
			$_SESSION['flash'] = [
				'error' => 'Only employers can edit company profile.'
			];
			header('Location: ' . BASE_URL);
			exit;
		}

		$me = current_user();
		if (!$me) {
			header('Location: ' . BASE_URL . 'login');
			exit;
		}

		$employer = employer_find_by_user_id((int)$me['id']);

		if (!$employer) {
			$_SESSION['flash'] = [
				'error' => 'Your employer profile has not been created yet. Please contact administrator.'
			];
			header('Location: ' . BASE_URL . 'employer');
			exit;
		}

		$errors = [];
		$flash  = $_SESSION['flash'] ?? [];
		unset($_SESSION['flash']);

		// CSRF
		if (empty($_SESSION['csrf_token'])) {
			$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
		}
		$csrf_token = $_SESSION['csrf_token'];

		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$postedToken = $_POST['csrf_token'] ?? '';
			if (!hash_equals($csrf_token, $postedToken)) {
				$_SESSION['flash'] = [
					'error' => 'Invalid security token. Please try again.'
				];
				header('Location: ' . BASE_URL . 'edit-company');
				exit;
			}

			// Dữ liệu text
			$data = [
				'company_name'   => $_POST['company_name']   ?? '',
				'contact_person' => $_POST['contact_person'] ?? '',
				'contact_email'  => $_POST['contact_email']  ?? '',
				'contact_phone'  => $_POST['contact_phone']  ?? '',
				'website_url'    => $_POST['website_url']    ?? '',
				// logo_url sẽ set bên dưới sau khi xử lý upload
				'logo_url'       => $employer['logo_url']    ?? '',
				'description'    => $_POST['description']    ?? '',
			];

			// Xử lý upload logo nếu có file
			if (!empty($_FILES['logo_file']) && $_FILES['logo_file']['error'] !== UPLOAD_ERR_NO_FILE) {
				$file = $_FILES['logo_file'];

				if ($file['error'] !== UPLOAD_ERR_OK) {
					$errors['logo_file'] = 'Failed to upload logo. Please try again.';
				} else {
					// Check size (max ~2MB)
					if ($file['size'] > 2 * 1024 * 1024) {
						$errors['logo_file'] = 'Logo file is too large (max 2MB).';
					} else {
						// Check extension
						$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
						$allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
						if (!in_array($ext, $allowed, true)) {
							$errors['logo_file'] = 'Logo must be an image (jpg, jpeg, png, webp, gif).';
						} else {
							// Upload dir (filesystem)
							$rootDir   = realpath(__DIR__ . '/../..'); // project root
							$uploadDir = $rootDir . '/public/uploads/employers';

							if (!is_dir($uploadDir)) {
								mkdir($uploadDir, 0775, true);
							}

							$filename = 'employer_' . (int)$employer['id'] . '_' . time() . '.' . $ext;
							$destPath = $uploadDir . '/' . $filename;

							if (!move_uploaded_file($file['tmp_name'], $destPath)) {
								$errors['logo_file'] = 'Could not save uploaded logo.';
							} else {
								// URL để lưu trong DB, client sẽ load qua web server
								$publicPath     = '/uploads/employers/' . $filename;
								$data['logo_url'] = $publicPath;
							}
						}
					}
				}
			}

			if (!$errors) {
				$result = employer_update_profile((int)$employer['id'], $data);
				if (!$result['ok']) {
					$errors = $result['errors'] ?? [];
					$flash['error'] = 'Please fix the errors below.';
				} else {
					$_SESSION['flash'] = [
						'success' => 'Company profile has been updated successfully.'
					];
					header('Location: ' . BASE_URL . 'edit-company');
					exit;
				}
			}

			// nếu có lỗi, mình merge lại employer để view hiển thị dữ liệu user vừa nhập
			$employer = array_merge($employer, [
				'company_name'   => $data['company_name'],
				'contact_person' => $data['contact_person'],
				'contact_email'  => $data['contact_email'],
				'contact_phone'  => $data['contact_phone'],
				'website_url'    => $data['website_url'],
				'logo_url'       => $data['logo_url'],
				'description'    => $data['description'],
			]);
		}

		// SEO meta
		$pageTitle = 'Edit company profile - Maiko Job Site';
		$pageDesc  = 'Update your employer profile on Maiko Job Site.';
		$canonical = BASE_URL . 'edit-company';
		$ogImage   = BASE_URL . 'images/og-default.png';

		$view_file = __DIR__ . '/../../resources/views/edit-company.php';
		$roleName  = user_role_name((int)$me['id']);

		require __DIR__ . '/../../resources/views/layout.php';
	}
}
