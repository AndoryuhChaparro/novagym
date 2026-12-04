
    <x-layouts.app title="Membresías - NovaGym">
    <div class="p-6 space-y-6">
        <h1 class="text-2xl font-bold text-white">Gestión de Membresías</h1>

        @if(session('success'))
            <div class="p-3 rounded bg-green-600/20 border border-green-500 text-green-300 text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Formulario Crear --}}
        <form action="{{ route('membresias.store') }}" method="POST" class="p-4 rounded-xl bg-zinc-900 border border-zinc-800 grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Usuario / Cliente</label>
                <select name="FK_Id_usuario" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
                    <option value="">Seleccione un usuario...</option>
                    @foreach($usuarios as $u)
                        <option value="{{ $u->Id_usuario }}">{{ $u->nombre }} ({{ $u->correo }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Tipo de Membresía</label>
                <select name="tipo_membresia" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
                    <option value="Mensual">Mensual</option>
                    <option value="Trimestral">Trimestral</option>
                    <option value="Semestral">Semestral</option>
                    <option value="Anual">Anual</option>
                </select>
            </div>
            <div>
                <button type="submit" class="w-full py-2 px-4 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold">
                    Registrar Membresía
                </button>
            </div>
        </form>

        {{-- Tabla Listar --}}
        <div class="overflow-x-auto rounded-xl border border-zinc-800">
            <table class="w-full text-left text-sm text-zinc-300">
                <thead class="bg-zinc-900 text-zinc-400 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Usuario</th>
                        <th class="px-4 py-3">Tipo de Membresía</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800 bg-zinc-950">
                    @forelse($membresias as $m)
                        <tr>
                            <td class="px-4 py-3">{{ $m->Id_membresia }}</td>
                            <td class="px-4 py-3">{{ $m->usuario->nombre ?? 'Usuario #'.$m->FK_Id_usuario }}</td>
                            <td class="px-4 py-3">{{ $m->tipo_membresia }}</td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('membresias.edit', $m->Id_membresia) }}" class="px-3 py-1 rounded bg-amber-600 hover:bg-amber-500 text-white text-xs">Editar</a>
                                <form action="{{ route('membresias.destroy', $m->Id_membresia) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar esta membresía?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 rounded bg-red-600 hover:bg-red-500 text-white text-xs">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-zinc-500">No hay membresías registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
