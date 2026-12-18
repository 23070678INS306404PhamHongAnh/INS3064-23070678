<article>
<?php if ($p['image']): ?><img src="?route=image&amp;id=<?= e($p['id']) ?>" alt="<?= e($p['name']) ?>"><?php endif ?>
<small><?= e($p['category'] ?? 'Uncategorized') ?></small>
<h2><a href="?route=products/show&amp;id=<?= e($p['id']) ?>"><?= e($p['name']) ?></a></h2>
<strong>USD <?= e($p['price']) ?></strong>
<?php if ($template === 'products/show'): ?><p><?= e($p['description']) ?></p><?php endif ?>
<div class="actions">
<a href="?route=products/edit&amp;id=<?= e($p['id']) ?>">Edit</a>
<form method="post" action="?route=products/delete&amp;id=<?= e($p['id']) ?>">
<input type="hidden" name="csrf" value="<?= e(Csrf::token()) ?>">
<button class="danger">Delete</button>
</form>
</div>
</article>
