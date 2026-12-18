<?php
final class UserModel extends Model
{
    public function countUsers(): int
    {
        return (int)$this->run('SELECT COUNT(*) FROM users')->fetchColumn();
    }

    public function find($id)
    {
        return $this->run('SELECT * FROM users WHERE id=?', [$id])->fetch();
    }

    public function byLogin($login)
    {
        return $this->run('SELECT * FROM users WHERE username=? OR email=?', [$login,$login])->fetch();
    }

    public function create($name, $email, $hash): void
    {
        $this->run('INSERT INTO users(username,email,password) VALUES (?,?,?)', [$name,$email,$hash]);
    }

    public function updateEmail($id, $email): void
    {
        $this->run('UPDATE users SET email=? WHERE id=?', [$email,$id]);
    }

    public function updatePassword($id, $hash): void
    {
        $this->run('UPDATE users SET password=?,remember_token=NULL,remember_until=NULL WHERE id=?', [$hash,$id]);
    }

    public function setToken($id, $hash): void
    {
        $this->run('UPDATE users SET remember_token=?,remember_until=DATE_ADD(NOW(), INTERVAL 30 DAY) WHERE id=?', [$hash,$id]);
    }

    public function byToken($hash)
    {
        return $this->run('SELECT * FROM users WHERE remember_token=? AND remember_until>NOW()', [$hash])->fetch();
    }

    public function revoke($id): void
    {
        $this->run('UPDATE users SET remember_token=NULL,remember_until=NULL WHERE id=?', [$id]);
    }
}
