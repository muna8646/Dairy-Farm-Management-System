<?php
require_once __DIR__.'/../config.php';require_login();
if(($_SESSION['role']??'')!=='admin'){http_response_code(403);exit('Administrator access required.');}
verify_csrf();$pageTitle='User management';
if($_SERVER['REQUEST_METHOD']==='POST'){ $id=(int)($_POST['id']??0);$role=$_POST['role']??'farmer';if($id!== (int)$_SESSION['user_id'] && in_array($role,['admin','farmer'],true)){$s=$pdo->prepare('UPDATE users SET role=? WHERE id=?');$s->execute([$role,$id]);flash('User role updated.');}redirect('users.php');}
$users=$pdo->query('SELECT id,full_name,email,role,created_at FROM users ORDER BY created_at DESC')->fetchAll();
require __DIR__.'/../includes/header.php';?>
<div class="section-head"><h2>Registered users</h2></div><div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Joined</th><th>Update role</th></tr></thead><tbody><?php foreach($users as $u):?><tr><td><?=e($u['full_name'])?></td><td><?=e($u['email'])?></td><td><span class="badge"><?=e($u['role'])?></span></td><td><?=e($u['created_at'])?></td><td><?php if((int)$u['id']!==(int)$_SESSION['user_id']):?><form method="post" style="display:flex;gap:6px"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="id" value="<?=e($u['id'])?>"><select name="role"><option value="farmer" <?=$u['role']==='farmer'?'selected':''?>>Farmer</option><option value="admin" <?=$u['role']==='admin'?'selected':''?>>Admin</option></select><button class="btn secondary">Save</button></form><?php else:?>Current user<?php endif;?></td></tr><?php endforeach;?></tbody></table></div>
<?php require __DIR__.'/../includes/footer.php';?>
