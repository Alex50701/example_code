<?php

namespace app\Entities\Book;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $book_id
 * @property string $file_path
 * @property string $file_name
 * @property string $file_extension
 * @property int $file_size
 * @property ?string $deleted_at
 */
class BookFile extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%books_files}}';
    }

    public static function find(): BookFileQuery
    {
        return new BookFileQuery(self::class);
    }

    public static function create(
        int    $bookId,
        string $path,
        string $fileName,
        string $fileExtension,
        int    $fileSize
    ): self
    {
        $file = new self();
        $file->book_id = $bookId;
        $file->file_path = $path;
        $file->file_name = $fileName;
        $file->file_extension = $fileExtension;
        $file->file_size = $fileSize;

        return $file;
    }

    public function getPatch(): string
    {
        return $this->file_path . $this->file_name;
    }
}