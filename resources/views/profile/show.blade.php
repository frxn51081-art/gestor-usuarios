<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mi Perfil') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <dl class="space-y-2">
                    <dt class="font-semibold">Nombre:</dt>
                    <dd>{{ $user->name }}</dd>
                    <dt class="font-semibold">Usuario:</dt>
                    <dd>{{ $user->username }}</dd>
                    <dt class="font-semibold">Email:</dt>
                    <dd>{{ $user->email }}</dd>
                    <dt class="font-semibold">Rol:</dt>
                    <dd>{{ ucfirst($user->role) }}</dd>
                    <dt class="font-semibold">Fecha de registro:</dt>
                    <dd>{{ $user->created_at->format('d/m/Y H:i') }}</dd>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>