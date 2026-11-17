<x-layouts::app :title="'Publicar Espacio'">
    <div class="max-w-2xl mx-auto flex flex-col gap-6 p-4">
        <div>
            <a href="{{ route('proveedor.espacios') }}" class="inline-flex items-center gap-1 text-xs font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">
                ← Volver a mis espacios
            </a>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white mt-1">Publicar Nuevo Espacio</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Registra un espacio deportivo, sala o auditorio en tus sedes autorizadas</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <form action="{{ route('proveedor.espacios.store') }}" method="POST" class="flex flex-col gap-4">
                @csrf

                <div>
                    <label for="nombre" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Nombre del espacio</label>
                    <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}" placeholder="Ej. Cancha de Gras Sintético N° 2" required
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                    @error('nombre')
                        <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="sede_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Sede asignada</label>
                        <select name="sede_id" id="sede_id" required
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                            <option value="">Seleccione una sede...</option>
                            @foreach ($sedes as $s)
                                <option value="{{ $s->id }}" {{ old('sede_id') == $s->id ? 'selected' : '' }}>
                                    {{ $s->nombre }} ({{ $s->ciudad }})
                                </option>
                            @endforeach
                        </select>
                        @error('sede_id')
                            <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="tipo" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Tipo de espacio</label>
                        <select name="tipo" id="tipo" required
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                            <option value="">Seleccione tipo...</option>
                            @foreach ($tipos as $t)
                                <option value="{{ $t }}" {{ old('tipo') === $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                        @error('tipo')
                            <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="capacidad" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Capacidad (personas)</label>
                        <input type="number" name="capacidad" id="capacidad" value="{{ old('capacidad') }}" min="1" max="500" placeholder="Ej. 14" required
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                        @error('capacidad')
                            <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="precio_por_hora" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Precio por hora (S/)</label>
                        <input type="number" step="0.50" name="precio_por_hora" id="precio_por_hora" value="{{ old('precio_por_hora') }}" min="5" max="1000" placeholder="Ej. 50.00" required
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                        @error('precio_por_hora')
                            <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="descripcion" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Descripción o servicios incluidos</label>
                    <textarea name="descripcion" id="descripcion" rows="3" placeholder="Ej. Incluye reflectores LED, vestuarios con duchas y estacionamiento vigilado."
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">{{ old('descripcion') }}</textarea>
                    @error('descripcion')
                        <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 dark:border-zinc-800">
                    <a href="{{ route('proveedor.espacios') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-zinc-700 dark:text-slate-300 dark:hover:bg-zinc-800 transition-colors">
                        Cancelar
                    </a>
                    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                        Guardar y Publicar Espacio
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
