<?php
final class UserController
{
    public function dashboard(): void
    {
        render('user/dashboard', ['user'=>Auth::user()]);
    }

    public function admin(): void
    {
        if (Auth::user()['role'] !== 'admin') {
            http_response_code(403);
            render('user/unauthorized');
            return;
        }
        render('user/admin', ['count'=>(new UserModel())->countUsers()]);
    }

    public function profile(): void
    {
        $user = Auth::user();
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $users = new UserModel();
            $email = trim($_POST['email'] ?? '');
            if (!Auth::validEmail($email)) {
                $error = 'Enter a valid email address.';
            } elseif (($other = $users->byLogin($email)) && $other['id'] !== $user['id']) {
                $error = 'This email is already registered.';
            } else {
                $users->updateEmail($user['id'], $email);
                go('profile', 'Email updated.');
            }
        }
        render('user/profile', compact('user','error'));
    }

    public function password(): void
    {
        $user = Auth::user();
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $_POST['password'] ?? '';
            $error = Auth::passwordError($password);
            if (!password_verify($_POST['current'] ?? '', $user['password'])) {
                $error = 'Current password is incorrect.';
            } elseif (!$error) {
                (new UserModel())->updatePassword($user['id'], password_hash($password, PASSWORD_DEFAULT));
                Auth::forget($user['id']);
                session_regenerate_id(true);
                go('profile', 'Password changed.');
            }
        }
        render('user/change-password', compact('error'));
    }
}
