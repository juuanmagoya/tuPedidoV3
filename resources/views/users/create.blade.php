@extends('layouts.app')

@section('title', 'Nuevo usuario')

@section('content')
<div class="max-w-3xl space-y-8">

    {{-- Encabezado --}}
    <div>
        <div class="flex items-center gap-2 text-sm text-[#A99A8D] mb-2">
            <a href="{{ route('users.index') }}" class="hover:text-[#E8B875] transition">
                Usuarios
            </a>
            <span>/</span>
            <span class="text-[#D99A55]">Nuevo usuario</span>
        </div>

        <h1 class="text-2xl font-semibold text-[#F3EAE0]">
            Nuevo usuario
        </h1>

        <p class="text-sm text-[#A99A8D] mt-1">
            Creá una nueva cuenta de acceso al sistema.
        </p>
    </div>

    <div x-data>
        <form
            x-ref="form"
            method="POST"
            action="{{ route('users.store') }}"
            class="bg-[#2D2621] border border-[#393029] rounded-2xl shadow-xl overflow-hidden"
        >
            @csrf

            <div class="p-6 sm:p-8 space-y-6">

                {{-- Introducción --}}
                <div class="flex items-center gap-3 pb-4 border-b border-[#493D33]">
                    <div class="w-10 h-10 rounded-xl bg-[#49352A] flex items-center justify-center">
                        <svg class="w-5 h-5 text-[#D99A55]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-13a4 4 0 11-8 0 4 4 0 018 0zm2 13v-2a4 4 0 00-3-3.87M18 4.13a4 4 0 010 7.75"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-base font-semibold text-[#F3EAE0]">
                            Datos de la cuenta
                        </h2>
                        <p class="text-xs text-[#A99A8D] mt-0.5">
                            Ingresá la información y las credenciales del usuario.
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
                        value="{{ old('name') }}"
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

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-[#E8DCCF] mb-2">
                        Email <span class="text-[#D99A55]">*</span>
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        placeholder="usuario@ejemplo.com"
                        @class([
                            'w-full bg-[#3A3029] border rounded-xl px-4 py-3 text-sm text-[#F3EAE0]',
                            'placeholder-[#8F8074] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition',
                            'border-red-500' => $errors->has('email'),
                            'border-[#493D33]' => !$errors->has('email'),
                        ])
                    >

                    @error('email')
                        <p class="text-xs text-red-400 mt-2">{{ $message }}</p>
                    @enderror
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
                        <option value="" class="bg-[#2D2621]">Seleccionar rol</option>

                        @foreach($roles as $value => $label)
                            <option value="{{ $value }}" @selected(old('role') === $value) class="bg-[#2D2621]">
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    @error('role')
                        <p class="text-xs text-red-400 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Contraseñas --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    {{-- Contraseña --}}
                    <div>
                        <label for="password" class="block text-sm font-medium text-[#E8DCCF] mb-2">
                            Contraseña <span class="text-[#D99A55]">*</span>
                        </label>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            placeholder="Ingresá una contraseña"
                            @class([
                                'w-full bg-[#3A3029] border rounded-xl px-4 py-3 text-sm text-[#F3EAE0]',
                                'placeholder-[#8F8074] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition',
                                'border-red-500' => $errors->has('password'),
                                'border-[#493D33]' => !$errors->has('password'),
                            ])
                        >

                        @error('password')
                            <p class="text-xs text-red-400 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Confirmar contraseña --}}
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-[#E8DCCF] mb-2">
                            Confirmar contraseña <span class="text-[#D99A55]">*</span>
                        </label>

                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            placeholder="Repetí la contraseña"
                            class="w-full bg-[#3A3029] border border-[#493D33] rounded-xl px-4 py-3 text-sm text-[#F3EAE0] placeholder-[#8F8074] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition"
                        >
                    </div>

                </div>

                {{-- Información de estado --}}
                <div class="flex items-start gap-3 bg-[#49352A]/40 border border-[#D99A55]/25 rounded-xl p-4">
                    <svg class="w-5 h-5 text-[#E8B875] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>

                    <div>
                        <p class="text-sm font-semibold text-[#E8B875]">
                            Estado inicial: Pendiente
                        </p>
                        <p class="text-xs text-[#C4B5A6] mt-1">
                            El usuario será creado con estado pendiente y no podrá acceder al sistema hasta que su cuenta sea habilitada.
                        </p>
                    </div>
                </div>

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
                        title: 'Confirmar creación',
                        message: '¿Deseás crear este usuario?',
                        onConfirm: () => $refs.form.submit()
                    })"
                    class="inline-flex items-center justify-center gap-2 bg-[#B96745] hover:bg-[#C97853] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-black/10 transition"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Crear usuario
                </button>

            </div>

        </form>
    </div>

</div>
@endsection