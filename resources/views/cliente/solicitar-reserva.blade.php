<x-layouts::app :title="'Solicitar Reserva'">
    <div class="max-w-2xl mx-auto flex flex-col gap-6 p-4">
        <div>
            <a href="{{ route('cliente.catalogo') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-500">← Volver al catálogo</a>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white mt-1">Solicitar Reserva de Espacio</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Selecciona el horario y la duración para apartar tu espacio (registro en BD)</p>
        </div>

        @if ($errors->any())
            <div class="rounded-lg bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800 dark:bg-rose-950/30 dark:border-rose-800 dark:text-rose-300">
                <p class="font-semibold">Por favor corrige los siguientes errores:</p>
                <ul class="list-disc list-inside mt-1 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <form action="{{ route('cliente.reservas.store') }}" method="POST" class="flex flex-col gap-4">
                @csrf

                <div>
                    <label for="espacio_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Espacio deseado</label>
                    <select name="espacio_id" id="espacio_id" required
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                        <option value="">Selecciona un espacio...</option>
                        @foreach ($espacios as $espacio)
                            <option value="{{ $espacio->id }}" @selected(old('espacio_id', $espacioSeleccionado) == $espacio->id)>
                                {{ $espacio->nombre }} (S/ {{ number_format($espacio->precio_por_hora, 2) }}/h - {{ $espacio->sede?->nombre }})
                            </option>
                        @endforeach
                    </select>
                    @error('espacio_id')
                        <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="fecha" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Fecha de uso</label>
                        <input type="date" name="fecha" id="fecha" value="{{ old('fecha', date('Y-m-d')) }}" required
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                        @error('fecha')
                            <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="hora_inicio" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Hora de inicio</label>
                        <input type="time" name="hora_inicio" id="hora_inicio" value="{{ old('hora_inicio', '18:00') }}" required
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                        @error('hora_inicio')
                            <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="horas" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Duración en horas</label>
                        <select name="horas" id="horas" required
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                            <option value="1" @selected(old('horas') == 1)>1 hora</option>
                            <option value="2" @selected(old('horas', 2) == 2)>2 horas</option>
                            <option value="3" @selected(old('horas') == 3)>3 horas</option>
                            <option value="4" @selected(old('horas') == 4)>4 horas</option>
                            <option value="5" @selected(old('horas') == 5)>5 horas</option>
                            <option value="6" @selected(old('horas') == 6)>6 horas</option>
                        </select>
                        @error('horas')
                            <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="metodo_pago" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Método de pago</label>
                        <select name="metodo_pago" id="metodo_pago" required
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                            <option value="yape" @selected(old('metodo_pago') == 'yape')>Yape / Plin</option>
                            <option value="transferencia" @selected(old('metodo_pago') == 'transferencia')>Transferencia Bancaria</option>
                            <option value="efectivo" @selected(old('metodo_pago') == 'efectivo')>Pago en el local</option>
                        </select>
                        @error('metodo_pago')
                            <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="comentarios" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Comentarios o peticiones especiales</label>
                    <textarea name="comentarios" id="comentarios" rows="2" placeholder="Ej. Necesitamos chalecos y balón número 5."
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">{{ old('comentarios') }}</textarea>
                    @error('comentarios')
                        <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 dark:border-zinc-800">
                    <a href="{{ route('cliente.catalogo') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-zinc-700 dark:text-slate-300 dark:hover:bg-zinc-800 transition-colors">
                        Cancelar
                    </a>
                    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                        Confirmar y Solicitar Reserva
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
