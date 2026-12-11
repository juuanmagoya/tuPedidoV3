@csrf

@php
    $isEdit = isset($input);

    $inputClasses = 'w-full rounded-lg border bg-[#3A3029] px-3.5 py-2.5 text-sm text-[#F3EAE0] outline-none transition placeholder:text-[#85766A] focus:ring-2';

    $inputErrorClasses = 'border-[#704139] focus:border-[#C97853] focus:ring-[#C97853]/20';
    $inputNormalClasses = 'border-[#493D33] focus:border-[#D99A55] focus:ring-[#D99A55]/20';
@endphp

<div class="space-y-8">

    <!-- INFORMACIÓN GENERAL -->
    <section class="space-y-5">

        <div class="flex items-start gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#49352A] text-[#D99A55]">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-5 w-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.8">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>

            <div>
                <h2 class="text-base font-semibold text-[#F3EAE0]">
                    Información general
                </h2>
                <p class="mt-1 text-sm text-[#A99A8D]">
                    Identificación y unidad de medida del insumo.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            <!-- NOMBRE -->
            <div class="sm:col-span-2">
                <label for="name" class="mb-2 block text-sm font-medium text-[#C4B5A6]">
                    Nombre del insumo
                    <span class="text-[#C97853]">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $input->name ?? '') }}"
                    class="{{ $inputClasses }} {{ $errors->has('name') ? $inputErrorClasses : $inputNormalClasses }}"
                    placeholder="Ej. Harina 000, azúcar, levadura..."
                >

                @error('name')
                    <p class="mt-1.5 flex items-center gap-1.5 text-sm text-[#E18B7E]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- UNIDAD -->
            <div>
                <label for="unit" class="mb-2 block text-sm font-medium text-[#C4B5A6]">
                    Unidad de medida
                    <span class="text-[#C97853]">*</span>
                </label>

                <input
                    type="text"
                    id="unit"
                    name="unit"
                    value="{{ old('unit', $input->unit ?? '') }}"
                    class="{{ $inputClasses }} {{ $errors->has('unit') ? $inputErrorClasses : $inputNormalClasses }}"
                    placeholder="Ej. kg, gr, lts"
                >

                @error('unit')
                    <p class="mt-1.5 text-sm text-[#E18B7E]">{{ $message }}</p>
                @enderror
            </div>

            <!-- ESTADO -->
            <div>
                <label for="is_active" class="mb-2 block text-sm font-medium text-[#C4B5A6]">
                    Estado del insumo
                </label>

                <select
                    id="is_active"
                    name="is_active"
                    class="w-full rounded-lg border border-[#493D33] bg-[#3A3029] px-3.5 py-2.5 text-sm text-[#F3EAE0] outline-none transition focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20"
                >
                    <option value="1" @selected(old('is_active', $input->is_active ?? 1) == 1)>
                        Activo
                    </option>
                    <option value="0" @selected(old('is_active', $input->is_active ?? 1) == 0)>
                        Inactivo
                    </option>
                </select>
            </div>

        </div>
    </section>

    <div class="border-t border-[#393029]"></div>

    <!-- INVENTARIO -->
    <section class="space-y-5">

        <div class="flex items-start gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#49352A] text-[#D99A55]">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-5 w-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.8">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M3 7l9-4 9 4v10l-9 4-9-4V7zm0 0l9 4m9-4l-9 4m0 0v10"/>
                </svg>
            </div>

            <div>
                <h2 class="text-base font-semibold text-[#F3EAE0]">
                    Inventario y costos
                </h2>
                <p class="mt-1 text-sm text-[#A99A8D]">
                    Cantidades disponibles, alertas de stock y precio de adquisición.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            <!-- STOCK -->
            <div>
                <label for="stock" class="mb-2 block text-sm font-medium text-[#C4B5A6]">
                    Stock actual
                </label>

                <div class="relative">
                    <input
                        type="number"
                        id="stock"
                        step="0.01"
                        name="stock"
                        value="{{ old('stock', $input->stock ?? 0) }}"
                        class="{{ $inputClasses }} {{ $errors->has('stock') ? $inputErrorClasses : $inputNormalClasses }}"
                        placeholder="0.00"
                    >

                    <span class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-xs text-[#85766A]">
                        {{ $input->unit ?? 'Unidad' }}
                    </span>
                </div>

                @error('stock')
                    <p class="mt-1.5 text-sm text-[#E18B7E]">{{ $message }}</p>
                @enderror
            </div>

            <!-- STOCK MÍNIMO -->
            <div>
                <label for="min_stock" class="mb-2 block text-sm font-medium text-[#C4B5A6]">
                    Stock mínimo
                </label>

                <div class="relative">
                    <input
                        type="number"
                        id="min_stock"
                        step="0.01"
                        name="min_stock"
                        value="{{ old('min_stock', $input->min_stock ?? '') }}"
                        class="{{ $inputClasses }} {{ $errors->has('min_stock') ? $inputErrorClasses : $inputNormalClasses }}"
                        placeholder="0.00"
                    >

                    <span class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-xs text-[#85766A]">
                        {{ $input->unit ?? 'Unidad' }}
                    </span>
                </div>

                @error('min_stock')
                    <p class="mt-1.5 text-sm text-[#E18B7E]">{{ $message }}</p>
                @enderror

                <p class="mt-1.5 text-xs text-[#85766A]">
                    Se utiliza para detectar insumos con bajo stock.
                </p>
            </div>

            <!-- PRECIO DE COSTO -->
            <div>
                <label for="cost_price" class="mb-2 block text-sm font-medium text-[#C4B5A6]">
                    Precio de costo
                </label>

                <div class="relative">
                    <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-[#A99A8D]">
                        $
                    </span>

                    <input
                        type="number"
                        id="cost_price"
                        step="0.01"
                        name="cost_price"
                        value="{{ old('cost_price', $input->cost_price ?? '') }}"
                        class="{{ $inputClasses }} {{ $errors->has('cost_price') ? $inputErrorClasses : $inputNormalClasses }} pl-8"
                        placeholder="0.00"
                    >
                </div>

                @error('cost_price')
                    <p class="mt-1.5 text-sm text-[#E18B7E]">{{ $message }}</p>
                @enderror
            </div>

        </div>
    </section>

    <div class="border-t border-[#393029]"></div>

    <!-- NOTAS -->
    <section class="space-y-4">

        <div class="flex items-start gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#49352A] text-[#D99A55]">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-5 w-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.8">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                </svg>
            </div>

            <div>
                <h2 class="text-base font-semibold text-[#F3EAE0]">
                    Información adicional
                </h2>
                <p class="mt-1 text-sm text-[#A99A8D]">
                    Agrega observaciones que ayuden a identificar o administrar el insumo.
                </p>
            </div>
        </div>

        <div>
            <label for="notes" class="mb-2 block text-sm font-medium text-[#C4B5A6]">
                Notas
                <span class="font-normal text-[#85766A]">(opcional)</span>
            </label>

            <textarea
                id="notes"
                name="notes"
                rows="3"
                class="w-full resize-y rounded-lg border border-[#493D33] bg-[#3A3029] px-3.5 py-2.5 text-sm text-[#F3EAE0] outline-none transition placeholder:text-[#85766A] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20"
                placeholder="Escribe alguna observación sobre este insumo..."
            >{{ old('notes', $input->notes ?? '') }}</textarea>

            @error('notes')
                <p class="mt-1.5 text-sm text-[#E18B7E]">{{ $message }}</p>
            @enderror
        </div>

    </section>

</div>

<!-- ACCIONES -->
<div class="flex flex-col-reverse gap-3 border-t border-[#393029] pt-6 sm:flex-row sm:items-center sm:justify-between">

    <a href="{{ route('inputs.index') }}"
       class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#493D33] px-5 py-2.5 text-sm font-medium text-[#C4B5A6] transition hover:bg-[#3A3029] hover:text-[#F3EAE0]">
        Cancelar
    </a>

    <button
        type="button"
        @click="$store.modal.show({
            title: '{{ $isEdit ? 'Confirmar actualización' : 'Confirmar creación' }}',
            message: '¿Deseás {{ $isEdit ? 'actualizar' : 'registrar' }} este insumo?',
            onConfirm: () => $refs.form.submit()
        })"
        class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#B96745] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#C97853]"
    >
        <svg xmlns="http://www.w3.org/2000/svg"
             class="h-4 w-4"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor"
             stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>

        {{ $isEdit ? 'Actualizar insumo' : 'Registrar insumo' }}
    </button>

</div>