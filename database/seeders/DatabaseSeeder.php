<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call(ServicioSeeder::class);

        User::updateOrCreate(
            ['email' => 'admin@salon.com'],
            [
                'name' => 'Admin Salon',
                'nombre' => 'Admin',
                'apellido' => 'Salon',
                'telefono' => '3000000001',
                'password' => Hash::make('Admin12345'),
                'admin' => true,
                'confirmado' => true,
                'token' => null,
            ]
        );

        User::updateOrCreate(
            ['email' => 'cliente@salon.com'],
            [
                'name' => 'Cliente Demo',
                'nombre' => 'Cliente',
                'apellido' => 'Demo',
                'telefono' => '3000000002',
                'password' => Hash::make('Cliente12345'),
                'admin' => false,
                'confirmado' => true,
                'token' => null,
            ]
        );
    }
}
