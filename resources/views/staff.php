<?php
require_once __DIR__ . '/../../app/models/auth.php';

$baseUrl        = defined('BASE_URL') ? BASE_URL : '/';
$me             = $me ?? current_user();
$roleName       = $roleName ?? ($me ? user_role_name((int)$me['id']) : null);
$stats          = $stats ?? [];
$pendingJobs    = $pendingJobs ?? [];
$recentActions  = $recentActions ?? [];
$flash          = $flash ?? [];
$errors         = $errors ?? [];

if (empty($_SESSION['csrf_token'])) {
	$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $csrf_token ?? $_SESSION['csrf_token'];

function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

// Default stats
$pending            = (int)($stats['pending']            ?? 0);
$approved_today     = (int)($stats['approved_today']     ?? 0);
$rejected_today     = (int)($stats['rejected_today']     ?? 0);
$actions_last_7days = (int)($stats['actions_last_7days'] ?? 0);
?>

<link rel="stylesheet" href="css/staff.css">

<div class="staff-dashboard">
	<header class="sd-header">
		<div class="sd-header-left">
			<h1 class="sd-title">
				<i class="fa-solid fa-shield-halved"></i>
				<span>Staff moderation dashboard</span>
			</h1>
			<p class="sd-sub">
				Review pending job postings, approve or reject them, and keep Maiko Job Site clean and professional.
			</p>

			<div class="sd-badge-row">
				<?php if ($roleName): ?>
					<div class="sd-role-pill <?= $roleName === 'admin' ? 'admin' : 'staff' ?>">
						<i class="fa-solid fa-user-shield"></i>
						<span><?= e(ucfirst($roleName)) ?></span>
					</div>
				<?php endif; ?>

				<?php if ($me): ?>
					<div class="sd-user-pill">
						<i class="fa-regular fa-circle-user"></i>
						<span><?= e($me['name'] ?? 'Staff') ?></span>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<div class="sd-actions">
			<a href="<?= e($baseUrl . 'jobs') ?>" class="sd-btn-outline">
				<i class="fa-solid fa-magnifying-glass"></i>
				<span>View public jobs</span>
			</a>
			<a href="<?= e($baseUrl . 'staff-jobs') ?>" class="sd-btn-outline">
				<i class="fa-solid fa-briefcase"></i>
				<span>Manage jobs</span>
			</a>
			<a href="<?= e($baseUrl . 'staff-feedbacks') ?>" class="sd-btn-outline">
				<i class="fa-solid fa-comments"></i>
				<span>Manage feedbacks</span>
			</a>
			<a href="<?= e($baseUrl . 'logout') ?>" class="sd-btn-primary">
				<i class="fa-solid fa-right-from-bracket"></i>
				<span>Logout</span>
			</a>
		</div>
	</header>

	<?php if (!empty($flash['success'])): ?>
		<div class="sd-flash sd-flash-success">
			<i class="fa-solid fa-circle-check"></i>
			<div><?= e($flash['success']) ?></div>
		</div>
	<?php endif; ?>
	<?php if (!empty($flash['error']) || !empty($errors['_form'])): ?>
		<div class="sd-flash sd-flash-error">
			<i class="fa-solid fa-circle-exclamation"></i>
			<div><?= e($flash['error'] ?? $errors['_form'] ?? 'Something went wrong.') ?></div>
		</div>
	<?php endif; ?>

	<!-- Stats -->
	<section class="sd-stats-grid">
		<div class="sd-stat-card">
			<div class="sd-stat-top">
				<div class="sd-stat-label">Pending jobs</div>
				<div class="sd-stat-icon pending">
					<i class="fa-solid fa-hourglass-half"></i>
				</div>
			</div>
			<div class="sd-stat-value"><?= $pending ?></div>
			<div class="sd-stat-caption">Awaiting review and approval.</div>
		</div>

		<div class="sd-stat-card">
			<div class="sd-stat-top">
				<div class="sd-stat-label">Approved today</div>
				<div class="sd-stat-icon approved">
					<i class="fa-solid fa-circle-check"></i>
				</div>
			</div>
			<div class="sd-stat-value"><?= $approved_today ?></div>
			<div class="sd-stat-caption">Jobs you or your team approved today.</div>
		</div>

		<div class="sd-stat-card">
			<div class="sd-stat-top">
				<div class="sd-stat-label">Rejected today</div>
				<div class="sd-stat-icon rejected">
					<i class="fa-solid fa-circle-xmark"></i>
				</div>
			</div>
			<div class="sd-stat-value"><?= $rejected_today ?></div>
			<div class="sd-stat-caption">Jobs rejected for policy or quality reasons.</div>
		</div>

		<div class="sd-stat-card">
			<div class="sd-stat-top">
				<div class="sd-stat-label">Actions (7 days)</div>
				<div class="sd-stat-icon actions">
					<i class="fa-solid fa-scale-balanced"></i>
				</div>
			</div>
			<div class="sd-stat-value"><?= $actions_last_7days ?></div>
			<div class="sd-stat-caption">Total approve / reject / deactivate / edit actions.</div>
		</div>
	</section>

	<!-- Pending Jobs -->
	<section class="sd-section">
		<div class="sd-card">
			<div class="sd-card-header">
				<div>
					<h2 class="sd-card-title">
						<i class="fa-solid fa-clipboard-check"></i>
						<span>Pending jobs queue</span>
					</h2>
					<p class="sd-card-sub">
						These jobs are not public yet. Review details and approve or reject them.
					</p>
				</div>
				<div class="sd-card-right">
					<?= count($pendingJobs) ?> job(s) in this view.
				</div>
			</div>

			<div class="sd-table-wrapper">
				<?php if (!$pendingJobs): ?>
					<div class="sd-empty">
						<i class="fa-regular fa-folder-open"></i>
						<div>
							There are currently no jobs waiting for approval.
							<br>
							New submissions will appear here as soon as employers post them.
						</div>
					</div>
				<?php else: ?>
					<table class="sd-table">
						<thead>
							<tr>
								<th>Job title</th>
								<th>Company</th>
								<th>Category</th>
								<th>Location</th>
								<th>Created</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tbody>
						<?php foreach ($pendingJobs as $job): ?>
							<?php
							$jSlug     = $job['slug']          ?? '';
							$jTitle    = $job['title']         ?? 'Untitled';
							$jCompany  = $job['company_name']  ?? '—';
							$jCategory = $job['category_name'] ?? '—';
							$jLocation = $job['location']      ?? '—';
							$jCreated  = $job['created_at']    ?? '—';
							$jobId     = (int)($job['id']      ?? 0);
							?>
							<tr>
								<td class="sd-job-title">
									<a href="<?= e($baseUrl . 'jobs/' . $jSlug) ?>" target="_blank">
										<?= e($jTitle) ?>
									</a>
								</td>
								<td><?= e($jCompany) ?></td>
								<td><?= e($jCategory) ?></td>
								<td><?= e($jLocation) ?></td>
								<td><?= e($jCreated) ?></td>
								<td>
									<div class="sd-job-actions">
										<form action="<?= e($baseUrl . 'staff-approve-job') ?>" method="POST">
											<input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">
											<input type="hidden" name="job_id" value="<?= $jobId ?>">
											<button type="submit" class="sd-btn-approve">
												<i class="fa-solid fa-check"></i>
												<span>Approve</span>
											</button>
										</form>
										<form action="<?= e($baseUrl . 'staff-reject-job') ?>" method="POST">
											<input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">
											<input type="hidden" name="job_id" value="<?= $jobId ?>">
											<button type="submit" class="sd-btn-reject">
												<i class="fa-solid fa-xmark"></i>
												<span>Reject</span>
											</button>
										</form>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
				<?php endif; ?>
			</div>

			<?php if ($pending > count($pendingJobs)): ?>
				<div class="sd-help" style="margin-top:6px;">
					Only showing the most recent <?= count($pendingJobs) ?> pending jobs.
					Contact dev to implement full pagination if needed.
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- Recent moderation actions -->
	<section class="sd-section">
		<div class="sd-card">
			<div class="sd-card-header">
				<div>
					<h2 class="sd-card-title">
						<i class="fa-solid fa-clock-rotate-left"></i>
						<span>Recent moderation activity</span>
					</h2>
					<p class="sd-card-sub">
						History of your latest actions from <code>staff_actions</code> (approve, reject, deactivate, reactivate, edit).
					</p>
				</div>
			</div>

			<div class="sd-table-wrapper">
				<?php if (!$recentActions): ?>
					<div class="sd-empty">
						<i class="fa-regular fa-circle-question"></i>
						<div>
							No moderation actions have been recorded for this period.
						</div>
					</div>
				<?php else: ?>
					<table class="sd-table">
						<thead>
							<tr>
								<th>Action</th>
								<th>Job</th>
								<th>Company</th>
								<th>When</th>
							</tr>
						</thead>
						<tbody>
						<?php foreach ($recentActions as $a): ?>
							<?php
							$atype   = $a['action_type'] ?? 'edit';
							$adate   = $a['action_date'] ?? '';
							$jSlug   = $a['job_slug']    ?? '';
							$jTitle  = $a['job_title']   ?? 'Untitled';
							$company = $a['company_name']?? '—';

							$class = 'edit';
							$text  = ucfirst($atype);
							if ($atype === 'approve')    $class = 'approve';
							if ($atype === 'reject')     $class = 'reject';
							if ($atype === 'deactivate') $class = 'deactivate';
							if ($atype === 'reactivate') $class = 'reactivate';
							?>
							<tr>
								<td>
									<span class="sd-action-type <?= $class ?>">
										<i class="fa-solid fa-circle"></i>
										<?= e($text) ?>
									</span>
								</td>
								<td class="sd-job-title">
									<?php if ($jSlug): ?>
										<a href="<?= e($baseUrl . 'jobs/' . $jSlug) ?>" target="_blank">
											<?= e($jTitle) ?>
										</a>
									<?php else: ?>
										<?= e($jTitle) ?>
									<?php endif; ?>
								</td>
								<td><?= e($company) ?></td>
								<td><?= e($adate) ?></td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
				<?php endif; ?>
			</div>
		</div>
	</section>
</div>
