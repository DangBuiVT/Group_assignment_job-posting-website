<?php

require_once __DIR__ . '/../../app/models/auth.php';

$baseUrl    = defined('BASE_URL') ? BASE_URL : '/';
$me         = $me ?? current_user();
$employer   = $employer ?? null; // nếu controller có truyền profile employer
$stats      = $stats ?? ['total' => 0, 'active' => 0, 'pending' => 0, 'inactive' => 0];
$recentJobs = $recentJobs ?? [];

function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?>

<link rel="stylesheet" href="css/employer.css">

<div class="employer-dashboard">
	<header class="emp-header">
		<div class="emp-header-left">
			<h1 class="emp-title">
				Employer Dashboard
			</h1>
			<p class="emp-sub">
				Welcome back, <?= e($me['name'] ?? 'Employer') ?>.
				Manage your company profile and job postings from one place.
			</p>
			<?php if ($employer): ?>
				<div class="emp-company-pill">
					<i class="fa-solid fa-building"></i>
					<span><?= e($employer['company_name'] ?? 'Your company') ?></span>
				</div>
			<?php endif; ?>
		</div>

		<div class="emp-actions">
			<a href="<?= e($baseUrl . 'post-job') ?>" class="btn-primary">
				<i class="fa-solid fa-plus"></i>
				<span>Post a new job</span>
			</a>
			<a href="<?= e($baseUrl . 'employer-jobs') ?>" class="btn-ghost-dark">
				<i class="fa-solid fa-list-check"></i>
				<span>Manage jobs</span>
			</a>
		</div>
	</header>

	<section class="emp-stats-grid">
		<div class="emp-stat-card">
			<div class="emp-stat-label">
				<i class="fa-solid fa-briefcase"></i>
				<span>Total jobs posted</span>
			</div>
			<div class="emp-stat-value"><?= (int)$stats['total'] ?></div>
			<div class="emp-stat-pill">All jobs you have created so far.</div>
		</div>

		<div class="emp-stat-card">
			<div class="emp-stat-label">
				<i class="fa-solid fa-circle-check"></i>
				<span>Active listings</span>
			</div>
			<div class="emp-stat-value"><?= (int)$stats['active'] ?></div>
			<div class="emp-stat-pill">Visible to candidates right now.</div>
		</div>

		<div class="emp-stat-card">
			<div class="emp-stat-label">
				<i class="fa-solid fa-hourglass-half"></i>
				<span>Pending approval</span>
			</div>
			<div class="emp-stat-value"><?= (int)$stats['pending'] ?></div>
			<div class="emp-stat-pill">Waiting for admin/staff review.</div>
		</div>

		<div class="emp-stat-card">
			<div class="emp-stat-label">
				<i class="fa-solid fa-circle-pause"></i>
				<span>Inactive / expired</span>
			</div>
			<div class="emp-stat-value"><?= (int)$stats['inactive'] ?></div>
			<div class="emp-stat-pill">Jobs that are closed or expired.</div>
		</div>
	</section>

	<section class="emp-main-layout">
		<!-- Recent jobs -->
		<div class="emp-card">
			<header class="emp-card-header">
				<div>
					<h2 class="emp-card-title">
						<i class="fa-solid fa-clipboard-list"></i>
						<span>Recent job postings</span>
					</h2>
					<p class="emp-card-sub">
						Review and edit your latest jobs. You can update salary, deadline or status.
					</p>
				</div>
				<a href="<?= e($baseUrl . 'employer-jobs') ?>" class="btn-ghost-dark">
					<span>View all</span>
					<i class="fa-solid fa-arrow-right"></i>
				</a>
			</header>

			<div class="emp-table-wrapper">
				<?php if (!$recentJobs): ?>
					<div class="jobs-empty" style="border-radius:12px;border:1px dashed #E5E7EB;padding:12px 10px;font-size:0.85rem;color:#6B7280;background:#F9FAFB;">
						<i class="fa-regular fa-face-smile-beam"></i>
						<span>You haven’t posted any jobs yet. Start by creating your first job.</span>
					</div>
				<?php else: ?>
					<table class="emp-table">
						<thead>
							<tr>
								<th>Job title</th>
								<th>Category</th>
								<th>Location</th>
								<th>Status</th>
								<th>Deadline</th>
								<th>Updated</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tbody>
						<?php foreach ($recentJobs as $job): ?>
							<?php
							$slug     = $job['slug']          ?? '';
							$title    = $job['title']         ?? 'Untitled job';
							$catName  = $job['category_name'] ?? '—';
							$location = $job['location']      ?? '—';
							$status   = $job['status']        ?? 'pending';
							$deadline = $job['deadline']      ?? null;
							$updated  = $job['updated_at']    ?? $job['created_at'] ?? null;

							$stClass = 'pending';
							$stText  = 'Pending';
							if ($status === 'approved') { $stClass = 'approved'; $stText = 'Approved'; }
							elseif ($status === 'inactive') { $stClass = 'inactive'; $stText = 'Inactive'; }
							elseif ($status === 'rejected') { $stClass = 'rejected'; $stText = 'Rejected'; }
							?>
							<tr>
								<td class="emp-job-title">
									<a href="<?= e($baseUrl . 'jobs/' . $slug) ?>">
										<?= e($title) ?>
									</a>
								</td>
								<td><?= e($catName) ?></td>
								<td><?= e($location) ?></td>
								<td>
									<span class="emp-job-status <?= $stClass ?>">
										<i class="fa-solid fa-circle"></i>
										<?= e($stText) ?>
									</span>
								</td>
								<td><?= $deadline ? e($deadline) : '—' ?></td>
								<td><?= $updated ? e($updated) : '—' ?></td>
								<td>
									<div class="emp-job-actions">
										<a href="<?= e($baseUrl . 'employer/jobs/edit/' . $slug) ?>">
											<i class="fa-solid fa-pen"></i>
											<span>Edit</span>
										</a>
										<a href="<?= e($baseUrl . 'jobs/' . $slug) ?>">
											<i class="fa-solid fa-eye"></i>
											<span>View</span>
										</a>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
				<?php endif; ?>
			</div>
		</div>

		<!-- Tips / secondary panel -->
		<div class="emp-tips">
			<div class="emp-tips-banner">
				<h3>Write job posts that stand out</h3>
				<p>Clear titles, concrete requirements and realistic benefits attract better candidates.</p>
				<ul>
					<li>Use a specific, searchable job title.</li>
					<li>Highlight 3–5 key responsibilities.</li>
					<li>Mention location, salary range and benefits if possible.</li>
				</ul>
				<p class="small">
					Need help? Click “Post a new job” and follow the guided form.
				</p>
			</div>

			<div class="emp-tips-card">
				<i class="fa-solid fa-lightbulb"></i>
				<div>
					<strong>Pro tip:</strong><br>
					Keep your job status up to date. Close jobs once you’ve hired to keep your dashboard clean and analytics accurate.
				</div>
			</div>
		</div>
	</section>
</div>
