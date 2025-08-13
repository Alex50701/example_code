<?php

namespace app\Entities\UserSubscription;

use yii\db\ActiveQuery;

class UserSubscriptionQuery extends ActiveQuery
{
    public function notDelete(): self
    {
        return $this->andWhere(['deleted_at' => null]);
    }

    public function byAuthorId(int $id): self
    {
        return $this->andWhere(['author_id' => $id]);
    }

    public function byAuthorIds(array $ids): self
    {
        return $this->andWhere(['author_id' => $ids]);
    }

    public function byUserId(int $id): self
    {
        return $this->andWhere(['user_id' => $id]);
    }
}