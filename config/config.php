<?php
declare(strict_types=1);

/**
 * Khởi tạo session (SameSite + HttpOnly)
 */
$secure   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
$lifetime = 60 * 60 * 24 * 7; // 7 ngày
session_set_cookie_params([
	'lifetime' => $lifetime,
	'path'     => '/',
	'domain'   => '',
	'secure'   => $secure,
	'httponly' => true,
	'samesite' => 'Lax',
]);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

/**
 * App config
 */
define('APP_NAME', 'Maiko');
define('BASE_URL', '/'); // nếu chạy trong subdir: '/bookhub/public/'

/**
 * MySQL config
 */
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'job_posting');
define('DB_USER', 'thaibao');
define('DB_PASS', 'Th@ib@o0309');

/**
 * OAuth (placeholder)
 */
define('GOOGLE_CLIENT_ID',     '488814711662-l1j1385d2aik5eji30qu2i0rc34qu0kj.apps.googleusercontent.com');
define('GOOGLE_CLIENT_SECRET', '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');
define('FACEBOOK_APP_ID',      '855649380298844');
define('FACEBOOK_APP_SECRET',  'e16afefb865c7cd58990288441dd6be5');

// === SMTP config ===
define('SMTP_HOST', 'smtp.gmail.com');   // hoặc SMTP của bạn
define('SMTP_PORT', 587);                // 587 (TLS) hoặc 465 (SSL)
define('SMTP_USER', 'buithaibao0309@gmail.com');   // tài khoản SMTP
define('SMTP_PASS', 'hknbxfxfmdrfklix');
define('SMTP_FROM', 'buithaibao0309@gmail.com');   // From
define('SMTP_FROM_NAME', 'Maiko Job Site');
define('SMTP_ENCRYPTION', 'tls');        // 'tls' hoặc 'ssl'

/**
 * PDO kết nối MySQL
 */
function db(): PDO {
	static $pdo = null;
	if ($pdo instanceof PDO) return $pdo;

	$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
	$pdo = new PDO($dsn, DB_USER, DB_PASS, [
		PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
		PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
		PDO::ATTR_EMULATE_PREPARES   => false,
	]);
	return $pdo;
}
?>
