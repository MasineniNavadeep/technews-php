<?php
require_once __DIR__ . '/../app/config/bootstrap.php';
$q = trim($_GET['q'] ?? ''); $items = [];
if ($q !== '') { $s=$pdo->prepare("SELECT id,title,category,content FROM news WHERE status='published' AND (title LIKE ? OR content LIKE ? OR category LIKE ?) ORDER BY created_at DESC"); $like='%'.$q.'%'; $s->execute([$like,$like,$like]); $items=$s->fetchAll(); }
$pageTitle='Search'; require APP_PATH.'/views/header.php'; ?>
<h1>Search articles</h1><form class="d-flex gap-2 mb-4"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Search news"><button class="btn btn-primary">Search</button></form>
<?php foreach($items as $item): ?><div class="border rounded p-3 mb-3"><span class="badge text-bg-primary"><?= e($item['category']) ?></span><h4><?= e($item['title']) ?></h4><p><?= e(mb_strimwidth(strip_tags($item['content']),0,180,'…')) ?></p><a href="<?= e(url('article.php?id='.(int)$item['id'])) ?>">Read article</a></div><?php endforeach; ?>
<?php if($q!=='' && !$items): ?><p>No matching articles found.</p><?php endif; ?>
<?php require APP_PATH.'/views/footer.php'; ?>
