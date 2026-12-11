@php
    $isEdit = isset($product);
@endphp

{{-- INFORMACIÓN GENERAL --}}
<div class="px-6 py-5 border-b border-[#393029]">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-[#49352A] flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#D99A55]"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M20 7H4m16 0-1 13H5L4 7m4 0V4h8v3m-6 4v5m4-5v5"/>
            </svg>
        </div>
        <div>
            <h2 class="text-sm font-semibold text-[#F3EAE0]">Información general</h2>
            <p class="text-xs text-[#A99A8D] mt-0.5">
                Datos de identificación y clasificación del producto
            </p>
        </div>
    </div>
</div>

<div class="p-6 space-y-5">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

        {{-- Nombre --}}
        <div>
            <label for="name" class="block text-sm text-[#C4B5A6] mb-1.5">
                Nombre
            </label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $product->name ?? '') }}"
                placeholder="Nombre del producto"
                @class([
                    'w-full rounded-lg px-3 py-2.5 bg-[#3A3029] text-sm text-[#F3EAE0]',
                    'placeholder:text-[#887A6F]',
                    'border border-[#7A3931]' => $errors->has('name'),
                    'border border-[#493D33]' => !$errors->has('name'),
                    'focus:outline-none focus:border-[#D99A55] transition-colors',
                ])
            >
            @error('name')
                <p class="text-[#E18B7E] text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        {{-- SKU --}}
        <div>
            <label for="sku" class="block text-sm text-[#C4B5A6] mb-1.5">
                SKU
            </label>
            <input
                type="text"
                id="sku"
                name="sku"
                value="{{ old('sku', $product->sku ?? '') }}"
                placeholder="Código del producto"
                @class([
                    'w-full rounded-lg px-3 py-2.5 bg-[#3A3029] text-sm text-[#F3EAE0]',
                    'placeholder:text-[#887A6F]',
                    'border border-[#7A3931]' => $errors->has('sku'),
                    'border border-[#493D33]' => !$errors->has('sku'),
                    'focus:outline-none focus:border-[#D99A55] transition-colors',
                ])
            >
            @error('sku')
                <p class="text-[#E18B7E] text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        {{-- Categoría --}}
        <div class="sm:col-span-2">
            <label for="category_id" class="block text-sm text-[#C4B5A6] mb-1.5">
                Categoría
            </label>
            <select
                id="category_id"
                name="category_id"
                @class([
                    'w-full rounded-lg px-3 py-2.5 bg-[#3A3029] text-sm text-[#F3EAE0]',
                    'border border-[#7A3931]' => $errors->has('category_id'),
                    'border border-[#493D33]' => !$errors->has('category_id'),
                    'focus:outline-none focus:border-[#D99A55] transition-colors',
                ])
            >
                @foreach($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected(old('category_id', $product->category_id ?? '') == $category->id)
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="text-[#E18B7E] text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

    </div>
</div>

{{-- PRECIOS --}}
<div class="px-6 py-5 border-t border-b border-[#393029]">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-[#49352A] flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#D99A55]"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 2v8m0 0v2m8-6a8 8 0 1 1-16 0 8 8 0 0 1 16 0z"/>
            </svg>
        </div>
        <div>
            <h2 class="text-sm font-semibold text-[#F3EAE0]">Precios</h2>
            <p class="text-xs text-[#A99A8D] mt-0.5">
                Precio de venta y costo del producto
            </p>
        </div>
    </div>
</div>

<div class="p-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

        {{-- Precio de venta --}}
        <div>
            <label for="price" class="block text-sm text-[#C4B5A6] mb-1.5">
                Precio de venta
            </label>
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[#A99A8D] text-sm">
                    $
                </span>
                <input
                    type="number"
                    id="price"
                    step="0.01"
                    name="price"
                    value="{{ old('price', $product->price ?? '') }}"
                    placeholder="0.00"
                    @class([
                        'w-full rounded-lg pl-8 pr-3 py-2.5 bg-[#3A3029] text-sm text-[#F3EAE0]',
                        'border border-[#7A3931]' => $errors->has('price'),
                        'border border-[#493D33]' => !$errors->has('price'),
                        'focus:outline-none focus:border-[#D99A55] transition-colors',
                    ])
                >
            </div>
            @error('price')
                <p class="text-[#E18B7E] text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        {{-- Precio de costo --}}
        <div>
            <label for="cost_price" class="block text-sm text-[#C4B5A6] mb-1.5">
                Precio de costo
            </label>
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[#A99A8D] text-sm">
                    $
                </span>
                <input
                    type="number"
                    id="cost_price"
                    step="0.01"
                    name="cost_price"
                    value="{{ old('cost_price', $product->cost_price ?? '') }}"
                    placeholder="0.00"
                    @class([
                        'w-full rounded-lg pl-8 pr-3 py-2.5 bg-[#3A3029] text-sm text-[#F3EAE0]',
                        'border border-[#7A3931]' => $errors->has('cost_price'),
                        'border border-[#493D33]' => !$errors->has('cost_price'),
                        'focus:outline-none focus:border-[#D99A55] transition-colors',
                    ])
                >
            </div>
            @error('cost_price')
                <p class="text-[#E18B7E] text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

    </div>
</div>

{{-- CONTROL DE STOCK --}}
<div class="px-6 py-5 border-t border-b border-[#393029]">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-[#49352A] flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#D99A55]"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 7l9-4 9 4-9 4-9-4zm0 0v10l9 4 9-4V7m-9 4v10"/>
            </svg>
        </div>
        <div>
            <h2 class="text-sm font-semibold text-[#F3EAE0]">Control de stock</h2>
            <p class="text-xs text-[#A99A8D] mt-0.5">
                Cantidad disponible y límite mínimo de inventario
            </p>
        </div>
    </div>
</div>

<div class="p-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

        {{-- Stock --}}
        <div>
            <label for="stock" class="block text-sm text-[#C4B5A6] mb-1.5">
                Stock actual
            </label>
            <input
                type="number"
                id="stock"
                name="stock"
                value="{{ old('stock', $product->stock ?? 0) }}"
                placeholder="0"
                @class([
                    'w-full rounded-lg px-3 py-2.5 bg-[#3A3029] text-sm text-[#F3EAE0]',
                    'border border-[#7A3931]' => $errors->has('stock'),
                    'border border-[#493D33]' => !$errors->has('stock'),
                    'focus:outline-none focus:border-[#D99A55] transition-colors',
                ])
            >
            @error('stock')
                <p class="text-[#E18B7E] text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        {{-- Stock mínimo --}}
        <div>
            <label for="min_stock" class="block text-sm text-[#C4B5A6] mb-1.5">
                Stock mínimo
            </label>
            <input
                type="number"
                id="min_stock"
                name="min_stock"
                value="{{ old('min_stock', $product->min_stock ?? 0) }}"
                placeholder="0"
                @class([
                    'w-full rounded-lg px-3 py-2.5 bg-[#3A3029] text-sm text-[#F3EAE0]',
                    'border border-[#7A3931]' => $errors->has('min_stock'),
                    'border border-[#493D33]' => !$errors->has('min_stock'),
                    'focus:outline-none focus:border-[#D99A55] transition-colors',
                ])
            >
            @error('min_stock')
                <p class="text-[#E18B7E] text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

    </div>
</div>

{{-- IMAGEN --}}
<div class="px-6 py-5 border-t border-b border-[#393029]">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-[#49352A] flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#D99A55]"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <rect x="3" y="3" width="18" height="18" rx="2"/>
                <circle cx="8.5" cy="8.5" r="1.5"/>
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m21 15-5-5L5 21"/>
            </svg>
        </div>
        <div>
            <h2 class="text-sm font-semibold text-[#F3EAE0]">Imagen del producto</h2>
            <p class="text-xs text-[#A99A8D] mt-0.5">
                Seleccioná una imagen para identificar el producto
            </p>
        </div>
    </div>
</div>

<div class="p-6">
    <div x-data="imagePreview()" class="space-y-4">

        <div>
            <label for="image" class="block text-sm text-[#C4B5A6] mb-1.5">
                Archivo de imagen
            </label>
            <input
                type="file"
                id="image"
                name="image"
                accept="image/*"
                x-on:change="previewImage($event)"
                @class([
                    'w-full rounded-lg px-3 py-2.5 bg-[#3A3029] text-sm text-[#C4B5A6]',
                    'file:mr-3 file:rounded-md file:border-0 file:bg-[#49352A]',
                    'file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#E8B875]',
                    'border border-[#7A3931]' => $errors->has('image'),
                    'border border-[#493D33]' => !$errors->has('image'),
                    'focus:outline-none focus:border-[#D99A55] transition-colors',
                ])
            >
            @error('image')
                <p class="text-[#E18B7E] text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-wrap items-start gap-5">

            {{-- Vista previa de la nueva imagen --}}
            <template x-if="imageUrl">
                <div class="space-y-2">
                    <p class="text-xs text-[#A99A8D]">Nueva imagen</p>
                    <img
                        :src="imageUrl"
                        alt="Vista previa del producto"
                        class="w-32 h-32 object-cover rounded-xl border border-[#493D33]"
                    >
                </div>
            </template>

            {{-- Imagen actual --}}
            @if(isset($product) && $product->image)
                <div x-show="!imageUrl" class="space-y-2">
                    <p class="text-xs text-[#A99A8D]">Imagen actual</p>
                    <img
                        src="{{ asset('storage/'.$product->image) }}"
                        alt="{{ $product->name }}"
                        class="w-32 h-32 object-cover rounded-xl border border-[#493D33]"
                    >
                </div>
            @endif

            {{-- Estado sin imagen --}}
            @if(!isset($product) || !$product->image)
                <div x-show="!imageUrl"
                    class="w-32 h-32 rounded-xl border border-dashed border-[#493D33]
                           bg-[#3A3029] flex flex-col items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-[#887A6F]"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                        <circle cx="8.5" cy="8.5" r="1.5"/>
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 15-5-5L5 21"/>
                    </svg>
                    <span class="text-xs text-[#887A6F]">Sin imagen</span>
                </div>
            @endif

        </div>
    </div>
</div>

{{-- BOTONES --}}
<div class="px-6 py-5 border-t border-[#393029] flex flex-col-reverse sm:flex-row sm:justify-between gap-3">

    <a
        href="{{ route('products.index') }}"
        class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg
               border border-[#493D33] text-sm text-[#C4B5A6]
               hover:bg-[#3A3029] hover:text-[#F3EAE0] transition-colors"
    >
        Cancelar
    </a>

    <button
        type="button"
        @click="$store.modal.show({
            title: '{{ $isEdit ? 'Confirmar actualización' : 'Confirmar creación' }}',
            message: '¿Deseás {{ $isEdit ? 'actualizar' : 'registrar' }} este producto?',
            onConfirm: () => $refs.form.submit()
        })"
        class="inline-flex items-center justify-center gap-2 bg-[#B96745] hover:bg-[#C97853]
               text-[#FFF8F0] px-6 py-2.5 rounded-lg text-sm font-semibold transition-colors"
    >
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        {{ $isEdit ? 'Actualizar producto' : 'Registrar producto' }}
    </button>

</div>

{{-- VISTA PREVIA DE IMAGEN --}}
<script>
    function imagePreview() {
        return {
            imageUrl: null,

            previewImage(event) {
                const file = event.target.files[0];

                if (!file) {
                    this.imageUrl = null;
                    return;
                }

                const reader = new FileReader();

                reader.onload = (e) => {
                    this.imageUrl = e.target.result;
                };

                reader.readAsDataURL(file);
            }
        };
    }
</script>