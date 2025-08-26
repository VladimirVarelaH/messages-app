<?php

namespace App\Services\Contracts;

interface MessageServiceInterface
{
    public function sendMessage(string $recipient, string $content, ?string $filePath = null): bool;

    public function sendMassMessage(array $recipients, string $content, ?string $filePath = null): bool;
}
