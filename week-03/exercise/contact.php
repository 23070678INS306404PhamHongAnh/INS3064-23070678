<?php
$fields = ['name'=>'Full name', 'email'=>'Email', 'phone'=>'Phone', 'message'=>'Message'];
$errors = [];
foreach ($fields as $key=>$label) {
    $values[$key] = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
    if ($values[$key] === '') $errors[$key] = "$label is required.";
}
if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email.';
if (!preg_match('/^\+?[0-9]{7,15}$/D', $values['phone'])) $errors['phone'] = 'Use 7 to 15 digits, optionally starting with +.';
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';
?>
<!doctype html><meta charset="utf-8"><title>Contact</title><link rel="stylesheet" href="style.css">
<form method="post"><h1>Contact form</h1>
<?php foreach ($fields as $key=>$label): ?>
<label><?= $label ?><input name="<?= $key ?>" value="<?= htmlspecialchars($values[$key], ENT_QUOTES, 'UTF-8') ?>"></label>
<?= $submitted ? ($errors[$key] ?? '') : '' ?>
<?php endforeach ?>
<button>Validate</button>
<?= $submitted && !$errors ? 'Success! Your message is valid. No email was sent.' : '' ?></form>
