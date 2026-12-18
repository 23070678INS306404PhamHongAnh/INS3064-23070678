<h2>Inventory overview</h2>
<p class="notice"><?= e($stats['items']) ?> products · <?= e($stats['units']) ?> units · USD <?= e($stats['worth']) ?> in stock</p>
<div class="row"><h1>Products <small>(<?= e($total) ?>)</small></h1><a class="button" href="?route=products/create">Add product</a></div>
<form class="filter row" method="get">
<input type="hidden" name="route" value="products">
<input type="search" name="q" aria-label="Product name" placeholder="Search by name" value="<?= e($search) ?>">
<select name="category" aria-label="Category">
<option value="0">All categories</option>
<?php foreach ($categories as $c): ?>
<option value="<?= e($c['id']) ?>" <?= $category == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
<?php endforeach ?>
</select>
<button>Apply</button><a href="?route=products">Clear</a>
</form>
<?php if (!$products): ?><p>No matching products.</p><?php endif ?>
<section class="grid">
<?php foreach ($products as $p) require __DIR__ . '/card.php'; ?>
</section>
<?php
$link = fn($n) => '?' . http_build_query(['route'=>'products','q'=>$search,'category'=>$category,'page'=>$n]);
?>
<div class="pages actions">
<?php if ($page>1): ?><a href="<?= e($link($page-1)) ?>">Previous</a><?php endif ?>
<?php for ($i=1; $i<=$pages; $i++): ?>
<a href="<?= e($link($i)) ?>" <?= $page===$i ? 'aria-current="page"' : '' ?>><?= e($i) ?></a>
<?php endfor ?>
<?php if ($page<$pages): ?><a href="<?= e($link($page+1)) ?>">Next</a><?php endif ?>
</div>
