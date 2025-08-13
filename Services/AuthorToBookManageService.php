<?php

namespace app\Services;

use app\Entities\AuthorToBook\AuthorToBook;
use app\Entities\AuthorToBook\AuthorToBookRepository;

class AuthorToBookManageService
{


    public function __construct(
        private readonly AuthorToBookRepository $authorToBookRepository
    )
    {
    }

    public function create(array $authors, int $bookId): void
    {
        foreach ($authors as $authorId) {
            $authorToBook = AuthorToBook::create(
                $bookId,
                $authorId,
            );

            $this->authorToBookRepository->save($authorToBook);
        }

    }

    public function edit(array $authors, int $bookId): void
    {
        $authorOld = $this->authorToBookRepository->findAllByBookId($bookId);
        foreach ($authorOld as $author) {
            $this->remove($author);
        }

        foreach ($authors as $authorId) {
            $authorToBook =  AuthorToBook::create(
                $bookId,
                $authorId,
            );

            $this->authorToBookRepository->save($authorToBook);
        }

    }

    public function remove(AuthorToBook $authorToBook): void
    {
        $this->authorToBookRepository->remove($authorToBook);
    }
}