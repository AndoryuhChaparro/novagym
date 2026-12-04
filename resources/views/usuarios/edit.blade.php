<x-layouts.app title="Editar Usuario - NovaGym">
    <div class="p-6 max-w-xl space-y-6">
        <h1 class="text-2xl font-bold text-white">Editar Usuario #{{ $usuario->Id_usuario }}</h1>
        <form action="{{ route('usuarios.update', $usuario->Id_usuario) }}" method="POST" class="p-4 rounded-xl bg-zinc-900 border border-zinc-800 space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Nombre</label>
                <input type="text" name="nombre" value="{{ old('nombre', $usuario->nombre) }}" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
            </div>
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Correo</label>
                <input type="email" name="correo" value="{{ old('correo', $usuario->correo) }}" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
            </div>
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Rol</label>
                <select name="FK_Id_rol" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
                    @foreach($roles as $rol)
                        <option value="{{ $rol->Id_Rol }}" @selected($rol->Id_Rol == $usuario->FK_Id_rol)>{{ ucfirst($rol->Nombre_rol) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="py-2 px-4 rounded-lg bg-emerald-600 text-white font-semibold">Guardar</button>
                <a href="{{ route('usuarios.index') }}" class="py-2 px-4 rounded-lg bg-zinc-700 text-white">Cancelar</a>
            </div>
        </form>
    </div>
</x-layouts.app>