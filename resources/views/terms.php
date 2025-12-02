<?php
require_once __DIR__ . '/../../app/models/auth.php';

$baseUrl  = defined('BASE_URL') ? BASE_URL : '/';
$me       = $me ?? current_user();

function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?>

<link rel="stylesheet" href="css/terms.css">

<div class="legal-page">
	<header class="legal-header">
		<div class="legal-badge">
			<i class="fa-solid fa-shield-alt"></i>
			<span>Terms & Conditions</span>
		</div>

		<h1 class="legal-title">
			<i class="fa-solid fa-file-contract"></i>
			<span>Terms & Conditions – Maiko Job Site</span>
		</h1>

		<p class="legal-subtitle">
			Please read these Terms & Conditions carefully before using Maiko Job Site as an employer, candidate, staff, or admin.
		</p>

		<p class="legal-meta">
			Last updated: 2025 • Platform: <span class="legal-highlight">Maiko Job Site</span>
		</p>
	</header>

	<section class="legal-section">
		<h2>
			<i class="fa-regular fa-circle-dot"></i>
			<span>1. Acceptance of terms</span>
		</h2>
		<p>
			By accessing or using Maiko Job Site (the “Platform”), you agree to be bound by these Terms & Conditions
			and all applicable policies. If you do not agree, you should not use the Platform.
		</p>
		<p>
			If you create an account as an <span class="legal-highlight">employer</span>, <span class="legal-highlight">candidate</span>,
			<span class="legal-highlight">staff</span>, or <span class="legal-highlight">admin</span>, you are responsible for any activity
			performed under your account.
		</p>
	</section>

	<section class="legal-section">
		<h2>
			<i class="fa-regular fa-user"></i>
			<span>2. User accounts & roles</span>
		</h2>
		<p>The Platform supports multiple roles defined in the system:</p>
		<ul class="legal-list">
			<li><strong>Admin</strong> – manages users, categories, and global settings.</li>
			<li><strong>Staff</strong> – moderates job postings and handles reports.</li>
			<li><strong>Employer</strong> – manages company profile and posts jobs.</li>
			<li><strong>Candidate</strong> – browses jobs and applies according to each employer’s process.</li>
		</ul>
		<p>
			You agree to provide accurate, current, and complete information when registering and to update your
			profile if information changes (such as contact details or company information).
		</p>
	</section>

	<section class="legal-section">
		<h2>
			<i class="fa-solid fa-briefcase"></i>
			<span>3. Job postings and content</span>
		</h2>
		<p>
			Employers are solely responsible for the accuracy, legality, and clarity of the job postings they create.
			Content must not:
		</p>
		<ul class="legal-list">
			<li>Contain discriminatory, abusive, or illegal language.</li>
			<li>Promote fraudulent, misleading, or non-existent positions.</li>
			<li>Violate any applicable labor, privacy, or advertising law.</li>
		</ul>
		<p>
			Staff and Admin may <strong>approve, reject, deactivate, or edit</strong> job postings in accordance with
			the Platform’s moderation rules to protect candidates and the reputation of Maiko Job Site.
		</p>
	</section>

	<section class="legal-section">
		<h2>
			<i class="fa-solid fa-lock"></i>
			<span>4. Privacy & data protection</span>
		</h2>
		<p>
			We care about privacy. Personal data (such as name, email, and profile details) is processed only for
			purposes related to recruitment, account management, and platform improvement.
		</p>
		<p>
			Please review our <a href="<?= e($baseUrl . 'privacy') ?>" class="legal-link">Privacy Policy</a>
			(if available in your installation) to understand how we collect, use, and store your data.
		</p>
	</section>

	<section class="legal-section">
		<h2>
			<i class="fa-solid fa-triangle-exclamation"></i>
			<span>5. Acceptable use & prohibited actions</span>
		</h2>
		<p>When using Maiko Job Site, you agree NOT to:</p>
		<ul class="legal-list">
			<li>Attempt to bypass security measures or access unauthorized areas.</li>
			<li>Scrape or mass-harvest data without written permission.</li>
			<li>Upload malicious code, spam, or harmful scripts.</li>
			<li>Impersonate another person or misrepresent your identity.</li>
		</ul>
		<p>
			Violation of these rules may result in suspension or termination of your account without prior notice.
		</p>
	</section>

	<section class="legal-section">
		<h2>
			<i class="fa-solid fa-scale-balanced"></i>
			<span>6. Limitation of liability</span>
		</h2>
		<p>
			Maiko Job Site is a learning-focused platform and does not guarantee that every job posting leads to a successful
			hire or that all information provided by employers or candidates is accurate.
		</p>
		<p>
			To the maximum extent permitted by law, the Platform and its maintainers are not liable for:
		</p>
		<ul class="legal-list">
			<li>Any hiring decisions made by employers.</li>
			<li>Loss or damage arising from the use or inability to use the Platform.</li>
			<li>Content created by third-party users (employers, staff, or candidates).</li>
		</ul>
	</section>

	<section class="legal-section">
		<h2>
			<i class="fa-solid fa-pencil-ruler"></i>
			<span>7. Changes to these terms</span>
		</h2>
		<p>
			We may update these Terms & Conditions from time to time to reflect changes in law, features, or internal
			policies. When we do, the “Last updated” date at the top will be revised.
		</p>
		<p>
			By continuing to use the Platform after changes are published, you agree to the updated terms.
		</p>
	</section>

	<section class="legal-section">
		<h2>
			<i class="fa-regular fa-envelope"></i>
			<span>8. Contact & questions</span>
		</h2>
		<p>
			If you have any questions about these Terms & Conditions, please reach out via the
			<a href="<?= e($baseUrl . 'contact') ?>" class="legal-link">Contact</a> page. Our staff will review your
			message and respond as soon as possible.
		</p>
	</section>

	<div class="legal-callout">
		<i class="fa-solid fa-circle-info"></i>
		<div>
			This page is provided for educational purposes as part of the Maiko Job Site assignment.
			You may adapt the wording to match your local legal requirements or school guidelines.
		</div>
	</div>
</div>
