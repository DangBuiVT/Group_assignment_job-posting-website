<?php
// Nếu layout/controller chưa require thì bật lên:
require_once __DIR__ . '/../../../app/models/auth.php';

/**
 * Giả định utils/auth.php có:
 * - current_user(): ?array
 * - is_admin(): bool
 * - is_staff(): bool
 * - is_employer(): bool
 *
 * Có thể thêm: is_logged_in() = (current_user() !== null)
 */

$active = $active ?? '';            // 'home' | 'jobs' | 'about' | ...
$me     = current_user();
$is_admin    = function_exists('is_admin')    ? is_admin()    : false;
$is_staff    = function_exists('is_staff')    ? is_staff()    : false;
$is_employer = function_exists('is_employer') ? is_employer() : false;

$avatar = $me['image_url'] ?? null;
$name   = $me['full_name'] ?? ($me['name'] ?? null);

// Helper active class
function nav_active($key, $active) { return $key === $active ? ' active' : ''; }
?>
<header class="site-header">
	<div class="container">
		<!-- Brand -->
		<a href="/" class="brand" aria-label="Maiko Job Site">
			<span class="hugeicons--job-search" aria-hidden="true"></span>
			<span class="site-name">Maiko Job Site</span>
		</a>

		<!-- Hamburger -->
		<button id="navToggle" class="nav-toggle" type="button" aria-label="Toggle menu" aria-controls="navbarNav" aria-expanded="false">
			<span class="nav-toggle-bar"></span>
			<span class="nav-toggle-bar"></span>
			<span class="nav-toggle-bar"></span>
		</button>

		<!-- Nav -->
		<nav id="navbarNav" class="header-nav" aria-label="Primary">
			<ul class="nav-list">
				<li class="nav-item"><a class="nav-link<?= nav_active('home', $active) ?>" href="/">Home</a></li>
				<li class="nav-item"><a class="nav-link<?= nav_active('jobs', $active) ?>" href="/jobs">Jobs</a></li>
				<li class="nav-item"><a class="nav-link<?= nav_active('about', $active) ?>" href="/about">About Us</a></li>

				<?php if ($is_employer): ?>
				<li class="nav-item"><a class="nav-link<?= nav_active('employer', $active) ?>" href="/employer">Employers' Tool</a></li>
				<?php endif; ?>

				<?php if ($is_staff || $is_admin): ?>
				<li class="nav-item"><a class="nav-link<?= nav_active('staff', $active) ?>" href="/staff">Staff</a></li>
				<?php endif; ?>

				<?php if ($is_admin): ?>
				<li class="nav-item"><a class="nav-link<?= nav_active('admin', $active) ?>" href="/admin">Admin</a></li>
				<?php endif; ?>

				<!-- Auth area -->
				<li class="nav-item auth-area">
					<?php if ($me): ?>
					<!-- Logout bên trái -->
					<form class="logout-form" method="POST" action="/logout">
						<!-- TODO: thêm CSRF token server-side -->
						<button type="submit" class="btn logout">Logout</button>
					</form>

					<!-- Avatar bên phải -->
					<a class="avatar" href="/profile" title="<?= htmlspecialchars($name ?? 'Profile', ENT_QUOTES, 'UTF-8') ?>">
						<?php if ($avatar): ?>
						<img src="<?= htmlspecialchars($avatar, ENT_QUOTES, 'UTF-8') ?>"
							alt="<?= htmlspecialchars($name ?? 'User', ENT_QUOTES, 'UTF-8') ?>"
							referrerpolicy="no-referrer">
						<?php else: ?>
						<span class="avatar-fallback">
							<?= strtoupper(mb_substr($name ?: 'U', 0, 1, 'UTF-8')) ?>
						</span>
						<?php endif; ?>
					</a>
					<?php else: ?>
					<a class="btn" href="/login">Login</a>
					<a class="btn btn-primary" href="/register">Register</a>
					<?php endif; ?>
				</li>
			</ul>
		</nav>
	</div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
	const btn = document.getElementById('navToggle');
	const nav = document.getElementById('navbarNav');
	if (!btn || !nav) return;

	function openMenu(){ nav.classList.add('is-open'); btn.classList.add('active'); btn.setAttribute('aria-expanded','true'); }
	function closeMenu(){ nav.classList.remove('is-open'); btn.classList.remove('active'); btn.setAttribute('aria-expanded','false'); }
	function toggleMenu(){ nav.classList.contains('is-open') ? closeMenu() : openMenu(); }

	btn.addEventListener('click', (e) => { e.stopPropagation(); toggleMenu(); });
	nav.addEventListener('click', (e) => { if (e.target.closest('a.nav-link')) closeMenu(); });
	document.addEventListener('click', (e) => { if (!nav.contains(e.target) && !btn.contains(e.target)) closeMenu(); });
	window.addEventListener('resize', () => { if (window.innerWidth >= 992) closeMenu(); });
});
</script>

<link rel="stylesheet" href="css/header.css">
