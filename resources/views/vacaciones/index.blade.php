@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold mb-4 text-gray-800">Paquetes Vacacionales</h1>
    
    <div class="bg-white p-6 rounded-lg shadow-md">
        <form action="{{ route('vacaciones.index') }}" method="GET" class="flex flex-wrap -mx-2">
            <div class="w-full md:w-1/3 px-2 mb-4 md:mb-0">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por título, país..." class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="w-full md:w-1/6 px-2 mb-4 md:mb-0">
                <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Precio min" class="w-full border border-gray-300 rounded p-2">
            </div>
            <div class="w-full md:w-1/6 px-2 mb-4 md:mb-0">
                <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Precio max" class="w-full border border-gray-300 rounded p-2">
            </div>
            <div class="w-full md:w-1/6 px-2">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200">
                    Filtrar
                </button>
            </div>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($vacaciones as $vacacion)
        <div class="bg-white rounded-lg shadow-lg overflow-hidden transition transform hover:-translate-y-1 hover:shadow-xl">
             @if($vacacion->fotos->count() > 0)
                <img src="{{ asset('storage/' . $vacacion->fotos->first()->ruta) }}" alt="{{ $vacacion->titulo }}" class="w-full h-48 object-cover">
            @else
                <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500">Sin imagen</div>
            @endif
            <div class="p-6">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded text-blue-600 bg-blue-200 uppercase last:mr-0 mr-1">
                        {{ $vacacion->tipo->nombre ?? 'General' }}
                    </span>
                    <span class="text-gray-600 text-sm"><i class="fas fa-map-marker-alt"></i> {{ $vacacion->pais }}</span>
                </div>
                <h5 class="text-xl font-bold mb-2">{{ $vacacion->titulo }}</h5>
                <p class="text-gray-700 text-base mb-4 truncate">{{ $vacacion->descripcion }}</p>
                <div class="flex items-center justify-between">
                    <span class="text-2xl font-bold text-gray-900">${{ $vacacion->precio }}</span>
                    <a href="{{ route('vacaciones.show', $vacacion) }}" class="bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-2 px-4 rounded">
                        Ver Detalles
                    </a>
                </div>
                 @auth
                    @if(Auth::user()->rol === 'admin' || Auth::user()->rol === 'advanced')
                    <div class="mt-4 flex space-x-2 border-t pt-2">
                         <a href="{{ route('vacaciones.edit', $vacacion) }}" class="text-yellow-600 hover:text-yellow-800 text-sm">Editar</a>
                         <form action="{{ route('vacaciones.destroy', $vacacion) }}" method="POST" onsubmit="return confirm('¿Borrar?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Eliminar</button>
                         </form>
                    </div>
                    @endif
                @endauth
            </div>
        </div>
    @endforeach
</div>

<div class="mt-12 mb-8">
    <div class="flex justify-center">
        <div class="flex space-x-2">
            @if($vacaciones->onFirstPage())
                <span class="px-4 py-2 rounded-lg bg-gray-200 text-gray-500 cursor-not-allowed">← Anterior</span>
            @else
                <a href="{{ $vacaciones->previousPageUrl() }}" class="px-4 py-2 rounded-lg bg-indigo-500 hover:bg-indigo-600 text-white font-semibold transition duration-200">← Anterior</a>
            @endif

            @for($i = 1; $i <= $vacaciones->lastPage(); $i++)
                @if($i == $vacaciones->currentPage())
                    <span class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-semibold">{{ $i }}</span>
                @else
                    <a href="{{ $vacaciones->url($i) }}" class="px-4 py-2 rounded-lg bg-gray-300 hover:bg-indigo-500 text-gray-800 hover:text-white font-semibold transition duration-200">{{ $i }}</a>
                @endif
            @endfor

            @if($vacaciones->hasMorePages())
                <a href="{{ $vacaciones->nextPageUrl() }}" class="px-4 py-2 rounded-lg bg-indigo-500 hover:bg-indigo-600 text-white font-semibold transition duration-200">Siguiente →</a>
            @else
                <span class="px-4 py-2 rounded-lg bg-gray-200 text-gray-500 cursor-not-allowed">Siguiente →</span>
            @endif
        </div>
    </div>
</div>
@endsection
