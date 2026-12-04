<x-layouts.app title="Inventario - NovaGym">
    <div class="p-6 space-y-6">
        <h1 class="text-2xl font-bold text-white">Gestión de Inventario</h1>

        @if(session('success'))
            <div class="p-3 rounded bg-green-600/20 border border-green-500 text-green-300 text-sm">{{ session('success') }}</div>
        @endif

        <form action="{{ route('inventario.store') }}" method="POST" class="p-4 rounded-xl bg-zinc-900 border border-zinc-800 grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Equipo / Ítem</label>
                <input type="text" name="nombre_item" required placeholder="Ej. Mancuernas 20kg" class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
            </div>
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Cantidad</label>
                <input type="number" name="cantidad" min="0" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
            </div>
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Estado</label>
                <select name="estado" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
                    <option value="Disponible">Disponible</option>
                    <option value="En mantenimiento">En mantenimiento</option>
                    <option value="Dañado">Dañado</option>
                </select>
            </div>
            <button type="submit" class="py-2 px-4 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold">Agregar Ítem</button>
        </form>

        <div class="overflow-x-auto rounded-xl border border-zinc-800">
            <table class="w-full text-left text-sm text-zinc-300">
                <thead class="bg-zinc-900 text-zinc-400 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Ítem</th>
                        <th class="px-4 py-3">Cantidad</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800 bg-zinc-950">
                    @if($items->isEmpty())
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-zinc-500">Sin registros en inventario.</td>
                        </tr>
                    @else
                        @foreach($items as $item)
                            <tr>
                                <td class="px-4 py-3">{{ $item->Id_inventario }}</td>
                                <td class="px-4 py-3">{{ $item->nombre_item }}</td>
                                <td class="px-4 py-3">{{ $item->cantidad }}</td>
                                <td class="px-4 py-3">{{ $item->estado }}</td>
                                <td class="px-4 py-3 text-right space-x-2">
                                    <a href="{{ route('inventario.edit', $item->Id_inventario) }}" class="px-3 py-1 rounded bg-amber-600 hover:bg-amber-500 text-white text-xs">Editar</a>
                                    <form action="{{ route('inventario.destroy', $item->Id_inventario) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar ítem?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 rounded bg-red-600 hover:bg-red-500 text-white text-xs">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>