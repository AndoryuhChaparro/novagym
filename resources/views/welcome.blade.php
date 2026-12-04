<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NOVA GYM | Forja tu Destino</title>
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
            font-family: 'Nova Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        .font-akira, h1, h2, h3 {
            font-family: 'Akira Expanded', 'Nova Sans', sans-serif;
            letter-spacing: 0.03em;
        }

        .nova-foto {
            filter: saturate(0.55) contrast(1.08) brightness(0.90);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between antialiased">

    @php
        $rolUsuario = $rolActual ?? 'invitado';
    @endphp

    {{-- Navbar --}}
    <header style="background-color: var(--fondo-profundo); border-bottom: 1px solid rgba(30, 64, 175, 0.35);" class="sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-6 min-h-20 py-3 flex flex-wrap items-center justify-between gap-4">
            <button type="button" onclick="mostrarSeccion('inicio')" class="inline-flex items-center gap-3 cursor-pointer focus:outline-none">
                <img
                    src="{{ asset('images/logo-novagym.png') }}"
                    alt="Logo NOVA GYM"
                    onerror="this.style.display='none'; document.getElementById('logo-nova-svg').style.display='inline-flex';"
                    class="h-11 w-auto object-contain rounded"
                >
                <span id="logo-nova-svg" style="display: none; background-color: var(--fondo-profundo); border: 1px solid rgba(30, 64, 175, 0.4);" class="flex-col items-end px-3.5 py-1.5 rounded-lg leading-none select-none">
                    <span class="font-akira italic tracking-tighter text-lg flex items-center">
                        <span class="text-white">NO</span>
                        <span class="text-white -mx-0.5">/</span>
                        <span style="color: var(--purpura);">VA</span>
                    </span>
                    <span style="color: var(--purpura);" class="text-[9px] font-extrabold tracking-[0.42em] mt-0.5">GYM</span>
                </span>
            </button>

            {{-- Secciones separadas --}}
            <nav aria-label="Secciones" class="flex flex-wrap items-center gap-2 text-xs sm:text-sm font-semibold">
                <button type="button" id="btn-inicio" onclick="mostrarSeccion('inicio')" style="background-color: var(--purpura); border: 1px solid var(--azul);" class="px-4 py-2 rounded-lg text-white cursor-pointer transition whitespace-nowrap">
                    Inicio
                </button>
                <button type="button" id="btn-roles" onclick="mostrarSeccion('roles')" style="background-color: var(--tarjeta); border: 1px solid rgba(30, 64, 175, 0.45); color: rgba(255, 255, 255, 0.70);" class="px-4 py-2 rounded-lg hover:text-white cursor-pointer transition whitespace-nowrap">
                    Tres Roles
                </button>
                <button type="button" id="btn-membresias" onclick="mostrarSeccion('membresias')" style="background-color: var(--tarjeta); border: 1px solid rgba(30, 64, 175, 0.45); color: rgba(255, 255, 255, 0.70);" class="px-4 py-2 rounded-lg hover:text-white cursor-pointer transition whitespace-nowrap">
                    Membresías
                </button>
                <button type="button" id="btn-galeria" onclick="mostrarSeccion('galeria')" style="background-color: var(--tarjeta); border: 1px solid rgba(30, 64, 175, 0.45); color: rgba(255, 255, 255, 0.70);" class="px-4 py-2 rounded-lg hover:text-white cursor-pointer transition whitespace-nowrap">
                    Galería
                </button>
                <button type="button" id="btn-pqr" onclick="mostrarSeccion('pqr')" style="background-color: var(--tarjeta); border: 1px solid rgba(30, 64, 175, 0.45); color: rgba(255, 255, 255, 0.70);" class="px-4 py-2 rounded-lg hover:text-white cursor-pointer transition whitespace-nowrap">
                    PQR
                </button>
            </nav>

            {{-- Acceso según sesión --}}
            <div class="flex items-center gap-3">
                @auth
                    <span style="background-color: var(--tarjeta); border: 1px solid rgba(30, 64, 175, 0.45);" class="hidden sm:inline-block px-3 py-2 rounded-lg text-xs font-bold uppercase text-white">
                        {{ Auth::user()->name }} ({{ strtoupper($rolUsuario) }})
                    </span>
                    <a href="{{ route('dashboard') }}" style="background-color: var(--azul);" class="px-4 py-2 rounded-lg text-xs sm:text-sm font-bold uppercase tracking-wider text-white hover:opacity-90 transition whitespace-nowrap">
                        Ir al Panel
                    </a>
                @else
                    <button type="button" onclick="abrirModal('modal-login')" style="border: 1px solid var(--azul);" class="px-4 py-2 rounded-lg text-xs sm:text-sm font-bold uppercase tracking-wider text-white hover:bg-[#0D1322] transition cursor-pointer whitespace-nowrap">
                        Iniciar Sesión
                    </button>
                    <button type="button" onclick="abrirModal('modal-registro')" style="background-color: var(--burgundy);" class="px-4 py-2 rounded-lg text-xs sm:text-sm font-bold uppercase tracking-wider text-white hover:opacity-90 transition cursor-pointer whitespace-nowrap">
                        Registrarse
                    </button>
                @endauth
            </div>
        </div>
    </header>

    @if (session('status'))
        <div class="max-w-7xl w-full mx-auto px-6 pt-4">
            <div style="background-color: var(--purpura); border: 1px solid var(--azul);" class="rounded-xl px-4 py-3 text-xs sm:text-sm text-white">
                {{ session('status') }}
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="max-w-7xl w-full mx-auto px-6 pt-4">
            <div style="background-color: var(--burgundy); border: 1px solid var(--azul);" class="rounded-xl px-4 py-3 text-xs sm:text-sm text-white flex items-center justify-between">
                <span>{{ $errors->first() }}</span>
                <button type="button" onclick="abrirModal('modal-login')" class="underline font-bold ml-4 cursor-pointer">Reintentar</button>
            </div>
        </div>
    @endif

    {{-- Contenedor principal --}}
    <main class="flex-1 flex items-center max-w-7xl w-full mx-auto px-6 py-10">

        {{-- SECCIÓN 1: INICIO / HERO --}}
        <section id="sec-inicio" class="seccion-panel w-full">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-6 space-y-6">
                    <p class="text-xs sm:text-sm font-bold uppercase tracking-[0.22em]" style="color: rgba(255, 255, 255, 0.70);">
                        — EL TEMPLO DEL RENDIMIENTO
                    </p>

                    <h1 class="font-akira text-4xl sm:text-5xl xl:text-6xl uppercase leading-[1.08] text-white">
                        FORJA TU <span style="color: var(--burgundy);">DESTINO</span>
                    </h1>

                    <p style="color: rgba(255, 255, 255, 0.70);" class="text-base sm:text-lg leading-relaxed max-w-xl">
                        Entrena con disciplina, controla tus asistencias, administra membresías y mantén el seguimiento de tu gimnasio desde una plataforma clara y directa.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        @auth
                            <a href="{{ route('dashboard') }}" style="background-color: var(--burgundy);" class="px-6 py-3.5 rounded-lg text-sm font-extrabold uppercase tracking-wider text-white hover:opacity-90 transition">
                                Ir a Mi Panel
                            </a>
                        @else
                            <button type="button" onclick="abrirModal('modal-registro')" style="background-color: var(--burgundy);" class="px-6 py-3.5 rounded-lg text-sm font-extrabold uppercase tracking-wider text-white hover:opacity-90 transition cursor-pointer">
                                Comenzar Ahora
                            </button>
                        @endauth
                        <button type="button" onclick="mostrarSeccion('galeria')" style="background-color: var(--tarjeta); border: 1px solid var(--azul);" class="px-6 py-3.5 rounded-lg text-sm font-extrabold uppercase tracking-wider text-white hover:opacity-90 cursor-pointer transition">
                            Ver Instalaciones
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div style="background-color: var(--tarjeta); border: 1px solid rgba(30, 64, 175, 0.45);" class="rounded-2xl p-3">
                        <img
                            src="{{ asset('images/gym/image1.jpg') }}"
                            alt="Instalación principal NOVA GYM"
                            class="w-full h-80 sm:h-[400px] object-cover rounded-xl nova-foto"
                        >
                    </div>
                </div>
            </div>
        </section>

        {{-- SECCIÓN 2: UNA PLATAFORMA, TRES ROLES (RESPETA PERMISOS DEL ROL ACTUAL) --}}
        <section id="sec-roles" class="seccion-panel hidden w-full space-y-8">
            <div class="space-y-2">
                <p class="text-xs font-bold uppercase tracking-[0.22em]" style="color: rgba(255, 255, 255, 0.70);">
                    — ECOSISTEMA NOVA GYM {{ Auth::check() ? '(TU ROL ACTUAL: ' . strtoupper($rolUsuario) . ')' : '' }}
                </p>
                <h2 class="font-akira text-2xl sm:text-4xl uppercase text-white">
                    UNA PLATAFORMA, TRES <span style="color: var(--burgundy);">ROLES</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- TARJETA 1: CLIENTE --}}
                @php $puedeCliente = ($rolUsuario === 'cliente' || $rolUsuario === 'recepcion'); @endphp
                <article style="background-color: var(--tarjeta); border: 1px solid {{ $puedeCliente ? 'var(--azul)' : 'rgba(30, 64, 175, 0.25)' }}; opacity: {{ ($rolUsuario === 'invitado' || $puedeCliente) ? '1' : '0.45' }};" class="rounded-2xl p-6 flex flex-col justify-between gap-6">
                    <div class="space-y-4">
                        <span style="background-color: var(--purpura);" class="inline-block px-3 py-1 rounded text-xs font-extrabold uppercase tracking-wider text-white">
                            ROL: CLIENTE
                        </span>
                        <h3 class="font-akira text-lg uppercase text-white">Portal de Clientes</h3>
                        <p style="color: rgba(255, 255, 255, 0.70);" class="text-sm leading-relaxed">
                            Consulta el estado de tu membresía, tu historial de asistencias y los avisos vigentes del gimnasio.
                        </p>
                    </div>

                    @if($rolUsuario === 'invitado')
                        <button type="button" onclick="abrirModal('modal-login')" style="background-color: var(--azul);" class="w-full py-2.5 rounded-lg text-xs font-extrabold uppercase tracking-wider text-white cursor-pointer">
                            Iniciar sesión como Cliente
                        </button>
                    @elseif($puedeCliente)
                        <a href="{{ route('dashboard') }}" style="background-color: var(--azul);" class="block text-center w-full py-2.5 rounded-lg text-xs font-extrabold uppercase tracking-wider text-white">
                            Entrar a Mi Portal →
                        </a>
                    @else
                        <span style="background-color: var(--fondo-profundo); border: 1px solid rgba(30, 64, 175, 0.3);" class="block text-center w-full py-2.5 rounded-lg text-xs font-bold uppercase text-white/60">
                            No disponible para tu rol
                        </span>
                    @endif
                </article>

                {{-- TARJETA 2: COACH --}}
                @php $puedeCoach = ($rolUsuario === 'coach' || $rolUsuario === 'recepcion'); @endphp
                <article style="background-color: var(--purpura); border: 1px solid {{ $puedeCoach ? 'var(--azul)' : 'rgba(30, 64, 175, 0.25)' }}; opacity: {{ ($rolUsuario === 'invitado' || $puedeCoach) ? '1' : '0.45' }};" class="rounded-2xl p-6 flex flex-col justify-between gap-6">
                    <div class="space-y-4">
                        <span style="background-color: var(--fondo-profundo);" class="inline-block px-3 py-1 rounded text-xs font-extrabold uppercase tracking-wider text-white">
                            ROL: COACH
                        </span>
                        <h3 class="font-akira text-lg uppercase text-white">Dashboard de Coaches</h3>
                        <p style="color: rgba(255, 255, 255, 0.70);" class="text-sm leading-relaxed">
                            Revisa las asistencias del día, busca clientes y registra novedades o reportes de sala y equipos.
                        </p>
                    </div>

                    @if($rolUsuario === 'invitado')
                        <button type="button" onclick="abrirModal('modal-login')" style="background-color: var(--azul);" class="w-full py-2.5 rounded-lg text-xs font-extrabold uppercase tracking-wider text-white cursor-pointer">
                            Iniciar sesión como Coach
                        </button>
                    @elseif($puedeCoach)
                        <a href="{{ route('dashboard') }}" style="background-color: var(--azul);" class="block text-center w-full py-2.5 rounded-lg text-xs font-extrabold uppercase tracking-wider text-white">
                            Entrar a Panel Coach →
                        </a>
                    @else
                        <span style="background-color: var(--fondo-profundo); border: 1px solid rgba(30, 64, 175, 0.3);" class="block text-center w-full py-2.5 rounded-lg text-xs font-bold uppercase text-white/60">
                            Acceso restringido (Solo Coach)
                        </span>
                    @endif
                </article>

                {{-- TARJETA 3: RECEPCIÓN --}}
                @php $puedeRecepcion = ($rolUsuario === 'recepcion'); @endphp
                <article style="background-color: var(--tarjeta); border: 1px solid {{ $puedeRecepcion ? 'var(--azul)' : 'rgba(30, 64, 175, 0.25)' }}; opacity: {{ ($rolUsuario === 'invitado' || $puedeRecepcion) ? '1' : '0.45' }};" class="rounded-2xl p-6 flex flex-col justify-between gap-6">
                    <div class="space-y-4">
                        <span style="background-color: var(--purpura);" class="inline-block px-3 py-1 rounded text-xs font-extrabold uppercase tracking-wider text-white">
                            ROL: RECEPCIÓN
                        </span>
                        <h3 class="font-akira text-lg uppercase text-white">Check-in de Recepción</h3>
                        <p style="color: rgba(255, 255, 255, 0.70);" class="text-sm leading-relaxed">
                            Gestiona el ingreso de usuarios, registro de membresías y pagos, inventario y reportes operativos.
                        </p>
                    </div>

                    @if($rolUsuario === 'invitado')
                        <button type="button" onclick="abrirModal('modal-login')" style="background-color: var(--azul);" class="w-full py-2.5 rounded-lg text-xs font-extrabold uppercase tracking-wider text-white cursor-pointer">
                            Iniciar sesión como Recepción
                        </button>
                    @elseif($puedeRecepcion)
                        <a href="{{ route('dashboard') }}" style="background-color: var(--azul);" class="block text-center w-full py-2.5 rounded-lg text-xs font-extrabold uppercase tracking-wider text-white">
                            Entrar a Recepción →
                        </a>
                    @else
                        <span style="background-color: var(--fondo-profundo); border: 1px solid rgba(30, 64, 175, 0.3);" class="block text-center w-full py-2.5 rounded-lg text-xs font-bold uppercase text-white/60">
                            Acceso restringido (Solo Recepción)
                        </span>
                    @endif
                </article>
            </div>
        </section>

        {{-- SECCIÓN 3: PLANES DE MEMBRESÍA --}}
        <section id="sec-membresias" class="seccion-panel hidden w-full space-y-8">
            <div class="space-y-2">
                <p class="text-xs font-bold uppercase tracking-[0.22em]" style="color: rgba(255, 255, 255, 0.70);">— PLANES DE MEMBRESÍA</p>
                <h2 class="font-akira text-2xl sm:text-4xl uppercase text-white">
                    ELIGE TU <span style="color: var(--burgundy);">MEMBRESÍA</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <article style="background-color: var(--tarjeta); border: 1px solid rgba(30, 64, 175, 0.45);" class="rounded-2xl p-7 flex flex-col justify-between gap-6">
                    <div class="space-y-3">
                        <h3 class="font-akira text-lg uppercase text-white">Básico</h3>
                        <p style="color: var(--burgundy);" class="font-akira text-2xl sm:text-3xl">$80.000</p>
                        <p style="color: rgba(255, 255, 255, 0.70);" class="text-sm">Acceso mensual a entrenamiento y control de asistencia.</p>
                    </div>
                    @auth
                        <button type="button" onclick="seleccionarPlanLogueado('Básico (1 mes)', 80000)" style="background-color: var(--azul);" class="w-full py-3 rounded-lg text-xs font-extrabold uppercase tracking-wider text-white hover:opacity-90 transition cursor-pointer">
                            Adquirir Básico
                        </button>
                    @else
                        <button type="button" onclick="abrirModal('modal-registro')" style="background-color: var(--azul);" class="w-full py-3 rounded-lg text-xs font-extrabold uppercase tracking-wider text-white hover:opacity-90 transition cursor-pointer">
                            Seleccionar Básico
                        </button>
                    @endauth
                </article>

                <article style="background-color: var(--purpura); border: 2px solid var(--azul);" class="rounded-2xl p-7 flex flex-col justify-between gap-6">
                    <div class="space-y-3">
                        <span style="background-color: var(--burgundy);" class="inline-block px-3 py-1 rounded text-xs font-extrabold uppercase tracking-wider text-white">
                            Recomendado
                        </span>
                        <h3 class="font-akira text-lg uppercase text-white">6 meses</h3>
                        <p class="font-akira text-2xl sm:text-3xl text-white">$420.000</p>
                        <p style="color: rgba(255, 255, 255, 0.70);" class="text-sm">Cobertura semestral con seguimiento continuo y acceso completo.</p>
                    </div>
                    @auth
                        <button type="button" onclick="seleccionarPlanLogueado('Semestral (6 meses)', 420000)" style="background-color: var(--burgundy);" class="w-full py-3 rounded-lg text-xs font-extrabold uppercase tracking-wider text-white hover:opacity-90 transition cursor-pointer">
                            Adquirir 6 Meses
                        </button>
                    @else
                        <button type="button" onclick="abrirModal('modal-registro')" style="background-color: var(--burgundy);" class="w-full py-3 rounded-lg text-xs font-extrabold uppercase tracking-wider text-white hover:opacity-90 transition cursor-pointer">
                            Elegir 6 Meses
                        </button>
                    @endauth
                </article>

                <article style="background-color: var(--tarjeta); border: 1px solid rgba(30, 64, 175, 0.45);" class="rounded-2xl p-7 flex flex-col justify-between gap-6">
                    <div class="space-y-3">
                        <h3 class="font-akira text-lg uppercase text-white">12 meses</h3>
                        <p style="color: var(--burgundy);" class="font-akira text-2xl sm:text-3xl">$780.000</p>
                        <p style="color: rgba(255, 255, 255, 0.70);" class="text-sm">Plan anual con disponibilidad continua y mejor tarifa por mes.</p>
                    </div>
                    @auth
                        <button type="button" onclick="seleccionarPlanLogueado('Anual (12 meses)', 780000)" style="background-color: var(--azul);" class="w-full py-3 rounded-lg text-xs font-extrabold uppercase tracking-wider text-white hover:opacity-90 transition cursor-pointer">
                            Adquirir 12 Meses
                        </button>
                    @else
                        <button type="button" onclick="abrirModal('modal-registro')" style="background-color: var(--azul);" class="w-full py-3 rounded-lg text-xs font-extrabold uppercase tracking-wider text-white hover:opacity-90 transition cursor-pointer">
                            Elegir 12 Meses
                        </button>
                    @endauth
                </article>
            </div>
        </section>

        {{-- SECCIÓN 4: GALERÍA INSTALACIONES --}}
        <section id="sec-galeria" class="seccion-panel hidden w-full space-y-8">
            <div class="space-y-2">
                <p class="text-xs font-bold uppercase tracking-[0.22em]" style="color: rgba(255, 255, 255, 0.70);">— ESPACIOS DEL GIMNASIO</p>
                <h2 class="font-akira text-2xl sm:text-4xl uppercase text-white">
                    GALERIA <span style="color: var(--burgundy);">INSTALACIONES</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div style="background-color: var(--tarjeta); border: 1px solid rgba(30, 64, 175, 0.45);" class="rounded-2xl overflow-hidden">
                    <img src="{{ asset('images/gym/image1.jpg') }}" alt="Instalación 1 NOVA GYM" class="w-full h-56 object-cover nova-foto">
                    <div class="p-4">
                        <p class="font-akira text-xs uppercase text-white">Zona de Entrenamiento 01</p>
                    </div>
                </div>

                <div style="background-color: var(--tarjeta); border: 1px solid rgba(30, 64, 175, 0.45);" class="rounded-2xl overflow-hidden">
                    <img src="{{ asset('images/gym/image2.jpg') }}" alt="Instalación 2 NOVA GYM" class="w-full h-56 object-cover nova-foto">
                    <div class="p-4">
                        <p class="font-akira text-xs uppercase text-white">Zona de Entrenamiento 02</p>
                    </div>
                </div>

                <div style="background-color: var(--tarjeta); border: 1px solid rgba(30, 64, 175, 0.45);" class="rounded-2xl overflow-hidden">
                    <img src="{{ asset('images/gym/image3.jpg') }}" alt="Instalación 3 NOVA GYM" class="w-full h-56 object-cover nova-foto">
                    <div class="p-4">
                        <p class="font-akira text-xs uppercase text-white">Zona de Entrenamiento 03</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- SECCIÓN 5: PQR --}}
        <section id="sec-pqr" class="seccion-panel hidden w-full">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-6">
                    <div style="background-color: var(--tarjeta); border: 1px solid rgba(30, 64, 175, 0.45);" class="rounded-2xl p-3">
                        <img src="{{ asset('images/gym/image2.jpg') }}" alt="Atención y soporte NOVA GYM" class="w-full h-72 sm:h-80 object-cover rounded-xl nova-foto">
                    </div>
                </div>

                <div class="lg:col-span-6 space-y-6">
                    <div class="space-y-2">
                        <p class="text-xs font-bold uppercase tracking-[0.22em]" style="color: rgba(255, 255, 255, 0.70);">— ATENCIÓN DIRECTA</p>
                        <h2 class="font-akira text-2xl sm:text-4xl uppercase text-white">
                            P<span style="color: var(--burgundy);">QR</span>
                        </h2>
                        <p style="color: rgba(255, 255, 255, 0.70);" class="text-sm sm:text-base leading-relaxed">
                            Envía tus peticiones, quejas, reclamos o sugerencias sobre tu membresía, atención o instalaciones.
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div style="background-color: var(--tarjeta); border: 1px solid rgba(30, 64, 175, 0.45);" class="rounded-xl p-4">
                            <p class="font-akira text-xl sm:text-2xl text-white">24h</p>
                            <p style="color: rgba(255, 255, 255, 0.70);" class="text-xs mt-1">Tiempo objetivo de respuesta</p>
                        </div>
                        <div style="background-color: var(--purpura); border: 1px solid rgba(30, 64, 175, 0.55);" class="rounded-xl p-4">
                            <p class="font-akira text-xl sm:text-2xl text-white">100%</p>
                            <p style="color: rgba(255, 255, 255, 0.70);" class="text-xs mt-1">Solicitudes registradas</p>
                        </div>
                    </div>

                    <button type="button" onclick="abrirModal('modal-pqr')" style="background-color: var(--burgundy);" class="px-6 py-3.5 rounded-lg text-sm font-extrabold uppercase tracking-wider text-white hover:opacity-90 transition cursor-pointer">
                        Radicar PQR
                    </button>
                </div>
            </div>
        </section>

    </main>

    {{-- Pie compacto --}}
    <footer style="background-color: var(--fondo-profundo); border-top: 1px solid rgba(30, 64, 175, 0.35);" class="py-5">
        <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs sm:text-sm" style="color: rgba(255, 255, 255, 0.70);">
            <span class="font-akira uppercase tracking-wider text-white text-xs">NOVA GYM</span>
            <span>Lun–Vie 5:00 a. m. – 10:00 p. m. | Sáb–Dom 7:00 a. m. – 6:00 p. m.</span>
        </div>
    </footer>

    {{-- MODAL PARA USUARIOS LOGUEADOS: ADQUIRIR MEMBRESÍA SIN PEDIR REGISTRO OTRA VEZ --}}
    @auth
    <div id="modal-adquirir-plan" class="fixed inset-0 z-50 hidden items-center justify-center p-4" style="background-color: rgba(4, 7, 14, 0.88);" role="dialog" aria-modal="true">
        <div style="background-color: var(--fondo-profundo); border: 1px solid var(--azul);" class="w-full max-w-md rounded-2xl p-6 space-y-5">
            <div class="flex items-center justify-between">
                <h2 class="font-akira text-lg uppercase text-white">Confirmar Plan</h2>
                <button type="button" onclick="cerrarModal('modal-adquirir-plan')" style="border: 1px solid var(--azul);" class="px-3 py-1 rounded-lg text-xs font-bold uppercase text-white cursor-pointer">
                    Cerrar
                </button>
            </div>

            <form action="{{ route('membresias.adquirir') }}" method="POST" class="space-y-4 text-sm">
                @csrf
                <input type="hidden" id="input-plan-nombre" name="plan">
                <input type="hidden" id="input-plan-precio" name="precio">

                <div style="background-color: var(--tarjeta); border: 1px solid rgba(30, 64, 175, 0.45);" class="rounded-xl p-4 space-y-1">
                    <p class="text-xs uppercase" style="color: rgba(255, 255, 255, 0.70);">Titular de la cuenta</p>
                    <p class="font-bold text-white">{{ Auth::user()->name }} ({{ Auth::user()->email }})</p>
                    <p class="text-xs pt-2 uppercase" style="color: rgba(255, 255, 255, 0.70);">Plan seleccionado</p>
                    <p id="texto-plan-seleccionado" class="font-akira text-base text-white"></p>
                </div>

                <div>
                    <label for="metodo-pago" class="block font-bold uppercase text-xs mb-1 text-white">Método de pago</label>
                    <select id="metodo-pago" name="metodo_pago" style="background-color: var(--tarjeta); border: 1px solid var(--azul);" class="w-full rounded-lg px-3.5 py-2.5 text-white focus:outline-none">
                        <option value="Efectivo en Recepción">Efectivo en Recepción</option>
                        <option value="Transferencia / Nequi / Daviplata">Transferencia / Nequi / Daviplata</option>
                        <option value="Datáfono / Tarjeta">Datáfono / Tarjeta</option>
                    </select>
                </div>

                <button type="submit" style="background-color: var(--burgundy);" class="w-full py-3 rounded-lg text-sm font-extrabold uppercase tracking-wider text-white hover:opacity-90 transition cursor-pointer">
                    Confirmar Membresía
                </button>
            </form>
        </div>
    </div>
    @endauth

    {{-- MODAL: INGRESA TUS DATOS (REGISTRO PÚBLICO SOLO COMO CLIENTE) --}}
    <div id="modal-registro" class="fixed inset-0 z-50 hidden items-center justify-center p-4" style="background-color: rgba(4, 7, 14, 0.88);" role="dialog" aria-modal="true" aria-labelledby="titulo-registro">
        <div style="background-color: var(--fondo-profundo); border: 1px solid var(--azul);" class="w-full max-w-lg rounded-2xl p-6 space-y-5">
            <div class="flex items-center justify-between">
                <h2 id="titulo-registro" class="font-akira text-lg sm:text-xl uppercase text-white">Ingresa tus datos</h2>
                <button type="button" onclick="cerrarModal('modal-registro')" style="border: 1px solid var(--azul);" class="px-3 py-1 rounded-lg text-xs font-bold uppercase text-white hover:bg-[#0D1322] cursor-pointer">
                    Cerrar
                </button>
            </div>

            <form action="{{ route('register.store') }}" method="POST" class="space-y-4 text-sm">
                @csrf
                <div>
                    <label for="reg-nombre" class="block font-bold uppercase text-xs mb-1 text-white">Nombre</label>
                    <input id="reg-nombre" name="name" type="text" required style="background-color: var(--tarjeta); border: 1px solid var(--azul);" class="w-full rounded-lg px-3.5 py-2.5 text-white focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="reg-correo" class="block font-bold uppercase text-xs mb-1 text-white">Correo</label>
                        <input id="reg-correo" name="email" type="email" required style="background-color: var(--tarjeta); border: 1px solid var(--azul);" class="w-full rounded-lg px-3.5 py-2.5 text-white focus:outline-none">
                    </div>
                    <div>
                        <label for="reg-telefono" class="block font-bold uppercase text-xs mb-1 text-white">Teléfono</label>
                        <input id="reg-telefono" name="telefono" type="tel" required style="background-color: var(--tarjeta); border: 1px solid var(--azul);" class="w-full rounded-lg px-3.5 py-2.5 text-white focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="reg-tipo-doc" class="block font-bold uppercase text-xs mb-1 text-white">Tipo de documento</label>
                        <select id="reg-tipo-doc" name="tipo_documento" style="background-color: var(--tarjeta); border: 1px solid var(--azul);" class="w-full rounded-lg px-3.5 py-2.5 text-white focus:outline-none">
                            <option value="CC">Cédula de ciudadanía</option>
                            <option value="TI">Tarjeta de identidad</option>
                            <option value="CE">Cédula de extranjería</option>
                        </select>
                    </div>
                    <div>
                        <label for="reg-documento" class="block font-bold uppercase text-xs mb-1 text-white">Documento</label>
                        <input id="reg-documento" name="documento" type="text" required style="background-color: var(--tarjeta); border: 1px solid var(--azul);" class="w-full rounded-lg px-3.5 py-2.5 text-white focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="reg-password" class="block font-bold uppercase text-xs mb-1 text-white">Contraseña</label>
                        <input id="reg-password" name="password" type="password" required style="background-color: var(--tarjeta); border: 1px solid var(--azul);" class="w-full rounded-lg px-3.5 py-2.5 text-white focus:outline-none">
                    </div>
                    <div>
                        <label for="reg-password-conf" class="block font-bold uppercase text-xs mb-1 text-white">Confirmar</label>
                        <input id="reg-password-conf" name="password_confirmation" type="password" required style="background-color: var(--tarjeta); border: 1px solid var(--azul);" class="w-full rounded-lg px-3.5 py-2.5 text-white focus:outline-none">
                    </div>
                </div>

                <label class="flex items-start gap-2.5 text-xs cursor-pointer" style="color: rgba(255, 255, 255, 0.70);">
                    <input type="checkbox" required style="accent-color: var(--burgundy);" class="mt-0.5 rounded">
                    <span>Acepto los términos y condiciones de NOVA GYM.</span>
                </label>

                <button type="submit" style="background-color: var(--burgundy);" class="w-full py-3 rounded-lg text-sm font-extrabold uppercase tracking-wider text-white hover:opacity-90 transition cursor-pointer">
                    Ingresar datos
                </button>
            </form>
        </div>
    </div>

    {{-- MODAL: INICIAR SESIÓN --}}
    <div id="modal-login" class="fixed inset-0 z-50 hidden items-center justify-center p-4" style="background-color: rgba(4, 7, 14, 0.88);" role="dialog" aria-modal="true" aria-labelledby="titulo-login">
        <div style="background-color: var(--fondo-profundo); border: 1px solid var(--azul);" class="w-full max-w-md rounded-2xl p-6 space-y-5">
            <div class="flex items-center justify-between">
                <h2 id="titulo-login" class="font-akira text-lg sm:text-xl uppercase text-white">Iniciar sesión</h2>
                <button type="button" onclick="cerrarModal('modal-login')" style="border: 1px solid var(--azul);" class="px-3 py-1 rounded-lg text-xs font-bold uppercase text-white hover:bg-[#0D1322] cursor-pointer">
                    Cerrar
                </button>
            </div>

            <form action="{{ route('login.store') }}" method="POST" class="space-y-4 text-sm">
                @csrf
                <div>
                    <label for="login-correo" class="block font-bold uppercase text-xs mb-1 text-white">Correo</label>
                    <input id="login-correo" name="email" type="email" required style="background-color: var(--tarjeta); border: 1px solid var(--azul);" class="w-full rounded-lg px-3.5 py-2.5 text-white focus:outline-none">
                </div>

                <div>
                    <label for="login-password" class="block font-bold uppercase text-xs mb-1 text-white">Contraseña</label>
                    <input id="login-password" name="password" type="password" required style="background-color: var(--tarjeta); border: 1px solid var(--azul);" class="w-full rounded-lg px-3.5 py-2.5 text-white focus:outline-none">
                </div>

                <div class="flex items-center justify-between text-xs">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="font-semibold text-white underline hover:opacity-80">
                            ¿Olvidaste tu contraseña?
                        </a>
                    @endif
                    <button type="button" onclick="cerrarModal('modal-login'); abrirModal('modal-registro');" style="color: rgba(255, 255, 255, 0.70);" class="hover:text-white cursor-pointer">
                        Crear cuenta
                    </button>
                </div>

                <button type="submit" style="background-color: var(--burgundy);" class="w-full py-3 rounded-lg text-sm font-extrabold uppercase tracking-wider text-white hover:opacity-90 transition cursor-pointer">
                    Iniciar sesión
                </button>
            </form>
        </div>
    </div>

    {{-- MODAL: RADICAR PQR --}}
    <div id="modal-pqr" class="fixed inset-0 z-50 hidden items-center justify-center p-4" style="background-color: rgba(4, 7, 14, 0.88);" role="dialog" aria-modal="true" aria-labelledby="titulo-pqr">
        <div style="background-color: var(--fondo-profundo); border: 1px solid var(--azul);" class="w-full max-w-md rounded-2xl p-6 space-y-5">
            <div class="flex items-center justify-between">
                <h2 id="titulo-pqr" class="font-akira text-lg sm:text-xl uppercase text-white">Radicar PQR</h2>
                <button type="button" onclick="cerrarModal('modal-pqr')" style="border: 1px solid var(--azul);" class="px-3 py-1 rounded-lg text-xs font-bold uppercase text-white hover:bg-[#0D1322] cursor-pointer">
                    Cerrar
                </button>
            </div>
            <form onsubmit="event.preventDefault(); cerrarModal('modal-pqr'); alert('PQR radicada correctamente.');" class="space-y-4 text-sm">
                <div>
                    <label for="pqr-asunto" class="block font-bold uppercase text-xs mb-1 text-white">Asunto</label>
                    <input id="pqr-asunto" type="text" required style="background-color: var(--tarjeta); border: 1px solid var(--azul);" class="w-full rounded-lg px-3.5 py-2.5 text-white focus:outline-none">
                </div>
                <div>
                    <label for="pqr-mensaje" class="block font-bold uppercase text-xs mb-1 text-white">Detalle</label>
                    <textarea id="pqr-mensaje" rows="3" required style="background-color: var(--tarjeta); border: 1px solid var(--azul);" class="w-full rounded-lg px-3.5 py-2.5 text-white focus:outline-none"></textarea>
                </div>
                <button type="submit" style="background-color: var(--burgundy);" class="w-full py-3 rounded-lg text-sm font-extrabold uppercase tracking-wider text-white hover:opacity-90 transition cursor-pointer">
                    Radicar PQR
                </button>
            </form>
        </div>
    </div>

    <script>
        function mostrarSeccion(nombre) {
            const secciones = ['inicio', 'roles', 'membresias', 'galeria', 'pqr'];
            secciones.forEach((sec) => {
                const panel = document.getElementById('sec-' + sec);
                const btn = document.getElementById('btn-' + sec);
                const activa = sec === nombre;
                if (panel) panel.classList.toggle('hidden', !activa);
                if (btn) {
                    btn.style.backgroundColor = activa ? 'var(--purpura)' : 'var(--tarjeta)';
                    btn.style.color = activa ? '#FFFFFF' : 'rgba(255, 255, 255, 0.70)';
                    btn.style.borderColor = activa ? 'var(--azul)' : 'rgba(30, 64, 175, 0.45)';
                }
            });
        }

        function seleccionarPlanLogueado(plan, precio) {
            document.getElementById('input-plan-nombre').value = plan;
            document.getElementById('input-plan-precio').value = precio;
            document.getElementById('texto-plan-seleccionado').textContent = plan + ' — $' + precio.toLocaleString('es-CO');
            abrirModal('modal-adquirir-plan');
        }

        function abrirModal(id) {
            const el = document.getElementById(id);
            if (!el) return;
            el.classList.remove('hidden');
            el.classList.add('flex');
        }

        function cerrarModal(id) {
            const el = document.getElementById(id);
            if (!el) return;
            el.classList.add('hidden');
            el.classList.remove('flex');
        }

        if (window.location.hash === '#membresias') {
            mostrarSeccion('membresias');
        }
    </script>
</body>
</html>