<x-layouts.app title="Novedades - NovaGym">
    <div class="p-6 space-y-6">
        <h1 class="text-2xl font-bold text-white">Gestión de Novedades</h1>

        @if(session('success'))
            <div class="p-3 rounded bg-green-600/20 border border-green-500 text-green-300 text-sm">{{ session('success') }}</div>
        @endif

        <form action="{{ route('novedades.store') }}" method="POST" class="p-4 rounded-xl bg-zinc-900 border border-zinc-800 grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Reporte Asociado</label>
                <select name="FK_Id_reporte" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
                    <option value="">Seleccione reporte...</option>
                    @foreach($reportes as $r)
                        <option value="{{ $r->Id_reporte }}">#{{ $r->Id_reporte }} - {{ $r->descripcion }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Equipo / Inventario</label>
                <select name="FK_Id_inventario" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
                    <option value="">Seleccione equipo...</option>
                    @foreach($items as $i)
                        <option value="{{ $i->Id_inventario }}">{{ $i->nombre_item }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Detalle de la Novedad</label>
                <input type="text" name="detalle" required placeholder="Ej. Cable desgastado" class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
            </div>
            <button type="submit" class="py-2 px-4 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold">Registrar Novedad</button>
        </form>

        <div class="overflow-x-auto rounded-xl border border-zinc-800">
            <table class="w-full text-left text-sm text-zinc-300">
                <thead class="bg-zinc-900 text-zinc-400 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Reporte</th>
                        <th class="px-4 py-3">Equipo</th>
                        <th class="px-4 py-3">Detalle</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800 bg-zinc-950">
                    @forelse($novedades as $n)
                        <tr>
                            <td class="px-4 py-3">{{ $n->Id_novedad }}</td>
                            <td class="px-4 py-3">#{{ $n->FK_Id_reporte }} - {{ $n->reporte->descripcion ?? '' }}</td>
                            <td class="px-4 py-3">{{ $n->inventario->nombre_item ?? 'Ítem #'.$n->FK_Id_inventario }}</td>
                            <td class="px-4 py-3">{{ $n->detalle }}</td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('novedades.edit', $n->Id_novedad) }}" class="px-3 py-1 rounded bg-amber-600 text-white text-xs">Editar</a>
                                <form action="{{ route('novedades.destroy', $n->Id_novedad) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar novedad?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1 rounded bg-red-600 text-white text-xs">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-zinc-500">Sin novedades registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>