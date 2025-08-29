<?php

namespace App\Services;

use App\Services\Contracts\MessageServiceInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;

class SlackService implements MessageServiceInterface
{
    public function __construct()
    {
        // No necesitamos token ni llamadas externas
    }

    public function sendMessage(string $recipient, string $content, ?string $filePath = null): bool
    {
        Log::info("Simulando envío de mensaje a Slack", [
            'recipient' => $recipient,
            'has_file' => $filePath !== null,
            'file_path' => $filePath,
            'file_exists' => $filePath ? File::exists($filePath) : false,
        ]);

        // Aquí solo retornamos true, indicando que "se envió"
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
