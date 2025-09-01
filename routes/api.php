<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MessageController;

Route::post('/send', [MessageController::class, 'store'])->name('messages.api.store');
