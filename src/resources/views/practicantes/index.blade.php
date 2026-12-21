<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Practicantes - Pasantias</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-10">

    <div class="max-w-3xl mx-auto px-4">

        <h1 class="text-3xl font-bold text-gray-800 mb-2">Practicantes</h1>
        <p class="text-gray-500 text-sm mb-6">El saldo se deriva de los registros de horas (RN-01). Haz clic en el nombre para configurar su meta.</p>
{{-- Tarjeta de resumen --}}
<div class="bg-white rounded-lg shadow p-6 mb-6 flex items-center justify-between">
    <div>
        <p class="text-sm text-gray-500 uppercase tracking-wide">Resumen de alertas</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">
            {{ $resumen->total_en_alerta }} en alerta · {{ $resumen->brecha_total }} h
        </p>
    </div>
    @if($resumen->total_en_alerta > 0)
        <span class="bg-red-100 text-red-700 text-sm font-bold px-3 py-1 rounded-full">Atención</span>
    @else
        <span class="bg-green-100 text-green-700 text-sm font-bold px-3 py-1 rounded-full">Todo bien</span>
    @endif
</div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- Navegacion --}}
        <div class="flex flex-wrap gap-3 mb-6">
            <a href="{{ route('practicantes.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white text-sm font-bold py-2 px-4 rounded">Nuevo practicante</a>
            <a href="{{ route('registro-horas.create') }}" class="bg-green-600 hover:bg-green-700 text-white text-sm font-bold py-2 px-4 rounded">Cargar horas</a>
            <a href="{{ route('registro-horas.descuento.create') }}" class="bg-red-500 hover:bg-red-700 text-white text-sm font-bold py-2 px-4 rounded">Descontar horas</a>
            <a href="{{ route('alertas.index') }}" class="bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-bold py-2 px-4 rounded">Ver alertas</a>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-200 text-gray-700 text-sm uppercase">
                    <tr>
                        <th class="px-4 py-3">Practicante</th>
                        <th class="px-4 py-3 text-right">Meta (h)</th>
                        <th class="px-4 py-3 text-right">Saldo (h)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($practicantes as $p)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <a href="{{ route('practicantes.edit', $p->id) }}" class="text-blue-600 hover:underline font-medium">{{ $p->nombre }}</a>
                            </td>
                            <td class="px-4 py-3 text-right text-gray-600">
                                @if(is_null($p->meta_horas))
                                    <span class="italic text-gray-400">Sin meta</span>
                                @else
                                    {{ $p->meta_horas }}
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right font-bold text-gray-900">{{ $p->saldo }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-6 text-center text-gray-500">No hay practicantes registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>