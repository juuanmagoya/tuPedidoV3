@extends('layouts.app')

@section('title', 'Insumos')

@section('content')
<div class="space-y-8 pb-24">

    <!-- HEADER -->
    <div class="mt-10 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-[#F3EAE0]">
                Insumos
            </h1>

            <p class="mt-1 text-sm text-[#A99A8D]">
                Gestión de materias primas e insumos para producción
            </p>
        </div>

        <a href="{{ route('inputs.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#B96745] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#C97853]">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-4 w-4"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="2">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M12 4v16m8-8H4"/>
            </svg>

            Nuevo insumo
        </a>
    </div>

    <!-- ALERTA DE BAJO STOCK -->
    <x-low-stock-alert
        :items="$lowStockInputs"
        title="¡Insumos con bajo stock!"
        entity="insumo"
    />

    <!-- BUSCADOR Y TABLA -->
    <div
        x-data="{
            search: '',
            names: @js($inputs->pluck('name')->values()),
            normalize(value) {
                return String(value)
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .toLowerCase()
                    .trim();
            },
            matches(name) {
                return this.normalize(name)
                    .includes(this.normalize(this.search));
            },
            get hasResults() {
                return this.names.some(name => this.matches(name));
            }
        }"
        class="space-y-4"
    >

        <!-- FILTRO DE BÚSQUEDA -->
        <div class="rounded-xl border border-[#393029] bg-[#2D2621] p-4">

            <label for="search-input"
                    x-ref="searchInput"
                    class="mb-2 block text-sm font-medium text-[#F3EAE0]">
                Buscar insumo
            </label>

            <div class="relative">

                <!-- ICONO DE BÚSQUEDA -->
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-[#A99A8D]"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>

                <!-- INPUT -->
                <input
                    type="text"
                    id="search-input"
                    x-model="search"
                    placeholder="Buscar por nombre de insumo..."
                    autocomplete="off"
                    class="w-full rounded-lg border border-[#393029] bg-[#3A3029] py-2.5 pl-10 pr-10 text-sm text-[#F3EAE0] placeholder-[#A99A8D] transition focus:border-[#D99A55] focus:outline-none focus:ring-1 focus:ring-[#D99A55]"
                >

                <!-- LIMPIAR BÚSQUEDA -->
                <button
                    type="button"
                    x-show="search.length > 0"
                    x-cloak
                    @click="search = ''; $nextTick(() => $refs.searchInput.focus())"
                    aria-label="Limpiar búsqueda"
                    title="Limpiar búsqueda"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-[#A99A8D] transition hover:text-[#F3EAE0]"
                >
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

            </div>
        </div>

        <!-- TABLA -->
        <div class="overflow-hidden rounded-xl border border-[#393029] bg-[#2D2621]">

            <div class="overflow-x-auto">

                <table class="w-full min-w-[850px] text-sm">

                    <thead class="border-b border-[#393029] bg-[#211C19]">

                        <tr class="text-left text-xs font-semibold uppercase tracking-wider text-[#A99A8D]">
                            <th class="px-6 py-4">Nombre</th>
                            <th class="px-6 py-4">Unidad</th>
                            <th class="px-6 py-4">Stock actual</th>
                            <th class="px-6 py-4">Stock mínimo</th>
                            <th class="px-6 py-4">Estado</th>
                            <th class="px-6 py-4 text-right">Acciones</th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-[#393029]">

                        @forelse($inputs as $input)

                            <tr
                                x-show="matches(@js($input->name))"
                                class="transition hover:bg-[#352D27]"
                            >

                                <!-- NOMBRE -->
                                <td class="px-6 py-4">
                                    <span class="font-medium text-[#F3EAE0]">
                                        {{ $input->name }}
                                    </span>
                                </td>

                                <!-- UNIDAD -->
                                <td class="px-6 py-4 text-[#C4B5A6]">
                                    {{ $input->unit }}
                                </td>

                                <!-- STOCK ACTUAL -->
                                <td class="px-6 py-4">

                                    <span class="font-medium text-[#E8B875]">
                                        {{ rtrim(rtrim(number_format($input->stock, 3, '.', ''), '0'), '.') }}
                                    </span>

                                    <span class="text-[#A99A8D]">
                                        {{ $input->unit }}
                                    </span>

                                </td>

                                <!-- STOCK MÍNIMO -->
                                <td class="px-6 py-4 text-[#C4B5A6]">

                                    {{ rtrim(rtrim(number_format($input->min_stock, 3, '.', ''), '0'), '.') }}

                                    <span class="text-[#A99A8D]">
                                        {{ $input->unit }}
                                    </span>

                                </td>

                                <!-- ESTADO -->
                                <td class="px-6 py-4">

                                    @if($input->is_active)

                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#526348] bg-[#303B2B] px-2.5 py-1 text-xs font-medium text-[#A9C393]">

                                            <span class="h-1.5 w-1.5 rounded-full bg-[#91A978]"></span>

                                            Activo
                                        </span>

                                    @else

                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#704139] bg-[#492A27] px-2.5 py-1 text-xs font-medium text-[#E18B7E]">

                                            <span class="h-1.5 w-1.5 rounded-full bg-[#C97853]"></span>

                                            Inactivo
                                        </span>

                                    @endif

                                </td>

                                <!-- ACCIONES -->
                                <td class="px-6 py-4">

                                    <div class="flex items-center justify-end gap-4">

                                        <!-- EDITAR -->
                                        <a href="{{ route('inputs.edit', $input) }}"
                                           class="inline-flex items-center gap-1.5 text-sm font-medium text-[#D99A55] transition hover:text-[#E8B875]">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="h-4 w-4"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke="currentColor"
                                                 stroke-width="2">

                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      d="M16.862 3.487a2.25 2.25 0 013.182 3.182L7.125 19.588 3 21l1.412-4.125L16.862 3.487z"/>
                                            </svg>

                                            Editar
                                        </a>

                                        <!-- ELIMINAR -->
                                        <div x-data>

                                            <form
                                                x-ref="deleteForm{{ $input->id }}"
                                                action="{{ route('inputs.destroy', $input) }}"
                                                method="POST"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="button"
                                                    @click="$store.modal.show({
                                                        title: 'Eliminar insumo',
                                                        message: '¿Estás seguro de eliminar este insumo?',
                                                        onConfirm: () => $refs.deleteForm{{ $input->id }}.submit()
                                                    })"
                                                    class="inline-flex items-center gap-1.5 text-sm font-medium text-[#E18B7E] transition hover:text-[#F0A49A]"
                                                >

                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="h-4 w-4"
                                                         fill="none"
                                                         viewBox="0 0 24 24"
                                                         stroke="currentColor"
                                                         stroke-width="2">

                                                        <path stroke-linecap="round"
                                                              stroke-linejoin="round"
                                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m4 4v6m6-6v6M9 7h6m2 0H7m2-3h6a1 1 0 011 1v1H8V5a1 1 0 011-1z"/>
                                                    </svg>

                                                    Eliminar
                                                </button>

                                            </form>

                                        </div>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <!-- SIN INSUMOS REGISTRADOS -->
                            <tr>

                                <td colspan="6" class="px-6 py-16 text-center">

                                    <div class="mx-auto flex max-w-sm flex-col items-center">

                                        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-[#49352A] text-[#D99A55]">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="h-6 w-6"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke="currentColor"
                                                 stroke-width="1.7">

                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                            </svg>

                                        </div>

                                        <p class="font-medium text-[#F3EAE0]">
                                            No hay insumos registrados
                                        </p>

                                        <p class="mt-1 text-sm text-[#A99A8D]">
                                            Cuando registres insumos, aparecerán en esta lista.
                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                        <!-- SIN RESULTADOS DE BÚSQUEDA -->
                        @if($inputs->isNotEmpty())

                            <tr
                                x-show="search.trim() !== '' && !hasResults"
                                x-cloak
                            >

                                <td colspan="6" class="px-6 py-16 text-center">

                                    <div class="mx-auto flex max-w-sm flex-col items-center">

                                        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-[#49352A] text-[#D99A55]">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="h-6 w-6"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke="currentColor"
                                                 stroke-width="1.7">

                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                            </svg>

                                        </div>

                                        <p class="font-medium text-[#F3EAE0]">
                                            No se encontraron insumos
                                        </p>

                                        <p class="mt-1 text-sm text-[#A99A8D]">
                                            No hay insumos que coincidan con tu búsqueda.
                                        </p>

                                        <button
                                            type="button"
                                            @click="search = ''"
                                            class="mt-3 text-sm font-medium text-[#D99A55] transition hover:text-[#E8B875]"
                                        >
                                            Limpiar búsqueda
                                        </button>

                                    </div>

                                </td>

                            </tr>

                        @endif

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>
@endsection