<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Practicante - Pasantias</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">Registrar Nuevo Practicante</h1>

        {{-- Mensaje de exito --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- Formulario --}}
        <form action="{{ route('practicantes.store') }}" method="POST">
            @csrf {{-- Token de seguridad obligatorio en Laravel --}}

            {{-- Campo: Nombre --}}
            <div class="mb-4">
                <label for="nombre" class="block text-gray-700 text-sm font-bold mb-2">Nombre del Practicante:</label>
                <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}" 
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('nombre') border-red-500 @enderror" 
                       placeholder="Ej: Practicante D">
                
                {{-- Mensaje de error para Nombre --}}
                @error('nombre')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Campo: Meta de Horas --}}
            <div class="mb-6">
                <label for="meta_horas" class="block text-gray-700 text-sm font-bold mb-2">Meta de Horas (Opcional):</label>
                <input type="number" name="meta_horas" id="meta_horas" value="{{ old('meta_horas') }}" 
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('meta_horas') border-red-500 @enderror" 
                       placeholder="Ej: 120">
                
                {{-- Mensaje de error para Meta --}}
                @error('meta_horas')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Boton Guardar --}}
            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full">
                    Guardar Practicante
                </button>
                <div class="mt-4 text-center">
    <a href="{{ route('practicantes.index') }}" class="text-blue-500 hover:text-blue-700 text-sm">← Volver al listado</a>
</div>
            </div>
        </form>
    </div>

</body>
</html>