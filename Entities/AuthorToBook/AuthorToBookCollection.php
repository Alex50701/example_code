<?php

namespace app\Entities\AuthorToBook;

use app\components\Collection;
use yii\helpers\ArrayHelper;

/**
 * @template-extends Collection<int, AuthorToBook>
 */
class AuthorToBookCollection extends Collection
{
    public function add(AuthorToBook $authorToBook): void
    {
        $this->collection[] = $authorToBook;
    }

    public function getAuthorsIds():array
    {
        return ArrayHelper::getColumn(
            $this->collection,
            static fn (AuthorToBook $authorToBook) => $authorToBook->author_id,
        );
    }
}