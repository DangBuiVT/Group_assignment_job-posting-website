<?php
$baseUrl = defined('BASE_URL') ? BASE_URL : '/';

if (!function_exists('e')) {
	function e(?string $s): string {
		return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
	}
}
?>

<link rel="stylesheet" href="css/about.css">

<div class="about-page">
	<section class="about-hero">
		<div class="about-hero-title-row">
			<div class="about-hero-badge">
				<i class="fa-solid fa-briefcase"></i>
				<span>About Maiko Job Site</span>
			</div>
		</div>

		<h1 class="about-hero-title">
			<span>Connecting the right talents with the right teams.</span>
		</h1>

		<p class="about-hero-sub">
			Maiko Job Site is a learning-focused job board project where students build a
			full-featured recruitment platform - from user authentication and employer dashboards
			to staff moderation and admin analytics.
		</p>

		<div class="about-hero-meta">
			<div class="about-hero-meta-item">
				<i class="fa-solid fa-globe"></i>
				<span>Designed for modern web technologies (HTML5, CSS3, JS, PHP &amp; MySQL).</span>
			</div>
			<div class="about-hero-meta-item">
				<i class="fa-solid fa-layer-group"></i>
				<span>Clean MVC structure with multiple roles: admin, staff, employer, candidate.</span>
			</div>
		</div>
	</section>

	<!-- MISSION / WHAT WE DO / QUALITY -->
	<section class="about-grid">
		<div class="about-card">
			<div class="about-card-header">
				<div class="about-card-icon mission">
					<i class="fa-solid fa-bullseye"></i>
				</div>
				<h2 class="about-card-title">Our mission</h2>
			</div>
			<p class="about-card-text">
				Help employers discover qualified candidates faster, while giving students and job seekers
				a clear, practical way to explore real opportunities - all packaged as a capstone assignment.
			</p>
		</div>

		<div class="about-card">
			<div class="about-card-header">
				<div class="about-card-icon works">
					<i class="fa-solid fa-diagram-project"></i>
				</div>
				<h2 class="about-card-title">What we build</h2>
			</div>
			<p class="about-card-text">
				A complete job platform: secure authentication, employer registration, job posting, search
				and filters, role-based dashboards, moderation workflow and admin reports - similar to what
				real-world job portals use.
			</p>
		</div>

		<div class="about-card">
			<div class="about-card-header">
				<div class="about-card-icon trust">
					<i class="fa-solid fa-shield-heart"></i>
				</div>
				<h2 class="about-card-title">Built with quality in mind</h2>
			</div>
			<p class="about-card-text">
				The assignment enforces secure password hashing, input validation, clean database schema,
				and clear separation of concerns - so that students practice both coding and software design.
			</p>
		</div>
	</section>

	<!-- HOW IT WORKS -->
	<section class="about-how">
		<div>
			<h2 class="about-how-left-title">How Maiko Job Site works</h2>
			<p class="about-how-left-sub">
				The platform simulates a real recruitment flow with four main roles:
				Admin, Staff, Employers, and Candidates/Visitors.
			</p>

			<div class="about-step-list">
				<div class="about-step">
					<div class="about-step-badge">1</div>
					<div class="about-step-body">
						<p class="about-step-title">Employers create a company profile</p>
						<p class="about-step-text">
							Registered employers set up their company profile with logo, website and contact information
							before posting open positions.
						</p>
					</div>
				</div>

				<div class="about-step">
					<div class="about-step-badge">2</div>
					<div class="about-step-body">
						<p class="about-step-title">Jobs are posted and categorized</p>
						<p class="about-step-text">
							Each job has its own category (IT, Marketing, Finance, etc.), description, requirements,
							location and application deadline - all stored in a relational database.
						</p>
					</div>
				</div>

				<div class="about-step">
					<div class="about-step-badge">3</div>
					<div class="about-step-body">
						<p class="about-step-title">Staff and Admin moderate jobs</p>
						<p class="about-step-text">
							Staff members review pending postings, approve or reject them, and record every decision
							in a moderation log <code>staff_actions</code>.
						</p>
					</div>
				</div>

				<div class="about-step">
					<div class="about-step-badge">4</div>
					<div class="about-step-body">
						<p class="about-step-title">Candidates search and explore</p>
						<p class="about-step-text">
							Visitors can browse jobs by keyword, category or location, open a job detail page, and
							view the employer profile for more context before applying.
						</p>
					</div>
				</div>
			</div>
		</div>

		<div class="about-how-right">
			<div>
				<div class="about-tag">For candidates</div>
				<div class="about-pill-group">
					<div class="about-pill">
						<i class="fa-solid fa-magnifying-glass"></i>
						<span>Smart job search &amp; filters</span>
					</div>
					<div class="about-pill">
						<i class="fa-solid fa-location-dot"></i>
						<span>Location-based browsing</span>
					</div>
					<div class="about-pill">
						<i class="fa-solid fa-building"></i>
						<span>Company insight</span>
					</div>
				</div>
				<ul class="about-mini-list">
					<li>Discover jobs by role, category and city.</li>
					<li>Read full job descriptions and requirements.</li>
					<li>Visit employer profile pages for more details.</li>
				</ul>
			</div>

			<div>
				<div class="about-tag" style="margin-top: 10px;">For employers</div>
				<div class="about-pill-group">
					<div class="about-pill">
						<i class="fa-solid fa-user-tie"></i>
						<span>Employer dashboard</span>
					</div>
					<div class="about-pill">
						<i class="fa-solid fa-clipboard-list"></i>
						<span>Job management tools</span>
					</div>
					<div class="about-pill">
						<i class="fa-solid fa-chart-line"></i>
						<span>Basic statistics</span>
					</div>
				</div>
				<ul class="about-mini-list">
					<li>Maintain a single company profile per account.</li>
					<li>Create, edit, and manage multiple job postings.</li>
					<li>See which jobs are pending, approved or inactive.</li>
				</ul>
			</div>
		</div>
	</section>

	<!-- STATS / NUMBERS -->
	<section class="about-stats">
		<div class="about-stat-card">
			<div class="about-stat-value">20+</div>
			<div class="about-stat-label">Sample job postings</div>
			<p class="about-stat-text">
				The assignment requires at least 20 sample jobs across 5+ categories
				to properly test search and listing features.
			</p>
		</div>

		<div class="about-stat-card">
			<div class="about-stat-value">4</div>
			<div class="about-stat-label">User roles</div>
			<p class="about-stat-text">
				Admin, Staff, Employer and Candidate/Visitor - each role comes with
				its own dedicated tools and permissions.
			</p>
		</div>

		<div class="about-stat-card">
			<div class="about-stat-value">1</div>
			<div class="about-stat-label">Unified learning project</div>
			<p class="about-stat-text">
				Everything is built in one MVC PHP application, giving students
				end-to-end practice with backend, frontend and database design.
			</p>
		</div>
	</section>

	<!-- CALL TO ACTION -->
	<section class="about-cta">
		<div class="about-cta-text">
			<h3 class="about-cta-title">Have ideas or feedback for Maiko Job Site?</h3>
			<p class="about-cta-sub">
				This project is still evolving. Share your suggestions, report issues,
				or propose new features - every comment helps improve the platform.
			</p>
		</div>
		<div class="about-cta-actions">
			<a href="<?= e($baseUrl . 'contact') ?>" class="about-btn-primary">
				<i class="fa-solid fa-paper-plane"></i>
				<span>Send us feedback</span>
			</a>
			<a href="<?= e($baseUrl . 'jobs') ?>" class="about-btn-outline">
				<i class="fa-solid fa-briefcase"></i>
				<span>Explore jobs</span>
			</a>
		</div>
	</section>
</div>
