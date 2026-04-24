<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salon Belleza</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-b from-rose-50 via-white to-pink-100 text-gray-800">
    <header class="bg-pink-600 text-white">
        <div class="max-w-6xl mx-auto px-6 py-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-pink-100">Salon Belleza</p>
                <h1 class="text-4xl font-bold mt-2">Reserva servicios de belleza en minutos</h1>
                <p class="mt-3 text-pink-50 max-w-2xl">Prototipo funcional con autenticacion, roles, gestion de servicios y reserva de citas.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('login') }}" class="rounded-full bg-white px-5 py-3 font-semibold text-pink-600 shadow hover:bg-pink-50">
                    Iniciar sesion
                </a>
                <a href="{{ route('register') }}" class="rounded-full border border-pink-200 px-5 py-3 font-semibold text-white hover:bg-pink-700">
                    Registrarse
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-16">
        <section class="grid gap-6 md:grid-cols-3">
            <article class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-pink-100">
                <h2 class="text-lg font-semibold text-pink-600">Servicios publicados</h2>
                <p class="mt-2 text-sm text-gray-600">Listado publico de servicios disponible para cualquier visitante.</p>
            </article>
            <article class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-pink-100">
               
            </article>
            <article class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-pink-100">
                <h2 class="text-lg font-semibold text-pink-600">Seguridad basica</h2>
                <p class="mt-2 text-sm text-gray-600">Hash de contraseñas, validacion del servidor, sesiones y escape automatico en Blade.</p>
            </article>
        </section>

        <section class="mt-16">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-pink-500">Catalogo</p>
                    <h2 class="mt-2 text-3xl font-bold">Servicios disponibles</h2>
                </div>
                <a href="{{ route('register') }}" class="hidden sm:inline-block rounded-full bg-pink-600 px-5 py-3 text-sm font-semibold text-white hover:bg-pink-700">
                    Crear cuenta
                </a>
            </div>

            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($servicios as $servicio)
                    <article class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-pink-100 transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="inline-flex rounded-full bg-pink-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-pink-600">
                            Servicio
                        </div>
                        <h3 class="mt-4 text-xl font-semibold">{{ $servicio->nombre }}</h3>
                        <p class="mt-3 text-sm text-gray-500">Atencion profesional con enfoque en comodidad, imagen y bienestar.</p>
                        <p class="mt-6 text-2xl font-bold text-pink-600">$ {{ number_format($servicio->precio, 2, ',', '.') }}</p>
                    </article>
                @empty
                    <div class="rounded-3xl bg-white p-8 text-center text-gray-500 shadow-sm ring-1 ring-pink-100 sm:col-span-2 lg:col-span-3">
                        Aun no hay servicios registrados.
                    </div>
                @endforelse
            </div>
        </section>
    </main>
</body>
</html>
