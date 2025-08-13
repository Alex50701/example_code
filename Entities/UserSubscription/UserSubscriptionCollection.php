<?php

namespace app\Entities\UserSubscription;

use app\components\Collection;
use yii\helpers\ArrayHelper;

class UserSubscriptionCollection extends Collection
{
    public function add(UserSubscription $userSubscription): void
    {
        $this->collection[] = $userSubscription;
    }

    public function getAllUsersIds(): array
    {
        return array_unique(ArrayHelper::getColumn(
            $this->collection,
            static fn (UserSubscription $userSubscription) => $userSubscription->user_id,
        ));

    }
}