<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alertas - Pasantías</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-10">

    <div class="max-w-4xl mx-auto px-4">

        <h1 class="text-3xl font-bold text-gray-800 mb-2">Practicantes en riesgo</h1>
        <p class="text-gray-500 text-sm mb-6">Solo aparecen practicantes con saldo menor a su meta. Meta NULL no genera alerta.</p>

        {{-- TARJETA DE RESUMEN (H8) --}}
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
        {{-- FIN TARJETA DE RESUMEN --}}

        <div class="mb-6">
            <a href="{{ route('practicantes.index') }}" class="text-blue-600 hover:text-blue-800 text-sm">← Volver al listado</a>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            @forelse($alertas as $alerta)
                @if($loop->first)
                    <table class="w-full text-left">
                        <thead class="bg-gray-200 text-gray-700 text-sm uppercase">
                            <tr>
                                <th class="px-4 py-3">Practicante</th>
                                <th class="px-4 py-3 text-right">Saldo (h)</th>
                                <th class="px-4 py-3 text-right">Meta (h)</th>
                                <th class="px-4 py-3 text-right">Brecha (h)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                @endif
                
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $alerta->nombre }}</td>
                    <td class="px-4 py-3 text-right text-gray-600">{{ $alerta->saldo }}</td>
                    <td class="px-4 py-3 text-right text-gray-600">{{ $alerta->meta_horas }}</td>
                    <td class="px-4 py-3 text-right font-bold text-red-600">-{{ $alerta->brecha }}</td>
                </tr>

                @if($loop->last)
                        </tbody>
                    </table>
                @endif

            @empty
                <div class="px-4 py-12 text-center">
                    <p class="text-gray-500 text-lg">No hay practicantes en riesgo.</p>
                    <p class="text-gray-400 text-sm mt-2">Todos los practicantes con meta definida alcanzaron o superaron su objetivo.</p>
                </div>
            @endforelse
        </div>

    </div>

</body>
</html>