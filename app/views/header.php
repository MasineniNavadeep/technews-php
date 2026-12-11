<?php require_once APP_PATH . '/config/bootstrap.php'; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'TechNews') ?> | TECHNEWS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= e(url('assets/style.css')) ?>" rel="stylesheet">
</head><body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container"><a class="navbar-brand fw-bold" href="<?= e(url()) ?>">TECHNEWS</a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="nav"><div class="navbar-nav ms-auto">
<a class="nav-link" href="<?= e(url()) ?>">Home</a><a class="nav-link" href="<?= e(url('search.php')) ?>">Search</a>
<?php if (is_logged_in()): ?>
<a class="nav-link" href="<?= e(url('profile.php')) ?>">Profile</a>
<?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?><a class="nav-link" href="<?= e(url('admin/')) ?>">Admin</a><?php endif; ?>
<a class="nav-link" href="<?= e(url('logout.php')) ?>">Logout</a>
<?php else: ?><a class="nav-link" href="<?= e(url('login.php')) ?>">Login</a><a class="nav-link" href="<?= e(url('register.php')) ?>">Register</a><?php endif; ?>
</div></div></div></nav>
<main class="container py-4">
