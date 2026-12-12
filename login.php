<?php
require_once 'functions.php';
if (logged_in()) redirect('dashboard.php');
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $email=trim($_POST['email']??''); $password=$_POST['password']??'';
    $stmt=$pdo->prepare('SELECT id,name,email,password,role FROM users WHERE email=? AND status="active"');
    $stmt->execute([$email]); $user=$stmt->fetch();
    if ($user && password_verify($password,$user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']=$user['id']; $_SESSION['name']=$user['name']; $_SESSION['email']=$user['email']; $_SESSION['role']=$user['role'];
        log_activity('Logged in'); redirect('dashboard.php');
    } else $error='Incorrect email or password.';
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login - MarketPro</title><link rel="stylesheet" href="assets/style.css"></head><body class="auth-bg"><form class="auth-card" method="post"><div class="logo">🛒 MarketPro</div><h1>Welcome back</h1><p>Sign in to your POS account</p><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Email</label><input type="email" name="email" required placeholder="you@example.com"><label>Password</label><input type="password" name="password" required placeholder="Your password"><button class="btn full">Login</button><div class="auth-links"><a href="forgot_password.php">Forgot password?</a><a href="register.php">Create account</a></div></form></body></html>