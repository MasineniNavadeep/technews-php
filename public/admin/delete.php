<?php
require_once __DIR__.'/../../app/config/bootstrap.php';require_admin();if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit('Method not allowed');}verify_csrf();$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);if($id){$s=$pdo->prepare("DELETE FROM news WHERE id=?");$s->execute([$id]);}header('Location: index.php');exit;
