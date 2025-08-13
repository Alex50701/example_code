<?php

namespace app\Entities\Book;

use app\components\Collection;

/**
 * @template-extends Collection<int, Book>
 */
class BookCollection extends Collection
{
    public function add(Book $book): void
    {
        $this->collection[] = $book;
    }
}