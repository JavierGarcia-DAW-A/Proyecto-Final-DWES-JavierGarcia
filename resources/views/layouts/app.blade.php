<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Venta de Paquetes Vacacionales</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal">

    <nav class="bg-white shadow p-4 mb-4">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('vacaciones.index') }}" class="text-xl font-bold text-blue-600">Vacaciones Inc.</a>
            <div>
                @auth
                    <span class="mr-4">Hola, {{ Auth::user()->name }} ({{ Auth::user()->rol }})</span>
                    @if(Auth::user()->rol == 'admin' || Auth::user()->rol == 'advanced')
                        <a href="{{ route('vacaciones.create') }}" class="mr-4 text-green-600">Nuevo Paquete</a>
                    @endif
                    @if(Auth::user()->rol == 'admin')
                        <a href="{{ route('users.create_advanced') }}" class="mr-4 text-purple-600">Crear Avanzado</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-red-500">Salir</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="mr-4 text-blue-500">Login</a>
                    <a href="{{ route('register') }}" class="text-blue-500">Registro</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif
         @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

</body>
</html>
