<?php
session_name('Practice03');
session_start();
$message = '';
$_SESSION['failures'] ??= 0;
// Classroom demonstration only. No real accounts or protected resources.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['username'] ?? '') === 'admin' && ($_POST['password'] ?? '') === '123456') {
        $message = 'Login successful.';
        $_SESSION['failures'] = 0;
    } else {
        $message = 'Login failed.';
        $_SESSION['failures']++;
    }
}
?>
<!doctype html><title>Practice login</title><link rel="stylesheet" href="style.css">
<form method="post"><h1>Practice login</h1>
<label>Username<input name="username"></label>
<label>Password<input type="password" name="password"></label>
<button>Sign in</button><?= $message ?> Failed attempts: <?= $_SESSION['failures'] ?></form>
