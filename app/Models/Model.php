<?php

namespace App\Models;

use Core\Database;

class Model
{
    public readonly array $attributes;
    private string $table_name;

    public function __construct($attributes)
    {
        $this->attributes = array_map('trim', $attributes);
        $this->table_name = static::getTableName();
    }

    public static function all()
    {
        $db = Database::db();

        $table_name = static::getTableName();

        $statement = $db->prepare("SELECT * FROM {$table_name}");
        $statement->execute();
        $stagiaires = $statement->fetchAll();

        return $stagiaires;
    }

    static public function getTableName()
    {
        $class_name = static::class;
        $class_name = explode('\\', $class_name);
        $class_name = $class_name[array_key_last($class_name)];
        $class_name = strtolower($class_name);
        $class_name = $class_name . 's';

        return $class_name;
    }

    public function save()
    {
        $db = Database::db();

        $fields = array_keys($this->attributes);

        $fields_for_names = join(', ', $fields);

        $fields_for_values = array_map(fn($field_name) => ":{$field_name}", $fields);
        $fields_for_values = join(', ', $fields_for_values);

        $statement = $db->prepare("
            INSERT INTO {$this->table_name} ({$fields_for_names})
            VALUES ({$fields_for_values})
        ");

        $statement->execute($this->attributes);
    }

    public function isNotUnique($field_name, $except_this = false)
    {
        $value = $this->attributes[$field_name];

        $db = Database::db();

        $statement = $db->prepare("
            SELECT {$field_name}
                FROM {$this->table_name}
            WHERE {$field_name} = :{$field_name}
                AND id != :id
        ");

        $statement->execute([
            ":{$field_name}" => $value,
            ':id' => $except_this ? $this->id : -1,
        ]);

        return (bool) $statement->rowCount();
    }

    public static function find($id)
    {
        $db = Database::db();

        $table_name = static::getTableName();

        $statement = $db->prepare("
            SELECT *
                FROM {$table_name}
            WHERE id = :id
        ");

        $statement->execute([
            ':id' => $id,
        ]);

        return $statement->fetch();
    }

    public static function update($model)
    {
        $db = Database::db();

        $fields_for_set = array_keys($model->attributes);
        $fields_for_set = array_map(fn($field_name) => "{$field_name} = :{$field_name}", $fields_for_set);
        $fields_for_set = join(', ', $fields_for_set);

        $table_name = static::getTableName();

        $statement = $db->prepare("
            UPDATE {$table_name}
                SET {$fields_for_set}
            WHERE id = :id
        ");

        $statement->execute($model->attributes);
    }

    public static function delete($id)
    {
        $db = Database::db();

        $table_name = static::getTableName();

        $statement = $db->prepare("
            DELETE FROM {$table_name}
            WHERE id = :id
        ");

        $statement->execute([
            ':id' => $id,
        ]);
    }

    public function __get($name)
    {
        if (array_key_exists($name, $this->attributes)) {
            return $this->attributes[$name];
        }

        return null;
    }
}
