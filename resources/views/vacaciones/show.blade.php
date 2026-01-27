@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-lg overflow-hidden">
    <div class="md:flex">
        <!-- Gallery Section -->
        <div class="md:w-1/2 p-4">
            @if($vacacion->fotos->count() > 0)
                <div class="mb-4">
                    <img src="{{ asset('storage/' . $vacacion->fotos->first()->ruta) }}" class="w-full h-auto rounded-lg shadow-md" alt="Main Image">
                </div>
                <div class="grid grid-cols-4 gap-2">
                    @foreach($vacacion->fotos as $foto)
                         <img src="{{ asset('storage/' . $foto->ruta) }}" class="w-full h-20 object-cover rounded cursor-pointer border hover:border-blue-500">
                    @endforeach
                </div>
            @else
                <div class="w-full h-64 bg-gray-200 flex items-center justify-center text-gray-500">No images available</div>
            @endif
        </div>
        
        <!-- Info Section -->
        <div class="md:w-1/2 p-8">
             <div class="uppercase tracking-wide text-sm text-indigo-500 font-semibold">{{ $vacacion->tipo->nombre ?? 'Paquete' }}</div>
             <h1 class="block mt-1 text-lg leading-tight font-medium text-black text-3xl">{{ $vacacion->titulo }}</h1>
             <p class="mt-2 text-gray-600"><span class="font-bold">País:</span> {{ $vacacion->pais }}</p>
             <p class="mt-4 text-gray-500">{{ $vacacion->descripcion }}</p>
             
             <div class="mt-8">
                 <span class="text-4xl font-bold text-gray-900">${{ $vacacion->precio }}</span>
             </div>

             <div class="mt-8">
                @auth
                    <form action="{{ route('reservas.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="vacacion_id" value="{{ $vacacion->id }}">
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg w-full transition duration-200 shadow-md">
                            ¡Reservar Ahora!
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block text-center bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-6 rounded-lg w-full">
                        Inicia sesión para reservar
                    </a>
                @endauth
             </div>
        </div>
    </div>
</div>

<!-- Comments Section -->
<div class="mt-8 bg-gray-50 p-6 rounded-lg shadow-inner">
    <h2 class="text-2xl font-bold mb-4">Comentarios</h2>

    @auth
        <form action="{{ route('comentarios.store') }}" method="POST" class="mb-6">
            @csrf
            <input type="hidden" name="vacacion_id" value="{{ $vacacion->id }}">
            <textarea name="texto" rows="3" class="w-full md:w-1/2 p-2 border rounded-lg focus:ring focus:ring-indigo-200" placeholder="Escribe tu opinión si ya reservaste..."></textarea>
            <div class="mt-2">
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Comentar</button>
            </div>
        </form>
    @endauth

    <div class="space-y-4">
        @foreach($vacacion->comentarios as $comentario)
            <div class="bg-white p-4 rounded-lg shadow border border-gray-100 relative group">
                <div class="flex justify-between items-start">
                    <div>
                        <h4 class="font-bold text-gray-800">{{ $comentario->user->name }}</h4>
                        <span class="text-xs text-gray-500">{{ $comentario->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                @auth
                    @if(Auth::id() === $comentario->user_id)

                        <details class="cursor-pointer text-sm text-blue-500 mt-1">
                            <summary>Editar</summary>
                            <form action="{{ route('comentarios.update', $comentario) }}" method="POST" class="mt-2">
                                @csrf
                                @method('PUT')
                                <textarea name="texto" rows="2" class="w-full p-2 border rounded">{{ $comentario->texto }}</textarea>
                                <button type="submit" class="text-xs bg-blue-500 text-white px-2 py-1 rounded mt-1">Guardar</button>
                            </form>
                        </details>
                    @endif
                @endauth
                
                <p class="mt-2 text-gray-700">{{ $comentario->texto }}</p>
            </div>
        @endforeach
    </div>
</div>
@endsection
