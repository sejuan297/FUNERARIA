<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\ServiceCatalogSeeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Usuario administrador por defecto
        User::updateOrCreate(
            ['email' => 'admin@funeraria.test'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Usuario normal de ejemplo
        User::updateOrCreate(
            ['email' => 'usuario@funeraria.test'],
            [
                'name' => 'Usuario Ejemplo',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        // Usuario administrador solicitado
        User::updateOrCreate(
            ['email' => 'sejuan299@gmail.com'],
            [
                'name' => 'Juan',
                'password' => Hash::make('1234567899'),
                'role' => 'admin',
            ]
        );

        // Catálogo de servicios
        $this->call(ServiceCatalogSeeder::class);
    }
}

