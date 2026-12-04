<x-layouts.app title="Editar Membresía - NovaGym">
    <div class="p-6 max-w-xl space-y-6">
        <h1 class="text-2xl font-bold text-white">Editar Membresía #{{ $membresia->Id_membresia }}</h1>

        <form action="{{ route('membresias.update', $membresia->Id_membresia) }}" method="POST" class="p-4 rounded-xl bg-zinc-900 border border-zinc-800 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Usuario / Cliente</label>
                <select name="FK_Id_usuario" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
                    @foreach($usuarios as $u)
                        <option value="{{ $u->Id_usuario }}" @selected($u->Id_usuario == $membresia->FK_Id_usuario)>
                            {{ $u->nombre }} ({{ $u->correo }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Tipo de Membresía</label>
                <input type="text" name="tipo_membresia" value="{{ old('tipo_membresia', $membresia->tipo_membresia) }}" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
            </div>
            <div class="flex gap-3">
                <button type="submit" class="py-2 px-4 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold">Guardar Cambios</button>
                <a href="{{ route('membresias.index') }}" class="py-2 px-4 rounded-lg bg-zinc-700 hover:bg-zinc-600 text-white">Cancelar</a>
            </div>
        </form>
    </div>
</x-layouts.app>