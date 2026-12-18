<?php
final class CategoryModel extends DatabaseModel
{
    public function all(): array
    {
        return $this->run('SELECT * FROM categories ORDER BY name')->fetchAll();
    }

    public function find($id)
    {
        return $this->run('SELECT * FROM categories WHERE id=?', [$id])->fetch();
    }

    public function save($id, $name, $description): void
    {
        if ($id) {
            $this->run('UPDATE categories SET name=?,description=? WHERE id=?', [$name,$description,$id]);
        } else {
            $this->run('INSERT INTO categories(name,description) VALUES (?,?)', [$name,$description]);
        }
    }

    public function delete($id): void
    {
        $this->run('DELETE FROM categories WHERE id=?', [$id]);
    }
}
