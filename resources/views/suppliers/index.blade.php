 @extends('layouts.app')

@section('title', 'Proveedores')

@section('content')
<div class="space-y-8 pb-24">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mt-6">
        <div>
            <p class="text-sm text-[#D99A55] font-medium mb-1">Gestión de proveedores</p>
            <h1 class="text-2xl font-semibold text-[#F3EAE0]">Proveedores</h1>
            <p class="text-sm text-[#A99A8D] mt-1">
                Administrá los proveedores de insumos de tu negocio
            </p>
        </div>

        <a
            href="{{ route('suppliers.create') }}"
            class="inline-flex items-center justify-center gap-2 bg-[#B96745] hover:bg-[#C97853]
                   text-[#FFF8F0] px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5"/>
            </svg>
            Nuevo proveedor
        </a>
    </div>

    {{-- TABLA --}}
    <div class="bg-[#2D2621] border border-[#393029] rounded-2xl overflow-hidden">

        <div class="px-5 py-4 border-b border-[#393029]">
            <h2 class="text-sm font-semibold text-[#F3EAE0]">Proveedores registrados</h2>
            <p class="text-xs text-[#A99A8D] mt-1">
                Información de contacto y estado de cada proveedor
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">

                <thead class="bg-[#261F1B] text-[#A99A8D]">
                    <tr>
                        <th class="px-6 py-4 text-left font-medium">Proveedor</th>
                        <th class="px-6 py-4 text-left font-medium">Contacto</th>
                        <th class="px-6 py-4 text-left font-medium">Email</th>
                        <th class="px-6 py-4 text-left font-medium">Dirección</th>
                        <th class="px-6 py-4 text-center font-medium">Estado</th>
                        <th class="px-6 py-4 text-right font-medium">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#393029]">

                    @forelse($suppliers as $supplier)
                        <tr class="hover:bg-[#352C26] transition-colors">

                            {{-- Proveedor --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-[#49352A] flex items-center justify-center shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#D99A55]"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01"/>
                                        </svg>
                                    </div>

                                    <div class="min-w-0">
                                        <p class="font-semibold text-[#F3EAE0]">
                                            {{ $supplier->name }}
                                        </p>
                                        @if($supplier->tax_id)
                                            <p class="text-xs text-[#A99A8D] mt-0.5">
                                                CUIT: {{ $supplier->tax_id }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            {{-- Contacto --}}
                            <td class="px-6 py-4 text-[#C4B5A6]">
                                {{ $supplier->contact_name ?: '—' }}
                            </td>

                            {{-- Email --}}
                            <td class="px-6 py-4 text-[#C4B5A6]">
                                @if($supplier->email)
                                    <span class="block max-w-48 truncate" title="{{ $supplier->email }}">
                                        {{ $supplier->email }}
                                    </span>
                                @else
                                    <span class="text-[#887A6F]">—</span>
                                @endif
                            </td>

                            {{-- Dirección --}}
                            <td class="px-6 py-4 text-[#C4B5A6]">
                                @if($supplier->address)
                                    <span class="block max-w-48 truncate" title="{{ $supplier->address }}">
                                        {{ $supplier->address }}
                                    </span>
                                @else
                                    <span class="text-[#887A6F]">—</span>
                                @endif
                            </td>

                            {{-- Estado --}}
                            <td class="px-6 py-4 text-center">
                                @if($supplier->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full
                                                 text-xs font-semibold bg-[#293D35] text-[#9DC5A7]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#91B99A]"></span>
                                        Activo
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full
                                                 text-xs font-semibold bg-[#492A27] text-[#E49A90]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#D77C70]"></span>
                                        Inactivo
                                    </span>
                                @endif
                            </td>

                            {{-- Acciones --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-4">

                                    <a
                                        href="{{ route('suppliers.edit', $supplier) }}"
                                        class="inline-flex items-center gap-1.5 text-[#D99A55]
                                               hover:text-[#E8B875] text-sm transition-colors"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M16.862 3.487a2.25 2.25 0 013.182 3.182L7.125 19.588 3 21l1.412-4.125L16.862 3.487z"/>
                                        </svg>
                                        Editar
                                    </a>

                                    <div x-data>
                                        <form
                                            x-ref="deleteForm{{ $supplier->id }}"
                                            action="{{ route('suppliers.destroy', $supplier) }}"
                                            method="POST"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="button"
                                                @click="$store.modal.show({
                                                    title: 'Inhabilitar proveedor',
                                                    message: '¿Estás seguro de inhabilitar a {{ addslashes($supplier->name) }}?',
                                                    onConfirm: () => $refs.deleteForm{{ $supplier->id }}.submit()
                                                })"
                                                class="inline-flex items-center gap-1.5 text-[#D77C70]
                                                       hover:text-[#E99B91] text-sm transition-colors"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0H7m2-3h6a1 1 0 011 1v1H8V5a1 1 0 011-1z"/>
                                                </svg>
                                                Inhabilitar
                                            </button>
                                        </form>
                                    </div>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-12 h-12 rounded-xl bg-[#3A3029] flex items-center justify-center mb-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-[#A99A8D]"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/>
                                        </svg>
                                    </div>
                                    <p class="text-sm font-medium text-[#F3EAE0]">
                                        No hay proveedores registrados
                                    </p>
                                    <p class="text-xs text-[#A99A8D] mt-1">
                                        Los proveedores que registres aparecerán aquí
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
    @if(method_exists($suppliers, 'links'))
        <div>
            {{ $suppliers->links() }}
        </div>
    @endif

</div>
@endsection