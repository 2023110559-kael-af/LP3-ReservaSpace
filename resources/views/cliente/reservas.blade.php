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

        @if (session('error'))
            <div class="rounded-lg bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800 dark:bg-rose-950/30 dark:border-rose-800 dark:text-rose-300 flex items-center gap-2">
                <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                <span>{{ session('error') }}</span>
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
                                <th class="py-3.5 px-4 font-semibold text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-zinc-800">
                            @foreach ($reservas as $reserva)
                                <tr class="hover:bg-slate-50/50 dark:hover:bg-zinc-800/40 transition-colors">
                                    <td class="py-3 px-4 font-mono text-xs text-indigo-600 dark:text-indigo-400 font-bold">#RS-{{ str_pad($reserva->id, 4, '0', STR_PAD_LEFT) }}</td>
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
                                            @elseif($reserva->estado === 'cancelada') bg-rose-100 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300
                                            @elseif($reserva->estado === 'completada') bg-slate-100 text-slate-700 dark:bg-zinc-800 dark:text-slate-300
                                            @else bg-amber-100 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 @endif">
                                            {{ ucfirst($reserva->estado) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        <div class="flex items-center justify-end gap-3">
                                            @if($reserva->resena)
                                                <span class="inline-flex items-center gap-1 rounded bg-amber-50 px-2 py-0.5 text-xs font-bold text-amber-600 dark:bg-amber-950/40 dark:text-amber-400" title="{{ $reserva->resena->comentario ?? 'Sin comentario' }}">
                                                    ★ {{ $reserva->resena->puntuacion }}/5
                                                </span>
                                            @elseif($reserva->estado !== 'cancelada')
                                                <button type="button" onclick="document.getElementById('modal-calificar-{{ $reserva->id }}').showModal()" class="inline-flex items-center gap-1 text-xs font-semibold text-amber-600 hover:text-amber-500 dark:text-amber-400">
                                                    ★ Calificar
                                                </button>
                                            @endif

                                            <a href="{{ route('cliente.reservas.ticket', $reserva) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400" title="Ver Comprobante">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                                Comprobante
                                            </a>
                                            @if ($reserva->estado === 'confirmada' || $reserva->estado === 'pendiente')
                                                <form method="POST" action="{{ route('cliente.reservas.cancelar', $reserva) }}" onsubmit="return confirm('¿Seguro que deseas cancelar la reserva #RS-{{ str_pad($reserva->id, 4, '0', STR_PAD_LEFT) }}?')" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-700 dark:text-rose-400">
                                                        Cancelar
                                                    </button>
                                                </form>
                                            @endif
                                        </div>

                                        @if(!$reserva->resena && $reserva->estado !== 'cancelada')
                                            <!-- Dialog modal para calificar -->
                                            <dialog id="modal-calificar-{{ $reserva->id }}" class="rounded-xl border border-slate-200 bg-white p-6 shadow-xl backdrop:bg-slate-900/50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white max-w-md w-full">
                                                <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-zinc-800">
                                                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Calificar "{{ $reserva->espacio?->nombre }}"</h3>
                                                    <button type="button" onclick="document.getElementById('modal-calificar-{{ $reserva->id }}').close()" class="text-slate-400 hover:text-slate-600">&times;</button>
                                                </div>
                                                <form method="POST" action="{{ route('cliente.reservas.calificar', $reserva) }}" class="mt-4 space-y-4 text-left">
                                                    @csrf
                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Puntuación (1 a 5 estrellas)</label>
                                                        <select name="puntuacion" required class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                                                            <option value="5" selected>⭐⭐⭐⭐⭐ (5 - Excelente)</option>
                                                            <option value="4">⭐⭐⭐⭐ (4 - Muy bueno)</option>
                                                            <option value="3">⭐⭐⭐ (3 - Bueno / Regular)</option>
                                                            <option value="2">⭐⭐ (2 - Puede mejorar)</option>
                                                            <option value="1">⭐ (1 - Deficiente)</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Comentario u opinión (opcional)</label>
                                                        <textarea name="comentario" rows="3" placeholder="¿Cómo estuvo el espacio y la atención en la sede?" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white p-2 text-sm dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"></textarea>
                                                    </div>
                                                    <div class="flex justify-end gap-2 pt-2">
                                                        <button type="button" onclick="document.getElementById('modal-calificar-{{ $reserva->id }}').close()" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 dark:border-zinc-700 dark:text-slate-300 dark:hover:bg-zinc-800">
                                                            Cerrar
                                                        </button>
                                                        <button type="submit" class="rounded-lg bg-amber-500 px-4 py-1.5 text-xs font-semibold text-white hover:bg-amber-600 shadow-sm">
                                                            Guardar Calificación
                                                        </button>
                                                    </div>
                                                </form>
                                            </dialog>
                                        @endif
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
