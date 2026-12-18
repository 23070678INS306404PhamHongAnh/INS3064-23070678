<?php
final class Auth
{
    private const COOKIE = 'remember_me_e14';

    public static function user()
    {
        return (new UserModel())->find($_SESSION['user_id'] ?? 0);
    }

    public static function check(): bool
    {
        if (isset($_SESSION['user_id']) && self::user()) {
            if (time() - $_SESSION['active'] < 1800) {
                $_SESSION['active'] = time();
                return true;
            }
        }
        unset($_SESSION['user_id'], $_SESSION['username']);
        return self::validateRememberMe();
    }

    public static function login(array $user, bool $remember): void
    {
        session_regenerate_id(true);
        $_SESSION = ['user_id'=>$user['id'], 'username'=>$user['username'], 'active'=>time()];
        if ($remember) {
            self::rememberMe($user['id']);
        } else {
            self::forget($user['id']);
        }
    }

    public static function rememberMe(int $id): void
    {
        $token = bin2hex(random_bytes(32));
        (new UserModel())->setToken($id, hash('sha256', $token));
        setcookie(self::COOKIE, $token, cookieOptions() + ['expires'=>time()+30*86400]);
    }

    public static function validateRememberMe(): bool
    {
        $token = $_COOKIE[self::COOKIE] ?? '';
        if (!is_string($token) || strlen($token)!==64) return false;
        $user = (new UserModel())->byToken(hash('sha256', $token));
        if (!$user) return false;
        self::login($user, true); // Rotate the token after automatic sign-in.
        return true;
    }

    public static function forget(int $id): void
    {
        (new UserModel())->revoke($id);
        setcookie(self::COOKIE, '', cookieOptions() + ['expires'=>1]);
    }

    public static function logout(): void
    {
        self::forget($_SESSION['user_id']);
        $_SESSION = [];
        setcookie(session_name(), '', cookieOptions() + ['expires'=>1]);
        session_destroy();
    }

    public static function passwordError(string $password): string
    {
        if (mb_strlen($password)<8 || strlen($password)>72 || str_contains($password, "\0")) {
            return 'Use at least 8 characters and at most 72 bytes.';
        }
        return $password === ($_POST['confirm'] ?? '') ? '' : 'Passwords do not match.';
    }

    public static function validEmail(string $email): bool
    {
        return strlen($email)<=100 && filter_var($email, FILTER_VALIDATE_EMAIL);
    }
}
