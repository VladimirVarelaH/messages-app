<?php

namespace App\Services;

use App\Services\Contracts\MessageServiceInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;

class SlackService implements MessageServiceInterface
{
    protected string $botToken;

    public function __construct()
    {
        $this->botToken = config('services.slack.bot_token');
    }

    public function sendMessage(string $recipient, string $content, ?string $filePath = null): bool
    {
        Log::info("Enviando mensaje a Slack", [
            'recipient' => $recipient,
            'has_file' => $filePath !== null,
            'file_path' => $filePath,
            'file_exists' => $filePath ? File::exists($filePath) : false,
        ]);

        // Si es un DM y empieza con 'D', abrimos la conversación
        if (str_starts_with($recipient, 'D')) {
            $dmResponse = Http::withToken($this->botToken)
                ->post('https://slack.com/api/conversations.open', [
                    'users' => substr($recipient, 1) // quitar la D inicial
                ]);

            if ($dmResponse->failed() || !$dmResponse->json('ok')) {
                Log::error("Error abriendo conversación DM", ['response' => $dmResponse->json()]);
                return false;
            }

            $recipient = $dmResponse->json('channel.id');
            Log::info("Conversación DM abierta", ['channel_id' => $recipient]);
        }

        // Si hay archivo → usamos files.upload
        if ($filePath && File::exists($filePath)) {
            $url = "https://slack.com/api/files.upload";

            $response = Http::withToken($this->botToken)
                ->asMultipart()
                ->attach('file', file_get_contents($filePath), basename($filePath))
                ->post($url, [
                    'channels' => $recipient,
                    'initial_comment' => $content,
                ]);

            Log::info("Respuesta Slack (files.upload)", [
                'status' => $response->status(),
                'body'   => $response->json(),
            ]);

            return $response->successful() && $response->json('ok') === true;
        }

        // Si no hay archivo → enviamos solo texto
        $url = "https://slack.com/api/chat.postMessage";
        $payload = [
            'channel' => $recipient,
            'text'    => $content,
        ];

        $response = Http::withToken($this->botToken)->post($url, $payload);

        Log::info("Respuesta Slack (chat.postMessage)", [
            'status' => $response->status(),
            'body'   => $response->json(),
        ]);

        return $response->successful() && $response->json('ok') === true;
    }



    public function sendMassMessage(array $recipients, string $content, ?string $filePath = null): bool
    {
        foreach ($recipients as $recipient) {
            $this->sendMessage($recipient, $content, $filePath);
        }
        return true;
    }
}
