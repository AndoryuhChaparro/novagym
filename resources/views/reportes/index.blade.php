<x-layouts.app title="Reportes - NovaGym">
    <style>
        @font-face {
            font-family: 'Akira Expanded';
            src: url('{{ asset('fonts/Akira Expanded Demo.otf') }}') format('opentype');
            font-weight: 800;
            font-style: normal;
            font-display: swap;
        }

        @font-face {
            font-family: 'Nova Sans';
            src: url('{{ asset('fonts/Sanseriffic.otf') }}') format('opentype');
            font-weight: normal;
            font-style: normal;
            font-display: swap;
        }

        .nova-reportes-wrap {
            --burgundy: #6E1F2B;
            --purpura: #503870;
            --azul: #1E40AF;
            --fondo: #070B14;
            --tarjeta: #0D1322;
            background-color: var(--fondo);
            color: #FFFFFF;
            font-family: 'Nova Sans', ui-sans-serif, system-ui, sans-serif;
            min-height: 100%;
        }

        .nova-akira {
            font-family: 'Akira Expanded', 'Nova Sans', sans-serif;
            letter-spacing: 0.03em;
        }
    </style>

    <div class="nova-reportes-wrap p-6 lg:p-8 space-y-6">
        {{-- Encabezado y exportación --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="space-y-1">
                <p class="text-xs font-bold uppercase tracking-[0.22em]" style="color: rgba(255, 255, 255, 0.70);">
                    — CONTROL OPERATIVO NOVA GYM
                </p>
                <h1 class="nova-akira text-2xl sm:text-3xl uppercase text-white">
                    GESTIÓN DE <span style="color: var(--burgundy);">REPORTES</span>
                </h1>
            </div>

            <a
                href="{{ route('reportes.exportar') }}"
                style="background-color: var(--azul); border: 1px solid rgba(255, 255, 255, 0.15);"
                class="py-2.5 px-4 rounded-lg text-white font-bold uppercase text-xs tracking-wider hover:opacity-90 transition whitespace-nowrap"
            >
                Exportar Reporte CSV / Excel
            </a>
        </div>

        {{-- Mensaje de éxito --}}
        @if(session('success'))
            <div
                style="background-color: var(--purpura); border: 1px solid var(--azul);"
                class="p-3.5 rounded-xl text-white text-sm font-semibold"
            >
                {{ session('success') }}
            </div>
        @endif

        {{-- Errores de validación --}}
        @if($errors->any())
            <div
                style="background-color: var(--burgundy); border: 1px solid var(--azul);"
                class="p-3.5 rounded-xl text-white text-sm font-semibold"
            >
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Formulario para crear reporte --}}
        <form
            action="{{ route('reportes.store') }}"
            method="POST"
            style="background-color: var(--tarjeta); border: 1px solid rgba(30, 64, 175, 0.45);"
            class="p-5 rounded-2xl grid grid-cols-1 md:grid-cols-4 gap-4 items-end"
        >
            @csrf
            <div>
                <label for="fk-usuario-reporte" class="block text-xs font-bold uppercase tracking-wider mb-1.5" style="color: rgba(255, 255, 255, 0.75);">
                    Responsable
                </label>
                <select
                    id="fk-usuario-reporte"
                    name="FK_Id_usuario"
                    required
                    style="background-color: var(--fondo); border: 1px solid var(--azul);"
                    class="w-full rounded-lg text-white text-sm px-3 py-2.5 focus:outline-none"
                >
                    <option value="">Seleccione...</option>
                    @foreach($usuarios as $u)
                        <option value="{{ $u->Id_usuario }}" @selected(old('FK_Id_usuario') == $u->Id_usuario)>
                            {{ $u->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <label for="descripcion-reporte" class="block text-xs font-bold uppercase tracking-wider mb-1.5" style="color: rgba(255, 255, 255, 0.75);">
                    Descripción del Reporte
                </label>
                <input
                    id="descripcion-reporte"
                    type="text"
                    name="descripcion"
                    value="{{ old('descripcion') }}"
                    required
                    placeholder="Ej. Revisión mensual de maquinaria"
                    style="background-color: var(--fondo); border: 1px solid var(--azul);"
                    class="w-full rounded-lg text-white text-sm px-3.5 py-2.5 focus:outline-none"
                >
            </div>

            <button
                type="submit"
                style="background-color: var(--burgundy);"
                class="w-full py-2.5 px-4 rounded-lg text-white font-extrabold uppercase text-xs tracking-wider hover:opacity-90 transition cursor-pointer"
            >
                Crear Reporte
            </button>
        </form>

        {{-- Tabla de reportes --}}
        <div style="background-color: var(--tarjeta); border: 1px solid rgba(30, 64, 175, 0.45);" class="overflow-x-auto rounded-2xl">
            <table class="w-full text-left text-sm text-white">
                <thead style="background-color: rgba(80, 56, 112, 0.35); border-bottom: 1px solid rgba(30, 64, 175, 0.45);" class="text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3.5 font-bold">ID</th>
                        <th class="px-4 py-3.5 font-bold">Fecha</th>
                        <th class="px-4 py-3.5 font-bold">Usuario</th>
                        <th class="px-4 py-3.5 font-bold">Descripción</th>
                        <th class="px-4 py-3.5 font-bold text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y" style="border-color: rgba(30, 64, 175, 0.25);">
                    @forelse($reportes as $r)
                        <tr class="hover:bg-white/[0.03] transition">
                            <td class="px-4 py-3.5 font-semibold">{{ $r->Id_reporte }}</td>
                            <td class="px-4 py-3.5" style="color: rgba(255, 255, 255, 0.75);">{{ $r->fecha_creacion }}</td>
                            <td class="px-4 py-3.5">{{ $r->usuario->nombre ?? 'Usuario #' . $r->FK_Id_usuario }}</td>
                            <td class="px-4 py-3.5" style="color: rgba(255, 255, 255, 0.85);">{{ $r->descripcion }}</td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap space-x-2">
                                <a
                                    href="{{ route('reportes.edit', $r->Id_reporte) }}"
                                    style="background-color: var(--purpura); border: 1px solid var(--azul);"
                                    class="inline-block px-3 py-1.5 rounded-lg text-white text-xs font-bold uppercase hover:opacity-90 transition"
                                >
                                    Editar
                                </a>
                                <form
                                    action="{{ route('reportes.destroy', $r->Id_reporte) }}"
                                    method="POST"
                                    class="inline"
                                    onsubmit="return confirm('¿Eliminar reporte?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        style="background-color: var(--burgundy);"
                                        class="px-3 py-1.5 rounded-lg text-white text-xs font-bold uppercase hover:opacity-90 transition cursor-pointer"
                                    >
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-sm" style="color: rgba(255, 255, 255, 0.65);">
                                Sin reportes registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>