<?php

namespace app\Entities\Book;

use app\components\BaseActiveRecord;

/**
 * @property int $id
 * @property string $name
 * @property int $create_year
 * @property string $description
 * @property string $isbn
 */
class Book extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%books}}';
    }

    public static function find(): BookQuery
    {
        return new BookQuery(self::class);
    }

    public static function create(
        string $name,
        int    $createYear,
        string $description,
        string $isbn,
    ): self
    {
        $book = new self();
        $book->name = $name;
        $book->create_year = $createYear;
        $book->description = $description;
        $book->isbn = $isbn;

        return $book;
    }

    public function edit(
        string $name,
        int    $createYear,
        string $description,
        string $isbn,
    ): void
    {
        $this->name = $name;
        $this->create_year = $createYear;
        $this->description = $description;
        $this->isbn = $isbn;
    }
}