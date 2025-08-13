<?php

namespace app\Services;

use app\Entities\Author\Author;
use app\Entities\Author\AuthorRepository;
use app\models\Forms\AuthorForm;

class AuthorMangeService
{

    public function __construct(
        private readonly AuthorRepository $authorRepository
    )
    {
    }

    public function create(AuthorForm $form): Author
    {
        $author =  Author::create(
            (string)$form->family,
            (string)$form->firstName,
            (string)$form->secondName,
        );

        $this->authorRepository->save($author);

        return $author;
    }

    public function edit(int $id, AuthorForm $form): Author
    {
        $author = $this->authorRepository->get($id);

        $author->edit(
            (string)$form->family,
            (string)$form->firstName,
            (string)$form->secondName,
        );

        $this->authorRepository->save($author);

        return $author;
    }

    public function remove(int $id): void
    {
        $author = $this->authorRepository->get($id);

        $this->authorRepository->remove($author);
    }
}