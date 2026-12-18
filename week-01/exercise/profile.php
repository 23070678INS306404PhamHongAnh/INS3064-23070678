<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');
$name = 'Pham Hong Anh';
$id = '23070678';
$class = 'INS306402';
$email = 'honganh@example.com';
?>
<!doctype html><meta charset="utf-8"><title>Student profile</title>
<link rel="stylesheet" href="style.css">
<main><h1><?= $name ?></h1>
<p><?= $id ?> · <?= $class ?></p><p>Sample email: <?= $email ?></p>
<p>Accessed <?= date('d M Y, H:i:s') ?></p></main>
