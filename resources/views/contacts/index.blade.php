<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Contactos') }}
        </h2>
        <br>
        <a href="https://t.me/mediamobbot" target="_blank">
            Register new contact
        </a>

        <form method="POST" action="{{ route('contacts.sync.telegram') }}" class="inline">
            @csrf
            <button type="submit">
                Sync Telegram Contacts
            </button>
        </form>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if(session('success'))
                    <div class="mb-4 text-green-600">
                        {{ session('success') }}
                    </div>
                @endif

                <table id="contacts-table" class="min-w-full text-sm text-left text-gray-600 dark:text-gray-300">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-300">
                        <tr>
                            <th class="px-4 py-2">ID</th>
                            <th class="px-4 py-2">Plataforma</th>
                            <th class="px-4 py-2">Plataforma ID</th>
                            <th class="px-4 py-2">Username</th>
                            <th class="px-4 py-2">Nombre</th>
                            <th class="px-4 py-2">Apellido</th>
                            <th class="px-4 py-2">Teléfono</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($contacts as $contact)
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <td class="px-4 py-2">{{ $contact->id }}</td>
                                <td class="px-4 py-2">{{ $contact->platform }}</td>
                                <td class="px-4 py-2">{{ $contact->platform_id }}</td>
                                <td class="px-4 py-2">{{ $contact->username }}</td>
                                <td class="px-4 py-2">{{ $contact->first_name }}</td>
                                <td class="px-4 py-2">{{ $contact->last_name }}</td>
                                <td class="px-4 py-2">{{ $contact->phone }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Scripts DataTables desde CDN --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            $('#contacts-table').DataTable({
                language: { url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" },
                pageLength: 10,
                order: [[0, "desc"]],
            });
        });
    </script>
</x-app-layout>
