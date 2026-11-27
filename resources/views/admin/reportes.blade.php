<x-layouts::app :title="'Reportes y Analíticas - Administrador'">
    <div class="flex flex-col gap-6 p-4 max-w-6xl mx-auto">
        <!-- Encabezado con botón de impresión -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 no-print">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-500">← Volver al Panel</a>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white mt-1">Reportes y Analíticas Globales</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Consolidado general de operaciones, ingresos e índice de ocupación en Huánuco</p>
            </div>
            <div>
                <button onclick="window.print()" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    Imprimir / Exportar Reporte
                </button>
            </div>
        </div>

        <!-- Tarjetas de métricas financieras y operativas -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <span class="text-xs font-medium text-slate-500 uppercase dark:text-slate-400">Ingresos Totales en Plataforma</span>
                <p class="mt-2 text-3xl font-bold text-emerald-600 dark:text-emerald-400">S/ {{ number_format($stats['ingresos_totales'], 2) }}</p>
                <span class="text-xs text-slate-400">Recaudación acumulada</span>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <span class="text-xs font-medium text-slate-500 uppercase dark:text-slate-400">Reservas Confirmadas</span>
                <p class="mt-2 text-3xl font-bold text-indigo-600 dark:text-indigo-400">{{ $stats['reservas_confirmadas'] }}</p>
                <span class="text-xs text-emerald-600">En programación activa</span>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <span class="text-xs font-medium text-slate-500 uppercase dark:text-slate-400">Reservas Completadas</span>
                <p class="mt-2 text-3xl font-bold text-indigo-600 dark:text-indigo-400">{{ $stats['reservas_completadas'] }}</p>
                <span class="text-xs text-slate-400">Uso concluido con éxito</span>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <span class="text-xs font-medium text-slate-500 uppercase dark:text-slate-400">Reservas Canceladas</span>
                <p class="mt-2 text-3xl font-bold text-rose-600 dark:text-rose-400">{{ $stats['reservas_canceladas'] }}</p>
                <span class="text-xs text-rose-500">Canceladas por clientes</span>
            </div>
        </div>

        <!-- Dos bloques: Espacios más solicitados y desglose -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Ranking de espacios con mayor demanda -->
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <h2 class="text-base font-bold text-slate-900 dark:text-white pb-3 border-b border-slate-100 dark:border-zinc-800">
                    🏆 Espacios con Mayor Demanda en Huánuco
                </h2>
                <div class="mt-4 divide-y divide-slate-100 dark:divide-zinc-800">
                    @forelse($espaciosPopulares as $esp)
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $esp->nombre }}</p>
                                <p class="text-xs text-slate-500">📍 {{ $esp->sede?->nombre ?? 'Sede Central' }} · Tipo: {{ $esp->tipo }}</p>
                            </div>
                            <div class="text-right">
                                <span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-bold text-indigo-700 dark:bg-indigo-950/50 dark:text-indigo-300">
                                    {{ $esp->reservas_count }} reservas
                                </span>
                                <span class="block text-[11px] text-slate-400 mt-0.5">S/ {{ number_format($esp->precio_por_hora, 2) }}/h</span>
                            </div>
                        </div>
                    @empty
                        <p class="py-4 text-xs text-slate-400">No hay datos de reservas aún.</p>
                    @endforelse
                </div>
            </div>

            <!-- Resumen de infraestructura de la plataforma -->
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <h2 class="text-base font-bold text-slate-900 dark:text-white pb-3 border-b border-slate-100 dark:border-zinc-800">
                    📊 Distribución de Recursos del Sistema
                </h2>
                <div class="mt-4 space-y-4 text-sm">
                    <div class="flex items-center justify-between p-3 rounded-lg bg-slate-50 dark:bg-zinc-800/50">
                        <span class="text-slate-600 dark:text-slate-300 font-medium">Usuarios Registrados</span>
                        <span class="font-bold text-slate-900 dark:text-white">{{ $stats['usuarios'] }} cuentas</span>
                    </div>
                    <div class="flex items-center justify-between p-3 rounded-lg bg-slate-50 dark:bg-zinc-800/50">
                        <span class="text-slate-600 dark:text-slate-300 font-medium">Sedes Activas en Huánuco</span>
                        <span class="font-bold text-slate-900 dark:text-white">{{ $stats['sedes'] }} sedes</span>
                    </div>
                    <div class="flex items-center justify-between p-3 rounded-lg bg-slate-50 dark:bg-zinc-800/50">
                        <span class="text-slate-600 dark:text-slate-300 font-medium">Espacios Deportivos y Corporativos</span>
                        <span class="font-bold text-slate-900 dark:text-white">{{ $stats['espacios'] }} recintos</span>
                    </div>
                    <div class="flex items-center justify-between p-3 rounded-lg bg-slate-50 dark:bg-zinc-800/50">
                        <span class="text-slate-600 dark:text-slate-300 font-medium">Total Histórico de Reservas</span>
                        <span class="font-bold text-slate-900 dark:text-white">{{ $stats['reservas'] }} solicitudes</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla con últimas transacciones / reservas registradas -->
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <h2 class="text-base font-bold text-slate-900 dark:text-white pb-4 border-b border-slate-100 dark:border-zinc-800">
                Últimas 10 Reservas Procesadas en el Sistema
            </h2>
            <div class="overflow-x-auto mt-2">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                    <thead class="border-b border-slate-200 text-xs uppercase text-slate-400 dark:border-zinc-700">
                        <tr>
                            <th class="py-3 px-4">Código</th>
                            <th class="py-3 px-4">Cliente</th>
                            <th class="py-3 px-4">Espacio / Sede</th>
                            <th class="py-3 px-4">Fecha Inicio</th>
                            <th class="py-3 px-4">Duración</th>
                            <th class="py-3 px-4">Total</th>
                            <th class="py-3 px-4">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-zinc-800 text-xs">
                        @foreach ($ultimasReservas as $res)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-zinc-800/40">
                                <td class="py-3 px-4 font-mono font-semibold text-indigo-600 dark:text-indigo-400">#RS-{{ str_pad($res->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td class="py-3 px-4 font-medium text-slate-900 dark:text-white">{{ $res->user?->name ?? 'Cliente' }}</td>
                                <td class="py-3 px-4">
                                    <span class="font-medium text-slate-800 dark:text-slate-200">{{ $res->espacio?->nombre }}</span>
                                    <span class="block text-slate-400 text-[11px]">{{ $res->espacio?->sede?->nombre }}</span>
                                </td>
                                <td class="py-3 px-4">{{ $res->fecha_inicio ? \Carbon\Carbon::parse($res->fecha_inicio)->format('d/m/Y H:i') : '-' }}</td>
                                <td class="py-3 px-4">{{ $res->horas }} hr(s)</td>
                                <td class="py-3 px-4 font-bold text-slate-900 dark:text-white">S/ {{ number_format($res->total, 2) }}</td>
                                <td class="py-3 px-4">
                                    <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold
                                        @if($res->estado === 'confirmada') bg-emerald-100 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300
                                        @elseif($res->estado === 'cancelada') bg-rose-100 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300
                                        @elseif($res->estado === 'completada') bg-slate-100 text-slate-700 dark:bg-zinc-800 dark:text-slate-300
                                        @else bg-amber-100 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 @endif">
                                        {{ ucfirst($res->estado) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts::app>
