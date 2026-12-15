<?php
require_once 'config.php';
if(logged_in()) redirect('index.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$name=trim($_POST['full_name']??'');$email=trim($_POST['email']??'');$pw=$_POST['password']??'';
 if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pw)<8)$error='Enter a name, valid email and password of at least 8 characters.';
 else{try{$count=(int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();$role=$count===0?'admin':'farmer';$st=$pdo->prepare('INSERT INTO users(full_name,email,password,role) VALUES(?,?,?,?)');$st->execute([$name,$email,password_hash($pw,PASSWORD_DEFAULT),$role]);flash('Account created. Please sign in.');redirect('login.php');}catch(PDOException $e){$error='That email address is already registered.';}}
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Register | DairyManager</title><link rel="stylesheet" href="assets/style.css"></head><body class="auth-page"><div class="auth-card"><div style="font-size:34px">🐄</div><h1>Create account</h1><p class="muted">The first registered account becomes the administrator.</p><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><div class="field"><label>Full name</label><input name="full_name" required></div><div class="field"><label>Email address</label><input type="email" name="email" required></div><div class="field"><label>Password (minimum 8 characters)</label><input type="password" name="password" minlength="8" required></div><button class="btn">Create account</button></form><p class="muted">Already registered? <a href="login.php">Sign in</a></p></div></body></html>
