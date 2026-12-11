@extends('layouts.app')

@section('title', 'Editar usuario')

@section('content')
<div class="max-w-3xl space-y-8">

    {{-- Encabezado --}}
    <div>
        <div class="flex items-center gap-2 text-sm text-[#A99A8D] mb-2">
            <a href="{{ route('users.index') }}" class="hover:text-[#E8B875] transition">
                Usuarios
            </a>
            <span>/</span>
            <span class="text-[#D99A55]">Editar usuario</span>
        </div>

        <h1 class="text-2xl font-semibold text-[#F3EAE0]">
            Editar usuario
        </h1>

        <p class="text-sm text-[#A99A8D] mt-1">
            Modificá los datos, permisos y estado de la cuenta.
        </p>
    </div>

    {{-- Mensaje de error general --}}
    @if(session('error'))
        <div class="flex items-start gap-3 bg-[#5A2925]/25 border border-[#8A4038]/50 text-[#E18B7E] px-4 py-3 rounded-xl">
            <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>

            <p class="text-sm">{{ session('error') }}</p>
        </div>
    @endif

    {{-- Errores de validación --}}
    @if($errors->any())
        <div class="bg-[#5A2925]/25 border border-[#8A4038]/50 text-[#E18B7E] px-4 py-3 rounded-xl">
            <p class="text-sm font-semibold mb-2">
                Revisá los siguientes datos:
            </p>

            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div x-data>
        <form
            x-ref="form"
            method="POST"
            action="{{ route('users.update', $user) }}"
            class="bg-[#2D2621] border border-[#393029] rounded-2xl shadow-xl overflow-hidden"
        >
            @csrf
            @method('PUT')

            <div class="p-6 sm:p-8 space-y-6">

                {{-- Introducción --}}
                <div class="flex items-center gap-3 pb-4 border-b border-[#493D33]">
                    <div class="w-10 h-10 rounded-xl bg-[#49352A] flex items-center justify-center">
                        <svg class="w-5 h-5 text-[#D99A55]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16.862 4.487l1.687-1.687a2.121 2.121 0 113 3l-9.5 9.5a4 4 0 01-1.69 1.06l-3.05.87.87-3.05a4 4 0 011.06-1.69l7.623-7.623zM19 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-base font-semibold text-[#F3EAE0]">
                            Configuración de la cuenta
                        </h2>
                        <p class="text-xs text-[#A99A8D] mt-0.5">
                            Actualizá la información y los permisos del usuario.
                        </p>
                    </div>
                </div>

                {{-- Nombre --}}
                <div>
                    <label for="name" class="block text-sm font-medium text-[#E8DCCF] mb-2">
                        Nombre <span class="text-[#D99A55]">*</span>
                    </label>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                        placeholder="Nombre completo"
                        @class([
                            'w-full bg-[#3A3029] border rounded-xl px-4 py-3 text-sm text-[#F3EAE0]',
                            'placeholder-[#8F8074] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition',
                            'border-red-500' => $errors->has('name'),
                            'border-[#493D33]' => !$errors->has('name'),
                        ])
                    >

                    @error('name')
                        <p class="text-xs text-red-400 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email solo lectura --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-[#E8DCCF] mb-2">
                        Email
                    </label>

                    <div class="relative">
                        <input
                            id="email"
                            type="email"
                            value="{{ $user->email }}"
                            disabled
                            class="w-full bg-[#27211D] border border-[#393029] rounded-xl px-4 py-3 pr-11 text-sm text-[#8F8074] cursor-not-allowed"
                        >

                        <svg class="w-4 h-4 text-[#756B63] absolute right-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4m-2 0h12v10H6V11z"/>
                        </svg>
                    </div>

                    <p class="text-xs text-[#8F8074] mt-2">
                        El email no puede modificarse desde esta sección.
                    </p>
                </div>

                {{-- Rol --}}
                <div>
                    <label for="role" class="block text-sm font-medium text-[#E8DCCF] mb-2">
                        Rol <span class="text-[#D99A55]">*</span>
                    </label>

                    <select
                        id="role"
                        name="role"
                        required
                        @class([
                            'w-full bg-[#3A3029] border rounded-xl px-4 py-3 text-sm text-[#F3EAE0]',
                            'focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition',
                            'border-red-500' => $errors->has('role'),
                            'border-[#493D33]' => !$errors->has('role'),
                        ])
                    >
                        @foreach($roles as $value => $label)
                            <option value="{{ $value }}" @selected(old('role', $user->role) === $value) class="bg-[#2D2621]">
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    @error('role')
                        <p class="text-xs text-red-400 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Estado --}}
                <div>
                    <label for="status" class="block text-sm font-medium text-[#E8DCCF] mb-2">
                        Estado <span class="text-[#D99A55]">*</span>
                    </label>

                    <select
                        id="status"
                        name="status"
                        required
                        @class([
                            'w-full bg-[#3A3029] border rounded-xl px-4 py-3 text-sm text-[#F3EAE0]',
                            'focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition',
                            'border-red-500' => $errors->has('status'),
                            'border-[#493D33]' => !$errors->has('status'),
                        ])
                    >
                        @foreach($statuses as $value => $label)

                            {{-- No permitir volver a pending si ya no está en pending --}}
                            @if($value === \App\Models\User::STATUS_PENDING && $user->status !== \App\Models\User::STATUS_PENDING)
                                <option value="{{ $value }}" disabled class="bg-[#2D2621] text-[#756B63]">
                                    {{ $label }} (no se puede volver a pendiente)
                                </option>
                            @else
                                <option value="{{ $value }}" @selected(old('status', $user->status) === $value) class="bg-[#2D2621]">
                                    {{ $label }}
                                </option>
                            @endif

                        @endforeach
                    </select>

                    @error('status')
                        <p class="text-xs text-red-400 mt-2">{{ $message }}</p>
                    @enderror

                    @if($user->status !== \App\Models\User::STATUS_PENDING)
                        <p class="flex items-start gap-2 text-xs text-[#E8B875] mt-3">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                            </svg>
                            Un usuario activo o inactivo no puede volver al estado pendiente.
                        </p>
                    @endif
                </div>

                {{-- Advertencia si edita su propio usuario --}}
                @if($user->id === auth()->id())
                    <div class="flex items-start gap-3 bg-[#49352A]/40 border border-[#D99A55]/25 rounded-xl p-4">
                        <svg class="w-5 h-5 text-[#E8B875] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                        </svg>

                        <div>
                            <p class="text-sm font-semibold text-[#E8B875]">
                                Estás editando tu propia cuenta
                            </p>
                            <p class="text-xs text-[#C4B5A6] mt-1">
                                No podés desactivar tu propio usuario.
                            </p>
                        </div>
                    </div>
                @endif

            </div>

            {{-- Acciones --}}
            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 px-6 sm:px-8 py-5 bg-[#27211D] border-t border-[#393029]">

                <a
                    href="{{ route('users.index') }}"
                    class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-[#493D33] text-[#C4B5A6] text-sm font-medium hover:bg-[#3A3029] hover:text-[#F3EAE0] transition"
                >
                    Cancelar
                </a>

                <button
                    type="button"
                    @click="$store.modal.show({
                        title: 'Confirmar cambios',
                        message: '¿Deseás guardar los cambios del usuario?',
                        onConfirm: () => $refs.form.submit()
                    })"
                    class="inline-flex items-center justify-center gap-2 bg-[#B96745] hover:bg-[#C97853] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-black/10 transition"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Guardar cambios
                </button>

            </div>

        </form>
    </div>

</div>
@endsection