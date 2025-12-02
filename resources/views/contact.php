<?php
// app/views/contact.php

$baseUrl = defined('BASE_URL') ? BASE_URL : '/';
$flash   = $flash ?? [];
$errors  = $errors ?? [];
$old     = $old ?? [];

if (empty($_SESSION['csrf_token'])) {
	$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $csrf_token ?? $_SESSION['csrf_token'];

function e(?string $s): string {
	return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<link rel="stylesheet" href="css/contact.css">

<div class="contact-page">
	<section class="contact-hero">
		<div class="contact-hero-inner">
			<h1>Contact Maiko Job Site</h1>
			<p>
				Have a question, found a problem, or want to share feedback?
				Send a message and our staff will get back to you as soon as possible.
			</p>
		</div>
	</section>

	<div class="contact-layout">
		<section class="contact-form-card">
			<?php if (!empty($flash['success'])): ?>
				<div class="contact-flash contact-flash-success">
					<?= e($flash['success']) ?>
				</div>
			<?php endif; ?>

			<?php if (!empty($flash['error']) || !empty($errors['_form'])): ?>
				<div class="contact-flash contact-flash-error">
					<?= e($flash['error'] ?? $errors['_form'] ?? 'Something went wrong. Please try again.') ?>
				</div>
			<?php endif; ?>

			<h2>Send us a message</h2>
			<p class="contact-form-subtitle">
				Fill in the form below and our team will review your feedback.
			</p>

			<form action="<?= e($baseUrl . 'contact') ?>" method="POST" class="contact-form">
				<input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">

				<div class="contact-field-group">
					<label for="name">Your name <span>*</span></label>
					<input
						type="text"
						id="name"
						name="name"
						value="<?= e($old['name'] ?? '') ?>"
						placeholder="Enter your full name"
						required
					>
					<?php if (!empty($errors['name'])): ?>
						<div class="contact-error"><?= e($errors['name']) ?></div>
					<?php endif; ?>
				</div>

				<div class="contact-field-group">
					<label for="email">Email address <span>*</span></label>
					<input
						type="email"
						id="email"
						name="email"
						value="<?= e($old['email'] ?? '') ?>"
						placeholder="name@example.com"
						required
					>
					<?php if (!empty($errors['email'])): ?>
						<div class="contact-error"><?= e($errors['email']) ?></div>
					<?php endif; ?>
				</div>

				<div class="contact-field-group">
					<label for="subject">Subject <span>*</span></label>
					<input
						type="text"
						id="subject"
						name="subject"
						value="<?= e($old['subject'] ?? '') ?>"
						placeholder="What is your message about?"
						required
					>
					<?php if (!empty($errors['subject'])): ?>
						<div class="contact-error"><?= e($errors['subject']) ?></div>
					<?php endif; ?>
				</div>

				<div class="contact-field-group">
					<label for="message">Message <span>*</span></label>
					<textarea
						id="message"
						name="message"
						rows="6"
						placeholder="Write your message here..."
						required
					><?= e($old['message'] ?? '') ?></textarea>
					<?php if (!empty($errors['message'])): ?>
						<div class="contact-error"><?= e($errors['message']) ?></div>
					<?php endif; ?>
				</div>

				<button type="submit" class="contact-submit-btn">
					Send message
				</button>
			</form>
		</section>

		<aside class="contact-side-info">
			<h3>Why contact us?</h3>
			<ul>
				<li>Report fake or suspicious job postings.</li>
				<li>Ask for help using Maiko Job Site.</li>
				<li>Suggest new features or improvements.</li>
				<li>Give feedback about your experience with employers.</li>
			</ul>

			<div class="contact-side-block">
				<h4>How we handle your feedback</h4>
				<p>
					All messages are stored securely and can only be viewed by site staff
					and administrators via the moderation tools. We do not share your
					contact information with employers without your consent.
				</p>
			</div>
		</aside>
	</div>
</div>
