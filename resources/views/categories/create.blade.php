@extends('layouts.app')

@section('title', 'Nueva Categoría')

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

        <h1 class="text-2xl font-semibold text-[#F3EAE0]">Nueva categoría</h1>
        <p class="mt-1 text-sm text-[#A99A8D]">
            Completá los datos para registrar una nueva categoría.
        </p>
    </div>

    <!-- Formulario -->
    <div x-data>
        <form
            x-ref="form"
            method="POST"
            action="{{ route('categories.store') }}"
            enctype="multipart/form-data"
            class="space-y-6 rounded-xl border border-[#393029] bg-[#2D2621] p-6 sm:p-8"
        >
            @csrf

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
                    value="{{ old('name') }}"
                    required
                    placeholder="Ej. Panadería, Pastelería..."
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
                    placeholder="Agregá una breve descripción de la categoría..."
                    class="w-full resize-y rounded-lg border border-[#493D33] bg-[#3A3029] px-4 py-3 text-sm text-[#F3EAE0] placeholder:text-[#8F8175] outline-none transition focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20"
                >{{ old('description') }}</textarea>

                @error('description')
                    <p class="text-xs text-[#E18B7E]">{{ $message }}</p>
                @enderror
            </div>

            <!-- Imagen -->
            <div class="space-y-2">
                <label for="image" class="block text-sm font-medium text-[#E8DCCF]">
                    Imagen
                </label>

                <div class="rounded-lg border border-dashed border-[#493D33] bg-[#211C19] p-5">
                    <input
                        id="image"
                        type="file"
                        name="image"
                        accept="image/*"
                        class="block w-full text-sm text-[#A99A8D] file:mr-4 file:rounded-lg file:border-0 file:bg-[#49352A] file:px-4 file:py-2 file:text-sm file:font-medium file:text-[#E8B875] hover:file:bg-[#594333]"
                    >

                    <p class="mt-3 text-xs text-[#8F8175]">
                        Seleccioná una imagen para identificar visualmente la categoría.
                    </p>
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
                        title: 'Confirmar creación',
                        message: '¿Deseás crear esta categoría?',
                        onConfirm: () => $refs.form.submit()
                    })"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#B96745] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#C97853]"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Crear categoría
                </button>

            </div>
        </form>
    </div>

</div>
@endsection