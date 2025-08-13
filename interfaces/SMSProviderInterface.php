<?php

namespace app\interfaces;

interface SMSProviderInterface
{
    public function sendSMS(string $phone, string $message);
}