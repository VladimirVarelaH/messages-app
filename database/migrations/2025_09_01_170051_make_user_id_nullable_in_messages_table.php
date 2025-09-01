<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            // SQLite no permite modificar columnas fácilmente,
            // así que vamos a dropear la foreign key
            $table->dropForeign(['user_id']);
        });

        // Alterar la columna a nullable con SQL crudo (solo para SQLite)
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys=off;');
            DB::statement('CREATE TABLE messages_backup AS SELECT * FROM messages;');
            DB::statement('DROP TABLE messages;');
            DB::statement('CREATE TABLE messages (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NULL,
                platform VARCHAR NOT NULL,
                recipients JSON NOT NULL,
                content TEXT NOT NULL,
                file_path VARCHAR NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                deleted_at DATETIME NULL,
                FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
            );');
            DB::statement('INSERT INTO messages (id, user_id, platform, recipients, content, file_path, created_at, updated_at, deleted_at)
                           SELECT id, user_id, platform, recipients, content, file_path, created_at, updated_at, deleted_at FROM messages_backup;');
            DB::statement('DROP TABLE messages_backup;');
            DB::statement('PRAGMA foreign_keys=on;');
        } else {
            Schema::table('messages', function (Blueprint $table) {
                $table->foreignId('user_id')
                      ->nullable()
                      ->constrained()
                      ->onDelete('cascade')
                      ->change();
            });
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            // En SQLite lo revertimos creando de nuevo con NOT NULL
            DB::statement('PRAGMA foreign_keys=off;');
            DB::statement('CREATE TABLE messages_backup AS SELECT * FROM messages;');
            DB::statement('DROP TABLE messages;');
            DB::statement('CREATE TABLE messages (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                platform VARCHAR NOT NULL,
                recipients JSON NOT NULL,
                content TEXT NOT NULL,
                file_path VARCHAR NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                deleted_at DATETIME NULL,
                FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
            );');
            DB::statement('INSERT INTO messages (id, user_id, platform, recipients, content, file_path, created_at, updated_at, deleted_at)
                           SELECT id, user_id, platform, recipients, content, file_path, created_at, updated_at, deleted_at FROM messages_backup;');
            DB::statement('DROP TABLE messages_backup;');
            DB::statement('PRAGMA foreign_keys=on;');
        } else {
            Schema::table('messages', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
                $table->foreignId('user_id')
                      ->constrained()
                      ->onDelete('cascade')
                      ->change();
            });
        }
    }
};
