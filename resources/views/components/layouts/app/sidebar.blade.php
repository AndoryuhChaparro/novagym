@php
    $rolSidebar = function_exists('novagym_rol_actual') ? novagym_rol_actual() : 'cliente';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-[#070B14] text-white antialiased">
        <div class="min-h-screen lg:flex">
            <flux:sidebar sticky stashable class="lg:!w-64 lg:shrink-0 border-r border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

                <a href="{{ route('dashboard') }}" class="mr-5 flex items-center space-x-2" wire:navigate>
                    <x-app-logo class="size-8" href="#"></x-app-logo>
                </a>

                <flux:navlist variant="outline">
                    <flux:navlist.group :heading="__('NOVA GYM — ' . strtoupper($rolSidebar))" class="grid">
                        <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                            Dashboard
                        </flux:navlist.item>

                        @if($rolSidebar === 'recepcion')
                            <flux:navlist.item icon="users" :href="route('usuarios.index')" :current="request()->routeIs('usuarios.*')" wire:navigate>
                                Usuarios
                            </flux:navlist.item>
                            <flux:navlist.item icon="identification" :href="route('membresias.index')" :current="request()->routeIs('membresias.*')" wire:navigate>
                                Membresías
                            </flux:navlist.item>
                            <flux:navlist.item icon="clipboard-document-check" :href="route('asistencias.index')" :current="request()->routeIs('asistencias.*')" wire:navigate>
                                Asistencias
                            </flux:navlist.item>
                            <flux:navlist.item icon="archive-box" :href="route('inventario.index')" :current="request()->routeIs('inventario.*')" wire:navigate>
                                Inventario
                            </flux:navlist.item>
                            <flux:navlist.item icon="exclamation-triangle" :href="route('novedades.index')" :current="request()->routeIs('novedades.*')" wire:navigate>
                                Novedades
                            </flux:navlist.item>
                            <flux:navlist.item icon="document-chart-bar" :href="route('reportes.index')" :current="request()->routeIs('reportes.*')" wire:navigate>
                                Reportes
                            </flux:navlist.item>
                        @elseif($rolSidebar === 'coach')
                            <flux:navlist.item icon="users" :href="route('usuarios.index')" :current="request()->routeIs('usuarios.*')" wire:navigate>
                                Buscar Clientes
                            </flux:navlist.item>
                            <flux:navlist.item icon="clipboard-document-check" :href="route('asistencias.index')" :current="request()->routeIs('asistencias.*')" wire:navigate>
                                Asistencias de Hoy
                            </flux:navlist.item>
                            <flux:navlist.item icon="exclamation-triangle" :href="route('novedades.index')" :current="request()->routeIs('novedades.*')" wire:navigate>
                                Novedades de Sala
                            </flux:navlist.item>
                        @endif
                    </flux:navlist.group>
                </flux:navlist>

                <flux:spacer />

                <!-- Desktop User Menu -->
                <flux:dropdown position="bottom" align="start">
                    <flux:profile
                        :name="auth()->user()->name"
                        :initials="auth()->user()->initials()"
                        icon-trailing="chevrons-up-down"
                    />

                    <flux:menu class="w-[220px]">
                        <flux:menu.radio.group>
                            <div class="p-0 text-sm font-normal">
                                <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
                                    <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                        <span
                                            class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                        >
                                            {{ auth()->user()->initials() }}
                                        </span>
                                    </span>

                                    <div class="grid flex-1 text-left text-sm leading-tight">
                                        <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                        <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                    </div>
                                </div>
                            </div>
                        </flux:menu.radio.group>

                        <flux:menu.separator />

                        <flux:menu.radio.group>
                            <flux:menu.item href="{{ route('home') }}" icon="globe-alt" wire:navigate>Ir a la Web</flux:menu.item>
                            <flux:menu.item href="/settings/profile" icon="cog" wire:navigate>Settings</flux:menu.item>
                        </flux:menu.radio.group>

                        <flux:menu.separator />

                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                                {{ __('Log Out') }}
                            </flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            </flux:sidebar>

            <!-- Mobile User Menu -->
            <flux:header class="lg:hidden">
                <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

                <flux:spacer />

                <flux:dropdown position="top" align="end">
                    <flux:profile
                        :initials="auth()->user()->initials()"
                        icon-trailing="chevron-down"
                    />

                    <flux:menu>
                        <flux:menu.radio.group>
                            <div class="p-0 text-sm font-normal">
                                <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
                                    <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                        <span
                                            class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                        >
                                            {{ auth()->user()->initials() }}
                                        </span>
                                    </span>

                                    <div class="grid flex-1 text-left text-sm leading-tight">
                                        <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                        <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                    </div>
                                </div>
                            </div>
                        </flux:menu.radio.group>

                        <flux:menu.separator />

                        <flux:menu.radio.group>
                            <flux:menu.item href="{{ route('home') }}" icon="globe-alt" wire:navigate>Ir a la Web</flux:menu.item>
                            <flux:menu.item href="/settings/profile" icon="cog" wire:navigate>Settings</flux:menu.item>
                        </flux:menu.radio.group>

                        <flux:menu.separator />

                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                                {{ __('Log Out') }}
                            </flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            </flux:header>

            <main class="flex-1 min-w-0">
                {{ $slot }}
            </main>
        </div>

        @fluxScripts
    </body>
</html>