<?php

namespace app\Entities\Book;

use RuntimeException;

class BookFileRepository
{
    public function findOneByBookId(int $id):?BookFile
    {
        /** @var ?BookFile */
        return $this->find()->where(['book_id' => $id])->one();
    }

    public function save(BookFile $entity): void
    {
        if (!$entity->save()) {
            throw new RuntimeException('Saving error.');
        }
    }

    public function get(int $id): BookFile
    {
        if (!$entity = BookFile::findOne($id)) {
            throw new RuntimeException('Book is not found.');
        }

        return $entity;
    }

    public function remove(BookFile $entity): void
    {
        if (!$entity->delete()) {
            throw new RuntimeException('Book remove error');
        }
    }

    public function find(): BookFileQuery
    {
        return BookFile::find()->notDelete();
    }
}