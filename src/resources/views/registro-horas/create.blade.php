<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Carga de Horas - Pasantías</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">Registrar Carga de Horas</h1>

        {{-- Mensaje de éxito --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- Formulario --}}
        <form action="{{ route('registro-horas.store') }}" method="POST">
            @csrf

            {{-- Campo: Practicante (Menú Desplegable) --}}
            <div class="mb-4">
                <label for="practicante_id" class="block text-gray-700 text-sm font-bold mb-2">Practicante:</label>
                <select name="practicante_id" id="practicante_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 @error('practicante_id') border-red-500 @enderror">
                    <option value="">-- Seleccione un practicante --</option>
                    @foreach($practicantes as $practicante)
                        <option value="{{ $practicante->id }}" {{ old('practicante_id') == $practicante->id ? 'selected' : '' }}>
                            {{ $practicante->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('practicante_id') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Campo: Fecha --}}
            <div class="mb-4">
                <label for="fecha" class="block text-gray-700 text-sm font-bold mb-2">Fecha:</label>
                <input type="date" name="fecha" id="fecha" value="{{ old('fecha', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}"
                       class="shadow border rounded w-full py-2 px-3 text-gray-700 @error('fecha') border-red-500 @enderror">
                @error('fecha') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Campo: Horas --}}
            <div class="mb-6">
                <label for="horas" class="block text-gray-700 text-sm font-bold mb-2">Horas a cargar:</label>
                <input type="number" name="horas" id="horas" value="{{ old('horas') }}" min="1"
                       class="shadow border rounded w-full py-2 px-3 text-gray-700 @error('horas') border-red-500 @enderror" placeholder="Ej: 8">
                @error('horas') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Botón Guardar --}}
            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded w-full">
                    Registrar Carga
                </button>
                <div class="mt-4 text-center">
    <a href="{{ route('practicantes.index') }}" class="text-blue-500 hover:text-blue-700 text-sm">← Volver al listado</a>
</div>
            </div>
        </form>
    </div>

</body>
</html>