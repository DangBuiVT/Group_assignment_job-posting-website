<?php
// app/models/job_categories.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/slug.php';

/**
 * Phân trang job_categories cho admin, kèm đếm số job trong mỗi category.
 *
 * @return array{rows: array<int, array>, totalRows: int}
 */
function admin_job_categories_paginate(int $page, int $perPage, string $search = ''): array {
	$pdo	 = db();
	$page	 = max(1, $page);
	$perPage = max(1, $perPage);
	$offset  = ($page - 1) * $perPage;

	$params = [];
	$where	= '';

	if ($search !== '') {
		$where		   = 'WHERE c.name LIKE :kw_name OR c.slug LIKE :kw_slug';
		$params[':kw_name'] = '%' . $search . '%';
		$params[':kw_slug'] = '%' . $search . '%';
	}

	// Đếm tổng
	$sqlCount = "SELECT COUNT(*) FROM job_categories c {$where}";
	$stmt	  = $pdo->prepare($sqlCount);
	foreach ($params as $k => $v) {
		$stmt->bindValue($k, $v, PDO::PARAM_STR);
	}
	$stmt->execute();
	$totalRows = (int)$stmt->fetchColumn();

	// Lấy rows + số job trong mỗi category
	$sql = "SELECT
				c.*,
				COUNT(j.id) AS jobs_count
			FROM job_categories c
			LEFT JOIN jobs j ON j.category_id = c.id
			{$where}
			GROUP BY c.id, c.name, c.slug, c.created_at, c.updated_at
			ORDER BY c.created_at DESC
			LIMIT :limit OFFSET :offset";

	$stmt = $pdo->prepare($sql);
	foreach ($params as $k => $v) {
		$stmt->bindValue($k, $v, PDO::PARAM_STR);
	}
	$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
	$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
	$stmt->execute();

	$rows = $stmt->fetchAll();

	return [
		'rows'		=> $rows ?: [],
		'totalRows' => $totalRows,
	];
}

/**
 * Tạo mới job category.
 *
 * @return array{ok: bool, errors?: array<string,string>, id?: int}
 */
function admin_job_category_create(string $name, ?string $slugRaw = null): array {
	$errors = [];
	$name	= trim($name);
	$slugRaw = $slugRaw !== null ? trim($slugRaw) : null;

	if ($name === '' || mb_strlen($name) < 2) {
		$errors['name'] = 'Category name must be at least 2 characters.';
	}

	// Tạo slug (nếu không nhập thì auto từ name)
	if ($slugRaw === null || $slugRaw === '') {
		$slug = slugify($name, 180);
	} else {
		$slug = slugify($slugRaw, 180);
	}

	if ($slug === '') {
		$errors['slug'] = 'Slug cannot be empty.';
	}

	if ($errors) {
		return ['ok' => false, 'errors' => $errors];
	}

	$pdo = db();

	try {
		$stmt = $pdo->prepare('INSERT INTO job_categories (name, slug) VALUES (?, ?)');
		$stmt->execute([$name, $slug]);

		return [
			'ok' => true,
			'id' => (int)$pdo->lastInsertId(),
		];
	} catch (PDOException $e) {
		$code = (int)($e->errorInfo[1] ?? 0);

		if ($code === 1062) {
			// Duplicate
			$msg = $e->getMessage();
			if (str_contains($msg, 'name')) {
				$errors['name'] = 'Category name already exists.';
			} elseif (str_contains($msg, 'slug')) {
				$errors['slug'] = 'Slug already exists.';
			} else {
				$errors['_form'] = 'Category already exists.';
			}
			return ['ok' => false, 'errors' => $errors];
		}

		return ['ok' => false, 'errors' => ['_form' => 'Database error. Please try again.']];
	}
}

/**
 * Xoá category theo id.
 * Lưu ý: FK jobs.category_id ON DELETE RESTRICT nên nếu đang có job dùng sẽ lỗi 1451.
 *
 * @return array{ok: bool, error?: string}
 */
function admin_job_category_delete(int $id): array {
	$pdo = db();

	try {
		$stmt = $pdo->prepare('DELETE FROM job_categories WHERE id = ? LIMIT 1');
		$stmt->execute([$id]);

		if ($stmt->rowCount() < 1) {
			return ['ok' => false, 'error' => 'Category not found.'];
		}

		return ['ok' => true];
	} catch (PDOException $e) {
		// 23000 / 1451: foreign key constraint (đang có job sử dụng)
		$sqlState = $e->getCode();
		$errno	  = (int)($e->errorInfo[1] ?? 0);

		if ($sqlState === '23000' && $errno === 1451) {
			return [
				'ok'	=> false,
				'error' => 'Cannot delete this category because there are jobs using it.',
			];
		}

		return ['ok' => false, 'error' => 'Database error. Please try again.'];
	}
}

/**
 * Lấy 1 category theo id (phục vụ edit sau này nếu cần).
 */
function admin_job_category_find(int $id): ?array {
	$stmt = db()->prepare('SELECT * FROM job_categories WHERE id = ? LIMIT 1');
	$stmt->execute([$id]);
	$row = $stmt->fetch();
	return $row ?: null;
}

/**
 * Cập nhật category (nếu sau này bạn làm trang edit riêng).
 */
function admin_job_category_update(int $id, string $name, ?string $slugRaw = null): array {
	$errors = [];
	$name	= trim($name);
	$slugRaw = $slugRaw !== null ? trim($slugRaw) : null;

	if ($name === '' || mb_strlen($name) < 2) {
		$errors['name'] = 'Category name must be at least 2 characters.';
	}

	if ($slugRaw === null || $slugRaw === '') {
		$slug = slugify($name, 180);
	} else {
		$slug = slugify($slugRaw, 180);
	}

	if ($slug === '') {
		$errors['slug'] = 'Slug cannot be empty.';
	}

	if ($errors) {
		return ['ok' => false, 'errors' => $errors];
	}

	$pdo = db();

	try {
		$stmt = $pdo->prepare('UPDATE job_categories SET name = ?, slug = ? WHERE id = ?');
		$stmt->execute([$name, $slug, $id]);

		return ['ok' => true];
	} catch (PDOException $e) {
		$code = (int)($e->errorInfo[1] ?? 0);

		if ($code === 1062) {
			$msg = $e->getMessage();
			if (str_contains($msg, 'name')) {
				$errors['name'] = 'Category name already exists.';
			} elseif (str_contains($msg, 'slug')) {
				$errors['slug'] = 'Slug already exists.';
			} else {
				$errors['_form'] = 'Category already exists.';
			}
			return ['ok' => false, 'errors' => $errors];
		}

		return ['ok' => false, 'errors' => ['_form' => 'Database error. Please try again.']];
	}
}
