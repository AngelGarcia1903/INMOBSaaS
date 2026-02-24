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
            'title' => 'Residencial Los Olivos - Modelo A',
            'description' => 'Hermosa casa en fraccionamiento privado con seguridad 24/7.',
            'price' => 2500000.00,
            'stock' => 10,
            'type' => 'house',
            'status' => 'available'
        ]);

        // Terreno de tercero
        Property::create([
            'title' => 'Terreno en Zona Dorada',
            'description' => 'Terreno plano de 200m2 listo para construir.',
            'price' => 850000.00,
            'stock' => 1,
            'type' => 'land',
            'status' => 'available'
        ]);
    }
}
