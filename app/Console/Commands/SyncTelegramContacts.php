<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Contact;

class SyncTelegramContacts extends Command
{
    protected $signature = 'sync:telegram-contacts';
    protected $description = 'Sincroniza usuarios de Telegram que hayan interactuado con el bot';

    public function handle()
    {
        $botToken = config('services.telegram.bot_token');

        $response = Http::get("https://api.telegram.org/bot{$botToken}/getUpdates");

        if ($response->failed()) {
            $this->error('Error al obtener actualizaciones de Telegram.');
            return 1;
        }

        $updates = $response->json('result');

        $count = 0;

        foreach ($updates as $update) {
            if (!isset($update['message']['from'])) {
                continue;
            }

            $from = $update['message']['from'];
            $this->line("Processing user: {$from['id']} - " . 
                ($from['username'] ?? 'N/A') . 
                " (" . ($from['first_name'] ?? 'N/A') . ")"
            );

            Contact::updateOrCreate(
                [
                    'platform' => 'telegram',
                    'platform_id' => $from['id'],
                ],
                [
                    'username' => $from['username'] ?? null,
                    'first_name' => $from['first_name'] ?? null,
                    'last_name' => $from['last_name'] ?? null,
                    'phone' => null, // Telegram no proporciona teléfono
                ]
            );

            $count++;
        }

        $this->info("Se sincronizaron {$count} usuarios desde Telegram.");
        return 0;
    }
}
