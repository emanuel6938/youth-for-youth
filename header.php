<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? SITE_NAME;
$base = BASE_URL;
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Youth For Youth empowers young people through skills, leadership, entrepreneurship and community action.">
<title><?= e($pageTitle) ?> | Youth For Youth</title>
<link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
</head><body>
<header class="site-header"><div class="container nav-wrap">
<a class="brand" href="<?= $base ?>/index.php"><span class="brand-mark">Y4Y</span><span>Youth For Youth</span></a>
<button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>
<nav class="main-nav">
<a href="<?= $base ?>/index.php">Home</a><a href="<?= $base ?>/about.php">About</a><a href="<?= $base ?>/programs.php">Programs</a><a href="<?= $base ?>/contact.php">Contact</a>
<a class="nav-cta" href="<?= $base ?>/register.php">Join Us</a>
<?php if (is_admin()): ?><a href="<?= $base ?>/admin/dashboard.php">Dashboard</a><a href="<?= $base ?>/logout.php">Logout</a><?php else: ?><a href="<?= $base ?>/login.php">Admin</a><?php endif; ?>
</nav></div></header>
<?php if ($f = get_flash()): ?><div class="container"><div class="notice <?= e($f['type']) ?>"><?= e($f['message']) ?></div></div><?php endif; ?>
