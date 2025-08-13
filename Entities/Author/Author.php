<?php

namespace app\Entities\Author;

use app\components\BaseActiveRecord;

/**
 * @property int $id
 * @property string $family
 * @property string $first_name
 * @property string $second_name
 */
final class Author extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%authors}}';
    }

    public static function find(): AuthorQuery
    {
        return new AuthorQuery(self::class);
    }

    public static function create(
        string $family,
        string $first_name,
        string $second_name,
    ): self
    {
        $author = new self();
        $author->family = $family;
        $author->first_name = $first_name;
        $author->second_name = $second_name;

        return $author;
    }

    public function edit(
        string $family,
        string $first_name,
        string $second_name,
    ): void
    {
        $this->family = $family;
        $this->first_name = $first_name;
        $this->second_name = $second_name;
    }

    public function getFIO():string
    {
        return $this->family . ' ' . $this->first_name . ' ' . $this->second_name;
    }
}