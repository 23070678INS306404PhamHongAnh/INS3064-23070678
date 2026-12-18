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
<?php if (isset($_SESSION["user_id"])): ?>
<a href="?route=products">Products</a>
<a href="?route=categories">Categories</a>
<a href="?route=profile"><?= e($_SESSION['username']) ?> · Profile</a>
<form method="post" action="?route=logout">
<input type="hidden" name="csrf" value="<?= e(Csrf::token()) ?>">
<button>Log out</button></form>
<?php endif ?>
</nav></header>
<main>
<?php if ($flash): ?><p class="notice" role="status"><?= e($flash) ?></p><?php endif ?>
<?php if (!empty($error)): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif ?>
<?php require __DIR__ . '/' . $template . '.php'; ?>
</main>
<?php if ($template === 'products/index'): ?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="js/app.js"></script>
<?php endif ?>
</body>
</html>
