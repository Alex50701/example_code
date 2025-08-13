<?php

namespace app\Entities\Author;

use app\Entities\AuthorToBook\AuthorToBookRepository;
use RuntimeException;

class AuthorRepository
{

    public function __construct(
        private readonly AuthorToBookRepository $authorToBookRepository
    )
    {
    }

    public function findAll():AuthorCollection
    {
        return AuthorCollection::createFromArray($this->find()->all());
    }

    public function findAllByIds(array $ids):AuthorCollection
    {
        return AuthorCollection::createFromArray($this->find()->andWhere(['id' => $ids])->all());
    }


    public function save(Author $entity): void
    {
        if (!$entity->save()) {
            throw new RuntimeException('Saving error.');
        }
    }

    public function get(int $id): Author
    {
        if (!$entity = Author::findOne($id)) {
            throw new RuntimeException('Author is not found.');
        }

        return $entity;
    }

    public function remove(Author $entity): void
    {
        if (!$entity->delete()) {
            throw new RuntimeException('Author remove error');
        }
    }

    public function findTop10byYear(int $year):AuthorCollection
    {
        return AuthorCollection::createFromArray(
            $this->find()
                ->innerJoin(['sub' => $this->authorToBookRepository->getQueryTopAuthorByYear($year)])
                ->groupBy(['id'])
                ->all()
        );
    }

    public function find(): AuthorQuery
    {
        return Author::find()->notDelete();
    }
}