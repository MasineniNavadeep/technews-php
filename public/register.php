<?php
require_once __DIR__.'/../app/config/bootstrap.php';
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){ verify_csrf(); $first=trim($_POST['first_name']??''); $last=trim($_POST['last_name']??''); $email=filter_var(trim($_POST['email']??''),FILTER_VALIDATE_EMAIL); $pass=$_POST['password']??'';
if($first===''||$last===''||!$email||strlen($pass)<8) $errors[]='Enter your name, a valid email, and a password of at least 8 characters.';
if(!$errors){ try{$s=$pdo->prepare("INSERT INTO users(first_name,last_name,email,password) VALUES(?,?,?,?)");$s->execute([$first,$last,$email,password_hash($pass,PASSWORD_DEFAULT)]);header('Location: '.url('login.php?registered=1'));exit;}catch(PDOException $e){$errors[]='That email may already be registered.';}}}
$pageTitle='Register';require APP_PATH.'/views/header.php'; ?>
<h1>Create account</h1><?php foreach($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
<form method="post" class="form-card"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label class="form-label">First name</label><input class="form-control mb-3" name="first_name" required><label class="form-label">Last name</label><input class="form-control mb-3" name="last_name" required><label class="form-label">Email</label><input class="form-control mb-3" type="email" name="email" required><label class="form-label">Password (minimum 8 characters)</label><input class="form-control mb-3" type="password" name="password" minlength="8" required><button class="btn btn-primary">Register</button></form>
<?php require APP_PATH.'/views/footer.php'; ?>
