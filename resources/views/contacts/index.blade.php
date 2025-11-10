    @extends ('layouts.app')
    @section('content')
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold">Lista de contactos</h1>
            <a href="{{ route('contacts.create') }}" class="bg-indigo-500 text-white px-4 py-2 rounded hover:bg-indigo-700"> u+ Nuevo contacto</a>
        </div>
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-200 text-gray-700">
                    <th class="border px-3 py-2 text-left">Nombre</th>
                    <th class="border px-3 py-2 text-left">Grupo</th>
                    <th class="border px-3 py-2 text-left">Correo</th>
                    <th class="border px-3 py-2 text-left">Acciones</th>

                </tr>
            </thead>
            <tbody>
                @forelse ($contacts as $contact)
                <tr class="hover:bg-gray-50">
                    <td class="border px-3 py-2">{{ $contact->name }}</td>
                    <td class="border px-3 py-2">{{ $contact->group->name ?? 'Sin grupo' }}</td>
                    <td class="border px-3 py-2">{{ $contact->email ?? '-' }}</td>
                    <td class="border px-3 py-2">
                        <a href= "{{ route ('contacts.edit', $contact->id) }}"class="text-blue-600 hover:underline mr-2">Editar</a>
                        <form action="{{ route('contacts.delete', $contact->id) }}" method="POST" class="inline-block" onsubmit="return confirm ('eliminar este contacto?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover: underline">Eliminar</button>
                            <a href= "{{ route ('contacts.show', $contact->id) }}"class="text-green-600 hover:underline mr-2">Ver</a>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-gray-500">
                        No hay contactos registrados
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

@endsection