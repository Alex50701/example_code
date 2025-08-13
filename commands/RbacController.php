<?php

namespace app\commands;

class RbacController
{
    public function actionInit()
    {
        $auth = \Yii::$app->authManager;

        $auth->removeAll();

        $viewBooks = $auth->createPermission('viewBooks');
        $viewBooks->description = 'Просмотр книг';
        $auth->add($viewBooks);

        $subscribe = $auth->createPermission('subscribe');
        $subscribe->description = 'Подписка на новые книги автора';
        $auth->add($subscribe);

        $manageBooks = $auth->createPermission('manageBooks');
        $manageBooks->description = 'Добавление, редактирование, удаление книг';
        $auth->add($manageBooks);

        $guest = $auth->createRole('guest');
        $auth->add($guest);
        $auth->addChild($guest, $viewBooks);
        $auth->addChild($guest, $subscribe);

        $user = $auth->createRole('user');
        $auth->add($user);
        $auth->addChild($user, $viewBooks);
        $auth->addChild($user, $subscribe);
        $auth->addChild($user, $manageBooks);
    }
}