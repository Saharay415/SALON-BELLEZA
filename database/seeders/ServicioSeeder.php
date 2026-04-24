<?php

namespace Database\Seeders;

use App\Models\Servicio;
use Illuminate\Database\Seeder;

class ServicioSeeder extends Seeder
{
    public function run(): void
    {
        $servicios = [
            ['nombre' => 'Corte de Cabello Mujer', 'precio' => 90.00],
            ['nombre' => 'Corte de Cabello Hombre', 'precio' => 80.00],
            ['nombre' => 'Peinado Mujer', 'precio' => 80.00],
            ['nombre' => 'Peinado Hombre', 'precio' => 60.00],
            ['nombre' => 'Corte de Cabello Nino', 'precio' => 60.00],
            ['nombre' => 'Corte de Barba', 'precio' => 60.00],
            ['nombre' => 'Tinte', 'precio' => 300.00],
            ['nombre' => 'Unas', 'precio' => 400.00],
            ['nombre' => 'Lavado de Cabello', 'precio' => 50.00],
            ['nombre' => 'Tratamiento Capilar', 'precio' => 150.00],
        ];

        foreach ($servicios as $servicio) {
            Servicio::updateOrCreate(
                ['nombre' => $servicio['nombre']],
                ['precio' => $servicio['precio']]
            );
        }
    }
}
