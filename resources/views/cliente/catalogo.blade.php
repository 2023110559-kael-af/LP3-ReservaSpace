<x-layouts::app :title="'Catálogo de Espacios'">
    <div class="flex flex-col gap-6 p-4">
        <!-- Encabezado y búsqueda -->
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Catálogo de Espacios Disponibles</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Encuentra y reserva canchas deportivas, salas y auditorios en Huánuco</p>
            </div>
            <a href="{{ route('cliente.reservas') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-slate-200 dark:hover:bg-zinc-700 transition-colors">
                Ver Mis Reservas
            </a>
        </div>

        <!-- Filtros y buscador -->
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <form method="GET" action="{{ route('cliente.catalogo') }}" class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <!-- Buscador de texto -->
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </span>
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Buscar espacio por nombre o descripción..."
                        class="w-full rounded-lg border border-slate-300 bg-white py-2 pl-9 pr-4 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                    />
                </div>

                <!-- Filtro por tipo -->
                <div class="flex items-center gap-2">
                    <select
                        name="tipo"
                        onchange="this.form.submit()"
                        class="rounded-lg border border-slate-300 bg-white py-2 px-3 text-sm text-slate-700 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-slate-200"
                    >
                        <option value="todos">Todos los tipos</option>
                        @foreach ($tipos as $tipo)
                            <option value="{{ $tipo }}" {{ request('tipo') === $tipo ? 'selected' : '' }}>
                                {{ $tipo }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                        Filtrar
                    </button>

                    @if(request()->hasAny(['q', 'tipo', 'sede_id']))
                        <a href="{{ route('cliente.catalogo') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50 dark:border-zinc-700 dark:text-slate-300 dark:hover:bg-zinc-800">
                            Limpiar
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Contador de resultados -->
        <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
            <span>Mostrando <strong>{{ $espacios->count() }}</strong> espacio(s) disponible(s)</span>
            @if(request('tipo') && request('tipo') !== 'todos')
                <span>Filtrado por: <span class="font-semibold text-indigo-600 dark:text-indigo-400">{{ request('tipo') }}</span></span>
            @endif
        </div>

        @if ($espacios->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-300 bg-white p-12 text-center dark:border-zinc-700 dark:bg-zinc-900">
                <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-slate-900 dark:text-white">No se encontraron espacios</h3>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Intenta buscar con otros términos o cambia el filtro de categoría.</p>
                <div class="mt-4">
                    <a href="{{ route('cliente.catalogo') }}" class="inline-flex items-center rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-indigo-500">
                        Ver todos los espacios
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-2">
                @foreach ($espacios as $espacio)
                    <div class="flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900 hover:border-indigo-300 dark:hover:border-indigo-600 transition-all">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="rounded-md bg-indigo-50 px-2 py-0.5 text-xs font-semibold text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-300">
                                        {{ $espacio->tipo }}
                                    </span>
                                    <h3 class="mt-2 text-lg font-bold text-slate-900 dark:text-white">{{ $espacio->nombre }}</h3>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        📍 {{ $espacio->sede?->nombre ?? 'Sede Central' }} · <span class="text-slate-400">{{ $espacio->sede?->ciudad ?? 'Huánuco' }}</span>
                                    </p>

                                    <!-- Valoración de clientes con estrellas -->
                                    <div class="mt-2 flex items-center gap-1.5 text-xs">
                                        @if(($espacio->resenas_count ?? 0) > 0)
                                            <div class="flex items-center text-amber-500 text-sm leading-none">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= round($espacio->resenas_avg_puntuacion ?? 0))
                                                        <span>★</span>
                                                    @else
                                                        <span class="text-slate-300 dark:text-zinc-600">★</span>
                                                    @endif
                                                @endfor
                                            </div>
                                            <span class="font-bold text-slate-800 dark:text-slate-200">{{ number_format($espacio->resenas_avg_puntuacion ?? 0, 1) }}</span>
                                            <span class="text-slate-400">({{ $espacio->resenas_count }} {{ $espacio->resenas_count == 1 ? 'opinión' : 'opiniones' }})</span>
                                        @else
                                            <span class="text-xs text-slate-400">★ Nuevo (sin valoraciones)</span>
                                        @endif
                                    </div>
                                </div>
                                <span class="text-right">
                                    <span class="text-xl font-extrabold text-indigo-600 dark:text-indigo-400">S/ {{ number_format($espacio->precio_por_hora, 2) }}</span>
                                    <span class="block text-xs text-slate-400">por hora</span>
                                </span>
                            </div>

                            <p class="mt-3 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                {{ $espacio->descripcion ?? 'Espacio completamente acondicionado para actividades según tu preferencia.' }}
                            </p>

                            <div class="mt-4 flex items-center gap-4 text-xs text-slate-500 dark:text-slate-400">
                                <span>👥 Capacidad: <strong>{{ $espacio->capacidad }} personas</strong></span>
                                <span class="flex items-center gap-1 text-emerald-600 dark:text-emerald-400 font-medium">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Disponible
                                </span>
                            </div>
                        </div>

                        <div class="mt-6 pt-4 border-t border-slate-100 dark:border-zinc-800 flex items-center justify-between">
                            <span class="text-xs text-slate-400">Reserva inmediata con confirmación</span>
                            <a href="{{ route('cliente.reservas.solicitar', ['espacio_id' => $espacio->id]) }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                                Reservar Ahora
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts::app>
