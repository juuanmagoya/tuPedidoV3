@extends('layouts.app')

@section('title', 'Categorías')

@section('content')
<div class="space-y-8 pb-24">

    <!-- Header -->
    <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-[#F3EAE0]">Categorías</h1>
            <p class="mt-1 text-sm text-[#A99A8D]">
                Gestioná las categorías de tus productos.
            </p>
        </div>

        <a
            href="{{ route('categories.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#B96745] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#C97853]"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Nueva categoría
        </a>
    </div>

    <!-- Tabla -->
    <div class="overflow-hidden rounded-xl border border-[#393029] bg-[#2D2621]">

        <div class="border-b border-[#393029] px-5 py-4">
            <h2 class="text-sm font-semibold text-[#F3EAE0]">Listado de categorías</h2>
            <p class="mt-1 text-xs text-[#A99A8D]">
                Categorías registradas en el sistema.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-sm">

                <thead class="bg-[#211C19] text-xs uppercase tracking-wide text-[#A99A8D]">
                    <tr>
                        <th class="px-6 py-4 text-left font-medium">Imagen</th>
                        <th class="px-6 py-4 text-left font-medium">Nombre</th>
                        <th class="px-6 py-4 text-left font-medium">Descripción</th>
                        <th class="px-6 py-4 text-right font-medium">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#393029]">

                    @forelse($categories as $category)
                        <tr class="transition hover:bg-[#352D27]">

                            <!-- Imagen -->
                            <td class="px-6 py-4">
                                @if($category->image)
                                    <img
                                        src="{{ asset('storage/'.$category->image) }}"
                                        alt="Imagen de {{ $category->name }}"
                                        class="h-12 w-12 rounded-lg border border-[#493D33] object-cover"
                                    >
                                @else
                                    <div class="flex h-12 w-12 items-center justify-center rounded-lg border border-[#493D33] bg-[#3A3029] text-[#A99A8D]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5A2.5 2.5 0 015.5 5h13A2.5 2.5 0 0121 7.5v9a2.5 2.5 0 01-2.5 2.5h-13A2.5 2.5 0 013 16.5v-9z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M3.5 16l5-5 3.5 3.5 2.5-2.5 6 6" />
                                        </svg>
                                    </div>
                                @endif
                            </td>

                            <!-- Nombre -->
                            <td class="px-6 py-4">
                                <span class="font-medium text-[#F3EAE0]">
                                    {{ $category->name }}
                                </span>
                            </td>

                            <!-- Descripción -->
                            <td class="max-w-md px-6 py-4 text-[#A99A8D]">
                                {{ Str::limit($category->description ?? 'Sin descripción', 70) }}
                            </td>

                            <!-- Acciones -->
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-4">

                                    <a
                                        href="{{ route('categories.edit', $category) }}"
                                        class="inline-flex items-center gap-1.5 text-sm text-[#D99A55] transition hover:text-[#E8B875]"
                                        title="Editar categoría"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 3.487a2.25 2.25 0 013.182 3.182L7.125 19.588 3 21l1.412-4.125L16.862 3.487z" />
                                        </svg>
                                        Editar
                                    </a>

                                    <div x-data>
                                        <form
                                            x-ref="deleteForm"
                                            action="{{ route('categories.destroy', $category) }}"
                                            method="POST"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="button"
                                                @click="$store.modal.show({
                                                    title: 'Eliminar categoría',
                                                    message: '¿Estás seguro de eliminar esta categoría? Esta acción no se puede deshacer.',
                                                    onConfirm: () => $refs.deleteForm.submit()
                                                })"
                                                class="inline-flex items-center gap-1.5 text-sm text-[#E18B7E] transition hover:text-[#F0A69B]"
                                                title="Eliminar categoría"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0H7m2-3h6a1 1 0 011 1v1H8V5a1 1 0 011-1z" />
                                                </svg>
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>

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
                                        No hay categorías registradas
                                    </p>
                                    <p class="mt-1 text-xs text-[#A99A8D]">
                                        Cuando crees una categoría, aparecerá en este listado.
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