<?php
require_once __DIR__ . '/../config.php';
require_login();
verify_csrf();
$pageTitle = 'Animal management';
$table = 'animals';
$fields = [['tag_number', 'Tag number', 'text', true], ['name', 'Animal name', 'text', true], ['breed', 'Breed', 'text', false], ['gender', 'Gender', 'select:Female|Male', true], ['date_of_birth', 'Date of birth', 'date', false], ['date_acquired', 'Date acquired', 'date', false], ['status', 'Status', 'select:Active|Sold|Deceased', true], ['notes', 'Notes', 'textarea', false]];
$columns = ['tag_number', 'name', 'breed', 'gender', 'status'];
$errors = [];
function animal_options(PDO $pdo): array { return $pdo->query("SELECT id,tag_number,name FROM animals ORDER BY tag_number")->fetchAll(); }
if (isset($_GET['delete'])) {
    $st=$pdo->prepare("DELETE FROM {$table} WHERE id=?"); $st->execute([(int)$_GET['delete']]);
    flash('Record deleted.'); redirect(basename(__FILE__));
}
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $data=[];
    foreach($fields as $f) {
        [$key,$label,$type,$required]=$f;
        $value=trim((string)($_POST[$key]??''));
        if($required && $value==='') $errors[]=$label.' is required.';
        if($type==='number' && $value!=='' && (!is_numeric($value)|| (float)$value<0)) $errors[]=$label.' must be a valid non-negative number.';
        $data[$key]=$value===''?null:$value;
    }
    if(!$errors) {
        $id=(int)($_POST['id']??0);
        if($id>0) {
            $sets=implode(',',array_map(fn($k)=>"$k=?",array_keys($data)));
            $st=$pdo->prepare("UPDATE {$table} SET {$sets} WHERE id=?");
            $st->execute([...array_values($data),$id]); flash('Record updated.');
        } else {
            $keys=array_keys($data);$sql="INSERT INTO {$table} (".implode(',',$keys).") VALUES (".implode(',',array_fill(0,count($keys),'?')).")";
            $st=$pdo->prepare($sql);$st->execute(array_values($data));flash('Record added successfully.');
        }
        redirect(basename(__FILE__));
    }
}
$edit=null;
if(isset($_GET['edit'])){$st=$pdo->prepare("SELECT * FROM {$table} WHERE id=?");$st->execute([(int)$_GET['edit']]);$edit=$st->fetch();}
$animals=animal_options($pdo);
$selectSql = "SELECT t.*";
if(in_array('animal_label',$columns,true)) $selectSql .= ", CONCAT(a.tag_number, ' - ', a.name) AS animal_label";
$selectSql .= " FROM {$table} t";
if(in_array('animal_label',$columns,true)) $selectSql .= " LEFT JOIN animals a ON a.id=t.animal_id";
$selectSql .= " ORDER BY t.id DESC";
$rows=$pdo->query($selectSql)->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="section-head"><h2><?= e($pageTitle) ?></h2><span class="muted"><?= count($rows) ?> records</span></div>
<div class="form-card">
<h3><?= $edit?'Edit record':'Add new record' ?></h3>
<?php foreach($errors as $err): ?><div class="alert error"><?= e($err) ?></div><?php endforeach; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="id" value="<?=e($edit['id']??'')?>">
<div class="form-grid">
<?php foreach($fields as [$key,$label,$type,$required]): $value=$_POST[$key]??($edit[$key]??''); ?>
<div class="field <?= $type==='textarea'?'full':'' ?>"><label><?=e($label)?><?= $required?' *':'' ?></label>
<?php if(str_starts_with($type,'select:')): $opts=explode('|',substr($type,7)); ?>
<select name="<?=e($key)?>" <?= $required?'required':'' ?>><option value="">Choose...</option><?php foreach($opts as $opt): ?><option value="<?=e($opt)?>" <?=((string)$value===$opt?'selected':'')?>><?=e($opt)?></option><?php endforeach; ?></select>
<?php elseif($type==='animal'||$type==='animal_optional'): ?>
<select name="<?=e($key)?>" <?= $required?'required':'' ?>><option value=""> <?= $type==='animal_optional'?'All animals / farm-wide':'Choose animal' ?> </option><?php foreach($animals as $a): ?><option value="<?=e($a['id'])?>" <?=((string)$value===(string)$a['id']?'selected':'')?>><?=e($a['tag_number'].' - '.$a['name'])?></option><?php endforeach; ?></select>
<?php elseif($type==='textarea'): ?><textarea name="<?=e($key)?>"><?=e($value)?></textarea>
<?php else: ?><input type="<?=e($type==='number'?'number':$type)?>" name="<?=e($key)?>" value="<?=e($value)?>" <?= $type==='number'?'step="0.01" min="0"':'' ?> <?= $required?'required':'' ?>><?php endif; ?>
</div><?php endforeach; ?>
</div><div class="form-actions"><button class="btn"><?= $edit?'Save changes':'Add record' ?></button><?php if($edit): ?><a class="btn secondary" href="<?=e(basename(__FILE__))?>">Cancel</a><?php endif; ?></div></form></div>
<div class="section-head"><h2>Saved records</h2></div>
<div class="table-wrap"><table><thead><tr><?php foreach($columns as $col): ?><th><?=e(ucwords(str_replace('_',' ',$col)))?></th><?php endforeach; ?><th>Actions</th></tr></thead><tbody>
<?php if(!$rows): ?><tr><td colspan="<?=count($columns)+1?>" class="empty">No records found. Add your first record above.</td></tr><?php endif; ?>
<?php foreach($rows as $row): ?><tr><?php foreach($columns as $col): ?><td><?=e($row[$col]??'—')?></td><?php endforeach; ?><td><a href="?edit=<?=e($row['id'])?>">Edit</a> · <a data-confirm="Delete this record?" href="?delete=<?=e($row['id'])?>">Delete</a></td></tr><?php endforeach; ?>
</tbody></table></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
