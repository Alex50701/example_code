<?php

namespace app\Entities\UserSubscription;

use RuntimeException;

class UserSubscriptionRepository
{
    public function save(UserSubscription $entity): void
    {
        if (!$entity->save()) {
            throw new RuntimeException('Saving error.');
        }
    }

    public function existByUserIdAndAuthorId(int $userId, int $authorId): bool
    {
        return $this->find()->byAuthorId($authorId)->byUserId($userId)->exists();
    }

    public function findAllByAuthorIds(array $ids): UserSubscriptionCollection
    {
        return UserSubscriptionCollection::createFromArray($this->find()->byAuthorIds($ids)->all());
    }

    public function find(): UserSubscriptionQuery
    {
        return UserSubscription::find()->notDelete();
    }
}