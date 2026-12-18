<?php
session_name('INSWeek03');
session_start();

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function field(string $key): string
{
    return is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
}

$genders = ['Male', 'Female', 'Other'];
$name = trim(field('name'));
$email = trim(field('email'));
$age = trim(field('age'));
$gender = field('gender');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = field('password');
    if ($name === '') {
        $errors['name'] = 'Enter your full name.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }
    if (mb_strlen($password, 'UTF-8') < 6) {
        $errors['password'] = 'Use at least 6 characters.';
    }
    if (field('confirm') === '' || field('confirm') !== $password) {
        $errors['confirm'] = 'Passwords must match.';
    }
    if (filter_var($age, FILTER_VALIDATE_INT) === false || $age < 10 || $age > 100) {
        $errors['age'] = 'Enter a whole number from 10 to 100.';
    }
    if (!in_array($gender, $genders, true)) {
        $errors['gender'] = 'Select a gender.';
    }

    if (!$errors) {
        session_regenerate_id(true);
        // Start a fresh response without retaining passwords or previous survey answers.
        $_SESSION = ['registration' => compact('name', 'email', 'age', 'gender')];
        header('Location: survey.php', true, 303);
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Registration | INS3064</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<header><small>INS3064 &nbsp; / &nbsp; STEP 1 OF 3</small><h1>Student registration</h1></header>
<form method="post" novalidate>
    <p>Use sample information and a practice password for this survey.</p>
    <label class="field">Full name
        <input name="name" required value="<?= escape($name) ?>">
        <span class="error"><?= $errors['name'] ?? '' ?></span>
    </label>
    <label class="field">Email
        <input name="email" type="email" required value="<?= escape($email) ?>">
        <span class="error"><?= $errors['email'] ?? '' ?></span>
    </label>
    <div class="grid">
        <label class="field">Password
            <input name="password" type="password" minlength="6" required autocomplete="new-password">
            <span class="error"><?= $errors['password'] ?? '' ?></span>
        </label>
        <label class="field">Confirm password
            <input name="confirm" type="password" required autocomplete="new-password">
            <span class="error"><?= $errors['confirm'] ?? '' ?></span>
        </label>
    </div>
    <label class="field">Age
        <input name="age" type="number" min="10" max="100" required value="<?= escape($age) ?>">
        <span class="error"><?= $errors['age'] ?? '' ?></span>
    </label>
    <fieldset><legend>Gender</legend>
        <?php foreach ($genders as $option): ?>
            <label><input type="radio" name="gender" value="<?= $option ?>" <?= $gender === $option ? 'checked' : '' ?>><?= $option ?></label>
        <?php endforeach ?>
        <span class="error"><?= $errors['gender'] ?? '' ?></span>
    </fieldset>
    <button>Continue to survey →</button>
</form>
</main>
</body>
</html>
