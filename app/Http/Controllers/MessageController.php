<?php

namespace App\Http\Controllers;

use App\Factories\MessageServiceFactory;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function store(Request $request)
    {
        $recipients = array_map('trim', explode(',', $request->recipients[0]));
        $request->merge(['recipients' => $recipients]);
        
        $request->validate([
            'platform' => 'required|in:telegram,whatsapp,discord,slack',
            'recipients' => 'required|array|min:1',
            'recipients.*' => 'string',
            'content' => 'required|string|max:500',
            'file' => 'nullable|file|max:10240',
        ]);

        $filePath = $request->hasFile('file') 
            ? $request->file('file')->store('messages') 
            : null;

        // Usar el Factory
        $service = MessageServiceFactory::make($request->platform);

        // Enviar mensajes
        $service->sendMassMessage($request->recipients, $request->content, $filePath);

        // Guardar en BD
        Message::create([
            'user_id' => Auth::id(),
            'platform' => $request->platform,
            'recipients' => $request->recipients,
            'content' => $request->content,
            'file_path' => $filePath,
        ]);

        return redirect()->route('sent.index')->with('success', 'Mensaje enviado correctamente');
    }
}
