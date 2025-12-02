<?php
// app/models/admin.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';

/**
 * Thống kê tổng quan cho admin dashboard
 * - total_users:	  tổng user
 * - total_employers: tổng employer (bảng employers)
 * - total_jobs:	  tổng job (bảng jobs)
 * - pending_jobs:	  job đang ở trạng thái 'pending'
 */
function admin_dashboard_stats(): array {
	$pdo = db();

	$total_users = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
	$total_employers = (int)$pdo->query("SELECT COUNT(*) FROM employers")->fetchColumn();
	$total_jobs = (int)$pdo->query("SELECT COUNT(*) FROM jobs")->fetchColumn();
	$pending_jobs = (int)$pdo->query("SELECT COUNT(*) FROM jobs WHERE status = 'pending'")->fetchColumn();

	return [
		'total_users'	  => $total_users,
		'total_employers' => $total_employers,
		'total_jobs'	  => $total_jobs,
		'pending_jobs'	  => $pending_jobs,
	];
}

/**
 * Thống kê user theo role (dựa vào roles.name)
 * Trả về:
 * [
 *	 'admin'	 => x,
 *	 'staff'	 => y,
 *	 'employer'  => z,
 *	 'candidate' => t
 * ]
 */
function admin_role_stats(): array {
	$pdo = db();

	$sql = "SELECT r.name AS role_name, COUNT(u.id) AS cnt
			FROM roles r
			LEFT JOIN users u ON u.role_id = r.id
			GROUP BY r.id, r.name";

	$stmt = $pdo->query($sql);
	$rows = $stmt->fetchAll();

	$result = [
		'admin'		=> 0,
		'staff'		=> 0,
		'employer'	=> 0,
		'candidate' => 0,
	];

	foreach ($rows as $row) {
		$name = strtolower((string)$row['role_name']);
		$count = (int)$row['cnt'];

		if (isset($result[$name])) {
			$result[$name] = $count;
		}
	}

	return $result;
}

/**
 * Lấy danh sách job mới nhất (cho admin dashboard)
 * Join employers + job_categories
 */
function admin_recent_jobs(int $limit = 10): array {
	$pdo = db();

	$sql = "SELECT
				j.id,
				j.slug,
				j.title,
				j.status,
				j.created_at,
				e.company_name,
				c.name AS category_name
			FROM jobs j
			JOIN employers e	 ON e.id = j.employer_id
			JOIN job_categories c ON c.id = j.category_id
			ORDER BY j.created_at DESC
			LIMIT :limit";

	$stmt = $pdo->prepare($sql);
	$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
	$stmt->execute();

	return $stmt->fetchAll();
}

/**
 * Lấy staff_actions mới nhất (cho phần Recent moderation activity)
 * Join staff_actions + users (staff) + jobs + employers
 */
function admin_recent_staff_actions(int $limit = 10): array {
	$pdo = db();

	$sql = "SELECT
				sa.action_type,
				sa.action_date,
				j.slug			AS job_slug,
				j.title			AS job_title,
				e.company_name	AS company_name,
				u.name			AS staff_name
			FROM staff_actions sa
			JOIN users u	  ON u.id = sa.staff_id
			JOIN jobs j		  ON j.id = sa.job_id
			JOIN employers e  ON e.id = j.employer_id
			ORDER BY sa.action_date DESC
			LIMIT :limit";

	$stmt = $pdo->prepare($sql);
	$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
	$stmt->execute();

	return $stmt->fetchAll();
}

/**
 * Lấy danh sách job categories mới nhất (cho admin dashboard)
 * Kèm số job trong mỗi category.
 */
function admin_recent_categories(int $limit = 10): array {
	$pdo = db();

	$sql = "SELECT
				c.id,
				c.name,
				c.slug,
				c.created_at,
				COUNT(j.id) AS jobs_count
			FROM job_categories c
			LEFT JOIN jobs j ON j.category_id = c.id
			GROUP BY c.id, c.name, c.slug, c.created_at
			ORDER BY c.created_at DESC
			LIMIT :limit";

	$stmt = $pdo->prepare($sql);
	$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
	$stmt->execute();

	return $stmt->fetchAll();
}
