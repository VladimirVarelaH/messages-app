<?php

namespace App\Factories;

use App\Services\Contracts\MessageServiceInterface;
use App\Services\TelegramService;
use App\Services\WhatsAppService;
use App\Services\DiscordService;
use App\Services\SlackService;

class MessageServiceFactory
{
    public static function make(string $platform): MessageServiceInterface
    {
        return match($platform) {
            'telegram' => new TelegramService(),
            'whatsapp' => new WhatsAppService(),
            'discord'  => new DiscordService(),
            'slack'    => new SlackService(),
            default    => throw new \Exception("Plataforma no soportada: {$platform}"),
        };
    }
}
