
@extends('layouts.app')
    @section('content')
        <div class="max-w-3xl mx-auto mt-8">
            <h1 class="text-2xl font-semibold mb-4">Grupos</h1>
            <a href="{{ route('groups.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Nuevo Grupo</a>
            <table class="w-full mt-6 bg-white shadow rounded">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="py-2 text-left">Nombre</th>
                        <th class="py-2 text-left">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ( $groups as $group )
                    <tr class="border-t">
                        <td class="p-2">{{ $group->name }}</td>
                        <td class="p-2 flex gap-2">
                            <a href="{{ route('groups.edit', $group->id) }}" class="text-blue-600 hover:underline">Editar</a>
                            <form action="{{ route('groups.delete', $group->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                                <a href="{{ route('contacts.show', $group->id) }}" class="text-green-600 hover:underline">Ver</a>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endsection