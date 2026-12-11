<?php
require_once __DIR__.'/../app/config/bootstrap.php'; $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$email=trim($_POST['email']??'');$pass=$_POST['password']??'';$s=$pdo->prepare("SELECT id,first_name,last_name,email,password,role FROM users WHERE email=?");$s->execute([$email]);$u=$s->fetch();
if($u && password_verify($pass,$u['password'])){session_regenerate_id(true);unset($u['password']);$_SESSION['user']=$u;header('Location: '.url());exit;} $error='Email or password is incorrect.';}
$pageTitle='Login';require APP_PATH.'/views/header.php'; ?>
<h1>Login</h1><?php if(isset($_GET['registered'])):?><div class="alert alert-success">Registration successful. Please log in.</div><?php endif;?><?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?>
<form method="post" class="form-card"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><label class="form-label">Email</label><input class="form-control mb-3" type="email" name="email" required><label class="form-label">Password</label><input class="form-control mb-3" type="password" name="password" required><button class="btn btn-primary">Login</button></form>
<?php require APP_PATH.'/views/footer.php'; ?>
