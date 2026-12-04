<x-layouts.app title="Usuarios - NovaGym">
    <div class="p-6 space-y-6">
        <h1 class="text-2xl font-bold text-white">Gestión de Usuarios</h1>

        @if(session('success'))
            <div class="p-3 rounded bg-green-600/20 border border-green-500 text-green-300 text-sm">{{ session('success') }}</div>
        @endif

        <form action="{{ route('usuarios.store') }}" method="POST" class="p-4 rounded-xl bg-zinc-900 border border-zinc-800 grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Nombre completo</label>
                <input type="text" name="nombre" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
            </div>
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Correo electrónico</label>
                <input type="email" name="correo" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
            </div>
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Rol</label>
                <select name="FK_Id_rol" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
                    @foreach($roles as $rol)
                        <option value="{{ $rol->Id_Rol }}">{{ ucfirst($rol->Nombre_rol) }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="py-2 px-4 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold">Registrar Usuario</button>
        </form>

        <div class="overflow-x-auto rounded-xl border border-zinc-800">
            <table class="w-full text-left text-sm text-zinc-300">
                <thead class="bg-zinc-900 text-zinc-400 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Nombre</th>
                        <th class="px-4 py-3">Correo</th>
                        <th class="px-4 py-3">Rol</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800 bg-zinc-950">
                    @forelse($usuarios as $u)
                        <tr>
                            <td class="px-4 py-3">{{ $u->Id_usuario }}</td>
                            <td class="px-4 py-3">{{ $u->nombre }}</td>
                            <td class="px-4 py-3">{{ $u->correo }}</td>
                            <td class="px-4 py-3">{{ ucfirst($u->rol->Nombre_rol ?? 'N/A') }}</td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('usuarios.edit', $u->Id_usuario) }}" class="px-3 py-1 rounded bg-amber-600 text-white text-xs">Editar</a>
                                <form action="{{ route('usuarios.destroy', $u->Id_usuario) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar usuario?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1 rounded bg-red-600 text-white text-xs">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-zinc-500">Sin usuarios registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>