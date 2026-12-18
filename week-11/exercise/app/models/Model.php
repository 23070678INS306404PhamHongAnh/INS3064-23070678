<?php
abstract class Model extends DatabaseModel
{
    // The subclass supplies fixed SQL. Values always use bound parameters.
    public function create(array $fields): void
    {
        $this->run(static::INSERT_SQL, $fields);
    }

    public function find(int $id)
    {
        return $this->run(static::FIND_SQL, [$id])->fetch();
    }

    public function update(int $id, array $fields): void
    {
        $this->run(static::UPDATE_SQL, [...$fields,$id]);
    }

    public function delete(int $id): void
    {
        $this->run(static::DELETE_SQL, [$id]);
    }
}
