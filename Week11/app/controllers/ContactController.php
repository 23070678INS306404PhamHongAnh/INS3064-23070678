<?php
final class ContactController
{
    private ContactModel $model;

    public function __construct()
    {
        $this->model = new ContactModel();
    }

    public function index(): void
    {
        $search = trim($_GET['search'] ?? '');
        $sortKey = $_GET['sort'] ?? 'name';
        if (!isset(ContactModel::COLUMNS[$sortKey])) $sortKey = 'name';
        $sortDir = strtolower($_GET['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC';
        $totalContacts = $this->model->count();
        $contacts = $this->model->search($search, $sortKey, $sortDir);
        $view = 'index';
        require ROOT . '/app/views/layout.php';
    }

    private function current(): array
    {
        $contact = $this->model->find((int)($_GET['id'] ?? 0));
        if (!$contact) {
            http_response_code(404);
            exit('Contact not found.');
        }
        return $contact;
    }

    public function create(): void { $this->form(0); }
    public function store(): void { $this->form(0); }
    public function edit(): void { $this->form($this->current()['id']); }
    public function update(): void { $this->form($this->current()['id']); }

    private function form(int $id): void
    {
        $values = read_contact_input();
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = validate_contact($this->model, $values, $id);
            if (!$errors) {
                $this->model->save($values, $id);
                set_flash($id ? 'Contact updated.' : 'Contact created.');
                redirect('index.php');
            }
        } elseif ($id) {
            $values = $this->model->find($id);
        }
        $view = $id ? 'edit' : 'create';
        $formAction = $id ? "?route=update&id=$id" : '?route=store';
        $submitLabel = $id ? 'Save changes' : 'Add contact';
        require ROOT . '/app/views/layout.php';
    }

    public function delete(): void
    {
        $contact = $this->current();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->delete($contact['id']);
            set_flash('Contact deleted.');
            redirect('index.php');
        }
        $view = 'delete';
        require ROOT . '/app/views/layout.php';
    }
}
