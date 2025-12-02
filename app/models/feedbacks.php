<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';

/**
 * Lấy danh sách feedback với filter + phân trang
 *
 * @return array{rows: array<int, array>, total: int}
 */
function feedbacks_search_paginated(
	PDO $db,
	string $q = '',
	string $email = '',
	string $subject = '',
	int $page = 1,
	int $perPage = 10
): array {
	$page    = max(1, $page);
	$perPage = max(1, $perPage);
	$offset  = ($page - 1) * $perPage;

	$where  = [];
	$params = [];

	// filter keyword q: name / email / subject / message
	if ($q !== '') {
		$where[] = '(name LIKE :q_name OR email LIKE :q_email OR subject LIKE :q_subject OR message LIKE :q_message)';
		$params[':q_name'] = '%' . $q . '%';
		$params[':q_email'] = '%' . $q . '%';
		$params[':q_subject'] = '%' . $q . '%';
		$params[':q_message'] = '%' . $q . '%';
	}

	// filter email (contains)
	if ($email !== '') {
		$where[] = 'email LIKE :email';
		$params[':email'] = '%' . $email . '%';
	}

	// filter subject (contains)
	if ($subject !== '') {
		$where[] = 'subject LIKE :subject';
		$params[':subject'] = '%' . $subject . '%';
	}

	$whereSql = '';
	if ($where) {
		$whereSql = 'WHERE ' . implode(' AND ', $where);
	}

	// Đếm tổng
	$countSql = "SELECT COUNT(*) AS c FROM feedbacks {$whereSql}";
	$stmt = $db->prepare($countSql);
	$stmt->execute($params);
	$total = (int)($stmt->fetchColumn() ?? 0);

	// Lấy rows
	$sql = "SELECT id, name, email, subject, message
			FROM feedbacks
			{$whereSql}
			ORDER BY id DESC
			LIMIT :limit OFFSET :offset";
	$stmt2 = $db->prepare($sql);

	// bind params filter
	foreach ($params as $k => $v) {
		$stmt2->bindValue($k, $v, PDO::PARAM_STR);
	}
	// bind limit/offset
	$stmt2->bindValue(':limit',  $perPage, PDO::PARAM_INT);
	$stmt2->bindValue(':offset', $offset,  PDO::PARAM_INT);

	$stmt2->execute();
	$rows = $stmt2->fetchAll() ?: [];

	return [
		'rows'  => $rows,
		'total' => $total,
	];
}

/**
 * Tìm 1 feedback theo id
 */
function feedback_find_by_id(PDO $db, int $id): ?array {
	$stmt = $db->prepare('SELECT id, name, email, subject, message FROM feedbacks WHERE id = ? LIMIT 1');
	$stmt->execute([$id]);
	$row = $stmt->fetch();
	return $row ?: null;
}

/**
 * Tạo một feedback mới
 */
function feedbacks_create(string $name, string $email, string $subject, string $message): array {
	$errors = [];

	$name    = trim($name);
	$email   = trim($email);
	$subject = trim($subject);
	$message = trim($message);

	if ($name === '' || mb_strlen($name) < 2) {
		$errors['name'] = 'Name must be at least 2 characters.';
	}
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		$errors['email'] = 'Invalid email address.';
	}
	if ($subject === '' || mb_strlen($subject) < 3) {
		$errors['subject'] = 'Subject must be at least 3 characters.';
	}
	if ($message === '' || mb_strlen($message) < 5) {
		$errors['message'] = 'Message must be at least 5 characters.';
	}

	if ($errors) {
		return ['ok' => false, 'errors' => $errors];
	}

	try {
		$sql = 'INSERT INTO feedbacks (name, email, subject, message) VALUES (?, ?, ?, ?)';
		$stmt = db()->prepare($sql);
		$stmt->execute([$name, $email, $subject, $message]);

		return ['ok' => true];
	} catch (PDOException $e) {
		return [
			'ok'     => false,
			'errors' => ['_form' => 'Server error. Please try again later.']
		];
	}
}
