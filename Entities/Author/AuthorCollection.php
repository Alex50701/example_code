<?php

namespace app\Entities\Author;

use app\components\Collection;
use yii\helpers\ArrayHelper;

/**
 * @template-extends Collection<int, Author>
 */
class AuthorCollection extends Collection
{
    public function add(Author $author): void
    {
        $this->collection[] = $author;
    }

    public function getFIO(): string
    {
        return implode(',', ArrayHelper::getColumn(
            $this->collection,
            static fn (Author $author) => $author->getFIO(),
        ));
    }
}