<?php

namespace app\Entities\User;

use RuntimeException;

class UserRepository
{
    public function get(int $id): User
    {
        if (!$entity = User::findOne($id)) {
            throw new RuntimeException('User is not found.');
        }

        return $entity;
    }

    public function findAllByIds(array $ids): UserCollection
    {
        return UserCollection::createFromArray(User::find()->andWhere(['id' => $ids])->all());
    }
}