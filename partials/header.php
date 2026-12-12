<?php require_once __DIR__.'/../functions.php'; ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title ?? 'Supermarket POS') ?></title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="layout"><aside class="sidebar"><a class="brand" href="dashboard.php">🛒 MarketPro</a>
<nav>
<a href="dashboard.php">▦ Dashboard</a><a href="pos.php">🛍 POS Checkout</a><a href="products.php">📦 Products</a><a href="categories.php">▤ Categories</a>
<a href="customers.php">👥 Customers</a><a href="suppliers.php">🚚 Suppliers</a><a href="sales.php">🧾 Sales & Receipts</a><a href="reports.php">📊 Reports</a>
<?php if(is_admin()): ?><a href="users.php">⚙ User Accounts</a><?php endif; ?>
<a href="logout.php">↪ Logout</a></nav></aside><main class="main"><header class="topbar"><div><strong><?= e($page_title ?? 'Dashboard') ?></strong><small>Supermarket management system</small></div><div><?= e($_SESSION['name'] ?? '') ?> · <?= e(ucfirst($_SESSION['role'] ?? '')) ?></div></header>
<?php show_flash(); ?>
