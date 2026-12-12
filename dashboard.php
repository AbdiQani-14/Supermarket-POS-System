<?php
require_once 'auth.php';
$page_title='Dashboard';
$products=(int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$customers=(int)$pdo->query('SELECT COUNT(*) FROM customers')->fetchColumn();
$sales=(float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM sales WHERE DATE(created_at)=CURDATE()")->fetchColumn();
$orders=(int)$pdo->query("SELECT COUNT(*) FROM sales WHERE DATE(created_at)=CURDATE()")->fetchColumn();
$low=(int)$pdo->query('SELECT COUNT(*) FROM products WHERE quantity<=low_stock_level')->fetchColumn();
$recent=$pdo->query('SELECT s.id,s.total,s.created_at,u.name cashier FROM sales s LEFT JOIN users u ON u.id=s.user_id ORDER BY s.id DESC LIMIT 7')->fetchAll();
require 'partials/header.php'; ?>
<div class="welcome"><div><h1>Good day, <?=e($_SESSION['name'])?> 👋</h1><p>Here is what is happening in your store today.</p></div><a class="btn" href="pos.php">＋ New Sale</a></div>
<div class="stats"><div class="stat"><span>Today's Revenue</span><strong><?=money($sales)?></strong></div><div class="stat"><span>Today's Orders</span><strong><?=$orders?></strong></div><div class="stat"><span>Total Products</span><strong><?=$products?></strong></div><div class="stat"><span>Total Customers</span><strong><?=$customers?></strong></div><div class="stat warning"><span>Low Stock Products</span><strong><?=$low?></strong></div></div>
<section class="panel"><div class="panel-head"><h2>Recent sales</h2><a href="sales.php">View all</a></div><div class="table-wrap"><table><tr><th>Sale #</th><th>Cashier</th><th>Date</th><th>Total</th><th></th></tr><?php foreach($recent as $r): ?><tr><td>#<?=$r['id']?></td><td><?=e($r['cashier']??'—')?></td><td><?=e($r['created_at'])?></td><td><?=money($r['total'])?></td><td><a href="receipt.php?id=<?=$r['id']?>">Receipt</a></td></tr><?php endforeach; ?></table></div></section>
<?php require 'partials/footer.php'; ?>