@extends('layouts.app')

@section('title', 'Detalle de Producción')

@section('content')
<div class="mx-auto max-w-5xl space-y-8 pb-24">

    <!-- Header -->
    <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a
                href="{{ route('productions.index') }}"
                class="mb-4 inline-flex items-center gap-2 text-sm text-[#A99A8D] transition hover:text-[#D99A55]"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                Volver a producciones
            </a>

            <h1 class="text-2xl font-semibold text-[#F3EAE0]">
                Producción {{ $production->code }}
            </h1>
            <p class="mt-1 text-sm text-[#A99A8D]">
                Detalle de la producción registrada.
            </p>
        </div>

        @if($production->status !== 'cancelled')
            <a
                href="{{ route('productions.edit', $production->id) }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#493D33] px-4 py-2.5 text-sm font-medium text-[#D99A55] transition hover:bg-[#3A3029] hover:text-[#E8B875]"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 3.487a2.25 2.25 0 013.182 3.182L7.125 19.588 3 21l1.412-4.125L16.862 3.487z" />
                </svg>
                Editar producción
            </a>
        @endif
    </div>

    <!-- Resumen -->
    <section class="overflow-hidden rounded-xl border border-[#393029] bg-[#2D2621]">

        <div class="border-b border-[#393029] px-6 py-5">
            <h2 class="text-sm font-semibold text-[#F3EAE0]">Resumen de producción</h2>
            <p class="mt-1 text-xs text-[#A99A8D]">
                Información general del registro.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2 lg:grid-cols-4">

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-[#887A6F]">
                    Código
                </p>
                <p class="mt-2 text-sm font-semibold text-[#D99A55]">
                    {{ $production->code }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-[#887A6F]">
                    Fecha
                </p>
                <p class="mt-2 text-sm font-medium text-[#F3EAE0]">
                    {{ $production->production_date }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-[#887A6F]">
                    Estado
                </p>

                <div class="mt-2">
                    @if($production->status === 'draft')
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#8A6333] bg-[#49352A] px-3 py-1 text-xs font-medium text-[#E8B875]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#D99A55]"></span>
                            Borrador
                        </span>
                    @elseif($production->status === 'confirmed')
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#536548] bg-[#303B2C] px-3 py-1 text-xs font-medium text-[#A9C18F]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#91A978]"></span>
                            Confirmada
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#704139] bg-[#492A27] px-3 py-1 text-xs font-medium text-[#E18B7E]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#C97853]"></span>
                            Cancelada
                        </span>
                    @endif
                </div>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-[#887A6F]">
                    Registrado por
                </p>
                <p class="mt-2 text-sm font-medium text-[#F3EAE0]">
                    {{ $production->creator->name ?? '—' }}
                </p>
            </div>

        </div>
    </section>

    <!-- Insumos consumidos -->
    <section class="overflow-hidden rounded-xl border border-[#393029] bg-[#2D2621]">

        <div class="flex items-center gap-3 border-b border-[#393029] px-6 py-5">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#49352A] text-[#D99A55]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M6 7V5h12v2m-12 0l1 13h10l1-13M10 11v5m4-5v5" />
                </svg>
            </div>
            <div>
                <h2 class="text-sm font-semibold text-[#F3EAE0]">Insumos consumidos</h2>
                <p class="mt-0.5 text-xs text-[#A99A8D]">
                    Materias primas utilizadas durante la producción.
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[500px] text-sm">

                <thead class="bg-[#211C19] text-xs uppercase tracking-wide text-[#A99A8D]">
                    <tr>
                        <th class="px-6 py-3 text-left font-medium">Insumo</th>
                        <th class="px-6 py-3 text-right font-medium">Cantidad utilizada</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#393029]">
                    @forelse($production->inputs as $row)
                        <tr class="transition hover:bg-[#352D27]">
                            <td class="px-6 py-4 font-medium text-[#F3EAE0]">
                                {{ $row->input->name }}
                            </td>

                            <td class="px-6 py-4 text-right text-[#C4B5A6]">
                                {{ rtrim(rtrim(number_format($row->quantity_used, 3, '.', ''), '0'), '.') }}
                                <span class="text-[#A99A8D]">{{ $row->unit }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="px-6 py-8 text-center text-sm text-[#A99A8D]">
                                No hay insumos registrados para esta producción.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </section>

    <!-- Productos generados -->
    <section class="overflow-hidden rounded-xl border border-[#393029] bg-[#2D2621]">

        <div class="flex items-center gap-3 border-b border-[#393029] px-6 py-5">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#49352A] text-[#D99A55]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9-5 9 5v8l-9 5-9-5V8z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 5 9-5M12 13v8M7.5 5.5l9 5" />
                </svg>
            </div>
            <div>
                <h2 class="text-sm font-semibold text-[#F3EAE0]">Productos generados</h2>
                <p class="mt-0.5 text-xs text-[#A99A8D]">
                    Productos obtenidos como resultado de la producción.
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[500px] text-sm">

                <thead class="bg-[#211C19] text-xs uppercase tracking-wide text-[#A99A8D]">
                    <tr>
                        <th class="px-6 py-3 text-left font-medium">Producto</th>
                        <th class="px-6 py-3 text-right font-medium">Cantidad producida</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#393029]">
                    @forelse($production->products as $row)
                        <tr class="transition hover:bg-[#352D27]">
                            <td class="px-6 py-4 font-medium text-[#F3EAE0]">
                                {{ $row->product->name }}
                            </td>

                            <td class="px-6 py-4 text-right text-[#C4B5A6]">
                                {{ rtrim(rtrim(number_format($row->quantity_produced, 3, '.', ''), '0'), '.') }}
                                <span class="text-[#A99A8D]">{{ $row->unit }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="px-6 py-8 text-center text-sm text-[#A99A8D]">
                                No hay productos registrados para esta producción.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </section>

</div>
@endsection