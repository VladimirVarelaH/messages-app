<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Redirect;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = \App\Models\Contact::where('platform', 'telegram')->latest()->get();
        return view('contacts.index', compact('contacts'));
    }

    public function syncTelegram()
    {
        // Ejecutar el comando Artisan
        Artisan::call('sync:telegram-contacts');

        return Redirect::route('contacts.index')
            ->with('success', 'Se ejecutó la sincronización de contactos de Telegram.');
    }
}
