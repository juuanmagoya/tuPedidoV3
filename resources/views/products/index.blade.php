 @extends('layouts.app')

@section('title', 'Productos')

@section('content')
<div class="space-y-8 pb-24">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mt-6">
        <div>
            <p class="text-sm text-[#D99A55] font-medium mb-1">Gestión de inventario</p>
            <h1 class="text-2xl font-semibold text-[#F3EAE0]">Productos</h1>
            <p class="text-sm text-[#A99A8D] mt-1">
                Administrá los productos y su disponibilidad en el negocio
            </p>
        </div>

        <a
            href="{{ route('products.create') }}"
            class="inline-flex items-center justify-center gap-2 bg-[#B96745] hover:bg-[#C97853]
                   text-[#FFF8F0] px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5"/>
            </svg>
            Nuevo producto
        </a>
    </div>

    {{-- ALERTA DE BAJO STOCK --}}
    <x-low-stock-alert
        :items="$lowStockProducts"
        title="¡Productos con bajo stock!"
        entity="producto"
    />

    {{-- FILTROS --}}
    <form
        method="GET"
        action="{{ route('products.index') }}"
        class="bg-[#2D2621] border border-[#393029] rounded-2xl p-5"
    >
        <div class="flex items-center gap-2 mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#D99A55]"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 4h18M6 12h12m-9 8h6"/>
            </svg>
            <h2 class="text-sm font-semibold text-[#F3EAE0]">Buscar productos</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3">
            <div>
                <label for="name" class="block text-xs text-[#A99A8D] mb-1.5">
                    Nombre
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ request('name') }}"
                    placeholder="Buscar por nombre"
                    class="w-full rounded-lg px-3 py-2.5 bg-[#3A3029] border border-[#493D33]
                           text-sm text-[#F3EAE0] placeholder:text-[#887A6F]
                           focus:outline-none focus:border-[#D99A55] transition-colors"
                >
            </div>

            <div>
                <label for="status" class="block text-xs text-[#A99A8D] mb-1.5">
                    Estado
                </label>
                <select
                    id="status"
                    name="status"
                    class="w-full rounded-lg px-3 py-2.5 bg-[#3A3029] border border-[#493D33]
                           text-sm text-[#F3EAE0] focus:outline-none focus:border-[#D99A55] transition-colors"
                >
                    <option value="">Todos los estados</option>
                    <option value="1" @selected(request('status') === '1')>Activo</option>
                    <option value="0" @selected(request('status') === '0')>Inactivo</option>
                </select>
            </div>

            <div>
                <label for="category_id" class="block text-xs text-[#A99A8D] mb-1.5">
                    Categoría
                </label>
                <select
                    id="category_id"
                    name="category_id"
                    class="w-full rounded-lg px-3 py-2.5 bg-[#3A3029] border border-[#493D33]
                           text-sm text-[#F3EAE0] focus:outline-none focus:border-[#D99A55] transition-colors"
                >
                    <option value="">Todas las categorías</option>
                    @foreach($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            @selected(request('category_id') == $category->id)
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button
                    type="submit"
                    class="inline-flex flex-1 items-center justify-center gap-2 bg-[#B96745]
                           hover:bg-[#C97853] text-[#FFF8F0] px-4 py-2.5 rounded-lg
                           text-sm font-semibold transition-colors"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m20 20-4-4"/>
                    </svg>
                    Filtrar
                </button>

                @if(request()->hasAny(['name', 'status', 'category_id']))
                    <a
                        href="{{ route('products.index') }}"
                        class="inline-flex items-center justify-center px-3 py-2.5 rounded-lg
                               border border-[#493D33] text-[#C4B5A6] hover:bg-[#3A3029]
                               hover:text-[#F3EAE0] text-sm transition-colors"
                        title="Limpiar filtros"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6 18 18 6M6 6l12 12"/>
                        </svg>
                    </a>
                @endif
            </div>
        </div>
    </form>

    {{-- TABLA --}}
    <div class="bg-[#2D2621] border border-[#393029] rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-[#393029]">
            <h2 class="text-sm font-semibold text-[#F3EAE0]">Productos registrados</h2>
            <p class="text-xs text-[#A99A8D] mt-1">
                Consultá el stock, los precios y el estado de cada producto
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#261F1B] text-[#A99A8D]">
                    <tr>
                        <th class="px-5 py-4 text-left font-medium">Imagen</th>
                        <th class="px-5 py-4 text-left font-medium">Producto</th>
                        <th class="px-5 py-4 text-left font-medium">Categoría</th>
                        <th class="px-5 py-4 text-right font-medium">Precio</th>
                        <th class="px-5 py-4 text-right font-medium">Stock</th>
                        <th class="px-5 py-4 text-center font-medium">Estado</th>
                        <th class="px-5 py-4 text-right font-medium">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#393029]">
                    @forelse($products as $product)
                        <tr class="hover:bg-[#352C26] transition-colors">

                            {{-- Imagen --}}
                            <td class="px-5 py-4">
                                @if($product->image)
                                    <img
                                        src="{{ asset('storage/'.$product->image) }}"
                                        alt="{{ $product->name }}"
                                        class="w-12 h-12 object-cover rounded-lg border border-[#493D33]"
                                    >
                                @else
                                    <div class="w-12 h-12 rounded-lg bg-[#3A3029] border border-[#493D33]
                                                flex items-center justify-center text-[#887A6F]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                                            <circle cx="8.5" cy="8.5" r="1.5"/>
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m21 15-5-5L5 21"/>
                                        </svg>
                                    </div>
                                @endif
                            </td>

                            {{-- Nombre --}}
                            <td class="px-5 py-4">
                                <span class="font-semibold text-[#F3EAE0]">
                                    {{ $product->name }}
                                </span>
                            </td>

                            {{-- Categoría --}}
                            <td class="px-5 py-4 text-[#C4B5A6]">
                                {{ $product->category?->name ?? '—' }}
                            </td>

                            {{-- Precio --}}
                            <td class="px-5 py-4 text-right font-medium text-[#F3EAE0] tabular-nums">
                                ${{ number_format($product->price, 2, ',', '.') }}
                            </td>

                            {{-- Stock --}}
                            <td class="px-5 py-4 text-right">
                                @if($product->stock <= $product->min_stock)
                                    <span class="inline-flex items-center gap-1.5 text-[#E18B7E] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#D77C70]"></span>
                                        {{ $product->stock }}
                                    </span>
                                @else
                                    <span class="text-[#9DC5A7] font-medium">
                                        {{ $product->stock }}
                                    </span>
                                @endif
                            </td>

                            {{-- Estado --}}
                            <td class="px-5 py-4">
                                <form
                                    method="POST"
                                    action="{{ route('products.change-status', $product) }}"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <select
                                        name="status"
                                        onchange="this.form.submit()"
                                        class="w-full min-w-36 rounded-lg px-2.5 py-2 text-xs
                                               bg-[#3A3029] border border-[#493D33] text-[#F3EAE0]
                                               focus:outline-none focus:border-[#D99A55] transition-colors"
                                    >
                                        @foreach(\App\Models\Product::STATUS_LABELS as $value => $label)
                                            @if(
                                                $product->status === $value ||
                                                ($product->status === 'inactive' && $value === 'active') ||
                                                ($product->status === 'active' && in_array($value, ['promotion', 'featured'])) ||
                                                ($product->status === 'promotion' && $value === 'out_of_stock') ||
                                                ($product->status === 'featured' && $value === 'out_of_stock') ||
                                                ($product->status === 'out_of_stock' && $value === 'inactive')
                                            )
                                                <option
                                                    value="{{ $value }}"
                                                    @selected($product->status === $value)
                                                >
                                                    {{ $label }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </form>
                            </td>

                            {{-- Acciones --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-4">
                                    <a
                                        href="{{ route('products.edit', $product) }}"
                                        class="inline-flex items-center gap-1.5 text-[#D99A55]
                                               hover:text-[#E8B875] text-sm transition-colors"
                                        title="Editar producto"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m16.862 3.487 3.651 3.651M4 20l4.125-1.412L19.5 7.213a2.25 2.25 0 0 0-3.182-3.182L4.125 16.225 4 20z"/>
                                        </svg>
                                        Editar
                                    </a>

                                    <div x-data>
                                        <form
                                            x-ref="deleteForm{{ $product->id }}"
                                            method="POST"
                                            action="{{ route('products.destroy', $product) }}"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="button"
                                                @click="$store.modal.show({
                                                    title: 'Eliminar producto',
                                                    message: '¿Estás seguro de eliminar este producto? Esta acción no se puede deshacer.',
                                                    onConfirm: () => $refs.deleteForm{{ $product->id }}.submit()
                                                })"
                                                class="inline-flex items-center gap-1.5 text-[#D77C70]
                                                       hover:text-[#E99B91] text-sm transition-colors"
                                                title="Eliminar producto"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M19 7l-.867 12.142A2 2 0 0 1 16.138 21H7.862a2 2 0 0 1-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0H7m2-3h6a1 1 0 0 1 1 1v1H8V5a1 1 0 0 1 1-1z"/>
                                                </svg>
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-14 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-12 h-12 rounded-xl bg-[#3A3029] flex items-center justify-center mb-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-[#A99A8D]"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M20 7H4m16 0-1 13H5L4 7m4 0V4h8v3m-6 4v5m4-5v5"/>
                                        </svg>
                                    </div>
                                    <p class="text-sm font-medium text-[#F3EAE0]">
                                        No hay productos registrados
                                    </p>
                                    <p class="text-xs text-[#A99A8D] mt-1">
                                        Los productos que registres aparecerán aquí
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- PAGINACIÓN --}}
    @if($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div>
            {{ $products->links() }}
        </div>
    @endif

</div>
@endsection