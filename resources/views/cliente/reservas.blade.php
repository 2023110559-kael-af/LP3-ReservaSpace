<x-layouts::app :title="'Mis Reservas'">
    <div class="flex flex-col gap-6 p-4">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Mis Reservas</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Historial y estado de tus espacios reservados (datos estáticos Hito 1)</p>
            </div>
            <a href="{{ route('cliente.catalogo') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                + Nueva Reserva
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
                            <th class="py-3.5 px-4 font-semibold">Código</th>
                            <th class="py-3.5 px-4 font-semibold">Espacio</th>
                            <th class="py-3.5 px-4 font-semibold">Sede</th>
                            <th class="py-3.5 px-4 font-semibold">Fecha y Hora</th>
                            <th class="py-3.5 px-4 font-semibold">Duración</th>
                            <th class="py-3.5 px-4 font-semibold">Total</th>
                            <th class="py-3.5 px-4 font-semibold">Estado</th>
                            <th class="py-3.5 px-4 font-semibold text-right">Detalle</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-zinc-800">
                        @foreach ($reservas as $reserva)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-zinc-800/40 transition-colors">
                                <td class="py-3 px-4 font-mono text-xs text-slate-400">#{{ $reserva['id'] }}</td>
                                <td class="py-3 px-4 font-medium text-slate-900 dark:text-white">{{ $reserva['espacio'] }}</td>
                                <td class="py-3 px-4">{{ $reserva['sede'] }}</td>
                                <td class="py-3 px-4">{{ $reserva['fecha'] }}</td>
                                <td class="py-3 px-4 text-slate-500">{{ $reserva['horas'] }} hora(s)</td>
                                <td class="py-3 px-4 font-semibold text-slate-900 dark:text-white">S/ {{ $reserva['total'] }}</td>
                                <td class="py-3 px-4">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold
                                        @if($reserva['estado'] === 'confirmada') bg-emerald-100 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300
                                        @elseif($reserva['estado'] === 'completada') bg-slate-100 text-slate-700 dark:bg-zinc-800 dark:text-slate-300
                                        @else bg-amber-100 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 @endif">
                                        {{ ucfirst($reserva['estado']) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <span class="text-xs text-indigo-600 font-medium cursor-not-allowed">Ver ticket</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts::app>
