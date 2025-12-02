<?php
$baseUrl = defined('BASE_URL') ? BASE_URL : '/';

function e(?string $s): string {
	return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<link rel="stylesheet" href="css/not-found.css">

<div class="not-found-page">
	<div class="not-found-card">
		<div class="not-found-illustration">
			<span class="not-found-badge">
				<i class="fa-solid fa-triangle-exclamation"></i>
				Page not found
			</span>
			<img src="<?= e($baseUrl . 'images/not-found.jpg') ?>"
			     alt="404 – Page not found illustration">
		</div>

		<div class="not-found-content">
			<div class="not-found-code">
				<i class="fa-regular fa-compass"></i>
				<span>Oops, we lost that page</span>
			</div>
			<h1 class="not-found-title">
				<span class="code-number">404</span>
				<span>We couldn&rsquo;t find this page</span>
			</h1>
			<p class="not-found-text">
				The page you&rsquo;re looking for might have been moved, renamed, or is temporarily unavailable.
			</p>
			<p class="not-found-hint">
				You can go back to the homepage or explore the latest jobs on Maiko Job Site.
			</p>

			<div class="not-found-actions">
				<a href="<?= e($baseUrl) ?>" class="btn-back-home">
					<i class="fa-solid fa-house-chimney"></i>
					<span>Back to home</span>
				</a>
				<a href="<?= e($baseUrl . 'jobs') ?>" class="btn-go-jobs">
					<i class="fa-solid fa-briefcase"></i>
					<span>Browse jobs</span>
				</a>
			</div>

			<div class="not-found-note">
				<i class="fa-regular fa-lightbulb"></i>
				<span>Tip: check the URL or use the main navigation to find what you need.</span>
			</div>
		</div>
	</div>
</div>
