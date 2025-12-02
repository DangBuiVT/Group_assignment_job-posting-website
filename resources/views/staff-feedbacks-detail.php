<?php

require_once __DIR__ . '/../../app/models/auth.php';

$baseUrl   = defined('BASE_URL') ? BASE_URL : '/';
$me        = $me ?? current_user();
$flash     = $flash ?? [];
$errors    = $errors ?? [];
$feedback  = $feedback ?? null;

function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

if (!$feedback) {
	// fallback hiển thị nếu không có feedback
	?>
	<div style="max-width:700px;margin:40px auto;padding:16px;border:1px solid #FECACA;background:#FEF2F2;border-radius:10px;color:#991B1B;font-size:0.9rem;">
		<strong>Feedback not found.</strong><br>
		<a href="<?= e($baseUrl . 'staff-feedbacks') ?>" style="color:#991B1B;text-decoration:underline;">Back to feedback list</a>
	</div>
	<?php
	return;
}

$id      = (int)($feedback['id'] ?? 0);
$name    = $feedback['name']    ?? '';
$email   = $feedback['email']   ?? '';
$subject = $feedback['subject'] ?? '';
$message = $feedback['message'] ?? '';
?>

<link rel="stylesheet" href="css/staff-feedbacks-detail.css">

<div class="sf-detail-page">
	<header class="sfd-header">
		<div class="sfd-header-left">
			<div class="sfd-breadcrumb">
				<a href="<?= e($baseUrl . 'staff') ?>">Staff</a>
				<span>/</span>
				<a href="<?= e($baseUrl . 'staff-feedbacks') ?>">Feedbacks</a>
				<span>/</span>
				<span>Detail</span>
			</div>
			<h1 class="sfd-title">
				<i class="fa-solid fa-envelope-open-text"></i>
				<span>Feedback detail</span>
			</h1>
			<p class="sfd-sub">
				Review the full message and reply via email if needed.
			</p>
		</div>
		<div class="sfd-actions">
			<a href="<?= e($baseUrl . 'staff-feedbacks') ?>" class="sfd-btn-outline">
				<i class="fa-solid fa-arrow-left"></i>
				<span>Back to list</span>
			</a>
			<?php if ($email): ?>
				<a href="mailto:<?= e($email) ?>?subject=Re%3A%20<?= urlencode($subject ?: '') ?>"
				   class="sfd-btn-primary">
					<i class="fa-solid fa-reply"></i>
					<span>Reply via email</span>
				</a>
			<?php endif; ?>
		</div>
	</header>

	<?php if (!empty($flash['success'])): ?>
		<div class="sfd-flash sfd-flash-success">
			<i class="fa-solid fa-circle-check"></i>
			<div><?= e($flash['success']) ?></div>
		</div>
	<?php endif; ?>
	<?php if (!empty($flash['error']) || !empty($errors['_form'] ?? null)): ?>
		<div class="sfd-flash sfd-flash-error">
			<i class="fa-solid fa-circle-exclamation"></i>
			<div><?= e($flash['error'] ?? $errors['_form'] ?? 'Something went wrong.') ?></div>
		</div>
	<?php endif; ?>

	<section class="sfd-card">
		<div class="sfd-meta">
			<div class="sfd-meta-left">
				<div class="sfd-meta-label">Subject</div>
				<div class="sfd-subject"><?= e($subject ?: 'No subject') ?></div>

				<div class="sfd-from-row">
					<span class="sfd-badge">
						<i class="fa-solid fa-user"></i>
						<span><?= e($name ?: 'Anonymous') ?></span>
					</span>
					<?php if ($email): ?>
						<span>
							<i class="fa-regular fa-envelope"></i>
							<a href="mailto:<?= e($email) ?>" class="sfd-email-link"><?= e($email) ?></a>
						</span>
					<?php endif; ?>
				</div>
			</div>
			<div class="sfd-meta-right">
				<div class="sfd-id-pill">
					<i class="fa-solid fa-hashtag"></i>
					<span>Feedback ID: <?= $id ?></span>
				</div>
			</div>
		</div>

		<div class="sfd-body" id="sfd-message-body"><?= e($message) ?></div>

		<div class="sfd-bottom-actions">
			<button type="button" class="sfd-btn-copy" id="sfd-copy-btn">
				<i class="fa-regular fa-copy"></i>
				<span>Copy message</span>
			</button>
			<?php if ($email): ?>
				<a href="mailto:<?= e($email) ?>?subject=Re%3A%20<?= urlencode($subject ?: '') ?>"
				   class="sfd-btn-outline">
					<i class="fa-solid fa-paper-plane"></i>
					<span>Quick reply</span>
				</a>
			<?php endif; ?>
		</div>
	</section>
</div>

<div class="sfd-toast" id="sfd-toast">
	<i class="fa-solid fa-check"></i>
	<span>Message copied to clipboard</span>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
	const copyBtn  = document.getElementById('sfd-copy-btn');
	const bodyEl   = document.getElementById('sfd-message-body');
	const toastEl  = document.getElementById('sfd-toast');

	if (!copyBtn || !bodyEl || !toastEl) return;

	copyBtn.addEventListener('click', async function () {
		const text = bodyEl.innerText || bodyEl.textContent || '';
		if (!text) return;

		try {
			await navigator.clipboard.writeText(text);
			toastEl.classList.add('show');
			setTimeout(() => toastEl.classList.remove('show'), 1500);
		} catch (e) {
			alert('Cannot copy message. Please try manually.');
		}
	});
});
</script>
