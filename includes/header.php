<?php
require_once __DIR__ . '/../config.php';
require_login();
$pageTitle = $pageTitle ?? 'Dashboard';
$flashMessage = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | Dairy Farm System</title>
<link rel="stylesheet" href="<?= e(app_url('assets/style.css')) ?>">
</head>
<body>
<div class="app">
<aside class="sidebar">
  <a class="brand" href="<?= e(app_url('index.php')) ?>"><span class="brand-icon">🐄</span><span>Dairy<span class="brand-light">Manager</span></span></a>
  <div class="nav-label">MAIN MENU</div>
  <nav>
    <a href="<?= e(app_url('index.php')) ?>">▦ <span>Dashboard</span></a>
    <a href="<?= e(app_url('modules/animals.php')) ?>">🐄 <span>Animals</span></a>
    <a href="<?= e(app_url('modules/milk.php')) ?>">🥛 <span>Milk production</span></a>
    <a href="<?= e(app_url('modules/health.php')) ?>">✚ <span>Health & vaccination</span></a>
    <a href="<?= e(app_url('modules/breeding.php')) ?>">♡ <span>Breeding</span></a>
    <a href="<?= e(app_url('modules/calving.php')) ?>">♧ <span>Calving</span></a>
    <a href="<?= e(app_url('modules/feeding.php')) ?>">🌿 <span>Feeding</span></a>
    <a href="<?= e(app_url('modules/finances.php')) ?>">▤ <span>Finances</span></a>
    <a href="<?= e(app_url('modules/reports.php')) ?>">▥ <span>Reports</span></a>
    <?php if (($_SESSION['role'] ?? '') === 'admin'): ?><a href="<?= e(app_url('modules/users.php')) ?>">♙ <span>Users</span></a><?php endif; ?>
  </nav>
  <div class="sidebar-bottom"><div class="user-mini"><div class="avatar"><?= e(strtoupper(substr($_SESSION['full_name'] ?? 'U',0,1))) ?></div><div><strong><?= e($_SESSION['full_name'] ?? 'User') ?></strong><small><?= e(ucfirst($_SESSION['role'] ?? 'farmer')) ?></small></div></div><a class="logout" href="<?= e(app_url('logout.php')) ?>">↪ Sign out</a></div>
</aside>
<main class="main">
<header class="topbar"><div><div class="eyebrow">DAIRY FARM MANAGEMENT</div><h1><?= e($pageTitle) ?></h1></div><div class="top-user">Welcome, <strong><?= e($_SESSION['full_name'] ?? '') ?></strong></div></header>
<?php if ($flashMessage): ?><div class="alert <?= e($flashMessage['type']) ?>"><?= e($flashMessage['message']) ?></div><?php endif; ?>
