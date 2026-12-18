<?php
// Fixed adult example for arithmetic and conditional statements.
$height = 1.70;
$weight = 65;
$bmi = $weight / ($height ** 2);
if ($bmi < 18.5) {
    $category = 'Underweight';
} elseif ($bmi < 25) {
    $category = 'Normal';
} elseif ($bmi < 30) {
    $category = 'Overweight';
} else {
    $category = 'Obese';
}
printf('Worksheet example: %.1f (%s)', $bmi, $category);
