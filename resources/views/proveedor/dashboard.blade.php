<x-layouts::app :title="'Panel de Proveedor'">
    <div class="flex flex-col gap-6 p-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Panel del Proveedor</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Administra tus espacios deportivos, empresariales y eventos (datos reales de la BD)</p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <span class="text-xs font-medium text-slate-500 uppercase dark:text-slate-400">Mis Sedes</span>
                <p class="mt-2 text-3xl font-bold text-indigo-600">{{ $stats['sedes'] }}</p>
                <span class="text-xs text-slate-400">Sedes registradas en Huánuco</span>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <span class="text-xs font-medium text-slate-500 uppercase dark:text-slate-400">Espacios Habilitados</span>
                <p class="mt-2 text-3xl font-bold text-indigo-600">{{ $stats['espacios'] }}</p>
                <span class="text-xs text-emerald-600">Disponibles en el catálogo</span>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <span class="text-xs font-medium text-slate-500 uppercase dark:text-slate-400">Reservas Recibidas</span>
                <p class="mt-2 text-3xl font-bold text-indigo-600">{{ $stats['reservas_mes'] }}</p>
                <span class="text-xs text-emerald-600">Activas y confirmadas</span>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <span class="text-xs font-medium text-slate-500 uppercase dark:text-slate-400">Ingresos Totales</span>
                <p class="mt-2 text-3xl font-bold text-indigo-600">S/ {{ $stats['ingresos'] }}</p>
                <span class="text-xs text-slate-400">Acumulado en la plataforma</span>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <div class="flex items-center justify-between pb-4">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Últimas Solicitudes de Reserva Recibidas</h2>
                <a href="{{ route('proveedor.espacios') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Gestionar mis espacios</a>
            </div>

            @if ($ultimasReservas->isEmpty())
                <div class="p-8 text-center text-slate-400 text-sm">
                    Aún no se registran reservas para tus espacios publicados.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                        <thead class="border-b border-slate-200 text-xs uppercase text-slate-400 dark:border-zinc-700">
                            <tr>
                                <th class="py-3 px-4">Cod</th>
                                <th class="py-3 px-4">Espacio</th>
                                <th class="py-3 px-4">Cliente</th>
                                <th class="py-3 px-4">Fecha y Hora</th>
                                <th class="py-3 px-4">Total</th>
                                <th class="py-3 px-4">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-zinc-800">
                            @foreach ($ultimasReservas as $reserva)
                                <tr>
                                    <td class="py-3 px-4 font-mono text-xs text-indigo-600 font-bold">#RS-{{ str_pad($reserva->id, 4, '0', STR_PAD_LEFT) }}</td>
                                    <td class="py-3 px-4 font-medium text-slate-900 dark:text-white">{{ $reserva->espacio?->nombre ?? 'Espacio' }}</td>
                                    <td class="py-3 px-4">{{ $reserva->user?->name ?? 'Cliente Registrado' }}</td>
                                    <td class="py-3 px-4 text-xs">
                                        {{ $reserva->fecha_inicio ? \Carbon\Carbon::parse($reserva->fecha_inicio)->format('d/m/Y H:i') : '-' }}
                                    </td>
                                    <td class="py-3 px-4 font-semibold text-slate-900 dark:text-white">S/ {{ number_format($reserva->total, 2) }}</td>
                                    <td class="py-3 px-4">
                                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $reserva->estado === 'confirmada' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300' }}">
                                            {{ ucfirst($reserva->estado) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>
