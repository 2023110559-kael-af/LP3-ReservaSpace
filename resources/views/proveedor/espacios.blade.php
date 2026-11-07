<x-layouts::app :title="'Mis Espacios'">
    <div class="flex flex-col gap-6 p-4">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Mis Espacios Publicados</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Listado de canchas, salas y auditorios disponibles (datos estáticos Hito 1)</p>
            </div>
            <a href="{{ route('proveedor.espacios.crear') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                + Nuevo Espacio
            </a>
        </div>

        @if (session('status'))
            <div class="rounded-lg bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800 dark:bg-emerald-950/30 dark:border-emerald-800 dark:text-emerald-300">
                {{ session('status') }}
            </div>
        @endif

        <div class="rounded-xl border border-slate-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 dark:bg-zinc-800/50 dark:border-zinc-700">
                        <tr>
                            <th class="py-3.5 px-4 font-semibold">ID</th>
                            <th class="py-3.5 px-4 font-semibold">Espacio</th>
                            <th class="py-3.5 px-4 font-semibold">Sede</th>
                            <th class="py-3.5 px-4 font-semibold">Tipo</th>
                            <th class="py-3.5 px-4 font-semibold">Capacidad</th>
                            <th class="py-3.5 px-4 font-semibold">Precio / Hora</th>
                            <th class="py-3.5 px-4 font-semibold">Estado</th>
                            <th class="py-3.5 px-4 font-semibold text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-zinc-800">
                        @foreach ($espacios as $espacio)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-zinc-800/40 transition-colors">
                                <td class="py-3 px-4 font-mono text-xs text-slate-400">#{{ $espacio['id'] }}</td>
                                <td class="py-3 px-4 font-medium text-slate-900 dark:text-white">{{ $espacio['nombre'] }}</td>
                                <td class="py-3 px-4">{{ $espacio['sede'] }}</td>
                                <td class="py-3 px-4">
                                    <span class="rounded-md bg-slate-100 px-2 py-1 text-xs font-medium text-slate-700 dark:bg-zinc-800 dark:text-slate-300">
                                        {{ $espacio['tipo'] }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-slate-500">{{ $espacio['capacidad'] }} personas</td>
                                <td class="py-3 px-4 font-semibold text-slate-900 dark:text-white">S/ {{ $espacio['precio'] }}</td>
                                <td class="py-3 px-4">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium {{ $espacio['estado'] === 'disponible' ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400' }}">
                                        <span class="size-1.5 rounded-full {{ $espacio['estado'] === 'disponible' ? 'bg-emerald-600' : 'bg-amber-600' }}"></span>
                                        {{ ucfirst($espacio['estado']) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <span class="text-xs text-slate-400 cursor-not-allowed">Editar</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts::app>
