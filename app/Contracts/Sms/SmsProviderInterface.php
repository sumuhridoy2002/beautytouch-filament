<?php

namespace App\Contracts\Sms;

interface SmsProviderInterface
{
    public function send(string $phone, string $message): bool;
}
