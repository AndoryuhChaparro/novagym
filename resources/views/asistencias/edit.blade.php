<x-layouts.app title="Editar Asistencia - NovaGym">
    <div class="p-6 max-w-xl space-y-6">
        <h1 class="text-2xl font-bold text-white">Editar Asistencia #{{ $asistencia->Id_asistencia }}</h1>
        <form action="{{ route('asistencias.update', $asistencia->Id_asistencia) }}" method="POST" class="p-4 rounded-xl bg-zinc-900 border border-zinc-800 space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Usuario</label>
                <select name="FK_Id_usuario" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
                    @foreach($usuarios as $u)
                        <option value="{{ $u->Id_usuario }}" @selected($u->Id_usuario == $asistencia->FK_Id_usuario)>{{ $u->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Fecha y Hora</label>
                <input type="text" name="fecha_hora" value="{{ old('fecha_hora', $asistencia->fecha_hora) }}" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
            </div>
            <div class="flex gap-3">
                <button type="submit" class="py-2 px-4 rounded-lg bg-emerald-600 text-white font-semibold">Guardar</button>
                <a href="{{ route('asistencias.index') }}" class="py-2 px-4 rounded-lg bg-zinc-700 text-white">Cancelar</a>
            </div>
        </form>
    </div>
</x-layouts.app>