<?php
require_once __DIR__ . '/../../../app/models/auth.php';

$active      = $active ?? ''; // 'home' | 'jobs' | 'about' | 'contact' | ...
$me          = current_user();
$is_admin    = function_exists('is_admin')    ? is_admin()    : false;
$is_staff    = function_exists('is_staff')    ? is_staff()    : false;
$is_employer = function_exists('is_employer') ? is_employer() : false;

$avatar = $me['image_url'] ?? null;
$name   = $me['full_name'] ?? ($me['name'] ?? null);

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
				<li class="nav-item"><a class="nav-link<?= nav_active('contact', $active) ?>" href="/contact">Contact</a></li>

				<?php if ($is_employer): ?>
				<li class="nav-item"><a class="nav-link<?= nav_active('employer', $active) ?>" href="/employer">Employers' Tool</a></li>
				<?php endif; ?>

				<?php if ($is_staff || $is_admin): ?>
				<li class="nav-item"><a class="nav-link<?= nav_active('staff', $active) ?>" href="/staff">Staff</a></li>
				<?php endif; ?>

				<?php if ($is_admin): ?>
				<li class="nav-item"><a class="nav-link<?= nav_active('admin', $active) ?>" href="/admin">Admin</a></li>
				<?php endif; ?>

				<!-- Auth -->
				<li class="nav-item auth-area">
					<?php if ($me): ?>
					<form class="logout-form" method="POST" action="/logout">
						<!-- TODO: CSRF token -->
						<button type="submit" class="btn logout">Logout</button>
					</form>
					<a class="avatar" href="/profile" title="<?= htmlspecialchars($name ?? 'Profile', ENT_QUOTES, 'UTF-8') ?>">
						<?php if ($avatar): ?>
						<img src="<?= htmlspecialchars($avatar, ENT_QUOTES, 'UTF-8') ?>"
							alt="<?= htmlspecialchars($name ?? 'User', ENT_QUOTES, 'UTF-8') ?>"
							referrerpolicy="no-referrer">
						<?php else: ?>
						<span class="avatar-fallback"><?= strtoupper(mb_substr($name ?: 'U', 0, 1, 'UTF-8')) ?></span>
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

	<!-- Backdrop cho mobile menu -->
	<div id="navBackdrop" class="nav-backdrop" hidden></div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
	const btn = document.getElementById('navToggle');
	const nav = document.getElementById('navbarNav');
	const backdrop = document.getElementById('navBackdrop');

	if (!btn || !nav || !backdrop) return;

	function openMenu(){
		nav.classList.add('is-open');
		btn.classList.add('active');
		backdrop.hidden = false;
		document.body.classList.add('no-scroll');
		btn.setAttribute('aria-expanded','true');
	}
	function closeMenu(){
		nav.classList.remove('is-open');
		btn.classList.remove('active');
		backdrop.hidden = true;
		document.body.classList.remove('no-scroll');
		btn.setAttribute('aria-expanded','false');
	}
	function toggleMenu(){ nav.classList.contains('is-open') ? closeMenu() : openMenu(); }

	btn.addEventListener('click', (e) => { e.stopPropagation(); toggleMenu(); });
	nav.addEventListener('click', (e) => { if (e.target.closest('a.nav-link')) closeMenu(); });
	backdrop.addEventListener('click', closeMenu);
	document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeMenu(); });
	window.addEventListener('resize', () => { if (window.innerWidth >= 992) closeMenu(); });
});
</script>

<link rel="stylesheet" href="css/header.css">
