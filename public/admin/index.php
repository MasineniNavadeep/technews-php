<?php
require_once __DIR__.'/../../app/config/bootstrap.php';require_admin();
$stmt=$pdo->query("SELECT id,title,category,status,created_at FROM news ORDER BY created_at DESC");$items=$stmt->fetchAll();
$pageTitle='Manage News';require APP_PATH.'/views/header.php';?>
<div class="d-flex justify-content-between align-items-center mb-3"><h1>Manage News</h1><a class="btn btn-primary" href="create.php">Add article</a></div>
<?php if(!$items):?><div class="alert alert-info">No articles created yet.</div><?php else:?><div class="table-responsive"><table class="table table-striped bg-white"><thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Created</th><th>Actions</th></tr></thead><tbody>
<?php foreach($items as $item):?><tr><td><?=e($item['title'])?></td><td><?=e($item['category'])?></td><td><?=e($item['status'])?></td><td><?=e($item['created_at'])?></td><td><a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?=(int)$item['id']?>">Edit</a> <form class="d-inline" method="post" action="delete.php" onsubmit="return confirm('Delete this article?')"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="id" value="<?=(int)$item['id']?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr><?php endforeach;?>
</tbody></table></div><?php endif;?><?php require APP_PATH.'/views/footer.php';?>
