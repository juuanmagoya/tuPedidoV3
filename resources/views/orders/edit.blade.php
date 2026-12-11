@extends('layouts.app')

@section('title', 'Editar pedido')

@section('content')
<div class="max-w-6xl space-y-8">

    {{-- ERRORES --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 px-5 py-4">
            <div class="flex items-start gap-3">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-red-300">No se pudieron guardar los cambios</p>
                    <ul class="mt-2 space-y-1 text-sm text-red-200/90">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- HEADER --}}
    <div>
        <a
            href="{{ route('orders.index') }}"
            class="mb-4 inline-flex items-center gap-2 text-sm text-[#A99A8D] transition hover:text-[#E8B875]"
        >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Volver a pedidos
        </a>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-medium text-[#D99A55]">Gestión comercial</p>
                <h1 class="mt-1 text-3xl font-bold text-[#F3EAE0]">
                    Editar pedido <span class="text-[#D99A55]">#{{ $order->id }}</span>
                </h1>
                <p class="mt-2 text-sm text-[#A99A8D]">
                    Modificá la información y los productos del pedido.
                </p>
            </div>
        </div>
    </div>

    {{-- FORMULARIO --}}
    <div x-data="orderEdit()" x-init="init()">

        <form
            x-ref="form"
            method="POST"
            action="{{ route('orders.update', $order) }}"
            class="space-y-6"
        >
            @csrf
            @method('PUT')

            <input type="hidden" name="status" value="{{ $order->status }}">

            {{-- CLIENTE --}}
            <section class="overflow-hidden rounded-2xl border border-[#393029] bg-[#2D2621] shadow-lg">
                <div class="flex items-center gap-3 border-b border-[#393029] px-6 py-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#49352A] text-[#D99A55]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-10a4 4 0 100-8 4 4 0 000 8zM12 7a4 4 0 11-8 0 4 4 0 018 0zm8 7a4 4 0 014 4v3"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="font-semibold text-[#F3EAE0]">Datos del cliente</h2>
                        <p class="text-sm text-[#A99A8D]">Información de la persona que realizó el pedido.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#E8DCCF]">
                            Cliente registrado
                        </label>

                        <select
                            name="customer_id"
                            x-model="selectedCustomerId"
                            @change="onCustomerChange()"
                            class="w-full rounded-xl border border-[#493D33] bg-[#3A3029] px-4 py-3 text-sm text-[#F3EAE0] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition"
                        >
                            <option value="">Cliente ocasional</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#E8DCCF]">
                            Nombre del cliente
                        </label>

                        <input
                            type="text"
                            x-model="customerName"
                            :disabled="selectedCustomerId"
                            class="w-full rounded-xl border border-[#493D33] bg-[#3A3029] px-4 py-3 text-sm text-[#F3EAE0] placeholder-[#8F8074] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition disabled:cursor-not-allowed disabled:opacity-60"
                        >

                        <input type="hidden" name="customer_name" :value="customerName">
                    </div>
                </div>
            </section>

            {{-- CONFIGURACIÓN DEL PEDIDO --}}
            <section class="overflow-hidden rounded-2xl border border-[#393029] bg-[#2D2621] shadow-lg">
                <div class="flex items-center gap-3 border-b border-[#393029] px-6 py-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#49352A] text-[#D99A55]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="font-semibold text-[#F3EAE0]">Configuración del pedido</h2>
                        <p class="text-sm text-[#A99A8D]">Tipo de entrega y método de pago.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#E8DCCF]">
                            Tipo de pedido
                        </label>

                        <select
                            name="order_type"
                            x-model="orderType"
                            @change="onOrderTypeChange()"
                            class="w-full rounded-xl border border-[#493D33] bg-[#3A3029] px-4 py-3 text-sm text-[#F3EAE0] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition"
                        >
                            <option value="in_store">En local</option>
                            <option value="delivery">Delivery</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#E8DCCF]">
                            Método de pago
                        </label>

                        <select
                            name="payment_method"
                            class="w-full rounded-xl border border-[#493D33] bg-[#3A3029] px-4 py-3 text-sm text-[#F3EAE0] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition"
                        >
                            <option value="cash" @selected($order->payment_method === 'cash')>Efectivo</option>
                            <option value="card" @selected($order->payment_method === 'card')>Tarjeta</option>
                            <option value="qr" @selected($order->payment_method === 'qr')>QR</option>
                            <option value="other" @selected($order->payment_method === 'other')>Otro</option>
                        </select>
                    </div>

                    <div x-show="orderType === 'delivery'" x-transition class="md:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-[#E8DCCF]">
                            Dirección de entrega
                        </label>

                        <input
                            type="text"
                            name="address"
                            x-model="address"
                            class="w-full rounded-xl border border-[#493D33] bg-[#3A3029] px-4 py-3 text-sm text-[#F3EAE0] placeholder-[#8F8074] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition"
                        >
                    </div>
                </div>
            </section>

            {{-- PRODUCTOS --}}
            <section class="overflow-hidden rounded-2xl border border-[#393029] bg-[#2D2621] shadow-lg">
                <div class="flex flex-col gap-3 border-b border-[#393029] px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#49352A] text-[#D99A55]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l2.4 12.4a2 2 0 002 1.6h8.8a2 2 0 002-1.6L22 8H6"/>
                                <circle cx="10" cy="21" r="1"/>
                                <circle cx="18" cy="21" r="1"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-semibold text-[#F3EAE0]">Productos</h2>
                            <p class="text-sm text-[#A99A8D]">Administrá los productos incluidos en el pedido.</p>
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="addItem()"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#49352A] px-4 py-2.5 text-sm font-semibold text-[#E8B875] transition hover:bg-[#59402F]"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Agregar producto
                    </button>
                </div>

                <div class="space-y-4 p-6">
                    <div class="hidden grid-cols-12 gap-3 px-3 text-xs font-semibold uppercase tracking-wide text-[#8F8074] md:grid">
                        <div class="col-span-6">Producto</div>
                        <div class="col-span-3">Cantidad</div>
                        <div class="col-span-2">Precio unitario</div>
                        <div class="col-span-1"></div>
                    </div>

                    <template x-for="(row, index) in items" :key="index">
                        <div class="grid grid-cols-1 items-end gap-3 rounded-xl border border-[#493D33] bg-[#332B25] p-4 md:grid-cols-12 md:border-0 md:bg-transparent md:p-0">

                            <div class="md:col-span-6">
                                <label class="mb-2 block text-xs font-medium text-[#A99A8D] md:hidden">
                                    Producto
                                </label>

                                <select
                                    :name="`products[${index}][product_id]`"
                                    x-model="row.product_id"
                                    @change="setPrice(row, $event)"
                                    required
                                    class="w-full rounded-xl border border-[#493D33] bg-[#3A3029] px-3 py-3 text-sm text-[#F3EAE0] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition"
                                >
                                    <option value="">Seleccionar producto</option>
                                    @foreach($products as $product)
                                        <option
                                            value="{{ $product->id }}"
                                            data-price="{{ $product->price }}"
                                        >
                                            {{ $product->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="md:col-span-3">
                                <label class="mb-2 block text-xs font-medium text-[#A99A8D] md:hidden">
                                    Cantidad
                                </label>

                                <input
                                    type="number"
                                    min="1"
                                    x-model.number="row.quantity"
                                    :name="`products[${index}][quantity]`"
                                    required
                                    class="w-full rounded-xl border border-[#493D33] bg-[#3A3029] px-3 py-3 text-sm text-[#F3EAE0] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition"
                                >
                            </div>

                            <div class="md:col-span-2">
                                <label class="mb-2 block text-xs font-medium text-[#A99A8D] md:hidden">
                                    Precio unitario
                                </label>

                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    x-model.number="row.unit_price"
                                    :name="`products[${index}][unit_price]`"
                                    required
                                    class="w-full rounded-xl border border-[#493D33] bg-[#3A3029] px-3 py-3 text-sm text-[#F3EAE0] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition"
                                >
                            </div>

                            <div class="flex justify-end md:col-span-1 md:justify-center">
                                <button
                                    type="button"
                                    @click="items.length > 1 && items.splice(index, 1)"
                                    class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-red-400 transition hover:bg-red-500/10 hover:text-red-300"
                                    title="Quitar producto"
                                >
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3M4 7h16"/>
                                    </svg>
                                    <span class="md:hidden">Quitar producto</span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </section>

            {{-- ACCIONES --}}
            <div class="flex flex-col-reverse gap-3 border-t border-[#393029] pt-5 sm:flex-row sm:justify-end">
                <a
                    href="{{ route('orders.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-[#493D33] px-5 py-3 text-sm font-semibold text-[#C4B5A6] transition hover:bg-[#2D2621] hover:text-[#F3EAE0]"
                >
                    Cancelar
                </a>

                <button
                    type="button"
                    @click="showConfirmModal = true"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#B96745] px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-black/10 transition hover:bg-[#C97853]"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Guardar cambios
                </button>
            </div>
        </form>

        {{-- MODAL --}}
        <div
            x-show="showConfirmModal"
            x-transition.opacity
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
        >
            <div
                class="absolute inset-0 bg-black/70"
                @click="showConfirmModal = false"
            ></div>

            <div
                class="relative w-full max-w-md rounded-2xl border border-[#493D33] bg-[#2D2621] p-6 shadow-2xl"
                @click.outside="showConfirmModal = false"
            >
                <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-[#49352A] text-[#D99A55]">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5-2v6a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>

                <h2 class="text-lg font-semibold text-[#F3EAE0]">
                    Confirmar actualización
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-[#A99A8D]">
                    ¿Estás seguro de que querés guardar los cambios del pedido?
                </p>

                <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <button
                        type="button"
                        @click="showConfirmModal = false"
                        class="rounded-xl border border-[#493D33] px-4 py-2.5 text-sm font-semibold text-[#C4B5A6] transition hover:bg-[#3A3029]"
                    >
                        Cancelar
                    </button>

                    <button
                        type="button"
                        @click="$refs.form.submit()"
                        class="rounded-xl bg-[#B96745] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#C97853]"
                    >
                        Sí, actualizar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ALPINE SCRIPT --}}
<script>
function orderEdit() {
    return {
        showConfirmModal: false,
        orderType: @js($order->order_type),
        selectedCustomerId: @js($order->customer_id),
        customerName: @js($order->customer_name ?? ''),
        address: @js($order->address ?? ''),

        customers: @js($customers->map(fn ($c) => [
            'id' => $c->id,
            'name' => $c->name,
            'address' => $c->address,
        ])),

        items: @js(
            $order->products->count()
                ? $order->products->map(fn ($i) => [
                    'product_id' => $i->product_id,
                    'quantity' => $i->quantity,
                    'unit_price' => $i->unit_price,
                ])
                : [[
                    'product_id' => '',
                    'quantity' => 1,
                    'unit_price' => 0,
                ]]
        ),

        init() {
            this.onCustomerChange();
        },

        onCustomerChange() {
            const customer = this.customers.find(c => c.id == this.selectedCustomerId);
            if (customer) {
                this.customerName = customer.name;
                if (this.orderType === 'delivery') {
                    this.address = customer.address ?? '';
                }
            }
        },

        onOrderTypeChange() {
            if (this.orderType === 'delivery') {
                this.onCustomerChange();
            }
        },

        addItem() {
            this.items.push({
                product_id: '',
                quantity: 1,
                unit_price: 0,
            });
        },

        setPrice(row, event) {
            const price = event.target.selectedOptions[0]?.dataset.price;
            if (price !== undefined) {
                row.unit_price = parseFloat(price);
            }
        }
    }
}
</script>
@endsection