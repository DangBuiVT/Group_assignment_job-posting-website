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

function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

function staff_job_status_class(string $status): string {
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

<link rel="stylesheet" href="css/staff-jobs.css">

<div class="staff-jobs-page">
	<header class="sj-header">
		<div class="sj-header-left">
			<h1 class="sj-title">
				<i class="fa-solid fa-shield-halved"></i>
				<span>Staff job list</span>
			</h1>
			<p class="sj-sub">
				Browse and review all job postings. Use the edit tool to update content or notes as needed.
			</p>
		</div>
		<div class="sj-actions">
			<a href="<?= e($baseUrl . 'staff') ?>" class="sj-btn-outline">
				<i class="fa-solid fa-gauge-high"></i>
				<span>Staff dashboard</span>
			</a>
			<a href="<?= e($baseUrl . 'admin-jobs') ?>" class="sj-btn-outline">
				<i class="fa-solid fa-briefcase"></i>
				<span>Admin jobs</span>
			</a>
		</div>
	</header>

	<?php if (!empty($flash['success'])): ?>
		<div class="sj-flash sj-flash-success">
			<i class="fa-solid fa-circle-check"></i>
			<div><?= e($flash['success']) ?></div>
		</div>
	<?php endif; ?>
	<?php if (!empty($flash['error']) || !empty($errors['_form'])): ?>
		<div class="sj-flash sj-flash-error">
			<i class="fa-solid fa-circle-exclamation"></i>
			<div><?= e($flash['error'] ?? $errors['_form'] ?? 'Something went wrong.') ?></div>
		</div>
	<?php endif; ?>

	<!-- Filters -->
	<section class="sj-filter-card">
		<form action="<?= e($baseUrl . 'staff-jobs') ?>" method="get">
			<div class="sj-filter-row">
				<div class="sj-filter-group">
					<label class="sj-filter-label" for="sj-search">Search</label>
					<input
						type="text"
						id="sj-search"
						name="q"
						class="sj-filter-input"
						placeholder="Job title or company..."
						value="<?= e($search) ?>">
				</div>

				<div class="sj-filter-group" style="max-width:180px;">
					<label class="sj-filter-label" for="sj-status">Status</label>
					<select id="sj-status" name="status" class="sj-filter-select">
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

				<div class="sj-filter-group" style="max-width:220px;">
					<label class="sj-filter-label" for="sj-cat">Category</label>
					<select id="sj-cat" name="category_id" class="sj-filter-select">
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

				<div class="sj-filter-actions">
					<button type="submit" class="sj-btn-primary">
						<i class="fa-solid fa-magnifying-glass"></i>
						<span>Apply filters</span>
					</button>
					<a href="<?= e($baseUrl . 'staff-jobs') ?>" class="sj-btn-reset">
						<i class="fa-solid fa-rotate-left"></i>
						<span>Reset</span>
					</a>
				</div>
			</div>
		</form>
	</section>

	<!-- Jobs table -->
	<section class="sj-card">
		<div class="sj-card-header">
			<div>
				<h2 class="sj-card-title">
					<i class="fa-solid fa-clipboard-list"></i>
					<span>Job postings</span>
				</h2>
				<p class="sj-card-sub">
					List of all jobs, with quick access to view and edit each posting.
				</p>
			</div>
			<div class="sj-card-right">
				Page <?= $page ?> of <?= max(1, $totalPages) ?>
			</div>
		</div>

		<div class="sj-table-wrapper">
			<?php if (!$jobs): ?>
				<div class="sj-empty">
					<i class="fa-regular fa-folder-open"></i>
					<div>No job matches the current filters.</div>
				</div>
			<?php else: ?>
				<table class="sj-table">
					<thead>
						<tr>
							<th>Job</th>
							<th>Company</th>
							<th>Category</th>
							<th>Status</th>
							<th>Deadline</th>
							<th>Created</th>
							<th style="min-width:160px;">Actions</th>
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

						$stClass = staff_job_status_class($status);
						$editUrl = $baseUrl . 'staff-jobs-edit?id=' . $jobId;
						?>
						<tr>
							<td class="sj-job-title">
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
								<span class="sj-status-pill <?= $stClass ?>">
									<i class="fa-solid fa-circle"></i>
									<?= e(ucfirst($status)) ?>
								</span>
							</td>
							<td><?= e($deadline ?: '—') ?></td>
							<td><?= e($created) ?></td>
							<td>
								<div class="sj-actions-col">
									<?php if ($slug): ?>
										<a href="<?= e($baseUrl . 'jobs/' . $slug) ?>" target="_blank" class="sj-chip-link view">
											<i class="fa-solid fa-arrow-up-right-from-square"></i>
											View
										</a>
									<?php endif; ?>
									<a href="<?= e($editUrl) ?>" class="sj-chip-link edit">
										<i class="fa-solid fa-pen"></i>
										Edit
									</a>
								</div>
							</td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>

		<?php if ($totalPages > 1): ?>
			<?php
			$qParams = [];
			if ($search !== '')         $qParams['q']          = $search;
			if ($statusFilter !== '')   $qParams['status']     = $statusFilter;
			if ($categoryFilter !== '') $qParams['category_id'] = $categoryFilter;

			$buildUrl = function (int $p) use ($baseUrl, $qParams): string {
				$params = array_merge($qParams, ['page' => $p]);
				return $baseUrl . 'staff-jobs?' . http_build_query($params);
			};
			?>
			<div class="sj-pagination">
				<div class="sj-page-info">
					Page <?= $page ?> of <?= max(1, $totalPages) ?>
				</div>

				<?php if ($page > 1): ?>
					<a href="<?= e($buildUrl($page - 1)) ?>" class="sj-page-btn">
						<i class="fa-solid fa-chevron-left"></i>
					</a>
				<?php endif; ?>

				<?php
				$start = max(1, $page - 2);
				$end   = min($totalPages, $page + 2);
				for ($p = $start; $p <= $end; $p++):
				?>
					<a href="<?= e($buildUrl($p)) ?>"
					   class="sj-page-btn <?= $p === $page ? 'active' : '' ?>">
						<?= $p ?>
					</a>
				<?php endfor; ?>

				<?php if ($page < $totalPages): ?>
					<a href="<?= e($buildUrl($page + 1)) ?>" class="sj-page-btn">
						<i class="fa-solid fa-chevron-right"></i>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</section>
</div>
