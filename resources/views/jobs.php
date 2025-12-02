<?php
// app/views/jobs/index.php

$pageTitle = $pageTitle ?? 'Jobs – Maiko Job Site';
$pageDesc  = $pageDesc  ?? 'Browse and search thousands of job opportunities on Maiko Job Site.';
$canonical = $canonical ?? (defined('BASE_URL') ? BASE_URL . 'jobs' : '/jobs');

$jobs       = $jobs       ?? [];
$categories = $categories ?? [];
$page       = $page       ?? 1;
$totalPages = $totalPages ?? 1;
$query      = $query      ?? '';
$currentCategorySlug = $currentCategorySlug ?? null;
$totalJobs  = $totalJobs  ?? count($jobs);

$baseUrl = defined('BASE_URL') ? BASE_URL : '/';

function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?>

<link rel="stylesheet" href="css/jobs.css">

<div class="jobs-page">
	<section class="jobs-hero">
		<h1 class="jobs-hero-title">
			Find your next opportunity
		</h1>
		<p class="jobs-hero-sub">
			Search hundreds of curated jobs from trusted employers on Maiko Job Site.
		</p>

		<div class="jobs-search">
			<form id="jobSearchForm" class="jobs-search-form" method="GET" action="<?= e($baseUrl . 'jobs') ?>">
				<i class="fa-solid fa-magnifying-glass search-icon"></i>
				<input
					type="text"
					name="q"
					id="jobSearchInput"
					value="<?= e($query) ?>"
					placeholder="Job title, company, or keyword..."
					autocomplete="off">
				<button type="submit">
					<span class="btn-text">Search jobs</span>
					<i class="fa-solid fa-arrow-right"></i>
				</button>
			</form>

			<div id="searchSuggestions" class="search-suggestions" aria-label="Search suggestions"></div>
		</div>
	</section>

	<section class="jobs-layout">
		<!-- Sidebar: categories & stats -->
		<aside class="jobs-sidebar">
			<div class="jobs-sidebar-title">
				<i class="fa-solid fa-layer-group"></i>
				<span>Job Categories</span>
			</div>

			<div id="categoryChips" class="category-chips">
				<?php foreach ($categories as $idx => $cat): ?>
					<?php
					$active = ($currentCategorySlug && $currentCategorySlug === ($cat['slug'] ?? '')) ? 'active' : '';
					?>
					<button
						type="button"
						class="category-chip <?= $idx >= 8 ? 'js-category-lazy' : '' ?> <?= $active ?>"
						data-slug="<?= e($cat['slug'] ?? '') ?>"
					>
						<i class="fa-solid fa-briefcase"></i>
						<span><?= e($cat['name'] ?? 'Category') ?></span>
					</button>
				<?php endforeach; ?>
			</div>

			<?php if (count($categories) > 8): ?>
				<div class="category-more">
					<button type="button" id="btnMoreCategories">
						<span>More categories</span>
						<i class="fa-solid fa-chevron-down"></i>
					</button>
				</div>
			<?php endif; ?>

			<div class="sidebar-stat-box">
				<div><i class="fa-solid fa-circle-dot"></i> <strong><?= (int)$totalJobs ?></strong> jobs found</div>
				<div><i class="fa-solid fa-users"></i> Employers hiring right now.</div>
				<div><i class="fa-solid fa-bolt"></i> New jobs are added every day.</div>
			</div>
		</aside>

		<!-- Main job list -->
		<main class="jobs-main">
			<header class="jobs-main-header">
				<div class="jobs-main-header-left">
					<h2 class="jobs-main-title">
						<?= $query ? 'Results for “' . e($query) . '”' : 'Latest job listings' ?>
					</h2>
					<p class="jobs-main-sub">
						Showing page <?= (int)$page ?> of <?= (int)$totalPages ?> · <?= (int)$totalJobs ?> jobs found
					</p>
				</div>
				<div class="jobs-main-header-right">
					<label for="sortBy">Sort by:</label>
					<select id="sortBy" class="sort-select">
						<option value="recent">Most recent</option>
						<option value="salary_desc">Highest salary</option>
						<option value="deadline_asc">Deadline soon</option>
					</select>
				</div>
			</header>

			<div id="jobs-list">
				<?php if (!$jobs): ?>
					<div class="jobs-empty">
						<i class="fa-regular fa-face-frown"></i>
						<p>No jobs found. Try changing your search or category filters.</p>
					</div>
				<?php else: ?>
					<?php foreach ($jobs as $job): ?>
						<?php
						$company   = $job['company_name']   ?? 'Unknown company';
						$title     = $job['title']          ?? 'Untitled job';
						$location  = $job['location']       ?? 'Anywhere';
						$category  = $job['category_name']  ?? 'General';
						$salary    = $job['salary']         ?? null;
						$slug      = $job['slug']           ?? '';
						$postedAgo = $job['posted_ago']     ?? 'Recently posted';
						$status    = $job['status']         ?? 'approved';

						$statusClass = 'approved';
						$statusLabel = 'Approved';
						if ($status === 'pending')   { $statusClass = 'pending';   $statusLabel = 'Pending review'; }
						if ($status === 'inactive')  { $statusClass = 'inactive';  $statusLabel = 'Inactive'; }
						if ($status === 'rejected')  { $statusClass = 'inactive';  $statusLabel = 'Rejected'; }
						?>
						<article class="job-card" data-slug="<?= e($slug) ?>">
							<div class="job-card-header">
								<div>
									<h3 class="job-card-title"><?= e($title) ?></h3>
									<p class="job-card-company">
										<i class="fa-solid fa-building"></i>
										<span><?= e($company) ?></span>
									</p>
									<p class="job-card-tagline">
										<i class="fa-solid fa-briefcase"></i>
										<?= e($category) ?>
									</p>
								</div>
								<div class="job-card-right">
									<span class="job-status-pill <?= $statusClass ?>"><?= e($statusLabel) ?></span>
									<div class="job-time-ago">
										<i class="fa-regular fa-clock"></i>
										<span><?= e($postedAgo) ?></span>
									</div>
								</div>
							</div>

							<div class="job-card-meta">
								<div class="job-meta-item">
									<i class="fa-solid fa-location-dot"></i>
									<span><?= e($location) ?></span>
								</div>
								<?php if (!is_null($salary)): ?>
									<div class="job-meta-item">
										<i class="fa-solid fa-money-bill-wave"></i>
										<span><?= number_format((float)$salary, 0, '.', ',') ?> VND</span>
									</div>
								<?php endif; ?>
								<?php if (!empty($job['deadline'])): ?>
									<div class="job-meta-item">
										<i class="fa-regular fa-calendar"></i>
										<span>Apply by <?= e($job['deadline']) ?></span>
									</div>
								<?php endif; ?>
							</div>

							<div class="job-card-footer">
								<div class="job-salary">
									<i class="fa-solid fa-coins"></i>
									<?php if (!is_null($salary)): ?>
										<span>From <?= number_format((float)$salary, 0, '.', ',') ?> VND</span>
									<?php else: ?>
										<span>Competitive salary</span>
									<?php endif; ?>
								</div>
								<div class="job-actions">
									<button type="button" class="btn-ghost js-save-job">
										<i class="fa-regular fa-bookmark"></i>
										<span>Save</span>
									</button>
									<a href="<?= e($baseUrl . 'job-detail?slug=' . $slug) ?>" class="btn-primary-outline">
										<span>View details</span>
										<i class="fa-solid fa-arrow-right"></i>
									</a>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>

			<!-- Pagination -->
			<?php if ($totalPages > 1): ?>
				<nav class="jobs-pagination" aria-label="Jobs pagination">
					<?php
					$qParam   = $query ? '&q=' . urlencode($query) : '';
					$catParam = $currentCategorySlug ? '&category=' . urlencode($currentCategorySlug) : '';
					?>
					<a
						href="<?= $page > 1 ? e($baseUrl . 'jobs?page=' . ($page - 1) . $qParam . $catParam) : 'javascript:void(0);' ?>"
						class="<?= $page <= 1 ? 'disabled' : '' ?>"
					>
						<i class="fa-solid fa-chevron-left"></i>
					</a>

					<?php
					$start = max(1, $page - 2);
					$end   = min($totalPages, $page + 2);
					for ($i = $start; $i <= $end; $i++): ?>
						<a
							href="<?= e($baseUrl . 'jobs?page=' . $i . $qParam . $catParam) ?>"
							class="<?= $i == $page ? 'active' : '' ?>"
						><?= $i ?></a>
					<?php endfor; ?>

					<a
						href="<?= $page < $totalPages ? e($baseUrl . 'jobs?page=' . ($page + 1) . $qParam . $catParam) : 'javascript:void(0);' ?>"
						class="<?= $page >= $totalPages ? 'disabled' : '' ?>"
					>
						<i class="fa-solid fa-chevron-right"></i>
					</a>
				</nav>
			<?php endif; ?>
		</main>
	</section>
</div>

<script>
// Base URLs (để dễ đổi nếu cần)
const JOBS_API_URL        = '<?= e($baseUrl . "api/jobs") ?>';
const JOB_SUGGEST_API_URL = '<?= e($baseUrl . "api/job-suggestions") ?>';
const CATEGORIES_API_URL  = '<?= e($baseUrl . "api/categories") ?>';

document.addEventListener('DOMContentLoaded', function () {
	const searchInput       = document.getElementById('jobSearchInput');
	const searchForm        = document.getElementById('jobSearchForm');
	const suggestionsBox    = document.getElementById('searchSuggestions');
	const categoryChipsWrap = document.getElementById('categoryChips');
	const moreCategoriesBtn = document.getElementById('btnMoreCategories');
	const jobsList          = document.getElementById('jobs-list');
	const sortSelect        = document.getElementById('sortBy');

	let suggestionsAbort = null;
	let categoriesOffset = <?= (int)count($categories) ?>;
	const categoriesLimit = 8;

	/* ---- Search suggestions (AJAX) ---- */
	if (searchInput && suggestionsBox) {
		let debounceTimer = null;

		searchInput.addEventListener('input', () => {
			const term = searchInput.value.trim();
			if (debounceTimer) clearTimeout(debounceTimer);

			if (term.length < 2) {
				suggestionsBox.classList.remove('is-open');
				suggestionsBox.innerHTML = '';
				return;
			}

			debounceTimer = setTimeout(() => {
				fetchSuggestions(term);
			}, 250);
		});

		// Click outside → đóng dropdown
		document.addEventListener('click', (e) => {
			if (!suggestionsBox.contains(e.target) && !searchInput.contains(e.target)) {
				suggestionsBox.classList.remove('is-open');
			}
		});
	}

	function fetchSuggestions(term) {
		if (!JOB_SUGGEST_API_URL) return;
		if (suggestionsAbort) suggestionsAbort.abort();
		suggestionsAbort = new AbortController();

		fetch(JOB_SUGGEST_API_URL + '?q=' + encodeURIComponent(term), {
			signal: suggestionsAbort.signal
		})
			.then(r => r.ok ? r.json() : Promise.reject(r))
			.then(data => {
				const items = Array.isArray(data) ? data : (data.items || []);
				renderSuggestions(items);
			})
			.catch(err => {
				if (err.name === 'AbortError') return;
				console.error('Suggestion error', err);
			});
	}

	function renderSuggestions(items) {
		if (!items || !items.length) {
			suggestionsBox.classList.remove('is-open');
			suggestionsBox.innerHTML = '';
			return;
		}
		suggestionsBox.innerHTML = '';
		items.forEach(job => {
			const div  = document.createElement('div');
			div.className = 'search-suggestion-item';
			div.innerHTML = `
				<div class="search-suggestion-main">
					<div class="search-suggestion-title">${escapeHtml(job.title || 'Job')}</div>
					<div class="search-suggestion-meta">
						${escapeHtml(job.company_name || 'Unknown')} · ${escapeHtml(job.location || '')}
					</div>
				</div>
				<i class="fa-solid fa-arrow-up-right-from-square"></i>
			`;
			div.addEventListener('click', () => {
				// Fill input + submit search
				searchInput.value = job.title || '';
				searchForm.submit();
			});
			suggestionsBox.appendChild(div);
		});
		suggestionsBox.classList.add('is-open');
	}

	/* ---- Category chips: filter ---- */
	if (categoryChipsWrap) {
		categoryChipsWrap.addEventListener('click', (e) => {
			const btn = e.target.closest('.category-chip');
			if (!btn) return;
			const slug = btn.getAttribute('data-slug') || '';

			// redirect dùng query param để controller xử lý server-side
			const url = new URL(window.location.href);
			if (slug) {
				url.searchParams.set('category', slug);
			} else {
				url.searchParams.delete('category');
			}
			url.searchParams.set('page', '1');
			window.location.href = url.toString();
		});
	}

	/* ---- More categories: lazy show or fetch ---- */
	if (moreCategoriesBtn && categoryChipsWrap) {
		moreCategoriesBtn.addEventListener('click', () => {
			// Nếu đã có js-category-lazy ẩn sẵn → mở ra dần
			const hiddenLocal = categoryChipsWrap.querySelectorAll('.js-category-lazy');
			if (hiddenLocal.length) {
				hiddenLocal.forEach(btn => btn.classList.remove('js-category-lazy'));
				moreCategoriesBtn.style.display = 'none';
				return;
			}

			// HOẶC: fetch API để load thêm categories (tùy bạn triển khai backend)
			if (!CATEGORIES_API_URL) return;

			fetch(CATEGORIES_API_URL + '?offset=' + categoriesOffset + '&limit=' + categoriesLimit)
				.then(r => r.ok ? r.json() : Promise.reject(r))
				.then(data => {
					const items = Array.isArray(data) ? data : (data.items || []);
					if (!items.length) {
						moreCategoriesBtn.style.display = 'none';
						return;
					}
					items.forEach(cat => {
						const btn = document.createElement('button');
						btn.type = 'button';
						btn.className = 'category-chip';
						btn.setAttribute('data-slug', cat.slug || '');
						btn.innerHTML = `<i class="fa-solid fa-briefcase"></i><span>${escapeHtml(cat.name || 'Category')}</span>`;
						categoryChipsWrap.appendChild(btn);
					});
					categoriesOffset += items.length;
					if (items.length < categoriesLimit) {
						moreCategoriesBtn.style.display = 'none';
					}
				})
				.catch(err => {
					console.error('Categories load error', err);
				});
		});
	}

	/* ---- Sort dropdown (optionally hook to backend) ---- */
	if (sortSelect) {
		sortSelect.addEventListener('change', () => {
			const url = new URL(window.location.href);
			url.searchParams.set('sort', sortSelect.value);
			url.searchParams.set('page', '1');
			window.location.href = url.toString();
		});
	}

	/* ---- Save job (dummy front-side) ---- */
	if (jobsList) {
		jobsList.addEventListener('click', (e) => {
			const btn = e.target.closest('.js-save-job');
			if (!btn) return;
			btn.classList.toggle('saved');
			const icon = btn.querySelector('i');
			if (btn.classList.contains('saved')) {
				btn.querySelector('span').textContent = 'Saved';
				if (icon) icon.className = 'fa-solid fa-bookmark';
			} else {
				btn.querySelector('span').textContent = 'Save';
				if (icon) icon.className = 'fa-regular fa-bookmark';
			}
			// TODO: gọi API /api/jobs/{id}/save nếu muốn
		});
	}

	function escapeHtml(str) {
		if (!str) return '';
		return str.replace(/[&<>"']/g, function (m) {
			switch (m) {
				case '&': return '&amp;';
				case '<': return '&lt;';
				case '>': return '&gt;';
				case '"': return '&quot;';
				case "'": return '&#039;';
				default: return m;
			}
		});
	}
});
</script>
