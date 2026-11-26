<x-layouts::app :title="'Mis Espacios'">
    <div class="flex flex-col gap-6 p-4">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Mis Espacios Publicados</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Listado de canchas, salas y auditorios disponibles gestionados en la BD</p>
            </div>
            <a href="{{ route('proveedor.espacios.crear') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                + Nuevo Espacio
            </a>
        </div>

        @if (session('status'))
            <div class="rounded-lg bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800 dark:bg-emerald-950/30 dark:border-emerald-800 dark:text-emerald-300 flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if ($espacios->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-300 bg-white p-12 text-center dark:border-zinc-700 dark:bg-zinc-900">
                <p class="text-base font-medium text-slate-600 dark:text-slate-300">Aún no tienes espacios registrados en el sistema.</p>
                <p class="text-xs text-slate-400 mt-1">Comienza publicando tu primera cancha, auditorio o sala de reuniones.</p>
                <a href="{{ route('proveedor.espacios.crear') }}" class="mt-4 inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-indigo-500">
                    Publicar Mi Primer Espacio
                </a>
            </div>
        @else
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
                                    <td class="py-3 px-4 font-mono text-xs text-slate-400">#ESP-{{ str_pad($espacio->id, 3, '0', STR_PAD_LEFT) }}</td>
                                    <td class="py-3 px-4 font-medium text-slate-900 dark:text-white">{{ $espacio->nombre }}</td>
                                    <td class="py-3 px-4 text-xs">{{ $espacio->sede?->nombre ?? 'Sede Central' }}</td>
                                    <td class="py-3 px-4">
                                        <span class="rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700 dark:bg-zinc-800 dark:text-slate-300">
                                            {{ $espacio->tipo }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-slate-500 text-xs">{{ $espacio->capacidad }} personas</td>
                                    <td class="py-3 px-4 font-semibold text-slate-900 dark:text-white">S/ {{ number_format($espacio->precio_por_hora, 2) }}</td>
                                    <td class="py-3 px-4">
                                        <span class="inline-flex items-center gap-1.5 text-xs font-medium {{ $espacio->estado === 'disponible' ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400' }}">
                                            <span class="size-1.5 rounded-full {{ $espacio->estado === 'disponible' ? 'bg-emerald-600' : 'bg-amber-600' }}"></span>
                                            {{ ucfirst($espacio->estado) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('proveedor.espacios.editar', $espacio) }}" class="rounded-lg border border-slate-300 px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50 dark:border-zinc-700 dark:text-slate-300 dark:hover:bg-zinc-800" title="Editar detalles del espacio">
                                                Editar
                                            </a>
                                            <form method="POST" action="{{ route('proveedor.espacios.toggle', $espacio) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="rounded-lg px-2.5 py-1 text-xs font-semibold transition-colors
                                                    {{ $espacio->estado === 'disponible' ? 'bg-amber-50 text-amber-700 hover:bg-amber-100 dark:bg-amber-950/40 dark:text-amber-300' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-950/40 dark:text-emerald-300' }}"
                                                    title="Cambiar disponibilidad de este espacio">
                                                    {{ $espacio->estado === 'disponible' ? 'Poner Mantenimiento' : 'Habilitar' }}
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('proveedor.espacios.eliminar', $espacio) }}" onsubmit="return confirm('¿Seguro que deseas eliminar definitivamente el espacio \'{{ $espacio->nombre }}\'?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg px-2 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-950/40" title="Eliminar espacio">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</x-layouts::app>
