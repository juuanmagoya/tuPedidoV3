@extends('layouts.app')

@section('title', 'Nuevo producto')

@section('content')
<div class="max-w-4xl mx-auto px-4 space-y-6 mt-6">

    {{-- HEADER --}}
    <div>
        <p class="text-sm text-[#D99A55] font-medium mb-1">Inventario</p>
        <h1 class="text-2xl font-semibold text-[#F3EAE0]">Nuevo producto</h1>
        <p class="text-sm text-[#A99A8D] mt-1">
            Registrá un nuevo producto en el catálogo
        </p>
    </div>

    {{-- FORMULARIO --}}
    <form
        x-ref="form"
        method="POST"
        action="{{ route('products.store') }}"
        enctype="multipart/form-data"
        class="bg-[#2D2621] border border-[#393029] rounded-2xl overflow-hidden"
    >
        @csrf

        @include('products._form')
    </form>

</div>
@endsection