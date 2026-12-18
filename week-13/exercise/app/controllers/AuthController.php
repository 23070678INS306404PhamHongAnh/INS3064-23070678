<?php
final class AuthController
{
    public function register(): void
    {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $users = new UserModel();
            $name = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $error = Auth::passwordError($password);
            if (!preg_match('/^[\pL\pN_.-]{1,50}$/uD', $name)) {
                $error = 'Use 1–50 letters, numbers, dots, underscores or hyphens.';
            } elseif (!Auth::validEmail($email)) {
                $error = 'Enter a valid email address.';
            } elseif ($users->byLogin($name) || $users->byLogin($email)) {
                $error = 'This username or email is already registered.';
            } elseif (!$error) {
                $users->create($name, $email, password_hash($password, PASSWORD_DEFAULT));
                go('login', 'Registration successful. Please sign in.');
            }
        }
        render('auth/register', compact('error'));
    }

    public function login(): void
    {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $limit = new RateLimiter($_SERVER['REMOTE_ADDR']);
            if ($minutes = $limit->waitMinutes()) {
                http_response_code(429);
                $error = "Too many login attempts. Please try again in $minutes minute(s).";
                render('auth/login', compact('error'));
                return;
            }
            $user = (new UserModel())->byLogin(trim($_POST['login'] ?? ''));
            if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
                $limit->record(true);
                Auth::login($user, isset($_POST['remember']));
                go('dashboard', 'Welcome back.');
            }
            $limit->record(false);
            $error = 'Invalid username or password.';
        }
        render('auth/login', compact('error'));
    }

    public function logout(): void
    {
        Auth::logout();
        go('login');
    }
}
