<?php
require_once __DIR__ . '/../app/config/bootstrap.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare("SELECT * FROM news WHERE id=? AND status='published'");
$stmt->execute([$id ?: 0]); $article = $stmt->fetch();
if (!$article) { http_response_code(404); exit('Article not found.'); }
$pageTitle = $article['title']; require APP_PATH . '/views/header.php';
?>
<article class="mx-auto article"><span class="badge text-bg-primary"><?= e($article['category']) ?></span><h1 class="mt-3"><?= e($article['title']) ?></h1><p class="text-muted">By <?= e($article['author']) ?> · <?= e($article['created_at']) ?></p>
<?php if (!empty($article['image']) && is_file(__DIR__.'/uploads/'.basename($article['image']))): ?><img class="img-fluid rounded mb-4" src="<?= e(url('uploads/'.basename($article['image']))) ?>" alt="<?= e($article['title']) ?>"><?php endif; ?>
<div class="article-content"><?= nl2br(e($article['content'])) ?></div><a class="btn btn-outline-primary mt-4" href="<?= e(url()) ?>">Back to home</a></article>
<?php require APP_PATH . '/views/footer.php'; ?>
