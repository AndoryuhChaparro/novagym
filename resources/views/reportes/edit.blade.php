<x-layouts.app title="Editar Reporte - NovaGym">
    <div class="p-6 max-w-xl space-y-6">
        <h1 class="text-2xl font-bold text-white">Editar Reporte #{{ $reporte->Id_reporte }}</h1>
        <form action="{{ route('reportes.update', $reporte->Id_reporte) }}" method="POST" class="p-4 rounded-xl bg-zinc-900 border border-zinc-800 space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Responsable</label>
                <select name="FK_Id_usuario" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
                    @foreach($usuarios as $u)
                        <option value="{{ $u->Id_usuario }}" @selected($u->Id_usuario == $reporte->FK_Id_usuario)>{{ $u->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Fecha</label>
                <input type="date" name="fecha_creacion" value="{{ old('fecha_creacion', $reporte->fecha_creacion) }}" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
            </div>
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Descripción</label>
                <input type="text" name="descripcion" value="{{ old('descripcion', $reporte->descripcion) }}" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
            </div>
            <div class="flex gap-3">
                <button type="submit" class="py-2 px-4 rounded-lg bg-emerald-600 text-white font-semibold">Guardar</button>
                <a href="{{ route('reportes.index') }}" class="py-2 px-4 rounded-lg bg-zinc-700 text-white">Cancelar</a>
            </div>
        </form>
    </div>
</x-layouts.app>