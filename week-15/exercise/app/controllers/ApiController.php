<?php
final class ApiController
{
    use ProductImages;

    private static function send(array $payload, int $status): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_INVALID_UTF8_SUBSTITUTE);
        exit;
    }

    public static function error(string $message, int $status, array $errors = []): void
    {
        self::send(['success'=>false,'message'=>$message,'errors'=>(object)$errors],$status);
    }

    private function success($data, string $message, int $status = 200): void
    {
        self::send(['success'=>true,'data'=>$data,'message'=>$message],$status);
    }

    public function products(): void
    {
        $search = trim(filter_input(INPUT_GET,'search') ?? '');
        $category = (int)($_GET['category_id'] ?? 0);
        $this->success((new ProductModel())->matching($search,$category),'Products loaded.');
    }

    public function categories(): void
    {
        $this->success((new CategoryModel())->all(),'Categories loaded.');
    }

    public function create(): void
    {
        $name = trim(filter_input(INPUT_POST,'name') ?? '');
        $description = trim(filter_input(INPUT_POST,'description') ?? '');
        $price = trim(filter_input(INPUT_POST,'price') ?? '');
        $category = filter_input(INPUT_POST,'category_id');
        $errors = [];
        if ($name === '' || mb_strlen($name)>200) $errors['name'] = 'Enter a name of 1–200 characters.';
        if (mb_strlen($description)>5000) $errors['description'] = 'Description exceeds 5000 characters.';
        if (!preg_match('/^[0-9]{1,8}([.][0-9]{1,2})?$/D',$price)) $errors['price'] = 'Enter a nonnegative price with up to two decimals.';
        if ($category !== null && $category !== '' &&
            (!ctype_digit($category) || !(new CategoryModel())->find($category))) {
            $errors['category_id'] = 'Choose an existing category.';
        }
        if ($errors) self::error('Validation failed.',422,$errors);
        try {
            $image = $this->upload();
        } catch (DomainException $e) {
            self::error('Validation failed.',422,['image'=>$e->getMessage()]);
        }
        $model = new ProductModel();
        try {
            $model->save(0,[$name,$description,$price,$category ?: null,$image]);
        } catch (Throwable $e) {
            $this->removeImage($image);
            throw $e;
        }
        $this->success(['product'=>$model->find($model->insertedId())],'Product created.',201);
    }

    public function remove(int $id): void
    {
        $model = new ProductModel();
        $product = $model->find($id);
        if (!$product) self::error('Product no longer exists.',404);
        $model->delete($id);
        $this->removeImage($product['image']);
        $this->success(['id'=>$id],'Product deleted.');
    }
}
