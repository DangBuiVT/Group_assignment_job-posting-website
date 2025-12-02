<?php
// Có thể không cần auth; giữ footer gọn nhẹ
$year = date('Y');

// Nếu bạn muốn đổi thư mục asset, sửa biến này 1 chỗ:
$ASSET_BASE = '/assets'; // ví dụ: '/Group_assignment/public/assets' nếu bạn deploy kiểu đó
?>
<footer class="site-footer" role="contentinfo">
	<div class="footer-inner">
		<div class="contacts">
			<a class="logo-and-name" href="/" aria-label="Maiko Job Site">
				<span class="hugeicons--job-search" aria-hidden="true"></span>
				<span class="site-name">Maiko Job Site</span>
			</a>

			<div class="icons-contact" aria-label="Social links">
				<a href="https://facebook.com" target="_blank" rel="noopener" aria-label="Facebook">
					<img src="<?= $ASSET_BASE ?>/facebook.png" alt="Facebook">
				</a>
				<a href="https://www.tiktok.com" target="_blank" rel="noopener" aria-label="TikTok">
					<img src="<?= $ASSET_BASE ?>/tiktok.png" alt="TikTok">
				</a>
				<a href="mailto:contact@maiko.jobs" aria-label="Email">
					<img src="<?= $ASSET_BASE ?>/gmail.png" alt="Email">
				</a>
				<a href="https://www.linkedin.com" target="_blank" rel="noopener" aria-label="LinkedIn">
					<img src="<?= $ASSET_BASE ?>/linkedin.png" alt="LinkedIn">
				</a>
			</div>
		</div>

		<div class="credit-links">
			<div class="copyright">© <?= $year ?> Maiko Job Site</div>
			<nav class="policy-term" aria-label="Legal links">
				<a href="/privacy">Privacy Policy</a>
				<a href="/terms">Terms &amp; Conditions</a>
			</nav>
		</div>
	</div>
</footer>

<link rel="stylesheet" href="css/footer.css">
