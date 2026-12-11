 
@props([
    'items',
    'title' => 'Stock bajo',
    'entity' => 'ítem'
])

@if($items->isNotEmpty())
    <div
        x-data="{ open: true }"
        x-show="open"
        x-transition.opacity.duration.200ms
        class="relative overflow-hidden rounded-2xl border border-[#704139] bg-[#30231F] shadow-sm"
    >
        {{-- Indicador lateral --}}
        <div class="absolute left-0 top-0 bottom-0 w-1 bg-[#C97853]"></div>

        <div class="p-5 pl-6">
            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-5">

                {{-- Encabezado --}}
                <div class="flex items-start gap-3 min-w-0">
                    <div class="w-11 h-11 shrink-0 rounded-xl bg-[#492A27] flex items-center justify-center">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5 text-[#E18B7E]"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 9v4m0 4h.01M10.3 3.86L1.82 18.5A2 2 0 003.55 21h16.9a2 2 0 001.73-2.5L13.7 3.86a2 2 0 00-3.4 0z"
                            />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-sm font-semibold text-[#F3EAE0]">
                                {{ $title }}
                            </h2>

                            <span class="inline-flex items-center justify-center min-w-6 h-6 px-2 rounded-full bg-[#492A27] text-[#E18B7E] text-xs font-bold">
                                {{ $items->count() }}
                            </span>
                        </div>

                        <p class="text-sm text-[#C4B5A6] mt-1">
                            {{ $items->count() }}
                            {{ $entity }}{{ $items->count() === 1 ? '' : 's' }}
                            {{ $items->count() === 1 ? 'tiene' : 'tienen' }}
                            stock igual o inferior al mínimo establecido.
                        </p>
                    </div>
                </div>

                {{-- Cerrar --}}
                <button
                    type="button"
                    @click="open = false"
                    aria-label="Cerrar alerta de stock bajo"
                    class="absolute top-4 right-4 lg:static shrink-0 w-8 h-8 rounded-lg flex items-center justify-center text-[#A99A8D] hover:text-[#F3EAE0] hover:bg-[#49352A] transition-colors"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-4 h-4"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/>
                    </svg>
                </button>
            </div>

            {{-- Productos con stock bajo --}}
            <div class="mt-5 pt-4 border-t border-[#49352A]">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#A99A8D] mb-3">
                    Elementos que requieren reposición
                </p>

                <div class="flex flex-wrap gap-2">
                    @foreach($items as $item)
                        <span class="inline-flex items-center gap-2 rounded-lg border border-[#604039] bg-[#3A2B26] px-3 py-2 text-sm text-[#E8DCCF]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#D77C70] shrink-0"></span>

                            <span class="font-medium">
                                {{ $item->name }}
                            </span>

                            <span class="text-[#E18B7E] font-semibold tabular-nums">
                                {{ rtrim(rtrim(number_format($item->stock, 3, '.', ''), '0'), '.') }}
                                {{ $item->unit }}
                            </span>
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endif