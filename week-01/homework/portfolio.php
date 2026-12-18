<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');
$name = 'Pham Hong Anh';
$id = '23070678';
$initials = 'HA';
$course = 'INS3064';
$bio = "I am studying multimedia design and web development in $course. This portfolio shows how I use PHP to turn data into web pages.";
$education = ['Secondary education — High school', 'Higher education — International School, Vietnam National University, Hanoi'];
$skills = ['HTML'=>'Beginner', 'CSS'=>'Beginner', 'PHP'=>'Beginner', 'SQL'=>'Beginner'];
$interests = ['Web design', 'Programming', 'Database design'];
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $name . ' | Portfolio' ?></title>
<style>
body{margin:5vh auto;width:min(90%,760px);font:17px/1.6 system-ui;background:#edf3f5;color:#143447}
header,section{padding:24px;background:white;margin:14px 0;border-radius:16px}
header{background:#12364d;color:white}
h1,h2{margin:0;color:#087066}h1{color:white}
b{float:right;padding:14px;background:#a4f1db;color:#12364d;border-radius:50%}
li{margin:5px 0}footer{text-align:center}
</style></head><body>
<header><b aria-label="Photo placeholder"><?= $initials ?></b>
<h1><?= $name ?></h1><?= "$course · $id" ?><p><?= $bio ?></p></header>
<section><h2>Education</h2><ol>
<?php foreach ($education as $stage): ?><li><?= $stage ?></li><?php endforeach ?>
</ol></section>
<section><h2>Technical skills</h2><ul>
<?php foreach ($skills as $skill=>$level): ?><li><?= "$skill — $level" ?></li><?php endforeach ?>
</ul></section>
<section><h2>Interests</h2><?= implode(' · ', $interests) ?></section>
<footer>Last updated <?= date('d M Y, H:i') ?></footer>
</body></html>
