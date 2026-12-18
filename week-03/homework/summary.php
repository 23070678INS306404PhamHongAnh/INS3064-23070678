<?php
session_name('INSWeek03');
session_start();
if (!isset($_SESSION['registration'], $_SESSION['survey'])) {
    header('Location: register.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['restart'])) {
    $_SESSION = [];
    setcookie(session_name(), '', time() - 3600, session_get_cookie_params()['path']);
    session_destroy();
    header('Location: register.php', true, 303);
    exit;
}

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$student = $_SESSION['registration'];
$survey = $_SESSION['survey'];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Survey summary | INS3064</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<header><small>INS3064 &nbsp; / &nbsp; STEP 3 OF 3</small><h1>Thank you, <?= escape($student['name']) ?>!</h1></header>
<section>
    <h2>Registration details</h2>
    <dl>
        <dt>Full name</dt><dd><?= escape($student['name']) ?></dd>
        <dt>Email</dt><dd><?= escape($student['email']) ?></dd>
        <dt>Age</dt><dd><?= escape($student['age']) ?></dd>
        <dt>Gender</dt><dd><?= escape($student['gender']) ?></dd>
    </dl>
    <h2>Survey answers</h2>
    <dl>
        <dt>Language</dt><dd><?= escape($survey['language']) ?></dd>
        <dt>Experience</dt><dd><?= escape($survey['level']) ?></dd>
        <dt>Interests</dt><dd><?= escape(implode(', ', $survey['interests'])) ?></dd>
    </dl>
    <form method="post"><button name="restart" value="1">Start Over</button></form>
</section>
</main>
</body>
</html>
