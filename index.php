<?php
require_once 'config.php'; require_login();
$pageTitle='Dashboard';
$animals=(int)$pdo->query("SELECT COUNT(*) FROM animals WHERE status='Active'")->fetchColumn();
$todayMilk=(float)$pdo->query("SELECT COALESCE(SUM(litres),0) FROM milk_records WHERE record_date=CURDATE()")->fetchColumn();
$income=(float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM finances WHERE type='Income'")->fetchColumn();
$expenses=(float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM finances WHERE type='Expense'")->fetchColumn();
$recent=$pdo->query("SELECT m.record_date,m.session,m.litres,a.tag_number,a.name FROM milk_records m JOIN animals a ON a.id=m.animal_id ORDER BY m.record_date DESC,m.id DESC LIMIT 6")->fetchAll();
require 'includes/header.php';
?>
<div class="grid">
 <div class="stat"><div class="stat-label">Active animals</div><div class="stat-value"><?= $animals ?></div><div class="stat-note">Registered livestock</div></div>
 <div class="stat"><div class="stat-label">Milk collected today</div><div class="stat-value"><?= number_format($todayMilk,1) ?> <small style="font-size:13px">L</small></div><div class="stat-note">All recorded sessions</div></div>
 <div class="stat"><div class="stat-label">Total income</div><div class="stat-value"><?= number_format($income,2) ?></div><div class="stat-note">All-time income records</div></div>
 <div class="stat"><div class="stat-label">Total expenses</div><div class="stat-value"><?= number_format($expenses,2) ?></div><div class="stat-note">All-time expense records</div></div>
</div>
<div class="section-head"><h2>Recent milk production</h2><a class="btn" href="<?= e(app_url('modules/milk.php')) ?>">+ Record milk</a></div>
<div class="table-wrap"><table><thead><tr><th>Date</th><th>Animal</th><th>Session</th><th>Quantity</th></tr></thead><tbody>
<?php if(!$recent): ?><tr><td colspan="4" class="empty">No milk records yet. Add your first production record.</td></tr><?php endif; ?>
<?php foreach($recent as $r): ?><tr><td><?= e($r['record_date']) ?></td><td><?= e($r['tag_number'].' - '.$r['name']) ?></td><td><?= e($r['session']) ?></td><td><?= e($r['litres']) ?> L</td></tr><?php endforeach; ?>
</tbody></table></div>
<div class="section-head"><h2>Quick access</h2></div><div class="grid">
<a class="panel" href="<?= e(app_url('modules/animals.php')) ?>" style="text-decoration:none;color:inherit"><strong>🐄 Animal records</strong><p class="muted">Register and update livestock information.</p></a>
<a class="panel" href="<?= e(app_url('modules/health.php')) ?>" style="text-decoration:none;color:inherit"><strong>✚ Health records</strong><p class="muted">Track treatments and vaccination dates.</p></a>
<a class="panel" href="<?= e(app_url('modules/finances.php')) ?>" style="text-decoration:none;color:inherit"><strong>▤ Farm finances</strong><p class="muted">Record income and operational expenses.</p></a>
<a class="panel" href="<?= e(app_url('modules/reports.php')) ?>" style="text-decoration:none;color:inherit"><strong>▥ Farm reports</strong><p class="muted">Review production and financial summaries.</p></a>
</div>
<?php require 'includes/footer.php'; ?>
