<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Panel principal
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 rounded-2xl bg-green-100 px-4 py-3 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <p class="text-sm font-semibold uppercase tracking-wide text-pink-500">Cuenta</p>
                    <h3 class="mt-3 text-2xl font-bold text-gray-900">{{ auth()->user()->nombre_completo }}</h3>
                    <p class="mt-2 text-sm text-gray-500">{{ auth()->user()->admin ? 'Administrador' : 'Cliente' }}</p>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <p class="text-sm font-semibold uppercase tracking-wide text-pink-500">Reservas</p>
                    <h3 class="mt-3 text-2xl font-bold text-gray-900">Gestiona tus citas</h3>
                    <a href="{{ route('citas.index') }}" class="mt-4 inline-block rounded-full bg-pink-600 px-4 py-2 text-sm font-semibold text-white hover:bg-pink-700">
                        Ver mis citas
                    </a>
                </div>

                @if(auth()->user()->isAdmin())
                    <div class="rounded-3xl bg-white p-6 shadow-sm">
                        <p class="text-sm font-semibold uppercase tracking-wide text-pink-500">Administrador</p>
                        <h3 class="mt-3 text-2xl font-bold text-gray-900">Gestionar servicios</h3>
                        <a href="{{ route('admin.servicios.index') }}" class="mt-4 inline-block rounded-full bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">
                            Abrir panel admin
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
