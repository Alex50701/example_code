<?php

namespace app\Providers;

use app\interfaces\SMSProviderInterface;

class Smspilot implements SMSProviderInterface
{

    public function sendSMS(string $phone, string $message)
    {
        // TODO: Implement sendSMS() method.
    }
}