<?php
final class ProductController
{
    private ProductModel $model;

    public function __construct()
    {
        $this->model = new ProductModel();
    }

    // Keep the CSRF token out of bookmarks and pagination links.
    public function search(): void
    {
        $filter = http_build_query(['q'=>trim($_POST['q'] ?? ''), 'category'=>(int)($_POST['category'] ?? 0)]);
        go('products&' . $filter);
    }

    public function index(): void
    {
        $search = trim($_GET['q'] ?? '');
        $category = (int)($_GET['category'] ?? 0);
        $categories = (new CategoryModel())->all();
        $results = $this->model->page($search, $category, (int)($_GET['page'] ?? 1));
        render('products/index', $results + compact('search','category','categories'));
    }

    private function current(): array
    {
        return $this->model->find((int)($_GET['id'] ?? 0)) ?: missing();
    }

    public function image(): void
    {
        $name = $this->current()['image'];
        if (!$name || !preg_match('/^[a-f0-9]{32}[.](jpg|jpeg|png|gif)$/D',$name)) missing();
        $path = ROOT . '/storage/uploads/' . $name;
        if (!is_file($path)) missing();
        header('Content-Type: ' . mime_content_type($path));
        readfile($path);
    }

    public function show(): void { render('products/show', ['p'=>$this->current()]); }
    public function create(): void { $this->form(false); }
    public function edit(): void { $this->form(true); }

    private function form(bool $edit): void
    {
        $old = $edit ? $this->current() : [];
        $data = $old;
        $categories = (new CategoryModel())->all();
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            $name = trim($data['name'] ?? '');
            $description = trim($data['description'] ?? '');
            $price = trim($data['price'] ?? '');
            $category = $data['category_id'] ?? '';
            try {
                if ($name === '' || mb_strlen($name)>200 || mb_strlen($description)>5000) {
                    throw new DomainException('Enter a name of 1–200 characters and up to 5000 characters of description.');
                }
                if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/D', $price)) {
                    throw new DomainException('Enter a price between 0 and 99999999.99 with up to two decimal places.');
                }
                if ($category !== '' && !in_array($category, array_map('strval', array_column($categories,'id')), true)) {
                    throw new DomainException('Select an existing category.');
                }
                $new = $this->upload();
                try {
                    $this->model->save($old['id'] ?? 0, [$name,$description,$price,$category ?: null,$new ?? $old['image'] ?? null]);
                } catch (Throwable $failure) {
                    $this->removeImage($new);
                    throw $failure;
                }
                if ($new) $this->removeImage($old['image'] ?? null);
                go('products', $edit ? 'Product updated.' : 'Product created.');
            } catch (DomainException $failure) {
                $error = $failure->getMessage();
            }
        }
        render($edit ? 'products/edit' : 'products/create', compact('data','old','categories','error'));
    }

    private function upload(): ?string
    {
        $file = $_FILES['image'] ?? null;
        if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) return null;
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2*1024*1024) {
            throw new DomainException('Upload failed. Choose an image up to 2 MB.');
        }
        $types = ['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','gif'=>'image/gif'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $tmp = $file['tmp_name'];
        if (!isset($types[$ext]) || finfo_file(finfo_open(FILEINFO_MIME_TYPE), $tmp) !== $types[$ext]
            || (@getimagesize($tmp)['mime'] ?? '') !== $types[$ext]) {
            throw new DomainException('Choose a valid JPEG, PNG or GIF with a matching extension.');
        }
        $name = bin2hex(random_bytes(16)) . '.' . $ext;
        if (!move_uploaded_file($tmp, ROOT . '/storage/uploads/' . $name)) {
            throw new DomainException('Cannot save image. Check the uploads directory permissions.');
        }
        return $name;
    }

    private function removeImage(?string $name): void
    {
        if ($name && preg_match('/^[a-f0-9]{32}\.(jpe?g|gif|png)$/D', $name)) {
            $path = ROOT . '/storage/uploads/' . $name;
            if (is_file($path)) unlink($path);
        }
    }

    public function delete(): void
    {
        $product = $this->current();
        $this->model->delete($product['id']);
        $this->removeImage($product['image']);
        go('products', 'Product deleted.');
    }
}
