<?php
require_once 'config.php';
if(logged_in()) redirect('index.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){ verify_csrf(); $email=trim($_POST['email']??''); $pass=$_POST['password']??'';
 $s=$pdo->prepare('SELECT * FROM users WHERE email=?');$s->execute([$email]);$u=$s->fetch();
 if($u && password_verify($pass,$u['password'])){session_regenerate_id(true);$_SESSION['user_id']=$u['id'];$_SESSION['full_name']=$u['full_name'];$_SESSION['role']=$u['role'];redirect('index.php');}
 $error='Invalid email or password.';
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login | DairyManager</title><link rel="stylesheet" href="assets/style.css"></head><body class="auth-page"><div class="auth-card"><div style="font-size:34px">🐄</div><h1>DairyManager</h1><p class="muted">Sign in to manage your dairy farm.</p><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><div class="field"><label>Email address</label><input type="email" name="email" required></div><div class="field"><label>Password</label><input type="password" name="password" required></div><button class="btn">Sign in</button></form><p class="muted">New here? <a href="register.php">Create an account</a></p></div></body></html>
