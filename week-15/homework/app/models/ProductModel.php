<?php
final class ProductModel extends Model
{
    public function matching(string $search, int $category): array
    {
        $pattern = '%' . addcslashes($search, '%_\\') . '%';
        return $this->run('SELECT p.*,c.name AS category FROM products p
            LEFT JOIN categories c ON c.id=p.category_id
            WHERE p.name LIKE ? AND (?=0 OR p.category_id=?) ORDER BY p.id DESC',
            [$pattern,$category,$category])->fetchAll();
    }

    public function insertedId(): int
    {
        return (int)$this->db->lastInsertId();
    }

    public function page(string $search, int $category, int $page): array
    {
        $params = ['%' . addcslashes($search, '%_\\') . '%', $category, $category];
        $total = $this->run('SELECT COUNT(*) FROM products WHERE name LIKE ? AND (?=0 OR category_id=?)', $params)->fetchColumn();
        $pages = max(1, (int)ceil($total / 10));
        $page = max(1, min($pages, $page));
        $products = $this->run('SELECT p.*, c.name AS category FROM products p
            LEFT JOIN categories c ON p.category_id=c.id
            WHERE p.name LIKE ? AND (?=0 OR p.category_id=?)
            ORDER BY p.id DESC LIMIT 10 OFFSET ?', [...$params, ($page-1)*10])->fetchAll();
        return compact('products','page','pages','total');
    }

    public function find($id)
    {
        return $this->run('SELECT p.*, c.name AS category FROM products p
            LEFT JOIN categories c ON p.category_id=c.id WHERE p.id=?', [$id])->fetch();
    }

    public function save(int $id, array $fields): void
    {
        if ($id) {
            $this->run('UPDATE products SET name=?,description=?,price=?,category_id=?,image=? WHERE id=?', [...$fields,$id]);
        } else {
            $this->run('INSERT INTO products(name,description,price,category_id,image) VALUES (?,?,?,?,?)', $fields);
        }
    }

    public function delete($id): void
    {
        $this->run('DELETE FROM products WHERE id=?', [$id]);
    }
}
