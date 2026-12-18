<?php
class DatabaseException extends RuntimeException {}
class ValidationException extends InvalidArgumentException {}

function registerStudent(string $name, string $email): void
{
    if ($name === '' || mb_strlen($name)>100) throw new ValidationException('Enter a name of 1 to 100 characters.');
    if (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>150) throw new ValidationException('Check your email address.');
    try {
        $db = new PDO('mysql:host=localhost;dbname=ins09_registration;charset=utf8mb4',
            getenv('DB_USER') ?: 'root', getenv('DB_PASS') ?: '',
            [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]);
        $db->prepare('INSERT INTO students(name,email) VALUES (?,?)')->execute([$name,$email]);
    } catch (PDOException $e) {
        $message = $e->getCode()==='23000' ? 'This email is already registered.' : 'Registration unavailable. Please try again later.';
        throw new DatabaseException($message,0,$e);
    }
}

$message = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    try {
        registerStudent(trim(filter_input(INPUT_POST,'name') ?? ''),trim(filter_input(INPUT_POST,'email') ?? ''));
        $message = 'Registration successful.';
    } catch (ValidationException | DatabaseException $e) {
        $message = $e->getMessage();
    }
}
?>
<!doctype html><meta charset="utf-8"><title>Registration</title><link rel="stylesheet" href="style.css">
<form method="post" novalidate><h1>Student registration</h1>
<label>Name<input name="name"></label><label>Email<input type="email" name="email"></label>
<button>Register</button><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></form>
