@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-6 text-purple-700">Crear Usuario Avanzado</h1>

    <form action="{{ route('users.store_advanced') }}" method="POST">
        @csrf
        
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Nombre</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full p-2 border rounded">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full p-2 border rounded">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Contraseña</label>
            <input type="password" name="password" class="w-full p-2 border rounded">
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Confirmar Contraseña</label>
            <input type="password" name="password_confirmation" class="w-full p-2 border rounded">
        </div>

        <button type="submit" class="w-full bg-purple-600 text-white font-bold py-2 px-4 rounded hover:bg-purple-700">
            Crear Usuario
        </button>
    </form>
</div>
@endsection
