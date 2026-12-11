
@extends('layouts.app')

@section('title', 'Clientes')

@section('content')
<div class="min-h-screen bg-[#211C19] px-4 py-8 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-7xl space-y-8 pb-20">

        {{-- =====================================================
             HEADER
        ====================================================== --}}
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <div class="mb-2 flex items-center gap-2 text-sm font-medium text-[#D99A55]">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-4 w-4"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M17 20h5v-2a4 4 0 00-5.5-3.7M17 20H7m10 0v-2c0-.7-.2-1.4-.5-2M7 20H2v-2a4 4 0 015.5-3.7M7 20v-2c0-.7.2-1.4.5-2m0 0a5 5 0 019 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Gestión comercial
                </div>

                <h1 class="text-3xl font-bold tracking-tight text-[#F3EAE0]">
                    Clientes
                </h1>

                <p class="mt-1 text-sm text-[#A99A8D]">
                    Administrá y consultá la información de tus clientes.
                </p>
            </div>

            <a href="{{ route('customers.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl
                      bg-[#B96745] px-5 py-3 text-sm font-semibold text-white
                      shadow-lg shadow-black/10 transition duration-200
                      hover:bg-[#C97853] hover:shadow-[#B96745]/10
                      focus:outline-none focus:ring-2 focus:ring-[#D99A55]/40
                      focus:ring-offset-2 focus:ring-offset-[#211C19]">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-5 w-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M12 4v16m8-8H4"/>
                </svg>

                Nuevo cliente
            </a>
        </div>


        {{-- =====================================================
             TARJETAS DE RESUMEN
        ====================================================== --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            {{-- Total de clientes --}}
            <div class="rounded-2xl border border-[#393029] bg-[#2D2621] p-5 shadow-lg shadow-black/5 transition duration-200 hover:border-[#594332]">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-[#A99A8D]">
                            Clientes registrados
                        </p>

                        <p class="mt-2 text-3xl font-bold tracking-tight text-[#F3EAE0]">
                            {{ $customers->total() }}
                        </p>

                        <p class="mt-1 text-xs text-[#8F8175]">
                            Total de clientes en el sistema
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-[#72502F]/30 bg-[#49352A] text-[#D99A55]">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-6 w-6"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.8">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M17 20h5v-2a4 4 0 00-5.5-3.7M17 20H7m10 0v-2c0-.7-.2-1.4-.5-2M7 20H2v-2a4 4 0 015.5-3.7M7 20v-2c0-.7.2-1.4.5-2m0 0a5 5 0 019 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>

                </div>
            </div>


            {{-- Resultados actuales --}}
            <div class="rounded-2xl border border-[#393029] bg-[#2D2621] p-5 shadow-lg shadow-black/5 transition duration-200 hover:border-[#594332]">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-[#A99A8D]">
                            Resultados actuales
                        </p>

                        <p class="mt-2 text-3xl font-bold tracking-tight text-[#F3EAE0]">
                            {{ $customers->count() }}
                        </p>

                        <p class="mt-1 text-xs text-[#8F8175]">
                            Clientes en esta página
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-[#72502F]/30 bg-[#3A3029] text-[#D99A55]">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-6 w-6"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.8">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M3 4h18M3 8h18M3 12h18M3 16h18M3 20h18"/>
                        </svg>
                    </div>

                </div>
            </div>

        </div>


        {{-- =====================================================
             BÚSQUEDA
        ====================================================== --}}
        <div class="rounded-2xl border border-[#393029] bg-[#2D2621] p-5 shadow-lg shadow-black/5">

            <div class="mb-4">
                <h2 class="text-base font-semibold text-[#F3EAE0]">
                    Buscar clientes
                </h2>

                <p class="mt-1 text-sm text-[#A99A8D]">
                    Encontrá rápidamente un cliente por sus datos.
                </p>
            </div>

            <form method="GET"
                  action="{{ route('customers.index') }}"
                  class="flex flex-col gap-3 sm:flex-row">

                <div class="relative flex-1">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-[#A99A8D]"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <circle cx="11" cy="11" r="7"/>
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="m16 16 4 4"/>
                    </svg>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Nombre, email o teléfono..."
                        class="w-full rounded-xl border border-[#493D33] bg-[#3A3029]
                               py-3 pl-12 pr-4 text-sm text-[#F3EAE0]
                               placeholder:text-[#8F8175]
                               transition duration-200
                               focus:border-[#D99A55] focus:bg-[#40352D]
                               focus:outline-none focus:ring-2 focus:ring-[#D99A55]/15"
                    >
                </div>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl
                               bg-[#49352A] px-6 py-3 text-sm font-semibold text-[#F3D5A8]
                               border border-[#72502F]/40
                               transition duration-200 hover:bg-[#59402F]">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-4 w-4"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">
                        <circle cx="11" cy="11" r="7"/>
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="m16 16 4 4"/>
                    </svg>

                    Buscar
                </button>

                @if(request('search'))
                    <a href="{{ route('customers.index') }}"
                       class="inline-flex items-center justify-center rounded-xl
                              border border-[#493D33] px-5 py-3 text-sm
                              font-medium text-[#B8A99B] transition
                              hover:border-[#72502F] hover:bg-[#3A3029]
                              hover:text-[#F3EAE0]">
                        Limpiar
                    </a>
                @endif

            </form>
        </div>


        {{-- =====================================================
             TABLA DE CLIENTES
        ====================================================== --}}
        <div class="overflow-hidden rounded-2xl border border-[#393029] bg-[#2D2621] shadow-lg shadow-black/10">

            {{-- Encabezado de tabla --}}
            <div class="flex flex-col gap-1 border-b border-[#393029] px-6 py-5 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <h2 class="text-base font-semibold text-[#F3EAE0]">
                        Directorio de clientes
                    </h2>

                    <p class="mt-1 text-xs text-[#A99A8D]">
                        Información de contacto y datos registrados.
                    </p>
                </div>

                <span class="mt-2 inline-flex w-fit items-center gap-2 rounded-full border border-[#66765A]/20 bg-[#66765A]/10 px-3 py-1.5 text-xs font-medium text-[#A8BD91] sm:mt-0">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#91A978]"></span>
                    {{ $customers->total() }} registros
                </span>

            </div>


            {{-- Tabla --}}
            <div class="overflow-x-auto">

                <table class="w-full min-w-[800px] text-sm">

                    <thead>
                        <tr class="border-b border-[#393029] bg-[#27211D] text-xs font-semibold uppercase tracking-wider text-[#A99A8D]">

                            <th class="px-6 py-4 text-left">
                                Cliente
                            </th>

                            <th class="px-6 py-4 text-left">
                                Email
                            </th>

                            <th class="px-6 py-4 text-left">
                                Teléfono
                            </th>

                            <th class="px-6 py-4 text-left">
                                Dirección
                            </th>

                            <th class="px-6 py-4 text-right">
                                Acciones
                            </th>

                        </tr>
                    </thead>


                    <tbody class="divide-y divide-[#393029]">

                        @forelse($customers as $customer)

                            <tr class="group transition duration-150 hover:bg-[#362C25]">

                                {{-- Cliente --}}
                                <td class="px-6 py-4">

                                    <div class="flex items-center gap-3">

                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl
                                                    border border-[#72502F]/30 bg-[#49352A]
                                                    text-sm font-bold uppercase text-[#E4AD68]">
                                            {{ mb_substr($customer->name, 0, 1) }}
                                        </div>

                                        <span class="font-semibold text-[#F0E5D9]">
                                            {{ $customer->name }}
                                        </span>

                                    </div>

                                </td>


                                {{-- Email --}}
                                <td class="px-6 py-4 text-[#B8A99B]">
                                    {{ $customer->email ?? '—' }}
                                </td>


                                {{-- Teléfono --}}
                                <td class="px-6 py-4 text-[#B8A99B]">
                                    {{ $customer->phone ?? '—' }}
                                </td>


                                {{-- Dirección --}}
                                <td class="max-w-xs px-6 py-4 text-[#B8A99B]">
                                    <span class="block truncate">
                                        {{ $customer->address ?? '—' }}
                                    </span>
                                </td>


                                {{-- Acciones --}}
                                <td class="px-6 py-4">

                                    <div class="flex items-center justify-end gap-2">

                                        {{-- Editar --}}
                                        <a
                                            href="{{ route('customers.edit', $customer) }}"
                                            title="Editar cliente"
                                            class="inline-flex items-center gap-1.5 rounded-lg
                                                   border border-[#72502F]/40 bg-[#49352A]/50 px-3 py-2
                                                   text-xs font-semibold text-[#E4AD68]
                                                   transition duration-150
                                                   hover:border-[#D99A55] hover:bg-[#49352A]
                                                   hover:text-[#F3D5A8]"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="h-4 w-4"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke="currentColor"
                                                 stroke-width="1.8">
                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      d="m16.862 3.487 3.65 3.65M4 20l4.5-1 11.3-11.3a2.58 2.58 0 00-3.65-3.65L4.85 15.35 4 20z"/>
                                            </svg>

                                            Editar
                                        </a>


                                        {{-- Eliminar --}}
                                        <div x-data>
                                            <form
                                                x-ref="deleteForm{{ $customer->id }}"
                                                action="{{ route('customers.destroy', $customer) }}"
                                                method="POST"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="button"
                                                    title="Eliminar cliente"
                                                    @click="$store.modal.show({
                                                        title: 'Eliminar cliente',
                                                        message: '¿Estás seguro de eliminar este cliente? Esta acción no se puede deshacer.',
                                                        onConfirm: () => $refs.deleteForm{{ $customer->id }}.submit()
                                                    })"
                                                    class="inline-flex items-center gap-1.5 rounded-lg
                                                           border border-[#8A4740]/40 bg-[#5A2925]/20 px-3 py-2
                                                           text-xs font-semibold text-[#D98D7D]
                                                           transition duration-150
                                                           hover:border-[#B96745] hover:bg-[#5A2925]/40
                                                           hover:text-[#E5A18A]"
                                                >

                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="h-4 w-4"
                                                         fill="none"
                                                         viewBox="0 0 24 24"
                                                         stroke="currentColor"
                                                         stroke-width="1.8">
                                                        <path stroke-linecap="round"
                                                              stroke-linejoin="round"
                                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0H7m2-3h6a1 1 0 011 1v1H8V5a1 1 0 011-1z"/>
                                                    </svg>

                                                    Eliminar
                                                </button>

                                            </form>
                                        </div>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            {{-- Estado vacío --}}
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center">

                                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl border border-[#72502F]/30 bg-[#49352A] text-[#D99A55]">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="h-8 w-8"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor"
                                             stroke-width="1.5">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M17 20h5v-2a4 4 0 00-5.5-3.7M17 20H7m10 0v-2c0-.7-.2-1.4-.5-2M7 20H2v-2a4 4 0 015.5-3.7M7 20v-2c0-.7.2-1.4.5-2m0 0a5 5 0 019 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>

                                    </div>

                                    <h3 class="mt-4 text-base font-semibold text-[#F3EAE0]">
                                        No encontramos clientes
                                    </h3>

                                    <p class="mx-auto mt-1 max-w-sm text-sm text-[#A99A8D]">
                                        @if(request('search'))
                                            No hay clientes que coincidan con tu búsqueda. Probá con otros términos.
                                        @else
                                            Todavía no hay clientes registrados. Podés comenzar agregando uno nuevo.
                                        @endif
                                    </p>

                                    @if(request('search'))
                                        <a href="{{ route('customers.index') }}"
                                           class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-[#D99A55] transition hover:text-[#F0BE7D]">
                                            Limpiar búsqueda
                                            <span aria-hidden="true">→</span>
                                        </a>
                                    @else
                                        <a href="{{ route('customers.create') }}"
                                           class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#B96745] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#C97853]">
                                            <span aria-hidden="true">+</span>
                                            Agregar primer cliente
                                        </a>
                                    @endif

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- Paginación --}}
            @if($customers->hasPages())
                <div class="border-t border-[#393029] bg-[#27211D] px-6 py-4">
                    {{ $customers->links() }}
                </div>
            @endif

        </div>

    </div>

</div>
@endsection
