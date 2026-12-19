
@extends('layouts.landing')

@section('content')

@php
    $formatPrice = fn ($price) => '$' . number_format((float) $price, 2, ',', '.');
@endphp

{{-- ================= NAVBAR ================= --}}
<header class="sticky top-0 z-50 bg-[#FFFCF7]/95 backdrop-blur-md border-b border-[#EAE1D5]">
    <nav class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">

        <a href="{{ route('landing') }}" class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-full bg-[#49352A] flex items-center justify-center text-[#F5C98B]">
                <i class="fa-solid fa-bread-slice text-lg"></i>
            </div>

            <div>
                <span class="block text-xl font-bold tracking-tight text-[#49352A]">
                    Nuestra Panadería
                </span>
                <span class="block text-[10px] uppercase tracking-[0.25em] text-[#A1846A]">
                    Hecho con tradición
                </span>
            </div>
        </a>

        <div class="hidden md:flex items-center gap-9 text-sm font-medium text-[#705B4D]">
            <a href="#inicio" class="hover:text-[#B76E43] transition">Inicio</a>
            <a href="#destacados" class="hover:text-[#B76E43] transition">Destacados</a>
            <a href="#catalogo" class="hover:text-[#B76E43] transition">Catálogo</a>
        </div>

        <a href="#catalogo"
           class="hidden sm:inline-flex items-center gap-2 bg-[#49352A] text-white px-5 py-3 rounded-full text-sm font-semibold hover:bg-[#654B3B] transition">
            Explorar productos
            <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>

        <a href="#catalogo" class="sm:hidden text-[#49352A] text-xl">
            <i class="fa-solid fa-bars"></i>
        </a>

    </nav>
</header>


{{-- ================= HERO ================= --}}
<section id="inicio" class="relative overflow-hidden bg-[#F4EBDD]">

    <div class="max-w-7xl mx-auto px-6 py-20 lg:py-28 grid lg:grid-cols-2 gap-14 items-center">

        <div class="max-w-xl">

            <span class="inline-flex items-center gap-2 text-xs uppercase tracking-[0.25em] font-bold text-[#A66C49] mb-7">
                <span class="w-8 h-px bg-[#A66C49]"></span>
                Panadería artesanal
            </span>

            <h1 class="text-5xl sm:text-6xl lg:text-7xl font-semibold leading-[1.08] tracking-tight text-[#49352A]">
                El placer de lo
                <span class="font-serif italic text-[#B76E43]">recién hecho.</span>
            </h1>

            <p class="mt-7 text-lg leading-8 text-[#79685B] max-w-lg">
                Descubrí nuestra variedad de panes, facturas, pastelería
                y productos elaborados con dedicación todos los días.
            </p>

            <div class="mt-10 flex flex-wrap items-center gap-5">

                <a href="#catalogo"
                   class="inline-flex items-center gap-3 bg-[#49352A] text-white px-8 py-4 rounded-full font-semibold hover:bg-[#654B3B] transition shadow-lg shadow-[#49352A]/10">
                    Descubrir catálogo
                    <i class="fa-solid fa-arrow-right text-sm"></i>
                </a>

                <span class="text-sm text-[#907B69]">
                    <i class="fa-solid fa-wheat-awn text-[#B76E43] mr-2"></i>
                    Calidad en cada detalle
                </span>

            </div>

        </div>

        <div class="relative">

            <div class="absolute -top-8 -right-8 w-40 h-40 rounded-full border border-[#C8A98C]/50"></div>

            <div class="relative overflow-hidden rounded-[2rem] shadow-2xl shadow-[#49352A]/15 aspect-[5/4]">
                <img
                    src="https://images.unsplash.com/photo-1509440159596-0249088772ff?w=1200&auto=format&fit=crop&q=85"
                    alt="Pan artesanal recién horneado"
                    class="w-full h-full object-cover"
                >

                <div class="absolute inset-0 bg-gradient-to-t from-black/35 to-transparent"></div>

                <div class="absolute bottom-7 left-7 text-white">
                    <p class="text-xs uppercase tracking-[0.25em] mb-2 text-white/80">
                        Nuestra esencia
                    </p>
                    <p class="text-2xl font-serif italic">
                        Tradición y sabor.
                    </p>
                </div>
            </div>

            <div class="absolute -bottom-7 -left-7 bg-[#FFFCF7] rounded-2xl shadow-xl p-5 max-w-[190px]">
                <div class="text-[#B76E43] text-xl mb-2">
                    <i class="fa-solid fa-heart"></i>
                </div>
                <p class="text-sm font-semibold text-[#49352A]">
                    Elaborado con dedicación
                </p>
                <p class="text-xs text-[#9A8878] mt-1">
                    Cada producto tiene su propia historia.
                </p>
            </div>

        </div>

    </div>

    <div class="h-2 bg-gradient-to-r from-[#B76E43] via-[#E4BB8C] to-[#B76E43]"></div>

</section>


{{-- ================= DESTACADOS ================= --}}
@if($featured->isNotEmpty())

<section id="destacados" class="py-24 bg-[#FFFCF7]">

    <div class="max-w-7xl mx-auto px-6">

        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-5 mb-12">

            <div>
                <span class="text-xs uppercase tracking-[0.25em] text-[#B76E43] font-bold">
                    Nuestra selección
                </span>

                <h2 class="text-4xl md:text-5xl font-semibold text-[#49352A] mt-3">
                    Productos destacados
                </h2>

                <p class="text-[#8A796B] mt-3 max-w-xl">
                    Una selección de productos que queremos compartir con vos.
                </p>
            </div>

            <a href="#catalogo"
               class="text-sm font-semibold text-[#B76E43] hover:text-[#49352A] transition">
                Ver catálogo completo
                <i class="fa-solid fa-arrow-right ml-2"></i>
            </a>

        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-7">

            @foreach($featured as $product)

                <article class="group">

                    <div class="relative overflow-hidden rounded-2xl bg-[#F1E8DC] aspect-[4/5]">

                        @if($product->image)
                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
                            >
                        @else
                            <div class="w-full h-full flex items-center justify-center text-[#B9A28B]">
                                <i class="fa-solid fa-bread-slice text-5xl"></i>
                            </div>
                        @endif

                        <span class="absolute top-4 left-4 bg-[#49352A] text-white text-[10px] font-bold uppercase tracking-wider px-4 py-2 rounded-full">
                            Destacado
                        </span>

                        @if($product->status === \App\Models\Product::STATUS_OUT_OF_STOCK)
                            <div class="absolute inset-0 bg-black/45 flex items-center justify-center">
                                <span class="bg-white text-[#49352A] px-5 py-2 rounded-full text-xs font-bold uppercase tracking-wider">
                                    Agotado
                                </span>
                            </div>
                        @endif

                    </div>

                    <div class="pt-5">

                        <div class="text-xs uppercase tracking-wider text-[#A48A73] mb-2">
                            {{ $product->category?->name ?? 'Panadería' }}
                        </div>

                        <h3 class="text-xl font-semibold text-[#49352A] group-hover:text-[#B76E43] transition">
                            {{ $product->name }}
                        </h3>

                        @if($product->description)
                            <p class="text-sm text-[#948274] mt-2 line-clamp-2 leading-6">
                                {{ $product->description }}
                            </p>
                        @endif

                        <div class="mt-4 pt-4 border-t border-[#EEE5D9] flex items-center justify-between">
                            <span class="text-xl font-bold text-[#B76E43]">
                                {{ $formatPrice($product->price) }}
                            </span>

                            <span class="text-xs text-[#A48A73]">
                                {{ $product->unit }}
                            </span>
                        </div>

                    </div>

                </article>

            @endforeach

        </div>

    </div>

</section>

@endif


{{-- ================= PROMOCIONES ================= --}}
@if($promotions->isNotEmpty())

<section class="py-24 bg-[#F2E8D9]">

    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-14">

            <span class="text-xs uppercase tracking-[0.25em] font-bold text-[#B76E43]">
                Para descubrir
            </span>

            <h2 class="text-4xl md:text-5xl font-semibold text-[#49352A] mt-3">
                Productos en promoción
            </h2>

            <p class="text-[#897666] mt-4">
                Conocé los productos que tenemos destacados en nuestra sección de promociones.
            </p>

        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-7">

            @foreach($promotions as $product)

                <article class="bg-[#FFFCF7] rounded-2xl p-4 shadow-sm hover:shadow-xl transition duration-300">

                    <div class="relative overflow-hidden rounded-xl aspect-[4/3] bg-[#F1E8DC]">

                        @if($product->image)
                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                                class="w-full h-full object-cover hover:scale-105 transition duration-700"
                            >
                        @else
                            <div class="w-full h-full flex items-center justify-center text-[#B9A28B]">
                                <i class="fa-solid fa-cookie-bite text-4xl"></i>
                            </div>
                        @endif

                        <span class="absolute top-3 left-3 bg-[#B76E43] text-white text-[10px] uppercase tracking-wider font-bold px-3 py-2 rounded-full">
                            Promoción
                        </span>

                    </div>

                    <div class="pt-5">

                        <p class="text-xs text-[#A48A73] uppercase tracking-wider">
                            {{ $product->category?->name ?? 'Panadería' }}
                        </p>

                        <h3 class="text-lg font-semibold text-[#49352A] mt-2">
                            {{ $product->name }}
                        </h3>

                        @if($product->description)
                            <p class="text-sm text-[#948274] mt-2 line-clamp-2">
                                {{ $product->description }}
                            </p>
                        @endif

                        <p class="text-2xl font-bold text-[#B76E43] mt-4">
                            {{ $formatPrice($product->price) }}
                        </p>

                    </div>

                </article>

            @endforeach

        </div>

    </div>

</section>

@endif


{{-- ================= CATÁLOGO ================= --}}
<section id="catalogo" class="py-24 bg-[#FFFCF7]">

    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-14">

            <span class="text-xs uppercase tracking-[0.25em] font-bold text-[#B76E43]">
                Descubrí nuestra variedad
            </span>

            <h2 class="text-4xl md:text-5xl font-semibold text-[#49352A] mt-3">
                Nuestro catálogo
            </h2>

            <p class="text-[#8A796B] mt-4 max-w-xl mx-auto">
                Encontrá tus productos favoritos y conocé todo lo que tenemos para ofrecerte.
            </p>

        </div>


        {{-- FILTROS --}}
        <form method="GET"
              action="{{ route('landing') }}"
              class="bg-[#F7F1E8] border border-[#EAE1D5] rounded-2xl p-5 md:p-6 mb-12">

            <div class="grid md:grid-cols-[1fr_280px_auto_auto] gap-3">

                <div class="relative">

                    <i class="fa-solid fa-magnifying-glass absolute left-5 top-1/2 -translate-y-1/2 text-[#A48A73]"></i>

                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Buscar productos..."
                        class="w-full bg-white border border-[#E5D9CA] rounded-xl pl-12 pr-5 py-4 text-sm text-[#49352A] placeholder:text-[#B4A394] focus:outline-none focus:ring-2 focus:ring-[#C18B65]"
                    >

                </div>

                <select
                    name="category"
                    class="w-full bg-white border border-[#E5D9CA] rounded-xl px-5 py-4 text-sm text-[#705B4D] focus:outline-none focus:ring-2 focus:ring-[#C18B65]"
                >

                    <option value="">Todas las categorías</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(request('category') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>

                <button
                    type="submit"
                    class="bg-[#49352A] text-white px-7 py-4 rounded-xl text-sm font-semibold hover:bg-[#654B3B] transition"
                >
                    <i class="fa-solid fa-filter mr-2"></i>
                    Filtrar
                </button>

                @if(request()->hasAny(['search', 'category']))
                    <a
                        href="{{ route('landing') }}#catalogo"
                        class="flex items-center justify-center bg-white border border-[#E5D9CA] text-[#806B5A] px-6 py-4 rounded-xl text-sm font-semibold hover:bg-[#F2E8D9] transition"
                    >
                        Limpiar
                    </a>
                @endif

            </div>

        </form>


        {{-- RESULTADOS --}}
        <div class="flex flex-wrap items-center justify-between gap-3 mb-7">

            <p class="text-sm text-[#8A796B]">
                Mostrando
                <span class="font-bold text-[#49352A]">
                    {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }}
                </span>
                de
                <span class="font-bold text-[#49352A]">
                    {{ $products->total() }}
                </span>
                productos
            </p>

            @if(request('search'))
                <span class="text-sm text-[#8A796B]">
                    Búsqueda: <strong class="text-[#49352A]">{{ request('search') }}</strong>
                </span>
            @endif

        </div>


        {{-- GRID --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-x-6 gap-y-10">

            @forelse($products as $product)

                <article class="group">

                    <div class="relative overflow-hidden rounded-2xl bg-[#F1E8DC] aspect-[4/5]">

                        @if($product->image)
                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
                            >
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-[#B9A28B]">
                                <i class="fa-solid fa-bread-slice text-5xl mb-3"></i>
                                <span class="text-xs">Sin fotografía</span>
                            </div>
                        @endif

                        @if($product->status === \App\Models\Product::STATUS_PROMOTION)
                            <span class="absolute top-4 left-4 bg-[#B76E43] text-white text-[10px] font-bold uppercase tracking-wider px-4 py-2 rounded-full">
                                Promoción
                            </span>
                        @elseif($product->status === \App\Models\Product::STATUS_FEATURED)
                            <span class="absolute top-4 left-4 bg-[#49352A] text-white text-[10px] font-bold uppercase tracking-wider px-4 py-2 rounded-full">
                                Destacado
                            </span>
                        @endif

                        @if($product->status === \App\Models\Product::STATUS_OUT_OF_STOCK)
                            <div class="absolute inset-0 bg-black/45 flex items-center justify-center">
                                <span class="bg-white text-[#49352A] px-5 py-2 rounded-full text-xs font-bold uppercase tracking-wider">
                                    Agotado
                                </span>
                            </div>
                        @endif

                    </div>


                    <div class="pt-5">

                        <p class="text-xs uppercase tracking-wider text-[#A48A73] mb-2">
                            {{ $product->category?->name ?? 'Panadería' }}
                        </p>

                        <h3 class="text-xl font-semibold text-[#49352A] group-hover:text-[#B76E43] transition">
                            {{ $product->name }}
                        </h3>

                        @if($product->description)
                            <p class="text-sm text-[#948274] mt-2 leading-6 line-clamp-2">
                                {{ $product->description }}
                            </p>
                        @endif

                        <div class="flex items-center justify-between mt-4 pt-4 border-t border-[#EEE5D9]">

                            <span class="text-xl font-bold text-[#B76E43]">
                                {{ $formatPrice($product->price) }}
                            </span>

                            <span class="text-xs text-[#A48A73]">
                                {{ $product->unit }}
                            </span>

                        </div>

                    </div>

                </article>

            @empty

                <div class="col-span-full py-24 text-center">

                    <div class="w-20 h-20 rounded-full bg-[#F2E8D9] flex items-center justify-center mx-auto mb-6 text-[#B76E43] text-3xl">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>

                    <h3 class="text-2xl font-semibold text-[#49352A]">
                        No encontramos productos
                    </h3>

                    <p class="text-[#948274] mt-3">
                        Probá con otra búsqueda o seleccioná una categoría diferente.
                    </p>

                    <a href="{{ route('landing') }}#catalogo"
                       class="inline-flex mt-7 bg-[#49352A] text-white px-7 py-3 rounded-full text-sm font-semibold hover:bg-[#654B3B] transition">
                        Ver todos los productos
                    </a>

                </div>

            @endforelse

        </div>


        {{-- PAGINACIÓN --}}
        @if($products->hasPages())

            <div class="mt-16">
                {{ $products->fragment('catalogo')->links() }}
            </div>

        @endif

    </div>

</section>


{{-- ================= FOOTER ================= --}}
<footer class="bg-[#49352A] text-white">

    <div class="max-w-7xl mx-auto px-6 py-14">

        <div class="grid md:grid-cols-2 gap-10 items-center">

            <div>

                <div class="flex items-center gap-3 mb-5">

                    <div class="w-11 h-11 rounded-full bg-white/10 flex items-center justify-center text-[#E7BD91]">
                        <i class="fa-solid fa-bread-slice text-lg"></i>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold">
                            Nuestra Panadería
                        </h3>
                        <p class="text-[10px] uppercase tracking-[0.25em] text-[#D5BCA5]">
                            Hecho con tradición
                        </p>
                    </div>

                </div>

                <p class="text-sm leading-7 text-[#D5C7B9] max-w-md">
                    Elaboramos productos para compartir momentos especiales.
                    Descubrí nuestra variedad y conocé todo lo que tenemos para ofrecerte.
                </p>

            </div>

            <div class="md:text-right">

                <p class="text-xs uppercase tracking-[0.25em] text-[#D5BCA5] mb-4">
                    Navegación
                </p>

                <div class="flex flex-wrap md:justify-end gap-6 text-sm text-[#F0E5DA]">

                    <a href="#inicio" class="hover:text-[#E7BD91] transition">Inicio</a>
                    <a href="#destacados" class="hover:text-[#E7BD91] transition">Destacados</a>
                    <a href="#catalogo" class="hover:text-[#E7BD91] transition">Catálogo</a>

                </div>

            </div>

        </div>

        <div class="border-t border-white/10 mt-12 pt-7 flex flex-col sm:flex-row justify-between gap-3 text-xs text-[#C9B7A7]">

            <p>
                © {{ date('Y') }} Nuestra Panadería. Todos los derechos reservados.
            </p>

            <p>
                Un catálogo hecho con dedicación.
            </p>

        </div>

    </div>

</footer>

@endsection
