 @extends('layouts.app')

@section('title', 'Editar proveedor')

@section('content')
<div class="max-w-4xl mx-auto space-y-7 pb-24">

    {{-- HEADER --}}
    <div class="mt-6">
        <a href="{{ route('suppliers.index') }}"
           class="inline-flex items-center gap-2 text-sm text-[#A99A8D] hover:text-[#D99A55] transition-colors mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            Volver a proveedores
        </a>

        <p class="text-sm text-[#D99A55] font-medium mb-1">Gestión de proveedores</p>
        <h1 class="text-2xl font-semibold text-[#F3EAE0]">
            Editar proveedor
        </h1>
        <p class="text-sm text-[#A99A8D] mt-1">
            Modificá la información de {{ $supplier->name }}
        </p>
    </div>

    {{-- FORMULARIO --}}
    <form
        x-ref="form"
        action="{{ route('suppliers.update', $supplier) }}"
        method="POST"
        class="bg-[#2D2621] border border-[#393029] rounded-2xl overflow-hidden"
    >
        @csrf
        @method('PUT')

        @include('suppliers._form', ['supplier' => $supplier])

    </form>
</div>
@endsection