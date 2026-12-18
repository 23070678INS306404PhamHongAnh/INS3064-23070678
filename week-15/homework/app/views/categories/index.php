<div class="row"><h1>Categories</h1><a class="button" href="?route=categories/create">Add category</a></div>
<p>Deleting a category keeps its products and marks them as uncategorized.</p>
<section class="grid">
<?php foreach ($categories as $c): ?>
<article>
<h2><?= e($c['name']) ?></h2>
<p><?= e($c['description']) ?></p>
<div class="actions">
<a href="?route=categories/edit&amp;id=<?= e($c['id']) ?>">Edit</a>
<form method="post" action="?route=categories/delete&amp;id=<?= e($c['id']) ?>">
<input type="hidden" name="csrf" value="<?= e(Csrf::token()) ?>">
<button class="danger">Delete</button>
</form>
</div>
</article>
<?php endforeach ?>
</section>
