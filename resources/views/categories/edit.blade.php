@extends('layouts.app')

@section('title', 'Editar Categoría')

@section('content')
<div class="mx-auto max-w-3xl space-y-8 pb-24">

    <!-- Header -->
    <div class="mt-8">
        <a
            href="{{ route('categories.index') }}"
            class="mb-4 inline-flex items-center gap-2 text-sm text-[#A99A8D] transition hover:text-[#D99A55]"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Volver a categorías
        </a>

        <h1 class="text-2xl font-semibold text-[#F3EAE0]">Editar categoría</h1>
        <p class="mt-1 text-sm text-[#A99A8D]">
            Actualizá la información de esta categoría.
        </p>
    </div>

    <!-- Formulario -->
    <div x-data>
        <form
            x-ref="editForm"
            method="POST"
            action="{{ route('categories.update', $category) }}"
            enctype="multipart/form-data"
            class="space-y-6 rounded-xl border border-[#393029] bg-[#2D2621] p-6 sm:p-8"
        >
            @csrf
            @method('PUT')

            <!-- Nombre -->
            <div class="space-y-2">
                <label for="name" class="block text-sm font-medium text-[#E8DCCF]">
                    Nombre
                    <span class="text-[#E18B7E]">*</span>
                </label>

                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', $category->name) }}"
                    required
                    placeholder="Nombre de la categoría"
                    class="w-full rounded-lg border border-[#493D33] bg-[#3A3029] px-4 py-3 text-sm text-[#F3EAE0] placeholder:text-[#8F8175] outline-none transition focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20"
                >

                @error('name')
                    <p class="text-xs text-[#E18B7E]">{{ $message }}</p>
                @enderror
            </div>

            <!-- Descripción -->
            <div class="space-y-2">
                <label for="description" class="block text-sm font-medium text-[#E8DCCF]">
                    Descripción
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="Descripción de la categoría..."
                    class="w-full resize-y rounded-lg border border-[#493D33] bg-[#3A3029] px-4 py-3 text-sm text-[#F3EAE0] placeholder:text-[#8F8175] outline-none transition focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20"
                >{{ old('description', $category->description) }}</textarea>

                @error('description')
                    <p class="text-xs text-[#E18B7E]">{{ $message }}</p>
                @enderror
            </div>

            <!-- Imagen -->
            <div class="space-y-3">
                <label for="image" class="block text-sm font-medium text-[#E8DCCF]">
                    Imagen
                </label>

                @if($category->image)
                    <div class="flex items-center gap-4 rounded-lg border border-[#393029] bg-[#211C19] p-4">
                        <img
                            src="{{ asset('storage/'.$category->image) }}"
                            alt="Imagen actual de {{ $category->name }}"
                            class="h-20 w-20 rounded-lg border border-[#493D33] object-cover"
                        >

                        <div>
                            <p class="text-sm font-medium text-[#F3EAE0]">
                                Imagen actual
                            </p>
                            <p class="mt-1 text-xs text-[#A99A8D]">
                                Seleccioná otra imagen si querés reemplazarla.
                            </p>
                        </div>
                    </div>
                @else
                    <div class="rounded-lg border border-dashed border-[#493D33] bg-[#211C19] p-4">
                        <p class="text-sm text-[#A99A8D]">
                            Esta categoría todavía no tiene una imagen.
                        </p>
                    </div>
                @endif

                <div class="rounded-lg border border-dashed border-[#493D33] bg-[#211C19] p-5">
                    <input
                        id="image"
                        type="file"
                        name="image"
                        accept="image/*"
                        class="block w-full text-sm text-[#A99A8D] file:mr-4 file:rounded-lg file:border-0 file:bg-[#49352A] file:px-4 file:py-2 file:text-sm file:font-medium file:text-[#E8B875] hover:file:bg-[#594333]"
                    >
                </div>

                @error('image')
                    <p class="text-xs text-[#E18B7E]">{{ $message }}</p>
                @enderror
            </div>

            <!-- Acciones -->
            <div class="flex flex-col-reverse gap-3 border-t border-[#393029] pt-6 sm:flex-row sm:justify-end">

                <a
                    href="{{ route('categories.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-[#493D33] px-5 py-2.5 text-sm font-medium text-[#C4B5A6] transition hover:bg-[#3A3029] hover:text-[#F3EAE0]"
                >
                    Cancelar
                </a>

                <button
                    type="button"
                    @click="$store.modal.show({
                        title: 'Confirmar actualización',
                        message: '¿Deseás actualizar esta categoría?',
                        onConfirm: () => $refs.editForm.submit()
                    })"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#B96745] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#C97853]"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 3.487a2.25 2.25 0 013.182 3.182L7.125 19.588 3 21l1.412-4.125L16.862 3.487z" />
                    </svg>
                    Actualizar categoría
                </button>

            </div>
        </form>
    </div>

</div>
@endsection