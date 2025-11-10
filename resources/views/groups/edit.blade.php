@extends('layouts.app')
@section('content')
<div class="max-w-lg mx-auto bg-white shadow-lg p-6 rounded-lg">
    <h1 class="text-2xl font-semibold mb-4 text-center">Editar Grupo</h1>
    <form action="{{ route('groups.update', $group->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label for="name" class="block mb-2 font-medium text-gray-700">Nombre del Grupo: </label>
            <input type="text" name="name" id="name" value="{{ old('name', $group->name) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-600" placeholder="Ej. Familia, trabajo, amigos" required>
        </div>
        <div class="flex justify-end space-x-3">
            <a href="{{ route('groups.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300 transition">Cancelar</a>
            <button type="submit" class="bg-indigo-700 text-white px-4 py-2 rounded hover:bg-indigo-800 transition">Actualizar</button>
        </div>
@endsection