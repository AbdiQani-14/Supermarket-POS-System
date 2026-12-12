<?php
require_once 'functions.php';
if(logged_in()) redirect('dashboard.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $password=$_POST['password']??''; $confirm=$_POST['confirm']??'';
 if($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL)) $error='Enter a valid name and email.';
 elseif(strlen($password)<8) $error='Password must contain at least 8 characters.';
 elseif($password!==$confirm) $error='Passwords do not match.';
 else {
  $count=(int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
  $role=$count===0?'admin':'cashier';
  try{$stmt=$pdo->prepare('INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)');$stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$role]);flash('Account created. Please sign in.');redirect('login.php');}
  catch(PDOException $e){$error='That email address is already registered.';}
 }
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Register - MarketPro</title><link rel="stylesheet" href="assets/style.css"></head><body class="auth-bg"><form class="auth-card" method="post"><div class="logo">🛒 MarketPro</div><h1>Create account</h1><p>The first account becomes administrator. Later accounts are cashiers.</p><?php if($error): ?><div class="alert error"><?=e($error)?></div><?php endif; ?><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Full name</label><input name="name" required><label>Email</label><input type="email" name="email" required><label>Password (8+ characters)</label><input type="password" name="password" minlength="8" required><label>Confirm password</label><input type="password" name="confirm" minlength="8" required><button class="btn full">Register</button><div class="auth-links"><a href="login.php">Back to login</a></div></form></body></html>