<?php

namespace app\Entities\Book;

use RuntimeException;

class BookRepository
{
    public function findAll():BookCollection
    {
        return BookCollection::createFromArray($this->find()->all());
    }

    public function save(Book $entity): void
    {
        if (!$entity->save()) {
            throw new RuntimeException('Saving error.');
        }
    }

    public function get(int $id): Book
    {
        if (!$entity = Book::findOne($id)) {
            throw new RuntimeException('Book is not found.');
        }

        return $entity;
    }

    public function remove(Book $entity): void
    {
        if (!$entity->delete()) {
            throw new RuntimeException('Book remove error');
        }
    }

    public function getQueryIdByYear(int $year):BookQuery
    {
        return $this->find()->select(['id'])->byYear($year);
    }

    public function find(): BookQuery
    {
        return Book::find()->notDelete();
    }
}