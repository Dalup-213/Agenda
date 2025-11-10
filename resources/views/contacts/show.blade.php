@extends ('layouts.app')
@section('content')
<div class="max-w-lg mx-auto bg-white shadow-md rounded-lg p-6">
   <h1 class="text-2xl font-semibold mb-4">{{ $contact->name}}</h1>
   <p class="font-semibold mb-4">Nombre: <span>{{ $contact->name}}</span></p>
   <p class="font-semibold mb-4">Correo: <span>{{ $contact->email}}</span></p>
   <p class="font-semibold mb-4">Direccion: <span>{{ $contact->address}}</span></p>
<p class="font-semibold mb-4">Grupo: <span>{{ $contact->group->name}}</span></p>
<p class="font-semibold mb-4">Telefono: </p>
@foreach ($phones as $phone)
<p>{{ $phone->number }}</p>
@endforeach
<div class="flex jistify-end space-x-3">
    <a href="{{ route('contacts.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded">volver</a>
        <a href="{{ route('contacts.edit', $contact->id) }}" class="text-white bg-indigo-600 px-4 py-2 rounded">Editar</a>
</div>
@endsection