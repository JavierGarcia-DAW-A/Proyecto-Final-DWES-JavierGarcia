@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-6">Nuevo Paquete Vacacional</h1>

    <form action="{{ route('vacaciones.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Título</label>
            <input type="text" name="titulo" value="{{ old('titulo') }}" class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Descripción</label>
            <textarea name="descripcion" rows="4" class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('descripcion') }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Precio</label>
                <input type="number" step="0.01" name="precio" value="{{ old('precio') }}" class="w-full p-2 border rounded">
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">País</label>
                <input type="text" name="pais" value="{{ old('pais') }}" class="w-full p-2 border rounded">
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Tipo</label>
            <select name="tipo_id" class="w-full p-2 border rounded">
                @foreach($tipos as $tipo)
                    <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Fotos</label>
            <input type="file" name="fotos[]" multiple class="w-full p-2 border rounded">
            <p class="text-xs text-gray-500 mt-1">Puedes seleccionar múltiples archivos.</p>
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition duration-200">
            Crear Paquete
        </button>
    </form>
</div>
@endsection
