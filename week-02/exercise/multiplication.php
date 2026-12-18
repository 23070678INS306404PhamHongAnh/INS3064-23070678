<!doctype html><meta charset="utf-8"><title>Multiplication</title>
<link rel="stylesheet" href="style.css">
<table><caption>Multiplication tables 2 through 9</caption>
<?php for ($i = 0; $i <= 10; $i++): ?>
<tr><th><?= $i ?: '×' ?></th>
<?php for ($j = 2; $j <= 9; $j++): ?>
<?php if ($i === 0): ?><th><?= $j ?></th><?php else: ?><td><?= $i * $j ?></td><?php endif ?>
<?php endfor ?>
</tr>
<?php endfor ?>
</table>
