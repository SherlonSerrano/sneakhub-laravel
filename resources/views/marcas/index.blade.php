<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marcas | SneakHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-neutral-100 text-neutral-800">

    <header class="bg-neutral-900 text-white shadow-lg">
        <div class="max-w-5xl mx-auto flex items-center gap-2 px-6 py-4">
            <span class="text-2xl">👟</span>
            <span class="text-xl font-black tracking-tight">Sneak<span class="text-lime-400">Hub</span></span>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-6 py-10">

        <div class="mb-6">
            <h1 class="text-3xl font-black text-neutral-900">Marcas</h1>
            <p class="text-neutral-500 mt-1">
                {{ $marcas->count() }} marca(s) registrada(s) en la base de datos.
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-neutral-900 text-left text-xs font-bold uppercase text-neutral-300">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">Marca</th>
                        <th class="px-4 py-3">País de origen</th>
                        <th class="px-4 py-3">Año de fundación</th>
                        <th class="px-4 py-3">Sitio web</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3">Registrada</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($marcas as $marca)
                        <tr class="border-t border-neutral-100 hover:bg-neutral-50">
                            <td class="px-4 py-3 text-sm text-neutral-500">{{ $marca->id }}</td>
                            <td class="px-4 py-3 text-sm font-bold text-neutral-900">{{ $marca->nombre }}</td>
                            <td class="px-4 py-3 text-sm">{{ $marca->pais_origen }}</td>
                            <td class="px-4 py-3 text-sm">{{ $marca->anio_fundacion }}</td>
                            <td class="px-4 py-3 text-sm">
                                @if ($marca->sitio_web)
                                    <a href="{{ $marca->sitio_web }}" target="_blank" rel="noopener"
                                       class="text-blue-600 hover:underline">{{ $marca->sitio_web }}</a>
                                @else
                                    <span class="text-neutral-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if ($marca->activa)
                                    <span class="rounded-full bg-lime-400 px-3 py-1 text-xs font-bold text-neutral-900">Activa</span>
                                @else
                                    <span class="rounded-full bg-neutral-200 px-3 py-1 text-xs font-bold text-neutral-600">Inactiva</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-neutral-500">{{ $marca->created_at?->format('d/m/Y') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-neutral-500">
                                Aún no hay marcas registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </main>

</body>
</html>