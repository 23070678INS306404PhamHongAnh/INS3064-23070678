<?php
$errors = [];
$name = trim(filter_input(INPUT_POST,'name') ?? '');
$email = filter_input(INPUT_POST,'email',FILTER_VALIDATE_EMAIL);
$age = filter_input(INPUT_POST,'age',FILTER_VALIDATE_INT);
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (mb_strlen($name)<2 || mb_strlen($name)>50) $errors[] = 'Enter a name of 2 to 50 characters.';
    if (!$email) $errors[] = 'Enter a valid email.';
    if ($age<18 || $age>100) $errors[] = 'Age must be between 18 and 100.';
    if (!$errors) $errors[] = 'Registration validated.';
}
?>
<!doctype html><meta charset="utf-8"><title>Registration review</title><link rel="stylesheet" href="style.css">
<form method="post" novalidate><h1>Registration review</h1>
<label>Full name<input name="name"></label><label>Email<input name="email" type="email"></label>
<label>Age<input name="age" type="number"></label><button>Validate</button>
<?= implode('<br>', $errors) ?></form>
