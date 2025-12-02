<?php
// app/views/admin/job_categories.php

require_once __DIR__ . '/../../app/models/auth.php';

$baseUrl      = defined('BASE_URL') ? BASE_URL : '/';
$me           = $me ?? current_user();
$categories   = $categories   ?? [];
$search       = $search       ?? '';
$page         = (int)($page   ?? 1);
$totalPages   = (int)($totalPages ?? 1);
$flash        = $flash        ?? [];
$errors       = $errors       ?? [];

// CSRF
if (empty($_SESSION['csrf_token'])) {
	$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $csrf_token ?? $_SESSION['csrf_token'];

function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?>

<link rel="stylesheet" href="css/admin-job-categories.css">

<div class="admin-cat-page">
	<header class="ac-header">
		<div class="ac-header-left">
			<h1 class="ac-title">
				<i class="fa-solid fa-layer-group"></i>
				<span>Manage job categories</span>
			</h1>
			<p class="ac-sub">
				Create, search and manage job categories used across all postings on Maiko Job Site.
			</p>
		</div>

		<div class="ac-actions">
			<a href="<?= e($baseUrl . 'admin') ?>" class="ac-btn-outline">
				<i class="fa-solid fa-gauge-high"></i>
				<span>Back to admin dashboard</span>
			</a>
		</div>
	</header>

	<?php if (!empty($flash['success'])): ?>
		<div class="ac-flash ac-flash-success">
			<i class="fa-solid fa-circle-check"></i>
			<div><?= e($flash['success']) ?></div>
		</div>
	<?php endif; ?>
	<?php if (!empty($flash['error']) || !empty($errors['_form'])): ?>
		<div class="ac-flash ac-flash-error">
			<i class="fa-solid fa-circle-exclamation"></i>
			<div><?= e($flash['error'] ?? $errors['_form'] ?? 'Something went wrong.') ?></div>
		</div>
	<?php endif; ?>

	<div class="ac-grid">
		<!-- Left: create category -->
		<section class="ac-card">
			<h2 class="ac-card-title">
				<i class="fa-solid fa-plus-circle"></i>
				<span>New category</span>
			</h2>
			<p class="ac-card-sub">
				Add a new job category. Slug can be left empty to auto-generate from the name.
			</p>

			<form action="<?= e($baseUrl . 'admin-job-categories-create') ?>" method="post" class="ac-form">
				<input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">

				<div class="ac-form-group">
					<label class="ac-label" for="cat-name">Category name</label>
					<input
						type="text"
						id="cat-name"
						name="name"
						class="ac-input"
						value="<?= e($_POST['name'] ?? '') ?>"
						placeholder="e.g. Information Technology">
					<?php if (!empty($errors['name'])): ?>
						<div class="ac-error"><?= e($errors['name']) ?></div>
					<?php else: ?>
						<div class="ac-help">This is the human-friendly name shown to users.</div>
					<?php endif; ?>
				</div>

				<div class="ac-form-group">
					<label class="ac-label" for="cat-slug">Slug (optional)</label>
					<input
						type="text"
						id="cat-slug"
						name="slug"
						class="ac-input"
						value="<?= e($_POST['slug'] ?? '') ?>"
						placeholder="e.g. information-technology">
					<?php if (!empty($errors['slug'])): ?>
						<div class="ac-error"><?= e($errors['slug']) ?></div>
					<?php else: ?>
						<div class="ac-help">
							URL-friendly identifier (lowercase, hyphens). Leave empty to generate automatically.
						</div>
					<?php endif; ?>
				</div>

				<button type="submit" class="ac-btn-primary">
					<i class="fa-solid fa-plus"></i>
					<span>Create category</span>
				</button>
			</form>
		</section>

		<!-- Right: list categories -->
		<section class="ac-card">
			<div class="ac-list-header">
				<div>
					<h2 class="ac-card-title">
						<i class="fa-solid fa-rectangle-list"></i>
						<span>Job categories</span>
					</h2>
					<p class="ac-card-sub">
						All categories currently stored in <code>job_categories</code>.
					</p>
				</div>

				<form action="<?= e($baseUrl . 'admin-job-categories') ?>" method="get" class="ac-search-form">
					<div class="ac-search-icon-wrap">
						<i class="fa-solid fa-magnifying-glass"></i>
						<input
							type="text"
							name="q"
							class="ac-search-input-inner"
							style="padding-left:30px; padding-right:4px; min-width:180px;"
							value="<?= e($search) ?>"
							placeholder="Search by name or slug"
						>
					</div>
					<button type="submit" class="ac-search-btn">
						<span>Search</span>
					</button>
					<?php if ($search !== ''): ?>
						<a href="<?= e($baseUrl . 'admin-job-categories') ?>" class="ac-reset-link">Clear</a>
					<?php endif; ?>
				</form>
			</div>

			<div class="ac-table-wrapper">
				<?php if (!$categories): ?>
					<div class="ac-empty">
						<i class="fa-regular fa-folder-open"></i>
						<div>No job category found<?= $search ? ' for current search.' : '.' ?></div>
					</div>
				<?php else: ?>
					<table class="ac-table">
						<thead>
							<tr>
								<th>Name</th>
								<th>Slug</th>
								<th>Jobs</th>
								<th>Created</th>
								<th style="text-align:right;">Actions</th>
							</tr>
						</thead>
						<tbody>
						<?php foreach ($categories as $cat): ?>
							<?php
							$id        = (int)($cat['id'] ?? 0);
							$name      = $cat['name']        ?? 'Unnamed';
							$slug      = $cat['slug']        ?? '';
							$created   = $cat['created_at']  ?? '—';
							$jobsCount = isset($cat['jobs_count']) ? (int)$cat['jobs_count'] : null;
							?>
							<tr>
								<td class="ac-cat-name"><?= e($name) ?></td>
								<td class="ac-cat-slug">
									<?php if ($slug): ?>
										<code><?= e($slug) ?></code>
									<?php else: ?>
										<span style="color:#9CA3AF;">(no slug)</span>
									<?php endif; ?>
								</td>
								<td>
									<?php if ($jobsCount !== null): ?>
										<span class="ac-badge">
											<i class="fa-solid fa-briefcase"></i>
											<?= $jobsCount ?> job<?= $jobsCount === 1 ? '' : 's' ?>
										</span>
									<?php else: ?>
										<span style="font-size:0.78rem;color:#9CA3AF;">n/a</span>
									<?php endif; ?>
								</td>
								<td><?= e($created) ?></td>
								<td style="text-align:right;">
									<div class="ac-actions-col">
										<a href="<?= e($baseUrl . 'admin-job-categories-edit?id=' . $id) ?>"
										   class="ac-action-btn">
											<i class="fa-solid fa-pen"></i>
											<span>Edit</span>
										</a>

										<form action="<?= e($baseUrl . 'admin-job-categories-delete') ?>" method="post"
										      onsubmit="return confirm('Delete this category? Jobs using it may be affected.');">
											<input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">
											<input type="hidden" name="id" value="<?= $id ?>">
											<button type="submit" class="ac-action-btn delete">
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
				<div class="ac-pagination">
					<div class="ac-page-info">
						Page <?= $page ?> of <?= $totalPages ?>
					</div>
					<?php
					$qParam = $search !== '' ? '&q=' . urlencode($search) : '';
					for ($p = 1; $p <= $totalPages; $p++):
						$isActive = $p === $page;
						?>
						<a href="<?= e($baseUrl . 'admin-job-categories?page=' . $p . $qParam) ?>"
						   class="ac-page-btn<?= $isActive ? ' active' : '' ?>">
							<?= $p ?>
						</a>
					<?php endfor; ?>
				</div>
			<?php endif; ?>
		</section>
	</div>
</div>
