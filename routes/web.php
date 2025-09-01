<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/send', [MessageController::class, 'create'])->name('messages.create');
    Route::post('/send', [MessageController::class, 'store'])->name('messages.store');
    Route::get('/sent', [MessageController::class, 'sent'])->name('messages.sent');


    Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
    Route::post('/contacts/sync/telegram', [ContactController::class, 'syncTelegram'])->name('contacts.sync.telegram');

    Route::get('/file/{filename}', function ($filename) {
        $path = storage_path('app/private/messages/' . $filename);

        if (!file_exists($path)) {
            abort(404);
        }

        return response()->file($path);
    })->name('messages.file');
});

require __DIR__.'/auth.php';
