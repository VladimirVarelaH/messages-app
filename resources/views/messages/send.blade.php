<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Enviar Mensaje') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if ($errors->any())
                    <div class="mb-4">
                        <ul class="text-red-600 list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="mb-4 text-green-600">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('messages.store') }}" enctype="multipart/form-data">
                    @csrf

                    <!-- Plataforma -->
                    <div class="mb-4">
                        <label for="platform" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Plataforma</label>
                        <select name="platform" id="platform" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">-- Selecciona una opción --</option>
                            <option value="telegram">Telegram</option>
                            <option value="whatsapp">WhatsApp</option>
                            <option value="discord">Discord</option>
                            <option value="slack">Slack</option>
                        </select>
                    </div>

                    <!-- Destinatarios -->
                    <div class="mb-4">
                        <label for="recipients" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Destinatarios</label>
                        <textarea name="recipients[]" id="recipients" rows="2" placeholder="Ej: user1, user2, user3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                        <p class="text-xs text-gray-500 mt-1">Separar los destinatarios con comas.</p>
                    </div>

                    <!-- Mensaje -->
                    <div class="mb-4">
                        <label for="content" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Mensaje</label>
                        <textarea name="content" id="content" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Escribe tu mensaje aquí..."></textarea>
                    </div>

                    <!-- Archivo opcional -->
                    <div class="mb-4">
                        <label for="file" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Adjuntar archivo (opcional)</label>
                        <input type="file" name="file" id="file" class="mt-1 block w-full text-sm text-gray-500">
                        <p class="text-xs text-gray-500 mt-1">Máx: 10MB</p>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md shadow hover:bg-blue-700">
                            Enviar
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
