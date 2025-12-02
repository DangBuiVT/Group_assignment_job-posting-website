<?php
// app/controllers/RegisterController.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/auth.php'; // đã có tất cả model cần dùng

final class RegisterController {
	public function index(): void {
		// Nếu đã đăng nhập → về trang chủ
		if (current_user()) { header('Location: ' . BASE_URL); exit; }


		$baseUrl = "http://localhost:8000";
		$canonical = $baseUrl . ($_SERVER['REQUEST_URI'] ?? '/');
		$ogImage   = $baseUrl . '/images/maiko.jpg';
		$pageTitle = 'Register – Maiko Job Site';
		$pageDesc  = 'Create your Maiko account to apply or post jobs.';

		$errors = [];
		$old    = [];
		$flash  = [];

		// CSRF
		if (empty($_SESSION['csrf_token'])) {
			$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
		}
		$csrf_token = $_SESSION['csrf_token'];

		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			// CSRF check
			$posted_csrf = (string)($_POST['csrf_token'] ?? '');
			if (!hash_equals($csrf_token, $posted_csrf)) {
				$errors['_form'] = 'Invalid session. Please reload and try again.';
			} else {
				// Lấy dữ liệu
				$name             = trim((string)($_POST['name'] ?? ''));
				$email            = strtolower(trim((string)($_POST['email'] ?? '')));
				$password         = (string)($_POST['password'] ?? '');
				$password_confirm = (string)($_POST['password_confirm'] ?? '');
				$accept_terms     = isset($_POST['accept_terms']) && $_POST['accept_terms'] === '1';

				$as_employer      = isset($_POST['as_employer']) && $_POST['as_employer'] === '1';

				$company_name   = trim((string)($_POST['company_name'] ?? ''));
				$contact_person = trim((string)($_POST['contact_person'] ?? ''));
				$contact_email  = strtolower(trim((string)($_POST['contact_email'] ?? '')));
				$contact_phone  = trim((string)($_POST['contact_phone'] ?? ''));
				$website_url    = trim((string)($_POST['website_url'] ?? ''));
				$description    = trim((string)($_POST['description'] ?? ''));

				$old = [
					'name'           => $name,
					'email'          => $email,
					'as_employer'    => $as_employer ? '1' : '',
					'company_name'   => $company_name,
					'contact_person' => $contact_person,
					'contact_email'  => $contact_email,
					'contact_phone'  => $contact_phone,
					'website_url'    => $website_url,
					'description'    => $description,
					'accept_terms'   => $accept_terms ? '1' : '',
				];

				// Validate cơ bản
				if (mb_strlen($name) < 2) {
					$errors['name'] = 'Name must be at least 2 characters.';
				}
				if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
					$errors['email'] = 'Invalid email.';
				}
				if (mb_strlen($password) < 6) {
					$errors['password'] = 'Password must be at least 6 characters.';
				}
				if ($password !== $password_confirm) {
					$errors['password_confirm'] = 'Passwords do not match.';
				}
				if (!$accept_terms) {
					$errors['_form'] = 'You must accept the Terms and Privacy Policy.';
				}

				// Nếu là employer → yêu cầu thêm trường tối thiểu
				if ($as_employer) {
					if ($company_name === '')      $errors['company_name']   = 'Company name is required.';
					if ($contact_person === '')     $errors['contact_person'] = 'Contact person is required.';
					if (!filter_var($contact_email, FILTER_VALIDATE_EMAIL)) {
						$errors['contact_email'] = 'Invalid company email.';
					}
				}

				// Không lỗi → đăng ký user
				if (!$errors) {
					$role_id = 4; // candidate mặc định
					if ($as_employer) {
						$role_id = get_role_id_by_name('employer') ?? 4;
					}

					$resUser = register_user($name, $email, $password, $role_id);
					echo "USE OK";
					if (!($resUser['ok'] ?? false)) {
						$errors = $resUser['errors'] ?? ['_form' => 'Register failed. Please try again.'];
					} else {
						$user_id = (int)($resUser['user_id'] ?? 0);

						// Nếu employer → tạo profile employers
						if ($as_employer && $user_id > 0) {
							$logo_url = null;
							if (!empty($_FILES['logo']) && is_uploaded_file($_FILES['logo']['tmp_name'])) {
								$up = save_company_logo($_FILES['logo']); // model
								if (!($up['ok'] ?? false)) {
									$errors['logo'] = $up['error'] ?? 'Upload failed.';
								} else {
									$logo_url = $up['url'] ?? null;
								}
							}

							if (!$errors) {
								$resEmp = create_employer($user_id, [
									'company_name'   => $company_name,
									'contact_person' => $contact_person,
									'contact_email'  => $contact_email,
									'contact_phone'  => $contact_phone ?: null,
									'logo_url'       => $logo_url,
									'website_url'    => $website_url ?: null,
									'description'    => $description ?: null,
								]);
								if (!($resEmp['ok'] ?? false)) {
                                    // nếu lỗi DB employer → rollback logic nhẹ (có thể xoá user nếu muốn)
									$errors['_form'] = $resEmp['error'] ?? 'Failed to create employer profile.';
								}
							}
						}

						// Mọi thứ ok → auto login & redirect
						if (!$errors) {
							$_SESSION['uid'] = $user_id;
							$to = $as_employer ? (BASE_URL . 'employer') : BASE_URL;
							header('Location: ' . $to);
							exit;
						}
					}
				}
			}
		}

		// Render view
		$view_file = __DIR__ . '/../../resources/views/register.php';
		require __DIR__ . '/../../resources/views/layout.php';
	}
}
