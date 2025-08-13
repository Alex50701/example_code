<?php

namespace app\Entities\AuthorToBook;

use app\Entities\Book\BookRepository;
use RuntimeException;
use yii\db\ActiveQuery;

class AuthorToBookRepository
{


    public function __construct(
        private readonly BookRepository $bookRepository
    )
    {
    }

    public function save(AuthorToBook $entity): void
    {
        if (!$entity->save()) {
            throw new RuntimeException('Saving error.');
        }
    }

    public function remove(AuthorToBook $entity): void
    {
        if (!$entity->delete()) {
            throw new RuntimeException('Author To Book remove error');
        }
    }

    public function findAllByBookId(int $id): AuthorToBookCollection
    {
        return AuthorToBookCollection::createFromArray(AuthorToBook::find()->where(['book_id' => $id])->all());
    }

    public function getQueryTopAuthorByYear(int $year): ActiveQuery
    {
        return AuthorToBook::find()->select(['author_id', 'COUNT(*) AS book_count'])
            ->andWhere(['book_id' => $this->bookRepository->getQueryIdByYear($year)])
            ->groupBy('author_id')
            ->orderBy(['book_count' => SORT_DESC])
            ->limit(10);
    }
}