 @extends('layouts.app')

@section('title', 'Nueva compra')

@section('content')
<div class="max-w-5xl space-y-7 pb-24">

    {{-- HEADER --}}
    <div class="mt-6">
        <a href="{{ route('purchases.index') }}"
           class="inline-flex items-center gap-2 text-sm text-[#A99A8D] hover:text-[#D99A55] transition-colors mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            Volver a compras
        </a>

        <p class="text-sm text-[#D99A55] font-medium mb-1">Gestión de compras</p>
        <h1 class="text-2xl font-semibold text-[#F3EAE0]">Nueva compra</h1>
        <p class="text-sm text-[#A99A8D] mt-1">Registrar una nueva compra de insumos</p>
    </div>

    {{-- ERRORES --}}
    @if ($errors->any())
        <div
            id="alert-error"
            class="bg-[#3B211E] border border-[#7A3931] text-[#E9A097]
                   px-4 py-3 rounded-xl text-sm transition-opacity duration-500"
        >
            <p class="font-semibold mb-1">No se pudo registrar la compra</p>
            <ul class="space-y-1">
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>

        <script>
            setTimeout(() => {
                const alert = document.getElementById('alert-error');
                if (alert) {
                    alert.classList.add('opacity-0');
                    setTimeout(() => alert.remove(), 500);
                }
            }, 4000);
        </script>
    @endif

    {{-- FORMULARIO --}}
    <div x-data="{ items: [{}] }">

        <form
            x-ref="form"
            method="POST"
            action="{{ route('purchases.store') }}"
            class="space-y-6"
        >
            @csrf

            {{-- DATOS GENERALES --}}
            <section class="bg-[#2D2621] border border-[#393029] rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-[#393029]">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-[#49352A] flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#D99A55]"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-semibold text-[#F3EAE0]">Datos generales</h2>
                            <p class="text-xs text-[#A99A8D]">Información del proveedor y la compra</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- Proveedor --}}
                    <div>
                        <label class="block text-sm text-[#C4B5A6] mb-1.5">
                            Proveedor <span class="text-[#D77C70]">*</span>
                        </label>
                        <select
                            name="supplier_id"
                            required
                            class="w-full bg-[#3A3029] border border-[#493D33] rounded-lg px-3 py-2.5
                                   text-sm text-[#F3EAE0] focus:outline-none focus:border-[#D99A55] transition-colors"
                        >
                            <option value="">Seleccionar proveedor</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Fecha --}}
                    <div>
                        <label class="block text-sm text-[#C4B5A6] mb-1.5">
                            Fecha de compra <span class="text-[#D77C70]">*</span>
                        </label>
                        <input
                            type="date"
                            name="purchase_date"
                            required
                            value="{{ old('purchase_date', now()->toDateString()) }}"
                            class="w-full bg-[#3A3029] border border-[#493D33] rounded-lg px-3 py-2.5
                                   text-sm text-[#F3EAE0] focus:outline-none focus:border-[#D99A55] transition-colors"
                            style="color-scheme: dark;"
                        >
                    </div>

                    {{-- Notas --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm text-[#C4B5A6] mb-1.5">Notas</label>
                        <textarea
                            name="notes"
                            rows="3"
                            placeholder="Observaciones sobre la compra..."
                            class="w-full bg-[#3A3029] border border-[#493D33] rounded-lg px-3 py-2.5
                                   text-sm text-[#F3EAE0] placeholder:text-[#887A6F]
                                   focus:outline-none focus:border-[#D99A55] transition-colors resize-y"
                        >{{ old('notes') }}</textarea>
                    </div>
                </div>
            </section>

            {{-- INSUMOS --}}
            <section class="bg-[#2D2621] border border-[#393029] rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-[#393029] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-[#49352A] flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#D99A55]"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-semibold text-[#F3EAE0]">Insumos comprados</h2>
                            <p class="text-xs text-[#A99A8D]">Agregá los insumos, cantidades y precios</p>
                        </div>
                    </div>

                    <span class="text-xs text-[#A99A8D]">* Campos obligatorios</span>
                </div>

                <div class="p-6 space-y-4">

                    <div class="hidden md:grid grid-cols-12 gap-3 px-1">
                        <div class="col-span-6 text-xs font-medium text-[#A99A8D]">Insumo</div>
                        <div class="col-span-3 text-xs font-medium text-[#A99A8D]">Cantidad</div>
                        <div class="col-span-2 text-xs font-medium text-[#A99A8D]">Precio unitario</div>
                        <div class="col-span-1"></div>
                    </div>

                    <template x-for="(row, index) in items" :key="index">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end p-4
                                    rounded-xl bg-[#261F1B] border border-[#393029]">

                            {{-- Insumo --}}
                            <div class="md:col-span-6">
                                <label class="block md:hidden text-xs text-[#A99A8D] mb-1.5">Insumo</label>
                                <select
                                    x-model="row.input_id"
                                    @change="row.unit = $event.target.selectedOptions[0].dataset.unit"
                                    :name="`items[${index}][input_id]`"
                                    required
                                    class="w-full bg-[#3A3029] border border-[#493D33] rounded-lg px-3 py-2.5
                                           text-sm text-[#F3EAE0] focus:outline-none focus:border-[#D99A55] transition-colors"
                                >
                                    <option value="">Seleccionar insumo</option>
                                    @foreach($inputs as $input)
                                        <option value="{{ $input->id }}" data-unit="{{ $input->unit }}">
                                            {{ $input->name }} ({{ $input->unit }})
                                        </option>
                                    @endforeach
                                </select>

                                <input type="hidden" :name="`items[${index}][unit]`" x-model="row.unit">
                            </div>

                            {{-- Cantidad --}}
                            <div class="md:col-span-3">
                                <label class="block md:hidden text-xs text-[#A99A8D] mb-1.5">Cantidad</label>
                                <input
                                    type="number"
                                    step="0.001"
                                    min="0.001"
                                    required
                                    placeholder="Cantidad"
                                    :name="`items[${index}][quantity]`"
                                    class="w-full bg-[#3A3029] border border-[#493D33] rounded-lg px-3 py-2.5
                                           text-sm text-[#F3EAE0] placeholder:text-[#887A6F]
                                           focus:outline-none focus:border-[#D99A55] transition-colors"
                                >
                            </div>

                            {{-- Precio --}}
                            <div class="md:col-span-2">
                                <label class="block md:hidden text-xs text-[#A99A8D] mb-1.5">Precio unitario</label>
                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    required
                                    placeholder="Precio"
                                    :name="`items[${index}][unit_price]`"
                                    class="w-full bg-[#3A3029] border border-[#493D33] rounded-lg px-3 py-2.5
                                           text-sm text-[#F3EAE0] placeholder:text-[#887A6F]
                                           focus:outline-none focus:border-[#D99A55] transition-colors"
                                >
                            </div>

                            {{-- Eliminar --}}
                            <div class="md:col-span-1 flex justify-end">
                                <button
                                    type="button"
                                    @click="items.length > 1 && items.splice(index, 1)"
                                    :disabled="items.length === 1"
                                    class="w-10 h-10 inline-flex items-center justify-center rounded-lg
                                           text-[#D77C70] hover:bg-[#492A27] hover:text-[#E99B91]
                                           disabled:opacity-30 disabled:cursor-not-allowed transition-colors"
                                    title="Eliminar insumo"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6 7h12m-10 0V5h8v2m-9 0l1 14h8l1-14M10 11v6m4-6v6"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </template>

                    <button
                        type="button"
                        @click="items.push({})"
                        class="inline-flex items-center gap-2 text-sm font-medium text-[#D99A55]
                               hover:text-[#E8B875] transition-colors"
                    >
                        <span class="w-6 h-6 rounded-md bg-[#49352A] flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5"/>
                            </svg>
                        </span>
                        Agregar otro insumo
                    </button>
                </div>
            </section>

            {{-- ACCIONES --}}
            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3">
                <a
                    href="{{ route('purchases.index') }}"
                    class="inline-flex items-center justify-center px-5 py-2.5
                           border border-[#493D33] rounded-lg text-sm text-[#C4B5A6]
                           hover:bg-[#3A3029] hover:text-[#F3EAE0] transition-colors"
                >
                    Cancelar
                </a>

                <button
                    type="button"
                    @click="$store.modal.show({
                        title: 'Confirmar compra',
                        message: '¿Deseás registrar esta compra?',
                        onConfirm: () => $refs.form.submit()
                    })"
                    class="inline-flex items-center justify-center gap-2 bg-[#B96745] hover:bg-[#C97853]
                           text-[#FFF8F0] px-6 py-2.5 rounded-lg text-sm font-semibold transition-colors"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Guardar compra
                </button>
            </div>

        </form>
    </div>
</div>
@endsection