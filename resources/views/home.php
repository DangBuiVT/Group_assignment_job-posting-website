<?php
// View chỉ hiển thị nội dung; layout.php lo <head>, header/footer.
// Controller nên set các biến sau trước khi require view này:
// $call, $subcall, $jobs (JOIN sẵn: company_name, category_name, job_type, salary, location, created_at, id)

$call    = $call    ?? "Find your best people!";
$subcall = $subcall ?? "Talents are everywhere. It's time for you to choose who to recruit!";
$jobs    = $jobs    ?? [];

// Helper time_ago đơn giản (tuỳ chọn)
if (!function_exists('time_ago')) {
	function time_ago($datetimeStr) {
		if (!$datetimeStr) return '';
		$ts = is_numeric($datetimeStr) ? (int)$datetimeStr : strtotime($datetimeStr);
		if (!$ts) return '';
		$diff = time() - $ts;
		if ($diff < 60)    return $diff . " sec ago";
		if ($diff < 3600)  return floor($diff/60) . " min ago";
		if ($diff < 86400) return floor($diff/3600) . " h ago";
		return date('M d, Y', $ts);
	}
}
?>

<!-- CSS chỉ cho hero để bạn dùng ngay; các style khác giữ ở /assets/css/home.css -->
<link rel="stylesheet" href="css/home.css">

<!-- HERO -->
<div class="hero">
	<h1 class="call"><?= htmlspecialchars($call) ?></h1>
	<h3 class="subcall"><?= htmlspecialchars($subcall) ?></h3>
</div>

<div class="home-contents">
	<!-- Recent Jobs (section title) -->
	<section class="recent-jobs">
		<div class="recent-job-title">
			<h1>Fresh Opportunities Await</h1>
			<h4>Explore new roles from trusted employers, curated and updated daily.</h4>
			<a class="view-all-job" href="/jobs">View all</a>
		</div>
	</section>

	<!-- Latest job list -->
	<section class="latest-list">
		<?php if (empty($jobs)): ?>
		<div class="empty-jobs">No recent jobs yet. New postings are added every day—check back soon!</div>
		<?php else: ?>
		<?php foreach ($jobs as $job): ?>
		<article class="job-card">
			<div class="time-ago-badge"><?= htmlspecialchars(time_ago($job['created_at'] ?? null)) ?></div>

			<div class="job-info-main">
				<header class="title-comp">
					<h3 class="job-title"><?= htmlspecialchars($job['title'] ?? '') ?></h3>
					<p class="job-company"><?= htmlspecialchars($job['company_name'] ?? '') ?></p>
				</header>

				<div class="secondary-info">
					<div class="info-job-summary">
						<!-- Category -->
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"><path fill="currentColor" d="M20 6c.58 0 1.05.2 1.42.59c.38.41.58.86.58 1.41v11c0 .55-.2 1-.58 1.41c-.37.39-.84.59-1.42.59H4c-.58 0-1.05-.2-1.42-.59C2.2 20 2 19.55 2 19V8c0-.55.2-1 .58-1.41C2.95 6.2 3.42 6 4 6h4V4c0-.58.2-1.05.58-1.42C8.95 2.2 9.42 2 10 2h4c.58 0 1.05.2 1.42.58c.38.37.58.84.58 1.42v2zM4 8v11h16V8zm10-2V4h-4v2z"/></svg>
						<p class="job-category"><?= htmlspecialchars($job['category_name'] ?? '') ?></p>
					</div>

					<div class="info-job-summary">
						<!-- Type -->
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"><path fill="currentColor" d="M12 20a7 7 0 0 1-7-7a7 7 0 0 1 7-7a7 7 0 0 1 7 7a7 7 0 0 1-7 7m7.03-12.61l1.42-1.42c-.45-.51-.9-.97-1.41-1.41L17.62 6c-1.55-1.26-3.5-2-5.62-2a9 9 0 0 0-9 9a9 9 0 0 0 9 9c5 0 9-4.03 9-9c0-2.12-.74-4.07-1.97-5.61M11 14h2V8h-2m4-7H9v2h6z"/></svg>
						<p class="job-type"><?= htmlspecialchars($job['deadline'] ?? '') ?></p>
					</div>

					<div class="info-job-summary">
						<!-- Salary -->
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"><path fill="currentColor" d="M8.4 21q-2.275 0-3.838-1.562T3 15.6q0-.95.325-1.85t.925-1.625L7.8 7.85L5.375 3h13.25L16.2 7.85l3.55 4.275q.6.725.925 1.625T21 15.6q0 2.275-1.575 3.838T15.6 21zm3.6-5q-.825 0-1.412-.587T10 14t.588-1.412T12 12t1.413.588T14 14t-.587 1.413T12 16M9.625 7h4.75l1-2h-6.75zM8.4 19h7.2q1.425 0 2.413-.987T19 15.6q0-.6-.213-1.162t-.587-1.013L14.525 9H9.5l-3.7 4.4q-.375.45-.587 1.025T5 15.6q0 1.425.988 2.413T8.4 19"/></svg>
						<p class="job-wage"><?= number_format((float)$job['salary'], 0, '.', ',') ?></p>
					</div>

					<div class="info-job-summary">
						<!-- Location -->
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"><g fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"><path d="M16.272 10.272a4 4 0 1 1-8 0a4 4 0 0 1 8 0m-2 0a2 2 0 1 1-4 0a2 2 0 0 1 4 0"/><path d="M5.794 16.518a9 9 0 1 1 12.724-.312l-6.206 6.518zm11.276-1.691l-4.827 5.07l-5.07-4.827a7 7 0 1 1 9.897-.243"/></g></svg>
						<p class="job-location"><?= htmlspecialchars($job['location'] ?? '') ?></p>
					</div>
				</div>
			</div>

			<div class="job-right-element">
				<button class="bookmark-icon" title="Save">
					<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"><path fill="currentColor" d="M5 21V5q0-.825.588-1.412T7 3h10q.825 0 1.413.588T19 5v16l-7-3zm2-3.05l5-2.15l5 2.15V5H7zM7 5h10z"/></svg>
				</button>
				<a class="job-details-btn" href="/job-detail?slug=<?= urlencode((string)($job['slug'] ?? '')) ?>">Job Details</a>
			</div>
		</article>
		<?php endforeach; ?>
		<?php endif; ?>
	</section>

	<!-- Record numbers -->
	<section class="record-number">
		<div class="number-each">
			<div class="number-plus">12k+</div>
			<div class="number-title">Global Recruiters</div>
			<div class="added-info">Connecting organizations with top talent across industries and regions.</div>
		</div>
		<div class="number-each">
			<div class="number-plus">20k+</div>
			<div class="number-title">Active Job Seekers</div>
			<div class="added-info">Fresh resumes daily—discover candidates ready to make an impact.</div>
		</div>
		<div class="number-each">
			<div class="number-plus">18k+</div>
			<div class="number-title">Live Job Listings</div>
			<div class="added-info">From fast-growing startups to global enterprises—find your next hire here.</div>
		</div>
	</section>
</div>
