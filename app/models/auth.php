<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';

/**
 * Tạo slug từ chuỗi (bỏ dấu, khoảng trắng → -, lowercase)
 */
function slugify_employer(string $text): string {
	$text = trim($text);

	// Cố gắng bỏ dấu (nếu iconv có trên server)
	if (function_exists('iconv')) {
		$text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
	}

	// Thay chuỗi không phải chữ/số bằng dấu gạch ngang
	$text = preg_replace('~[^\\pL\\d]+~u', '-', $text);
	$text = strtolower($text);
	$text = trim($text, '-');

	if ($text === '' || $text === null) {
		$text = 'employer';
	}
	return $text;
}

/** Lấy user hiện tại từ session */
function current_user(): ?array {
	if (!empty($_SESSION['uid'])) {
		$stmt = db()->prepare('SELECT id, name, email, image_url, role_id FROM users WHERE id = ? LIMIT 1');
		$stmt->execute([$_SESSION['uid']]);
		return $stmt->fetch() ?: null;
	}
	return null;
}

/** Lấy tên role của user (admin/staff/employer/candidate) */
function user_role_name(int $user_id): ?string {
	$sql = 'SELECT r.name 
			FROM users u 
			JOIN roles r ON r.id = u.role_id 
			WHERE u.id = ? 
			LIMIT 1';
	$stmt = db()->prepare($sql);
	$stmt->execute([$user_id]);
	$row = $stmt->fetch();
	return $row['name'] ?? null;
}

/** Kiểm tra role tiện lợi */
function is_admin(): bool {
	if (empty($_SESSION['uid'])) return false;
	return user_role_name((int)$_SESSION['uid']) === 'admin';
}
function is_staff(): bool {
	if (empty($_SESSION['uid'])) return false;
	return user_role_name((int)$_SESSION['uid']) === 'staff';
}
function is_employer(): bool {
	if (empty($_SESSION['uid'])) return false;
	return user_role_name((int)$_SESSION['uid']) === 'employer';
}

/** Middleware nhỏ */
function require_guest(): void {
	if (current_user()) { header('Location: ' . BASE_URL); exit; }
}
function require_auth(): void {
	if (!current_user()) { header('Location: ' . BASE_URL . 'login'); exit; }
}

/** Đăng ký cơ bản (role mặc định id=4 theo schema: candidate) */
function register_user(string $name, string $email, string $password, int $role_id = 4): array {
	$errors = [];

	$name  = trim($name);
	$email = strtolower(trim($email));

	if (mb_strlen($name) < 2)			  $errors['name'] = 'Name must be at least 2 characters.';
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Invalid email.';
	if (mb_strlen($password) < 6)		  $errors['password'] = 'Password must be at least 6 characters.';
	if ($role_id <= 0)					   $role_id = 4;

	if ($errors) return ['ok' => false, 'errors' => $errors];

	try {
		$hash = password_hash($password, PASSWORD_DEFAULT); # bcrypt: 60 chars
		$sql  = 'INSERT INTO users (name, email, password_hash, role_id) VALUES (?,?,?,?)';
		$stmt = db()->prepare($sql);
		$stmt->execute([$name, $email, $hash, $role_id]);
		return ['ok' => true, 'user_id' => (int)db()->lastInsertId()];
	} catch (PDOException $e) {
		if (($e->errorInfo[1] ?? 0) === 1062) {
			return ['ok' => false, 'errors' => ['email' => 'Email already registered.']];
		}
		return ['ok' => false, 'errors' => ['_form' => 'Server error. Please try again.']];
	}
}

/** Đăng nhập email + password (update last_login_at) */
function login_user(string $email, string $password): array {
	$email	= strtolower(trim($email));
	$errors = [];

	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Invalid email.';
	if ($password === '')							$errors['password'] = 'Password is required.';
	if ($errors) return ['ok' => false, 'errors' => $errors];

	$stmt = db()->prepare('SELECT id, password_hash, is_active FROM users WHERE email = ? LIMIT 1');
	$stmt->execute([$email]);
	$u = $stmt->fetch();

	if (!$u || empty($u['password_hash']) || !password_verify($password, $u['password_hash'])) {
		return ['ok' => false, 'errors' => ['_form' => 'Email or password is incorrect.']];
	}
	if ((int)$u['is_active'] !== 1) {
		return ['ok' => false, 'errors' => ['_form' => 'Your account is inactive.']];
	}

	$_SESSION['uid'] = (int)$u['id'];
	// cập nhật last_login_at
	$upd = db()->prepare('UPDATE users SET last_login_at = NOW() WHERE id = ?');
	$upd->execute([(int)$u['id']]);

	return ['ok' => true];
}

/** Đăng xuất */
function logout_user(): void {
	$_SESSION = [];
	if (ini_get('session.use_cookies')) {
		$params = session_get_cookie_params();
		setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
	}
	session_destroy();
}

/** Tạo token reset password (30 phút) */
function create_reset_token(string $email): array {
	$email = strtolower(trim($email));
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		return ['ok' => false, 'errors' => ['email' => 'Invalid email']];
	}

	$stmt = db()->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
	$stmt->execute([$email]);
	$u = $stmt->fetch();
	if (!$u) return ['ok' => true]; // tránh lộ thông tin

	$token = bin2hex(random_bytes(32));
	$exp   = time() + 60 * 30;
	$upd   = db()->prepare('UPDATE users SET reset_token = ?, reset_expires = FROM_UNIXTIME(?) WHERE id = ?');
	$upd->execute([$token, $exp, $u['id']]);

	return ['ok' => true, 'token' => $token, 'expires' => $exp];
}

function validate_reset_token(string $token): bool {
	$token = trim($token);
	if ($token === '') return false;

	$stmt = db()->prepare('SELECT 1 FROM users WHERE reset_token = ? AND reset_expires > NOW() LIMIT 1');
	$stmt->execute([$token]);
	return (bool)$stmt->fetchColumn();
}

/** Đặt lại mật khẩu theo token */
function reset_password(string $token, string $newpass): array {
	if (mb_strlen($newpass) < 6) {
		return ['ok' => false, 'errors' => ['password' => 'Min 6 characters']];
	}
	$stmt = db()->prepare('SELECT id FROM users WHERE reset_token = ? AND reset_expires > NOW() LIMIT 1');
	$stmt->execute([$token]);
	$u = $stmt->fetch();
	if (!$u) return ['ok' => false, 'errors' => ['token' => 'Invalid or expired token']];

	$hash = password_hash($newpass, PASSWORD_DEFAULT);
	$upd  = db()->prepare('UPDATE users SET password_hash = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?');
	$upd->execute([$hash, $u['id']]);

	return ['ok' => true];
}

/** Upsert user từ OAuth provider (giữ role_id mặc định 4 nếu tạo mới) */
function upsert_oauth_user(string $provider, string $provider_id, string $email, string $name): int {
	$email = strtolower(trim($email));
	$pdo   = db();

	// Nếu đã có cặp provider/provider_id
	$stmt = $pdo->prepare('SELECT id FROM users WHERE provider = ? AND provider_id = ? LIMIT 1');
	$stmt->execute([$provider, $provider_id]);
	$u = $stmt->fetch();
	if ($u) return (int)$u['id'];

	// Nếu có user theo email -> gán provider vào user đó
	$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
	$stmt->execute([$email]);
	$existed = $stmt->fetch();
	if ($existed) {
		$upd = $pdo->prepare('UPDATE users SET provider = ?, provider_id = ? WHERE id = ?');
		$upd->execute([$provider, $provider_id, $existed['id']]);
		return (int)$existed['id'];
	}

	// Tạo mới với role candidate (id=4)
	$ins = $pdo->prepare('INSERT INTO users (name, email, provider, provider_id, role_id) VALUES (?,?,?,?,4)');
	$ins->execute([$name ?: 'User', $email, $provider, $provider_id]);
	return (int)$pdo->lastInsertId();
}

/** Thống kê số user */
function users_count(PDO $db): int {
	return (int)$db->query('SELECT COUNT(*) FROM users')->fetchColumn();
}

/** Lấy role_id qua tên role ('admin'|'staff'|'employer'|'candidate') */
function get_role_id_by_name(string $role_name): ?int {
	$sql = 'SELECT id FROM roles WHERE name = ? LIMIT 1';
	$stmt = db()->prepare($sql);
	$stmt->execute([$role_name]);
	$row = $stmt->fetch();
	return $row ? (int)$row['id'] : null;
}

/**
 * Lưu logo công ty (tối giản, kiểm tra cơ bản)
 * @param array $file  $_FILES['logo']
 * @return array ['ok'=>true,'url'=>string] | ['ok'=>false,'error'=>string]
 */
function save_company_logo(array $file): array {
	if (!empty($file['error']) && $file['error'] !== UPLOAD_ERR_OK) {
		return ['ok' => false, 'error' => 'Upload error.'];
	}
	if (!empty($file['size']) && $file['size'] > 2 * 1024 * 1024) { // 2MB
		return ['ok' => false, 'error' => 'Logo must be <= 2MB.'];
	}

	$finfo = new finfo(FILEINFO_MIME_TYPE);
	$mime  = $finfo->file($file['tmp_name']);
	$allowed = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'];
	if (!isset($allowed[$mime])) {
		return ['ok' => false, 'error' => 'Only PNG, JPG or WEBP are allowed.'];
	}
	$ext = $allowed[$mime];

	$baseDir = __DIR__ . '/../../public/uploads/logos';
	if (!is_dir($baseDir)) @mkdir($baseDir, 0775, true);

	$fname = sprintf('logo_%s.%s', bin2hex(random_bytes(8)), $ext);
	$dest  = $baseDir . '/' . $fname;

	if (!move_uploaded_file($file['tmp_name'], $dest)) {
		return ['ok' => false, 'error' => 'Failed to save logo file.'];
	}

	$url = BASE_URL . 'uploads/logos/' . $fname;
	return ['ok' => true, 'url' => $url];
}

/**
 * Tạo employers row cho user employer
 * slug lấy từ: tên user + tên công ty
 * @param int   $user_id          users.id
 * @param array $data             ['company_name','contact_person','contact_email','contact_phone','logo_url','website_url','description']
 * @return array ['ok'=>true,'id'=>int,'slug'=>string] | ['ok'=>false,'error'=>string]
 */
function create_employer(int $user_id, array $data): array {
	$pdo = db();

	// Lấy tên user để gộp vào slug
	$stmt = $pdo->prepare('SELECT name FROM users WHERE id = ? LIMIT 1');
	$stmt->execute([$user_id]);
	$row       = $stmt->fetch();
	$user_name = $row['name'] ?? ('user-' . $user_id);

	$company_name = $data['company_name'] ?? '';
	// slug base: "ten-user-ten-cong-ty"
	$base = slugify_employer($user_name . '-' . $company_name);
	if ($base === '' || $base === 'employer') {
		$base = 'employer-' . $user_id;
	}

	$slug   = $base;
	$suffix = 1;

	// Thử insert, nếu trùng slug (UNIQUE) thì thêm hậu tố -2, -3...
	while (true) {
		$sql = "INSERT INTO employers
					(user_id, slug, company_name, contact_person, contact_email, contact_phone, logo_url, website_url, description)
				VALUES (?,?,?,?,?,?,?,?,?)";
		$stmt = $pdo->prepare($sql);

		try {
			$stmt->execute([
				$user_id,
				$slug,
				$company_name,
				$data['contact_person'] ?? '',
				$data['contact_email']  ?? '',
				$data['contact_phone']  ?? null,
				$data['logo_url']       ?? null,
				$data['website_url']    ?? null,
				$data['description']    ?? null,
			]);

			return [
				'ok'   => true,
				'id'   => (int)$pdo->lastInsertId(),
				'slug' => $slug,
			];
		} catch (PDOException $e) {
			// 1062 = duplicate entry (trùng slug)
			if (($e->errorInfo[1] ?? 0) === 1062) {
				$suffix++;
				$slug = $base . '-' . $suffix;
				// quay vòng while thử lại với slug mới
				continue;
			}
			return ['ok' => false, 'error' => 'Failed to create employer profile.'];
		}
	}
}
