<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Mensajes Enviados') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if (session('success'))
                    <div class="mb-4 text-green-600">
                        {{ session('success') }}
                    </div>
                @endif

                <table id="messages-table" class="min-w-full text-sm text-left text-gray-600 dark:text-gray-300">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-300">
                        <tr>
                            <th class="px-4 py-2">ID</th>
                            <th class="px-4 py-2">Plataforma</th>
                            <th class="px-4 py-2">Destinatarios</th>
                            <th class="px-4 py-2">Contenido</th>
                            <th class="px-4 py-2">Archivo</th>
                            <th class="px-4 py-2">Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($messages as $message)
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <td class="px-4 py-2">{{ $message->id }}</td>
                                <td class="px-4 py-2">{{ ucfirst($message->platform) }}</td>
                                <td class="px-4 py-2">
                                    <ul class="list-disc list-inside">
                                        @foreach ($message->recipients as $recipient)
                                            <li>{{ $recipient }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="px-4 py-2">{{ $message->content }}</td>
                                <td class="px-4 py-2">
                                    @if ($message->file_path)
                                        <a href="{{ route('messages.file', basename($message->file_path)) }}" target="_blank">Ver archivo</a>
                                        <!-- <a href="{{ asset('storage/' . str_replace('storage/app/public/', '', $message->file_path)) }}" target="_blank" class="text-blue-500 underline">Ver archivo</a> -->
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td class="px-4 py-2">{{ $message->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- DataTables CDN --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#messages-table').DataTable({
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
                },
                pageLength: 10,
                order: [[0, "desc"]],
            });
        });
    </script>
</x-app-layout>
