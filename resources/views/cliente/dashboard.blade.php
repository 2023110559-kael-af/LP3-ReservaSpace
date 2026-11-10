<x-layouts::app :title="'Mi Panel - Cliente'">
    <div class="flex flex-col gap-6 p-4">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">¡Hola, {{ auth()->user()->name }}!</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Bienvenido a tu panel de cliente en ReservaSpace</p>
            </div>
            <a href="{{ route('cliente.catalogo') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                Explorar Catálogo
            </a>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <span class="text-xs font-medium text-slate-500 uppercase dark:text-slate-400">Reservas Activas</span>
                <p class="mt-2 text-3xl font-bold text-indigo-600">{{ $stats['reservas_activas'] }}</p>
                <span class="text-xs text-emerald-600">En base de datos</span>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <span class="text-xs font-medium text-slate-500 uppercase dark:text-slate-400">Horas Reservadas</span>
                <p class="mt-2 text-3xl font-bold text-indigo-600">{{ $stats['horas_reservadas'] }} hrs</p>
                <span class="text-xs text-slate-400">Total acumulado</span>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <span class="text-xs font-medium text-slate-500 uppercase dark:text-slate-400">Historial Completado</span>
                <p class="mt-2 text-3xl font-bold text-indigo-600">{{ $stats['reservas_completadas'] }}</p>
                <span class="text-xs text-slate-400">Reservas finalizadas con éxito</span>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <div class="flex items-center justify-between pb-4">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Tus Próximas Reservas</h2>
                <a href="{{ route('cliente.reservas') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Ver todas</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                    <thead class="border-b border-slate-200 text-xs uppercase text-slate-400 dark:border-zinc-700">
                        <tr>
                            <th class="py-3 px-4">Cod</th>
                            <th class="py-3 px-4">Espacio</th>
                            <th class="py-3 px-4">Sede</th>
                            <th class="py-3 px-4">Fecha y Horario</th>
                            <th class="py-3 px-4">Total</th>
                            <th class="py-3 px-4">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-zinc-800">
                        @forelse ($proximasReservas as $reserva)
                            <tr>
                                <td class="py-3 px-4 font-mono text-xs text-indigo-600 font-bold">#RS-{{ str_pad($reserva->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td class="py-3 px-4 font-medium text-slate-900 dark:text-white">{{ $reserva->espacio?->nombre }}</td>
                                <td class="py-3 px-4 text-xs">{{ $reserva->espacio?->sede?->nombre }}</td>
                                <td class="py-3 px-4 text-xs">
                                    {{ $reserva->fecha_inicio ? \Carbon\Carbon::parse($reserva->fecha_inicio)->format('d/m/Y H:i') : '-' }}
                                </td>
                                <td class="py-3 px-4 font-semibold text-slate-900 dark:text-white">S/ {{ number_format($reserva->total, 2) }}</td>
                                <td class="py-3 px-4">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold
                                        @if($reserva->estado === 'confirmada') bg-emerald-100 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300
                                        @elseif($reserva->estado === 'completada') bg-slate-100 text-slate-700 dark:bg-zinc-800 dark:text-slate-300
                                        @else bg-amber-100 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 @endif">
                                        {{ ucfirst($reserva->estado) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-xs text-slate-400">
                                    No tienes reservas activas en este momento.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts::app>
