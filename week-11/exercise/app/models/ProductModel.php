<?php
final class ProductModel extends Model
{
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

    protected const INSERT_SQL = 'INSERT INTO products(name,description,price,category_id,image) VALUES (?,?,?,?,?)';
    protected const FIND_SQL = 'SELECT p.*, c.name AS category FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.id=?';
    protected const UPDATE_SQL = 'UPDATE products SET name=?,description=?,price=?,category_id=?,image=? WHERE id=?';
    protected const DELETE_SQL = 'DELETE FROM products WHERE id=?';

    public function validName(string $name): bool
    {
        return trim($name) !== '' && mb_strlen($name)<=200;
    }

    public function validPrice(string $price): bool
    {
        return preg_match('/^[0-9]{1,8}([.][0-9]{1,2})?$/D', $price) === 1;
    }

    public function save(int $id, array $fields): void
    {
        if ($id) $this->update($id,$fields);
        else $this->create($fields);
    }
}
