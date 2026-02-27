<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Property; // Importante importar el modelo

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        // Casa de fraccionamiento (Stock de 10)
        Property::create([
            'tenant_id' => 1, // <--- Añadir esto
            'title' => 'Residencial Los Olivos - Modelo A',
            'description' => 'Hermosa casa en fraccionamiento privado con seguridad 24/7.',
            'price' => 2500000.00,
            'stock' => 10,
            'type' => 'house',
            'status' => 'available'
        ]);

        // 2. Departamento (Como en tu imagen)
        Property::create([
            'tenant_id' => 1,
            'title' => 'Departamento Vista Panorámica',
            'description' => 'Increíble vista al mar, 3 recámaras y acabados de lujo.',
            'price' => 3200000.00,
            'stock' => 1,
            'type' => 'apartment',
            'status' => 'available'
        ]);

        // 3. Terreno
        Property::create([
            'tenant_id' => 1,
            'title' => 'Terreno en Zona Dorada',
            'description' => '200m2 listos para construir el proyecto de tus sueños.',
            'price' => 850000.00,
            'stock' => 1,
            'type' => 'land',
            'status' => 'available'
        ]);
    }
}
