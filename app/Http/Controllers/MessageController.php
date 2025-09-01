<?php

namespace App\Http\Controllers;

use App\Factories\MessageServiceFactory;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;


class MessageController extends Controller
{

    public function store(Request $request)
    {
        Log::info('Iniciando envío de mensaje', [
            'platform' => $request->platform,
            'recipients' => $request->recipients,
            'has_file' => $request->hasFile('file'),
        ]);

        $request->validate([
            'platform' => 'required|in:telegram,whatsapp,discord,slack',
            'recipients' => 'required|array|min:1',
            'recipients.*' => 'string',
            'content' => 'required|string|max:500',
            'file' => 'nullable|file|max:10240',
        ]);

        // $recipients = array_map('trim', explode(',', $request->recipients[0]));
        // $request->merge(['recipients' => $recipients]);
        $recipients = $request->recipients;

        if (count($recipients) === 1 && str_contains($recipients[0], ',')) {
            // Si es un string separado por comas, divídelo
            $recipients = array_map('trim', explode(',', $recipients[0]));
        }

        $request->merge(['recipients' => $recipients]);



        $filePath = null;
        if ($request->hasFile('file')) {
            $storedPath = $request->file('file')->store('messages'); 
            $filePath = str_replace('\\', '/', storage_path('app/private/' . $storedPath));
            Log::info("Archivo guardado en storage", ['path' => $filePath]);
        }

        $service = MessageServiceFactory::make($request->platform);

        Log::info("Usando servicio", ['class' => get_class($service)]);

        $service->sendMassMessage($request->recipients, $request->content, $filePath);

        Log::info("Mensajes enviados, guardando en BD");

        Message::create([
            'user_id' => Auth::id(),
            'platform' => $request->platform,
            'recipients' => $request->recipients,
            'content' => $request->content,
            'file_path' => $filePath,
        ]);

        Log::info("Proceso completado OK");

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Mensaje enviado correctamente'], 200);
        }
        return redirect()->route('messages.create')->with('success', 'Mensaje enviado correctamente');
    }


    public function create()
    {
        return view('messages.send');
    }


    public function sent()
    {
        $messages = Message::where('user_id', Auth::id())
                        ->latest()
                        ->get();

        return view('messages.sent', compact('messages'));
    }



}
