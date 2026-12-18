<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');
// Fictional details for the worksheet.
$info = ['Full name'=>'Alex Nguyen','Date of birth'=>'15 May 2002','Hometown'=>'Hanoi','Hobbies'=>'Reading, photography'];
?>
<!doctype html><meta charset="utf-8"><title>Personal information</title>
<link rel="stylesheet" href="style.css">
<main><h1>Sample personal information</h1>
<?php foreach ($info as $label=>$value): ?>
<p><strong><?= $label ?></strong> · <?= $value ?></p>
<?php endforeach ?>
Accessed <?= date('d M Y, H:i:s') ?></main>
