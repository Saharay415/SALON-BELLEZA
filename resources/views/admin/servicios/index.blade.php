<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Administracion de servicios</h2>
            <a href="{{ route('admin.servicios.create') }}" class="rounded-full bg-pink-600 px-4 py-2 text-sm font-semibold text-white hover:bg-pink-700">
                Nuevo servicio
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 rounded-2xl bg-green-100 px-4 py-3 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-3xl bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-pink-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-pink-700">ID</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-pink-700">Nombre</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-pink-700">Precio</th>
                                <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-pink-700">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($servicios as $servicio)
                                <tr>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $servicio->id }}</td>
                                    <td class="px-6 py-4 font-medium text-gray-900">{{ $servicio->nombre }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">$ {{ number_format($servicio->precio, 2, ',', '.') }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.servicios.edit', $servicio) }}" class="rounded-full bg-amber-400 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-500">
                                                Editar
                                            </a>
                                            <form action="{{ route('admin.servicios.destroy', $servicio) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-full bg-red-500 px-4 py-2 text-sm font-semibold text-white hover:bg-red-600">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-gray-500">No hay servicios registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6">
                {{ $servicios->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
