<?php

namespace app\models\Forms;

use app\Entities\Author\Author;
use yii\base\Model;

class AuthorForm extends Model
{
    public ?string $family = null;
    public ?string $firstName = null;
    public ?string $secondName = null;

    public function __construct(Author $author = null, $config = [])
    {
        parent::__construct($config);
        if ($author !== null){
            $this->family = $author->family;
            $this->firstName = $author->first_name;
            $this->secondName = $author->second_name;
        }
    }


    public function rules(): array
    {
        return [
            [['family', 'firstName', 'secondName'], 'required'],
            [['family', 'firstName', 'secondName'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'firstName' => 'Имя',
            'family' => 'Фамилия',
            'secondName' => 'Отчество',
        ];
    }
}