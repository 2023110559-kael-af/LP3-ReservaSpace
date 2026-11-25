<x-layouts::app :title="'Comprobante de Reserva #RS-' . str_pad($reserva->id, 4, '0', STR_PAD_LEFT)">
    <div class="flex flex-col gap-6 p-4 max-w-4xl mx-auto">
        <!-- Barra superior de acciones -->
        <div class="flex items-center justify-between no-print">
            <a href="{{ route('cliente.reservas') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-indigo-600 dark:text-slate-300 dark:hover:text-indigo-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Volver a Mis Reservas
            </a>

            <div class="flex items-center gap-3">
                <button onclick="window.print()" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    Imprimir Comprobante
                </button>
            </div>
        </div>

        <!-- Tarjeta del comprobante / ticket -->
        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm dark:border-zinc-700 dark:bg-zinc-900 print:border-none print:shadow-none">
            <!-- Encabezado del ticket -->
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between border-b border-slate-200 pb-6 dark:border-zinc-700">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-2xl font-black text-indigo-600 dark:text-indigo-400 tracking-tight">Reserva<span class="text-slate-900 dark:text-white">Space</span></span>
                        <span class="rounded bg-indigo-100 px-2 py-0.5 text-xs font-bold text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300">Huánuco</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">Plataforma de Gestión y Alquiler de Espacios Deportivos y Corporativos</p>
                </div>
                <div class="sm:text-right">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Código de Reserva</span>
                    <span class="text-xl font-mono font-extrabold text-indigo-600 dark:text-indigo-400">#RS-{{ str_pad($reserva->id, 4, '0', STR_PAD_LEFT) }}</span>
                    <div class="mt-1">
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-bold
                            @if($reserva->estado === 'confirmada') bg-emerald-100 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300
                            @elseif($reserva->estado === 'cancelada') bg-rose-100 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300
                            @elseif($reserva->estado === 'completada') bg-slate-100 text-slate-700 dark:bg-zinc-800 dark:text-slate-300
                            @else bg-amber-100 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 @endif">
                            Estado: {{ ucfirst($reserva->estado) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Datos en dos columnas -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 py-6 border-b border-slate-200 dark:border-zinc-700 text-sm">
                <!-- Información del cliente -->
                <div class="space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Datos del Cliente</h3>
                    <div>
                        <p class="text-xs text-slate-500">Nombre completo</p>
                        <p class="font-semibold text-slate-900 dark:text-white">{{ $reserva->user?->name ?? 'Cliente Registrado' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Correo electrónico</p>
                        <p class="text-slate-700 dark:text-slate-300">{{ $reserva->user?->email ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Teléfono de contacto</p>
                        <p class="text-slate-700 dark:text-slate-300">{{ $reserva->user?->telefono ?? '912345678' }}</p>
                    </div>
                </div>

                <!-- Información del espacio y sede -->
                <div class="space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Espacio Reservado</h3>
                    <div>
                        <p class="text-xs text-slate-500">Espacio</p>
                        <p class="font-semibold text-slate-900 dark:text-white">{{ $reserva->espacio?->nombre ?? 'Espacio' }} ({{ $reserva->espacio?->tipo ?? 'General' }})</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Sede y Dirección</p>
                        <p class="text-slate-700 dark:text-slate-300">
                            {{ $reserva->espacio?->sede?->nombre ?? 'Sede Central' }} · {{ $reserva->espacio?->sede?->direccion ?? 'Huánuco' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Capacidad permitida</p>
                        <p class="text-slate-700 dark:text-slate-300">{{ $reserva->espacio?->capacidad ?? '-' }} personas</p>
                    </div>
                </div>
            </div>

            <!-- Horarios y fechas -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 py-6 border-b border-slate-200 dark:border-zinc-700 text-sm">
                <div>
                    <span class="text-xs text-slate-500 block">Fecha y Hora Inicio</span>
                    <span class="font-medium text-slate-900 dark:text-white">
                        {{ $reserva->fecha_inicio ? \Carbon\Carbon::parse($reserva->fecha_inicio)->format('d/m/Y - h:i A') : '-' }}
                    </span>
                </div>
                <div>
                    <span class="text-xs text-slate-500 block">Fecha y Hora Fin</span>
                    <span class="font-medium text-slate-900 dark:text-white">
                        {{ $reserva->fecha_fin ? \Carbon\Carbon::parse($reserva->fecha_fin)->format('d/m/Y - h:i A') : '-' }}
                    </span>
                </div>
                <div>
                    <span class="text-xs text-slate-500 block">Duración Total</span>
                    <span class="font-medium text-slate-900 dark:text-white">{{ $reserva->horas ?? 1 }} hora(s)</span>
                </div>
            </div>

            <!-- Tabla de conceptos y desglose de pago -->
            <div class="py-6 border-b border-slate-200 dark:border-zinc-700">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="text-xs uppercase text-slate-400">
                            <th class="py-2">Concepto</th>
                            <th class="py-2 text-center">Duración</th>
                            <th class="py-2 text-right">Tarifa / Hora</th>
                            <th class="py-2 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-zinc-800">
                        <tr>
                            <td class="py-3">
                                <p class="font-semibold text-slate-900 dark:text-white">Alquiler de {{ $reserva->espacio?->nombre }}</p>
                                <p class="text-xs text-slate-500">Método de Pago: <span class="uppercase font-mono font-semibold">{{ $reserva->metodo_pago ?? 'Yape' }}</span></p>
                                @if($reserva->comentarios)
                                    <p class="text-xs text-slate-400 mt-1 italic">Nota: {{ $reserva->comentarios }}</p>
                                @endif
                            </td>
                            <td class="py-3 text-center text-slate-700 dark:text-slate-300">{{ $reserva->horas ?? 1 }} hr(s)</td>
                            <td class="py-3 text-right text-slate-700 dark:text-slate-300">S/ {{ number_format($reserva->espacio?->precio_por_hora ?? ($reserva->total / max(1, $reserva->horas)), 2) }}</td>
                            <td class="py-3 text-right font-bold text-slate-900 dark:text-white">S/ {{ number_format($reserva->total, 2) }}</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr class="border-t border-slate-200 dark:border-zinc-700">
                            <td colspan="3" class="py-4 text-right text-sm font-bold text-slate-900 dark:text-white">TOTAL PAGADO / A PAGAR:</td>
                            <td class="py-4 text-right text-xl font-extrabold text-indigo-600 dark:text-indigo-400">S/ {{ number_format($reserva->total, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Calificación y reseña del cliente (si existe) -->
            @if($reserva->resena)
                <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50/50 p-4 dark:border-amber-900/50 dark:bg-amber-950/20">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-amber-700 dark:text-amber-400">Tu Calificación de este Espacio</span>
                        <div class="flex items-center text-amber-500 text-sm">
                            @for($i = 1; $i <= 5; $i++)
                                <span>{{ $i <= $reserva->resena->puntuacion ? '★' : '☆' }}</span>
                            @endfor
                            <span class="ml-1.5 text-xs font-bold text-slate-700 dark:text-slate-300">({{ $reserva->resena->puntuacion }}/5 estrellas)</span>
                        </div>
                    </div>
                    @if($reserva->resena->comentario)
                        <p class="mt-2 text-xs italic text-slate-600 dark:text-slate-300">"{{ $reserva->resena->comentario }}"</p>
                    @endif
                </div>
            @endif

            <!-- Pie de comprobante con validador de seguridad -->
            <div class="pt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 text-xs text-slate-500">
                <div>
                    <p class="font-mono text-slate-400">HASH DE VERIFICACIÓN: {{ strtoupper(substr(md5($reserva->id . $reserva->created_at . 'RS_HUANUCO'), 0, 16)) }}</p>
                    <p class="mt-0.5">Presenta este comprobante digital o impreso al ingresar al local.</p>
                </div>
                <div class="text-right">
                    <p>ReservaSpace © 2026 Huánuco, Perú</p>
                    <p class="text-slate-400">Soporte: soporte@reservaspace.com</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>

