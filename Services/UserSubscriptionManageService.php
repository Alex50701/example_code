<?php

namespace app\Services;

use app\Entities\Author\AuthorRepository;
use app\Entities\UserSubscription\UserSubscription;
use app\Entities\UserSubscription\UserSubscriptionRepository;

class UserSubscriptionManageService
{

    public function __construct(
        private readonly AuthorRepository           $authorRepository,
        private readonly UserSubscriptionRepository $repository,
    )
    {
    }

    public function create(int $userId, int $authorId): UserSubscription
    {
        $author = $this->authorRepository->get($authorId);

        $subscription = UserSubscription::create(
            $userId,
            $author->id
        );

        $this->repository->save($subscription);

        return $subscription;

    }
}