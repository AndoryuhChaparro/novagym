<x-layouts.app title="Editar Novedad - NovaGym">
    <div class="p-6 max-w-xl space-y-6">
        <h1 class="text-2xl font-bold text-white">Editar Novedad #{{ $novedad->Id_novedad }}</h1>
        <form action="{{ route('novedades.update', $novedad->Id_novedad) }}" method="POST" class="p-4 rounded-xl bg-zinc-900 border border-zinc-800 space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Reporte Asociado</label>
                <select name="FK_Id_reporte" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
                    @foreach($reportes as $r)
                        <option value="{{ $r->Id_reporte }}" @selected($r->Id_reporte == $novedad->FK_Id_reporte)>#{{ $r->Id_reporte }} - {{ $r->descripcion }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Equipo / Inventario</label>
                <select name="FK_Id_inventario" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
                    @foreach($items as $i)
                        <option value="{{ $i->Id_inventario }}" @selected($i->Id_inventario == $novedad->FK_Id_inventario)>{{ $i->nombre_item }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Detalle</label>
                <input type="text" name="detalle" value="{{ old('detalle', $novedad->detalle) }}" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
            </div>
            <div class="flex gap-3">
                <button type="submit" class="py-2 px-4 rounded-lg bg-emerald-600 text-white font-semibold">Guardar</button>
                <a href="{{ route('novedades.index') }}" class="py-2 px-4 rounded-lg bg-zinc-700 text-white">Cancelar</a>
            </div>
        </form>
    </div>
</x-layouts.app>