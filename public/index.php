<?php
require_once __DIR__ . '/../app/config/bootstrap.php';
$pageTitle = 'Latest News';
$stmt = $pdo->query("SELECT id,title,content,category,image,author,created_at FROM news WHERE status='published' ORDER BY created_at DESC");
$articles = $stmt->fetchAll();
require APP_PATH . '/views/header.php';
?>
<section class="hero mb-4"><h1 class="display-5 fw-bold">Technology, science and ideas.</h1><p class="lead mb-0">Read the latest stories from TECHNEWS.</p></section>
<div class="d-flex justify-content-between align-items-center mb-3"><h2>Latest News</h2><a class="btn btn-outline-primary" href="<?= e(url('search.php')) ?>">Search articles</a></div>
<?php if (!$articles): ?><div class="alert alert-info">No published articles yet. An administrator can add the first article from Manage News.</div><?php else: ?>
<div class="row g-4"><?php foreach ($articles as $article): ?><div class="col-md-6 col-lg-4"><div class="card news-card shadow-sm h-100">
<?php if (!empty($article['image']) && is_file(__DIR__ . '/uploads/' . basename($article['image']))): ?><img src="<?= e(url('uploads/' . basename($article['image']))) ?>" class="card-img-top" alt="<?= e($article['title']) ?>"><?php endif; ?>
<div class="card-body d-flex flex-column"><span class="badge text-bg-primary align-self-start"><?= e($article['category']) ?></span><h5 class="card-title mt-2"><?= e($article['title']) ?></h5><p class="text-muted small">By <?= e($article['author']) ?> · <?= e($article['created_at']) ?></p><p class="card-text"><?= e(mb_strimwidth(strip_tags($article['content']),0,130,'…')) ?></p><a href="<?= e(url('article.php?id='.(int)$article['id'])) ?>" class="btn btn-primary mt-auto">Read article</a></div>
</div></div><?php endforeach; ?></div><?php endif; ?>
<?php require APP_PATH . '/views/footer.php'; ?>
