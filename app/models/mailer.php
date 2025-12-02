<?php
// app/models/mailer.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Gửi email reset password cho user
 *
 * @param string $to      Email người nhận
 * @param string $resetUrl Link reset password đầy đủ (absolute URL)
 */
function send_reset_email(string $to, string $resetUrl): void {
	$mail = new PHPMailer(true);

	try {
		// Cấu hình SMTP
		$mail->isSMTP();
		$mail->Host       = SMTP_HOST;
		$mail->SMTPAuth   = true;
		$mail->Username   = SMTP_USER;
		$mail->Password   = SMTP_PASS;
		$mail->SMTPSecure = SMTP_ENCRYPTION;  // 'tls' hoặc 'ssl'
		$mail->Port       = SMTP_PORT;

		// From / To
		$mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
		$mail->addAddress($to);
		$mail->addReplyTo(SMTP_FROM, SMTP_FROM_NAME);

		// Nội dung
		$mail->CharSet = 'UTF-8';
		$mail->isHTML(true);

		$appName = APP_NAME . ' Job Site';

		$mail->Subject = $appName . ' - Reset your password';

		$safeUrl = htmlspecialchars($resetUrl, ENT_QUOTES, 'UTF-8');

		$mail->Body = <<<HTML
		<div style="font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;font-size:15px;color:#0f172a;background:#f9fafb;padding:16px">
			<div style="max-width:520px;margin:0 auto;background:#ffffff;border-radius:12px;border:1px solid #e5e7eb;padding:20px 22px;">
				<h2 style="margin:0 0 10px;font-size:20px;color:#111827;">
					{$appName} — Reset your password
				</h2>

				<p style="margin:10px 0 8px;color:#374151;">
					We received a request to reset your {$appName} password.
				</p>

				<p style="margin:8px 0 16px;color:#4b5563;">
					Click the button below to choose a new password. This link is valid for
					<strong>30 minutes</strong>.
				</p>

				<p style="margin:18px 0;text-align:center;">
					<a href="{$safeUrl}"
					   style="background:linear-gradient(90deg,#22c55e,#14b8a6);color:#0f172a;text-decoration:none;
					          padding:12px 18px;border-radius:999px;font-weight:600;display:inline-block;">
						Reset your password
					</a>
				</p>

				<p style="margin:12px 0 6px;color:#4b5563;font-size:14px;">
					If the button doesn’t work, copy and paste this link into your browser:
				</p>

				<p style="margin:4px 0 16px;word-break:break-all;font-size:13px;color:#1d4ed8;">
					<a href="{$safeUrl}" style="color:#1d4ed8;text-decoration:underline;">{$safeUrl}</a>
				</p>

				<hr style="border:none;border-top:1px solid #e5e7eb;margin:18px 0">

				<p style="margin:6px 0 0;color:#6b7280;font-size:13px;">
					If you didn’t request a password reset, you can safely ignore this email.
					Your password will remain unchanged.
				</p>
			</div>
		</div>
		HTML;

		$mail->AltBody = $appName . " — Reset your password\n\n"
			. "We received a request to reset your password.\n\n"
			. "Open this link within 30 minutes:\n{$resetUrl}\n\n"
			. "If you didn’t request this, you can ignore this email.";

		$mail->send();
	} catch (Exception $e) {
		// Ghi log để debug, không vứt lỗi ra ngoài để tránh lộ thông tin
		error_log('Mailer Error: ' . $mail->ErrorInfo);
	}
}
