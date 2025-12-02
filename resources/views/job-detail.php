<?php

require_once __DIR__ . '/../../app/models/auth.php';

$baseUrl   = defined('BASE_URL') ? BASE_URL : '/';
$job       = $job ?? null;
$related   = $relatedJobs ?? [];
$flash     = $flash ?? [];
$errors    = $errors ?? [];

$me        = $me ?? current_user();
$roleName  = $roleName ?? ($me ? user_role_name((int)$me['id']) : null);

if (empty($_SESSION['csrf_token'])) {
	$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $csrf_token ?? $_SESSION['csrf_token'];

function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

if (!$job) : ?>
	<div class="job-detail-page">
		<div class="job-detail-empty">
			<h1>Job not found</h1>
			<p>The job you are looking for does not exist or is no longer available.</p>
			<a href="<?= e($baseUrl . 'jobs') ?>" class="job-detail-back-btn">
				← Back to job listings
			</a>
		</div>
	</div>
	<style>
	.job-detail-page {
		max-width: 1000px;
		margin: 0 auto;
		padding: 24px 16px 40px;
	}
	.job-detail-empty {
		border-radius: 16px;
		border: 1px dashed #E5E7EB;
		padding: 24px 20px;
		background: #F9FAFB;
		text-align: center;
	}
	.job-detail-empty h1 {
		margin: 0 0 8px;
		font-size: 1.7rem;
		font-weight: 800;
		color: #111827;
	}
	.job-detail-empty p {
		margin: 0 0 14px;
		color: #6B7280;
		font-size: 0.95rem;
	}
	.job-detail-back-btn {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		border-radius: 999px;
		padding: 8px 16px;
		background: #111827;
		color: #fff;
		font-size: 0.9rem;
		text-decoration: none;
	}
	.job-detail-back-btn:hover {
		background: #000;
	}
	</style>
<?php
return;
endif;

// Map job data
$jobTitle       = $job['title']          ?? 'Untitled position';
$jobSlug        = $job['slug']           ?? '';
$jobLocation    = $job['location']       ?? '—';
$jobCategory    = $job['category_name']  ?? 'Uncategorized';
$jobCategorySlug= $job['category_slug']  ?? '';
$jobCompany     = $job['company_name']   ?? 'Unknown company';
$jobCompanySlug = $job['employer_slug']  ?? '';
$jobLogo        = $job['logo_url']       ?? '';
$jobWebsite     = $job['website_url']    ?? '';
$jobDesc        = $job['description']    ?? '';
$jobReq         = $job['requirements']   ?? '';
$salaryRaw      = $job['salary']         ?? null;
$deadline       = $job['deadline']       ?? null;
$status         = $job['status']         ?? 'pending';
$publishedAt    = $job['published_at']   ?? $job['created_at'] ?? null;

// Format salary
$salaryText = 'Negotiable';
if ($salaryRaw !== null && $salaryRaw !== '') {
	$salaryText = '$' . number_format((float)$salaryRaw, 0, '.', ',');
}

// Status pill (chỉ hiển thị cho admin/staff/employer)
$showStatus = in_array($roleName, ['admin','staff','employer'], true);
$stClass = 'jd-status-draft';
if ($status === 'approved')  $stClass = 'jd-status-approved';
elseif ($status === 'pending')  $stClass = 'jd-status-pending';
elseif ($status === 'rejected') $stClass = 'jd-status-rejected';
elseif ($status === 'inactive') $stClass = 'jd-status-inactive';
?>

<link rel="stylesheet" href="css/job-detail.css">

<div class="job-detail-page">
	<?php if (!empty($flash['success'])): ?>
		<div class="jd-flash jd-flash-success">
			<i class="fa-solid fa-circle-check"></i>
			<span><?= e($flash['success']) ?></span>
		</div>
	<?php endif; ?>
	<?php if (!empty($flash['error']) || !empty($errors['_form'])): ?>
		<div class="jd-flash jd-flash-error">
			<i class="fa-solid fa-circle-exclamation"></i>
			<span><?= e($flash['error'] ?? $errors['_form'] ?? 'Something went wrong.') ?></span>
		</div>
	<?php endif; ?>

	<section class="job-detail-hero">
		<div class="jd-hero-main">
			<div class="jd-company-logo-wrap">
				<div class="jd-company-logo">
					<?php if ($jobLogo): ?>
						<img src="<?= e($jobLogo) ?>" alt="<?= e($jobCompany) ?>">
					<?php else: ?>
						<span><?= strtoupper(mb_substr($jobCompany, 0, 1)) ?></span>
					<?php endif; ?>
				</div>
			</div>
			<div class="jd-hero-text">
				<h1 class="jd-title"><?= e($jobTitle) ?></h1>
				<div class="jd-company-line">
					<?php if ($jobCompanySlug): ?>
						<a href="<?= e($baseUrl . 'employer-detail?slug=' . urlencode($jobCompanySlug)) ?>"
						   class="jd-company-link">
							<?= e($jobCompany) ?>
						</a>
					<?php else: ?>
						<span class="jd-company-name"><?= e($jobCompany) ?></span>
					<?php endif; ?>
					<span class="jd-divider">•</span>
					<span class="jd-location">
						<i class="fa-solid fa-location-dot"></i>
						<?= e($jobLocation) ?>
					</span>
				</div>

				<div class="jd-meta-row">
					<div class="jd-meta-pill">
						<i class="fa-solid fa-layer-group"></i>
						<?php if ($jobCategorySlug): ?>
							<a href="<?= e($baseUrl . 'jobs?category=' . urlencode($jobCategorySlug)) ?>">
								<?= e($jobCategory) ?>
							</a>
						<?php else: ?>
							<span><?= e($jobCategory) ?></span>
						<?php endif; ?>
					</div>

					<div class="jd-meta-pill">
						<i class="fa-solid fa-dollar-sign"></i>
						<span><?= e($salaryText) ?></span>
					</div>

					<?php if ($deadline): ?>
						<div class="jd-meta-pill">
							<i class="fa-regular fa-calendar"></i>
							<span>Deadline: <?= e($deadline) ?></span>
						</div>
					<?php endif; ?>

					<?php if ($publishedAt): ?>
						<div class="jd-meta-pill subtle">
							<i class="fa-regular fa-clock"></i>
							<span>Posted on <?= e($publishedAt) ?></span>
						</div>
					<?php endif; ?>

					<?php if ($showStatus): ?>
						<div class="jd-status-pill <?= $stClass ?>">
							<i class="fa-solid fa-circle"></i>
							<span><?= e(ucfirst($status)) ?></span>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<div class="jd-hero-actions">
			<a href="<?= e($baseUrl . 'jobs') ?>" class="jd-btn-primary">
				<i class="fa-solid fa-arrow-left"></i>
				<span>Back to jobs</span>
			</a>
		</div>
	</section>

	<div class="job-detail-layout">
		<main class="job-detail-main">
			<section class="jd-section">
				<h2>Job description</h2>
				<div class="jd-section-body jd-text-block">
					<?= nl2br(e($jobDesc)) ?>
				</div>
			</section>

			<section class="jd-section">
				<h2>Requirements</h2>
				<div class="jd-section-body jd-text-block">
					<?php if (trim($jobReq) !== ''): ?>
						<?= nl2br(e($jobReq)) ?>
					<?php else: ?>
						<p>No specific requirements were provided. Please contact the employer for more details.</p>
					<?php endif; ?>
				</div>
			</section>
		</main>

		<aside class="job-detail-sidebar">
			<section class="jd-card">
				<h3>About the employer</h3>
				<div class="jd-employer-card">
					<div class="jd-employer-header">
						<div class="jd-employer-logo">
							<?php if ($jobLogo): ?>
								<img src="<?= e($jobLogo) ?>" alt="<?= e($jobCompany) ?>">
							<?php else: ?>
								<span><?= strtoupper(mb_substr($jobCompany, 0, 1)) ?></span>
							<?php endif; ?>
						</div>
						<div class="jd-employer-text">
							<?php if ($jobCompanySlug): ?>
								<a href="<?= e($baseUrl . 'employer-detail?slug=' . urlencode($jobCompanySlug)) ?>"
								   class="jd-employer-name">
									<?= e($jobCompany) ?>
								</a>
							<?php else: ?>
								<div class="jd-employer-name"><?= e($jobCompany) ?></div>
							<?php endif; ?>
							<div class="jd-employer-meta">
								<i class="fa-solid fa-location-dot"></i>
								<span><?= e($jobLocation) ?></span>
							</div>
							<?php if ($jobWebsite): ?>
								<div class="jd-employer-meta">
									<i class="fa-solid fa-globe"></i>
									<a href="<?= e($jobWebsite) ?>" target="_blank" rel="noopener">
										<?= e($jobWebsite) ?>
									</a>
								</div>
							<?php endif; ?>
						</div>
					</div>

					<?php if (!empty($job['employer_description'])): ?>
						<div class="jd-employer-desc">
							<?= nl2br(e($job['employer_description'])) ?>
						</div>
					<?php endif; ?>

					<?php if ($jobCompanySlug): ?>
						<a href="<?= e($baseUrl . 'employer-detail?slug=' . urlencode($jobCompanySlug)) ?>"
						   class="jd-employer-link-btn">
							View employer profile
						</a>
					<?php endif; ?>
				</div>
			</section>

			<?php if ($related): ?>
				<section class="jd-card">
					<h3>More jobs in this category</h3>
					<ul class="jd-related-list">
						<?php foreach ($related as $r): ?>
							<?php
							$rSlug    = $r['slug']          ?? '';
							$rTitle   = $r['title']         ?? 'Untitled';
							$rCompany = $r['company_name']  ?? '—';
							$rLoc     = $r['location']      ?? '—';
							?>
							<li class="jd-related-item">
								<a href="<?= e($baseUrl . 'job-detail?slug=' . urlencode($rSlug)) ?>" class="jd-related-title">
									<?= e($rTitle) ?>
								</a>
								<div class="jd-related-meta">
									<span><?= e($rCompany) ?></span>
									<span class="jd-related-dot">•</span>
									<span><?= e($rLoc) ?></span>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endif; ?>
		</aside>
	</div>
</div>

