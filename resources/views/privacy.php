<?php
$baseUrl = defined('BASE_URL') ? BASE_URL : '/';

function e(?string $s): string {
	return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

$lastUpdated = 'March 2025';
?>

<link rel="stylesheet" href="css/privacy.css">

<div class="privacy-page">
	<section class="privacy-hero">
		<div class="privacy-chip-row">
			<div class="privacy-chip">
				<i class="fa-solid fa-shield-halved"></i>
				<span>Privacy first</span>
			</div>
			<div class="privacy-chip">
				<i class="fa-solid fa-briefcase"></i>
				<span>Maiko Job Site</span>
			</div>
		</div>
		<h1 class="privacy-title">
			<i class="fa-solid fa-user-lock"></i>
			<span>Privacy Policy</span>
		</h1>
		<p class="privacy-lead">
			This Privacy Policy explains how Maiko Job Site collects, uses, and protects your personal information
			when you visit our website, create an account, or use any of our services.
		</p>
		<div class="privacy-meta">
			<span>
				<i class="fa-regular fa-calendar"></i>
				Last updated: <?= e($lastUpdated) ?>
			</span>
			<span>
				<i class="fa-regular fa-file-lines"></i>
				Applies to all users: candidates, employers, staff, and admin.
			</span>
		</div>
	</section>

	<section class="privacy-grid">
		<div>
			<!-- 1. Data we collect -->
			<article class="privacy-section-card">
				<div class="privacy-section-header">
					<div class="privacy-section-icon collect">
						<i class="fa-solid fa-database"></i>
					</div>
					<div>
						<h2 class="privacy-section-title">1. Information we collect</h2>
						<p class="privacy-section-desc">
							We only collect the data needed to operate a job platform safely and effectively.
						</p>
					</div>
				</div>
				<div class="privacy-section-body">
					<p>Depending on how you use Maiko Job Site, we may collect:</p>
					<ul class="privacy-ul">
						<li><strong>Account data:</strong> name, email address, password hash, profile picture, role (candidate, employer, staff, admin).</li>
						<li><strong>Employer data:</strong> company name, slug, logo, website, contact person, contact email, phone, and company description.</li>
						<li><strong>Job data:</strong> job titles, descriptions, locations, categories, requirements, salary ranges, and related metadata.</li>
						<li><strong>Technical data:</strong> IP address, browser type, device information, and basic analytics (e.g., pages viewed, time on site).</li>
						<li><strong>Communication data:</strong> messages you send via our contact or feedback forms.</li>
					</ul>
				</div>
			</article>

			<!-- 2. How we use your information -->
			<article class="privacy-section-card">
				<div class="privacy-section-header">
					<div class="privacy-section-icon use">
						<i class="fa-solid fa-gears"></i>
					</div>
					<div>
						<h2 class="privacy-section-title">2. How we use your information</h2>
						<p class="privacy-section-desc">
							Your data is used to deliver and improve the job platform experience.
						</p>
					</div>
				</div>
				<div class="privacy-section-body">
					<p>We use the information we collect to:</p>
					<ul class="privacy-ul">
						<li>Create and manage your user account and login sessions.</li>
						<li>Allow employers to post jobs and manage their company profiles.</li>
						<li>Allow visitors and candidates to search, filter, and view job posts.</li>
						<li>Perform security checks and moderation (e.g., spam or policy-violating content).</li>
						<li>Maintain logs of staff moderation actions for transparency and audit.</li>
						<li>Respond to your support requests, feedback, or complaints.</li>
					</ul>
				</div>
			</article>

			<!-- 3. Cookies & tracking -->
			<article class="privacy-section-card">
				<div class="privacy-section-header">
					<div class="privacy-section-icon cookies">
						<i class="fa-solid fa-cookie-bite"></i>
					</div>
					<div>
						<h2 class="privacy-section-title">3. Cookies and similar technologies</h2>
						<p class="privacy-section-desc">
							We use cookies mainly to keep you signed in and remember basic preferences.
						</p>
					</div>
				</div>
				<div class="privacy-section-body">
					<p>Maiko Job Site may use:</p>
					<ul class="privacy-ul">
						<li><strong>Session cookies:</strong> required for secure login and navigation between pages.</li>
						<li><strong>Preference cookies:</strong> to remember language, filters, or last selected options.</li>
						<li><strong>Analytics (optional):</strong> anonymous usage statistics to improve performance and UX.</li>
					</ul>
					<p>
						You can configure your browser to reject cookies, but some core features (such as sign-in)
						may not work correctly without them.
					</p>
				</div>
			</article>

			<!-- 4. Sharing & third parties -->
			<article class="privacy-section-card">
				<div class="privacy-section-header">
					<div class="privacy-section-icon share">
						<i class="fa-solid fa-share-nodes"></i>
					</div>
					<div>
						<h2 class="privacy-section-title">4. Sharing your information</h2>
						<p class="privacy-section-desc">
							We do not sell your personal data. We only share when necessary.
						</p>
					</div>
				</div>
				<div class="privacy-section-body">
					<p>Your information may be shared in the following cases:</p>
					<ul class="privacy-ul">
						<li><strong>Within the platform:</strong> job details and basic employer profile are public to visitors.</li>
						<li><strong>Service providers:</strong> such as email delivery or cloud hosting, under strict confidentiality.</li>
						<li><strong>Legal requirements:</strong> when required by law, court order, or to protect our legal rights.</li>
					</ul>
					<p>
						We do <strong>not</strong> share your login credentials or private profile details with employers
						or other users without your consent.
					</p>
				</div>
			</article>

			<!-- 5. Your rights -->
			<article class="privacy-section-card">
				<div class="privacy-section-header">
					<div class="privacy-section-icon rights">
						<i class="fa-solid fa-user-check"></i>
					</div>
					<div>
						<h2 class="privacy-section-title">5. Your rights and choices</h2>
						<p class="privacy-section-desc">
							You stay in control of your account and the information you provide.
						</p>
					</div>
				</div>
				<div class="privacy-section-body">
					<p>Depending on your local laws, you may have the right to:</p>
					<ul class="privacy-ul">
						<li>Access and review the personal data we hold about you.</li>
						<li>Update or correct your profile information at any time via <strong>Profile</strong> and <strong>Edit company</strong> pages.</li>
						<li>Request deletion or deactivation of your account, subject to legal or operational limits.</li>
						<li>Opt-out of non-essential communication or newsletters (if any).</li>
					</ul>
					<p>
						To exercise these rights, please contact us via the <a href="<?= e($baseUrl . 'contact') ?>">Contact</a> page.
					</p>
				</div>
			</article>

			<!-- 6. Security & retention -->
			<article class="privacy-section-card">
				<div class="privacy-section-header">
					<div class="privacy-section-icon security">
						<i class="fa-solid fa-lock"></i>
					</div>
					<div>
						<h2 class="privacy-section-title">6. Data security and retention</h2>
						<p class="privacy-section-desc">
							We take reasonable measures to protect your account and data.
						</p>
					</div>
				</div>
				<div class="privacy-section-body">
					<p>
						Passwords are stored using hashing algorithms, and access to admin/staff dashboards is restricted by role.
						We regularly review permissions to make sure only authorized staff can access moderation or sensitive data.
					</p>
					<p>
						We retain your information for as long as your account is active or as needed to operate the platform,
						resolve disputes, and comply with legal obligations. Job postings and employer profiles may be archived
						for audit and reporting purposes even after deactivation.
					</p>
					<p>
						No system can be 100% secure. If we become aware of a data breach affecting your personal information,
						we will notify you and relevant authorities as required by law.
					</p>
				</div>
			</article>
		</div>

		<aside>
			<div class="privacy-aside-card">
				<h3 class="privacy-aside-title">
					<i class="fa-solid fa-circle-info"></i>
					<span>How this policy works</span>
				</h3>
				<p class="privacy-aside-text">
					By creating an account or using Maiko Job Site, you agree to this Privacy Policy. 
					If you do not agree, please stop using the website and request account deletion.
				</p>
				<ul class="privacy-aside-list">
					<li>This policy is part of our <a href="<?= e($baseUrl . 'terms') ?>">Terms &amp; Conditions</a>.</li>
					<li>We may update it from time to time as the platform evolves.</li>
					<li>Significant changes will be announced on the website or via email.</li>
				</ul>

				<div class="privacy-contact-box">
					<strong>Questions or concerns?</strong><br>
					If you have any questions about how we handle data, or if you want to exercise your privacy rights,
					please contact us via the <a href="<?= e($baseUrl . 'contact') ?>">Contact</a> page or by email at:
					<br>
					<span style="word-break: break-all;">support@maikojob.site</span>
				</div>
			</div>

			<div class="privacy-bottom-note">
				<span>
					<i class="fa-solid fa-circle-exclamation"></i>
					This page is a general template for educational purposes. 
					Always review your final policy with your instructor or a legal advisor if used in real deployments.
				</span>
			</div>
		</aside>
	</section>
</div>
