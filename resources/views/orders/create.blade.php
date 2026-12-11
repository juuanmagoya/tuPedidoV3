@extends('layouts.app')

@section('title', 'Nuevo pedido')

@section('content')
<div class="max-w-5xl space-y-8 pb-24">

    {{-- HEADER --}}
    <div class="mt-6">
        <a href="{{ route('orders.index') }}"
           class="inline-flex items-center gap-2 text-sm text-[#A99A8D] hover:text-[#E8B875] transition mb-5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 19l-7-7 7-7"/>
            </svg>
            Volver a pedidos
        </a>

        <p class="text-xs font-semibold uppercase tracking-wider text-[#D99A55]">
            Gestión comercial
        </p>
        <h1 class="text-2xl font-semibold text-[#F3EAE0] mt-1">
            Nuevo pedido
        </h1>
        <p class="text-sm text-[#A99A8D] mt-1">
            Completá los datos para registrar un nuevo pedido
        </p>
    </div>

    {{-- ERRORES --}}
    @if ($errors->any())
        <div class="bg-[#5A2925]/30 border border-[#7A3932] rounded-xl px-5 py-4 text-[#E18B7E]">
            <div class="flex items-center gap-2 font-semibold text-sm mb-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 9v4m0 4h.01M10.3 3.9 2.5 17a2 2 0 0 0 1.7 3h15.6a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/>
                </svg>
                Revisá los siguientes errores
            </div>
            <ul class="list-disc pl-7 text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ALPINE --}}
    <div
        x-data="{
            orderType: 'in_store',
            selectedCustomerId: '',
            customers: @js($customers->map(fn($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'address' => $c->address,
            ])),
            customerName: '',
            address: '',
            items: [{}],

            selectCustomer(id) {
                const customer = this.customers.find(c => c.id == id);

                if (customer) {
                    this.customerName = customer.name;
                    if (this.orderType === 'delivery') {
                        this.address = customer.address ?? '';
                    }
                } else {
                    this.customerName = '';
                    this.address = '';
                }
            }
        }"
    >

        <form
            x-ref="form"
            method="POST"
            action="{{ route('orders.store') }}"
            class="space-y-6"
        >
            @csrf

            {{-- CLIENTE --}}
            <section class="bg-[#2D2621] border border-[#393029] rounded-2xl overflow-hidden">

                <div class="px-6 py-5 border-b border-[#393029] flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#49352A] flex items-center justify-center">
                        <svg class="w-5 h-5 text-[#D99A55]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m7-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm9-1v6m3-3h-6"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-[#F3EAE0]">
                            Datos del cliente
                        </h2>
                        <p class="text-xs text-[#A99A8D] mt-0.5">
                            Seleccioná un cliente registrado o ingresá uno ocasional
                        </p>
                    </div>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- Cliente registrado --}}
                    <div>
                        <label for="customer_id" class="block text-sm font-medium text-[#C4B5A6] mb-2">
                            Cliente registrado
                        </label>
                        <select
                            id="customer_id"
                            name="customer_id"
                            x-model="selectedCustomerId"
                            @change="selectCustomer(selectedCustomerId)"
                            class="w-full bg-[#3A3029] border border-[#493D33] rounded-xl px-4 py-3 text-sm text-[#F3EAE0] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition"
                        >
                            <option value="">Cliente ocasional</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-[#8F8074] mt-2">
                            Podés registrar el pedido sin asociarlo a un cliente existente
                        </p>
                    </div>

                    {{-- Estado --}}
                    <input type="hidden" name="status" value="received">

                    {{-- Nombre --}}
                    <div>
                        <label for="customer_name" class="block text-sm font-medium text-[#C4B5A6] mb-2">
                            Nombre del cliente
                        </label>
                        <input
                            type="text"
                            id="customer_name"
                            name="customer_name"
                            x-model="customerName"
                            :disabled="selectedCustomerId !== ''"
                            required
                            placeholder="Ingresá el nombre del cliente"
                            class="w-full bg-[#3A3029] border border-[#493D33] rounded-xl px-4 py-3 text-sm text-[#F3EAE0] placeholder-[#8F8074] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                    </div>

                </div>
            </section>

            {{-- CONFIGURACIÓN DEL PEDIDO --}}
            <section class="bg-[#2D2621] border border-[#393029] rounded-2xl overflow-hidden">

                <div class="px-6 py-5 border-b border-[#393029] flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#49352A] flex items-center justify-center">
                        <svg class="w-5 h-5 text-[#D99A55]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M4 7h16M4 12h16M4 17h16"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-[#F3EAE0]">
                            Configuración del pedido
                        </h2>
                        <p class="text-xs text-[#A99A8D] mt-0.5">
                            Definí el tipo de entrega y el método de pago
                        </p>
                    </div>
                </div>

                <div class="p-6 space-y-5">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        {{-- Tipo --}}
                        <div>
                            <label for="order_type" class="block text-sm font-medium text-[#C4B5A6] mb-2">
                                Tipo de pedido
                            </label>
                            <select
                                id="order_type"
                                name="order_type"
                                x-model="orderType"
                                @change="selectCustomer(selectedCustomerId)"
                                class="w-full bg-[#3A3029] border border-[#493D33] rounded-xl px-4 py-3 text-sm text-[#F3EAE0] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition"
                            >
                                <option value="in_store">En local</option>
                                <option value="delivery">Delivery</option>
                            </select>
                        </div>

                        {{-- Pago --}}
                        <div>
                            <label for="payment_method" class="block text-sm font-medium text-[#C4B5A6] mb-2">
                                Método de pago
                            </label>
                            <select
                                id="payment_method"
                                name="payment_method"
                                class="w-full bg-[#3A3029] border border-[#493D33] rounded-xl px-4 py-3 text-sm text-[#F3EAE0] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition"
                            >
                                <option value="cash">Efectivo</option>
                                <option value="card">Tarjeta</option>
                                <option value="qr">QR</option>
                                <option value="other">Otro</option>
                            </select>
                        </div>

                    </div>

                    {{-- Dirección --}}
                    <div x-show="orderType === 'delivery'" x-transition>
                        <label for="address" class="block text-sm font-medium text-[#C4B5A6] mb-2">
                            Dirección de entrega
                        </label>
                        <input
                            type="text"
                            id="address"
                            name="address"
                            x-model="address"
                            placeholder="Ingresá la dirección del cliente"
                            class="w-full bg-[#3A3029] border border-[#493D33] rounded-xl px-4 py-3 text-sm text-[#F3EAE0] placeholder-[#8F8074] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition"
                        >
                    </div>

                    {{-- Notas --}}
                    <div>
                        <label for="notes" class="block text-sm font-medium text-[#C4B5A6] mb-2">
                            Notas
                            <span class="text-[#8F8074] font-normal">(opcional)</span>
                        </label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="3"
                            placeholder="Observaciones o indicaciones adicionales..."
                            class="w-full bg-[#3A3029] border border-[#493D33] rounded-xl px-4 py-3 text-sm text-[#F3EAE0] placeholder-[#8F8074] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition resize-y"
                        ></textarea>
                    </div>

                </div>
            </section>

            {{-- PRODUCTOS --}}
            <section class="bg-[#2D2621] border border-[#393029] rounded-2xl overflow-hidden">

                <div class="px-6 py-5 border-b border-[#393029] flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#49352A] flex items-center justify-center">
                            <svg class="w-5 h-5 text-[#D99A55]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 2-1.6L22 8H6"/>
                                <circle cx="10" cy="21" r="1"/>
                                <circle cx="18" cy="21" r="1"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-[#F3EAE0]">
                                Productos del pedido
                            </h2>
                            <p class="text-xs text-[#A99A8D] mt-0.5">
                                Agregá los productos y sus cantidades
                            </p>
                        </div>
                    </div>

                    <span class="text-xs text-[#A99A8D] bg-[#3A3029] border border-[#493D33] px-3 py-1.5 rounded-lg">
                        <span x-text="items.length"></span>
                        <span x-text="items.length === 1 ? ' producto' : ' productos'"></span>
                    </span>
                </div>

                <div class="p-6 space-y-4">

                    {{-- Encabezados --}}
                    <div class="hidden sm:grid grid-cols-12 gap-3 px-1">
                        <div class="col-span-6 text-xs font-medium uppercase tracking-wide text-[#A99A8D]">
                            Producto
                        </div>
                        <div class="col-span-3 text-xs font-medium uppercase tracking-wide text-[#A99A8D]">
                            Cantidad
                        </div>
                        <div class="col-span-2 text-xs font-medium uppercase tracking-wide text-[#A99A8D]">
                            Precio unitario
                        </div>
                        <div class="col-span-1"></div>
                    </div>

                    <template x-for="(row, index) in items" :key="index">
                        <div class="grid grid-cols-12 gap-3 items-end bg-[#211C19]/60 border border-[#393029] rounded-xl p-4">

                            {{-- Producto --}}
                            <div class="col-span-12 sm:col-span-6">
                                <label class="block sm:hidden text-xs text-[#A99A8D] mb-2">
                                    Producto
                                </label>
                                <select
                                    :name="`products[${index}][product_id]`"
                                    @change="
                                        const price = $event.target.selectedOptions[0].dataset.price;
                                        row.unit_price = price;
                                    "
                                    required
                                    class="w-full bg-[#3A3029] border border-[#493D33] rounded-xl px-3 py-2.5 text-sm text-[#F3EAE0] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition"
                                >
                                    <option value="">Seleccionar producto</option>
                                    @foreach($products as $product)
                                        <option
                                            value="{{ $product->id }}"
                                            data-price="{{ $product->price }}"
                                        >
                                            {{ $product->name }} — stock: {{ $product->stock }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Cantidad --}}
                            <div class="col-span-5 sm:col-span-3">
                                <label class="block sm:hidden text-xs text-[#A99A8D] mb-2">
                                    Cantidad
                                </label>
                                <input
                                    type="number"
                                    min="1"
                                    required
                                    placeholder="Cantidad"
                                    :name="`products[${index}][quantity]`"
                                    class="w-full bg-[#3A3029] border border-[#493D33] rounded-xl px-3 py-2.5 text-sm text-[#F3EAE0] placeholder-[#8F8074] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition"
                                >
                            </div>

                            {{-- Precio --}}
                            <div class="col-span-5 sm:col-span-2">
                                <label class="block sm:hidden text-xs text-[#A99A8D] mb-2">
                                    Precio unitario
                                </label>
                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    x-model="row.unit_price"
                                    required
                                    placeholder="Precio"
                                    :name="`products[${index}][unit_price]`"
                                    class="w-full bg-[#3A3029] border border-[#493D33] rounded-xl px-3 py-2.5 text-sm text-[#F3EAE0] placeholder-[#8F8074] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition"
                                >
                            </div>

                            {{-- Eliminar --}}
                            <div class="col-span-2 sm:col-span-1 flex justify-center">
                                <button
                                    type="button"
                                    @click="items.length > 1 && items.splice(index, 1)"
                                    :disabled="items.length <= 1"
                                    class="w-10 h-10 inline-flex items-center justify-center rounded-xl text-[#E18B7E] hover:bg-[#5A2925]/30 hover:text-[#F0A69B] disabled:opacity-30 disabled:cursor-not-allowed transition"
                                    title="Eliminar producto"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M6 7h12m-10 0 .7 12h6.6l.7-12M9 7V4h6v3m-4 4v5m2-5v5"/>
                                    </svg>
                                </button>
                            </div>

                        </div>
                    </template>

                    {{-- Agregar producto --}}
                    <button
                        type="button"
                        @click="items.push({})"
                        class="inline-flex items-center gap-2 text-sm font-medium text-[#D99A55] hover:text-[#E8B875] transition"
                    >
                        <span class="w-6 h-6 rounded-lg bg-[#49352A] flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 5v14m-7-7h14"/>
                            </svg>
                        </span>
                        Agregar otro producto
                    </button>

                </div>
            </section>

            {{-- ACCIONES --}}
            <div class="flex flex-wrap justify-end gap-3 pt-2">
                <a
                    href="{{ route('orders.index') }}"
                    class="inline-flex items-center justify-center px-5 py-2.5 border border-[#493D33] rounded-xl text-sm font-medium text-[#C4B5A6] hover:bg-[#3A3029] hover:text-[#F3EAE0] transition"
                >
                    Cancelar
                </a>

                <button
                    type="button"
                    @click="$store.modal.show({
                        title: 'Confirmar pedido',
                        message: '¿Deseás registrar este pedido?',
                        onConfirm: () => $refs.form.submit()
                    })"
                    class="inline-flex items-center justify-center gap-2 bg-[#D99A55] hover:bg-[#E8B875] text-[#211C19] px-6 py-2.5 rounded-xl text-sm font-semibold transition shadow-lg shadow-black/10"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="m5 12 4 4L19 6"/>
                    </svg>
                    Guardar pedido
                </button>
            </div>

        </form>
    </div>
</div>
@endsection