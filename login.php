<?php
require_once __DIR__.'/config/config.php'; require_once __DIR__.'/config/database.php'; require_once __DIR__.'/includes/functions.php';
if (is_admin()) { header('Location: admin/dashboard.php'); exit; }
$pageTitle='Administrator Login'; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') { verify_csrf(); $email=trim($_POST['email']??''); $password=$_POST['password']??'';
    $stmt=$pdo->prepare('SELECT id,name,email,password_hash FROM admins WHERE email=? LIMIT 1'); $stmt->execute([$email]); $admin=$stmt->fetch();
    if ($admin && password_verify($password,$admin['password_hash'])) { session_regenerate_id(true); $_SESSION['admin_id']=$admin['id']; $_SESSION['admin_name']=$admin['name']; header('Location: admin/dashboard.php'); exit; }
    $error='Invalid email or password.';
}
require __DIR__.'/includes/header.php'; ?>
<main class="page-hero"><div class="container narrow"><p class="eyebrow dark">Restricted Area</p><h1>Administrator login</h1><p class="lead">Sign in to manage Youth For Youth registrations.</p></div></main><section class="section"><div class="container form-wrap"><form method="post" class="form-card"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><?php if($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?><label>Email address<input type="email" name="email" required autocomplete="username"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="btn btn-gold" type="submit">Log In</button><p class="small-muted">Create your first administrator using setup_admin.php, then delete that setup file.</p></form></div></section><?php require __DIR__.'/includes/footer.php'; ?>
