<?php
$result = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = filter_input(INPUT_POST, 'a', FILTER_VALIDATE_FLOAT);
    $b = filter_input(INPUT_POST, 'b', FILTER_VALIDATE_FLOAT);
    $result = !is_float($a) || !is_float($b) ? 'Enter two numbers.' : match ($_POST['op'] ?? '') {
        '+' => $a+$b, '-' => $a-$b, '*' => $a*$b,
        '/' => $b == 0 ? 'Cannot divide by zero.' : $a/$b,
        default => 'Choose an operator.',
    };
}
?>
<!doctype html><title>Calculator</title><link rel="stylesheet" href="style.css">
<form method="post"><label>First number<input name="a" type="number" step="any"></label>
<select name="op" aria-label="Operator"><option>+</option><option>-</option><option>*</option><option>/</option></select>
<label>Second number<input name="b" type="number" step="any"></label>
<button>Calculate</button><output><?= $result ?></output></form>
