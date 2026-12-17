<?php
final class ContactModel extends Model
{
    public const COLUMNS = ['name'=>'name','email'=>'email','phone'=>'phone','group'=>'group_name','created_at'=>'created_at'];

    public function search($search, $key, $direction): array
    {
        // Identifiers cannot be bound, so only allow known columns and directions.
        $column = self::COLUMNS[$key];
        $order = $direction === 'DESC' ? 'DESC' : 'ASC';
        $like = '%' . addcslashes($search, '%_\\') . '%';
        return $this->run("SELECT * FROM contacts WHERE name LIKE ? OR email LIKE ?
            ORDER BY $column $order, id", [$like,$like])->fetchAll();
    }

    public function count(): int
    {
        return $this->run('SELECT COUNT(*) FROM contacts')->fetchColumn();
    }

    public function find($id)
    {
        return $this->run('SELECT * FROM contacts WHERE id=?', [$id])->fetch();
    }

    public function emailTaken($email, $id): bool
    {
        return (bool)$this->run('SELECT id FROM contacts WHERE email=? AND id<>?', [$email,$id])->fetch();
    }

    public function save(array $data, int $id): void
    {
        foreach (['email','phone','notes'] as $field) {
            if ($data[$field] === '') $data[$field] = null;
        }
        if ($id) {
            $this->run('UPDATE contacts SET name=:name,email=:email,phone=:phone,group_name=:group_name,notes=:notes WHERE id=:id', $data + ['id'=>$id]);
        } else {
            $this->run('INSERT INTO contacts(name,email,phone,group_name,notes) VALUES (:name,:email,:phone,:group_name,:notes)', $data);
        }
    }

    public function delete($id): void
    {
        $this->run('DELETE FROM contacts WHERE id=?', [$id]);
    }
}
