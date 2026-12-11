@extends('layouts.app')

@section('title', 'Editar Insumo')

@section('content')
<div class="mx-auto max-w-4xl space-y-6 pb-24">

    <!-- HEADER -->
    <div class="mt-10">
        <a href="{{ route('inputs.index') }}"
           class="mb-4 inline-flex items-center gap-2 text-sm text-[#A99A8D] transition hover:text-[#D99A55]">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-4 w-4"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            Volver a insumos
        </a>

        <h1 class="text-2xl font-semibold text-[#F3EAE0]">
            Editar insumo
        </h1>
        <p class="mt-1 text-sm text-[#A99A8D]">
            Modifica la información del insumo seleccionado.
        </p>
    </div>

    <!-- FORMULARIO -->
    <form
        x-ref="form"
        method="POST"
        action="{{ route('inputs.update', $input) }}"
        class="space-y-6 rounded-xl border border-[#393029] bg-[#2D2621] p-6 sm:p-8"
    >
        @csrf
        @method('PUT')

        @include('inputs._form')
    </form>

</div>
@endsection