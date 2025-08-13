<?php

namespace app\Entities\Author;

use app\components\BaseActiveRecord;
use yii\db\ActiveQuery;

class AuthorQuery extends ActiveQuery
{
    public function notDelete(): self
    {
        return $this->andWhere(['deleted_at' => null]);
    }
}