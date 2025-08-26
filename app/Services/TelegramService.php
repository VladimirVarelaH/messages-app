<?php

namespace App\Services;

use App\Services\Contracts\MessageServiceInterface;

class TelegramService implements MessageServiceInterface
{
    public function sendMessage(string $recipient, string $content, ?string $filePath = null): bool
    {
        dump("📨 Enviando a {$recipient} por Telegram: {$content}");
        return true;
    }

    public function sendMassMessage(array $recipients, string $content, ?string $filePath = null): bool
    {
        foreach ($recipients as $recipient) {
            $this->sendMessage($recipient, $content, $filePath);
        }
        return true;
    }
}
