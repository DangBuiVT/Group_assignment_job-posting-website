<?php
// app/models/job_categories.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';

/**
 * Tạo slug URL-friendly từ chuỗi bất kỳ.
 * - Chuyển về lowercase
 * - Bỏ dấu (ở mức cơ bản bằng iconv)
 * - Thay khoảng trắng & ký tự không hợp lệ bằng dấu gạch ngang
 * - Giới hạn độ dài (mặc định 180)
 */
function slugify(string $text, int $maxLength = 180): string {
	$text = trim($text);

	if ($text === '') return '';

	// Chuẩn hoá Unicode, bỏ bớt dấu nếu có thể
	if (function_exists('iconv')) {
		$converted = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
		if ($converted !== false) {
			$text = $converted;
		}
	}

	// Lowercase
	$text = mb_strtolower($text, 'UTF-8');

	// Thay mọi ký tự không phải [a-z0-9]+ bằng dấu -
	$text = preg_replace('~[^a-z0-9]+~', '-', $text) ?? '';

	// Loại bỏ dấu - ở đầu/cuối
	$text = trim($text, '-');

	// Giới hạn độ dài
	if ($maxLength > 0 && mb_strlen($text, 'UTF-8') > $maxLength) {
		$text = mb_substr($text, 0, $maxLength, 'UTF-8');
		$text = rtrim($text, '-');
	}

	return $text;
}
