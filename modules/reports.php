<?php
require_once __DIR__.'/../config.php'; require_login();
$pageTitle='Farm reports';
$from=$_GET['from']??date('Y-m-01');$to=$_GET['to']??date('Y-m-d');
$st=$pdo->prepare("SELECT COALESCE(SUM(litres),0) FROM milk_records WHERE record_date BETWEEN ? AND ?");$st->execute([$from,$to]);$milk=$st->fetchColumn();
$st=$pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM finances WHERE type='Income' AND transaction_date BETWEEN ? AND ?");$st->execute([$from,$to]);$income=$st->fetchColumn();
$st=$pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM finances WHERE type='Expense' AND transaction_date BETWEEN ? AND ?");$st->execute([$from,$to]);$expense=$st->fetchColumn();
$st=$pdo->prepare("SELECT record_date,SUM(litres) litres FROM milk_records WHERE record_date BETWEEN ? AND ? GROUP BY record_date ORDER BY record_date DESC");$st->execute([$from,$to]);$days=$st->fetchAll();
require __DIR__.'/../includes/header.php';
?>
<div class="form-card"><form method="get" class="form-grid"><div class="field"><label>From</label><input type="date" name="from" value="<?=e($from)?>"></div><div class="field"><label>To</label><input type="date" name="to" value="<?=e($to)?>"></div><div class="form-actions field full"><button class="btn">Generate report</button><button type="button" class="btn secondary" onclick="window.print()">Print report</button></div></form></div>
<div class="grid" style="margin-top:18px"><div class="stat"><div class="stat-label">Milk produced</div><div class="stat-value"><?=number_format((float)$milk,2)?> L</div></div><div class="stat"><div class="stat-label">Income</div><div class="stat-value"><?=number_format((float)$income,2)?></div></div><div class="stat"><div class="stat-label">Expenses</div><div class="stat-value"><?=number_format((float)$expense,2)?></div></div><div class="stat"><div class="stat-label">Net balance</div><div class="stat-value"><?=number_format((float)$income-(float)$expense,2)?></div></div></div>
<div class="section-head"><h2>Daily milk production</h2></div><div class="table-wrap"><table><thead><tr><th>Date</th><th>Total litres</th></tr></thead><tbody><?php if(!$days):?><tr><td colspan="2" class="empty">No production in this date range.</td></tr><?php endif;?><?php foreach($days as $d):?><tr><td><?=e($d['record_date'])?></td><td><?=e($d['litres'])?> L</td></tr><?php endforeach;?></tbody></table></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
