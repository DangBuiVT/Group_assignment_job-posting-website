<?php
// app/models/staff_moderation.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';

/**
 * Thống kê tổng quan cho staff dashboard
 * - pending: số job đang chờ duyệt
 * - approved_today: số job được approve hôm nay (bởi tất cả staff)
 * - rejected_today: số job bị reject hôm nay (bởi tất cả staff)
 * - actions_last_7days: tổng số action trong 7 ngày gần nhất (bởi tất cả staff)
 */
function staff_dashboard_stats(): array {
	$pdo = db();

	// pending
	$pending = (int)$pdo->query(
		"SELECT COUNT(*) FROM jobs WHERE status = 'pending'"
	)->fetchColumn();

	// approved_today
	$approved_today = (int)$pdo->query(
		"SELECT COUNT(*) 
		 FROM staff_actions 
		 WHERE action_type = 'approve' 
		   AND DATE(action_date) = CURDATE()"
	)->fetchColumn();

	// rejected_today
	$rejected_today = (int)$pdo->query(
		"SELECT COUNT(*) 
		 FROM staff_actions 
		 WHERE action_type = 'reject' 
		   AND DATE(action_date) = CURDATE()"
	)->fetchColumn();

	// actions_last_7days
	$actions_last_7days = (int)$pdo->query(
		"SELECT COUNT(*) 
		 FROM staff_actions 
		 WHERE action_date >= (NOW() - INTERVAL 7 DAY)"
	)->fetchColumn();

	return [
		'pending'			 => $pending,
		'approved_today'	 => $approved_today,
		'rejected_today'	 => $rejected_today,
		'actions_last_7days' => $actions_last_7days,
	];
}

/**
 * Lấy danh sách job đang pending (cho staff duyệt)
 * Join với employers & job_categories để có company_name + category_name
 */
function staff_pending_jobs(int $limit = 10): array {
	$pdo = db();

	$sql = "SELECT
				j.id,
				j.slug,
				j.title,
				j.location,
				j.created_at,
				c.name AS category_name,
				e.company_name
			FROM jobs j
			JOIN job_categories c ON c.id = j.category_id
			JOIN employers e	 ON e.id = j.employer_id
			WHERE j.status = 'pending'
			ORDER BY j.created_at ASC
			LIMIT :limit";

	$stmt = $pdo->prepare($sql);
	$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
	$stmt->execute();

	return $stmt->fetchAll();
}

/**
 * Lịch sử moderation gần đây của 1 staff
 * Join staff_actions + jobs + employers
 */
function staff_recent_actions_for_staff(int $staff_id, int $limit = 10): array {
	$pdo = db();

	$sql = "SELECT
				sa.action_type,
				sa.action_date,
				j.slug		AS job_slug,
				j.title		AS job_title,
				e.company_name
			FROM staff_actions sa
			JOIN jobs j		 ON j.id = sa.job_id
			JOIN employers e ON e.id = j.employer_id
			WHERE sa.staff_id = :sid
			ORDER BY sa.action_date DESC
			LIMIT :limit";

	$stmt = $pdo->prepare($sql);
	$stmt->bindValue(':sid',   $staff_id, PDO::PARAM_INT);
	$stmt->bindValue(':limit', $limit,	  PDO::PARAM_INT);
	$stmt->execute();

	return $stmt->fetchAll();
}

/**
 * Thao tác moderation: approve/reject/... trên 1 job
 * - staff_id: user đang login (role staff/admin)
 * - job_id : job cần xử lý
 * - action_type: 'approve' | 'reject' | 'deactivate' | 'reactivate' | 'edit'
 */
function staff_moderate_job(int $staff_id, int $job_id, string $action_type): array {
	$pdo = db();
	$valid = ['approve','reject','deactivate','reactivate','edit'];

	if (!in_array($action_type, $valid, true)) {
		return ['ok' => false, 'error' => 'Invalid action type.'];
	}

	try {
		$pdo->beginTransaction();

		// Lấy job hiện tại
		$stmt = $pdo->prepare("SELECT id, status, published_at FROM jobs WHERE id = ? LIMIT 1 FOR UPDATE");
		$stmt->execute([$job_id]);
		$job = $stmt->fetch();

		if (!$job) {
			$pdo->rollBack();
			return ['ok' => false, 'error' => 'Job not found.'];
		}

		// Xác định status mới nếu action là approve/reject/deactivate/reactivate
		$newStatus = null;
		$setPublishedAt = false;
		if ($action_type === 'approve') {
			$newStatus = 'approved';
			// nếu lần đầu approve -> published_at
			if (empty($job['published_at'])) {
				$setPublishedAt = true;
			}
		} elseif ($action_type === 'reject') {
			$newStatus = 'rejected';
		} elseif ($action_type === 'deactivate') {
			$newStatus = 'inactive';
		} elseif ($action_type === 'reactivate') {
			$newStatus = 'approved';
		}

		if ($newStatus !== null) {
			$sql = "UPDATE jobs 
					SET status = :status, updated_at = NOW()";
			if ($setPublishedAt) {
				$sql .= ", published_at = NOW()";
			}
			$sql .= " WHERE id = :id LIMIT 1";

			$up = $pdo->prepare($sql);
			$up->execute([
				':status' => $newStatus,
				':id'	  => $job_id,
			]);
		}

		// Insert staff_actions
		$ins = $pdo->prepare(
			"INSERT INTO staff_actions (staff_id, job_id, action_type)
			 VALUES (:staff_id, :job_id, :action_type)"
		);
		$ins->execute([
			':staff_id'    => $staff_id,
			':job_id'	   => $job_id,
			':action_type' => $action_type,
		]);

		$pdo->commit();
		return ['ok' => true];

	} catch (PDOException $e) {
		if ($pdo->inTransaction()) {
			$pdo->rollBack();
		}
		return ['ok' => false, 'error' => 'Database error. Please try again.'];
	}
}
