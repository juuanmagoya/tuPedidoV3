
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name'))</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

</head>

<body
    x-data
    class="font-sans antialiased bg-[#171411] text-[#F3EAE0]"
>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.store('modal', {
        open: false,
        title: '',
        message: '',
        onConfirm: null,

        show({ title, message, onConfirm }) {
            this.title = title
            this.message = message
            this.onConfirm = onConfirm
            this.open = true
        },

        confirm() {
            if (typeof this.onConfirm === 'function') {
                this.onConfirm()
            }
            this.close()
        },

        close() {
            this.open = false
            this.title = ''
            this.message = ''
            this.onConfirm = null
        }
    })
})
</script>


<div class="min-h-screen flex">

    {{-- Sidebar + Topbar --}}
    @include('layouts.navigation')

    {{-- Main Content --}}
    <div class="flex-1 sm:ml-64 flex flex-col min-w-0">

        {{-- Page Header --}}
        @hasSection('header')
            <header class="bg-[#211C19] border-b border-[#3A3029]
                           h-16 flex items-center px-6">
                @yield('header')
            </header>
        @endif

        {{-- Page Content --}}
        <main class="flex-1 bg-[#211C19] px-6 pt-8">

            {{-- Mensaje de éxito --}}
            @if (session('success'))
                <div
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 4000)"
                    class="mb-6"
                >
                    <div class="bg-[#66765A]/15 border border-[#66765A]/30
                                text-[#A8BE91] px-4 py-3 rounded-xl
                                flex items-center gap-2">

                        <svg class="w-5 h-5 text-[#A8BE91]"
                             xmlns="http://www.w3.org/2000/svg"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M5 13l4 4L19 7" />
                        </svg>

                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            {{-- Mensaje de error --}}
            @if (session('error'))
                <div class="bg-[#B96745]/15 border border-[#B96745]/30
                            text-[#E5A18A] px-4 py-3 rounded-xl mb-6">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Contenido de cada vista --}}
            @yield('content')

        </main>

    </div>
</div>

{{-- Modal de confirmación global --}}
@include('partials.confirm-modal')


@livewireScripts

{{-- Scripts específicos de cada vista --}}
@stack('scripts')


</body>
</html>
