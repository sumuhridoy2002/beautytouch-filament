<?php

namespace App\Services\Sms;

use App\Contracts\Sms\SmsProviderInterface;
use Illuminate\Support\Facades\Log;

class LogSmsProvider implements SmsProviderInterface
{
    public function send(string $phone, string $message): bool
    {
        Log::info('SMS sent', [
            'phone' => $phone,
            'message' => $message,
        ]);

        return true;
    }
}
