<!DOCTYPE html>
<html lang="vi">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">

		<title><?= htmlspecialchars($pageTitle) ?></title>
		<meta name="description" content="<?= htmlspecialchars($pageDesc) ?>">
		<link rel="canonical" href="<?= htmlspecialchars($canonical) ?>">

		<!-- Open Graph -->
		<meta property="og:type" content="website">
		<meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
		<meta property="og:description" content="<?= htmlspecialchars($pageDesc) ?>">
		<meta property="og:url" content="<?= htmlspecialchars($canonical) ?>">
		<meta property="og:image" content="<?= htmlspecialchars($ogImage) ?>">

		<!-- Twitter -->
		<meta name="twitter:card" content="summary_large_image">
		<meta name="twitter:title" content="<?= htmlspecialchars($pageTitle) ?>">
		<meta name="twitter:description" content="<?= htmlspecialchars($pageDesc) ?>">
		<meta name="twitter:image" content="<?= htmlspecialchars($ogImage) ?>">

		<link rel="stylesheet" href="css/style.css">
		<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
		<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" rel="stylesheet">
		<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
		<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
	</head>
	<body>
		<?php require __DIR__ . '/components/header.php'; ?>
		<div class="d-flex flex-column" style="flex: 1 0 auto;">
			<?php require $view_file ?>
		</div>
		<?php require __DIR__ . '/components/footer.php'; ?>
	</body>
</html>
