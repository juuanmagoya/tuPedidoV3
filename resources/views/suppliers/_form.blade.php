 
@csrf

@php
    $isEdit = isset($supplier);
@endphp

{{-- INFORMACIÓN DEL PROVEEDOR --}}
<div class="px-6 py-5 border-b border-[#393029]">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-[#49352A] flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#D99A55]"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01"/>
            </svg>
        </div>
        <div>
            <h2 class="text-sm font-semibold text-[#F3EAE0]">Información del proveedor</h2>
            <p class="text-xs text-[#A99A8D] mt-0.5">Datos principales de identificación</p>
        </div>
    </div>
</div>

<div class="p-6 space-y-5">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

        {{-- Nombre --}}
        <div>
            <label for="name" class="block text-sm text-[#C4B5A6] mb-1.5">
                Nombre <span class="text-[#D77C70]">*</span>
            </label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $supplier->name ?? '') }}"
                required
                placeholder="Nombre del proveedor"
                @class([
                    'w-full rounded-lg px-3 py-2.5 bg-[#3A3029] text-sm text-[#F3EAE0]',
                    'border border-[#7A3931]' => $errors->has('name'),
                    'border border-[#493D33]' => !$errors->has('name'),
                    'focus:outline-none focus:border-[#D99A55] transition-colors',
                ])
            >
            @error('name')
                <p class="text-[#E18B7E] text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        {{-- CUIT --}}
        <div>
            <label for="tax_id" class="block text-sm text-[#C4B5A6] mb-1.5">
                CUIT
            </label>
            <input
                type="text"
                id="tax_id"
                name="tax_id"
                value="{{ old('tax_id', $supplier->tax_id ?? '') }}"
                placeholder="XX-XXXXXXXX-X"
                @class([
                    'w-full rounded-lg px-3 py-2.5 bg-[#3A3029] text-sm text-[#F3EAE0]',
                    'border border-[#7A3931]' => $errors->has('tax_id'),
                    'border border-[#493D33]' => !$errors->has('tax_id'),
                    'focus:outline-none focus:border-[#D99A55] transition-colors',
                ])
            >
            @error('tax_id')
                <p class="text-[#E18B7E] text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

    </div>
</div>

{{-- CONTACTO --}}
<div class="px-6 py-5 border-t border-b border-[#393029]">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-[#49352A] flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#D99A55]"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M21 8V7l-3-4H6L3 7v1m18 0H3m18 0v11a2 2 0 01-2 2H5a2 2 0 01-2-2V8m6 5h6"/>
            </svg>
        </div>
        <div>
            <h2 class="text-sm font-semibold text-[#F3EAE0]">Contacto y datos comerciales</h2>
            <p class="text-xs text-[#A99A8D] mt-0.5">Medios de contacto y condiciones de pago</p>
        </div>
    </div>
</div>

<div class="p-6 space-y-5">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

        {{-- Teléfono --}}
        <div>
            <label for="phone" class="block text-sm text-[#C4B5A6] mb-1.5">
                Teléfono
            </label>
            <input
                type="text"
                id="phone"
                name="phone"
                value="{{ old('phone', $supplier->phone ?? '') }}"
                placeholder="Teléfono de contacto"
                @class([
                    'w-full rounded-lg px-3 py-2.5 bg-[#3A3029] text-sm text-[#F3EAE0]',
                    'border border-[#7A3931]' => $errors->has('phone'),
                    'border border-[#493D33]' => !$errors->has('phone'),
                    'focus:outline-none focus:border-[#D99A55] transition-colors',
                ])
            >
            @error('phone')
                <p class="text-[#E18B7E] text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm text-[#C4B5A6] mb-1.5">
                Email
            </label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $supplier->email ?? '') }}"
                placeholder="correo@proveedor.com"
                @class([
                    'w-full rounded-lg px-3 py-2.5 bg-[#3A3029] text-sm text-[#F3EAE0]',
                    'border border-[#7A3931]' => $errors->has('email'),
                    'border border-[#493D33]' => !$errors->has('email'),
                    'focus:outline-none focus:border-[#D99A55] transition-colors',
                ])
            >
            @error('email')
                <p class="text-[#E18B7E] text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        {{-- Persona de contacto --}}
        <div>
            <label for="contact_name" class="block text-sm text-[#C4B5A6] mb-1.5">
                Persona de contacto
            </label>
            <input
                type="text"
                id="contact_name"
                name="contact_name"
                value="{{ old('contact_name', $supplier->contact_name ?? '') }}"
                placeholder="Nombre del contacto"
                @class([
                    'w-full rounded-lg px-3 py-2.5 bg-[#3A3029] text-sm text-[#F3EAE0]',
                    'border border-[#7A3931]' => $errors->has('contact_name'),
                    'border border-[#493D33]' => !$errors->has('contact_name'),
                    'focus:outline-none focus:border-[#D99A55] transition-colors',
                ])
            >
            @error('contact_name')
                <p class="text-[#E18B7E] text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        {{-- Condición de pago --}}
        <div>
            <label for="payment_terms" class="block text-sm text-[#C4B5A6] mb-1.5">
                Condición de pago
            </label>
            <input
                type="text"
                id="payment_terms"
                name="payment_terms"
                placeholder="Ej: 30 días, contado"
                value="{{ old('payment_terms', $supplier->payment_terms ?? '') }}"
                @class([
                    'w-full rounded-lg px-3 py-2.5 bg-[#3A3029] text-sm text-[#F3EAE0]',
                    'border border-[#7A3931]' => $errors->has('payment_terms'),
                    'border border-[#493D33]' => !$errors->has('payment_terms'),
                    'focus:outline-none focus:border-[#D99A55] transition-colors',
                ])
            >
            @error('payment_terms')
                <p class="text-[#E18B7E] text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        {{-- Dirección --}}
        <div class="sm:col-span-2">
            <label for="address" class="block text-sm text-[#C4B5A6] mb-1.5">
                Dirección
            </label>
            <input
                type="text"
                id="address"
                name="address"
                value="{{ old('address', $supplier->address ?? '') }}"
                placeholder="Dirección del proveedor"
                @class([
                    'w-full rounded-lg px-3 py-2.5 bg-[#3A3029] text-sm text-[#F3EAE0]',
                    'border border-[#7A3931]' => $errors->has('address'),
                    'border border-[#493D33]' => !$errors->has('address'),
                    'focus:outline-none focus:border-[#D99A55] transition-colors',
                ])
            >
            @error('address')
                <p class="text-[#E18B7E] text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

    </div>
</div>

{{-- ESTADO Y OBSERVACIONES --}}
<div class="px-6 py-5 border-t border-b border-[#393029]">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-[#49352A] flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#D99A55]"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 3a11.955 11.955 0 01-8.618 2.984A12.003 12.003 0 003 12c0 5.523 3.582 9.343 9 10 5.418-.657 9-4.477 9-10 0-1.418-.247-2.779-.702-4.016z"/>
            </svg>
        </div>
        <div>
            <h2 class="text-sm font-semibold text-[#F3EAE0]">Estado y observaciones</h2>
            <p class="text-xs text-[#A99A8D] mt-0.5">Disponibilidad y notas internas</p>
        </div>
    </div>
</div>

<div class="p-6 space-y-5">

    {{-- Estado --}}
    <div>
        <label for="is_active" class="block text-sm text-[#C4B5A6] mb-1.5">
            Estado
        </label>
        <select
            id="is_active"
            name="is_active"
            @class([
                'w-full sm:w-1/2 rounded-lg px-3 py-2.5 bg-[#3A3029] text-sm text-[#F3EAE0]',
                'border border-[#7A3931]' => $errors->has('is_active'),
                'border border-[#493D33]' => !$errors->has('is_active'),
                'focus:outline-none focus:border-[#D99A55] transition-colors',
            ])
        >
            <option value="1" @selected(old('is_active', $supplier->is_active ?? 1) == 1)>
                Activo
            </option>
            <option value="0" @selected(old('is_active', $supplier->is_active ?? 1) == 0)>
                Inactivo
            </option>
        </select>
        @error('is_active')
            <p class="text-[#E18B7E] text-xs mt-1.5">{{ $message }}</p>
        @enderror
        <p class="text-xs text-[#887A6F] mt-1.5">
            Los proveedores inactivos no deberían estar disponibles para nuevas compras.
        </p>
    </div>

    {{-- Observaciones --}}
    <div>
        <label for="notes" class="block text-sm text-[#C4B5A6] mb-1.5">
            Observaciones
        </label>
        <textarea
            id="notes"
            name="notes"
            rows="3"
            placeholder="Información adicional sobre el proveedor..."
            @class([
                'w-full rounded-lg px-3 py-2.5 bg-[#3A3029] text-sm text-[#F3EAE0]',
                'placeholder:text-[#887A6F] resize-y',
                'border border-[#7A3931]' => $errors->has('notes'),
                'border border-[#493D33]' => !$errors->has('notes'),
                'focus:outline-none focus:border-[#D99A55] transition-colors',
            ])
        >{{ old('notes', $supplier->notes ?? '') }}</textarea>
        @error('notes')
            <p class="text-[#E18B7E] text-xs mt-1.5">{{ $message }}</p>
        @enderror
    </div>

</div>

{{-- BOTONES --}}
<div class="px-6 py-5 border-t border-[#393029] flex flex-col-reverse sm:flex-row sm:justify-between gap-3">

    <a
        href="{{ route('suppliers.index') }}"
        class="inline-flex items-center justify-center px-5 py-2.5
               border border-[#493D33] rounded-lg text-sm text-[#C4B5A6]
               hover:bg-[#3A3029] hover:text-[#F3EAE0] transition-colors"
    >
        Cancelar
    </a>

    <button
        type="button"
        @click="$store.modal.show({
            title: '{{ $isEdit ? 'Confirmar actualización' : 'Confirmar creación' }}',
            message: '¿Deseás {{ $isEdit ? 'actualizar' : 'registrar' }} este proveedor?',
            onConfirm: () => $refs.form.submit()
        })"
        class="inline-flex items-center justify-center gap-2 bg-[#B96745] hover:bg-[#C97853]
               text-[#FFF8F0] px-6 py-2.5 rounded-lg text-sm font-semibold transition-colors"
    >
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        {{ $isEdit ? 'Actualizar proveedor' : 'Registrar proveedor' }}
    </button>

</div>