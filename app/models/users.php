<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';

/**
 * Lấy full user theo id
 */
function user_find_by_id(int $id): ?array {
	$sql  = 'SELECT id, name, email, image_url, degree, bio, role_id, is_active, last_login_at
			 FROM users
			 WHERE id = ?
			 LIMIT 1';
	$stmt = db()->prepare($sql);
	$stmt->execute([$id]);
	$row = $stmt->fetch();
	return $row ?: null;
}

/**
 * Validate dữ liệu profile (bao gồm avatar path)
 */
function user_validate_profile(array $data): array {
	$errors = [];

	$name   = trim($data['name']   ?? '');
	$degree = trim($data['degree'] ?? '');
	$bio    = trim($data['bio']    ?? '');
	$image  = trim($data['image_url'] ?? '');

	if ($name === '' || mb_strlen($name) < 2) {
		$errors['name'] = 'Name must be at least 2 characters.';
	}

	// degree: optional, chỉ check độ dài
	if (mb_strlen($degree) > 100) {
		$errors['degree'] = 'Degree is too long (max 100 characters).';
	}

	// bio: optional, giới hạn độ dài
	if (mb_strlen($bio) > 2000) {
		$errors['bio'] = 'Bio is too long (max 2000 characters).';
	}

	// image_url: giờ là path tới file (vd /uploads/avatars/user_1_...png),
	// không check phải là URL nữa, chỉ check length
	if (mb_strlen($image) > 1024) {
		$errors['image_url'] = 'Image path is too long.';
	}

	return [
		'errors' => $errors,
		'clean'  => [
			'name'      => $name,
			'degree'    => $degree,
			'bio'       => $bio,
			'image_url' => $image,
		],
	];
}

/**
 * Cập nhật profile user
 */
function user_update_profile(int $user_id, array $data): array {
	$v = user_validate_profile($data);
	if ($v['errors']) {
		return ['ok' => false, 'errors' => $v['errors']];
	}
	$c = $v['clean'];

	$sql = 'UPDATE users
			SET name       = ?,
				degree     = ?,
				bio        = ?,
				image_url  = ?,
				updated_at = NOW()
			WHERE id = ?';

	$stmt = db()->prepare($sql);
	$stmt->execute([
		$c['name'],
		$c['degree']    ?: null,
		$c['bio']       ?: null,
		$c['image_url'] ?: null,
		$user_id,
	]);

	return ['ok' => true];
}
