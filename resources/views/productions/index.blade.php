@extends('layouts.app')

@section('title', 'Producciones')

@section('content')
<div class="space-y-8 pb-24">

    <!-- Errores -->
    @if ($errors->any())
        <div class="rounded-lg border border-[#704139] bg-[#30231F] px-4 py-3 text-sm text-[#E18B7E]">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Header -->
    <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-[#F3EAE0]">Producciones</h1>
            <p class="mt-1 text-sm text-[#A99A8D]">
                Registro y seguimiento de las producciones realizadas.
            </p>
        </div>

        <a
            href="{{ route('productions.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#B96745] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#C97853]"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Nueva producción
        </a>
    </div>

    <!-- Filtros -->
    <form method="GET" action="{{ route('productions.index') }}" class="rounded-xl border border-[#393029] bg-[#2D2621] p-5">
        <div class="mb-4">
            <h2 class="text-sm font-semibold text-[#F3EAE0]">Filtros de búsqueda</h2>
            <p class="mt-1 text-xs text-[#A99A8D]">
                Filtrá las producciones por estado y período.
            </p>
        </div>

        <div class="grid grid-cols-1 items-end gap-4 sm:grid-cols-2 lg:grid-cols-4">

            <!-- Estado -->
            <div class="space-y-1.5">
                <label for="status" class="block text-sm text-[#C4B5A6]">
                    Estado
                </label>

                <select
                    id="status"
                    name="status"
                    class="w-full rounded-lg border border-[#493D33] bg-[#3A3029] px-3 py-2.5 text-sm text-[#F3EAE0] outline-none transition focus:border-[#D99A55]"
                >
                    <option value="">Todos los estados</option>
                    <option value="draft" @selected(request('status') === 'draft')>Borrador</option>
                    <option value="confirmed" @selected(request('status') === 'confirmed')>Confirmada</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelada</option>
                </select>
            </div>

            <!-- Desde -->
            <div class="space-y-1.5">
                <label for="from" class="block text-sm text-[#C4B5A6]">
                    Desde
                </label>

                <input
                    id="from"
                    type="date"
                    name="from"
                    value="{{ request('from') }}"
                    class="w-full rounded-lg border border-[#493D33] bg-[#3A3029] px-3 py-2.5 text-sm text-[#F3EAE0] outline-none transition focus:border-[#D99A55]"
                    style="color-scheme: dark;"
                >
            </div>

            <!-- Hasta -->
            <div class="space-y-1.5">
                <label for="to" class="block text-sm text-[#C4B5A6]">
                    Hasta
                </label>

                <input
                    id="to"
                    type="date"
                    name="to"
                    value="{{ request('to') }}"
                    class="w-full rounded-lg border border-[#493D33] bg-[#3A3029] px-3 py-2.5 text-sm text-[#F3EAE0] outline-none transition focus:border-[#D99A55]"
                    style="color-scheme: dark;"
                >
            </div>

            <!-- Acciones -->
            <div class="flex gap-2">
                <button
                    type="submit"
                    class="inline-flex flex-1 items-center justify-center gap-2 rounded-lg bg-[#B96745] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#C97853]"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18l-7 8v6l-4 2v-8L3 4z" />
                    </svg>
                    Filtrar
                </button>

                <a
                    href="{{ route('productions.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-[#493D33] px-4 py-2.5 text-sm font-medium text-[#C4B5A6] transition hover:bg-[#3A3029] hover:text-[#F3EAE0]"
                >
                    Limpiar
                </a>
            </div>

        </div>
    </form>

    <!-- Listado -->
    <div class="overflow-hidden rounded-xl border border-[#393029] bg-[#2D2621]">

        <div class="border-b border-[#393029] px-5 py-4">
            <h2 class="text-sm font-semibold text-[#F3EAE0]">Historial de producciones</h2>
            <p class="mt-1 text-xs text-[#A99A8D]">
                Consultá y administrá las producciones registradas.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-sm">

                <thead class="bg-[#211C19] text-xs uppercase tracking-wide text-[#A99A8D]">
                    <tr>
                        <th class="px-6 py-4 text-left font-medium">Código</th>
                        <th class="px-6 py-4 text-left font-medium">Fecha</th>
                        <th class="px-6 py-4 text-left font-medium">Estado</th>
                        <th class="px-6 py-4 text-right font-medium">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#393029]">

                    @forelse($productions as $production)
                        <tr class="transition hover:bg-[#352D27]">

                            <!-- Código -->
                            <td class="px-6 py-4">
                                <span class="font-semibold text-[#D99A55]">
                                    {{ $production->code }}
                                </span>
                            </td>

                            <!-- Fecha -->
                            <td class="px-6 py-4 text-[#C4B5A6]">
                                {{ $production->production_date }}
                            </td>

                            <!-- Estado -->
                            <td class="px-6 py-4">
                                <form
                                    method="POST"
                                    action="{{ route('productions.change-status', $production) }}"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <select
                                        name="status"
                                        onchange="this.form.submit()"
                                        @disabled($production->status === 'cancelled')
                                        @class([
                                            'min-w-36 rounded-lg border px-3 py-2 text-xs font-medium outline-none transition',
                                            'border-[#8A6333] bg-[#49352A] text-[#E8B875] focus:border-[#D99A55]' => $production->status === 'draft',
                                            'border-[#536548] bg-[#303B2C] text-[#A9C18F] focus:border-[#91A978]' => $production->status === 'confirmed',
                                            'border-[#704139] bg-[#492A27] text-[#E18B7E] cursor-not-allowed opacity-80' => $production->status === 'cancelled',
                                        ])
                                    >
                                        @if($production->status === 'draft')
                                            <option value="draft" selected class="bg-[#211C19]">Borrador</option>
                                            <option value="confirmed" class="bg-[#211C19]">Confirmada</option>
                                            <option value="cancelled" class="bg-[#211C19]">Cancelada</option>
                                        @elseif($production->status === 'confirmed')
                                            <option value="confirmed" selected class="bg-[#211C19]">Confirmada</option>
                                            <option value="cancelled" class="bg-[#211C19]">Cancelada</option>
                                        @else
                                            <option value="cancelled" selected class="bg-[#211C19]">Cancelada</option>
                                        @endif
                                    </select>
                                </form>
                            </td>

                            <!-- Acciones -->
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-4">

                                    @if($production->status !== 'cancelled')
                                        <a
                                            href="{{ route('productions.edit', $production->id) }}"
                                            class="inline-flex items-center gap-1.5 text-sm text-[#D99A55] transition hover:text-[#E8B875]"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 3.487a2.25 2.25 0 013.182 3.182L7.125 19.588 3 21l1.412-4.125L16.862 3.487z" />
                                            </svg>
                                            Editar
                                        </a>
                                    @endif

                                    <a
                                        href="{{ route('productions.show', $production->id) }}"
                                        class="inline-flex items-center gap-1.5 text-sm text-[#C4B5A6] transition hover:text-[#F3EAE0]"
                                    >
                                        Ver detalle
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-14 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[#3A3029] text-[#A99A8D]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6.75A2.75 2.75 0 016.75 4h10.5A2.75 2.75 0 0120 6.75v10.5A2.75 2.75 0 0117.25 20H6.75A2.75 2.75 0 014 17.25V6.75z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 9h8M8 13h5" />
                                        </svg>
                                    </div>
                                    <p class="text-sm font-medium text-[#F3EAE0]">
                                        No hay producciones registradas
                                    </p>
                                    <p class="mt-1 text-xs text-[#A99A8D]">
                                        Las producciones que registres aparecerán en este listado.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection