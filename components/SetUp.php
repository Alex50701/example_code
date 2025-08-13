<?php

namespace app\components;

use app\interfaces\SMSProviderInterface;
use app\Providers\Smspilot;
use yii\base\BootstrapInterface;

final class SetUp implements BootstrapInterface
{
    public function bootstrap($app): void
    {
        $container = \Yii::$container;

        $container->setSingleton(
            SMSProviderInterface::class,
            static fn () => new Smspilot()
        );
    }
}
