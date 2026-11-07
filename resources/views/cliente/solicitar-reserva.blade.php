<x-layouts::app :title="'Solicitar Reserva'">
    <div class="max-w-2xl mx-auto flex flex-col gap-6 p-4">
        <div>
            <a href="{{ route('cliente.catalogo') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-500">← Volver al catálogo</a>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white mt-1">Solicitar Reserva de Espacio</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Selecciona el horario y la duración para apartar tu espacio</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <form action="{{ route('cliente.reservas.store') }}" method="POST" class="flex flex-col gap-4">
                @csrf

                <div>
                    <label for="espacio_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Espacio deseado</label>
                    <select name="espacio_id" id="espacio_id" required
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                        <option value="">Selecciona un espacio...</option>
                        @foreach ($espacios as $id => $nombre)
                            <option value="{{ $id }}" @selected($espacioSeleccionado == $id)>{{ $nombre }}</option>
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
                            <option value="1">1 hora</option>
                            <option value="2" selected>2 horas</option>
                            <option value="3">3 horas</option>
                            <option value="4">4 horas</option>
                        </select>
                        @error('horas')
                            <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="metodo_pago" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Método de pago</label>
                        <select name="metodo_pago" id="metodo_pago" required
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                            <option value="yape">Yape / Plin</option>
                            <option value="transferencia">Transferencia Bancaria</option>
                            <option value="efectivo">Pago en el local</option>
                        </select>
                        @error('metodo_pago')
                            <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="comentarios" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Comentarios o peticiones especiales</label>
                    <textarea name="comentarios" id="comentarios" rows="2" placeholder="Ej. Necesitamos chalecos y balón número 5."
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"></textarea>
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
