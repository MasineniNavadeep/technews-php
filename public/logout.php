<?php
require_once __DIR__.'/../app/config/bootstrap.php';
$_SESSION=[]; session_destroy(); header('Location: '.url()); exit;
