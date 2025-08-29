<?php

namespace App\Services;

use App\Services\Contracts\MessageServiceInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class TelegramService implements MessageServiceInterface
{
    protected string $botToken;

    public function __construct()
    {
        $this->botToken = config('services.telegram.bot_token');
    }

    public function sendMessage(string $recipient, string $content, ?string $filePath = null): bool
    {
        Log::info("Enviando mensaje a Telegram", [
            'recipient' => $recipient,
            'has_file' => $filePath !== null,
            'file_path' => $filePath,
            'file_exists' => $filePath ? File::exists($filePath) : false,
        ]);

        if ($filePath && File::exists($filePath)) {
            $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
            Log::debug("Detectado archivo", ['ext' => $extension]);

            if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                $url = "https://api.telegram.org/bot{$this->botToken}/sendPhoto";
                Log::debug("Usando endpoint sendPhoto", ['url' => $url]);
                $response = Http::attach(
                    'photo', file_get_contents($filePath), basename($filePath)
                )->post($url, [
                    'chat_id' => $recipient,
                    'caption' => $content,
                    'parse_mode' => 'HTML',
                ]);
            } else {
                $url = "https://api.telegram.org/bot{$this->botToken}/sendDocument";
                Log::debug("Usando endpoint sendDocument", ['url' => $url]);
                $response = Http::attach(
                    'document', file_get_contents($filePath), basename($filePath)
                )->post($url, [
                    'chat_id' => $recipient,
                    'caption' => $content,
                    'parse_mode' => 'HTML',
                ]);
            }
        } else {
            $url = "https://api.telegram.org/bot{$this->botToken}/sendMessage";
            Log::debug("Usando endpoint sendMessage", ['url' => $url]);
            $response = Http::post($url, [
                'chat_id' => $recipient,
                'text' => $content,
                'parse_mode' => 'HTML',
            ]);
        }

        Log::info("Respuesta Telegram", [
            'status' => $response->status(),
            'body' => $response->json(),
        ]);

        return $response->successful();
    }

    public function sendMassMessage(array $recipients, string $content, ?string $filePath = null): bool
    {
        foreach ($recipients as $recipient) {
            $this->sendMessage($recipient, $content, $filePath);
        }
        return true;
    }
}
