<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class MailFailureLogger
{
    public function log(string $event, array $context, TransportExceptionInterface $exception): void
    {
        $message = $exception->getMessage();

        foreach ([
            config('mail.mailers.smtp.username'),
            config('mail.mailers.smtp.password'),
        ] as $secret) {
            if (is_string($secret) && $secret !== '') {
                $message = str_replace($secret, '[redacted]', $message);
            }
        }

        Log::error($event, $context + [
            'exception' => $exception::class,
            'message' => $message,
        ]);
    }
}
