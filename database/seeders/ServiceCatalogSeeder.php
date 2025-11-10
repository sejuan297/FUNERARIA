<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceCatalog;
use Illuminate\Support\Str;

class ServiceCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Traslado', 'description' => 'Traslado del fallecido dentro de la ciudad', 'base_price' => 150.00],
            ['name' => 'Sala de velación', 'description' => 'Uso de sala de velación por 24 horas', 'base_price' => 200.00],
            ['name' => 'Arreglos florales', 'description' => 'Arreglos florales básicos', 'base_price' => 80.00],
            ['name' => 'Tanatopraxia', 'description' => 'Preparación y conservación', 'base_price' => 250.00],
            ['name' => 'Música', 'description' => 'Música ambiental en ceremonia', 'base_price' => 60.00],
            ['name' => 'Gestoría', 'description' => 'Trámites legales y certificados', 'base_price' => 120.00],
        ];

        foreach ($items as $i) {
            ServiceCatalog::updateOrCreate(
                ['slug' => Str::slug($i['name'])],
                [
                    'name' => $i['name'],
                    'description' => $i['description'],
                    'base_price' => $i['base_price'],
                    'active' => true,
                ]
            );
        }
    }
}
