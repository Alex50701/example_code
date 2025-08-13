<?php

namespace app\models\Forms;

use app\Entities\Book\Book;
use app\Entities\Book\BookFile;
use yii\base\Model;
use yii\web\UploadedFile;

class BookForm extends Model
{
    public ?string $name = null;
    public ?int $createYear = null;
    public ?string $description = null;
    public ?string $isbn = null;
    /** @var UploadedFile[]|null */
    public ?array $mainPhoto = null;
    public ?array $authors = null;

    public function __construct(?Book $book = null, ?array $authors = null, ?BookFile $mainPhoto = null, array $config = [])
    {
        parent::__construct($config);

        if ($book !== null){
            $this->name = $book->name;
            $this->description = $book->description;
            $this->isbn = $book->isbn;
            $this->createYear = $book->create_year;
        }

        if ($authors !== null){
            $this->authors = $authors;
        }

        if ($mainPhoto !== null) {
            $this->mainPhoto = [$mainPhoto->getPatch()];
        }
    }


    public function rules(): array
    {
        return [
            [['name', 'mainPhoto', 'createYear', 'description', 'isbn', 'mainPhoto', 'authors'], 'required'],
            ['createYear', 'integer'],
            ['authors', 'each', 'rule' => ['integer', 'min' => 1,],],
            [
                ['mainPhoto'],
                'file',
                'skipOnEmpty' => true,
                'checkExtensionByMimeType' => false,
                'extensions' => 'jpg, jpeg, png',
                'maxSize' => 1024 * 1024 * 3,
                'tooBig' => 'Файл «{file}» слишком большой. Размер не должен превышать 3 МБ.',
                'maxFiles' => 0,
            ],
        ];
    }

    public function load($data, $formName = null): bool
    {
        $load = parent::load($data, $formName);
        if ($load) {
            $this->mainPhoto = UploadedFile::getInstances($this, 'mainPhoto');

            return true;
        }

        return false;
    }
}