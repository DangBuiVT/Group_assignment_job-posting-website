<?php
require_once __DIR__ . '/../../app/models/auth.php';

$baseUrl         = defined('BASE_URL') ? BASE_URL : '/';
$me              = $me ?? current_user();
$feedbacks       = $feedbacks ?? [];
$flash           = $flash ?? [];
$errors          = $errors ?? [];
$search          = $search ?? '';
$emailFilter     = $emailFilter ?? '';
$subjectFilter   = $subjectFilter ?? '';
$page            = (int)($page ?? 1);
$perPage         = (int)($perPage ?? 10);
$totalFeedbacks  = (int)($totalFeedbacks ?? 0);
$totalPages      = (int)($totalPages ?? max(1, ceil($totalFeedbacks / max(1, $perPage))));

function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

?>

<link rel="stylesheet" href="css/staff-feedbacks.css">

<div class="staff-feedback-page">
	<header class="sf-header">
		<div class="sf-header-left">
			<div class="sf-breadcrumb">
				<a href="<?= e($baseUrl . 'staff') ?>">Staff</a>
				<span>/</span>
				<span>Feedbacks</span>
			</div>
			<h1 class="sf-title">
				<i class="fa-solid fa-inbox"></i>
				<span>User feedback inbox</span>
			</h1>
			<p class="sf-sub">
				View and review feedback messages submitted through the contact form.
			</p>
		</div>
		<div class="sf-actions">
			<a href="<?= e($baseUrl . 'staff') ?>" class="sf-btn-outline">
				<i class="fa-solid fa-gauge-high"></i>
				<span>Back to staff dashboard</span>
			</a>
		</div>
	</header>

	<?php if (!empty($flash['success'])): ?>
		<div class="sf-flash sf-flash-success">
			<i class="fa-solid fa-circle-check"></i>
			<div><?= e($flash['success']) ?></div>
		</div>
	<?php endif; ?>
	<?php if (!empty($flash['error']) || !empty($errors['_form'] ?? null)): ?>
		<div class="sf-flash sf-flash-error">
			<i class="fa-solid fa-circle-exclamation"></i>
			<div><?= e($flash['error'] ?? $errors['_form'] ?? 'Something went wrong.') ?></div>
		</div>
	<?php endif; ?>

	<section class="sf-card">
		<div class="sf-card-header">
			<div>
				<h2 class="sf-card-title">
					<i class="fa-solid fa-comments"></i>
					<span>All feedbacks</span>
				</h2>
				<p class="sf-card-sub">
					Total: <strong><?= $totalFeedbacks ?></strong> message(s) from users.
				</p>
			</div>
			<div class="sf-card-right">
				<span class="sf-pill">
					<i class="fa-solid fa-envelope-open-text"></i>
					<span>Latest first</span>
				</span>
			</div>
		</div>

		<form class="sf-filters" method="get" action="<?= e($baseUrl . 'staff-feedbacks') ?>">
			<div class="sf-filter-group">
				<label class="sf-label" for="sf-q">Search</label>
				<input
					type="text"
					id="sf-q"
					name="q"
					class="sf-input"
					placeholder="Type keyword..."
					value="<?= e($search) ?>"
				>
			</div>
			<div class="sf-filter-group">
				<label class="sf-label" for="sf-email">Filter by email</label>
				<input
					type="text"
					id="sf-email"
					name="email"
					class="sf-input"
					placeholder="example@domain.com"
					value="<?= e($emailFilter) ?>"
				>
			</div>
			<div class="sf-filter-group">
				<label class="sf-label" for="sf-subject">Filter by subject</label>
				<input
					type="text"
					id="sf-subject"
					name="subject"
					class="sf-input"
					placeholder="Subject contains..."
					value="<?= e($subjectFilter) ?>"
				>
			</div>

			<div class="sf-filter-actions">
				<button type="submit" class="sf-btn-filter">
					<i class="fa-solid fa-magnifying-glass"></i>
					<span>Apply filters</span>
				</button>
				<a href="<?= e($baseUrl . 'staff-feedbacks') ?>" class="sf-btn-reset">
					<i class="fa-solid fa-rotate-left"></i>
					<span>Reset</span>
				</a>
			</div>
		</form>

		<div class="sf-table-wrapper">
			<?php if (!$feedbacks): ?>
				<div class="sf-empty">
					<i class="fa-regular fa-circle-question"></i>
					<div>No feedback found with current filters.</div>
				</div>
			<?php else: ?>
				<table class="sf-table">
					<thead>
						<tr>
							<th>#</th>
							<th>Subject</th>
							<th>From</th>
							<th>Email</th>
							<th>Message</th>
							<th>Detail</th>
						</tr>
					</thead>
					<tbody>
					<?php foreach ($feedbacks as $fb): ?>
						<?php
						$id      = (int)($fb['id'] ?? 0);
						$name    = $fb['name']    ?? '';
						$email   = $fb['email']   ?? '';
						$subject = $fb['subject'] ?? '';
						$message = $fb['message'] ?? '';

						$snippet = mb_substr($message, 0, 80);
						if (mb_strlen($message) > 80) $snippet .= '…';
						?>
						<tr>
							<td><?= $id ?></td>
							<td class="sf-subject">
								<a href="<?= e($baseUrl . 'staff-feedbacks-detail?id=' . $id) ?>">
									<?= e($subject ?: 'No subject') ?>
								</a>
							</td>
							<td><?= e($name) ?></td>
							<td class="sf-email">
								<?php if ($email): ?>
									<a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>
								<?php else: ?>
									<span>—</span>
								<?php endif; ?>
							</td>
							<td class="sf-message-snippet">
								<?= e($snippet) ?>
							</td>
							<td>
								<a href="<?= e($baseUrl . 'staff-feedbacks-detail?id=' . $id) ?>" class="sf-action-link">
									<i class="fa-solid fa-eye"></i>
									<span>View</span>
								</a>
							</td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>

		<?php if ($totalPages > 1): ?>
			<div class="sf-pagination">
				<div class="sf-page-info">
					Page <?= $page ?> of <?= $totalPages ?> —
					<?= $totalFeedbacks ?> feedback(s) total.
				</div>
				<div class="sf-page-links">
					<?php
					// Helper để build URL giữ filters
					$baseQuery = [
						'q'       => $search,
						'email'   => $emailFilter,
						'subject' => $subjectFilter,
					];
					?>
					<?php
					// Prev
					$prevPage = max(1, $page - 1);
					$prevQuery = http_build_query(array_merge($baseQuery, ['page' => $prevPage]));
					?>
					<a href="<?= e($baseUrl . 'staff-feedbacks?' . $prevQuery) ?>"
					   class="sf-page-btn <?= $page <= 1 ? 'disabled' : '' ?>">
						<i class="fa-solid fa-chevron-left"></i>
					</a>

					<?php
					// Range pages
					$start = max(1, $page - 2);
					$end   = min($totalPages, $page + 2);
					for ($p = $start; $p <= $end; $p++):
						$q = http_build_query(array_merge($baseQuery, ['page' => $p]));
					?>
						<a href="<?= e($baseUrl . 'staff-feedbacks?' . $q) ?>"
						   class="sf-page-btn <?= $p === $page ? 'active' : '' ?>">
							<?= $p ?>
						</a>
					<?php endfor; ?>

					<?php
					// Next
					$nextPage = min($totalPages, $page + 1);
					$nextQuery = http_build_query(array_merge($baseQuery, ['page' => $nextPage]));
					?>
					<a href="<?= e($baseUrl . 'staff-feedbacks?' . $nextQuery) ?>"
					   class="sf-page-btn <?= $page >= $totalPages ? 'disabled' : '' ?>">
						<i class="fa-solid fa-chevron-right"></i>
					</a>
				</div>
			</div>
		<?php endif; ?>
	</section>
</div>
