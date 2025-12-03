<?php
require_once __DIR__ . '/../../app/models/auth.php';

$baseUrl        = defined('BASE_URL') ? BASE_URL : '/';
$me             = $me ?? current_user();
$jobs           = $jobs ?? [];
$categories     = $categories ?? [];
$page           = (int)($page ?? 1);
$totalPages     = (int)($totalPages ?? 1);
$search         = $search ?? '';
$statusFilter   = $statusFilter ?? '';
$categoryFilter = $categoryFilter ?? '';
$flash          = $flash ?? [];
$errors         = $errors ?? [];

// CSRF
if (empty($_SESSION['csrf_token'])) {
	$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $csrf_token ?? $_SESSION['csrf_token'];

function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

// Helper status classes
function admin_job_status_class(string $status): string {
	switch ($status) {
		case 'approved':  return 'approved';
		case 'pending':   return 'pending';
		case 'rejected':  return 'rejected';
		case 'inactive':  return 'inactive';
		case 'draft':
		default:          return 'draft';
	}
}
?>

<link rel="stylesheet" href="css/admin-jobs.css">

<div class="admin-jobs-page">
	<header class="aj-header">
		<div class="aj-header-left">
			<h1 class="aj-title">
				<i class="fa-solid fa-clipboard-check"></i>
				<span>Manage job postings</span>
			</h1>
			<p class="aj-sub">
				Search, filter and moderate all job postings across Maiko Job Site.
			</p>
		</div>
		<div class="aj-actions">
			<a href="<?= e($baseUrl . 'admin') ?>" class="aj-btn-outline">
				<i class="fa-solid fa-gauge-high"></i>
				<span>Admin dashboard</span>
			</a>
			<a href="<?= e($baseUrl . 'staff') ?>" class="aj-btn-outline">
				<i class="fa-solid fa-shield-halved"></i>
				<span>Staff dashboard</span>
			</a>
		</div>
	</header>

	<?php if (!empty($flash['success'])): ?>
		<div class="aj-flash aj-flash-success">
			<i class="fa-solid fa-circle-check"></i>
			<div><?= e($flash['success']) ?></div>
		</div>
	<?php endif; ?>
	<?php if (!empty($flash['error']) || !empty($errors['_form'])): ?>
		<div class="aj-flash aj-flash-error">
			<i class="fa-solid fa-circle-exclamation"></i>
			<div><?= e($flash['error'] ?? $errors['_form'] ?? 'Something went wrong.') ?></div>
		</div>
	<?php endif; ?>

	<!-- Filters -->
	<section class="aj-filter-card">
		<form action="<?= e($baseUrl . 'admin-jobs') ?>" method="get">
			<div class="aj-filter-row">
				<div class="aj-filter-group">
					<label class="aj-filter-label" for="aj-search">Search</label>
					<input
						type="text"
						id="aj-search"
						name="q"
						class="aj-filter-input"
						placeholder="Job title or company..."
						value="<?= e($search) ?>">
				</div>

				<div class="aj-filter-group" style="max-width:180px;">
					<label class="aj-filter-label" for="aj-status">Status</label>
					<select id="aj-status" name="status" class="aj-filter-select">
						<option value="">All statuses</option>
						<?php
						$stOptions = ['draft','pending','approved','rejected','inactive'];
						foreach ($stOptions as $st):
						?>
							<option value="<?= e($st) ?>" <?= $statusFilter === $st ? 'selected' : '' ?>>
								<?= ucfirst($st) ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="aj-filter-group" style="max-width:220px;">
					<label class="aj-filter-label" for="aj-cat">Category</label>
					<select id="aj-cat" name="category_id" class="aj-filter-select">
						<option value="">All categories</option>
						<?php foreach ($categories as $cat): ?>
							<option
								value="<?= (int)$cat['id'] ?>"
								<?= (string)$categoryFilter === (string)$cat['id'] ? 'selected' : '' ?>
							>
								<?= e($cat['name']) ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="aj-filter-actions">
					<button type="submit" class="aj-btn-primary">
						<i class="fa-solid fa-magnifying-glass"></i>
						<span>Apply filters</span>
					</button>
					<a href="<?= e($baseUrl . 'admin-jobs') ?>" class="aj-btn-reset">
						<i class="fa-solid fa-rotate-left"></i>
						<span>Reset</span>
					</a>
				</div>
			</div>
		</form>
	</section>

	<!-- Jobs table -->
	<section class="aj-card">
		<div class="aj-card-header">
			<div>
				<h2 class="aj-card-title">
					<i class="fa-solid fa-briefcase"></i>
					<span>Job postings</span>
				</h2>
				<p class="aj-card-sub">
					All jobs created by employers, including draft, pending, approved, rejected and inactive.
				</p>
			</div>
			<div class="aj-card-right">
				Page <?= $page ?> of <?= max(1, $totalPages) ?>
			</div>
		</div>

		<div class="aj-table-wrapper">
			<?php if (!$jobs): ?>
				<div class="aj-empty">
					<i class="fa-regular fa-folder-open"></i>
					<div>No job matches the current filters.</div>
				</div>
			<?php else: ?>
				<table class="aj-table">
					<thead>
						<tr>
							<th>Job</th>
							<th>Company</th>
							<th>Category</th>
							<th>Status</th>
							<th>Deadline</th>
							<th>Created</th>
							<th style="min-width:180px;">Actions</th>
						</tr>
					</thead>
					<tbody>
					<?php foreach ($jobs as $job): ?>
						<?php
						$jobId    = (int)($job['id'] ?? 0);
						$slug     = $job['slug']          ?? '';
						$title    = $job['title']         ?? 'Untitled';
						$company  = $job['company_name']  ?? '—';
						$category = $job['category_name'] ?? '—';
						$status   = $job['status']        ?? 'draft';
						$deadline = $job['deadline']      ?? '—';
						$created  = $job['created_at']    ?? '—';

						$stClass = admin_job_status_class($status);
						?>
						<tr>
							<td class="aj-job-title">
								<?php if ($slug): ?>
									<a href="<?= e($baseUrl . 'jobs?slug=' . $slug) ?>" target="_blank">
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
							<td><?= e($deadline ?: '—') ?></td>
							<td><?= e($created) ?></td>
							<td>
								<div class="aj-actions-col">
									<?php if ($slug): ?>
										<a href="<?= e($baseUrl . 'job-detail?slug=' . $slug) ?>" target="_blank" class="aj-chip-link">
											<i class="fa-solid fa-arrow-up-right-from-square"></i>
											View
										</a>
									<?php endif; ?>

									<?php if (in_array($status, ['pending','draft'], true)): ?>
										<!-- Approve -->
										<form action="<?= e($baseUrl . 'admin-jobs-status') ?>" method="post" style="display:inline;">
											<input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">
											<input type="hidden" name="job_id" value="<?= $jobId ?>">
											<input type="hidden" name="action_type" value="approve">
											<button type="submit" class="aj-chip-btn approve">
												<i class="fa-solid fa-check"></i>
												Approve
											</button>
										</form>

										<!-- Reject -->
										<form action="<?= e($baseUrl . 'admin-jobs-status') ?>" method="post" style="display:inline;">
											<input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">
											<input type="hidden" name="job_id" value="<?= $jobId ?>">
											<input type="hidden" name="action_type" value="reject">
											<button type="submit" class="aj-chip-btn reject">
												<i class="fa-solid fa-xmark"></i>
												Reject
											</button>
										</form>

									<?php elseif ($status === 'approved'): ?>
										<!-- Deactivate -->
										<form action="<?= e($baseUrl . 'admin-jobs-status') ?>" method="post" style="display:inline;">
											<input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">
											<input type="hidden" name="job_id" value="<?= $jobId ?>">
											<input type="hidden" name="action_type" value="deactivate">
											<button type="submit" class="aj-chip-btn deact">
												<i class="fa-solid fa-ban"></i>
												Deactivate
											</button>
										</form>

									<?php elseif (in_array($status, ['rejected','inactive'], true)): ?>
										<!-- Reactivate -->
										<form action="<?= e($baseUrl . 'admin-jobs-status') ?>" method="post" style="display:inline;">
											<input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">
											<input type="hidden" name="job_id" value="<?= $jobId ?>">
											<input type="hidden" name="action_type" value="reactivate">
											<button type="submit" class="aj-chip-btn react">
												<i class="fa-solid fa-rotate-right"></i>
												Reactivate
											</button>
										</form>
									<?php endif; ?>
								</div>
							</td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>

		<?php if ($totalPages > 1): ?>
			<div class="aj-pagination">
				<div class="aj-page-info">
					Page <?= $page ?> of <?= max(1, $totalPages) ?>
				</div>

				<?php
				$qParams = [];
				if ($search !== '')         $qParams['q']          = $search;
				if ($statusFilter !== '')   $qParams['status']     = $statusFilter;
				if ($categoryFilter !== '') $qParams['category_id'] = $categoryFilter;

				$buildUrl = function (int $p) use ($baseUrl, $qParams): string {
					$params = array_merge($qParams, ['page' => $p]);
					return $baseUrl . 'admin-jobs?' . http_build_query($params);
				};
				?>

				<?php if ($page > 1): ?>
					<a href="<?= e($buildUrl($page - 1)) ?>" class="aj-page-btn">
						<i class="fa-solid fa-chevron-left"></i>
					</a>
				<?php endif; ?>

				<?php
				$start = max(1, $page - 2);
				$end   = min($totalPages, $page + 2);
				for ($p = $start; $p <= $end; $p++):
				?>
					<a href="<?= e($buildUrl($p)) ?>"
					   class="aj-page-btn <?= $p === $page ? 'active' : '' ?>">
						<?= $p ?>
					</a>
				<?php endfor; ?>

				<?php if ($page < $totalPages): ?>
					<a href="<?= e($buildUrl($page + 1)) ?>" class="aj-page-btn">
						<i class="fa-solid fa-chevron-right"></i>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</section>
</div>
