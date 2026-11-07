<x-layouts::app :title="'Catálogo de Espacios'">
    <div class="flex flex-col gap-6 p-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Catálogo de Espacios Disponibles</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Encuentra y reserva canchas sintéticas, auditorios y salas en Huánuco</p>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-2">
            @foreach ($espacios as $espacio)
                <div class="flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900 hover:border-indigo-300 dark:hover:border-indigo-600 transition-all">
                    <div>
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <span class="rounded-md bg-indigo-50 px-2 py-0.5 text-xs font-semibold text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-300">
                                    {{ $espacio['tipo'] }}
                                </span>
                                <h3 class="mt-2 text-lg font-bold text-slate-900 dark:text-white">{{ $espacio['nombre'] }}</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">📍 {{ $espacio['sede'] }}</p>
                            </div>
                            <span class="text-right">
                                <span class="text-lg font-extrabold text-indigo-600">S/ {{ $espacio['precio'] }}</span>
                                <span class="block text-xs text-slate-400">por hora</span>
                            </span>
                        </div>

                        <p class="mt-3 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                            {{ $espacio['descripcion'] }}
                        </p>

                        <div class="mt-4 flex items-center gap-4 text-xs text-slate-500 dark:text-slate-400">
                            <span>👥 Capacidad: <strong>{{ $espacio['capacidad'] }} personas</strong></span>
                            <span>⚡ Reserva inmediata</span>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 dark:border-zinc-800 flex justify-end">
                        <a href="{{ route('cliente.reservas.solicitar', ['espacio_id' => $espacio['id']]) }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                            Reservar Ahora
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-layouts::app>
