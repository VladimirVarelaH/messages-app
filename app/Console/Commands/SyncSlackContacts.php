<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Contact;

class SyncSlackContacts extends Command
{
    protected $signature = 'sync:slack-contacts';
    protected $description = 'Sincroniza usuarios y canales de Slack en el workspace';

    public function handle()
    {
        $token = config('services.slack.bot_token');
        $this->info("Using token: $token");

        // 1. Obtener usuarios
        $response = Http::withToken($token)->get("https://slack.com/api/users.list");

        if ($response->failed() || !$response->json('ok')) {
            $this->error('Error al obtener usuarios de Slack.');
            return 1;
        }

        $members = $response->json('members');
        $countUsers = 0;

        foreach ($members as $member) {
            if ($member['is_bot'] || $member['deleted']) {
                continue;
            }

            $this->line("Processing user: {$member['id']} - " . ($member['name'] ?? 'N/A'));

            Contact::updateOrCreate(
                [
                    'platform' => 'slack_user',
                    'platform_id' => $member['id'],
                ],
                [
                    'username'   => $member['name'] ?? null,
                    'first_name' => $member['profile']['first_name'] ?? null,
                    'last_name'  => $member['profile']['last_name'] ?? null,
                    'phone'      => $member['profile']['phone'] ?? null,
                ]
            );

            $countUsers++;
        }

        $this->info("Se sincronizaron {$countUsers} usuarios desde Slack.");

        // 2. Obtener canales
        $responseChannels = Http::withToken($token)->get("https://slack.com/api/conversations.list", [
            'types' => 'public_channel,private_channel',
            'limit' => 1000,
        ]);

        if ($responseChannels->failed() || !$responseChannels->json('ok')) {
            $this->error('Error al obtener canales de Slack.');
            return 1;
        }

        $channels = $responseChannels->json('channels');
        $countChannels = 0;

        foreach ($channels as $channel) {
            $this->line("Processing channel: {$channel['id']} - " . ($channel['name'] ?? 'N/A'));

            Contact::updateOrCreate(
                [
                    'platform' => 'slack_channel',
                    'platform_id' => $channel['id'],
                ],
                [
                    'username'   => $channel['name'] ?? null,
                    'first_name' => null,
                    'last_name'  => null,
                    'phone'      => null,
                ]
            );

            $countChannels++;
        }

        $this->info("Se sincronizaron {$countChannels} canales desde Slack.");

        return 0;
    }
}
