<?php
require_once __DIR__ . '/../../app/models/auth.php';

$baseUrl  = defined('BASE_URL') ? BASE_URL : '/';
$me       = $me       ?? current_user();
$roleName = $roleName ?? ($me ? user_role_name((int)$me['id']) : null);
$employer = $employer ?? null;
$jobs     = $jobs     ?? [];
$flash    = $flash    ?? [];
$errors   = $errors   ?? [];

function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

// detect quyền
$isOwner       = false;
$isAdminOrStaff = false;

if ($me && $employer) {
	$isAdminOrStaff = in_array($roleName, ['admin', 'staff'], true);
	$isOwner = ($roleName === 'employer' && (int)$me['id'] === (int)$employer['user_id']);
}

// Lấy 1 số field an toàn
$companyName  = $employer['company_name']      ?? 'Employer not found';
$companySlug  = $employer['slug']              ?? '';
$logoUrl      = $employer['logo_url']          ?? '';
$websiteUrl   = $employer['website_url']       ?? '';
$contactPerson= $employer['contact_person']    ?? '';
$contactEmail = $employer['contact_email']     ?? '';
$contactPhone = $employer['contact_phone']     ?? '';
$description  = $employer['description']       ?? '';
$totalJobs    = (int)($employer['total_jobs']     ?? 0);
$approvedJobs = (int)($employer['approved_jobs']  ?? 0);
$ownerName    = $employer['owner_name']        ?? '';
$ownerEmail   = $employer['owner_email']       ?? '';
$ownerAvatar  = $employer['owner_avatar']      ?? '';
?>

<link rel="stylesheet" href="css/employer-detail.css">

<div class="employer-page">
	<?php if (!$employer): ?>
		<h1 class="emp-name">Employer not found</h1>
		<p style="color:#6B7280;font-size:0.95rem;">
			The employer profile you are looking for does not exist or is no longer available.
		</p>
		<a href="<?= e($baseUrl . 'jobs') ?>" class="emp-btn-outline">
			<i class="fa-solid fa-arrow-left"></i>
			<span>Back to jobs</span>
		</a>
		<?php return; ?>
	<?php endif; ?>

	<!-- Header -->
	<header class="emp-header">
		<div class="emp-logo-wrap">
			<?php if ($logoUrl): ?>
				<img src="<?= e($logoUrl) ?>" alt="<?= e($companyName) ?>">
			<?php else: ?>
				<i class="fa-solid fa-building" style="font-size:1.8rem;color:#9CA3AF;"></i>
			<?php endif; ?>
		</div>

		<div class="emp-header-main">
			<div class="emp-name-row">
				<h1 class="emp-name"><?= e($companyName) ?></h1>
				<?php if ($isOwner): ?>
					<span class="emp-pill">
						<i class="fa-solid fa-briefcase"></i>
						<span>Your company</span>
					</span>
				<?php elseif ($isAdminOrStaff): ?>
					<span class="emp-pill admin">
						<i class="fa-solid fa-user-shield"></i>
						<span>Moderation view</span>
					</span>
				<?php endif; ?>
			</div>

			<div class="emp-meta-row">
				<?php if ($websiteUrl): ?>
					<div class="emp-meta-item">
						<i class="fa-solid fa-globe"></i>
						<a href="<?= e($websiteUrl) ?>" target="_blank" rel="noopener">
							<?= e($websiteUrl) ?>
						</a>
					</div>
				<?php endif; ?>

				<?php if ($contactEmail): ?>
					<div class="emp-meta-item">
						<i class="fa-solid fa-envelope"></i>
						<a href="mailto:<?= e($contactEmail) ?>">
							<?= e($contactEmail) ?>
						</a>
					</div>
				<?php endif; ?>

				<?php if ($contactPhone): ?>
					<div class="emp-meta-item">
						<i class="fa-solid fa-phone"></i>
						<span><?= e($contactPhone) ?></span>
					</div>
				<?php endif; ?>

				<?php if ($contactPerson): ?>
					<div class="emp-meta-item">
						<i class="fa-solid fa-user"></i>
						<span>Contact: <?= e($contactPerson) ?></span>
					</div>
				<?php endif; ?>
			</div>

			<?php if ($ownerName): ?>
				<div class="emp-owner-chip">
					<div class="emp-owner-avatar">
						<?php if ($ownerAvatar): ?>
							<img src="<?= e($ownerAvatar) ?>" alt="<?= e($ownerName) ?>">
						<?php else: ?>
							<span><?= strtoupper(mb_substr($ownerName, 0, 1)) ?></span>
						<?php endif; ?>
					</div>
					<span>Account owner: <?= e($ownerName) ?></span>
					<?php if ($ownerEmail): ?>
						<span style="color:#6B7280;">· <?= e($ownerEmail) ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="emp-actions">
			<a href="<?= e($baseUrl . 'jobs') ?>" class="emp-btn-outline">
				<i class="fa-solid fa-arrow-left"></i>
				<span>Back to jobs</span>
			</a>

			<?php if ($isOwner): ?>
				<a href="<?= e($baseUrl . 'employer') ?>" class="emp-btn-outline">
					<i class="fa-solid fa-gauge"></i>
					<span>Employer dashboard</span>
				</a>
				<a href="<?= e($baseUrl . 'post-job') ?>" class="emp-btn-primary">
					<i class="fa-solid fa-square-plus"></i>
					<span>Post a job</span>
				</a>
			<?php elseif ($isAdminOrStaff): ?>
				<a href="<?= e($baseUrl . 'admin') ?>" class="emp-btn-outline">
					<i class="fa-solid fa-screwdriver-wrench"></i>
					<span>Admin / Staff tools</span>
				</a>
			<?php endif; ?>
		</div>
	</header>

	<!-- Summary stats -->
	<section class="emp-summary">
		<div class="emp-stat-card">
			<div class="emp-stat-label">
				<i class="fa-solid fa-briefcase"></i>
				<span>Open positions (approved)</span>
			</div>
			<div class="emp-stat-value"><?= $approvedJobs ?></div>
			<div class="emp-stat-caption">Visible to all visitors.</div>
		</div>
		<div class="emp-stat-card">
			<div class="emp-stat-label">
				<i class="fa-regular fa-clipboard"></i>
				<span>Total job postings</span>
			</div>
			<div class="emp-stat-value"><?= $totalJobs ?></div>
			<div class="emp-stat-caption">All jobs ever created by this employer.</div>
		</div>
		<div class="emp-stat-card">
			<div class="emp-stat-label">
				<i class="fa-solid fa-user-tie"></i>
				<span>Account type</span>
			</div>
			<div class="emp-stat-value">Employer</div>
			<div class="emp-stat-caption">
				Company profile managed through the Maiko Job Site employer dashboard.
			</div>
		</div>
	</section>

	<!-- Description -->
	<section class="emp-section">
		<div class="emp-card">
			<div class="emp-card-header">
				<div>
					<h2 class="emp-card-title">
						<i class="fa-solid fa-circle-info"></i>
						<span>About this company</span>
					</h2>
					<p class="emp-card-sub">
						Short introduction and company background as provided by the employer.
					</p>
				</div>
			</div>

			<?php if ($description): ?>
				<div class="emp-description"><?= nl2br(e($description)) ?></div>
			<?php else: ?>
				<div class="emp-empty">
					<i class="fa-regular fa-circle-question"></i>
					<div>
						This company has not added a detailed description yet.
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- Jobs list -->
	<section class="emp-section">
		<div class="emp-card">
			<div class="emp-card-header">
				<div>
					<h2 class="emp-card-title">
						<i class="fa-solid fa-clipboard-list"></i>
						<span>Job listings from <?= e($companyName) ?></span>
					</h2>
					<p class="emp-card-sub">
						Recent job postings from this employer.
						<?php if (!$isAdminOrStaff && !$isOwner): ?>
							Showing only jobs that are currently approved &amp; public.
						<?php else: ?>
							You are viewing internal statuses for all jobs.
						<?php endif; ?>
					</p>
				</div>
			</div>

			<?php if (!$jobs): ?>
				<div class="emp-empty">
					<i class="fa-regular fa-folder-open"></i>
					<div>
						This employer has not posted any jobs yet,
						or all jobs are currently inactive.
					</div>
				</div>
			<?php else: ?>
				<div class="emp-jobs-list">
					<?php foreach ($jobs as $job): ?>
						<?php
						$jSlug     = $job['slug']          ?? '';
						$jTitle    = $job['title']         ?? 'Untitled';
						$category  = $job['category_name'] ?? '—';
						$location  = $job['location']      ?? '—';
						$status    = $job['status']        ?? 'draft';
						$created   = $job['created_at']    ?? '';
						$pub       = $job['published_at']  ?? '';

						$stClass = 'draft';
						if ($status === 'approved')  $stClass = 'approved';
						elseif ($status === 'pending')  $stClass = 'pending';
						elseif ($status === 'rejected') $stClass = 'rejected';
						elseif ($status === 'inactive') $stClass = 'inactive';
						?>
						<div class="emp-job-item">
							<div class="emp-job-main">
								<div class="emp-job-title">
									<?php if ($jSlug): ?>
										<a href="<?= e($baseUrl . 'job-detail?slug=' . $jSlug) ?>">
											<?= e($jTitle) ?>
										</a>
									<?php else: ?>
										<?= e($jTitle) ?>
									<?php endif; ?>
								</div>
								<div class="emp-job-meta">
									<div class="emp-job-meta-item">
										<i class="fa-solid fa-layer-group"></i>
										<span><?= e($category) ?></span>
									</div>
									<div class="emp-job-meta-item">
										<i class="fa-solid fa-location-dot"></i>
										<span><?= e($location) ?></span>
									</div>
									<?php if ($created): ?>
										<div class="emp-job-meta-item">
											<i class="fa-regular fa-calendar"></i>
											<span>Created: <?= e($created) ?></span>
										</div>
									<?php endif; ?>
									<?php if ($pub): ?>
										<div class="emp-job-meta-item">
											<i class="fa-solid fa-bullhorn"></i>
											<span>Published: <?= e($pub) ?></span>
										</div>
									<?php endif; ?>
								</div>
							</div>

							<?php if ($isAdminOrStaff || $isOwner): ?>
								<div>
									<span class="emp-job-status-pill <?= $stClass ?>">
										<i class="fa-solid fa-circle"></i>
										<?= e(ucfirst($status)) ?>
									</span>
								</div>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
</div>
