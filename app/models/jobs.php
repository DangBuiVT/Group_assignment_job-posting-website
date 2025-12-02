<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';

/**
 * Model functions for Jobs (no class).
 * Yêu cầu: đã include config.php để có hàm db()
 *
 * Trạng thái public:
 *	- approved
 *	- deadline chưa qua (hoặc NULL)
 */

/**
 * Lấy danh sách job mới nhất (public)
 * @param PDO	$pdo
 * @param int	$limit
 * @return array<int,array<string,mixed>>
 */
function jobs_recent(PDO $pdo, int $limit = 8): array {
	$sql = "
	SELECT
	j.id,
	j.title,
	j.location,
	j.salary,
	j.deadline,
	j.slug,
	IFNULL(j.published_at, j.created_at) AS created_at,
	e.company_name,
	c.name AS category_name,
	'' AS job_type
	FROM jobs j
	JOIN employers e	  ON e.id = j.employer_id
	JOIN job_categories c ON c.id = j.category_id
	WHERE j.status = 'approved'
	AND (j.deadline IS NULL OR j.deadline >= CURRENT_DATE())
	ORDER BY
	-- ưu tiên bài đã publish, sau đó theo created_at
	CASE WHEN j.published_at IS NULL THEN 1 ELSE 0 END,
	j.published_at DESC,
	j.created_at  DESC
	LIMIT :lim
	";
	$stmt = $pdo->prepare($sql);
	$stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
	$stmt->execute();
	return $stmt->fetchAll() ?: [];
}

/**
 * Đếm thống kê nhanh để hiển thị (nếu bạn cần cho hero/record-number)
 *	- total_jobs_approved: tổng job đang hiển thị
 *	- total_employers_active: số employer có ít nhất 1 job approved (và chưa hết hạn)
 *	- total_categories: tổng danh mục
 */
function jobs_stats(PDO $pdo): array {
	$stats = [
		'total_jobs_approved'	 => 0,
		'total_employers_active' => 0,
		'total_categories'		 => 0,
	];

	// Tổng job approved + chưa hết hạn
	$sql1 = "
	SELECT COUNT(*) AS cnt
	FROM jobs j
	WHERE j.status = 'approved'
	AND (j.deadline IS NULL OR j.deadline >= CURRENT_DATE())
	";
	$stats['total_jobs_approved'] = (int)$pdo->query($sql1)->fetchColumn();

	// Số employer có job đang hiển thị
	$sql2 = "
	SELECT COUNT(DISTINCT j.employer_id) AS cnt
	FROM jobs j
	WHERE j.status = 'approved'
	AND (j.deadline IS NULL OR j.deadline >= CURRENT_DATE())
	";
	$stats['total_employers_active'] = (int)$pdo->query($sql2)->fetchColumn();

	// Tổng danh mục
	$sql3 = "SELECT COUNT(*) FROM job_categories";
	$stats['total_categories'] = (int)$pdo->query($sql3)->fetchColumn();

	return $stats;
}

/**
 * Lấy tất cả categories để hiển thị sidebar / filter.
 * Có thể dùng chung cho Home, Jobs...
 */
function job_categories_all(): array {
	$sql = "SELECT id, name, slug, created_at 
			FROM job_categories 
			ORDER BY name ASC";
	return db()->query($sql)->fetchAll();
}

/**
 * Đếm tổng số job theo filter (search + category).
 */
function jobs_count_with_filters(string $query = '', ?string $categorySlug = null): int {
	$pdo   = db();
	$where = ["j.status = 'approved'"]; // chỉ hiển thị job đã duyệt
	$params = [];

	if ($query !== '') {
		$where[]		= "(j.title LIKE :q_title OR j.location LIKE :q_loc OR e.company_name LIKE :q_company)";
		$params[':q_title']	= '%' . $query . '%';
		$params[':q_loc']	= '%' . $query . '%';
		$params[':q_company'] = '%' . $query . '%';
	}
	if ($categorySlug) {
		$where[]			  = "c.slug = :cat_slug";
		$params[':cat_slug']  = $categorySlug;
	}

	$sql = "SELECT COUNT(*) AS cnt
			FROM jobs j
			JOIN employers e ON e.id = j.employer_id
			JOIN job_categories c ON c.id = j.category_id
			WHERE " . implode(' AND ', $where);

	$stmt = $pdo->prepare($sql);
	$stmt->execute($params);

	return (int)($stmt->fetch()['cnt'] ?? 0);
}

/**
 * Lấy danh sách jobs theo filter, có join employers + job_categories,
 * trả về mảng các job (cho trang /jobs).
 *
 * @param string	  $query		 Từ khóa search
 * @param string|null $categorySlug  slug category (nếu có)
 * @param string	  $sort			 'recent' | 'salary_desc' | 'deadline_asc'
 * @param int		  $limit
 * @param int		  $offset
 */
function jobs_find_with_filters(
	string $query = '',
	?string $categorySlug = null,
	string $sort = 'recent',
	int $limit = 10,
	int $offset = 0
): array {
	$pdo   = db();
	$where = ["j.status = 'approved'"];
	$params = [];

	if ($query !== '') {
		$where[]		= "(j.title LIKE :q_title OR j.location LIKE :q_loc OR e.company_name LIKE :q_company)";
		$params[':q_title']	= '%' . $query . '%';
		$params[':q_loc']	= '%' . $query . '%';
		$params[':q_company'] = '%' . $query . '%';
	}
	if ($categorySlug) {
		$where[]			  = "c.slug = :cat_slug";
		$params[':cat_slug']  = $categorySlug;
	}

	// sort
	$orderBy = "posted_at DESC";
	switch ($sort) {
		case 'salary_desc':
			$orderBy = "j.salary DESC, posted_at DESC";
			break;
		case 'deadline_asc':
			$orderBy = "j.deadline ASC, posted_at DESC";
			break;
		case 'recent':
		default:
			$orderBy = "posted_at DESC";
			break;
	}

	$sql = "SELECT 
				j.id,
				j.slug,
				j.title,
				j.location,
				j.salary,
				j.deadline,
				j.status,
				j.published_at,
				j.created_at,
				e.company_name,
				c.name AS category_name,
				COALESCE(j.published_at, j.created_at) AS posted_at,
				CASE
					WHEN TIMESTAMPDIFF(MINUTE, COALESCE(j.published_at, j.created_at), NOW()) < 60
						THEN CONCAT(TIMESTAMPDIFF(MINUTE, COALESCE(j.published_at, j.created_at), NOW()), ' min ago')
					WHEN TIMESTAMPDIFF(HOUR, COALESCE(j.published_at, j.created_at), NOW()) < 24
						THEN CONCAT(TIMESTAMPDIFF(HOUR, COALESCE(j.published_at, j.created_at), NOW()), ' hours ago')
					ELSE CONCAT(TIMESTAMPDIFF(DAY, COALESCE(j.published_at, j.created_at), NOW()), ' days ago')
				END AS posted_ago
			FROM jobs j
			JOIN employers e ON e.id = j.employer_id
			JOIN job_categories c ON c.id = j.category_id
			WHERE " . implode(' AND ', $where) . "
			ORDER BY $orderBy
			LIMIT :limit OFFSET :offset";

	$stmt = $pdo->prepare($sql);

	// bind params
	foreach ($params as $key => $val) {
		$stmt->bindValue($key, $val, PDO::PARAM_STR);
	}
	$stmt->bindValue(':limit',	$limit,  PDO::PARAM_INT);
	$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

	$stmt->execute();
	return $stmt->fetchAll();
}

/**
 * (Tuỳ chọn) Lấy một vài job mới nhất cho trang Home.
 */
function jobs_latest_for_home(int $limit = 5): array {
	$pdo = db();
	$sql = "SELECT 
				j.id,
				j.slug,
				j.title,
				j.location,
				j.salary,
				j.deadline,
				j.status,
				e.company_name,
				c.name AS category_name,
				COALESCE(j.published_at, j.created_at) AS posted_at,
				CASE
					WHEN TIMESTAMPDIFF(MINUTE, COALESCE(j.published_at, j.created_at), NOW()) < 60
						THEN CONCAT(TIMESTAMPDIFF(MINUTE, COALESCE(j.published_at, j.created_at), NOW()), ' min ago')
					WHEN TIMESTAMPDIFF(HOUR, COALESCE(j.published_at, j.created_at), NOW()) < 24
						THEN CONCAT(TIMESTAMPDIFF(HOUR, COALESCE(j.published_at, j.created_at), NOW()), ' hours ago')
					ELSE CONCAT(TIMESTAMPDIFF(DAY, COALESCE(j.published_at, j.created_at), NOW()), ' days ago')
				END AS posted_ago
			FROM jobs j
			JOIN employers e ON e.id = j.employer_id
			JOIN job_categories c ON c.id = j.category_id
			WHERE j.status = 'approved'
			ORDER BY posted_at DESC
			LIMIT :limit";

	$stmt = $pdo->prepare($sql);
	$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
	$stmt->execute();

	return $stmt->fetchAll();
}

/**
 * Helper: slugify chuỗi (dùng cho slug job)
 */
function jobs_slugify(string $str): string {
	$str = trim($str);
	if ($str === '') return 'job';

	// Thử chuyển về ASCII (nếu server không có iconv thì vẫn chạy được)
	if (function_exists('iconv')) {
		$ascii = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $str);
		if ($ascii !== false) {
			$str = $ascii;
		}
	}
	$str = strtolower($str);
	$str = preg_replace('/[^a-z0-9]+/i', '-', $str);
	$str = trim($str, '-');

	return $str !== '' ? $str : 'job';
}

/**
 * Kiểm tra slug job đã tồn tại chưa
 */
function jobs_slug_exists(string $slug): bool {
	$sql  = "SELECT 1 FROM jobs WHERE slug = ? LIMIT 1";
	$stmt = db()->prepare($sql);
	$stmt->execute([$slug]);
	return (bool)$stmt->fetchColumn();
}

/**
 * Tạo slug unique cho job từ title + company_name (tuỳ chọn)
 */
function jobs_generate_unique_slug(string $title, ?string $company_name = null): string {
	$base = $title;
	if ($company_name) {
		$base .= ' ' . $company_name;
	}
	$baseSlug = jobs_slugify($base);
	$slug	  = $baseSlug;
	$counter  = 2;

	while (jobs_slug_exists($slug)) {
		$slug = $baseSlug . '-' . $counter;
		$counter++;
	}
	return $slug;
}

/**
 * Tạo job mới cho một employer.
 *
 * @param int	$employer_id  ID từ bảng employers
 * @param array $input		  Dữ liệu từ form ($_POST)
 *
 * @return array ['ok' => bool, 'errors' => [...], 'job_id' => int|null]
 */
function job_create_for_employer(int $employer_id, array $input): array {
	$errors = [];
	$pdo	= db();

	// Lấy & chuẩn hoá input
	$title		 = trim((string)($input['title']		?? ''));
	$category_id = (int)($input['category_id']		   ?? 0);
	$location	 = trim((string)($input['location']		?? ''));
	$description = trim((string)($input['description']	?? ''));
	$requirements= trim((string)($input['requirements'] ?? ''));
	$salary_raw  = trim((string)($input['salary']		?? ''));
	$deadline	 = trim((string)($input['deadline']		?? ''));

	// ---- Validate ----
	if ($title === '' || mb_strlen($title) < 3) {
		$errors['title'] = 'Job title must be at least 3 characters.';
	}

	if ($category_id <= 0) {
		$errors['category_id'] = 'Please choose a job category.';
	} else {
		// kiểm tra category tồn tại
		$st = $pdo->prepare("SELECT id FROM job_categories WHERE id = ? LIMIT 1");
		$st->execute([$category_id]);
		if (!$st->fetch()) {
			$errors['category_id'] = 'Selected category does not exist.';
		}
	}

	if ($location === '' || mb_strlen($location) < 3) {
		$errors['location'] = 'Location is required and should be at least 3 characters.';
	}

	if ($description === '' || mb_strlen($description) < 10) {
		$errors['description'] = 'Description must be at least 10 characters.';
	}

	$salary = null;
	if ($salary_raw !== '') {
		if (!is_numeric($salary_raw)) {
			$errors['salary'] = 'Salary must be a number.';
		} else {
			$salary = (float)$salary_raw;
			if ($salary < 0) {
				$errors['salary'] = 'Salary cannot be negative.';
			}
		}
	}

	if ($deadline !== '') {
		$d = \DateTime::createFromFormat('Y-m-d', $deadline);
		// check format chính xác (Y-m-d) và không lỗi
		if (!$d || $d->format('Y-m-d') !== $deadline) {
			$errors['deadline'] = 'Deadline must be a valid date (YYYY-MM-DD).';
		}
	}

	if ($errors) {
		return ['ok' => false, 'errors' => $errors, 'job_id' => null];
	}

	// Lấy company_name để tạo slug đẹp hơn
	$company_name = null;
	$stmtEmp = $pdo->prepare("SELECT company_name FROM employers WHERE id = ? LIMIT 1");
	$stmtEmp->execute([$employer_id]);
	$empRow = $stmtEmp->fetch();
	if ($empRow && !empty($empRow['company_name'])) {
		$company_name = $empRow['company_name'];
	}

	$slug = jobs_generate_unique_slug($title, $company_name);

	// ---- Insert job ----
	try {
		$sql = "INSERT INTO jobs
				(employer_id, category_id, slug, title, location, description, requirements, salary, deadline, status, published_at, created_at, updated_at)
				VALUES
				(:employer_id, :category_id, :slug, :title, :location, :description, :requirements, :salary, :deadline, :status, NULL, NOW(), NOW())";

		$stmt = $pdo->prepare($sql);
		$stmt->bindValue(':employer_id', $employer_id, PDO::PARAM_INT);
		$stmt->bindValue(':category_id', $category_id, PDO::PARAM_INT);
		$stmt->bindValue(':slug',		 $slug,		   PDO::PARAM_STR);
		$stmt->bindValue(':title',		 $title,	   PDO::PARAM_STR);
		$stmt->bindValue(':location',	 $location,    PDO::PARAM_STR);
		$stmt->bindValue(':description', $description, PDO::PARAM_STR);
		$stmt->bindValue(':requirements',$requirements !== '' ? $requirements : null, PDO::PARAM_STR);
		if ($salary !== null) {
			$stmt->bindValue(':salary', $salary);
		} else {
			$stmt->bindValue(':salary', null, PDO::PARAM_NULL);
		}
		if ($deadline !== '') {
			$stmt->bindValue(':deadline', $deadline, PDO::PARAM_STR);
		} else {
			$stmt->bindValue(':deadline', null, PDO::PARAM_NULL);
		}
		// khi mới tạo -> pending chờ duyệt
		$stmt->bindValue(':status', 'pending', PDO::PARAM_STR);

		$stmt->execute();
		$job_id = (int)$pdo->lastInsertId();

		return ['ok' => true, 'errors' => [], 'job_id' => $job_id];
	} catch (PDOException $e) {
		// slug unique Violation, vv.
		return [
			'ok'	 => false,
			'errors' => ['_form' => 'Could not create job. Please try again.'],
			'job_id' => null
		];
	}
}

/**
 * Đếm số job của 1 employer với filter
 */
function employer_jobs_count_with_filters(
	int    $employer_id,
	string $q = '',
	string $status = '',
	?int   $category_id = null
): int {
	$pdo = db();

	$sql = "SELECT COUNT(*)
			FROM jobs j
			JOIN job_categories c ON c.id = j.category_id
			WHERE j.employer_id = :eid";
	$params = [':eid' => $employer_id];

	if ($q !== '') {
		$sql .= " AND (j.title LIKE :q_title OR j.location LIKE :q_location)";
		$like = '%' . $q . '%';
		$params[':q_title']    = $like;
		$params[':q_location'] = $like;
	}

	if ($status !== '') {
		$allowed = ['draft','pending','approved','rejected','inactive'];
		if (in_array($status, $allowed, true)) {
			$sql .= " AND j.status = :status";
			$params[':status'] = $status;
		}
	}

	if ($category_id !== null && $category_id > 0) {
		$sql .= " AND j.category_id = :cid";
		$params[':cid'] = $category_id;
	}

	$stmt = $pdo->prepare($sql);
	$stmt->execute($params);
	return (int)$stmt->fetchColumn();
}

/**
 * Lấy danh sách job của employer với filter + phân trang
 */
function employer_jobs_find_with_filters(
	int    $employer_id,
	string $q = '',
	string $status = '',
	?int   $category_id = null,
	int    $limit = 10,
	int    $offset = 0
): array {
	$pdo = db();

	$sql = "SELECT
				j.id,
				j.slug,
				j.title,
				j.location,
				j.status,
				j.deadline,
				j.created_at,
				j.updated_at,
				c.name AS category_name
			FROM jobs j
			JOIN job_categories c ON c.id = j.category_id
			WHERE j.employer_id = :eid";
	$params = [':eid' => $employer_id];

	// Search theo từ khóa
	if ($q !== '') {
		$sql .= " AND (j.title LIKE :q_title OR j.location LIKE :q_location)";
		$like = '%' . $q . '%';
		$params[':q_title']    = $like;
		$params[':q_location'] = $like;
	}

	// Lọc theo status, chỉ cho phép các trạng thái hợp lệ
	if ($status !== '') {
		$allowed = ['draft','pending','approved','rejected','inactive'];
		if (in_array($status, $allowed, true)) {
			$sql .= " AND j.status = :status";
			$params[':status'] = $status;
		}
	}

	// Lọc theo category
	if ($category_id !== null && $category_id > 0) {
		$sql .= " AND j.category_id = :cid";
		$params[':cid'] = $category_id;
	}

	$sql .= " ORDER BY j.updated_at DESC, j.created_at DESC
			  LIMIT :limit OFFSET :offset";

	$stmt = $pdo->prepare($sql);

	// Bind các param động
	foreach ($params as $key => $val) {
		$stmt->bindValue($key, $val);
	}

	// LIMIT / OFFSET phải bind kiểu INT
	$stmt->bindValue(':limit',	$limit,  PDO::PARAM_INT);
	$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

	$stmt->execute();

	// Cho chắc thì dùng FETCH_ASSOC
	return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Xoá job theo slug, chỉ khi thuộc về employer_id
 * (trả về true nếu xoá được ít nhất 1 row)
 */
function employer_job_delete_by_slug(int $employer_id, string $slug): bool {
	$pdo  = db();
	$sql  = "DELETE FROM jobs WHERE employer_id = :eid AND slug = :slug LIMIT 1";
	$stmt = $pdo->prepare($sql);
	$stmt->execute([
		':eid'	=> $employer_id,
		':slug' => $slug,
	]);
	return $stmt->rowCount() > 0;
}

/**
 * Lấy job theo slug, nhưng đảm bảo thuộc về employer_id
 */
function employer_job_find_by_slug(int $employer_id, string $slug): ?array {
	$pdo  = db();
	$sql  = "SELECT
				j.*,
				c.name AS category_name
			 FROM jobs j
			 JOIN job_categories c ON c.id = j.category_id
			 WHERE j.employer_id = :eid
			   AND j.slug = :slug
			 LIMIT 1";
	$stmt = $pdo->prepare($sql);
	$stmt->execute([
		':eid'	=> $employer_id,
		':slug' => $slug,
	]);
	$row = $stmt->fetch();
	return $row ?: null;
}

/**
 * Cập nhật job cho employer theo slug
 *
 * @param int	 $employer_id  employer hiện tại
 * @param string $slug		   slug của job
 * @param array  $input		   $_POST
 *
 * @return array ['ok' => bool, 'errors' => [...]]
 */
function job_update_for_employer(int $employer_id, string $slug, array $input): array {
	$pdo	= db();
	$errors = [];

	// Lấy job hiện tại để chắc chắn tồn tại
	$current = employer_job_find_by_slug($employer_id, $slug);
	if (!$current) {
		return [
			'ok'	 => false,
			'errors' => ['_form' => 'Job not found or you do not have permission to edit this job.'],
		];
	}

	// Lấy & chuẩn hoá input
	$title		  = trim((string)($input['title']		 ?? ''));
	$category_id  = (int)($input['category_id']			?? 0);
	$location	  = trim((string)($input['location']	 ?? ''));
	$description  = trim((string)($input['description']  ?? ''));
	$requirements = trim((string)($input['requirements'] ?? ''));
	$salary_raw   = trim((string)($input['salary']		 ?? ''));
	$deadline	  = trim((string)($input['deadline']	 ?? ''));

	// ---- Validate ----
	if ($title === '' || mb_strlen($title) < 3) {
		$errors['title'] = 'Job title must be at least 3 characters.';
	}

	if ($category_id <= 0) {
		$errors['category_id'] = 'Please choose a job category.';
	} else {
		// kiểm tra category tồn tại
		$st = $pdo->prepare("SELECT id FROM job_categories WHERE id = ? LIMIT 1");
		$st->execute([$category_id]);
		if (!$st->fetch()) {
			$errors['category_id'] = 'Selected category does not exist.';
		}
	}

	if ($location === '' || mb_strlen($location) < 3) {
		$errors['location'] = 'Location is required and should be at least 3 characters.';
	}

	if ($description === '' || mb_strlen($description) < 10) {
		$errors['description'] = 'Description must be at least 10 characters.';
	}

	$salary = null;
	if ($salary_raw !== '') {
		if (!is_numeric($salary_raw)) {
			$errors['salary'] = 'Salary must be a number.';
		} else {
			$salary = (float)$salary_raw;
			if ($salary < 0) {
				$errors['salary'] = 'Salary cannot be negative.';
			}
		}
	}

	if ($deadline !== '') {
		$d = \DateTime::createFromFormat('Y-m-d', $deadline);
		if (!$d || $d->format('Y-m-d') !== $deadline) {
			$errors['deadline'] = 'Deadline must be a valid date (YYYY-MM-DD).';
		}
	}

	if ($errors) {
		return ['ok' => false, 'errors' => $errors];
	}

	// ---- Update job ----
	try {
		$sql = "UPDATE jobs
				SET category_id  = :category_id,
					title		 = :title,
					location	 = :location,
					description  = :description,
					requirements = :requirements,
					salary		 = :salary,
					deadline	 = :deadline,
					updated_at	 = NOW()
				WHERE employer_id = :employer_id
				  AND slug		  = :slug
				LIMIT 1";

		$stmt = $pdo->prepare($sql);
		$stmt->bindValue(':category_id',  $category_id,  PDO::PARAM_INT);
		$stmt->bindValue(':title',		  $title,		 PDO::PARAM_STR);
		$stmt->bindValue(':location',	  $location,	 PDO::PARAM_STR);
		$stmt->bindValue(':description',  $description,  PDO::PARAM_STR);
		$stmt->bindValue(':requirements', $requirements !== '' ? $requirements : null, PDO::PARAM_STR);

		if ($salary !== null) {
			$stmt->bindValue(':salary', $salary);
		} else {
			$stmt->bindValue(':salary', null, PDO::PARAM_NULL);
		}

		if ($deadline !== '') {
			$stmt->bindValue(':deadline', $deadline, PDO::PARAM_STR);
		} else {
			$stmt->bindValue(':deadline', null, PDO::PARAM_NULL);
		}

		$stmt->bindValue(':employer_id', $employer_id, PDO::PARAM_INT);
		$stmt->bindValue(':slug',		 $slug,		   PDO::PARAM_STR);

		$stmt->execute();

		if ($stmt->rowCount() < 1) {
			// Không update được (vd: bị xoá giữa chừng)
			return [
				'ok'	 => false,
				'errors' => ['_form' => 'Could not update this job. It may have been removed.'],
			];
		}

		return ['ok' => true, 'errors' => []];
	} catch (PDOException $e) {
		return [
			'ok'	 => false,
			'errors' => ['_form' => 'Server error while updating job. Please try again.'],
		];
	}
}

/**
 * Lấy danh sách job cho admin với phân trang + filter
 *
 * @return array{
 *	 items: array<int, array<string, mixed>>,
 *	 total: int,
 *	 page: int,
 *	 perPage: int,
 *	 totalPages: int
 * }
 */
function admin_jobs_paginate(
	int $page = 1,
	int $perPage = 20,
	string $search = '',
	string $status = '',
	?int $categoryId = null
): array {
	$db = db();

	$page	 = max(1, $page);
	$perPage = max(1, min(100, $perPage));
	$offset  = ($page - 1) * $perPage;

	$where	= [];
	$params = [];

	// search theo job title hoặc company name
	if ($search !== '') {
		$where[]		 = '(j.title LIKE :q_title OR e.company_name LIKE :q_company)';
		$params[':q_title']	 = '%' . $search . '%';
		$params[':q_company'] = '%' . $search . '%';
	}

	// filter status
	if ($status !== '') {
		$where[]		  = 'j.status = :st';
		$params[':st']	  = $status;
	}

	// filter category
	if (!is_null($categoryId) && $categoryId > 0) {
		$where[]			= 'j.category_id = :cid';
		$params[':cid']		= $categoryId;
	}

	$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

	// Đếm tổng
	$sqlCount = "
		SELECT COUNT(*) AS cnt
		FROM jobs j
		JOIN employers e	  ON e.id = j.employer_id
		JOIN job_categories c ON c.id = j.category_id
		{$whereSql}
	";
	$stmt = $db->prepare($sqlCount);
	$stmt->execute($params);
	$total = (int)($stmt->fetch()['cnt'] ?? 0);

	$totalPages = (int)max(1, (int)ceil($total / $perPage));

	// Lấy items
	$sql = "
		SELECT
			j.id,
			j.slug,
			j.title,
			j.status,
			j.deadline,
			j.created_at,
			e.company_name,
			c.name AS category_name
		FROM jobs j
		JOIN employers e	  ON e.id = j.employer_id
		JOIN job_categories c ON c.id = j.category_id
		{$whereSql}
		ORDER BY j.created_at DESC
		LIMIT :limit OFFSET :offset
	";
	$stmt = $db->prepare($sql);
	foreach ($params as $k => $v) {
		$stmt->bindValue($k, $v);
	}
	$stmt->bindValue(':limit',	$perPage, PDO::PARAM_INT);
	$stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
	$stmt->execute();
	$items = $stmt->fetchAll() ?: [];

	return [
		'items'		 => $items,
		'total'		 => $total,
		'page'		 => $page,
		'perPage'	 => $perPage,
		'totalPages' => $totalPages,
	];
}

/**
 * Lấy toàn bộ job_categories (id, name) cho filter bên admin jobs
 */
function admin_job_categories_all_simple(): array {
	$db  = db();
	$sql = "SELECT id, name FROM job_categories ORDER BY name ASC";
	return $db->query($sql)->fetchAll() ?: [];
}

/**
 * Đổi trạng thái job + ghi log vào staff_actions
 *
 * $actionType: 'approve' | 'reject' | 'deactivate' | 'reactivate'
 */
function admin_job_change_status(int $jobId, int $staffId, string $actionType): array {
	$db = db();

	$allowed = ['approve','reject','deactivate','reactivate'];
	if (!in_array($actionType, $allowed, true)) {
		return ['ok' => false, 'errors' => ['action_type' => 'Invalid action type']];
	}

	// Lấy job hiện tại
	$stmt = $db->prepare("SELECT id, status, published_at FROM jobs WHERE id = ? LIMIT 1");
	$stmt->execute([$jobId]);
	$job = $stmt->fetch();

	if (!$job) {
		return ['ok' => false, 'errors' => ['job' => 'Job not found']];
	}

	$currentStatus = $job['status'] ?? 'draft';
	$newStatus	   = $currentStatus;
	$updatePubAt   = false;

	switch ($actionType) {
		case 'approve':
			$newStatus	 = 'approved';
			$updatePubAt = true;
			break;
		case 'reject':
			$newStatus = 'rejected';
			break;
		case 'deactivate':
			$newStatus = 'inactive';
			break;
		case 'reactivate':
			// Cho reactivate về approved (nếu bạn muốn về pending thì chỉnh ở đây)
			$newStatus	 = 'approved';
			$updatePubAt = true;
			break;
		default:
			return ['ok' => false, 'errors' => ['action_type' => 'Unsupported action']];
	}

	try {
		$db->beginTransaction();

		if ($updatePubAt) {
			$upd = $db->prepare("UPDATE jobs SET status = ?, published_at = NOW(), updated_at = NOW() WHERE id = ?");
			$upd->execute([$newStatus, $jobId]);
		} else {
			$upd = $db->prepare("UPDATE jobs SET status = ?, updated_at = NOW() WHERE id = ?");
			$upd->execute([$newStatus, $jobId]);
		}

		$ins = $db->prepare("
			INSERT INTO staff_actions (staff_id, job_id, action_type)
			VALUES (?, ?, ?)
		");
		$ins->execute([$staffId, $jobId, $actionType]);

		$db->commit();
		return ['ok' => true, 'new_status' => $newStatus];
	} catch (PDOException $e) {
		$db->rollBack();
		return ['ok' => false, 'errors' => ['_form' => 'Database error. Please try again.']];
	}
}

/**
 * Lấy danh sách jobs cho staff (có filter + pagination)
 * $filters: [
 *   'q'           => string|null,
 *   'status'      => string|null,
 *   'category_id' => int|null,
 * ]
 */
function staff_jobs_search(array $filters, int $limit = 10, int $offset = 0): array {
	$db = db();

	$sql = "SELECT
				j.id,
				j.slug,
				j.title,
				j.status,
				j.deadline,
				j.created_at,
				e.company_name,
				c.name AS category_name
			FROM jobs j
			JOIN employers e      ON e.id = j.employer_id
			JOIN job_categories c ON c.id = j.category_id
			WHERE 1 = 1";
	$params = [];

	if (!empty($filters['q'])) {
		$sql .= " AND (j.title LIKE :q_title OR e.company_name LIKE :q_name)";
		$params[':q_title'] = '%' . $filters['q'] . '%';
		$params[':q_name']  = '%' . $filters['q'] . '%';
	}

	if (!empty($filters['status'])) {
		$sql .= " AND j.status = :status";
		$params[':status'] = $filters['status'];
	}

	if (!empty($filters['category_id'])) {
		$sql .= " AND j.category_id = :cat_id";
		$params[':cat_id'] = (int)$filters['category_id'];
	}

	$sql .= " ORDER BY j.created_at DESC
			  LIMIT :limit OFFSET :offset";

	$stmt = $db->prepare($sql);
	foreach ($params as $k => $v) {
		$stmt->bindValue($k, $v);
	}
	$stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
	$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

	$stmt->execute();
	return $stmt->fetchAll() ?: [];
}

/** Đếm tổng số jobs cho staff (phục vụ pagination) */
function staff_jobs_count(array $filters): int {
	$db = db();

	$sql = "SELECT COUNT(*) AS cnt
			FROM jobs j
			JOIN employers e      ON e.id = j.employer_id
			JOIN job_categories c ON c.id = j.category_id
			WHERE 1 = 1";
	$params = [];

	if (!empty($filters['q'])) {
		$sql .= " AND (j.title LIKE :q_title OR e.company_name LIKE :q_name)";
		$params[':q_title'] = '%' . $filters['q'] . '%';
		$params[':q_name']  = '%' . $filters['q'] . '%';
	}

	if (!empty($filters['status'])) {
		$sql .= " AND j.status = :status";
		$params[':status'] = $filters['status'];
	}

	if (!empty($filters['category_id'])) {
		$sql .= " AND j.category_id = :cat_id";
		$params[':cat_id'] = (int)$filters['category_id'];
	}

	$stmt = $db->prepare($sql);
	$stmt->execute($params);
	$row = $stmt->fetch();

	return (int)($row['cnt'] ?? 0);
}

/**
 * Lấy 1 job cho staff chỉnh sửa
 */
function staff_job_find_for_edit(int $job_id): ?array {
	$db = db();

	$sql = "SELECT
				j.*,
				e.company_name,
				c.name AS category_name
			FROM jobs j
			JOIN employers e      ON e.id = j.employer_id
			JOIN job_categories c ON c.id = j.category_id
			WHERE j.id = :id
			LIMIT 1";

	$stmt = $db->prepare($sql);
	$stmt->execute([':id' => $job_id]);
	$row = $stmt->fetch();

	return $row ?: null;
}

/**
 * Staff cập nhật job (không đổi slug)
 * $data: [
 *   'title', 'category_id', 'location', 'salary',
 *   'deadline', 'description', 'requirements', 'status'
 * ]
 */
function staff_job_update(int $job_id, array $data): bool {
	$db = db();

	$sql = "UPDATE jobs
			SET
				title        = :title,
				category_id  = :category_id,
				location     = :location,
				salary       = :salary,
				deadline     = :deadline,
				description  = :description,
				requirements = :requirements,
				status       = :status,
				updated_at   = NOW()
			WHERE id = :id
			LIMIT 1";

	$stmt = $db->prepare($sql);
	return $stmt->execute([
		':title'        => $data['title'],
		':category_id'  => (int)$data['category_id'],
		':location'     => $data['location'],
		':salary'       => $data['salary'] !== '' ? $data['salary'] : null,
		':deadline'     => $data['deadline'] !== '' ? $data['deadline'] : null,
		':description'  => $data['description'],
		':requirements' => $data['requirements'],
		':status'       => $data['status'],
		':id'           => $job_id,
	]);
}

/**
 * Lấy 1 job theo slug, kèm thông tin employer + category
 */
function job_find_by_slug_with_relations(string $slug): ?array {
	$slug = trim($slug);
	if ($slug === '') return null;

	$sql = "
		SELECT
			j.*,
			c.name  AS category_name,
			c.slug  AS category_slug,
			e.company_name,
			e.slug          AS employer_slug,
			e.description   AS employer_description,
			e.logo_url,
			e.website_url,
			e.user_id       AS employer_user_id
		FROM jobs j
		JOIN job_categories c ON c.id = j.category_id
		JOIN employers       e ON e.id = j.employer_id
		WHERE j.slug = ?
		LIMIT 1
	";

	$stmt = db()->prepare($sql);
	$stmt->execute([$slug]);
	$row = $stmt->fetch();

	return $row ?: null;
}

/**
 * Lấy một số job liên quan cùng category (trừ job hiện tại), chỉ lấy job đã approved
 */
function jobs_find_related_by_category(int $category_id, int $exclude_job_id, int $limit = 4): array {
	$sql = "
		SELECT
			j.id,
			j.slug,
			j.title,
			j.location,
			e.company_name
		FROM jobs j
		JOIN employers e ON e.id = j.employer_id
		WHERE j.category_id = ?
		  AND j.id <> ?
		  AND j.status = 'approved'
		ORDER BY j.published_at DESC, j.created_at DESC
		LIMIT ?
	";

	$stmt = db()->prepare($sql);
	$stmt->bindValue(1, $category_id, PDO::PARAM_INT);
	$stmt->bindValue(2, $exclude_job_id, PDO::PARAM_INT);
	$stmt->bindValue(3, $limit, PDO::PARAM_INT);
	$stmt->execute();

	return $stmt->fetchAll() ?: [];
}
