<x-layouts::app :title="'Mis Reservas'">
    <div class="flex flex-col gap-6 p-4">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Mis Reservas</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Historial y estado de tus espacios reservados en tiempo real (datos reales de la BD)</p>
            </div>
            <a href="{{ route('cliente.catalogo') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                + Nueva Reserva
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

        @if ($reservas->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-300 bg-white p-12 text-center dark:border-zinc-700 dark:bg-zinc-900">
                <p class="text-base font-medium text-slate-600 dark:text-slate-300">Aún no has registrado ninguna reserva en el sistema.</p>
                <p class="text-xs text-slate-400 mt-1">Explora nuestro catálogo para encontrar el espacio ideal.</p>
                <a href="{{ route('cliente.catalogo') }}" class="mt-4 inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-indigo-500">
                    Ir al Catálogo de Espacios
                </a>
            </div>
        @else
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
                                <th class="py-3.5 px-4 font-semibold">Método</th>
                                <th class="py-3.5 px-4 font-semibold">Total</th>
                                <th class="py-3.5 px-4 font-semibold">Estado</th>
                                <th class="py-3.5 px-4 font-semibold text-right">Detalle</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-zinc-800">
                            @foreach ($reservas as $reserva)
                                <tr class="hover:bg-slate-50/50 dark:hover:bg-zinc-800/40 transition-colors">
                                    <td class="py-3 px-4 font-mono text-xs text-indigo-600 font-bold">#RS-{{ str_pad($reserva->id, 4, '0', STR_PAD_LEFT) }}</td>
                                    <td class="py-3 px-4 font-medium text-slate-900 dark:text-white">{{ $reserva->espacio?->nombre ?? 'Espacio' }}</td>
                                    <td class="py-3 px-4 text-xs">{{ $reserva->espacio?->sede?->nombre ?? 'Sede Central' }}</td>
                                    <td class="py-3 px-4 text-xs">
                                        {{ $reserva->fecha_inicio ? \Carbon\Carbon::parse($reserva->fecha_inicio)->format('d/m/Y H:i') : '-' }}
                                    </td>
                                    <td class="py-3 px-4 text-slate-500 text-xs">{{ $reserva->horas ?? 1 }} hora(s)</td>
                                    <td class="py-3 px-4 text-xs uppercase font-mono text-slate-500">{{ $reserva->metodo_pago ?? 'Yape' }}</td>
                                    <td class="py-3 px-4 font-semibold text-slate-900 dark:text-white">S/ {{ number_format($reserva->total, 2) }}</td>
                                    <td class="py-3 px-4">
                                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold
                                            @if($reserva->estado === 'confirmada') bg-emerald-100 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300
                                            @elseif($reserva->estado === 'completada') bg-slate-100 text-slate-700 dark:bg-zinc-800 dark:text-slate-300
                                            @else bg-amber-100 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 @endif">
                                            {{ ucfirst($reserva->estado) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        <span class="text-xs text-indigo-600 font-medium">Ver ticket</span>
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
