<?php
// app/models/staff_actions.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';

/**
 * Ghi log hành động của staff/admin với job
 * $action_type: 'approve','reject','deactivate','reactivate','edit'
 */
function staff_log_action(int $staff_id, int $job_id, string $action_type): void {
	$db = db();

	$sql = "INSERT INTO staff_actions (staff_id, job_id, action_type, action_date)
	        VALUES (:staff_id, :job_id, :action_type, NOW())";

	$stmt = $db->prepare($sql);
	$stmt->execute([
		':staff_id'    => $staff_id,
		':job_id'      => $job_id,
		':action_type' => $action_type,
	]);
}
