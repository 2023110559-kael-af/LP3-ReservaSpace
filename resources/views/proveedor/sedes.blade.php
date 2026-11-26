<x-layouts::app :title="'Mis Sedes'">
    <div class="flex flex-col gap-6 p-4">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Mis Sedes Comerciales</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Administra los locales físicos y complejos deportivos donde operas en Huánuco</p>
            </div>
            <a href="{{ route('proveedor.espacios.crear') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                + Publicar Espacio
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

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Formulario para agregar nueva sede -->
            <div class="lg:col-span-1 rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Registrar Nueva Sede</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">Añade una nueva ubicación para asociar canchas y salones.</p>

                <form method="POST" action="{{ route('proveedor.sedes.store') }}" class="flex flex-col gap-4">
                    @csrf

                    <div>
                        <label for="nombre" class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Nombre de la Sede</label>
                        <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}" placeholder="Ej. Complejo Deportivo Paucarbamba" required
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                        @error('nombre')
                            <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="direccion" class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Dirección Física</label>
                        <input type="text" name="direccion" id="direccion" value="{{ old('direccion') }}" placeholder="Ej. Jr. Tarapacá 420" required
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                        @error('direccion')
                            <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="ciudad" class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Ciudad</label>
                        <input type="text" name="ciudad" id="ciudad" value="Huánuco" readonly
                            class="mt-1 block w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-slate-400">
                    </div>

                    <button type="submit" class="mt-2 w-full rounded-lg bg-indigo-600 py-2.5 px-4 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                        Guardar Sede
                    </button>
                </form>
            </div>

            <!-- Listado de sedes existentes -->
            <div class="lg:col-span-2 rounded-xl border border-slate-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900 overflow-hidden">
                <div class="p-6 border-b border-slate-100 dark:border-zinc-800">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Sedes Activas ({{ $sedes->count() }})</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Locales habilitados para la recepción de clientes y reservas</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 dark:bg-zinc-800/50 dark:border-zinc-700">
                            <tr>
                                <th class="py-3 px-4">Código</th>
                                <th class="py-3 px-4">Nombre de la Sede</th>
                                <th class="py-3 px-4">Dirección</th>
                                <th class="py-3 px-4">Espacios</th>
                                <th class="py-3 px-4">Estado</th>
                                <th class="py-3 px-4 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-zinc-800">
                            @foreach ($sedes as $sede)
                                <tr class="hover:bg-slate-50/50 dark:hover:bg-zinc-800/40 transition-colors">
                                    <td class="py-3.5 px-4 font-mono text-xs text-slate-400">#SED-{{ str_pad($sede->id, 3, '0', STR_PAD_LEFT) }}</td>
                                    <td class="py-3.5 px-4 font-medium text-slate-900 dark:text-white">{{ $sede->nombre }}</td>
                                    <td class="py-3.5 px-4 text-xs">📍 {{ $sede->direccion }}</td>
                                    <td class="py-3.5 px-4">
                                        <span class="rounded bg-indigo-50 px-2 py-0.5 text-xs font-semibold text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-300">
                                            {{ $sede->espacios_count ?? 0 }} espacio(s)
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-600 dark:text-emerald-400">
                                            <span class="size-1.5 rounded-full bg-emerald-600"></span>
                                            Activa
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <button type="button" onclick="document.getElementById('modal-editar-sede-{{ $sede->id }}').showModal()" class="rounded-lg border border-slate-300 px-2 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50 dark:border-zinc-700 dark:text-slate-300 dark:hover:bg-zinc-800">
                                            Editar
                                        </button>

                                        <dialog id="modal-editar-sede-{{ $sede->id }}" class="rounded-xl border border-slate-200 bg-white p-6 shadow-xl backdrop:bg-slate-900/50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white max-w-md w-full text-left">
                                            <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-zinc-800">
                                                <h3 class="text-base font-bold text-slate-900 dark:text-white">Editar Sede</h3>
                                                <button type="button" onclick="document.getElementById('modal-editar-sede-{{ $sede->id }}').close()" class="text-slate-400 hover:text-slate-600">&times;</button>
                                            </div>
                                            <form method="POST" action="{{ route('proveedor.sedes.update', $sede) }}" class="mt-4 space-y-4">
                                                @csrf
                                                @method('PUT')
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Nombre de la Sede</label>
                                                    <input type="text" name="nombre" value="{{ $sede->nombre }}" required class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Dirección Física</label>
                                                    <input type="text" name="direccion" value="{{ $sede->direccion }}" required class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                                                </div>
                                                <div class="flex justify-end gap-2 pt-2">
                                                    <button type="button" onclick="document.getElementById('modal-editar-sede-{{ $sede->id }}').close()" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 dark:border-zinc-700 dark:text-slate-300">Cancelar</button>
                                                    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-1.5 text-xs font-semibold text-white hover:bg-indigo-500 shadow-sm">Actualizar</button>
                                                </div>
                                            </form>
                                        </dialog>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
