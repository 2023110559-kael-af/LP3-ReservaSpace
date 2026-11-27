<x-layouts::app :title="'Panel de Administrador'">
    <div class="flex flex-col gap-6 p-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Panel de Control - Administrador</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Resumen general y métricas del sistema ReservaSpace (datos reales de la BD)</p>
            </div>
            <a href="{{ route('admin.reportes') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                Ver Reportes y Analíticas
            </a>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <span class="text-xs font-medium text-slate-500 uppercase dark:text-slate-400">Total Usuarios</span>
                <p class="mt-2 text-3xl font-bold text-indigo-600">{{ $stats['usuarios'] }}</p>
                <span class="text-xs text-emerald-600">Registrados en la plataforma</span>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <span class="text-xs font-medium text-slate-500 uppercase dark:text-slate-400">Espacios Publicados</span>
                <p class="mt-2 text-3xl font-bold text-indigo-600">{{ $stats['espacios'] }}</p>
                <span class="text-xs text-slate-400">Canchas, salas y auditorios</span>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <span class="text-xs font-medium text-slate-500 uppercase dark:text-slate-400">Sedes Registradas</span>
                <p class="mt-2 text-3xl font-bold text-indigo-600">{{ $stats['sedes'] }}</p>
                <span class="text-xs text-slate-400">Ciudad de Huánuco</span>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <span class="text-xs font-medium text-slate-500 uppercase dark:text-slate-400">Reservas Globales</span>
                <p class="mt-2 text-3xl font-bold text-indigo-600">{{ $stats['reservas'] }}</p>
                <span class="text-xs text-emerald-600">Histórico de reservas</span>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <div class="flex items-center justify-between pb-4">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Últimos Usuarios Registrados</h2>
                <a href="{{ route('admin.usuarios') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Ver todos los usuarios</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                    <thead class="border-b border-slate-200 text-xs uppercase text-slate-400 dark:border-zinc-700">
                        <tr>
                            <th class="py-3 px-4">ID</th>
                            <th class="py-3 px-4">Nombre</th>
                            <th class="py-3 px-4">Email</th>
                            <th class="py-3 px-4">Rol</th>
                            <th class="py-3 px-4">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-zinc-800">
                        @foreach ($ultimosUsuarios as $user)
                            <tr>
                                <td class="py-3 px-4 font-mono text-xs">#USR-{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}</td>
                                <td class="py-3 px-4 font-medium text-slate-900 dark:text-white">{{ $user->name }}</td>
                                <td class="py-3 px-4">{{ $user->email }}</td>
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
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts::app>
