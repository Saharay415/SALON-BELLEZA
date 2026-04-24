<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reservar cita</h2>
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

                <form action="{{ route('citas.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label for="servicio_id" class="block text-sm font-semibold text-gray-700">Servicio</label>
                        <select id="servicio_id" name="servicio_id" class="mt-2 w-full rounded-2xl border-gray-300 focus:border-pink-500 focus:ring-pink-500" required>
                            <option value="">Selecciona un servicio</option>
                            @foreach($servicios as $servicio)
                                <option value="{{ $servicio->id }}" @selected(old('servicio_id') == $servicio->id)>
                                    {{ $servicio->nombre }} - $ {{ number_format($servicio->precio, 2, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="fecha" class="block text-sm font-semibold text-gray-700">Fecha</label>
                        <input id="fecha" type="date" name="fecha" value="{{ old('fecha') }}" class="mt-2 w-full rounded-2xl border-gray-300 focus:border-pink-500 focus:ring-pink-500" required>
                    </div>

                    <div>
                        <label for="hora" class="block text-sm font-semibold text-gray-700">Hora</label>
                        <input id="hora" type="time" name="hora" value="{{ old('hora') }}" class="mt-2 w-full rounded-2xl border-gray-300 focus:border-pink-500 focus:ring-pink-500" required>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="rounded-full bg-pink-600 px-5 py-3 font-semibold text-white hover:bg-pink-700">
                            Guardar cita
                        </button>
                        <a href="{{ route('citas.index') }}" class="rounded-full bg-gray-100 px-5 py-3 font-semibold text-gray-700 hover:bg-gray-200">
                            Volver
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
