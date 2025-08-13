<?php

namespace app\Services;

use app\Entities\Author\AuthorRepository;
use app\Entities\AuthorToBook\AuthorToBook;
use app\Entities\AuthorToBook\AuthorToBookRepository;
use app\Entities\Book\Book;
use app\Entities\Book\BookRepository;
use app\Entities\User\UserRepository;
use app\Entities\UserSubscription\UserSubscriptionRepository;
use app\interfaces\SMSProviderInterface;

class BookService
{

    public function __construct(
        private readonly BookRepository             $bookRepository,
        private readonly AuthorToBookRepository     $authorToBookRepository,
        private readonly UserSubscriptionRepository $userSubscriptionRepository,
        private readonly UserRepository             $userRepository,
        private readonly SMSProviderInterface       $SMSProvider,
        private readonly AuthorRepository           $authorRepository
    )
    {
    }

    public function sendNotifications(int $bookId): void
    {
        $book = $this->bookRepository->get($bookId);
        $authorsToBook = $this->authorToBookRepository->findAllByBookId($book->id);
        $usersSubscription = $this->userSubscriptionRepository->findAllByAuthorIds($authorsToBook->getAuthorsIds());
        $author = $this->authorRepository->findAllByIds($authorsToBook->getAuthorsIds());
        $users = $this->userRepository->findAllByIds($usersSubscription->getAllUsersIds());
        foreach ($users as $user) {
            $this->SMSProvider->sendSMS($user->phone, "Поступила новая книга от:" . $author->getFIO());
        }
    }
}