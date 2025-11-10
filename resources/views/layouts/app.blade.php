<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda de Contactos</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-900">
    <nav class="bg-indigo-600 text-white px-6 py-4 shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('contacts.index') }}" class="text-xl font-semibold">
                Agenda
            </a>
            <div class="space-x-4">
                <a href="{{ route('contacts.index') }}" class="hover:underline">Contactos</a>
                <a href="{{ route('groups.index') }}" class="hover:underline">Grupos</a>
            </div>
        </div>
    </nav>
    <main class="container mx-auto mt-6 px-4">
        @if (session('success'))
            <div class="bg-green-100 border border-green-300 text-green-800 p-4 mb-4 rounded">
            {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-800 p-4 mb-4 rounded">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>