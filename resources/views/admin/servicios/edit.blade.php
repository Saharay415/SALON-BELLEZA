<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar servicio</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-white p-8 shadow-sm">
                @if($errors->any())
                    <div class="mb-6 rounded-2xl bg-red-100 px-4 py-3 text-red-700">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('admin.servicios.update', $servicio) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="nombre" class="block text-sm font-semibold text-gray-700">Nombre</label>
                        <input id="nombre" type="text" name="nombre" value="{{ old('nombre', $servicio->nombre) }}" class="mt-2 w-full rounded-2xl border-gray-300 focus:border-pink-500 focus:ring-pink-500" required>
                    </div>

                    <div>
                        <label for="precio" class="block text-sm font-semibold text-gray-700">Precio</label>
                        <input id="precio" type="number" name="precio" value="{{ old('precio', $servicio->precio) }}" step="0.01" min="0" class="mt-2 w-full rounded-2xl border-gray-300 focus:border-pink-500 focus:ring-pink-500" required>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="rounded-full bg-pink-600 px-5 py-3 font-semibold text-white hover:bg-pink-700">
                            Actualizar servicio
                        </button>
                        <a href="{{ route('admin.servicios.index') }}" class="rounded-full bg-gray-100 px-5 py-3 font-semibold text-gray-700 hover:bg-gray-200">
                            Volver
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
