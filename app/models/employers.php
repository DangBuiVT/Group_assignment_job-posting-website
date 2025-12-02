<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';

/**
 * Lấy employer profile theo user_id
 */
function employer_find_by_user_id(int $user_id): ?array {
	$sql  = "SELECT id, user_id, slug, company_name, contact_person, contact_email,
					contact_phone, logo_url, website_url, description,
					created_at, updated_at
			 FROM employers
			 WHERE user_id = ?
			 LIMIT 1";
	$stmt = db()->prepare($sql);
	$stmt->execute([$user_id]);
	$row  = $stmt->fetch();
	return $row ?: null;
}

/**
 * Thống kê số job theo employer_id
 * total	  = tất cả
 * active	  = status = 'approved'
 * pending	  = status = 'pending'
 * inactive   = status IN ('inactive','rejected','draft')
 */
function employer_job_stats(int $employer_id): array {
	$sql = "SELECT
				COUNT(*) AS total,
				SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) AS active,
				SUM(CASE WHEN status = 'pending'  THEN 1 ELSE 0 END) AS pending,
				SUM(CASE WHEN status IN ('inactive','rejected','draft') THEN 1 ELSE 0 END) AS inactive
			FROM jobs
			WHERE employer_id = :eid";
	$stmt = db()->prepare($sql);
	$stmt->execute([':eid' => $employer_id]);
	$row = $stmt->fetch() ?: [];

	return [
		'total'    => (int)($row['total']	 ?? 0),
		'active'   => (int)($row['active']	 ?? 0),
		'pending'  => (int)($row['pending']  ?? 0),
		'inactive' => (int)($row['inactive'] ?? 0),
	];
}

/**
 * Lấy danh sách job mới nhất của employer (cho dashboard)
 */
function employer_recent_jobs(int $employer_id, int $limit = 5): array {
	$sql = "SELECT
				j.id,
				j.slug,
				j.title,
				j.location,
				j.salary,
				j.deadline,
				j.status,
				j.created_at,
				j.updated_at,
				c.name AS category_name
			FROM jobs j
			JOIN job_categories c ON c.id = j.category_id
			WHERE j.employer_id = :eid
			ORDER BY j.updated_at DESC, j.created_at DESC
			LIMIT :limit";

	$pdo  = db();
	$stmt = $pdo->prepare($sql);
	$stmt->bindValue(':eid',   $employer_id, PDO::PARAM_INT);
	$stmt->bindValue(':limit', $limit,		 PDO::PARAM_INT);
	$stmt->execute();

	return $stmt->fetchAll();
}

/**
 * Lấy employer theo slug, kèm 1 số thống kê đơn giản.
 */
function employer_find_by_slug_with_stats(string $slug): ?array {
	$slug = trim($slug);
	if ($slug === '') return null;

	$sql = "
		SELECT
			e.*,
			u.name       AS owner_name,
			u.email      AS owner_email,
			u.image_url  AS owner_avatar,
			-- tổng job
			(SELECT COUNT(*)
			 FROM jobs j
			 WHERE j.employer_id = e.id
			) AS total_jobs,
			-- job đã approved
			(SELECT COUNT(*)
			 FROM jobs j
			 WHERE j.employer_id = e.id
			   AND j.status = 'approved'
			) AS approved_jobs
		FROM employers e
		JOIN users u ON u.id = e.user_id
		WHERE e.slug = ?
		LIMIT 1
	";

	$stmt = db()->prepare($sql);
	$stmt->execute([$slug]);
	$row = $stmt->fetch();

	return $row ?: null;
}

/**
 * Lấy danh sách job cho trang profile employer.
 * Nếu $includeAll = false → chỉ lấy job approved (public).
 * Nếu $includeAll = true  → lấy mọi status (dùng cho admin/staff/chính chủ).
 */
function employer_find_jobs_for_profile(int $employer_id, bool $includeAll = false, int $limit = 10): array {
	$whereStatus = $includeAll ? '' : " AND j.status = 'approved' ";

	$sql = "
		SELECT
			j.id,
			j.slug,
			j.title,
			j.location,
			j.status,
			j.created_at,
			j.published_at,
			c.name AS category_name
		FROM jobs j
		JOIN job_categories c ON c.id = j.category_id
		WHERE j.employer_id = ?
		{$whereStatus}
		ORDER BY j.published_at DESC, j.created_at DESC
		LIMIT ?
	";

	$stmt = db()->prepare($sql);
	$stmt->bindValue(1, $employer_id, PDO::PARAM_INT);
	$stmt->bindValue(2, $limit, PDO::PARAM_INT);
	$stmt->execute();

	return $stmt->fetchAll() ?: [];
}

/**
 * Lấy employer theo user_id (dùng cho trang profile khi role = employer)
 */
function employer_profile_find_by_user_id(PDO $db, int $user_id): ?array {
	$sql = 'SELECT 
				id,
				user_id,
				slug,
				company_name,
				contact_person,
				contact_email,
				contact_phone,
				logo_url,
				website_url,
				description,
				created_at,
				updated_at
			FROM employers
			WHERE user_id = ?
			LIMIT 1';
	$stmt = $db->prepare($sql);
	$stmt->execute([$user_id]);
	$row = $stmt->fetch();
	return $row ?: null;
}

/**
 * Validate dữ liệu chỉnh sửa company
 * (logo_url giờ chỉ là string path, không bắt buộc là URL hợp lệ nữa)
 */
function employer_validate_profile(array $data): array {
	$errors = [];

	$company_name   = trim($data['company_name']   ?? '');
	$contact_person = trim($data['contact_person'] ?? '');
	$contact_email  = trim($data['contact_email']  ?? '');
	$contact_phone  = trim($data['contact_phone']  ?? '');
	$website_url    = trim($data['website_url']    ?? '');
	$logo_url       = trim($data['logo_url']       ?? '');
	$description    = trim($data['description']    ?? '');

	if ($company_name === '') {
		$errors['company_name'] = 'Company name is required.';
	}
	if ($contact_person === '') {
		$errors['contact_person'] = 'Contact person is required.';
	}
	if ($contact_email === '' || !filter_var($contact_email, FILTER_VALIDATE_EMAIL)) {
		$errors['contact_email'] = 'A valid contact email is required.';
	}

	// website_url: nếu có thì phải là URL hợp lệ
	if ($website_url !== '' && !filter_var($website_url, FILTER_VALIDATE_URL)) {
		$errors['website_url'] = 'Website URL is not valid.';
	}

	// logo_url: giờ là file path (vd: /uploads/employers/xxx.png) nên
	// không check FILTER_VALIDATE_URL nữa. Chỉ cần không quá dài.
	if (mb_strlen($logo_url) > 1024) {
		$errors['logo_url'] = 'Logo path is too long.';
	}

	return [
		'errors' => $errors,
		'clean'  => [
			'company_name'   => $company_name,
			'contact_person' => $contact_person,
			'contact_email'  => $contact_email,
			'contact_phone'  => $contact_phone,
			'website_url'    => $website_url,
			'logo_url'       => $logo_url,
			'description'    => $description,
		],
	];
}

/**
 * Cập nhật employer profile
 */
function employer_update_profile(int $employer_id, array $data): array {
	$v = employer_validate_profile($data);
	if ($v['errors']) {
		return ['ok' => false, 'errors' => $v['errors']];
	}
	$c = $v['clean'];

	$sql = 'UPDATE employers
			SET company_name   = ?,
				contact_person = ?,
				contact_email  = ?,
				contact_phone  = ?,
				website_url    = ?,
				logo_url       = ?,
				description    = ?,
				updated_at     = NOW()
			WHERE id = ?';

	$stmt = db()->prepare($sql);
	$stmt->execute([
		$c['company_name'],
		$c['contact_person'],
		$c['contact_email'],
		$c['contact_phone'] ?: null,
		$c['website_url']   ?: null,
		$c['logo_url']      ?: null,
		$c['description']   ?: null,
		$employer_id,
	]);

	return ['ok' => true];
}
