<?php
require_once __DIR__ . '/../../app/models/auth.php';

$baseUrl    = defined('BASE_URL') ? BASE_URL : '/';
$me         = $me ?? current_user();
$employer   = $employer ?? null;
$jobs       = $jobs ?? [];
$categories = $categories ?? [];

$errors      = $errors ?? [];
$flash       = $flash ?? [];
$status      = $status ?? '';
$search      = $search ?? '';
$category_id = $category_id ?? '';
$page        = $page ?? 1;
$totalPages  = $totalPages ?? 1;
$totalJobs   = $totalJobs ?? 0;

if (empty($_SESSION['csrf_token'])) {
	$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $csrf_token ?? $_SESSION['csrf_token'];

function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?>

<link rel="stylesheet" href="css/employer-jobs.css">

<div class="employer-jobs-page">
	<header class="ej-header">
		<div class="ej-header-left">
			<h1 class="ej-title">
				<i class="fa-solid fa-list-check"></i>
				<span>Manage job postings</span>
			</h1>
			<p class="ej-sub">
				View, edit and organize all the positions you have posted on Maiko Job Site.
			</p>
			<?php if ($employer): ?>
				<div class="ej-company-pill">
					<i class="fa-solid fa-building"></i>
					<span><?= e($employer['company_name'] ?? 'Your company') ?></span>
				</div>
			<?php endif; ?>
		</div>
		<div class="ej-actions">
			<a href="<?= e($baseUrl . 'employer') ?>" class="ej-btn-ghost">
				<i class="fa-solid fa-gauge-high"></i>
				<span>Back to dashboard</span>
			</a>
			<a href="<?= e($baseUrl . 'post-job') ?>" class="ej-btn-primary">
				<i class="fa-solid fa-plus"></i>
				<span>Post new job</span>
			</a>
		</div>
	</header>

	<?php if (!empty($flash['success'])): ?>
		<div class="ej-flash ej-flash-success">
			<i class="fa-solid fa-circle-check"></i>
			<div><?= e($flash['success']) ?></div>
		</div>
	<?php endif; ?>
	<?php if (!empty($flash['error']) || !empty($errors['_form'])): ?>
		<div class="ej-flash ej-flash-error">
			<i class="fa-solid fa-circle-exclamation"></i>
			<div><?= e($flash['error'] ?? $errors['_form'] ?? 'Something went wrong.') ?></div>
		</div>
	<?php endif; ?>

	<!-- Filter bar -->
	<section class="ej-filter-card">
		<form action="<?= e($baseUrl . 'employer-jobs') ?>" method="GET">
			<div class="ej-filter-row">
				<div class="ej-filter-field">
					<label for="q" class="ej-filter-label">Search</label>
					<input
						type="text"
						id="q"
						name="q"
						class="ej-input"
						placeholder="Search by job title, location..."
						value="<?= e($search) ?>">
				</div>

				<div class="ej-filter-field">
					<label for="status" class="ej-filter-label">Status</label>
					<select id="status" name="status" class="ej-select">
						<option value="">All statuses</option>
						<option value="approved" <?= $status === 'approved' ? 'selected' : '' ?>>Approved</option>
						<option value="pending"  <?= $status === 'pending'  ? 'selected' : '' ?>>Pending</option>
						<option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Inactive</option>
						<option value="rejected" <?= $status === 'rejected' ? 'selected' : '' ?>>Rejected</option>
						<option value="draft"    <?= $status === 'draft'    ? 'selected' : '' ?>>Draft</option>
					</select>
				</div>

				<div class="ej-filter-field">
					<label for="category_id" class="ej-filter-label">Category</label>
					<select id="category_id" name="category_id" class="ej-select">
						<option value="">All categories</option>
						<?php foreach ($categories as $cat): ?>
							<option value="<?= (int)$cat['id'] ?>"
								<?= (string)$category_id === (string)$cat['id'] ? 'selected' : '' ?>>
								<?= e($cat['name']) ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="ej-filter-actions">
					<button type="submit" class="ej-btn-primary">
						<i class="fa-solid fa-magnifying-glass"></i>
						<span>Apply filters</span>
					</button>
					<a href="<?= e($baseUrl . 'employer-jobs') ?>" class="ej-btn-ghost">
						<i class="fa-solid fa-rotate"></i>
						<span>Reset</span>
					</a>
				</div>
			</div>
		</form>
	</section>

	<!-- Jobs list -->
	<section class="ej-card">
		<header class="ej-card-header">
			<div>
				<h2 class="ej-card-title">
					<i class="fa-solid fa-clipboard-list"></i>
					<span>Your job postings</span>
				</h2>
				<p class="ej-card-sub">
					<?php if ($totalJobs > 0): ?>
						Showing <?= count($jobs) ?> of <?= (int)$totalJobs ?> job(s).
					<?php else: ?>
						You have not posted any jobs yet.
					<?php endif; ?>
				</p>
			</div>
		</header>

		<div class="ej-table-wrapper">
			<?php if (!$jobs): ?>
				<div class="ej-empty">
					<i class="fa-regular fa-folder-open"></i>
					<div>
						You don’t have any job postings that match the current filters.
						<br>
						Try resetting the filters or <a href="<?= e($baseUrl . 'post-job') ?>">post a new job</a>.
					</div>
				</div>
			<?php else: ?>
				<table class="ej-table">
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
					<?php foreach ($jobs as $job): ?>
						<?php
						$slug     = $job['slug']          ?? '';
						$title    = $job['title']         ?? 'Untitled';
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
						elseif ($status === 'draft') { $stClass = 'draft'; $stText = 'Draft'; }
						?>
						<tr>
							<td class="ej-job-title">
								<a href="<?= e($baseUrl . 'jobs/' . $slug) ?>">
									<?= e($title) ?>
								</a>
							</td>
							<td><?= e($catName) ?></td>
							<td><?= e($location) ?></td>
							<td>
								<span class="ej-job-status <?= $stClass ?>">
									<i class="fa-solid fa-circle"></i>
									<?= e($stText) ?>
								</span>
							</td>
							<td><?= $deadline ? e($deadline) : '—' ?></td>
							<td><?= $updated ? e($updated) : '—' ?></td>
							<td>
								<div class="ej-job-actions">
									<a href="<?= e($baseUrl . 'employer-edit?slug=' . $slug) ?>">
										<i class="fa-solid fa-pen"></i>
										<span>Edit</span>
									</a>
									<a href="<?= e($baseUrl . 'jobs/' . $slug) ?>">
										<i class="fa-solid fa-eye"></i>
										<span>View</span>
									</a>

									<!-- Delete (POST + CSRF) - route tuỳ bạn implement -->
									<form action="<?= e($baseUrl . 'employer-jobs-delete') ?>" method="POST"
									      style="display:inline;">
										<input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">
										<input type="hidden" name="slug" value="<?= e($slug) ?>">
										<button type="submit" class="ej-job-delete-btn"
										        onclick="return confirm('Are you sure you want to delete this job?');">
											<i class="fa-solid fa-trash"></i>
											<span>Delete</span>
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

		<?php if ($totalPages > 1): ?>
			<div class="ej-pagination">
				<div class="ej-page-info">
					Page <?= (int)$page ?> of <?= (int)$totalPages ?>,
					<?= (int)$totalJobs ?> job(s) total.
				</div>
				<div class="ej-page-controls">
					<?php
					// Helper để build URL giữ lại filter
					$buildUrl = function(int $p) use ($baseUrl, $search, $status, $category_id) {
						$params = [];
						if ($p > 1) $params['page'] = $p;
						if ($search !== '') $params['q'] = $search;
						if ($status !== '') $params['status'] = $status;
						if ($category_id !== '') $params['category_id'] = $category_id;
						$q = http_build_query($params);
						return $baseUrl . 'employer/jobs' . ($q ? ('?' . $q) : '');
					};
					?>

					<a href="<?= e($buildUrl(max(1, $page - 1))) ?>"
					   class="ej-page-btn <?= $page <= 1 ? 'disabled' : '' ?>">
						<i class="fa-solid fa-chevron-left"></i>
						<span>Previous</span>
					</a>

					<span class="ej-page-number active">
						<?= (int)$page ?>
					</span>

					<a href="<?= e($buildUrl(min($totalPages, $page + 1))) ?>"
					   class="ej-page-btn <?= $page >= $totalPages ? 'disabled' : '' ?>">
						<span>Next</span>
						<i class="fa-solid fa-chevron-right"></i>
					</a>
				</div>
			</div>
		<?php endif; ?>
	</section>
</div>
