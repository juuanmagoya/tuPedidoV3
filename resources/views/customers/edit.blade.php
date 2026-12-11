```blade
@extends('layouts.app')

@section('title', 'Editar Cliente')

@section('content')
<div class="max-w-3xl space-y-8">

    {{-- Encabezado --}}
    <div>
        <div class="flex items-center gap-2 text-sm text-[#A99A8D] mb-2">
            <a href="{{ route('customers.index') }}" class="hover:text-[#E8B875] transition">
                Clientes
            </a>
            <span>/</span>
            <span class="text-[#D99A55]">Editar cliente</span>
        </div>

        <h1 class="text-2xl font-semibold text-[#F3EAE0]">
            Actualizar cliente
        </h1>

        <p class="text-sm text-[#A99A8D] mt-1">
            Modificá la información del cliente seleccionado.
        </p>
    </div>

    <div x-data>
        <form
            x-ref="form"
            method="POST"
            action="{{ route('customers.update', $customer->id) }}"
            class="bg-[#2D2621] border border-[#393029] rounded-2xl shadow-xl overflow-hidden"
        >
            @csrf
            @method('PUT')

            {{-- Contenido del formulario --}}
            <div class="p-6 sm:p-8 space-y-6">

                <div class="flex items-center gap-3 pb-4 border-b border-[#493D33]">
                    <div class="w-10 h-10 rounded-xl bg-[#49352A] flex items-center justify-center">
                        <svg class="w-5 h-5 text-[#D99A55]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-13a4 4 0 11-8 0 4 4 0 018 0zm2 13v-2a4 4 0 00-3-3.87M18 4.13a4 4 0 010 7.75"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-base font-semibold text-[#F3EAE0]">
                            Información del cliente
                        </h2>
                        <p class="text-xs text-[#A99A8D] mt-0.5">
                            Actualizá los datos de contacto y la información adicional.
                        </p>
                    </div>
                </div>

                {{-- Nombre --}}
                <div>
                    <label for="name" class="block text-sm font-medium text-[#E8DCCF] mb-2">
                        Nombre <span class="text-[#D99A55]">*</span>
                    </label>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name', $customer->name) }}"
                        required
                        placeholder="Ingresá el nombre del cliente"
                        class="w-full bg-[#3A3029] border border-[#493D33] rounded-xl px-4 py-3 text-sm text-[#F3EAE0] placeholder-[#8F8074] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition @error('name') border-red-500 @enderror"
                    >

                    @error('name')
                        <p class="text-xs text-red-400 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email y teléfono --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    <div>
                        <label for="email" class="block text-sm font-medium text-[#E8DCCF] mb-2">
                            Email
                        </label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email', $customer->email) }}"
                            placeholder="cliente@ejemplo.com"
                            class="w-full bg-[#3A3029] border border-[#493D33] rounded-xl px-4 py-3 text-sm text-[#F3EAE0] placeholder-[#8F8074] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition @error('email') border-red-500 @enderror"
                        >

                        @error('email')
                            <p class="text-xs text-red-400 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-[#E8DCCF] mb-2">
                            Teléfono
                        </label>

                        <input
                            id="phone"
                            type="text"
                            name="phone"
                            value="{{ old('phone', $customer->phone) }}"
                            placeholder="Ej. 3777 123456"
                            class="w-full bg-[#3A3029] border border-[#493D33] rounded-xl px-4 py-3 text-sm text-[#F3EAE0] placeholder-[#8F8074] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition @error('phone') border-red-500 @enderror"
                        >

                        @error('phone')
                            <p class="text-xs text-red-400 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Dirección --}}
                <div>
                    <label for="address" class="block text-sm font-medium text-[#E8DCCF] mb-2">
                        Dirección
                    </label>

                    <input
                        id="address"
                        type="text"
                        name="address"
                        value="{{ old('address', $customer->address) }}"
                        placeholder="Ingresá la dirección del cliente"
                        class="w-full bg-[#3A3029] border border-[#493D33] rounded-xl px-4 py-3 text-sm text-[#F3EAE0] placeholder-[#8F8074] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition @error('address') border-red-500 @enderror"
                    >

                    @error('address')
                        <p class="text-xs text-red-400 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Notas --}}
                <div>
                    <label for="notes" class="block text-sm font-medium text-[#E8DCCF] mb-2">
                        Notas
                    </label>

                    <textarea
                        id="notes"
                        name="notes"
                        rows="4"
                        placeholder="Agregá información adicional sobre el cliente..."
                        class="w-full bg-[#3A3029] border border-[#493D33] rounded-xl px-4 py-3 text-sm text-[#F3EAE0] placeholder-[#8F8074] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition resize-y @error('notes') border-red-500 @enderror"
                    >{{ old('notes', $customer->notes) }}</textarea>

                    @error('notes')
                        <p class="text-xs text-red-400 mt-2">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Acciones --}}
            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 px-6 sm:px-8 py-5 bg-[#27211D] border-t border-[#393029]">

                <a
                    href="{{ route('customers.index') }}"
                    class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-[#493D33] text-[#C4B5A6] text-sm font-medium hover:bg-[#3A3029] hover:text-[#F3EAE0] transition"
                >
                    Cancelar
                </a>

                <button
                    type="button"
                    @click="$store.modal.show({
                        title: 'Confirmar actualización',
                        message: '¿Deseás actualizar este cliente?',
                        onConfirm: () => $refs.form.submit()
                    })"
                    class="inline-flex items-center justify-center gap-2 bg-[#B96745] hover:bg-[#C97853] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-black/10 transition"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Guardar cambios
                </button>

            </div>

        </form>
    </div>

</div>
@endsection
```