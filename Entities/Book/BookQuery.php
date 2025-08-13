<?php

namespace app\Entities\Book;

use yii\db\ActiveQuery;

class BookQuery extends ActiveQuery
{
    public function notDelete(): self
    {
        return $this->andWhere(['deleted_at' => null]);
    }

    public function byYear(int $year): self
    {
        return $this->andWhere(['create_year' => $year]);
    }
}