<?php
$num1 = 25;
$num2 = 7;
$answers = ['+'=>$num1+$num2, '−'=>$num1-$num2, '×'=>$num1*$num2, '÷'=>$num2 ? round($num1/$num2, 3) : 'Undefined'];
?>
<!doctype html><meta charset="utf-8"><title>Arithmetic</title><link rel="stylesheet" href="style.css">
<main><h1>Arithmetic</h1>
<?php foreach ($answers as $op=>$answer): ?>
<p><?= "$num1 $op $num2 = $answer" ?></p>
<?php endforeach ?></main>
