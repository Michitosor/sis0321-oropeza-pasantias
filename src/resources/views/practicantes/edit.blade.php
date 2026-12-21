<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurar meta - Pasantías</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <h1 class="text-2xl font-bold text-gray-800 mb-1">Configurar meta de horas</h1>
        <p class="text-gray-500 text-sm mb-6">Practicante: <span class="font-bold text-gray-700">{{ $practicante->nombre }}</span></p>

        <form action="{{ route('practicantes.update', $practicante->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-2">
                <label for="meta_horas" class="block text-gray-700 text-sm font-bold mb-2">Meta de horas:</label>
                <input type="number" name="meta_horas" id="meta_horas" min="0"
                       value="{{ old('meta_horas', $practicante->meta_horas) }}"
                       class="shadow border rounded w-full py-2 px-3 text-gray-700 @error('meta_horas') border-red-500 @enderror"
                       placeholder="Ej: 120">
                @error('meta_horas')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <p class="text-xs text-gray-500 mb-6">Deja el campo vacio para que este practicante no genere alertas (RN-05).</p>

            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded w-full">
                Guardar meta
            </button>
        </form>

        <div class="mt-4 text-center">
            <a href="{{ route('practicantes.index') }}" class="text-blue-500 hover:text-blue-700 text-sm">Volver al listado</a>
        </div>
    </div>

</body>
</html>