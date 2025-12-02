<?php

require_once __DIR__ . '/../../app/models/auth.php';

$baseUrl            = defined('BASE_URL') ? BASE_URL : '/';
$me                 = $me ?? current_user();
$roleName           = $roleName ?? ($me ? user_role_name((int)$me['id']) : null);
$stats              = $stats ?? [];
$recentJobs         = $recentJobs ?? [];
$recentCategories   = $recentCategories ?? [];
$recentStaffActions = $recentStaffActions ?? [];
$roleStats          = $roleStats ?? [];
$flash              = $flash ?? [];
$errors             = $errors ?? [];

if (empty($_SESSION['csrf_token'])) {
	$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $csrf_token ?? $_SESSION['csrf_token'];

function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

// Stats fallback
$total_users     = (int)($stats['total_users']     ?? 0);
$total_employers = (int)($stats['total_employers'] ?? 0);
$total_jobs      = (int)($stats['total_jobs']      ?? 0);
$pending_jobs    = (int)($stats['pending_jobs']    ?? 0);

// Role stats
$role_admin     = (int)($roleStats['admin']     ?? 0);
$role_staff     = (int)($roleStats['staff']     ?? 0);
$role_employer  = (int)($roleStats['employer']  ?? 0);
$role_candidate = (int)($roleStats['candidate'] ?? 0);
$role_total     = max(1, $role_admin + $role_staff + $role_employer + $role_candidate);
?>

<link rel="stylesheet" href="css/admin.css">

<div class="admin-dashboard">
	<header class="ad-header">
		<div class="ad-header-left">
			<h1 class="ad-title">
				<i class="fa-solid fa-gauge-high"></i>
				<span>Admin control panel</span>
			</h1>
			<p class="ad-sub">
				Overview of users, employers, job postings and moderation activities across Maiko Job Site.
			</p>

			<div class="ad-badge-row">
				<div class="ad-role-pill">
					<i class="fa-solid fa-crown"></i>
					<span>Admin</span>
				</div>
				<?php if ($me): ?>
					<div class="ad-user-pill">
						<i class="fa-regular fa-circle-user"></i>
						<span><?= e($me['name'] ?? 'Admin') ?></span>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<div class="ad-actions">
			<a href="<?= e($baseUrl . 'staff') ?>" class="ad-btn-outline">
				<i class="fa-solid fa-shield-halved"></i>
				<span>Staff dashboard</span>
			</a>

			<a href="<?= e($baseUrl . 'admin-job-categories') ?>" class="ad-btn-outline">
				<i class="fa-solid fa-layer-group"></i>
				<span>Manage job categories</span>
			</a>

			<a href="<?= e($baseUrl . 'admin-jobs') ?>" class="ad-btn-outline">
				<i class="fa-solid fa-briefcase"></i>
				<span>Manage jobs</span>
			</a>

			<a href="<?= e($baseUrl . 'logout') ?>" class="ad-btn-primary">
				<i class="fa-solid fa-right-from-bracket"></i>
				<span>Logout</span>
			</a>
		</div>
	</header>

	<?php if (!empty($flash['success'])): ?>
		<div class="ad-flash ad-flash-success">
			<i class="fa-solid fa-circle-check"></i>
			<div><?= e($flash['success']) ?></div>
		</div>
	<?php endif; ?>
	<?php if (!empty($flash['error']) || !empty($errors['_form'])): ?>
		<div class="ad-flash ad-flash-error">
			<i class="fa-solid fa-circle-exclamation"></i>
			<div><?= e($flash['error'] ?? $errors['_form'] ?? 'Something went wrong.') ?></div>
		</div>
	<?php endif; ?>

	<!-- Global stats -->
	<section class="ad-stats-grid">
		<div class="ad-stat-card">
			<div class="ad-stat-top">
				<div class="ad-stat-label">Total users</div>
				<div class="ad-stat-icon users">
					<i class="fa-solid fa-users"></i>
				</div>
			</div>
			<div class="ad-stat-value"><?= $total_users ?></div>
			<div class="ad-stat-caption">All registered accounts.</div>
		</div>

		<div class="ad-stat-card">
			<div class="ad-stat-top">
				<div class="ad-stat-label">Employers</div>
				<div class="ad-stat-icon employers">
					<i class="fa-solid fa-building"></i>
				</div>
			</div>
			<div class="ad-stat-value"><?= $total_employers ?></div>
			<div class="ad-stat-caption">Companies with active profiles.</div>
		</div>

		<div class="ad-stat-card">
			<div class="ad-stat-top">
				<div class="ad-stat-label">Job postings</div>
				<div class="ad-stat-icon jobs">
					<i class="fa-solid fa-briefcase"></i>
				</div>
			</div>
			<div class="ad-stat-value"><?= $total_jobs ?></div>
			<div class="ad-stat-caption">All jobs in the system.</div>
		</div>

		<div class="ad-stat-card">
			<div class="ad-stat-top">
				<div class="ad-stat-label">Pending jobs</div>
				<div class="ad-stat-icon pending">
					<i class="fa-solid fa-hourglass-half"></i>
				</div>
			</div>
			<div class="ad-stat-value"><?= $pending_jobs ?></div>
			<div class="ad-stat-caption">Awaiting moderation.</div>
		</div>
	</section>

	<!-- Role distribution -->
	<section class="ad-section">
		<div class="ad-card">
			<div class="ad-card-header">
				<div>
					<h2 class="ad-card-title">
						<i class="fa-solid fa-diagram-project"></i>
						<span>User roles distribution</span>
					</h2>
					<p class="ad-card-sub">
						Quick overview of how many users belong to each role (from <code>users</code> + <code>roles</code>).
					</p>
				</div>
				<div class="ad-card-right">
					<?= $total_users ?> total user(s)
				</div>
			</div>

			<div>
				<div class="ad-role-row">
					<div class="ad-role-label">
						<span class="ad-role-dot admin"></span>
						<span>Admin</span>
					</div>
					<div class="ad-role-bar">
						<div class="ad-role-bar-inner admin"
							style="width: <?= min(100, ($role_admin / $role_total) * 100) ?>%;"></div>
					</div>
					<div class="ad-role-count"><?= $role_admin ?></div>
				</div>

				<div class="ad-role-row">
					<div class="ad-role-label">
						<span class="ad-role-dot staff"></span>
						<span>Staff</span>
					</div>
					<div class="ad-role-bar">
						<div class="ad-role-bar-inner staff"
							style="width: <?= min(100, ($role_staff / $role_total) * 100) ?>%;"></div>
					</div>
					<div class="ad-role-count"><?= $role_staff ?></div>
				</div>

				<div class="ad-role-row">
					<div class="ad-role-label">
						<span class="ad-role-dot employer"></span>
						<span>Employer</span>
					</div>
					<div class="ad-role-bar">
						<div class="ad-role-bar-inner employer"
							style="width: <?= min(100, ($role_employer / $role_total) * 100) ?>%;"></div>
					</div>
					<div class="ad-role-count"><?= $role_employer ?></div>
				</div>

				<div class="ad-role-row">
					<div class="ad-role-label">
						<span class="ad-role-dot candidate"></span>
						<span>Candidate / Visitor</span>
					</div>
					<div class="ad-role-bar">
						<div class="ad-role-bar-inner candidate"
							style="width: <?= min(100, ($role_candidate / $role_total) * 100) ?>%;"></div>
					</div>
					<div class="ad-role-count"><?= $role_candidate ?></div>
				</div>
			</div>
		</div>
	</section>

	<!-- Latest job categories -->
	<section class="ad-section">
		<div class="ad-card">
			<div class="ad-card-header">
				<div>
					<h2 class="ad-card-title">
						<i class="fa-solid fa-layer-group"></i>
						<span>Latest job categories</span>
					</h2>
					<p class="ad-card-sub">
						Recently created job categories and how many jobs they currently contain.
					</p>
				</div>
				<div class="ad-card-right">
					<a href="<?= e($baseUrl . 'admin-job-categories') ?>" class="ad-btn-outline" style="font-size:0.78rem;">
						<i class="fa-solid fa-arrow-right"></i>
						<span>Manage categories</span>
					</a>
				</div>
			</div>

			<div class="ad-table-wrapper">
				<?php if (!$recentCategories): ?>
					<div class="ad-empty">
						<i class="fa-regular fa-folder-open"></i>
						<div>No job category has been created yet.</div>
					</div>
				<?php else: ?>
					<table class="ad-table">
						<thead>
							<tr>
								<th>Category</th>
								<th>Slug</th>
								<th>Jobs</th>
								<th>Created</th>
							</tr>
						</thead>
						<tbody>
						<?php foreach ($recentCategories as $cat): ?>
							<?php
							$cName   = $cat['name']        ?? 'Unnamed';
							$cSlug   = $cat['slug']        ?? '';
							$cJobs   = (int)($cat['jobs_count'] ?? 0);
							$cCreated = $cat['created_at'] ?? '—';
							?>
							<tr>
								<td class="ad-job-title">
									<?= e($cName) ?>
								</td>
								<td>
									<code><?= e($cSlug) ?></code>
								</td>
								<td>
									<?= $cJobs ?>
								</td>
								<td><?= e($cCreated) ?></td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- Latest jobs -->
	<section class="ad-section">
		<div class="ad-card">
			<div class="ad-card-header">
				<div>
					<h2 class="ad-card-title">
						<i class="fa-solid fa-clipboard-list"></i>
						<span>Latest job postings</span>
					</h2>
					<p class="ad-card-sub">
						Recent jobs created by employers (any status).
					</p>
				</div>
				<div class="ad-card-right">
					<a href="<?= e($baseUrl . 'admin-jobs') ?>" class="ad-btn-outline" style="font-size:0.78rem;">
						<i class="fa-solid fa-arrow-right"></i>
						<span>Manage all jobs</span>
					</a>
				</div>
			</div>

			<div class="ad-table-wrapper">
				<?php if (!$recentJobs): ?>
					<div class="ad-empty">
						<i class="fa-regular fa-folder-open"></i>
						<div>No job has been posted yet.</div>
					</div>
				<?php else: ?>
					<table class="ad-table">
						<thead>
							<tr>
								<th>Job</th>
								<th>Company</th>
								<th>Category</th>
								<th>Status</th>
								<th>Created</th>
							</tr>
						</thead>
						<tbody>
						<?php foreach ($recentJobs as $job): ?>
							<?php
							$slug     = $job['slug']          ?? '';
							$title    = $job['title']         ?? 'Untitled';
							$company  = $job['company_name']  ?? '—';
							$category = $job['category_name'] ?? '—';
							$status   = $job['status']        ?? 'draft';
							$created  = $job['created_at']    ?? '—';

							$stClass = 'draft';
							if ($status === 'approved')  $stClass = 'approved';
							elseif ($status === 'pending')  $stClass = 'pending';
							elseif ($status === 'rejected') $stClass = 'rejected';
							elseif ($status === 'inactive') $stClass = 'inactive';
							?>
							<tr>
								<td class="ad-job-title">
									<?php if ($slug): ?>
										<a href="<?= e($baseUrl . 'jobs/' . $slug) ?>" target="_blank">
											<?= e($title) ?>
										</a>
									<?php else: ?>
										<?= e($title) ?>
									<?php endif; ?>
								</td>
								<td><?= e($company) ?></td>
								<td><?= e($category) ?></td>
								<td>
									<span class="ad-status-pill <?= $stClass ?>">
										<i class="fa-solid fa-circle"></i>
										<?= e(ucfirst($status)) ?>
									</span>
								</td>
								<td><?= e($created) ?></td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- Recent staff actions -->
	<section class="ad-section">
		<div class="ad-card">
			<div class="ad-card-header">
				<div>
					<h2 class="ad-card-title">
						<i class="fa-solid fa-scale-balanced"></i>
						<span>Recent moderation activity</span>
					</h2>
					<p class="ad-card-sub">
						Latest entries from <code>staff_actions</code> across all staff and admins.
					</p>
				</div>
				<div class="ad-card-right">
					<a href="<?= e($baseUrl . 'staff') ?>" class="ad-btn-outline" style="font-size:0.78rem;">
						<i class="fa-solid fa-shield-halved"></i>
						<span>Staff dashboard</span>
					</a>
				</div>
			</div>

			<div class="ad-table-wrapper">
				<?php if (!$recentStaffActions): ?>
					<div class="ad-empty">
						<i class="fa-regular fa-circle-question"></i>
						<div>No moderation actions recorded yet.</div>
					</div>
				<?php else: ?>
					<table class="ad-table">
						<thead>
							<tr>
								<th>Action</th>
								<th>Job</th>
								<th>Company</th>
								<th>By</th>
								<th>When</th>
							</tr>
						</thead>
						<tbody>
						<?php foreach ($recentStaffActions as $a): ?>
							<?php
							$atype      = $a['action_type']  ?? 'edit';
							$adate      = $a['action_date']  ?? '';
							$jSlug      = $a['job_slug']     ?? '';
							$jTitle     = $a['job_title']    ?? 'Untitled';
							$company    = $a['company_name'] ?? '—';
							$staff_name = $a['staff_name']   ?? 'Staff';

							$class = 'edit';
							$text  = ucfirst($atype);
							if ($atype === 'approve')    $class = 'approve';
							if ($atype === 'reject')     $class = 'reject';
							if ($atype === 'deactivate') $class = 'deactivate';
							if ($atype === 'reactivate') $class = 'reactivate';
							?>
							<tr>
								<td>
									<span class="ad-action-type <?= $class ?>">
										<i class="fa-solid fa-circle"></i>
										<?= e($text) ?>
									</span>
								</td>
								<td class="ad-job-title">
									<?php if ($jSlug): ?>
										<a href="<?= e($baseUrl . 'jobs/' . $jSlug) ?>" target="_blank">
											<?= e($jTitle) ?>
										</a>
									<?php else: ?>
										<?= e($jTitle) ?>
									<?php endif; ?>
								</td>
								<td><?= e($company) ?></td>
								<td>
									<span class="ad-staff-pill">
										<i class="fa-regular fa-user"></i>
										<?= e($staff_name) ?>
									</span>
								</td>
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
