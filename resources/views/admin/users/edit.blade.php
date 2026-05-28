<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Usuario') }}: {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.users.update', $user) }}">
                    @csrf @method('PUT')
                    <div class="mb-4">
                        <label>Usuario</label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" required>
                        @error('username') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-4">
                        <label>Nombre</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-4">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-4">
                        <label>Contraseña (dejar en blanco para no cambiar)</label>
                        <input type="password" name="password">
                    </div>
                    <div class="mb-4">
                        <label>Confirmar contraseña</label>
                        <input type="password" name="password_confirmation">
                    </div>
                    <div class="mb-4">
                        <label>Rol</label>
                        <select name="role">
                            <option value="user" {{ $user->role=='user' ? 'selected' : '' }}>Usuario regular</option>
                            <option value="admin" {{ $user->role=='admin' ? 'selected' : '' }}>Administrador</option>
                        </select>
                    </div>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Actualizar</button>
                    <a href="{{ route('admin.users.index') }}" class="ml-2">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>