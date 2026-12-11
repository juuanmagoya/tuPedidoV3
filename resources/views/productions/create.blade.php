@extends('layouts.app')

@section('title', 'Nueva Producción')

@section('content')
<div class="mx-auto max-w-5xl space-y-8 pb-24">

    <!-- Errores -->
    @if ($errors->any())
        <div class="rounded-lg border border-[#704139] bg-[#30231F] px-4 py-3">
            <p class="mb-2 text-sm font-semibold text-[#E18B7E]">
                No se pudo registrar la producción.
            </p>
            <ul class="space-y-1 text-sm text-[#D99A8D]">
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Header -->
    <div class="mt-8">
        <a
            href="{{ route('productions.index') }}"
            class="mb-4 inline-flex items-center gap-2 text-sm text-[#A99A8D] transition hover:text-[#D99A55]"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Volver a producciones
        </a>

        <h1 class="text-2xl font-semibold text-[#F3EAE0]">Nueva producción</h1>
        <p class="mt-1 text-sm text-[#A99A8D]">
            Registrá los insumos utilizados y los productos obtenidos.
        </p>
    </div>

    <!-- Formulario -->
    <div x-data="{ inputs: [{}], products: [{}] }">
        <form
            x-ref="form"
            method="POST"
            action="{{ route('productions.store') }}"
            class="space-y-6"
        >
            @csrf

            <!-- Fecha -->
            <section class="rounded-xl border border-[#393029] bg-[#2D2621] p-6">
                <div class="mb-5 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#49352A] text-[#D99A55]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold text-[#F3EAE0]">Datos de producción</h2>
                        <p class="mt-0.5 text-xs text-[#A99A8D]">Fecha en la que se realizó la producción.</p>
                    </div>
                </div>

                <div class="max-w-sm space-y-1.5">
                    <label for="date" class="block text-sm text-[#C4B5A6]">
                        Fecha de producción
                        <span class="text-[#E18B7E]">*</span>
                    </label>

                    <input
                        id="date"
                        type="date"
                        name="date"
                        value="{{ old('date') }}"
                        required
                        class="w-full rounded-lg border border-[#493D33] bg-[#3A3029] px-4 py-2.5 text-sm text-[#F3EAE0] outline-none transition focus:border-[#D99A55]"
                        style="color-scheme: dark;"
                    >

                    @error('date')
                        <p class="text-xs text-[#E18B7E]">{{ $message }}</p>
                    @enderror
                </div>
            </section>

            <!-- Insumos consumidos -->
            <section class="overflow-hidden rounded-xl border border-[#393029] bg-[#2D2621]">

                <div class="flex flex-col gap-3 border-b border-[#393029] px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#49352A] text-[#D99A55]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M6 7V5h12v2m-12 0l1 13h10l1-13M10 11v5m4-5v5" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-semibold text-[#F3EAE0]">Insumos consumidos</h2>
                            <p class="mt-0.5 text-xs text-[#A99A8D]">Materias primas utilizadas en la elaboración.</p>
                        </div>
                    </div>

                    <span class="text-xs text-[#A99A8D]" x-text="`${inputs.length} ${inputs.length === 1 ? 'insumo' : 'insumos'}`"></span>
                </div>

                <div class="space-y-4 p-6">

                    <template x-for="(row, index) in inputs" :key="index">
                        <div class="grid grid-cols-1 items-end gap-3 rounded-lg border border-[#393029] bg-[#211C19] p-4 sm:grid-cols-12">

                            <div class="sm:col-span-7">
                                <label class="mb-1.5 block text-xs font-medium text-[#C4B5A6]">
                                    Insumo
                                </label>

                                <select
                                    :name="`inputs[${index}][inputs_id]`"
                                    required
                                    class="w-full rounded-lg border border-[#493D33] bg-[#3A3029] px-3 py-2.5 text-sm text-[#F3EAE0] outline-none transition focus:border-[#D99A55]"
                                >
                                    <option value="">Seleccionar insumo</option>
                                    @foreach($inputs as $input)
                                        <option value="{{ $input->id }}">
                                            {{ $input->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="sm:col-span-4">
                                <label class="mb-1.5 block text-xs font-medium text-[#C4B5A6]">
                                    Cantidad utilizada
                                </label>

                                <input
                                    type="number"
                                    step="0.001"
                                    min="0.001"
                                    required
                                    placeholder="Ej. 2.500"
                                    :name="`inputs[${index}][quantity]`"
                                    class="w-full rounded-lg border border-[#493D33] bg-[#3A3029] px-3 py-2.5 text-sm text-[#F3EAE0] placeholder:text-[#887A6F] outline-none transition focus:border-[#D99A55]"
                                >
                            </div>

                            <div class="flex justify-end sm:col-span-1">
                                <button
                                    type="button"
                                    @click="inputs.length > 1 && inputs.splice(index, 1)"
                                    :disabled="inputs.length === 1"
                                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#704139] text-[#E18B7E] transition hover:bg-[#492A27] disabled:cursor-not-allowed disabled:opacity-30"
                                    title="Eliminar insumo"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12m-10 0l1 14h6l1-14M10 7V4h4v3m-3 4v6m2-6v6" />
                                    </svg>
                                </button>
                            </div>

                        </div>
                    </template>

                    <button
                        type="button"
                        @click="inputs.push({})"
                        class="inline-flex items-center gap-2 text-sm font-medium text-[#D99A55] transition hover:text-[#E8B875]"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        Agregar otro insumo
                    </button>
                </div>
            </section>

            <!-- Productos generados -->
            <section class="overflow-hidden rounded-xl border border-[#393029] bg-[#2D2621]">

                <div class="flex flex-col gap-3 border-b border-[#393029] px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#49352A] text-[#D99A55]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9-5 9 5v8l-9 5-9-5V8z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 5 9-5M12 13v8M7.5 5.5l9 5" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-semibold text-[#F3EAE0]">Productos generados</h2>
                            <p class="mt-0.5 text-xs text-[#A99A8D]">Productos obtenidos en esta producción.</p>
                        </div>
                    </div>

                    <span class="text-xs text-[#A99A8D]" x-text="`${products.length} ${products.length === 1 ? 'producto' : 'productos'}`"></span>
                </div>

                <div class="space-y-4 p-6">

                    <template x-for="(row, index) in products" :key="index">
                        <div class="grid grid-cols-1 items-end gap-3 rounded-lg border border-[#393029] bg-[#211C19] p-4 sm:grid-cols-12">

                            <div class="sm:col-span-7">
                                <label class="mb-1.5 block text-xs font-medium text-[#C4B5A6]">
                                    Producto
                                </label>

                                <select
                                    :name="`products[${index}][product_id]`"
                                    required
                                    class="w-full rounded-lg border border-[#493D33] bg-[#3A3029] px-3 py-2.5 text-sm text-[#F3EAE0] outline-none transition focus:border-[#D99A55]"
                                >
                                    <option value="">Seleccionar producto</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}">
                                            {{ $product->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="sm:col-span-4">
                                <label class="mb-1.5 block text-xs font-medium text-[#C4B5A6]">
                                    Cantidad producida
                                </label>

                                <input
                                    type="number"
                                    step="0.001"
                                    min="0.001"
                                    required
                                    placeholder="Ej. 10"
                                    :name="`products[${index}][quantity]`"
                                    class="w-full rounded-lg border border-[#493D33] bg-[#3A3029] px-3 py-2.5 text-sm text-[#F3EAE0] placeholder:text-[#887A6F] outline-none transition focus:border-[#D99A55]"
                                >
                            </div>

                            <div class="flex justify-end sm:col-span-1">
                                <button
                                    type="button"
                                    @click="products.length > 1 && products.splice(index, 1)"
                                    :disabled="products.length === 1"
                                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#704139] text-[#E18B7E] transition hover:bg-[#492A27] disabled:cursor-not-allowed disabled:opacity-30"
                                    title="Eliminar producto"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12m-10 0l1 14h6l1-14M10 7V4h4v3m-3 4v6m2-6v6" />
                                    </svg>
                                </button>
                            </div>

                        </div>
                    </template>

                    <button
                        type="button"
                        @click="products.push({})"
                        class="inline-flex items-center gap-2 text-sm font-medium text-[#D99A55] transition hover:text-[#E8B875]"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        Agregar otro producto
                    </button>
                </div>
            </section>

            <!-- Acciones -->
            <div class="flex flex-col-reverse gap-3 border-t border-[#393029] pt-5 sm:flex-row sm:justify-end">

                <a
                    href="{{ route('productions.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-[#493D33] px-5 py-2.5 text-sm font-medium text-[#C4B5A6] transition hover:bg-[#3A3029] hover:text-[#F3EAE0]"
                >
                    Cancelar
                </a>

                <button
                    type="button"
                    @click="$store.modal.show({
                        title: 'Confirmar producción',
                        message: '¿Deseás registrar esta producción?',
                        onConfirm: () => $refs.form.submit()
                    })"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#B96745] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#C97853]"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    Registrar producción
                </button>

            </div>

        </form>
    </div>

</div>
@endsection