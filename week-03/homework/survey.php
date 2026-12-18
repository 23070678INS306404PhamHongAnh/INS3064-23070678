<?php
session_name('INSWeek03');
session_start();
if (!isset($_SESSION['registration'])) {
    header('Location: register.php');
    exit;
}

$languages = ['PHP', 'JavaScript', 'Python', 'Java', 'C++', 'Other'];
$levels = ['Beginner', 'Intermediate', 'Advanced'];
$options = ['Web Development', 'Mobile Apps', 'Data Science', 'Cybersecurity', 'AI/ML'];
$errors = [];
$answers = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : ($_SESSION['survey'] ?? []);
$language = $answers['language'] ?? '';
$level = $answers['level'] ?? '';
$selected = $answers['interests'] ?? [];
$interests = [];

// Accept only the options shown on the form, even for a manually submitted request.
if (is_array($selected)) {
    foreach ($options as $option) {
        if (in_array($option, $selected, true)) {
            $interests[] = $option;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!in_array($language, $languages, true)) {
        $errors['language'] = 'Choose a programming language.';
    }
    if (!in_array($level, $levels, true)) {
        $errors['level'] = 'Select your experience level.';
    }
    if (!$interests || count($interests) !== count($selected)) {
        $errors['interests'] = 'Choose at least one interest from the list.';
    }
    if (!$errors) {
        $_SESSION['survey'] = compact('language', 'level', 'interests');
        header('Location: summary.php', true, 303);
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Programming survey | INS3064</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<header><small>INS3064 &nbsp; / &nbsp; STEP 2 OF 3</small><h1>Programming survey</h1></header>
<form method="post" novalidate>
    <label class="field">Favorite programming language
        <select name="language" required>
            <option value="">Choose a language</option>
            <?php foreach ($languages as $option): ?>
                <option <?= $option === $language ? 'selected' : '' ?>><?= $option ?></option>
            <?php endforeach ?>
        </select>
        <span class="error"><?= $errors['language'] ?? '' ?></span>
    </label>
    <fieldset><legend>Experience level</legend>
        <?php foreach ($levels as $option): ?>
            <label><input type="radio" name="level" value="<?= $option ?>" <?= $option === $level ? 'checked' : '' ?>><?= $option ?></label>
        <?php endforeach ?>
        <span class="error"><?= $errors['level'] ?? '' ?></span>
    </fieldset>
    <fieldset><legend>Interests (choose at least one)</legend>
        <?php foreach ($options as $option): ?>
            <label><input type="checkbox" name="interests[]" value="<?= $option ?>" <?= in_array($option, $interests, true) ? 'checked' : '' ?>><?= $option ?></label>
        <?php endforeach ?>
        <span class="error"><?= $errors['interests'] ?? '' ?></span>
    </fieldset>
    <button>View summary →</button>
</form>
</main>
</body>
</html>
