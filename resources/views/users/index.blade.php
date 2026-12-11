@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
<div class="space-y-8 pb-24">

    {{-- Encabezado --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="text-sm text-[#A99A8D] mb-2">
                Administración
            </div>

            <h1 class="text-2xl font-semibold text-[#F3EAE0]">
                Usuarios
            </h1>

            <p class="text-sm text-[#A99A8D] mt-1">
                Gestión de usuarios y permisos del sistema.
            </p>
        </div>

        <a
            href="{{ route('users.create') }}"
            class="inline-flex items-center justify-center gap-2 bg-[#B96745] hover:bg-[#C97853] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-black/10 transition"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nuevo usuario
        </a>
    </div>

    {{-- Tabla de usuarios --}}
    <div class="bg-[#2D2621] border border-[#393029] rounded-2xl overflow-hidden shadow-xl">

        <div class="px-6 py-5 border-b border-[#393029] flex items-center justify-between">
            <div>
                <h2 class="text-base font-semibold text-[#F3EAE0]">
                    Usuarios registrados
                </h2>
                <p class="text-xs text-[#A99A8D] mt-1">
                    Administrá las cuentas de acceso a TuPedido.
                </p>
            </div>

            <div class="hidden sm:flex items-center gap-2 text-xs text-[#A99A8D] bg-[#3A3029] border border-[#493D33] rounded-lg px-3 py-2">
                <svg class="w-4 h-4 text-[#D99A55]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-13a4 4 0 11-8 0 4 4 0 018 0zm2 13v-2a4 4 0 00-3-3.87M18 4.13a4 4 0 010 7.75"/>
                </svg>
                {{ $users->total() }} usuarios
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">

                <thead class="bg-[#27211D] text-[#A99A8D]">
                    <tr>
                        <th class="px-6 py-4 text-left font-medium">Usuario</th>
                        <th class="px-6 py-4 text-left font-medium">Email</th>
                        <th class="px-6 py-4 text-left font-medium">Rol</th>
                        <th class="px-6 py-4 text-left font-medium">Estado</th>
                        <th class="px-6 py-4 text-right font-medium">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#393029]">

                    @forelse($users as $user)
                        <tr class="hover:bg-[#362C25] transition">

                            {{-- Usuario --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-[#49352A] border border-[#5A4434] flex items-center justify-center text-[#E8B875] font-semibold uppercase">
                                        {{ mb_substr($user->name, 0, 1) }}
                                    </div>

                                    <span class="font-medium text-[#F3EAE0]">
                                        {{ $user->name }}
                                    </span>
                                </div>
                            </td>

                            {{-- Email --}}
                            <td class="px-6 py-4 text-[#B8A99B]">
                                {{ $user->email }}
                            </td>

                            {{-- Rol --}}
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-medium bg-[#49352A] text-[#E8B875] border border-[#5A4434]">
                                    {{ \App\Models\User::ROLE_LABELS[$user->role] ?? $user->role }}
                                </span>
                            </td>

                            {{-- Estado --}}
                            <td class="px-6 py-4">
                                @php
                                    $statusColors = [
                                        'active' => 'bg-[#66765A]/15 text-[#A8C18C] border-[#66765A]/30',
                                        'inactive' => 'bg-[#5A2925]/30 text-[#E18B7E] border-[#8A4038]/40',
                                        'pending' => 'bg-[#D99A55]/10 text-[#E8B875] border-[#D99A55]/25',
                                    ];
                                @endphp

                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border {{ $statusColors[$user->status] ?? 'bg-[#3A3029] text-[#A99A8D] border-[#493D33]' }}">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                    {{ \App\Models\User::STATUS_LABELS[$user->status] ?? $user->status }}
                                </span>
                            </td>

                            {{-- Acciones --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-4">

                                    {{-- Editar --}}
                                    <a
                                        href="{{ route('users.edit', $user) }}"
                                        class="inline-flex items-center gap-1.5 text-[#D99A55] hover:text-[#E8B875] text-sm font-medium transition"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16.862 4.487l1.687-1.687a2.121 2.121 0 113 3l-9.5 9.5a4 4 0 01-1.69 1.06l-3.05.87.87-3.05a4 4 0 011.06-1.69l7.623-7.623zm0 0L19.5 7.125M19 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6"/>
                                        </svg>
                                        Editar
                                    </a>

                                    {{-- Eliminar / desactivar --}}
                                    @if(auth()->id() === $user->id)

                                        <span
                                            class="inline-flex items-center gap-1.5 text-[#756B63] text-sm cursor-not-allowed"
                                            title="No podés desactivar tu propio usuario"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                            </svg>
                                            Eliminar
                                        </span>

                                    @else

                                        <div x-data>
                                            <form
                                                x-ref="deleteForm{{ $user->id }}"
                                                action="{{ route('users.destroy', $user) }}"
                                                method="POST"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="button"
                                                    @click="$store.modal.show({
                                                        title: 'Desactivar usuario',
                                                        message: '¿Estás seguro de desactivar este usuario? No podrá acceder al sistema.',
                                                        onConfirm: () => $refs.deleteForm{{ $user->id }}.submit()
                                                    })"
                                                    class="inline-flex items-center gap-1.5 text-[#D47B6D] hover:text-[#EF9A8C] text-sm font-medium transition"
                                                >
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 6h18m-2 0l-1 14H6L5 6m4 0V4h6v2m-5 4v6m4-6v6"/>
                                                    </svg>
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>

                                    @endif

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-14 h-14 rounded-2xl bg-[#49352A] flex items-center justify-center mb-4">
                                        <svg class="w-7 h-7 text-[#D99A55]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-13a4 4 0 11-8 0 4 4 0 018 0zm2 13v-2a4 4 0 00-3-3.87M18 4.13a4 4 0 010 7.75"/>
                                        </svg>
                                    </div>

                                    <p class="text-[#F3EAE0] font-medium">
                                        No hay usuarios registrados
                                    </p>

                                    <p class="text-sm text-[#A99A8D] mt-1">
                                        Los usuarios que crees aparecerán en este listado.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

    {{-- Paginación --}}
    @if($users->hasPages())
        <div class="pt-2">
            {{ $users->links() }}
        </div>
    @endif

</div>
@endsection