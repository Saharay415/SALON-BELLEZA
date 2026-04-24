<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mis citas</h2>
            <a href="{{ route('citas.create') }}" class="rounded-full bg-pink-600 px-4 py-2 text-sm font-semibold text-white hover:bg-pink-700">
                Reservar cita
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 rounded-2xl bg-green-100 px-4 py-3 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="space-y-4">
                @forelse($citas as $cita)
                    <article class="flex flex-col gap-4 rounded-3xl bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $cita->servicio->nombre }}</h3>
                            <p class="mt-1 text-sm text-gray-500">Fecha: {{ $cita->fecha }} | Hora: {{ $cita->hora }}</p>
                            <span class="mt-3 inline-flex rounded-full px-3 py-1 text-xs font-semibold
                                {{ $cita->estado === 'confirmada' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $cita->estado === 'pendiente' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $cita->estado === 'cancelada' ? 'bg-red-100 text-red-700' : '' }}">
                                {{ ucfirst($cita->estado) }}
                            </span>
                        </div>

                        <form action="{{ route('citas.destroy', $cita) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-full bg-red-500 px-4 py-2 text-sm font-semibold text-white hover:bg-red-600">
                                Cancelar
                            </button>
                        </form>
                    </article>
                @empty
                    <div class="rounded-3xl bg-white p-10 text-center text-gray-500 shadow-sm">
                        No tienes citas registradas todavia.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
