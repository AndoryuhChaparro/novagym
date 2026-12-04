<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel NOVA GYM | {{ strtoupper($rolActual ?? 'cliente') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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

        :root {
            --burgundy: #6E1F2B;
            --purpura: #503870;
            --azul: #1E40AF;
            --fondo: #070B14;
            --fondo-profundo: #04070E;
            --tarjeta: #0D1322;
        }

        body {
            background-color: var(--fondo);
            color: #FFFFFF;
            margin: 0;
            font-family: 'Nova Sans', ui-sans-serif, system-ui, sans-serif;
        }

        .font-akira, h1, h2, h3 {
            font-family: 'Akira Expanded', 'Nova Sans', sans-serif;
            letter-spacing: 0.03em;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col lg:flex-row antialiased">

    {{-- Sidebar izquierdo adaptado estrictamente al rol del usuario --}}
    <aside style="background-color: var(--fondo-profundo); border-color: rgba(30, 64, 175, 0.35);" class="w-full lg:w-72 border-b lg:border-b-0 lg:border-r p-6 flex flex-col justify-between gap-8 shrink-0">
        <div class="space-y-8">
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="inline-flex flex-col items-end px-3.5 py-1.5 rounded-lg leading-none" style="background-color: var(--tarjeta); border: 1px solid rgba(30, 64, 175, 0.4);">
                    <span class="font-akira italic tracking-tighter text-lg flex items-center">
                        <span class="text-white">NO</span>
                        <span class="text-white -mx-0.5">/</span>
                        <span style="color: var(--purpura);">VA</span>
                    </span>
                    <span style="color: var(--purpura);" class="text-[9px] font-extrabold tracking-[0.42em] mt-0.5">GYM</span>
                </a>

                <span style="background-color: var(--purpura);" class="px-2.5 py-1 rounded text-[11px] font-extrabold uppercase text-white">
                    {{ strtoupper($rolActual ?? 'CLIENTE') }}
                </span>
            </div>

            {{-- Menú según rol --}}
            <nav aria-label="Menú del panel" class="space-y-2 text-sm font-semibold">
                <button type="button" onclick="mostrarVistaPanel('resumen')" id="nav-resumen" style="background-color: var(--purpura); border: 1px solid var(--azul);" class="w-full text-left px-4 py-2.5 rounded-lg text-white cursor-pointer transition">
                    Inicio
                </button>

                @if(($rolActual ?? 'cliente') === 'cliente')
                    <button type="button" onclick="mostrarVistaPanel('membresia')" id="nav-membresia" style="color: rgba(255, 255, 255, 0.70);" class="w-full text-left px-4 py-2.5 rounded-lg hover:bg-[#0D1322] hover:text-white cursor-pointer transition">
                        Mi membresía
                    </button>
                    <button type="button" onclick="mostrarVistaPanel('asistencias-cliente')" id="nav-asistencias-cliente" style="color: rgba(255, 255, 255, 0.70);" class="w-full text-left px-4 py-2.5 rounded-lg hover:bg-[#0D1322] hover:text-white cursor-pointer transition">
                        Historial de asistencias
                    </button>
                    <button type="button" onclick="mostrarVistaPanel('avisos-cliente')" id="nav-avisos-cliente" style="color: rgba(255, 255, 255, 0.70);" class="w-full text-left px-4 py-2.5 rounded-lg hover:bg-[#0D1322] hover:text-white cursor-pointer transition">
                        Novedades y avisos
                    </button>
                @elseif(($rolActual ?? 'cliente') === 'coach')
                    <a href="{{ route('asistencias.index') }}" style="color: rgba(255, 255, 255, 0.70);" class="block px-4 py-2.5 rounded-lg hover:bg-[#0D1322] hover:text-white transition">
                        Asistencias de hoy
                    </a>
                    <a href="{{ route('novedades.index') }}" style="color: rgba(255, 255, 255, 0.70);" class="block px-4 py-2.5 rounded-lg hover:bg-[#0D1322] hover:text-white transition">
                        Novedades / reportes
                    </a>
                    <a href="{{ route('usuarios.index') }}" style="color: rgba(255, 255, 255, 0.70);" class="block px-4 py-2.5 rounded-lg hover:bg-[#0D1322] hover:text-white transition">
                        Buscar cliente
                    </a>
                @else
                    <a href="{{ route('usuarios.index') }}" style="color: rgba(255, 255, 255, 0.70);" class="block px-4 py-2.5 rounded-lg hover:bg-[#0D1322] hover:text-white transition">
                        Usuarios
                    </a>
                    <a href="{{ route('membresias.index') }}" style="color: rgba(255, 255, 255, 0.70);" class="block px-4 py-2.5 rounded-lg hover:bg-[#0D1322] hover:text-white transition">
                        Membresías
                    </a>
                    <a href="{{ route('asistencias.index') }}" style="color: rgba(255, 255, 255, 0.70);" class="block px-4 py-2.5 rounded-lg hover:bg-[#0D1322] hover:text-white transition">
                        Asistencias
                    </a>
                    <a href="{{ route('inventario.index') }}" style="color: rgba(255, 255, 255, 0.70);" class="block px-4 py-2.5 rounded-lg hover:bg-[#0D1322] hover:text-white transition">
                        Inventario
                    </a>
                    <a href="{{ route('novedades.index') }}" style="color: rgba(255, 255, 255, 0.70);" class="block px-4 py-2.5 rounded-lg hover:bg-[#0D1322] hover:text-white transition">
                        Novedades
                    </a>
                    <a href="{{ route('reportes.index') }}" style="color: rgba(255, 255, 255, 0.70);" class="block px-4 py-2.5 rounded-lg hover:bg-[#0D1322] hover:text-white transition">
                        Reportes
                    </a>
                @endif
            </nav>
        </div>

        {{-- Perfil y cierre de sesión --}}
        <div class="space-y-3 pt-6" style="border-top: 1px solid rgba(30, 64, 175, 0.35);">
            <div style="background-color: var(--tarjeta);" class="rounded-xl p-3.5">
                <p class="text-xs font-bold uppercase text-white truncate">{{ Auth::user()->name }}</p>
                <p style="color: rgba(255, 255, 255, 0.70);" class="text-xs truncate">{{ Auth::user()->email }}</p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('home') }}" style="border: 1px solid var(--azul);" class="flex-1 text-center py-2 rounded-lg text-xs font-bold uppercase text-white hover:bg-[#0D1322] transition">
                    Inicio Web
                </a>
                <form method="POST" action="{{ route('logout') }}" class="flex-1">
                    @csrf
                    <button type="submit" style="background-color: var(--burgundy);" class="w-full py-2 rounded-lg text-xs font-bold uppercase text-white hover:opacity-90 transition cursor-pointer">
                        Salir
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Área principal --}}
    <main class="flex-1 p-6 lg:p-10 space-y-8">

        @if (session('status'))
            <div style="background-color: var(--purpura); border: 1px solid var(--azul);" class="rounded-xl px-4 py-3 text-sm text-white">
                {{ session('status') }}
            </div>
        @endif

        <header class="space-y-1">
            <p class="text-xs font-bold uppercase tracking-[0.22em]" style="color: rgba(255, 255, 255, 0.70);">
                — PANEL DE {{ strtoupper($rolActual ?? 'CLIENTE') }}
            </p>
            <h1 class="font-akira text-2xl sm:text-4xl uppercase text-white">
                ¡HOLA, <span style="color: var(--burgundy);">{{ strtoupper(Auth::user()->name) }}</span>!
            </h1>
        </header>

        {{-- VISTA RESUMEN (según rol) --}}
        <section id="panel-resumen" class="vista-panel space-y-6">
            @if(($rolActual ?? 'cliente') === 'cliente')
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <article style="background-color: var(--tarjeta); border: 1px solid var(--azul);" class="rounded-2xl p-6 space-y-3">
                        <span style="background-color: var(--purpura);" class="inline-block px-3 py-1 rounded text-xs font-extrabold uppercase text-white">Estado</span>
                        <h2 class="font-akira text-base uppercase text-white">Mi Membresía</h2>
                        <p style="color: rgba(255, 255, 255, 0.70);" class="text-sm">Consulta tu plan vigente o adquiere una nueva membresía desde la sección de planes.</p>
                        <button type="button" onclick="mostrarVistaPanel('membresia')" style="background-color: var(--azul);" class="w-full py-2.5 rounded-lg text-xs font-extrabold uppercase text-white cursor-pointer">
                            Ver Mi Membresía
                        </button>
                    </article>

                    <article style="background-color: var(--tarjeta); border: 1px solid var(--azul);" class="rounded-2xl p-6 space-y-3">
                        <span style="background-color: var(--azul);" class="inline-block px-3 py-1 rounded text-xs font-extrabold uppercase text-white">Biometría</span>
                        <h2 class="font-akira text-base uppercase text-white">Acceso Biométrico</h2>
                        <p style="color: rgba(255, 255, 255, 0.70);" class="text-sm">Tu ingreso queda registrado en recepción cada vez que asistes al gimnasio.</p>
                        <button type="button" onclick="mostrarVistaPanel('asistencias-cliente')" style="background-color: var(--purpura);" class="w-full py-2.5 rounded-lg text-xs font-extrabold uppercase text-white cursor-pointer">
                            Ver Historial
                        </button>
                    </article>

                    <article style="background-color: var(--tarjeta); border: 1px solid var(--azul);" class="rounded-2xl p-6 space-y-3">
                        <span style="background-color: var(--burgundy);" class="inline-block px-3 py-1 rounded text-xs font-extrabold uppercase text-white">Comunicados</span>
                        <h2 class="font-akira text-base uppercase text-white">Novedades y Avisos</h2>
                        <p style="color: rgba(255, 255, 255, 0.70);" class="text-sm">Horarios especiales, mantenimiento de equipos y avisos vigentes de NOVA GYM.</p>
                        <button type="button" onclick="mostrarVistaPanel('avisos-cliente')" style="background-color: var(--burgundy);" class="w-full py-2.5 rounded-lg text-xs font-extrabold uppercase text-white cursor-pointer">
                            Ver Avisos
                        </button>
                    </article>
                </div>
            @elseif(($rolActual ?? 'cliente') === 'coach')
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <a href="{{ route('asistencias.index') }}" style="background-color: var(--tarjeta); border: 1px solid var(--azul);" class="rounded-2xl p-6 space-y-2 hover:border-white transition">
                        <h2 class="font-akira text-base uppercase text-white">Asistencias de Hoy</h2>
                        <p style="color: rgba(255, 255, 255, 0.70);" class="text-sm">Controla los ingresos registrados en la jornada.</p>
                    </a>
                    <a href="{{ route('novedades.index') }}" style="background-color: var(--purpura); border: 1px solid var(--azul);" class="rounded-2xl p-6 space-y-2 hover:border-white transition">
                        <h2 class="font-akira text-base uppercase text-white">Novedades / Reportes</h2>
                        <p style="color: rgba(255, 255, 255, 0.70);" class="text-sm">Registra novedades de sala o seguimiento de clientes.</p>
                    </a>
                    <a href="{{ route('usuarios.index') }}" style="background-color: var(--tarjeta); border: 1px solid var(--azul);" class="rounded-2xl p-6 space-y-2 hover:border-white transition">
                        <h2 class="font-akira text-base uppercase text-white">Buscar Cliente</h2>
                        <p style="color: rgba(255, 255, 255, 0.70);" class="text-sm">Consulta datos de clientes inscritos.</p>
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <a href="{{ route('asistencias.index') }}" style="background-color: var(--tarjeta); border: 1px solid var(--azul);" class="rounded-2xl p-6 space-y-2 hover:border-white transition">
                        <h2 class="font-akira text-base uppercase text-white">Lector Biométrico</h2>
                        <p style="color: rgba(255, 255, 255, 0.70);" class="text-sm">Registrar entradas de socios en recepción.</p>
                    </a>
                    <a href="{{ route('membresias.index') }}" style="background-color: var(--purpura); border: 1px solid var(--azul);" class="rounded-2xl p-6 space-y-2 hover:border-white transition">
                        <h2 class="font-akira text-base uppercase text-white">Registrar Pago / Membresía</h2>
                        <p style="color: rgba(255, 255, 255, 0.70);" class="text-sm">Activar o renovar planes de clientes.</p>
                    </a>
                    <a href="{{ route('novedades.index') }}" style="background-color: var(--tarjeta); border: 1px solid var(--azul);" class="rounded-2xl p-6 space-y-2 hover:border-white transition">
                        <h2 class="font-akira text-base uppercase text-white">Registrar Novedad</h2>
                        <p style="color: rgba(255, 255, 255, 0.70);" class="text-sm">Reportes operativos e inventario.</p>
                    </a>
                </div>
            @endif
        </section>

        {{-- SUBVISTAS EXCLUSIVAS DEL CLIENTE --}}
        @if(($rolActual ?? 'cliente') === 'cliente')
            <section id="panel-membresia" class="vista-panel hidden space-y-6">
                <h2 class="font-akira text-xl uppercase text-white">Mi Membresía</h2>
                <div style="background-color: var(--tarjeta); border: 1px solid var(--azul);" class="rounded-2xl p-6 space-y-4 max-w-xl">
                    <p class="text-sm"><strong>Titular:</strong> {{ Auth::user()->name }}</p>
                    <p class="text-sm"><strong>Correo:</strong> {{ Auth::user()->email }}</p>
                    <p class="text-sm"><strong>Estado:</strong> <span style="background-color: var(--purpura);" class="px-2.5 py-0.5 rounded text-xs font-bold uppercase">Activa / Lista para renovar</span></p>
                    <a href="{{ route('home') }}#membresias" style="background-color: var(--burgundy);" class="inline-block px-5 py-2.5 rounded-lg text-xs font-extrabold uppercase text-white">
                        Adquirir o Cambiar Plan
                    </a>
                </div>
            </section>

            <section id="panel-asistencias-cliente" class="vista-panel hidden space-y-6">
                <h2 class="font-akira text-xl uppercase text-white">Historial de Asistencias</h2>
                <div style="background-color: var(--tarjeta); border: 1px solid var(--azul);" class="rounded-2xl p-6">
                    <p style="color: rgba(255, 255, 255, 0.70);" class="text-sm">Aquí aparecerán tus registros de entrada validados en recepción con tu documento.</p>
                </div>
            </section>

            <section id="panel-avisos-cliente" class="vista-panel hidden space-y-6">
                <h2 class="font-akira text-xl uppercase text-white">Novedades y Avisos</h2>
                <div style="background-color: var(--tarjeta); border: 1px solid var(--azul);" class="rounded-2xl p-6 space-y-2">
                    <p class="font-bold text-white text-sm">Horario Habitual NOVA GYM</p>
                    <p style="color: rgba(255, 255, 255, 0.70);" class="text-sm">Lunes a Viernes de 5:00 a. m. a 10:00 p. m. | Sábados y Domingos de 7:00 a. m. a 6:00 p. m.</p>
                </div>
            </section>
        @endif

    </main>

    <script>
        function mostrarVistaPanel(vista) {
            document.querySelectorAll('.vista-panel').forEach((el) => el.classList.add('hidden'));
            const activa = document.getElementById('panel-' + vista);
            if (activa) activa.classList.remove('hidden');
        }
    </script>
</body>
</html>