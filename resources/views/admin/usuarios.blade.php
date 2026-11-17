<x-layouts::app :title="'Gestión de Usuarios'">
    <div class="flex flex-col gap-6 p-4">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Gestión de Usuarios</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Listado de usuarios registrados en el sistema (conectado a la BD)</p>
            </div>
            <a href="{{ route('admin.usuarios.crear') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                + Nuevo Usuario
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

        <div class="rounded-xl border border-slate-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 dark:bg-zinc-800/50 dark:border-zinc-700">
                        <tr>
                            <th class="py-3.5 px-4 font-semibold">ID</th>
                            <th class="py-3.5 px-4 font-semibold">Nombre</th>
                            <th class="py-3.5 px-4 font-semibold">Email</th>
                            <th class="py-3.5 px-4 font-semibold">Teléfono</th>
                            <th class="py-3.5 px-4 font-semibold">Rol</th>
                            <th class="py-3.5 px-4 font-semibold">Estado</th>
                            <th class="py-3.5 px-4 font-semibold text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-zinc-800">
                        @foreach ($usuarios as $user)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-zinc-800/40 transition-colors">
                                <td class="py-3 px-4 font-mono text-xs text-slate-400">#USR-{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}</td>
                                <td class="py-3 px-4 font-medium text-slate-900 dark:text-white">{{ $user->name }}</td>
                                <td class="py-3 px-4">{{ $user->email }}</td>
                                <td class="py-3 px-4 text-slate-500 font-mono text-xs">{{ $user->telefono ?? '-' }}</td>
                                <td class="py-3 px-4">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold
                                        @if($user->role === 'admin') bg-purple-100 text-purple-700 dark:bg-purple-950/40 dark:text-purple-300
                                        @elseif($user->role === 'proveedor') bg-blue-100 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300
                                        @else bg-green-100 text-green-700 dark:bg-green-950/40 dark:text-green-300 @endif">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium {{ $user->estado === 'activo' ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                        <span class="size-1.5 rounded-full {{ $user->estado === 'activo' ? 'bg-emerald-600' : 'bg-rose-600' }}"></span>
                                        {{ ucfirst($user->estado ?? 'activo') }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <span class="rounded bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-600 dark:bg-zinc-800 dark:text-slate-400">
                                        Registrado
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts::app>
