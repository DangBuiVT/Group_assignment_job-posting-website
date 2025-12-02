<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/auth.php';
require_once __DIR__ . '/../models/users.php';

class ProfileController {

	public function index(): void {
		require_auth();

		$me = current_user();
		if (!$me) {
			header('Location: ' . BASE_URL . 'login');
			exit;
		}

		$userId = (int)$me['id'];
		$user   = user_find_by_id($userId);

		if (!$user) {
			$_SESSION['flash'] = ['error' => 'User not found.'];
			header('Location: ' . BASE_URL);
			exit;
		}

		$flash  = $_SESSION['flash'] ?? [];
		unset($_SESSION['flash']);
		$errors = [];

		// CSRF
		if (empty($_SESSION['csrf_token'])) {
			$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
		}
		$csrf_token = $_SESSION['csrf_token'];

		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$postedToken = $_POST['csrf_token'] ?? '';
			if (!hash_equals($csrf_token, $postedToken)) {
				$_SESSION['flash'] = ['error' => 'Invalid security token. Please try again.'];
				header('Location: ' . BASE_URL . 'profile');
				exit;
			}

			$data = [
				'name'      => $_POST['name']   ?? '',
				'degree'    => $_POST['degree'] ?? '',
				'bio'       => $_POST['bio']    ?? '',
				'image_url' => $user['image_url'] ?? '',
			];

			// Xử lý upload avatar nếu có file
			if (!empty($_FILES['avatar_file']) && $_FILES['avatar_file']['error'] !== UPLOAD_ERR_NO_FILE) {
				$file = $_FILES['avatar_file'];

				if ($file['error'] !== UPLOAD_ERR_OK) {
					$errors['avatar_file'] = 'Failed to upload avatar. Please try again.';
				} else {
					// Giới hạn 2MB
					if ($file['size'] > 2 * 1024 * 1024) {
						$errors['avatar_file'] = 'Avatar file is too large (max 2MB).';
					} else {
						$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
						$allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
						if (!in_array($ext, $allowed, true)) {
							$errors['avatar_file'] = 'Avatar must be an image (jpg, jpeg, png, webp, gif).';
						} else {
							// Thư mục upload
							$rootDir   = realpath(__DIR__ . '/../..'); // project root
							$uploadDir = $rootDir . '/public/uploads/avatars';

							if (!is_dir($uploadDir)) {
								mkdir($uploadDir, 0775, true);
							}

							$filename = 'user_' . $userId . '_' . time() . '.' . $ext;
							$destPath = $uploadDir . '/' . $filename;

							if (!move_uploaded_file($file['tmp_name'], $destPath)) {
								$errors['avatar_file'] = 'Could not save uploaded avatar.';
							} else {
								$publicPath       = '/uploads/avatars/' . $filename;
								$data['image_url'] = $publicPath;
							}
						}
					}
				}
			}

			if (!$errors) {
				$result = user_update_profile($userId, $data);
				if (!$result['ok']) {
					$errors = $result['errors'] ?? [];
					$flash['error'] = 'Please fix the errors below.';
				} else {
					// Cập nhật lại thông tin trong session (current_user dùng)
					$user = user_find_by_id($userId);
					$_SESSION['flash'] = ['success' => 'Profile updated successfully.'];
					header('Location: ' . BASE_URL . 'profile');
					exit;
				}
			}

			// Gộp lại dữ liệu user cho view nếu có lỗi
			$user = array_merge($user, [
				'name'      => $data['name'],
				'degree'    => $data['degree'],
				'bio'       => $data['bio'],
				'image_url' => $data['image_url'],
			]);
		}

		// SEO
		$pageTitle = 'Your profile - Maiko Job Site';
		$pageDesc  = 'Manage your personal information and avatar on Maiko Job Site.';
		$canonical = BASE_URL . 'profile';
		$ogImage   = $user['image_url'] ?: (BASE_URL . 'images/og-default.png');

		$view_file = __DIR__ . '/../../resources/views/profile.php';
		$roleName  = user_role_name($userId);

		require __DIR__ . '/../../resources/views/layout.php';
	}
}
