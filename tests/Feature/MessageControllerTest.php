<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Message;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\UploadedFile;
use function Pest\Laravel\{actingAs, get, post};

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('local');
    Log::spy();
});

/**
 * Verifica que el formulario se renderiza correctamente
 */
it('muestra el formulario de enviar mensajes', function () {
    $user = User::factory()->create();

    actingAs($user)
        ->get(route('messages.create'))
        ->assertStatus(200)
        ->assertSee('Enviar Mensaje')
        ->assertSee('Plataforma')
        ->assertSee('Destinatarios')
        ->assertSee('Mensaje');
});

/**
 * Envía un mensaje válido sin archivo
 */
it('permite enviar un mensaje válido sin archivo', function () {
    $user = User::factory()->create();

    $response = actingAs($user)
        ->post(route('messages.store'), [
            'platform'   => 'slack',
            'recipients' => ['user1, user2'],
            'content'    => 'Hola desde el test',
        ]);

    $response->assertRedirect(route('messages.create'))
             ->assertSessionHas('success');

    $this->assertDatabaseHas('messages', [
        'user_id'  => $user->id,
        'platform' => 'slack',
        'content'  => 'Hola desde el test',
    ]);
});

/**
 * Envía un mensaje con archivo adjunto
 */
it('permite enviar un mensaje con archivo adjunto', function () {
    $user = User::factory()->create();
    $file = UploadedFile::fake()->create('test.pdf', 100, 'application/pdf');

    $response = actingAs($user)
        ->post(route('messages.store'), [
            'platform'   => 'telegram',
            'recipients' => ['12345'],
            'content'    => 'Mensaje con archivo',
            'file'       => $file,
        ]);

    $response->assertRedirect(route('messages.create'))
             ->assertSessionHas('success');

    $this->assertDatabaseHas('messages', [
        'user_id'  => $user->id,
        'platform' => 'telegram',
        'content'  => 'Mensaje con archivo',
    ]);

    Storage::disk('local')->assertExists('messages/' . $file->hashName());
});

/**
 * Verifica las validaciones
 */
it('valida que los campos sean requeridos', function () {
    $user = User::factory()->create();

    $response = actingAs($user)
        ->post(route('messages.store'), []);

    $response->assertSessionHasErrors(['platform', 'recipients', 'content']);
});
