<?php

namespace app\Entities\UserSubscription;

use app\components\BaseActiveRecord;

/**
 * @property int $id
 * @property int $user_id
 * @property int $author_id
 */
class UserSubscription extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%users_subscriptions}}';
    }

    public static function find(): UserSubscriptionQuery
    {
        return new UserSubscriptionQuery(self::class);
    }

    public static function create(
        int $userId,
        int $authorId
    ): self
    {
        $subscription = new self();
        $subscription->user_id = $userId;
        $subscription->author_id = $authorId;

        return $subscription;
    }
}