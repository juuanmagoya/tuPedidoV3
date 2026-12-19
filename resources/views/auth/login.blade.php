<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Acceso | TuPedido</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#171411] font-sans text-[#F3EAE0]">

    <main class="min-h-screen flex items-center justify-center px-4 py-10">

        <div class="w-full max-w-md">

            {{-- Encabezado --}}
            <div class="text-center mb-8">

                <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-[#2D2621] border border-[#393029] shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="32" height="32" viewBox="0 0 24 24"
                        fill="none" stroke="#D99A55"
                        stroke-width="1.7" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M12 22c5.5 0 9-3.5 9-9 0-4-3-7-9-7s-9 3-9 7c0 5.5 3.5 9 9 9Z"/>
                        <path d="M8 10c0-1.5 1-2.5 2-3"/>
                        <path d="M12 10c0-1.5 1-2.5 2-3"/>
                        <path d="M16 10c0-1.5 1-2.5 2-3"/>
                    </svg>
                </div>

                <h1 class="text-3xl font-bold tracking-wide text-[#F3EAE0]">
                    TuPedido
                </h1>

                <p class="mt-2 text-sm text-[#A99A8D]">
                    Sistema de gestión de panadería
                </p>

            </div>

            {{-- Tarjeta de acceso --}}
            <div class="rounded-2xl border border-[#393029] bg-[#211C19] p-7 shadow-2xl sm:p-8">

                <div class="mb-7">
                    <h2 class="text-xl font-semibold text-[#F3EAE0]">
                        Iniciar sesión
                    </h2>

                    <p class="mt-1 text-sm text-[#A99A8D]">
                        Ingresá tus credenciales para acceder al sistema.
                    </p>
                </div>

                {{-- Session Status --}}
                @if (session('status'))
                    <div class="mb-5 rounded-lg border border-[#66765A]/40 bg-[#66765A]/15 px-4 py-3 text-sm text-[#A8BE91]">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- Email --}}
                    <div class="mb-5">

                        <label for="email" class="mb-2 block text-sm font-medium text-[#F3EAE0]">
                            Correo electrónico
                        </label>

                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="nombre@ejemplo.com"
                            class="block w-full rounded-lg border border-[#393029] bg-[#3A3029] px-4 py-3 text-sm text-[#F3EAE0] placeholder:text-[#A99A8D]/60 outline-none transition focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20"
                        >

                        @error('email')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- Password --}}
                    <div class="mb-5">

                        <label for="password" class="mb-2 block text-sm font-medium text-[#F3EAE0]">
                            Contraseña
                        </label>

                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="Ingresá tu contraseña"
                            class="block w-full rounded-lg border border-[#393029] bg-[#3A3029] px-4 py-3 text-sm text-[#F3EAE0] placeholder:text-[#A99A8D]/60 outline-none transition focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20"
                        >

                        @error('password')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- Recordarme --}}
                    <div class="mb-6 flex items-center justify-between">

                        <label for="remember_me" class="flex cursor-pointer items-center gap-2 text-sm text-[#A99A8D]">

                            <input
                                id="remember_me"
                                name="remember"
                                type="checkbox"
                                class="h-4 w-4 rounded border-[#393029] bg-[#3A3029] text-[#D99A55] focus:ring-[#D99A55] focus:ring-offset-0"
                            >

                            Recordarme

                        </label>
                        <!--
                        @if (Route::has('password.request'))
                            <a
                                href="{{ route('password.request') }}"
                                class="text-sm font-medium text-[#D99A55] transition hover:text-[#F3AE6B]"
                            >
                                ¿Olvidaste tu contraseña?
                            </a>
                        @endif
                        -->

                    </div>

                    {{-- Botón --}}
                    <button
                        type="submit"
                        class="flex w-full items-center justify-center rounded-lg bg-[#B96745] px-4 py-3 text-sm font-semibold text-white shadow-md transition duration-200 hover:bg-[#C87954] hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-[#D99A55] focus:ring-offset-2 focus:ring-offset-[#211C19] active:scale-[0.99]"
                    >
                        Ingresar al sistema
                    </button>

                </form>

            </div>

            {{-- Pie --}}
            <div class="mt-7 text-center">
                <p class="text-xs text-[#A99A8D]/70">
                    TuPedido · Gestión interna
                </p>

                <p class="mt-1 text-xs text-[#A99A8D]/50">
                    Sistema de administración y operaciones
                </p>
            </div>

        </div>

    </main>

</body>
</html>