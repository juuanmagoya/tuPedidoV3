@extends('layouts.app')

@section('title', 'Editar producto')

@section('content')

\<div class="max-w-4xl mx-auto px-4 space-y-6 mt-6">

```
{{-- HEADER --}}
<div>
    <p class="text-sm text-[#D99A55] font-medium mb-1">Inventario</p>
    <h1 class="text-2xl font-semibold text-[#F3EAE0]">Editar producto</h1>
    <p class="text-sm text-[#A99A8D] mt-1">
        Modificá la información de {{ $product->name }}
    </p>
</div>

{{-- FORMULARIO --}}
<form
    x-ref="form"
    method="POST"
    action="{{ route('products.update', $product) }}"
    enctype="multipart/form-data"
    class="bg-[#2D2621] border border-[#393029] rounded-2xl overflow-hidden"
>
    @csrf
    @method('PUT')

    @include('products._form')
</form>
```

\</div> @endsection
