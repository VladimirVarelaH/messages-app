<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('platform'); // telegram, whatsapp, discord, slack
            $table->string('platform_id')->nullable(); // ID en la plataforma (chat_id, user_id, etc)
            $table->string('username')->nullable(); // @usuario o username de la plataforma
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('phone')->nullable(); // WhatsApp o si algún día lo usas en Telegram Business
            $table->timestamps();

            $table->index(['platform', 'platform_id']);
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
