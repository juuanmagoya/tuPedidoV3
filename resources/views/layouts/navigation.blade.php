
@php
    use App\Models\User;

    $user = Auth::user();

    // Estilos para los enlaces del menú.
    $activeLink = 'border-[#72502F]/40 bg-[#49352A] text-[#F3D5A8] shadow-sm shadow-black/10';
    $inactiveLink = 'border-transparent text-[#C8BBAE] hover:border-[#49352A] hover:bg-[#2D2621] hover:text-[#E8B875]';

    // Estilos para los iconos.
    $activeIcon = 'text-[#E4AD68]';
    $inactiveIcon = 'text-[#A99A8D] group-hover:text-[#D99A55]';
@endphp

<nav x-data="{ open: false }">

    {{-- TOPBAR MOBILE --}}
    <header class="fixed left-0 right-0 top-0 z-20 flex h-16 items-center
                   border-b border-[#393029] bg-[#171411] px-4 sm:hidden">

        <button
            @click="open = true"
            class="text-[#D99A55] transition hover:text-[#F0BE7D] focus:outline-none"
            aria-label="Abrir menú"
        >
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <span class="ml-4 font-semibold tracking-wide text-[#E8B875]">
            TuPedido
        </span>

    </header>


    {{-- OVERLAY MOBILE --}}
    <div
        x-show="open"
        x-transition.opacity
        @click="open = false"
        class="fixed inset-0 z-30 bg-black/70 backdrop-blur-sm sm:hidden"
    ></div>


    {{-- SIDEBAR --}}
    <aside
        :class="open ? 'translate-x-0' : '-translate-x-full sm:translate-x-0'"
        class="fixed inset-y-0 left-0 z-40 flex w-64 transform flex-col
               border-r border-[#393029] bg-gradient-to-b
               from-[#201A16] via-[#171411] to-[#14110F]
               text-[#E8DED2] shadow-2xl
               transition-transform duration-200 ease-in-out"
    >

        {{-- LOGO --}}
        <div class="flex h-20 shrink-0 items-center justify-center border-b border-[#393029]">

            <img
                src="{{ asset('storage/LogoTuPedido.png') }}"
                alt="Logo TuPedido"
                class="h-16 w-auto object-contain"
            >

        </div>


        {{-- MENU --}}
        <div class="custom-scrollbar flex-1 space-y-7 overflow-y-auto px-4 py-6 text-sm">


            {{-- PRINCIPAL --}}
            <div class="space-y-2">

                <p class="mb-3 px-3 text-[11px] font-bold uppercase tracking-[0.15em] text-[#B68A54]">
                    Principal
                </p>

                {{-- Dashboard --}}
                <a
                    href="{{ route('dashboard') }}"
                    @click="open = false"
                    @class([
                        'group flex items-center gap-3 rounded-xl border px-3 py-2.5 font-semibold transition duration-200',
                        $activeLink => request()->routeIs('dashboard'),
                        $inactiveLink => !request()->routeIs('dashboard'),
                    ])
                >
                    <svg
                        @class(['h-5 w-5 shrink-0', $activeIcon => request()->routeIs('dashboard'), $inactiveIcon => !request()->routeIs('dashboard')])
                        fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 12l9-9 9 9v9a2 2 0 01-2 2h-4a2 2 0 01-2-2v-4H9v4a2 2 0 01-2 2H3z"/>
                    </svg>

                    Dashboard
                </a>


                {{-- Asistente IA --}}
                <a
                    href="{{ route('ai-assistant.index') }}"
                    @click="open = false"
                    @class([
                        'group flex items-center gap-3 rounded-xl border px-3 py-2.5 transition duration-200',
                        $activeLink => request()->routeIs('ai-assistant.*'),
                        $inactiveLink => !request()->routeIs('ai-assistant.*'),
                    ])
                >
                    <svg
                        @class(['h-5 w-5 shrink-0', $activeIcon => request()->routeIs('ai-assistant.*'), $inactiveIcon => !request()->routeIs('ai-assistant.*')])
                        fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>

                    Asistente IA
                </a>

            </div>


            {{-- PRODUCCIÓN --}}
            @if(in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PRODUCTION]))

            <div class="space-y-2">

                <p class="mb-3 px-3 text-[11px] font-bold uppercase tracking-[0.15em] text-[#B68A54]">
                    Producción
                </p>

                <nav class="space-y-1">

                    {{-- Insumos --}}
                    <a
                        href="{{ route('inputs.index') }}"
                        @click="open = false"
                        @class([
                            'group flex items-center gap-3 rounded-xl border px-3 py-2.5 transition duration-200',
                            $activeLink => request()->routeIs('inputs.*'),
                            $inactiveLink => !request()->routeIs('inputs.*'),
                        ])
                    >
                        <svg @class(['h-5 w-5 shrink-0', $activeIcon => request()->routeIs('inputs.*'), $inactiveIcon => !request()->routeIs('inputs.*')])
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M12 3v18m-7-7 7 7 7-7"/>
                        </svg>
                        Insumos
                    </a>


                    {{-- Producción --}}
                    <a
                        href="{{ route('productions.index') }}"
                        @click="open = false"
                        @class([
                            'group flex items-center gap-3 rounded-xl border px-3 py-2.5 transition duration-200',
                            $activeLink => request()->routeIs('productions.*'),
                            $inactiveLink => !request()->routeIs('productions.*'),
                        ])
                    >
                        <svg @class(['h-5 w-5 shrink-0', $activeIcon => request()->routeIs('productions.*'), $inactiveIcon => !request()->routeIs('productions.*')])
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M4 20V9l4 3V9l4 3V5h8v15H4z"/>
                        </svg>
                        Producción
                    </a>


                    {{-- Categorías --}}
                    <a
                        href="{{ route('categories.index') }}"
                        @click="open = false"
                        @class([
                            'group flex items-center gap-3 rounded-xl border px-3 py-2.5 transition duration-200',
                            $activeLink => request()->routeIs('categories.*'),
                            $inactiveLink => !request()->routeIs('categories.*'),
                        ])
                    >
                        <svg @class(['h-5 w-5 shrink-0', $activeIcon => request()->routeIs('categories.*'), $inactiveIcon => !request()->routeIs('categories.*')])
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M20 13V5a2 2 0 00-2-2h-8L4 9v9a2 2 0 002 2h8l6-7zM4 9h8V3"/>
                        </svg>
                        Categorías
                    </a>


                    {{-- Productos --}}
                    <a
                        href="{{ route('products.index') }}"
                        @click="open = false"
                        @class([
                            'group flex items-center gap-3 rounded-xl border px-3 py-2.5 transition duration-200',
                            $activeLink => request()->routeIs('products.*'),
                            $inactiveLink => !request()->routeIs('products.*'),
                        ])
                    >
                        <svg @class(['h-5 w-5 shrink-0', $activeIcon => request()->routeIs('products.*'), $inactiveIcon => !request()->routeIs('products.*')])
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M4 7l8-4 8 4-8 4-8-4zm0 0v10l8 4 8-4V7m-8 4v10"/>
                        </svg>
                        Productos
                    </a>

                </nav>

            </div>

            @endif


            {{-- COMPRAS --}}
            @if(in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PURCHASE]))

            <div class="space-y-2">

                <p class="mb-3 px-3 text-[11px] font-bold uppercase tracking-[0.15em] text-[#B68A54]">
                    Compras
                </p>

                <nav class="space-y-1">

                    {{-- Proveedores --}}
                    <a
                        href="{{ route('suppliers.index') }}"
                        @click="open = false"
                        @class([
                            'group flex items-center gap-3 rounded-xl border px-3 py-2.5 transition duration-200',
                            $activeLink => request()->routeIs('suppliers.*'),
                            $inactiveLink => !request()->routeIs('suppliers.*'),
                        ])
                    >
                        <svg @class(['h-5 w-5 shrink-0', $activeIcon => request()->routeIs('suppliers.*'), $inactiveIcon => !request()->routeIs('suppliers.*')])
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M3 21h18M5 21V7l8-4v18m-8-8h8m-8 4h8m4-7h3v11"/>
                        </svg>
                        Proveedores
                    </a>


                    {{-- Compras --}}
                    <a
                        href="{{ route('purchases.index') }}"
                        @click="open = false"
                        @class([
                            'group flex items-center gap-3 rounded-xl border px-3 py-2.5 transition duration-200',
                            $activeLink => request()->routeIs('purchases.*'),
                            $inactiveLink => !request()->routeIs('purchases.*'),
                        ])
                    >
                        <svg @class(['h-5 w-5 shrink-0', $activeIcon => request()->routeIs('purchases.*'), $inactiveIcon => !request()->routeIs('purchases.*')])
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M3 3h2l2 13h11l3-9H6m3 13a1 1 0 11-2 0 1 1 0 012 0zm10 0a1 1 0 11-2 0 1 1 0 012 0z"/>
                        </svg>
                        Compras
                    </a>


                    {{-- Pedidos --}}
                    <a
                        href="{{ route('orders.index') }}"
                        @click="open = false"
                        @class([
                            'group flex items-center gap-3 rounded-xl border px-3 py-2.5 transition duration-200',
                            $activeLink => request()->routeIs('orders.*'),
                            $inactiveLink => !request()->routeIs('orders.*'),
                        ])
                    >
                        <svg @class(['h-5 w-5 shrink-0', $activeIcon => request()->routeIs('orders.*'), $inactiveIcon => !request()->routeIs('orders.*')])
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M4 4h16v16H4zM8 8h8M8 12h8M8 16h5"/>
                        </svg>
                        Pedidos
                    </a>


                    {{-- Ventas --}}
                    <a
                        href="{{ route('sales.index') }}"
                        @click="open = false"
                        @class([
                            'group flex items-center gap-3 rounded-xl border px-3 py-2.5 transition duration-200',
                            $activeLink => request()->routeIs('sales.*'),
                            $inactiveLink => !request()->routeIs('sales.*'),
                        ])
                    >
                        <svg @class(['h-5 w-5 shrink-0', $activeIcon => request()->routeIs('sales.*'), $inactiveIcon => !request()->routeIs('sales.*')])
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M3 3v18h18M7 14l4-4 4 4 6-7"/>
                        </svg>
                        Ventas
                    </a>

                </nav>

            </div>

            @endif


            {{-- ADMINISTRACIÓN --}}
            @if($user->role === User::ROLE_ADMIN)

            <div class="space-y-2">

                <p class="mb-3 px-3 text-[11px] font-bold uppercase tracking-[0.15em] text-[#B68A54]">
                    Administración
                </p>

                <nav class="space-y-1">

                    {{-- Usuarios --}}
                    <a
                        href="{{ route('users.index') }}"
                        @click="open = false"
                        @class([
                            'group flex items-center gap-3 rounded-xl border px-3 py-2.5 transition duration-200',
                            $activeLink => request()->routeIs('users.*'),
                            $inactiveLink => !request()->routeIs('users.*'),
                        ])
                    >
                        <svg @class(['h-5 w-5 shrink-0', $activeIcon => request()->routeIs('users.*'), $inactiveIcon => !request()->routeIs('users.*')])
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m7-10a4 4 0 100-8 4 4 0 000 8zm9 2a4 4 0 00-3-3.87M19 21v-2a4 4 0 00-3-3.87"/>
                        </svg>
                        Usuarios
                    </a>


                    {{-- Clientes --}}
                    <a
                        href="{{ route('customers.index') }}"
                        @click="open = false"
                        @class([
                            'group flex items-center gap-3 rounded-xl border px-3 py-2.5 transition duration-200',
                            $activeLink => request()->routeIs('customers.*'),
                            $inactiveLink => !request()->routeIs('customers.*'),
                        ])
                    >
                        <svg @class(['h-5 w-5 shrink-0', $activeIcon => request()->routeIs('customers.*'), $inactiveIcon => !request()->routeIs('customers.*')])
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M17 20h5v-2a4 4 0 00-5.5-3.7M17 20H7m10 0v-2c0-.7-.2-1.4-.5-2M7 20H2v-2a4 4 0 015.5-3.7M7 20v-2c0-.7.2-1.4.5-2m0 0a5 5 0 019 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Clientes
                    </a>

                </nav>

            </div>

            @endif

        </div>


        {{-- USUARIO --}}
        <div class="shrink-0 border-t border-[#393029] bg-[#14110F] p-4">

            <div class="mb-4 flex items-center gap-3">

                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl
                            border border-[#72502F]/40 bg-[#49352A] text-[#E4AD68]">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m8-10a4 4 0 100-8 4 4 0 000 8z"/>
                    </svg>

                </div>

                <div class="min-w-0 flex-1">

                    <p class="truncate text-sm font-semibold text-[#F0E5D9]">
                        {{ $user->name }}
                    </p>

                    <p class="mt-0.5 truncate text-xs capitalize text-[#B68A54]">
                        {{ str_replace('_', ' ', $user->role) }}
                    </p>

                </div>

            </div>


            {{-- Perfil --}}
            <a
                href="{{ route('profile.edit') }}"
                @click="open = false"
                @class([
                    'flex items-center gap-2 rounded-lg border px-3 py-2 text-sm transition',
                    $activeLink => request()->routeIs('profile.*'),
                    $inactiveLink => !request()->routeIs('profile.*'),
                ])
            >

                <svg @class(['h-4 w-4 shrink-0', $activeIcon => request()->routeIs('profile.*'), $inactiveIcon => !request()->routeIs('profile.*')])
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M12 15.5a3.5 3.5 0 100-7 3.5 3.5 0 000 7zM19.4 15a1.65 1.65 0 00.33 1.82l.06.06-1.5 2.6-.08-.03a1.65 1.65 0 00-1.78.33l-.06.06h-3l-.03-.08a1.65 1.65 0 00-1.17-1.17l-.08-.03-2.6 1.5-.06-.06a1.65 1.65 0 00-1.82-.33l-.06.03-2.6-1.5.03-.08a1.65 1.65 0 00-.33-1.78l-.06-.06v-3l.08-.03a1.65 1.65 0 001.17-1.17l.03-.08-1.5-2.6.06-.06a1.65 1.65 0 00.33-1.82l-.03-.06 1.5-2.6.08.03a1.65 1.65 0 001.78-.33l.06-.06h3l.03.08a1.65 1.65 0 001.17 1.17l.08.03 2.6-1.5.06.06a1.65 1.65 0 001.82.33l.06-.03 2.6 1.5-.03.08a1.65 1.65 0 00.33 1.78l.06.06v3l-.08.03a1.65 1.65 0 00-1.17 1.17l-.03.08 1.5 2.6-.06.06z"/>
                </svg>

                Perfil
            </a>


            {{-- Cerrar sesión --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    class="mt-1 flex w-full items-center gap-2 rounded-lg px-3 py-2
                           text-sm text-[#C98272] transition
                           hover:bg-[#5A2925]/20 hover:text-[#E5A18A]"
                >

                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 012 2v14a2 2 0 01-2 2h-6"/>
                    </svg>

                    Cerrar sesión
                </button>

            </form>

        </div>

    </aside>

</nav>
