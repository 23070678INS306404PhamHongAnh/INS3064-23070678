<?php
final class CategoryController
{
    public function index(): void
    {
        render('categories/index', ['categories'=>(new CategoryModel())->all()]);
    }

    public function create(): void { $this->form(false); }
    public function edit(): void { $this->form(true); }

    private function form(bool $edit): void
    {
        $model = new CategoryModel();
        $id = $edit ? (int)($_GET['id'] ?? 0) : 0;
        $data = $edit ? ($model->find($id) ?: missing()) : [];
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            $name = trim($data['name'] ?? '');
            $description = trim($data['description'] ?? '');
            if ($name === '' || mb_strlen($name)>100 || mb_strlen($description)>5000) {
                $error = 'Enter a name of 1–100 characters and a description of up to 5000 characters.';
            } else {
                $model->save($id, $name, $description);
                go('categories', $edit ? 'Category updated.' : 'Category created.');
            }
        }
        render($edit ? 'categories/edit' : 'categories/create', compact('data','error'));
    }

    public function delete(): void
    {
        $model = new CategoryModel();
        $id = (int)($_GET['id'] ?? 0);
        if (!$model->find($id)) missing();
        $model->delete($id);
        go('categories', 'Category deleted. Its products are now uncategorized.');
    }
}
