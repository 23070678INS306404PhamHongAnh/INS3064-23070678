<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Paper &amp; Pen | Inventory</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header><nav>
<strong>PAPER &amp; PEN</strong>
<a href="?route=products">Products</a>
<a href="?route=categories">Categories</a>
</nav></header>
<main>
<?php if ($flash): ?><p class="notice" role="status"><?= e($flash) ?></p><?php endif ?>
<?php if (!empty($error)): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif ?>
<?php require __DIR__ . '/' . $template . '.php'; ?>
</main>
</body>
</html>
