<?php

namespace app\Entities\AuthorToBook;

use yii\db\ActiveRecord;

/**
 * @property int $book_id
 * @property int $author_id
 */
class AuthorToBook extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%authors_to_books}}';
    }

    public static function create(
        int $bookId,
        int $authorId,
    ): self
    {
        $authorToBook = new self();
        $authorToBook->book_id = $bookId;
        $authorToBook->author_id = $authorId;

        return $authorToBook;
    }
}