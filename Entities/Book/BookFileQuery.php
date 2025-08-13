<?php

namespace app\Entities\Book;

use yii\db\ActiveQuery;

class BookFileQuery extends ActiveQuery
{
    public function notDelete(): self
    {
        return $this->andWhere(['delete_at' => null]);
    }
}