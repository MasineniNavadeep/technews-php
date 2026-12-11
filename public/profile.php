<?php
require_once __DIR__.'/../app/config/bootstrap.php';require_login();$pageTitle='Profile';require APP_PATH.'/views/header.php';?>
<h1>My Profile</h1><div class="card p-4"><p><strong>Name:</strong> <?=e($_SESSION['user']['first_name'].' '.$_SESSION['user']['last_name'])?></p><p><strong>Email:</strong> <?=e($_SESSION['user']['email'])?></p><p><strong>Role:</strong> <?=e($_SESSION['user']['role'])?></p></div>
<?php require APP_PATH.'/views/footer.php';?>
