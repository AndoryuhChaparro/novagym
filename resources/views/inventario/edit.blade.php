<x-layouts.app title="Editar Inventario - NovaGym">
    <div class="p-6 max-w-xl space-y-6">
        <h1 class="text-2xl font-bold text-white">Editar Ítem #{{ $item->Id_inventario }}</h1>
        <form action="{{ route('inventario.update', $item->Id_inventario) }}" method="POST" class="p-4 rounded-xl bg-zinc-900 border border-zinc-800 space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Nombre del Ítem</label>
                <input type="text" name="nombre_item" value="{{ old('nombre_item', $item->nombre_item) }}" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
            </div>
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Cantidad</label>
                <input type="number" name="cantidad" min="0" value="{{ old('cantidad', $item->cantidad) }}" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
            </div>
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Estado</label>
                <input type="text" name="estado" value="{{ old('estado', $item->estado) }}" required class="w-full rounded-lg bg-zinc-800 border-zinc-700 text-white p-2">
            </div>
            <div class="flex gap-3">
                <button type="submit" class="py-2 px-4 rounded-lg bg-emerald-600 text-white font-semibold">Guardar</button>
                <a href="{{ route('inventario.index') }}" class="py-2 px-4 rounded-lg bg-zinc-700 text-white">Cancelar</a>
            </div>
        </form>
    </div>
</x-layouts.app>