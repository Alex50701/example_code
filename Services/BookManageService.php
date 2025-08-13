<?php

namespace app\Services;

use app\Entities\Book\Book;
use app\Entities\Book\BookRepository;
use app\Entities\UserSubscription\UserSubscription;
use app\Entities\UserSubscription\UserSubscriptionRepository;
use app\models\Forms\BookForm;

class BookManageService
{
    public function __construct(
        private readonly BookRepository            $bookRepository,
        private readonly BookFileManageService     $bookFileManageService,
        private readonly AuthorToBookManageService $authorToBookManageService,
        private readonly BookService               $bookService
    )
    {
    }

    public function create(BookForm $form): Book
    {
        $transaction = \Yii::$app->db->beginTransaction();

        try {
            $book = Book::create(
                (string)$form->name,
                (int)$form->createYear,
                (string)$form->description,
                (string)$form->isbn,
            );

            $this->bookRepository->save($book);

            foreach ($form->mainPhoto as $photo) {
                $this->bookFileManageService->create($book, $photo);
            }

            $this->authorToBookManageService->create($form->authors, $book->id);
        } catch (\Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }

        $this->bookService->sendNotifications($book->id);

        return $book;
    }

    public function edit(int $id, BookForm $form): Book
    {

        $book = $this->bookRepository->get($id);
        $book->edit(
            (string)$form->name,
            (int)$form->createYear,
            (string)$form->description,
            (string)$form->isbn,
        );

        $transaction = \Yii::$app->db->beginTransaction();

        try {
            $this->bookRepository->save($book);

            $this->bookFileManageService->edit($book, $form->mainPhoto);
            $this->authorToBookManageService->edit($form->authors, $book->id);

            return $book;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    public function remove(int $id): void
    {
        $book = $this->bookRepository->get($id);

        $this->bookRepository->remove($book);
    }
}